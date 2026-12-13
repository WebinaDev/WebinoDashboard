<?php

namespace App\Console\Commands;

use App\Kernel\TenantActivationService;
use App\Models\Tenant;
use Illuminate\Console\Command;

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
        // Guard: never touch a database that could hold real data. The gate runs
        // against sqlite; the test suite runs sqlite/:memory:. Anything else (mysql,
        // pgsql) is somebody's real installation.
        $connection = config('database.default');
        $driver = config("database.connections.{$connection}.driver");
        $database = (string) config("database.connections.{$connection}.database");

        $safe = app()->environment('testing')
            || $driver === 'sqlite'
            || str_contains($database, 'e2e')
            || str_contains($database, ':memory:');

        if (! $safe) {
            $this->error("Refusing to seed a storefront on {$driver}/{$database}.");

            return self::FAILURE;
        }

        $tenant = Tenant::query()->first();
        if (! $tenant) {
            $slug = 'e2e-shop';
            $tenant = Tenant::query()->create([
                'name' => (string) $this->option('tenant-name'),
                'slug' => $slug,
                'domain' => $slug.'.test',
                'license_key' => 'e2e',
                'setup_completed' => true,
                'store_display_name' => (string) $this->option('tenant-name'),
                'default_currency' => 'IRR',
            ]);
            $this->info("created tenant #{$tenant->id} ({$tenant->slug})");
        } else {
            $this->info("using existing tenant #{$tenant->id} ({$tenant->slug})");
        }

        $siteType = (string) $this->option('site-type');
        $activations->applySiteType($tenant, $siteType);
        $tenant->refresh();

        $published = $activations->activationsForTenant($tenant->id);
        $this->info("site type: {$siteType}");
        $this->info('active theme: '.($tenant->active_theme_slug ?? '(none)'));
        $this->info('activations: '.count($published));

        if (count($published) === 0) {
            $this->error('No activations were granted — the storefront will 404.');

            return self::FAILURE;
        }

        $products = \App\Models\Product::query()->where('tenant_id', $tenant->id)->count();
        $this->info("products: {$products}");

        // The specs need at least one product to exercise the archive and a product page.
        if ($products < 1) {
            $this->error('The storefront has no products — the catalog specs cannot pass.');

            return self::FAILURE;
        }

        return self::SUCCESS;
    }
}
