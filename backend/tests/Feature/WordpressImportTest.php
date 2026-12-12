<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Brand;
use App\Models\BuilderTemplate;
use App\Models\CmsPage;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderReturn;
use App\Models\Product;
use App\Models\ProductReview;
use App\Models\ProductStory;
use App\Models\SupportTicket;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WalletLedger;
use App\Models\WordpressImportQueue;
use App\Models\WordpressRedirect;
use App\Services\Reports\OrderReports;
use App\Services\WordpressImport\RemoteAssetFetcher;
use App\Services\WordpressImport\SafeRemoteFetcher;
use App\Services\WordpressImport\WordpressImportResources;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class WordpressImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_story_import_preserves_slides_and_keeps_them_when_reimport_omits_slides(): void
    {
        [$admin] = $this->operator();
        $this->actingAs($admin, 'sanctum');
        $jobId = $this->postJson('/api/v1/import/wordpress/start', [
            'source_url' => 'https://example.com',
            'currency' => 'IRR',
            'download_media' => false,
        ])->assertCreated()->json('data.id');
        $slides = [
            ['media_url' => 'https://example.com/one.webp', 'media_type' => 'image', 'duration' => 4],
            ['media_url' => 'https://example.com/two.webm', 'media_type' => 'video', 'duration' => 8, 'link_url' => '/product/test'],
        ];
        $story = ['source_id' => 'story-1', 'title' => 'Story', 'media_url' => 'https://example.com/cover.webp'];
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/upload', ['stories' => [$story + ['slides' => $slides]]])->assertOk();
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/run', ['limit' => 50])->assertOk()->assertJsonPath('data.progress.totals.failed', 0);
        $this->assertSame($slides, ProductStory::query()->where('tenant_id', $admin->tenant_id)->firstOrFail()->slides);
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/upload', ['stories' => [$story]])->assertOk();
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/run', ['limit' => 50])->assertOk()->assertJsonPath('data.progress.totals.failed', 0);
        $this->assertSame($slides, ProductStory::query()->where('tenant_id', $admin->tenant_id)->firstOrFail()->slides);
        $invalid = [['media_url' => 'https://example.com/invalid.webp', 'duration' => 61]];
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/upload', ['stories' => [$story + ['slides' => $invalid]]])->assertOk();
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/run', ['limit' => 50])->assertOk()->assertJsonPath('data.progress.totals.failed', 1);
        $this->assertSame($slides, ProductStory::query()->where('tenant_id', $admin->tenant_id)->firstOrFail()->slides);
    }

    public function test_sample_fixture_imports_catalog_content_orders_and_is_idempotent(): void
    {
        Storage::fake('public');
        Http::fake();
        [$admin] = $this->operator();
        $fixture = json_decode((string) file_get_contents(base_path('tests/Fixtures/wordpress/parisma-sample.json')), true);

        $jobId = $this->actingAs($admin, 'sanctum')
            ->postJson('/api/v1/import/wordpress/start', [
                'source_url' => 'https://parisma.ir/',
                'currency' => 'IRT',
                'price_multiplier' => 1,
                'publish_content' => false,
            ])->assertCreated()
            ->json('data.id');

        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/upload', $fixture)
            ->assertOk()
            ->assertJsonPath('data.accepted', 10);

        $done = $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/run', ['limit' => 50])
            ->assertOk()
            ->json('data');
        $this->assertSame('completed', $done['status']);
        $this->assertSame(0, $done['progress']['totals']['failed']);
        $this->assertSame(1, $done['stats']['sales_orders']);
        $this->assertSame(198000, $done['stats']['revenue_minor']);
        $this->assertSame('2026-03', $done['stats']['by_period'][0]['period']);
        $this->assertSame(198000, $done['stats']['snapshots'][0]['revenue_minor']);

        $product = Product::query()->where('slug', 'rose-lipstick')->firstOrFail();
        $this->assertSame('رژ لب رز', $product->name);
        $this->assertSame(120000, $product->price_minor);
        $this->assertSame(99000, $product->sale_price_minor);
        $this->assertTrue($product->is_hidden);
        $this->assertSame('draft', $product->status);
        $this->assertCount(2, $product->variants);
        $this->assertSame('LIP-ROSE-1', $product->variants[0]->sku);
        $this->assertNotNull($product->image_url);
        $this->assertSame('رژ لب', $product->category?->name);
        $this->assertSame('آرایش صورت', $product->category?->parent?->name);
        $this->assertTrue($product->tags()->where('slug', 'new')->exists());

        $order = Order::query()->where('number', 'WP-5001')->firstOrFail();
        $this->assertSame('completed', $order->status);
        $this->assertSame(198000, $order->total_minor);
        $this->assertSame('سارا کریمی', $order->user?->name);
        $this->assertSame('customer', $order->user?->role);
        $this->assertSame('2026-03-15', $order->created_at?->format('Y-m-d'));
        $this->assertSame(2, (int) $order->items()->first()?->quantity);
        $this->assertSame($product->id, $order->items()->first()?->product_id);

        $page = CmsPage::query()->where('slug', 'about-parisma')->firstOrFail();
        $this->assertFalse($page->published);
        $this->assertSame('html', $page->builder_draft['sections'][0]['columns'][0]['widgets'][1]['type']);
        $this->assertStringContainsString('پریسما', $page->builder_draft['sections'][0]['columns'][0]['widgets'][1]['props']['html']);

        $post = BlogPost::query()->where('slug', 'spring-skin')->firstOrFail();
        $this->assertSame('draft', $post->status);
        $this->assertSame('زیبایی', $post->category?->name);

        $header = BuilderTemplate::query()->where('kind', 'header')->firstOrFail();
        $this->assertNull($header->published);
        $encoded = json_encode($header->draft, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
        $this->assertStringContainsString('فروشگاه|/shop', (string) $encoded);
        $this->assertStringContainsString('رژ لب|/product-category/lipstick', (string) $encoded);

        Http::assertNothingSent();

        $this->patchJson('/api/v1/import/wordpress/jobs/'.$jobId, [
            'publish_content' => true,
        ])->assertOk();
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/upload', $fixture)->assertOk();
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/run', ['limit' => 50])->assertOk()
            ->assertJsonPath('data.status', 'completed');

        $this->assertSame(1, Product::query()->where('tenant_id', $admin->tenant_id)->count());
        $this->assertSame(1, Order::query()->where('tenant_id', $admin->tenant_id)->count());
        $product->refresh();
        $this->assertSame('publish', $product->status);
        $this->assertFalse($product->is_hidden);

        $report = app(OrderReports::class)->buildReport(
            (int) $admin->tenant_id,
            strtotime('2026-03-01'),
            strtotime('2026-03-31 23:59:59'),
            'month',
            OrderReports::salesStatuses(),
        );
        $this->assertSame(1, $report['summary']['order_count']);
        $this->assertSame(198000, $report['summary']['revenue']);
    }

    public function test_dry_run_and_private_probe_do_not_write_or_fetch(): void
    {
        Http::fake();
        [$admin] = $this->operator();
        $this->actingAs($admin, 'sanctum');

        $this->postJson('/api/v1/import/wordpress/probe', [
            'source_url' => 'http://127.0.0.1/wp-json',
        ])->assertStatus(422);
        $this->postJson('/api/v1/import/wordpress/probe', [
            'source_url' => 'http://169.254.169.254/latest/meta-data',
        ])->assertStatus(422);

        $jobId = $this->postJson('/api/v1/import/wordpress/start', [
            'source_url' => 'https://parisma.ir',
            'dry_run' => true,
        ])->assertCreated()->json('data.id');

        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/batches', [
            'resource' => 'woo_products',
            'items' => [[
                'external_id' => '9',
                'name' => 'کرم',
                'price' => '10',
                'images' => [['url' => 'http://127.0.0.1/secret.jpg']],
            ]],
        ])->assertOk();

        // A blocked image host is a per-item warning (the product itself is importable),
        // so the dry run completes and reports the host instead of failing the item.
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/run', ['limit' => 10])
            ->assertOk()
            ->assertJsonPath('data.status', 'completed');
        $this->assertStringContainsString(
            'not allowed',
            (string) \App\Models\WordpressImportItem::query()->where('job_id', $jobId)->value('message')
        );

        $this->assertSame(0, Product::query()->count());
        Http::assertNothingSent();
    }

    public function test_plugin_token_can_ping(): void
    {
        [$admin] = $this->operator();
        $plain = $admin->createToken('wordpress-import:parisma', ['wordpress-import'])->plainTextToken;

        $this->withToken($plain)->postJson('/api/v1/import/wordpress/ping', [])
            ->assertOk()
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.status', 'ready');
    }

    public function test_plugin_token_is_limited_to_import_and_batches_are_resumed(): void
    {
        Storage::fake('public');
        [$admin] = $this->operator();
        $plain = $admin->createToken('wordpress-import:parisma', ['wordpress-import'])->plainTextToken;

        $this->withToken($plain)->getJson('/api/v1/auth/user')->assertForbidden();
        $this->withToken($plain)->postJson('/api/v1/import/wordpress/tokens', [
            'name' => 'another',
        ])->assertForbidden();

        $created = $this->withToken($plain)->postJson('/api/v1/import/wordpress/ingest', [
            'source_url' => 'https://parisma.ir',
            'resource' => 'products',
            'currency' => 'IRT',
            'items' => [[
                'external_id' => 'bad',
            ], [
                'external_id' => 'ok',
                'name' => 'سرم',
                'regular_price' => '50000',
                'status' => 'publish',
            ]],
        ])->assertCreated();
        $jobId = $created->json('data.job.id');

        $this->withToken($plain)->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/run', ['limit' => 10])
            ->assertOk()
            ->assertJsonPath('data.progress.totals.failed', 1)
            ->assertJsonPath('data.status', 'completed_with_errors');
        $this->assertSame(1, Product::query()->count());

        $this->withToken($plain)->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/batches', [
            'resource' => 'products',
            'items' => [[
                'external_id' => 'bad',
                'name' => 'اصلاح‌شده',
                'regular_price' => '1000',
            ]],
        ])->assertOk();
        $this->withToken($plain)->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/retry')->assertOk();
        $this->withToken($plain)->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/resume', ['limit' => 10])
            ->assertOk()
            ->assertJsonPath('data.status', 'completed')
            ->assertJsonPath('data.progress.totals.failed', 0);
        $this->assertSame(2, Product::query()->count());
    }

    public function test_media_download_stays_on_the_allowlist(): void
    {
        Storage::fake('public');
        $jpeg = base64_decode('/9j/4AAQSkZJRgABAQEASABIAAD/2wBDAP//////////////////////////////////////////////////////////////////////////////////////2wBDAf//////////////////////////////////////////////////////////////////////////////////////wAARCAABAAEDASIAAhEBAxEB/8QAFQABAQAAAAAAAAAAAAAAAAAAAAb/xAAUEAEAAAAAAAAAAAAAAAAAAAAA/8QAFQEBAQAAAAAAAAAAAAAAAAAAAAX/xAAUEQEAAAAAAAAAAAAAAAAAAAAA/9oADAMBAAIQAxAAAAGf/9k=');
        $this->app->instance(RemoteAssetFetcher::class, new SafeRemoteFetcher(fn (string $host): array => ['93.184.216.34']));
        Http::fake([
            'https://parisma.ir/*' => Http::response($jpeg, 200, ['Content-Type' => 'image/jpeg']),
            'https://evil.example/*' => Http::response($jpeg, 200, ['Content-Type' => 'image/jpeg']),
        ]);
        [$admin] = $this->operator();
        $this->actingAs($admin, 'sanctum');
        $jobId = $this->postJson('/api/v1/import/wordpress/start', [
            'source_url' => 'https://parisma.ir',
            'media_hosts' => ['cdn.example'],
            'publish_content' => true,
        ])->json('data.id');

        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/batches', [
            'resource' => 'media',
            'items' => [[
                'external_id' => 'img-1',
                'url' => 'https://parisma.ir/wp-content/uploads/rose.jpg',
                'alt' => 'رژ',
            ], [
                'external_id' => 'img-2',
                'url' => 'https://evil.example/secret.jpg',
            ]],
        ])->assertOk();
        $result = $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/run', ['limit' => 10])
            ->assertOk()
            ->json('data');

        $this->assertSame(1, $result['progress']['totals']['failed']);
        $this->assertSame(1, $result['progress']['totals']['done']);
        Http::assertSent(fn ($request) => str_contains($request->url(), 'parisma.ir'));
        Http::assertNotSent(fn ($request) => str_contains($request->url(), 'evil.example'));
    }

    public function test_customer_email_from_another_tenant_is_not_taken_over(): void
    {
        [$admin, $tenant] = $this->operator();
        $other = $this->createTenant(['domain' => 'other.test', 'slug' => 'other-shop']);
        User::factory()->create([
            'tenant_id' => $other->id,
            'email' => 'shared@example.com',
            'name' => 'Other tenant',
            'role' => 'customer',
        ]);
        $this->actingAs($admin, 'sanctum');
        $jobId = $this->postJson('/api/v1/import/wordpress/start', [
            'source_url' => 'https://parisma.ir',
        ])->json('data.id');
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/batches', [
            'resource' => 'customers',
            'items' => [[
                'external_id' => '77',
                'name' => 'مشتری پریسما',
                'email' => 'shared@example.com',
            ]],
        ]);
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/run', ['limit' => 5])->assertOk();

        $this->assertSame('Other tenant', User::query()->where('email', 'shared@example.com')->firstOrFail()->name);
        $imported = User::query()->where('tenant_id', $tenant->id)->where('role', 'customer')->firstOrFail();
        $this->assertStringEndsWith('@import.webino.invalid', $imported->email);
        $this->assertSame('مشتری پریسما', $imported->name);
    }

    public function test_ping_advertises_plugin_resources_and_full_payload_imports(): void
    {
        Storage::fake('public');
        Http::fake();
        [$admin] = $this->operator();
        $this->actingAs($admin, 'sanctum');

        $ping = $this->postJson('/api/v1/import/wordpress/ping')->assertOk()->json('data');
        $this->assertSame(WordpressImportResources::SCHEMA, $ping['schema']);
        foreach (['brands', 'coupons', 'reviews', 'redirects', 'settings', 'elementor_templates', 'staff', 'waiting_list', 'permalinks', 'review_queue'] as $resource) {
            $this->assertContains($resource, $ping['resources']);
        }

        $this->postJson('/api/v1/import/wordpress/ping', [], [
            'X-Webino-Import-Schema' => 'webino.wordpress.import.v0',
        ])->assertStatus(422);

        $jobId = $this->postJson('/api/v1/import/wordpress/start', [
            'source_url' => 'https://parisma.ir',
            'currency' => 'IRT',
            'publish_content' => false,
            'mode' => 'full',
            'resources' => ['pages'],
        ])->assertCreated()->json('data.id');
        $this->assertNull($this->getJson('/api/v1/import/wordpress/jobs/'.$jobId)->json('data.options.resources'));

        $document = [
            'version' => 1,
            'sections' => [[
                'id' => 'sec_plugin',
                'columns' => [[
                    'id' => 'col_plugin',
                    'span' => 12,
                    'widgets' => [[
                        'id' => 'w_heading',
                        'type' => 'heading',
                        'props' => ['text' => 'از افزونه', 'tag' => 'h1'],
                    ], [
                        'id' => 'w_unmapped',
                        'type' => 'html',
                        'props' => ['html' => '<div data-webino-unmapped="google_maps">نقشه</div>'],
                    ]],
                ]],
            ]],
        ];
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/upload', [
            'brands' => [[
                'source_id' => 'brand-1',
                'name' => 'پریسما',
                'slug' => 'parisma',
            ]],
            'products' => [[
                'source_id' => 'prod-1',
                'name' => 'رژ برند',
                'slug' => 'brand-lipstick',
                'regular_price' => '1000',
                'status' => 'publish',
                'brand_external_ids' => ['brand-1'],
                'permalink' => 'https://parisma.ir/product/brand-lipstick',
            ]],
            'coupons' => [[
                'source_id' => 'coupon-1',
                'code' => 'ROSE10',
                'discount_type' => 'percent',
                'amount' => '10',
                'status' => 'publish',
            ]],
            'pages' => [[
                'source_id' => 'page-1',
                'title' => 'خانه المنتور',
                'slug' => 'elementor-home',
                'status' => 'publish',
                'permalink' => 'https://parisma.ir/elementor-home',
                'content' => '<p>plain post_content</p>',
                'document' => $document,
                '_elementor_data' => [[
                    'id' => 'sec-old',
                    'elType' => 'section',
                    'elements' => [[
                        'id' => 'h-old',
                        'elType' => 'widget',
                        'widgetType' => 'heading',
                        'settings' => ['title' => 'نباید برنده شود'],
                    ]],
                ]],
            ]],
            'reviews' => [[
                'source_id' => 'rev-1',
                'product_source_id' => 'prod-1',
                'author' => 'مریم',
                'content' => 'عالی بود',
                'rating' => 5,
                'status' => '1',
            ]],
            'redirects' => [[
                'source_id' => 'rank-math-1',
                'source' => 'rank_math',
                'from' => '/old-shop',
                'to' => '/shop',
                'code' => 301,
                'status' => 'active',
            ]],
            'settings' => [[
                'source_id' => 'store',
                'store' => [
                    'address' => 'خیابان ولیعصر',
                    'city' => 'تهران',
                    'currency' => 'IRT',
                ],
                'tax_rates' => [[
                    'tax_rate' => '9.0000',
                    'tax_rate_name' => 'VAT',
                ]],
                'payments' => [[
                    'id' => 'zarinpal',
                    'title' => 'زرین‌پال',
                    'enabled' => true,
                    'settings' => ['merchant' => 'secret-merchant'],
                ]],
                'pwa' => ['name' => 'Parisma'],
            ]],
            'staff' => [[
                'source_id' => 'staff-1',
                'email' => 'editor@parisma.test',
                'name' => 'ویرایشگر',
                'roles' => ['editor'],
                'invite' => true,
                'password_exported' => false,
                'password' => 'secret-from-wp',
            ]],
            'waiting_list' => [[
                'source_id' => 'yith-1',
                'product_source_id' => 'prod-1',
                'email' => 'wait@parisma.test',
            ]],
            'permalinks' => [[
                'source_id' => 'product:prod-1',
                'entity' => 'products',
                'object_source_id' => 'prod-1',
                'slug' => 'brand-lipstick',
                'path' => '/product/brand-lipstick',
            ]],
            'review_queue' => [[
                'source_id' => 'wallet:1',
                'kind' => 'wallet',
                'needs_mapping' => true,
                'record' => ['id' => 1, 'amount' => 500],
            ]],
        ])->assertOk();

        $done = $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/run', ['limit' => 50])
            ->assertOk()
            ->json('data');
        $this->assertSame('completed', $done['status']);
        $this->assertSame(0, $done['progress']['totals']['failed']);

        $page = CmsPage::query()->where('slug', 'elementor-home')->firstOrFail();
        $this->assertFalse($page->published);
        $opened = $this->getJson('/api/v1/builder/pages/'.$page->id)->assertOk()->json('data.document');
        $this->assertSame('heading', $opened['sections'][0]['columns'][0]['widgets'][0]['type']);
        $this->assertSame('از افزونه', $opened['sections'][0]['columns'][0]['widgets'][0]['props']['text']);
        $this->assertStringContainsString('data-webino-unmapped', $opened['sections'][0]['columns'][0]['widgets'][1]['props']['html']);

        $product = Product::query()->where('slug', 'brand-lipstick')->firstOrFail();
        $this->assertTrue($product->brands()->where('slug', 'parisma')->exists());
        $this->assertSame(1, Brand::query()->count());
        $this->assertSame('draft', Coupon::query()->where('code', 'ROSE10')->firstOrFail()->status);
        $review = ProductReview::query()->firstOrFail();
        $this->assertSame('approved', $review->status);
        $this->assertSame($product->id, $review->product_id);
        $this->assertSame('/old-shop', WordpressRedirect::query()->where('kind', 'redirect')->firstOrFail()->from_path);
        $this->assertSame('/product/brand-lipstick', WordpressRedirect::query()->where('kind', 'permalink')->firstOrFail()->to_path);

        $staff = User::query()->where('email', 'editor@parisma.test')->firstOrFail();
        $this->assertTrue($staff->password_must_change);
        $this->assertFalse(Hash::check('secret-from-wp', $staff->password));
        $this->assertTrue(WordpressImportQueue::query()->where('resource', 'waiting_list')->exists());
        $this->assertTrue(WordpressImportQueue::query()->where('resource', 'review_queue')->where('status', 'needs_mapping')->exists());
        $this->assertNotEmpty($done['summary']['needs_mapping'] ?? null);

        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/upload', [
            'pages' => [[
                'source_id' => 'page-1',
                'title' => 'خانه المنتور',
                'slug' => 'elementor-home',
                'document' => $document,
            ]],
        ])->assertOk();
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/run', ['limit' => 20])->assertOk();
        $this->assertSame(1, CmsPage::query()->where('slug', 'elementor-home')->count());
    }

    public function test_selective_import_skips_unselected_resources(): void
    {
        [$admin] = $this->operator();
        $this->actingAs($admin, 'sanctum');
        $jobId = $this->postJson('/api/v1/import/wordpress/start', [
            'source_url' => 'https://parisma.ir',
            'mode' => 'selective',
            'resources' => ['pages'],
        ])->assertCreated()->json('data.id');

        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/batches', [
            'resource' => 'products',
            'items' => [[
                'external_id' => 'skip-me',
                'name' => 'نباید بیاید',
                'regular_price' => '10',
            ]],
        ])->assertOk();
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/batches', [
            'resource' => 'pages',
            'items' => [[
                'external_id' => 'only-page',
                'title' => 'فقط برگه',
                'slug' => 'only-page',
            ]],
        ], ['X-Webino-Idempotency-Key' => 'batch-pages-1'])->assertOk();
        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/batches', [
            'resource' => 'pages',
            'items' => [[
                'external_id' => 'duplicate-page',
                'title' => 'تکرار',
            ]],
        ], ['X-Webino-Idempotency-Key' => 'batch-pages-1'])->assertOk();

        $done = $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/run', ['limit' => 20])
            ->assertOk()
            ->json('data');
        $this->assertSame('completed', $done['status']);
        $this->assertSame(0, Product::query()->count());
        $this->assertSame(1, CmsPage::query()->count());
        $this->assertSame('only-page', CmsPage::query()->firstOrFail()->slug);
    }

    public function test_review_queue_applies_wallet_tickets_returns_and_keeps_settings_slices(): void
    {
        [$admin] = $this->operator();
        $this->actingAs($admin, 'sanctum');
        $jobId = $this->postJson('/api/v1/import/wordpress/start', [
            'source_url' => 'https://parisma.ir',
            'currency' => 'IRT',
        ])->assertCreated()->json('data.id');

        $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/upload', [
            'customers' => [[
                'source_id' => '42',
                'email' => 'wallet@parisma.test',
                'name' => 'کیف',
            ]],
            'orders' => [[
                'source_id' => '77',
                'status' => 'completed',
                'total' => '1000',
                'customer_source_id' => '42',
                'line_items' => [[
                    'name' => 'کالا',
                    'quantity' => 1,
                    'total' => '1000',
                ]],
            ]],
            'review_queue' => [[
                'source_id' => 'wallet:9',
                'kind' => 'wallet',
                'needs_mapping' => true,
                'record' => [
                    'id' => 9,
                    'user_id' => 42,
                    'direction' => 'credit',
                    'amount' => '1500',
                    'reason' => 'topup',
                    'note' => 'migrated',
                ],
            ], [
                'source_id' => 'tickets:3',
                'kind' => 'tickets',
                'record' => [
                    'id' => 3,
                    'user_id' => 42,
                    'subject' => 'پیگیری سفارش',
                    'status' => 'open',
                ],
            ], [
                'source_id' => 'returns:4',
                'kind' => 'returns',
                'record' => [
                    'id' => 4,
                    'order_id' => 77,
                    'item_name' => 'کالا',
                    'qty' => 1,
                    'reason' => 'آسیب',
                    'status' => 'requested',
                ],
            ], [
                'source_id' => 'wallet:orphan',
                'kind' => 'wallet',
                'record' => [
                    'id' => 10,
                    'user_id' => 999,
                    'direction' => 'credit',
                    'amount' => '20',
                ],
            ]],
            'settings' => [[
                'source_id' => 'shop',
                // pwa/notify now map straight onto shop settings; swatches still need review.
                'pwa' => ['name' => 'Parisma'],
                'notify' => ['email' => true],
                'swatches' => [['attribute' => 'color', 'term' => 'red', 'value' => '#f00']],
            ]],
        ])->assertOk();

        $done = $this->postJson('/api/v1/import/wordpress/jobs/'.$jobId.'/run', ['limit' => 50])
            ->assertOk()
            ->json('data');
        $this->assertSame('completed', $done['status']);
        $this->assertSame(1500, (int) User::query()->where('email', 'wallet@parisma.test')->firstOrFail()->wallet_balance_minor);
        $this->assertSame(1, WalletLedger::query()->count());
        $this->assertSame('applied', WordpressImportQueue::query()->where('external_id', 'wallet:9')->firstOrFail()->status);
        $this->assertSame('پیگیری سفارش', SupportTicket::query()->firstOrFail()->subject);
        $this->assertSame('requested', OrderReturn::query()->firstOrFail()->status);
        $this->assertSame('needs_mapping', WordpressImportQueue::query()->where('external_id', 'wallet:orphan')->firstOrFail()->status);

        $this->assertSame('Parisma', app(\App\Services\Modules\ModuleSettingsService::class)->get((int) \App\Models\Tenant::query()->value('id'), 'settings', 'shop.pwa', [])['name'] ?? null);

        $pending = $this->getJson('/api/v1/import/wordpress/review-queue?status=pending')->assertOk()->json('data');
        $types = array_column($pending, 'type');
        $this->assertContains('settings_slice', $types);
        $this->assertContains('wallet', $types);
        $slice = collect($pending)->firstWhere('type', 'settings_slice');
        $this->assertNotEmpty($slice['payload_preview']);
        $this->assertFalse($slice['can_apply']);
        $this->patchJson('/api/v1/import/wordpress/review-queue/'.$slice['id'], ['status' => 'dismissed'])
            ->assertOk()
            ->assertJsonPath('data.status', 'dismissed');
        $orphan = collect($pending)->first(fn ($row) => $row['external_id'] === 'wallet:orphan');
        $this->assertTrue($orphan['can_apply']);
        $this->patchJson('/api/v1/import/wordpress/review-queue/'.$orphan['id'], ['status' => 'reviewed'])->assertOk();
        $this->postJson('/api/v1/import/wordpress/review-queue/'.$orphan['id'].'/apply')->assertStatus(422);
    }

    /** @return array{0: User, 1: Tenant} */
    private function operator(): array
    {
        $tenant = $this->createTenant(['domain' => 'localhost', 'slug' => 'parisma', 'default_currency' => 'IRT']);
        $this->enableSubmodule($tenant->id, 'cms', 'pages');
        $admin = User::factory()->create([
            'tenant_id' => $tenant->id,
            'role' => 'admin',
        ]);

        return [$admin, $tenant];
    }
}
