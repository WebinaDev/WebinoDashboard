<?php

namespace Tests\Feature;

use App\Models\BuilderRevision;
use App\Models\CmsPage;
use App\Models\User;
use App\Services\Builder\BuilderSitePack;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Tests\TestCase;

class SitePageImportTest extends TestCase
{
    use RefreshDatabase;

    public function test_artisan_dry_run_import_export_and_backup(): void
    {
        $tenant = $this->createTenant(['domain' => 'attlabel.ir', 'slug' => 'att-label']);
        $this->enableSubmodule($tenant->id, 'cms', 'pages');

        $doc = [
            'version' => 1,
            'sections' => [[
                'id' => 'sec_home',
                'columns' => [[
                    'id' => 'col_home',
                    'span' => 12,
                    'widgets' => [[
                        'id' => 'w_heading',
                        'type' => 'heading',
                        'props' => ['text' => 'ات لیبل', 'tag' => 'h1'],
                    ]],
                ]],
            ]],
        ];
        $pack = [
            'format' => BuilderSitePack::FORMAT,
            'site' => 'att-label',
            'pages' => [[
                'slug' => 'home',
                'title' => 'خانه',
                'document' => $doc,
                'publish' => true,
            ]],
            'templates' => [[
                'kind' => 'header',
                'title' => 'هدر',
                'document' => $doc,
                'publish' => false,
            ]],
        ];
        $file = tempnam(sys_get_temp_dir(), 'pack').'.json';
        file_put_contents($file, json_encode($pack));

        $dry = Artisan::call('site:page-import', [
            'site' => 'attlabel.ir',
            'file' => $file,
            '--dry-run' => true,
        ]);
        $this->assertSame(0, $dry);
        $this->assertSame(0, CmsPage::query()->count());

        $this->assertSame(0, Artisan::call('site:page-import', [
            'site' => 'att-label',
            'file' => $file,
        ]));
        $page = CmsPage::query()->where('tenant_id', $tenant->id)->where('slug', 'home')->first();
        $this->assertNotNull($page);
        $this->assertTrue($page->published);
        $this->assertSame('ات لیبل', $page->builder_published['sections'][0]['columns'][0]['widgets'][0]['props']['text']);

        $pack['pages'][0]['document']['sections'][0]['columns'][0]['widgets'][0]['props']['text'] = 'نسخه تازه';
        $pack['pages'][0]['publish'] = false;
        file_put_contents($file, json_encode($pack));
        $this->assertSame(0, Artisan::call('site:page-import', [
            'site' => 'att-label',
            'file' => $file,
        ]));
        $page->refresh();
        $this->assertSame('نسخه تازه', $page->builder_draft['sections'][0]['columns'][0]['widgets'][0]['props']['text']);
        $this->assertSame('ات لیبل', $page->builder_published['sections'][0]['columns'][0]['widgets'][0]['props']['text']);
        $this->assertTrue(
            BuilderRevision::query()->where('tenant_id', $tenant->id)->where('target_type', 'page')->where('target_id', $page->id)->where('reason', 'import-backup')->exists()
        );

        $out = tempnam(sys_get_temp_dir(), 'exp').'.json';
        $this->assertSame(0, Artisan::call('site:page-export', [
            'site' => 'att-label',
            '--slug' => ['home'],
            '--kind' => ['header'],
            '--file' => $out,
        ]));
        $exported = json_decode((string) file_get_contents($out), true);
        $this->assertSame(BuilderSitePack::FORMAT, $exported['format']);
        $this->assertSame('home', $exported['pages'][0]['slug']);
        $this->assertSame('header', $exported['templates'][0]['kind']);

        $pack['pages'][0]['document']['sections'][0]['columns'][0]['widgets'][0]['type'] = 'not-a-widget';
        file_put_contents($file, json_encode($pack));
        $this->assertSame(1, Artisan::call('site:page-import', [
            'site' => 'att-label',
            'file' => $file,
        ]));
        $this->assertStringContainsString('unknown widget types', Artisan::output());

        $pack['pages'][0]['document']['sections'][0]['columns'][0]['widgets'][0]['type'] = 'heading';
        file_put_contents($file, json_encode($pack));
        $other = $this->createTenant(['domain' => 'other.test', 'slug' => 'other-site']);
        $this->assertSame(1, Artisan::call('site:page-import', [
            'site' => 'other-site',
            'file' => $file,
        ]));
        $this->assertStringContainsString('does not match', Artisan::output());
        $this->assertSame(0, CmsPage::query()->where('tenant_id', $other->id)->count());

        @unlink($file);
        @unlink($out);
    }

    public function test_authenticated_import_api_stays_on_caller_tenant(): void
    {
        $tenant = $this->createTenant(['domain' => 'attlabel.ir', 'slug' => 'att-label']);
        $this->enableSubmodule($tenant->id, 'cms', 'pages');
        $admin = User::factory()->create(['tenant_id' => $tenant->id, 'role' => 'admin']);
        $this->actingAs($admin, 'sanctum');

        $this->postJson('/api/v1/builder/import', [
            'site' => 'att-label',
            'pages' => [[
                'slug' => 'about',
                'title' => 'درباره ما',
                'document' => ['version' => 1, 'sections' => []],
            ]],
        ])->assertOk()->assertJsonPath('data.items.0.slug', 'about');

        $this->getJson('/api/v1/builder/export')->assertOk()->assertJsonPath('data.pages.0.slug', 'about');

        $this->postJson('/api/v1/builder/import', [
            'site' => 'other-site',
            'pages' => [[
                'slug' => 'hacked',
                'title' => 'x',
                'document' => ['version' => 1, 'sections' => []],
            ]],
        ])->assertStatus(422);
        $this->assertSame(0, CmsPage::query()->where('slug', 'hacked')->count());
    }
}
