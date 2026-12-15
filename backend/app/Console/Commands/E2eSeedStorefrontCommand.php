<?php

namespace App\Console\Commands;

use App\Kernel\TenantActivationService;
use App\Models\Category;
use App\Models\Package;
use App\Models\PackageItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Tenant;
use App\Services\Shop\ShopSettings;
use App\Support\E2e\E2eDatabaseGuard;
use Illuminate\Console\Command;
use RuntimeException;
use Throwable;

/**
 * Provision a storefront in a throwaway database so the browser specs have
 * something real to look at.
 *
 * The e2e gate ran `migrate` + `db:seed` only. That leaves `activations: []`, so
 * `resolveSiteRoute()` returns null for every storefront path and `/shop`, `/cart`,
 * `/checkout` and `/product/...` all 404. The specs still "passed" because each one
 * calls `test.skip()` when the stack is not up — which hid the fact that the
 * browser job was exercising nothing at all.
 *
 * `applySiteType('ecommerce')` is the same entry point the setup flow and
 * SiteTypeDemoSeederTest use: it activates the commerce modules, selects the
 * shop-classic theme and seeds the demo catalog.
 *
 * This command refuses to run outside an e2e/testing database. It is a fixture
 * builder, not a provisioning path for a real store.
 */
class E2eSeedStorefrontCommand extends Command
{
    protected $signature = 'webino:e2e-seed-storefront
                            {--site-type=ecommerce : Site type to apply}
                            {--tenant-name=فروشگاه ویبینو : Tenant display name}';

    protected $description = 'Provision a demo storefront in a throwaway database for browser tests';

    public function handle(TenantActivationService $activations): int
    {
        $connection = config('database.default');
        $driver = (string) config("database.connections.{$connection}.driver");
        $database = (string) config("database.connections.{$connection}.database");

        // Print the decisions, not just the outcome: this command previously failed
        // without saying which check refused or how far it got.
        $this->line("env={$this->laravel->environment()} connection={$connection} driver={$driver} database={$database}");

        // Server-side refusal, before any write. The guard does not trust APP_ENV or
        // the driver name on its own (see E2eDatabaseGuard) and is unit-tested
        // separately, so a real installation cannot be re-skinned by this command.
        try {
            E2eDatabaseGuard::fromConfig()->assertDisposable();
        } catch (RuntimeException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        try {
            return $this->provision($activations);
        } catch (Throwable $e) {
            $this->error('provisioning threw: '.$e->getMessage());
            $this->line($e->getFile().':'.$e->getLine());
            $this->line(substr($e->getTraceAsString(), 0, 4000));

            return self::FAILURE;
        }
    }

    private function provision(TenantActivationService $activations): int
    {
        $this->line('tenants before: '.Tenant::query()->count());

        // The gate's storefront is ALWAYS the first tenant.
        //
        // TenantResolver::resolveFromRequest() falls back to `orderBy('id')->first()`
        // whenever the request names a host it cannot match — and the storefront's
        // server-side reads send `X-Tenant-Domain: 127.0.0.1`, which matches nothing.
        // So tenant #1 is what every request resolves to. `db:seed` creates tenant #1
        // as "demo" (domain `localhost`) with no theme and no activations; reusing it
        // left the storefront rendering Demo tenant's empty shell and the product
        // pages showing the wrong name.
        //
        // So take tenant #1 and make it the e2e storefront, whatever db:seed named it.
        $tenant = Tenant::query()->orderBy('id')->first();
        $attributes = [
            'name' => (string) $this->option('tenant-name'),
            'domain' => 'localhost', // the resolved host for 127.0.0.1 requests
            'license_key' => 'e2e',
            'setup_completed' => true,
            'store_display_name' => (string) $this->option('tenant-name'),
            'default_currency' => 'IRR',
        ];

        if (! $tenant) {
            $tenant = Tenant::query()->create($attributes + ['slug' => 'e2e-shop']);
            $this->info("created tenant #{$tenant->id} ({$tenant->slug})");
        } else {
            $tenant->fill($attributes)->save();
            $this->info("reconfigured tenant #{$tenant->id} ({$tenant->slug}) as the e2e storefront");
        }

        $siteType = (string) $this->option('site-type');
        $activations->applySiteType($tenant, $siteType);
        $tenant->refresh();

        $this->alignStoreCurrency($tenant);

        $published = $activations->activationsForTenant((int) $tenant->id);
        $this->info("site type: {$siteType}");
        $this->info('active theme: '.($tenant->active_theme_slug ?? '(none)'));
        $this->info('activations: '.count($published));

        // Name the layer that is wrong when the storefront 404s: the catalog
        // submodule is what claims /shop, /cart and /product/*, and it has to be
        // present in BOTH the tenant modules and the published activations.
        $groups = [];
        foreach ($published as $a) {
            $groups[$a['module_slug'] ?? '?'] = ($groups[$a['module_slug'] ?? '?'] ?? 0) + 1;
        }
        $this->line('activation modules: '.json_encode($groups, JSON_UNESCAPED_UNICODE));

        $catalogActive = collect($published)->contains(
            fn ($a) => ($a['module_slug'] ?? '') === 'commerce' && ($a['submodule_slug'] ?? '') === 'catalog'
        );
        $this->line('commerce/catalog active: '.($catalogActive ? 'yes' : 'NO'));

        $stRows = \App\Models\SiteTypeActivation::query()->count();
        $this->line("site_type_activations rows: {$stRows}");

        $tm = \App\Models\TenantModule::query()
            ->where('tenant_id', $tenant->id)->where('module_slug', 'commerce')->first();
        $this->line('tenant_modules commerce: '.($tm ? ('enabled='.($tm->enabled ? '1' : '0').' licensed='.($tm->licensed ? '1' : '0')) : 'MISSING'));


        if (count($published) === 0) {
            $this->error('No activations were granted — the storefront will 404.');

            return self::FAILURE;
        }

        // Fixtures are created BEFORE the product assertion, not after it.
        //
        // SiteTypeDemoSeeder only seeds when the tenant looks new or empty, and this
        // tenant always already exists (it is tenant #1, created by db:seed), so the
        // demo catalog was never written and the count below was 0 — which failed the
        // command *before* the fixtures that would have satisfied it were created.
        $this->seedStateFixtures($tenant);

        $products = Product::query()->where('tenant_id', $tenant->id)->count();
        $this->info("products: {$products}");

        // The specs need at least one product to exercise the archive and a product page.
        if ($products < 1) {
            $this->error('The storefront has no products after seeding fixtures — the catalog specs cannot pass.');

            return self::FAILURE;
        }

        // Verify the fixtures produce the states the specs ask for, using the same
        // derivation the API uses — a slug list would prove nothing about what the
        // storefront is actually told.
        $this->assertStatesReachable($tenant);

        $this->info('storefront provisioned');

        return self::SUCCESS;
    }

    /**
     * Keep `shop.general.currency` equal to the tenant currency this command just set.
     *
     * The public catalog reports `currency_display.currency` from `shop.general.currency`
     * (default IRT) and the storefront converts every product row from its own stamp into
     * that currency. This command writes the tenant as IRR and stamps the fixtures IRR, but
     * never wrote the general settings — so the storefront divided every rial price by ten
     * and then labelled the result «ریال» (the /api/v1/public/tenant currency), showing a
     * tenth of the real price. The dashboard's own save path (`ShopSettings::saveGeneral`)
     * keeps the two in step; this is the same alignment for the fixture.
     */
    private function alignStoreCurrency(Tenant $tenant): void
    {
        $general = ShopSettings::getGeneral((int) $tenant->id);
        $general['currency'] = (string) ($tenant->default_currency ?: 'IRT');
        $general['store_display_name'] = (string) ($tenant->store_display_name ?? '');
        ShopSettings::saveGeneral((int) $tenant->id, $general);

        $this->line('store display currency: '.$general['currency']);
    }

    /**
     * Fail if any state the browser specs assert on is not reachable from the
     * catalog. The spec treats a missing state as a fixture failure — deliberately,
     * so a broken seeder cannot pass as "nothing to test" — which means the seeder
     * has to guarantee the states exist.
     */
    private function assertStatesReachable(Tenant $tenant): void
    {
        /** @var array<int, string> $states */
        $states = Product::query()
            ->where('tenant_id', $tenant->id)
            ->get()
            ->map(fn (Product $p) => $this->deriveState($p))
            ->unique()
            ->values()
            ->all();

        $required = ['simple', 'unavailable', 'call', 'external', 'free', 'variable'];
        $missing = array_values(array_diff($required, $states));

        $this->line('product states present: '.implode(', ', $states));

        if ($missing !== []) {
            // Fail rather than warn: the specs assert these states exist, so a
            // seeder that cannot produce them must not let the browser job proceed.
            throw new RuntimeException('missing product states: '.implode(', ', $missing));
        }
    }

    /**
     * Mirror of SerializesCatalogProduct::productState() for the fields this command
     * sets. Kept deliberately small: it is a fixture check, not a second source of
     * truth for the API.
     */
    private function deriveState(Product $product): string
    {
        $type = (string) ($product->type ?? '');

        // Same order as SerializesCatalogProduct::productState(), including how
        // availability is computed (`is_available && ! is_sold_out`). Diverging here
        // would let the seeder certify a state the API never reports.
        if ($type === 'external') {
            return 'external';
        }

        if ($type === 'variable' || $product->variants()->exists()) {
            return 'variable';
        }

        $available = (bool) $product->is_available && ! $product->is_sold_out;
        if (! $available) {
            return 'unavailable';
        }

        if (! empty($product->lock_price)) {
            return 'call';
        }

        return (int) $product->price_minor > 0 ? 'simple' : 'free';
    }

    /**
     * One product per `product_state`, so every state is reachable from the public
     * catalog and the storefront specs can check what a shopper is told.
     */
    private function seedStateFixtures(Tenant $tenant): void
    {
        // The storefront's navigation is built from real catalog categories, and the
        // demo seeder only creates one — and none at all when the tenant already
        // exists (which is always the case here). Without these the mega menu
        // honestly renders "no categories yet", which the specs would be asserting
        // against an empty store rather than a working one.
        $category = Category::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'slug' => 'e2e-demo-category'],
            [
                'name' => 'نمونهٔ دسته‌بندی',
                'description' => 'دستهٔ نمونه برای آزمون منوی کلاسیک.',
                'sort_order' => 0,
                'status' => 'publish',
                'meta' => ['e2e' => true],
            ],
        );

        $child = Category::query()->firstOrCreate(
            ['tenant_id' => $tenant->id, 'slug' => 'e2e-demo-child'],
            [
                'name' => 'نمونهٔ زیردسته',
                'description' => 'زیردستهٔ نمونه برای آزمون منوی کلاسیک.',
                'sort_order' => 0,
                'status' => 'publish',
                'parent_id' => $category->id,
                'meta' => ['e2e' => true],
            ],
        );

        $fixtures = [
            ['slug' => 'e2e-state-unavailable', 'name' => 'نمونهٔ ناموجود', 'type' => 'simple', 'price' => 1200000, 'attrs' => ['is_sold_out' => true, 'manage_stock' => true, 'stock' => 0]],
            ['slug' => 'e2e-state-call', 'name' => 'نمونهٔ استعلام قیمت', 'type' => 'simple', 'price' => 1500000, 'attrs' => ['lock_price' => true]],
            // `external_url` is not a column: the serializer reads it from the `meta`
            // JSON, so that is where an honest fixture puts it.
            ['slug' => 'e2e-state-external', 'name' => 'نمونهٔ فروشگاه دیگر', 'type' => 'external', 'price' => 2000000, 'attrs' => ['meta' => ['external_url' => 'https://example.com/e2e-external']]],
            ['slug' => 'e2e-state-free', 'name' => 'نمونهٔ رایگان', 'type' => 'simple', 'price' => 0, 'attrs' => []],
            // In a category, so the mega menu has a real link to the catalog.
            ['slug' => 'e2e-state-simple', 'name' => 'نمونهٔ عادی', 'type' => 'simple', 'price' => 900000, 'attrs' => ['category_id' => $child->id]],
            // A variable product with two real priced variants. The storefront spec
            // clicks an option and asserts the price changes, so the variants must
            // differ in price — two variants at the same price would let a dead
            // chooser pass.
            ['slug' => 'e2e-state-variable', 'name' => 'نمونهٔ چندگزینه‌ای', 'type' => 'variable', 'price' => 1000000, 'attrs' => ['category_id' => $child->id]],
        ];

        foreach ($fixtures as $fixture) {
            Product::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'slug' => $fixture['slug']],
                array_merge([
                    'name' => $fixture['name'],
                    'description' => 'محصول نمونه برای آزمون حالت نمایش در مرورگر.',
                    'type' => $fixture['type'],
                    'price_minor' => $fixture['price'],
                    'currency' => 'IRR',
                    'status' => 'publish',
                    'is_available' => true,
                    'is_hidden' => false,
                ], $fixture['attrs'])
            );
            $this->line("fixture {$fixture['slug']} ({$fixture['type']})");
        }

        $this->seedVariantFixture($tenant, $child);
        $this->seedPackageFixture($tenant);
    }

    /**
     * A real active bundle for storefront and builder widget browser coverage.
     */
    private function seedPackageFixture(Tenant $tenant): void
    {
        $package = Package::query()->updateOrCreate(
            ['tenant_id' => $tenant->id, 'slug' => 'e2e-demo-package'],
            [
                'title' => 'پکیج نمونهٔ فروشگاه',
                'discount_type' => 'percentage',
                'discount_value' => 10,
                'timer_ends_at' => now()->addDays(7),
                'cta_label' => 'افزودن پکیج نمونه',
                'sort_order' => 0,
                'is_active' => true,
            ],
        );
        $simple = Product::query()->where('tenant_id', $tenant->id)->where('slug', 'e2e-state-simple')->first();
        $variable = Product::query()->where('tenant_id', $tenant->id)->where('slug', 'e2e-state-variable')->first();
        $variant = $variable
            ? ProductVariant::query()->where('tenant_id', $tenant->id)->where('product_id', $variable->id)->where('sku', 'E2E-VAR-L')->first()
            : null;
        if (! $simple || ! $variant) {
            throw new RuntimeException('The e2e package fixture is missing its simple product or in-stock variant.');
        }

        $package->items()->delete();
        PackageItem::query()->create([
            'package_id' => $package->id,
            'product_id' => $simple->id,
            'qty' => 1,
        ]);
        PackageItem::query()->create([
            'package_id' => $package->id,
            'product_id' => $variable->id,
            'product_variant_id' => $variant->id,
            'qty' => 1,
        ]);
        $this->line('active package fixture: '.$package->slug.' (two server-priced products)');
    }

    /**
     * Variants for the `e2e-state-variable` product. Written separately because a
     * product row alone cannot express a variable product — the state is derived from
     * the presence of variants, so seeding the parent without them would leave the
     * product reporting `simple` and the browser spec unable to find a variable one.
     */
    private function seedVariantFixture(Tenant $tenant, Category $category): void
    {
        $product = Product::query()
            ->where('tenant_id', $tenant->id)
            ->where('slug', 'e2e-state-variable')
            ->first();

        if ($product === null) {
            return;
        }

        // Distinct prices, distinct stock: one variant is sold out so the chooser has
        // a disabled option to render, which is the honest behaviour the reference
        // storefront shows and the spec tolerates.
        // Two purchasable variants at different prices so the spec can click one and
        // see the price change, plus one sold out so the chooser has an honestly
        // disabled option. The picker preselects the first variant, so the second must
        // be in stock — otherwise the spec's click has nothing enabled to hit.
        $variants = [
            ['name' => 'سایز کوچک', 'sku' => 'E2E-VAR-S', 'price_minor' => 1000000, 'stock' => 5, 'sort' => 1],
            ['name' => 'سایز بزرگ', 'sku' => 'E2E-VAR-L', 'price_minor' => 1750000, 'stock' => 3, 'sort' => 2],
            ['name' => 'سایز ویژه', 'sku' => 'E2E-VAR-XL', 'price_minor' => 2400000, 'stock' => 0, 'sort' => 3],
        ];

        foreach ($variants as $row) {
            ProductVariant::query()->updateOrCreate(
                ['tenant_id' => $tenant->id, 'product_id' => $product->id, 'sku' => $row['sku']],
                [
                    'name' => $row['name'],
                    'price_minor' => $row['price_minor'],
                    'stock' => $row['stock'],
                    'stock_status' => $row['stock'] > 0 ? 'instock' : 'outofstock',
                    'manage_stock' => true,
                    // `attribute_values` is a *list* of axis rows, not a name=>value map:
                    // PublicCatalogController::withSwatches() indexes each row as an array
                    // and reads `term_id`, so a map would raise a TypeError there. Shape
                    // matches what ProductVariantController::generate() stores.
                    'attribute_values' => [
                        [
                            'attribute_id' => null,
                            'attribute_name' => 'سایز',
                            'term_id' => null,
                            'term_name' => $row['name'],
                        ],
                    ],
                    'sort_order' => $row['sort'],
                ]
            );
        }

        $this->line('variant fixtures for '.$product->slug.': '.count($variants));
    }
}
