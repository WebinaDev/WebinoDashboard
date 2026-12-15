<?php

namespace Tests\Feature;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\Package;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Models\Tenant;
use App\Models\User;
use App\Services\Membership\MembershipService;
use App\Services\Membership\MembershipSettings;
use App\Services\Payments\PaymentGatewaySettingsService;
use App\Services\Shipping\ShippingZonesService;
use App\Services\Shop\ShopSettings;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

/**
 * «پکیج» (packages): admin CRUD, public listing/quote, and the one package discount that
 * cart, stepped checkout, signed-in checkout and guest checkout must all agree on.
 */
class ShopPackagesTest extends TestCase
{
    use RefreshDatabase;

    protected Tenant $tenant;

    protected User $admin;

    protected User $customer;

    /** @var array<string, string> */
    protected array $h;

    protected Product $serum;

    protected Product $cream;

    protected function setUp(): void
    {
        parent::setUp();
        Notification::fake();
        $this->tenant = $this->createTenant(['domain' => 'pkg.test', 'slug' => 'pkg', 'default_currency' => 'IRT']);
        $this->enableSubmodules($this->tenant->id, [
            'commerce.catalog' => true, 'commerce.cart' => true, 'commerce.checkout' => true, 'commerce.orders' => true,
            'commerce.coupons' => true, 'marketing.coupons' => true,
        ]);
        $this->admin = User::factory()->create(['tenant_id' => $this->tenant->id, 'role' => 'admin']);
        $this->customer = User::factory()->create(['tenant_id' => $this->tenant->id, 'role' => 'customer', 'phone' => '09120000000']);
        $this->h = ['X-Tenant-Domain' => $this->tenant->domain];

        $ship = app(ShippingZonesService::class);
        $cfg = $ship->defaults();
        $cfg['zones'] = [[
            'id' => 1, 'name' => 'ایران', 'order' => 0, 'locations' => [['type' => 'country', 'code' => 'IR']],
            'methods' => [['instance_id' => 1, 'method_id' => 'flat_rate', 'title' => 'پست', 'enabled' => true, 'settings' => ['cost' => 50000, 'original_method_id' => 'flat_rate']]],
        ]];
        $cfg['next_zone_id'] = 2;
        $cfg['next_method_id'] = 2;
        $ship->putConfig($this->tenant->id, $cfg);
        app(PaymentGatewaySettingsService::class)->setGatewayEnabled($this->tenant->id, 'cod', true);
        ShopSettings::saveGeneral($this->tenant->id, array_merge(ShopSettings::getGeneral($this->tenant->id), ['guest_checkout' => true]));

        $this->serum = $this->product(['name' => 'سرم ویتامین سی', 'price_minor' => 200000]);
        $this->cream = $this->product(['name' => 'کرم مرطوب‌کننده', 'price_minor' => 100000]);
    }

    protected function product(array $attrs = []): Product
    {
        return Product::query()->create(array_merge([
            'tenant_id' => $this->tenant->id, 'name' => 'محصول', 'slug' => 'p-'.uniqid(),
            'price_minor' => 100000, 'currency' => 'IRT', 'status' => 'publish',
            'is_available' => true, 'is_hidden' => false, 'is_sold_out' => false,
            'manage_stock' => true, 'stock' => 50, 'stock_status' => 'instock',
        ], $attrs));
    }

    /** @param list<array<string, mixed>> $items */
    protected function createPackage(array $attrs = [], ?array $items = null): \Illuminate\Testing\TestResponse
    {
        $this->actingAs($this->admin, 'sanctum');
        $items ??= [
            ['product_id' => $this->serum->id, 'qty' => 1],
            ['product_id' => $this->cream->id, 'qty' => 1],
        ];

        return $this->postJson('/api/v1/shop/packages', array_merge([
            'title' => 'پکیج آبرسان',
            'discount_type' => 'percentage',
            'discount_value' => 10,
            'items' => $items,
        ], $attrs), $this->h);
    }

    public function test_admin_crud_creates_quotes_updates_and_deletes_a_package(): void
    {
        $res = $this->createPackage();
        $res->assertCreated();
        $data = $res->json('data');
        $this->assertSame('پکیج آبرسان', $data['title']);
        $this->assertSame('percentage', $data['discount_type']);
        $this->assertSame(300000, $data['regular_total_minor']);
        $this->assertSame(300000, $data['items_total_minor']);
        $this->assertSame(30000, $data['discount_minor']);
        $this->assertSame(270000, $data['final_total_minor']);
        $this->assertSame(10, $data['discount_percent']);
        $this->assertCount(2, $data['items']);
        $this->assertCount(2, $data['raw_items']);

        $this->getJson('/api/v1/shop/packages', $this->h)->assertOk()
            ->assertJsonPath('data.items.0.id', $data['id'])
            ->assertJsonPath('data.items.0.final_total_minor', 270000);

        // fixed: a flat amount off the items total.
        $this->patchJson('/api/v1/shop/packages/'.$data['id'], ['discount_type' => 'fixed', 'discount_value' => 25000], $this->h)
            ->assertOk()->assertJsonPath('data.final_total_minor', 275000)->assertJsonPath('data.discount_minor', 25000);
        // A partial value edit keeps the existing discount mode.
        $this->patchJson('/api/v1/shop/packages/'.$data['id'], ['discount_value' => 30000], $this->h)
            ->assertOk()->assertJsonPath('data.discount_type', 'fixed')->assertJsonPath('data.discount_minor', 30000);

        // total: the value IS the final package price.
        $this->patchJson('/api/v1/shop/packages/'.$data['id'], ['discount_type' => 'total', 'discount_value' => 199000], $this->h)
            ->assertOk()->assertJsonPath('data.final_total_minor', 199000)->assertJsonPath('data.discount_minor', 101000);

        // none: the value is ignored, no discount.
        $this->patchJson('/api/v1/shop/packages/'.$data['id'], ['discount_type' => 'none', 'discount_value' => 50], $this->h)
            ->assertOk()->assertJsonPath('data.discount_minor', 0)->assertJsonPath('data.discount_value', 0);

        // Replacing the items recalculates the quote.
        $this->patchJson('/api/v1/shop/packages/'.$data['id'], [
            'discount_type' => 'percentage', 'discount_value' => 20,
            'items' => [['product_id' => $this->serum->id, 'qty' => 2]],
        ], $this->h)->assertOk()
            ->assertJsonPath('data.items_total_minor', 400000)
            ->assertJsonPath('data.final_total_minor', 320000);

        $this->deleteJson('/api/v1/shop/packages/'.$data['id'], [], $this->h)->assertOk()->assertJsonPath('data.ok', true);
        $this->assertSame(0, Package::query()->count());
    }

    public function test_admin_validation_rejects_bad_discounts_foreign_products_and_wrong_variants(): void
    {
        $this->createPackage(['discount_type' => 'percentage', 'discount_value' => 120])
            ->assertStatus(422)->assertJsonValidationErrors(['discount_value']);
        $this->createPackage(['items' => []])->assertStatus(422)->assertJsonValidationErrors(['items']);

        $other = $this->createTenant(['domain' => 'other-pkg.test', 'slug' => 'other-pkg']);
        $foreign = Product::query()->create([
            'tenant_id' => $other->id, 'name' => 'بیگانه', 'slug' => 'foreign', 'price_minor' => 5000,
            'currency' => 'IRT', 'status' => 'publish', 'is_available' => true, 'is_hidden' => false, 'is_sold_out' => false,
        ]);
        $this->createPackage([], [['product_id' => $foreign->id, 'qty' => 1]])
            ->assertStatus(422)->assertJsonValidationErrors(['items.0.product_id']);

        // A variant that belongs to a different product is refused.
        $variant = ProductVariant::query()->create([
            'tenant_id' => $this->tenant->id, 'product_id' => $this->cream->id, 'name' => 'بزرگ',
            'price_minor' => 120000, 'manage_stock' => true, 'stock' => 5, 'stock_status' => 'instock',
        ]);
        $this->createPackage([], [
            ['product_id' => $this->serum->id, 'product_variant_id' => $variant->id, 'qty' => 1],
        ])->assertStatus(422)->assertJsonValidationErrors(['items.0.product_variant_id']);

        // Package slugs are unique per tenant so slug-bound storefront widgets are deterministic.
        $created = $this->createPackage(['slug' => 'skincare-set'])->assertCreated()->json('data');
        $this->createPackage(['slug' => 'skincare-set'])->assertStatus(422)->assertJsonValidationErrors(['slug']);

        // Customers cannot manage packages, and another tenant's package is a 404.
        $this->actingAs($this->customer, 'sanctum');
        $this->getJson('/api/v1/shop/packages', $this->h)->assertForbidden();
        $this->patchJson('/api/v1/shop/packages/'.$created['id'], ['title' => 'x'], $this->h)->assertForbidden();

        $outsider = User::factory()->create(['tenant_id' => $other->id, 'role' => 'admin']);
        $this->actingAs($outsider, 'sanctum');
        $this->patchJson('/api/v1/shop/packages/'.$created['id'], ['title' => 'x'], $this->h)->assertNotFound();
        $this->deleteJson('/api/v1/shop/packages/'.$created['id'], [], $this->h)->assertNotFound();
    }

    public function test_public_endpoints_list_active_packages_only_and_quote_a_guest_cart(): void
    {
        $active = $this->createPackage(['title' => 'فعال'])->assertCreated()->json('data');
        $this->createPackage(['title' => 'غیرفعال', 'is_active' => false])->assertCreated();
        auth()->forgetGuards();

        $list = $this->getJson('/api/v1/public/packages', $this->h)->assertOk()->json('data.items');
        $this->assertCount(1, $list);
        $this->assertSame($active['id'], $list[0]['id']);
        $this->assertSame(270000, $list[0]['final_total_minor']);
        $this->assertSame('فعال', $list[0]['title']);
        $this->assertArrayNotHasKey('raw_items', $list[0]);

        $this->getJson('/api/v1/public/packages/'.$active['id'], $this->h)->assertOk()
            ->assertJsonPath('data.final_total_minor', 270000);

        $inactive = Package::query()->where('title', 'غیرفعال')->firstOrFail();
        $this->getJson('/api/v1/public/packages/'.$inactive->id, $this->h)->assertNotFound();

        // Both items in the guest cart complete one set → 10% off one set.
        $this->postJson('/api/v1/public/packages/quote', ['items' => [
            ['product_id' => $this->serum->id, 'quantity' => 1],
            ['product_id' => $this->cream->id, 'quantity' => 1],
        ]], $this->h)->assertOk()
            ->assertJsonPath('data.package_discount_minor', 30000)
            ->assertJsonPath('data.package_discount.package_id', $active['id'])
            ->assertJsonPath('data.package_discount.sets', 1)
            ->assertJsonPath('data.subtotal_minor', 300000);

        // Missing an item: no discount.
        $this->postJson('/api/v1/public/packages/quote', ['items' => [
            ['product_id' => $this->serum->id, 'quantity' => 1],
        ]], $this->h)->assertOk()
            ->assertJsonPath('data.package_discount', null)
            ->assertJsonPath('data.package_discount_minor', 0);

        // Two complete sets scale linearly.
        $this->postJson('/api/v1/public/packages/quote', ['items' => [
            ['product_id' => $this->serum->id, 'quantity' => 2],
            ['product_id' => $this->cream->id, 'quantity' => 2],
        ]], $this->h)->assertOk()
            ->assertJsonPath('data.package_discount.sets', 2)
            ->assertJsonPath('data.package_discount_minor', 60000);
    }

    public function test_package_quote_uses_the_sale_price_and_respects_the_sale_window(): void
    {
        $this->serum->update(['sale_price_minor' => 150000, 'sale_ends_at' => now()->addDay()]);
        $data = $this->createPackage(['discount_type' => 'percentage', 'discount_value' => 10])
            ->assertCreated()->json('data');
        // items total = 150000 + 100000; regular total = 200000 + 100000.
        $this->assertSame(300000, $data['regular_total_minor']);
        $this->assertSame(250000, $data['items_total_minor']);
        $this->assertSame(25000, $data['discount_minor']);
        $this->assertSame(225000, $data['final_total_minor']);

        // The sale window closes: the package quote follows the regular price again.
        $this->serum->update(['sale_ends_at' => now()->subMinute()]);
        $this->getJson('/api/v1/shop/packages/'.$data['id'], $this->h)->assertOk()
            ->assertJsonPath('data.items_total_minor', 300000)
            ->assertJsonPath('data.final_total_minor', 270000);
    }

    public function test_expired_package_timer_removes_the_package_discount(): void
    {
        $package = $this->createPackage(['timer_ends_at' => now()->subMinute()])->assertCreated()->json('data');
        $this->assertSame(0, $package['discount_minor']);
        $this->assertSame(300000, $package['final_total_minor']);

        auth()->forgetGuards();
        $this->postJson('/api/v1/public/packages/quote', ['items' => [
            ['product_id' => $this->serum->id, 'quantity' => 1],
            ['product_id' => $this->cream->id, 'quantity' => 1],
        ]], $this->h)->assertOk()
            ->assertJsonPath('data.package_discount', null)
            ->assertJsonPath('data.package_discount_minor', 0);
        $this->postJson('/api/v1/public/packages/cart-prepare', ['package_id' => $package['id']], $this->h)
            ->assertStatus(422)->assertJsonValidationErrors(['package']);
    }

    public function test_cart_quote_and_signed_in_checkout_apply_the_package_discount(): void
    {
        $pkg = $this->createPackage()->assertCreated()->json('data');

        $this->actingAs($this->customer, 'sanctum');
        $this->postJson('/api/v1/cart/items', ['product_id' => $this->serum->id], $this->h)->assertOk()
            ->assertJsonPath('data.package_discount', null);
        $cart = $this->postJson('/api/v1/cart/items', ['product_id' => $this->cream->id], $this->h)->assertOk()->json('data');
        $this->assertSame(30000, $cart['package_discount']['discount_minor']);
        $this->assertSame($pkg['id'], $cart['package_discount']['package_id']);
        $this->assertSame(30000, $cart['package_discount_minor']);

        // The stepped checkout total carries the same discount.
        $step = $this->postJson('/api/v1/checkout/steps/payment', [
            'recipient_name' => 'خریدار', 'customer_phone' => '09121234567', 'shipping_state_code' => 'IR:THR',
            'shipping_city' => 'تهران', 'address_line' => 'خیابان یک', 'shipping_instance_id' => 1, 'preview' => true,
        ], $this->h)->assertOk()->json('data.totals');
        $this->assertSame(30000, $step['package_discount_minor']);
        $this->assertSame(30000, $step['discount_minor']);
        $this->assertSame(30000, $step['package_discount']['discount_minor']);

        $order = $this->postJson('/api/v1/checkout', [
            'shipping_address' => 'تهران', 'customer_phone' => '09121234567', 'recipient_name' => 'خریدار',
            'address_line' => 'خیابان', 'shipping_instance_id' => 1, 'shipping_state_code' => 'IR:TE', 'shipping_city' => 'تهران',
        ], $this->h)->assertCreated()->json('data');
        $this->assertSame(30000, (int) $order['discount_minor']);
        $this->assertSame($pkg['id'], $order['meta']['package_discount']['package_id']);
        $this->assertSame(30000, $order['meta']['package_discount']['discount_minor']);
        $this->assertSame(300000 - 30000 + 50000, (int) $order['total_minor']);
    }

    public function test_guest_checkout_applies_package_and_coupon_discounts_separately_and_records_them_on_the_order(): void
    {
        $pkg = $this->createPackage()->assertCreated()->json('data');
        $coupon = \App\Models\Coupon::query()->create([
            'tenant_id' => $this->tenant->id, 'code' => 'GUESTHALF', 'type' => 'percent', 'amount' => 50,
            'status' => 'publish', 'auto_apply' => true,
        ]);
        auth()->forgetGuards();
        $this->app['auth']->guard('sanctum')->forgetUser();

        $order = $this->postJson('/api/v1/public/shop/checkout', [
            'items' => [
                ['product_id' => $this->serum->id, 'quantity' => 1],
                ['product_id' => $this->cream->id, 'quantity' => 1],
            ],
            'recipient_name' => 'مهمان تست',
            'customer_phone' => '09121234567',
            'shipping_instance_id' => 1,
            'shipping_city' => 'تهران',
            'shipping_state_code' => 'IR:THR',
            'address_line' => 'خیابان تست پلاک ۱',
        ], $this->h)->assertCreated()->json('data');

        // 50% coupon (150000) and package (30000) are stacked but tracked separately.
        $this->assertSame(180000, (int) $order['discount_minor']);
        $this->assertSame(300000 - 180000 + 50000, (int) $order['total_minor']);
        $row = Order::query()->findOrFail($order['id']);
        $this->assertSame($coupon->id, $row->coupon_id);
        $this->assertSame(150000, (int) $row->meta['coupon_discount_minor']);
        $this->assertSame($pkg['id'], $row->meta['package_discount']['package_id']);
        $this->assertSame(30000, (int) $row->meta['package_discount']['discount_minor']);
        $this->assertSame(150000, (int) \App\Models\CouponRedemption::query()->where('order_id', $order['id'])->value('discount_minor'));
    }

    public function test_package_and_membership_discounts_stack_separately_in_checkout_and_order(): void
    {
        app(MembershipSettings::class)->put($this->tenant->id, ['discount_percent' => 20]);
        app(MembershipService::class)->grant($this->customer, 1, 'month');
        $package = $this->createPackage(['discount_type' => 'percentage', 'discount_value' => 10])
            ->assertCreated()->json('data');

        $this->actingAs($this->customer->fresh(), 'sanctum');
        $this->postJson('/api/v1/cart/items', ['product_id' => $this->serum->id], $this->h)->assertOk();
        $cart = $this->postJson('/api/v1/cart/items', ['product_id' => $this->cream->id], $this->h)->assertOk()->json('data');
        $this->assertSame(60000, $cart['membership_discount']['discount_minor']);
        $this->assertSame(30000, $cart['package_discount']['discount_minor']);

        $totals = $this->getJson('/api/v1/checkout/session', $this->h)->assertOk()->json('data.totals');
        $this->assertSame(60000, $totals['membership_discount']['discount_minor']);
        $this->assertSame(30000, $totals['package_discount_minor']);
        $this->assertSame(90000, $totals['discount_minor']);

        $order = $this->postJson('/api/v1/checkout', [
            'shipping_address' => 'تهران', 'customer_phone' => '09121234567', 'recipient_name' => 'خریدار',
            'address_line' => 'خیابان', 'shipping_instance_id' => 1, 'shipping_state_code' => 'IR:TE', 'shipping_city' => 'تهران',
        ], $this->h)->assertCreated()->json('data');
        $row = Order::query()->findOrFail($order['id']);
        $this->assertSame(90000, (int) $order['discount_minor']);
        $this->assertSame(60000, (int) $row->meta['membership_discount']['discount_minor']);
        $this->assertSame($package['id'], $row->meta['package_discount']['package_id']);
        $this->assertSame(30000, (int) $row->meta['package_discount']['discount_minor']);
        $this->assertSame(300000 - 90000 + 50000, (int) $order['total_minor']);
    }

    public function test_guest_package_checkout_reprices_products_and_package_discount_from_live_catalog_data(): void
    {
        $package = $this->createPackage()->assertCreated()->json('data');
        auth()->forgetGuards();
        $this->app['auth']->guard('sanctum')->forgetUser();

        $this->postJson('/api/v1/public/packages/quote', ['items' => [
            ['product_id' => $this->serum->id, 'quantity' => 1],
            ['product_id' => $this->cream->id, 'quantity' => 1],
        ]], $this->h)->assertOk()
            ->assertJsonPath('data.subtotal_minor', 300000)
            ->assertJsonPath('data.package_discount_minor', 30000);

        // The guest submits product identifiers, not trusted prices. The checkout must
        // use the new serum price and recalculate the percentage package discount.
        $this->serum->update(['price_minor' => 250000]);
        $order = $this->postJson('/api/v1/public/shop/checkout', [
            'items' => [
                ['product_id' => $this->serum->id, 'quantity' => 1],
                ['product_id' => $this->cream->id, 'quantity' => 1],
            ],
            'recipient_name' => 'مهمان تست', 'customer_phone' => '09121234567',
            'shipping_instance_id' => 1, 'shipping_city' => 'تهران',
            'shipping_state_code' => 'IR:THR', 'address_line' => 'خیابان تست پلاک ۱',
        ], $this->h)->assertCreated()->json('data');

        $row = Order::query()->findOrFail($order['id']);
        $this->assertSame(350000, (int) $order['subtotal_minor']);
        $this->assertSame(35000, (int) $order['discount_minor']);
        $this->assertSame(365000, (int) $order['total_minor']);
        $this->assertSame($package['id'], $row->meta['package_discount']['package_id']);
        $this->assertSame(35000, (int) $row->meta['package_discount']['discount_minor']);
    }

    public function test_guest_package_checkout_revalidates_live_stock_before_creating_an_order(): void
    {
        $this->createPackage()->assertCreated();
        auth()->forgetGuards();
        $this->app['auth']->guard('sanctum')->forgetUser();
        $this->cream->update(['stock' => 0, 'stock_status' => 'outofstock']);

        $this->postJson('/api/v1/public/shop/checkout', [
            'items' => [
                ['product_id' => $this->serum->id, 'quantity' => 1],
                ['product_id' => $this->cream->id, 'quantity' => 1],
            ],
            'recipient_name' => 'مهمان تست', 'customer_phone' => '09121234567',
            'shipping_instance_id' => 1, 'shipping_city' => 'تهران',
            'shipping_state_code' => 'IR:THR', 'address_line' => 'خیابان تست پلاک ۱',
        ], $this->h)->assertStatus(422)->assertJsonValidationErrors(['stock']);
        $this->assertSame(0, Order::query()->count());
    }

    public function test_package_and_coupon_stack_without_exceeding_the_items_total(): void
    {
        $this->createPackage(['discount_type' => 'fixed', 'discount_value' => 50000])->assertCreated();
        // A 50% auto coupon on the same cart: 150000 coupon + 50000 package = 200000 max.
        \App\Models\Coupon::query()->create([
            'tenant_id' => $this->tenant->id, 'code' => 'HALF', 'type' => 'percent', 'amount' => 50,
            'status' => 'publish', 'auto_apply' => true,
        ]);

        $this->actingAs($this->customer, 'sanctum');
        $this->postJson('/api/v1/cart/items', ['product_id' => $this->serum->id], $this->h)->assertOk();
        $this->postJson('/api/v1/cart/items', ['product_id' => $this->cream->id], $this->h)->assertOk();

        $totals = $this->getJson('/api/v1/checkout/session', $this->h)->assertOk()->json('data.totals');
        $this->assertSame(150000, $totals['coupon_discount_minor']);
        $this->assertSame(150000, $totals['coupon']['discount_minor']);
        $this->assertSame(50000, $totals['package_discount_minor']);
        $this->assertSame(200000, $totals['discount_minor']);
        $this->assertSame(100000, $totals['subtotal_minor'] - $totals['discount_minor']);
    }

    public function test_variant_agnostic_package_uses_server_prices_of_the_selected_variants(): void
    {
        $variant = ProductVariant::query()->create([
            'tenant_id' => $this->tenant->id, 'product_id' => $this->cream->id, 'name' => 'ویژه',
            'price_minor' => 150000, 'manage_stock' => true, 'stock' => 5, 'stock_status' => 'instock', 'is_default' => true,
        ]);
        $otherVariant = ProductVariant::query()->create([
            'tenant_id' => $this->tenant->id, 'product_id' => $this->cream->id, 'name' => 'معمولی',
            'price_minor' => 100000, 'manage_stock' => true, 'stock' => 5, 'stock_status' => 'instock', 'is_default' => false,
        ]);
        $package = $this->createPackage(
            ['discount_type' => 'percentage', 'discount_value' => 10],
            [['product_id' => $this->cream->id, 'qty' => 1]],
        )->assertCreated()->json('data');
        // The public card resolves a concrete default option so its displayed price is
        // the same option that the add-to-cart action will send.
        $this->assertSame($variant->id, $package['items'][0]['product_variant_id']);
        $this->assertSame(150000, $package['items'][0]['price_minor']);

        // A product-only package item accepts either variant and values each completed
        // set using the corresponding server-quoted price, not the cheapest line price.
        $this->postJson('/api/v1/public/packages/quote', ['items' => [
            ['product_id' => $this->cream->id, 'quantity' => 1],
            ['product_id' => $this->cream->id, 'variant_id' => $otherVariant->id, 'quantity' => 1],
        ]], $this->h)->assertOk()
            ->assertJsonPath('data.subtotal_minor', 250000)
            ->assertJsonPath('data.package_discount.sets', 2)
            ->assertJsonPath('data.package_discount_minor', 25000);
    }

    public function test_variant_and_product_package_items_do_not_match_the_same_cart_unit_twice(): void
    {
        $variant = ProductVariant::query()->create([
            'tenant_id' => $this->tenant->id, 'product_id' => $this->cream->id, 'name' => 'ویژه',
            'price_minor' => 150000, 'manage_stock' => true, 'stock' => 5, 'stock_status' => 'instock',
        ]);
        $this->createPackage(
            ['discount_type' => 'percentage', 'discount_value' => 10],
            [
                ['product_id' => $this->cream->id, 'product_variant_id' => $variant->id, 'qty' => 1],
                ['product_id' => $this->cream->id, 'qty' => 1],
            ],
        )->assertCreated();

        // One variant line cannot fulfil both the pinned and wildcard item requirement.
        $this->postJson('/api/v1/public/packages/quote', ['items' => [
            ['product_id' => $this->cream->id, 'variant_id' => $variant->id, 'quantity' => 1],
        ]], $this->h)->assertOk()
            ->assertJsonPath('data.package_discount', null)
            ->assertJsonPath('data.package_discount_minor', 0);
    }

    public function test_variant_package_item_matches_its_variant_line_only(): void
    {
        ProductVariant::query()->create([
            'tenant_id' => $this->tenant->id, 'product_id' => $this->cream->id, 'name' => 'معمولی',
            'price_minor' => 100000, 'manage_stock' => true, 'stock' => 5, 'stock_status' => 'instock', 'is_default' => true,
        ]);
        $variant = ProductVariant::query()->create([
            'tenant_id' => $this->tenant->id, 'product_id' => $this->cream->id, 'name' => 'دوبل',
            'price_minor' => 150000, 'manage_stock' => true, 'stock' => 5, 'stock_status' => 'instock', 'is_default' => false,
        ]);
        $this->createPackage(
            ['discount_type' => 'percentage', 'discount_value' => 10],
            [
                ['product_id' => $this->serum->id, 'qty' => 1],
                ['product_id' => $this->cream->id, 'product_variant_id' => $variant->id, 'qty' => 1],
            ],
        )->assertCreated();

        // Base product only: not the variant the package asks for.
        $this->postJson('/api/v1/public/packages/quote', ['items' => [
            ['product_id' => $this->serum->id, 'quantity' => 1],
            ['product_id' => $this->cream->id, 'quantity' => 1],
        ]], $this->h)->assertOk()->assertJsonPath('data.package_discount_minor', 0);

        // The exact variant: discount on (200000 + 150000) at 10%.
        $this->postJson('/api/v1/public/packages/quote', ['items' => [
            ['product_id' => $this->serum->id, 'quantity' => 1],
            ['product_id' => $this->cream->id, 'variant_id' => $variant->id, 'quantity' => 1],
        ]], $this->h)->assertOk()
            ->assertJsonPath('data.subtotal_minor', 350000)
            ->assertJsonPath('data.package_discount_minor', 35000);

        // Package item payloads use product_variant_id; the public quote accepts that alias too.
        $this->postJson('/api/v1/public/packages/quote', ['items' => [
            ['product_id' => $this->serum->id, 'quantity' => 1],
            ['product_id' => $this->cream->id, 'product_variant_id' => $variant->id, 'quantity' => 1],
        ]], $this->h)->assertOk()->assertJsonPath('data.package_discount_minor', 35000);
    }

    public function test_guest_package_prepare_returns_server_priced_lines_and_rejects_stock_conflicts(): void
    {
        $package = $this->createPackage()->assertCreated()->json('data');
        $this->serum->update(['price_minor' => 215000]);
        auth()->forgetGuards();

        $prepared = $this->postJson('/api/v1/public/packages/cart-prepare', [
            'package_id' => $package['id'],
            'cart_items' => [],
        ], $this->h)->assertOk();
        $prepared->assertJsonPath('data.items.0.product_id', $this->serum->id)
            ->assertJsonPath('data.items.0.price_minor', 215000)
            ->assertJsonPath('data.items.0.quantity', 1)
            ->assertJsonPath('data.items.1.product_id', $this->cream->id)
            ->assertJsonPath('data.items.1.price_minor', 100000);
        $this->assertSame(0, Cart::query()->count(), 'Preparing a guest bundle must not mutate any persisted cart.');

        // A current guest line plus the package would exceed the live product stock.
        $this->cream->update(['stock' => 1]);
        $this->postJson('/api/v1/public/packages/cart-prepare', [
            'package_id' => $package['id'],
            'cart_items' => [['product_id' => $this->cream->id, 'quantity' => 1]],
        ], $this->h)->assertStatus(422)->assertJsonValidationErrors(['stock']);
        $this->assertSame(0, Cart::query()->count());
    }

    public function test_package_add_does_not_count_an_unrelated_saved_for_later_variant(): void
    {
        $variable = $this->product(['name' => 'محصول چندگزینه‌ای', 'slug' => 'saved-variant-package', 'type' => 'variable']);
        $selected = ProductVariant::query()->create([
            'tenant_id' => $this->tenant->id, 'product_id' => $variable->id, 'name' => 'موجود',
            'price_minor' => 120000, 'manage_stock' => true, 'stock' => 5, 'stock_status' => 'instock',
        ]);
        $saved = ProductVariant::query()->create([
            'tenant_id' => $this->tenant->id, 'product_id' => $variable->id, 'name' => 'ناموجود',
            'price_minor' => 130000, 'manage_stock' => true, 'stock' => 0, 'stock_status' => 'outofstock',
        ]);
        $package = $this->createPackage([], [[
            'product_id' => $variable->id, 'product_variant_id' => $selected->id, 'qty' => 1,
        ]])->assertCreated()->json('data');
        $cart = Cart::query()->create(['tenant_id' => $this->tenant->id, 'user_id' => $this->customer->id]);
        $savedLine = CartItem::query()->create([
            'cart_id' => $cart->id,
            'product_id' => $variable->id,
            'product_variant_id' => $saved->id,
            'line_key' => 'v'.$saved->id,
            'quantity' => 1,
            'meta' => ['save_for_later' => true],
        ]);
        $this->actingAs($this->customer, 'sanctum');

        $this->postJson('/api/v1/cart/packages/'.$package['id'], [
            'idempotency_key' => 'pkg-saved-for-later-001',
        ], $this->h)->assertOk();

        $this->assertTrue((bool) $savedLine->fresh()->meta['save_for_later']);
        $this->assertSame(1, $savedLine->fresh()->quantity);
        $this->assertSame(1, CartItem::query()->where('cart_id', $cart->id)->where('product_variant_id', $selected->id)->value('quantity'));
    }

    public function test_signed_in_package_add_uses_current_prices_and_is_idempotent(): void
    {
        $package = $this->createPackage()->assertCreated()->json('data');
        $this->serum->update(['price_minor' => 215000]);
        $this->actingAs($this->customer, 'sanctum');
        $payload = ['idempotency_key' => 'pkg-add-test-001'];

        $added = $this->postJson('/api/v1/cart/packages/'.$package['id'], $payload, $this->h)->assertOk();
        $added->assertJsonPath('data.pricing.subtotal_minor', 315000)
            ->assertJsonPath('data.package_discount_minor', 31500);
        $cart = Cart::query()->where('tenant_id', $this->tenant->id)->where('user_id', $this->customer->id)->firstOrFail();
        $this->assertSame(2, CartItem::query()->where('cart_id', $cart->id)->count());
        $this->assertSame([1, 1], CartItem::query()->where('cart_id', $cart->id)->orderBy('product_id')->pluck('quantity')->all());

        // A network retry with the same key must not add the bundle twice.
        $this->postJson('/api/v1/cart/packages/'.$package['id'], $payload, $this->h)->assertOk();
        $this->assertSame(2, CartItem::query()->where('cart_id', $cart->id)->count());
        $this->assertSame([1, 1], CartItem::query()->where('cart_id', $cart->id)->orderBy('product_id')->pluck('quantity')->all());

        // Reusing the key for a different request is a conflict, not an ambiguous replay.
        $this->postJson('/api/v1/cart/packages/'.$package['id'], $payload + ['quantity' => 2], $this->h)->assertStatus(409);
        $this->assertSame([1, 1], CartItem::query()->where('cart_id', $cart->id)->orderBy('product_id')->pluck('quantity')->all());
    }

    public function test_signed_in_package_add_rolls_back_all_lines_after_a_mid_write_failure(): void
    {
        $package = $this->createPackage()->assertCreated()->json('data');
        $this->actingAs($this->customer, 'sanctum');
        $writes = 0;
        CartItem::creating(function (CartItem $line) use (&$writes): void {
            $writes++;
            if ($writes === 2) {
                throw new \RuntimeException('Simulated package line insert failure.');
            }
        });

        $this->postJson('/api/v1/cart/packages/'.$package['id'], [
            'idempotency_key' => 'pkg-add-rollback-001',
        ], $this->h)->assertServerError();

        $cart = Cart::query()->where('tenant_id', $this->tenant->id)->where('user_id', $this->customer->id)->firstOrFail();
        $this->assertSame(2, $writes);
        $this->assertSame(0, CartItem::query()->where('cart_id', $cart->id)->count(), 'The transaction must undo the first inserted line.');
        $this->assertArrayNotHasKey('package_add_requests', $cart->fresh()->meta ?? []);
    }

    public function test_package_quote_and_prepare_respect_product_stock_status(): void
    {
        $package = $this->createPackage()->assertCreated()->json('data');
        $this->serum->update(['stock_status' => 'outofstock']);

        $this->getJson('/api/v1/public/packages', $this->h)->assertOk()
            ->assertJsonPath('data.items.0.id', $package['id'])
            ->assertJsonPath('data.items.0.is_available', false);

        auth()->forgetGuards();
        $this->postJson('/api/v1/public/packages/cart-prepare', ['package_id' => $package['id']], $this->h)
            ->assertStatus(422)->assertJsonValidationErrors(['package']);
    }

    public function test_package_quote_and_prepare_aggregate_duplicate_lines_for_stock(): void
    {
        $package = $this->createPackage([], [
            ['product_id' => $this->serum->id, 'qty' => 1],
            ['product_id' => $this->serum->id, 'qty' => 1],
        ])->assertCreated()->json('data');
        $this->serum->update(['stock' => 1]);

        $this->getJson('/api/v1/public/packages', $this->h)->assertOk()
            ->assertJsonPath('data.items.0.id', $package['id'])
            ->assertJsonPath('data.items.0.is_available', false)
            ->assertJsonPath('data.items.0.items.0.is_available', false)
            ->assertJsonPath('data.items.0.items.1.is_available', false);

        auth()->forgetGuards();
        $this->postJson('/api/v1/public/packages/cart-prepare', ['package_id' => $package['id']], $this->h)
            ->assertStatus(422)->assertJsonValidationErrors(['stock']);
    }

    public function test_package_with_no_available_variants_never_quotes_a_sold_out_fallback(): void
    {
        $variable = $this->product(['name' => 'چای متغیر', 'slug' => 'variable-tea', 'price_minor' => 100000]);
        ProductVariant::query()->create([
            'tenant_id' => $this->tenant->id, 'product_id' => $variable->id, 'name' => 'کوچک',
            'price_minor' => 90000, 'manage_stock' => true, 'stock' => 0, 'stock_status' => 'outofstock', 'is_default' => true,
        ]);
        ProductVariant::query()->create([
            'tenant_id' => $this->tenant->id, 'product_id' => $variable->id, 'name' => 'بزرگ',
            'price_minor' => 150000, 'manage_stock' => true, 'stock' => 0, 'stock_status' => 'outofstock',
        ]);
        $package = $this->createPackage([], [['product_id' => $variable->id, 'qty' => 1]])
            ->assertCreated()->json('data');

        $this->assertFalse($package['is_available']);
        $this->assertNull($package['items'][0]['product_variant_id']);
        auth()->forgetGuards();
        $this->getJson('/api/v1/public/packages', $this->h)->assertOk()
            ->assertJsonPath('data.items.0.is_available', false);
        $this->postJson('/api/v1/public/packages/cart-prepare', [
            'package_id' => $package['id'],
        ], $this->h)->assertStatus(422)->assertJsonValidationErrors(['package']);
    }

    public function test_fixed_package_discount_is_capped_per_completed_set_and_stacks_with_multiple_variant_prices(): void
    {
        $variable = $this->product(['name' => 'قهوه متغیر', 'slug' => 'variable-coffee', 'price_minor' => 100000]);
        $cheap = ProductVariant::query()->create([
            'tenant_id' => $this->tenant->id, 'product_id' => $variable->id, 'name' => 'تک‌نفره',
            'price_minor' => 10000, 'manage_stock' => false, 'stock_status' => 'instock',
        ]);
        $premium = ProductVariant::query()->create([
            'tenant_id' => $this->tenant->id, 'product_id' => $variable->id, 'name' => 'ویژه',
            'price_minor' => 100000, 'manage_stock' => false, 'stock_status' => 'instock',
        ]);
        $this->createPackage(
            ['discount_type' => 'fixed', 'discount_value' => 30000],
            [['product_id' => $variable->id, 'qty' => 1]],
        )->assertCreated();
        auth()->forgetGuards();

        // Highest-priced units are assigned first; the two 10,000-minor units cap their
        // fixed discount at their own set total rather than consuming an impossible 30,000.
        $this->postJson('/api/v1/public/packages/quote', ['items' => [
            ['product_id' => $variable->id, 'variant_id' => $cheap->id, 'quantity' => 2],
            ['product_id' => $variable->id, 'variant_id' => $premium->id, 'quantity' => 2],
        ]], $this->h)->assertOk()
            ->assertJsonPath('data.package_discount.sets', 4)
            ->assertJsonPath('data.package_discount_minor', 80000);
    }

    public function test_checkout_reprices_a_package_and_recalculates_its_discount_from_live_catalog_data(): void
    {
        $package = $this->createPackage()->assertCreated()->json('data');
        $this->actingAs($this->customer, 'sanctum');
        $this->postJson('/api/v1/cart/packages/'.$package['id'], [
            'idempotency_key' => 'pkg-live-price-recheck-001',
        ], $this->h)->assertOk();

        // The shopper cannot lock in the package card's old price. Checkout recomputes
        // both the subtotal and percentage discount using today's catalogue values.
        $this->serum->update(['price_minor' => 250000]);
        $order = $this->postJson('/api/v1/checkout', [
            'shipping_address' => 'تهران', 'customer_phone' => '09121234567', 'recipient_name' => 'خریدار',
            'address_line' => 'خیابان', 'shipping_instance_id' => 1, 'shipping_state_code' => 'IR:TE', 'shipping_city' => 'تهران',
        ], $this->h)->assertCreated()->json('data');

        $this->assertSame(350000, (int) $order['subtotal_minor']);
        $this->assertSame(35000, (int) $order['discount_minor']);
        $this->assertSame(365000, (int) $order['total_minor']);
        $this->assertSame(35000, (int) Order::query()->findOrFail($order['id'])->meta['package_discount']['discount_minor']);
    }

    public function test_checkout_revalidates_stock_status_flags_after_package_addition(): void
    {
        $package = $this->createPackage()->assertCreated()->json('data');
        $this->actingAs($this->customer, 'sanctum');
        $this->postJson('/api/v1/cart/packages/'.$package['id'], [
            'idempotency_key' => 'pkg-stock-recheck-001',
        ], $this->h)->assertOk();
        $this->serum->update(['stock_status' => 'outofstock']);

        $this->postJson('/api/v1/checkout', [
            'shipping_address' => 'تهران', 'customer_phone' => '09121234567', 'recipient_name' => 'خریدار',
            'address_line' => 'خیابان', 'shipping_instance_id' => 1, 'shipping_state_code' => 'IR:TE', 'shipping_city' => 'تهران',
        ], $this->h)->assertStatus(422)->assertJsonValidationErrors(['stock']);
        $this->assertSame(0, Order::query()->count());
    }
}
