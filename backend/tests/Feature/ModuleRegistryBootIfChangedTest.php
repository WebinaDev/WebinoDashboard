<?php

namespace Tests\Feature;

use App\Kernel\ModuleRegistry;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ModuleRegistryBootIfChangedTest extends TestCase
{
    use RefreshDatabase;

    public function test_read_only_catalog_does_not_change_the_database(): void
    {
        config(['webino_runtime.catalog_read_only' => true]);
        $registry = app(ModuleRegistry::class);
        DB::enableQueryLog();
        DB::flushQueryLog();

        $registry->bootIfChanged();
        $this->assertCount(0, DB::getQueryLog());

        foreach (['boot', 'syncCatalog', 'syncSiteTypes'] as $method) {
            try {
                $registry->{$method}();
                $this->fail("{$method} must reject a read-only catalog.");
            } catch (\RuntimeException $exception) {
                $this->assertSame(__('production.catalog_read_only'), $exception->getMessage());
            }
        }

        $this->assertCount(0, DB::getQueryLog());
    }

    public function test_syncs_once_then_skips_until_fingerprint_changes(): void
    {
        $registry = app(ModuleRegistry::class);
        // The fingerprint is stored under a key scoped to the database it describes,
        // so a shared cache cannot tell one database it was already synced. Read it
        // through the accessor rather than the constant.
        $key = $registry->fingerprintKey();
        Cache::forget($key);

        $registry->bootIfChanged();
        $this->assertSame($registry->catalogFingerprint(), Cache::get($key));
        $this->assertGreaterThan(0, DB::table('submodules')->count());

        DB::enableQueryLog();
        DB::flushQueryLog();
        $registry->bootIfChanged();
        $this->assertCount(0, DB::getQueryLog(), 'unchanged catalog must not hit the DB');

        Cache::put($key, 'stale');
        DB::flushQueryLog();
        $registry->bootIfChanged();
        $this->assertNotEmpty(DB::getQueryLog());
        $this->assertSame($registry->catalogFingerprint(), Cache::get($key));
    }
}
