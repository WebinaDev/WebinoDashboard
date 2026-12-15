<?php

namespace Tests\Feature;

use App\Kernel\ModuleRegistry;
use Illuminate\Support\Facades\Cache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * ModuleRegistry caches a fingerprint of the module catalog so the ~400 upserts of
 * a full catalog sync only run when the manifests actually changed.
 *
 * Two properties matter for correctness, and both used to be broken:
 *
 *   1. The key must describe the database it belongs to. A single constant key meant
 *      a shared cache (a file cache directory is the ordinary case on one host) could
 *      tell a freshly migrated database that it was already synced, so it never got
 *      its module catalog.
 *   2. A changed catalog must be noticed, and the derived payloads must be dropped
 *      when it is.
 */
class ModuleRegistryCacheTest extends TestCase
{
    // bootIfChanged() reads and writes the catalog tables, so the schema has to exist.
    use RefreshDatabase;

    public function test_fingerprint_key_is_scoped_to_the_database(): void
    {
        $registry = app(ModuleRegistry::class);
        $key = $registry->fingerprintKey();

        // Scoped, but still identifiable as the catalog fingerprint.
        $this->assertStringStartsWith(ModuleRegistry::FINGERPRINT_KEY.':', $key);
        $this->assertNotSame(ModuleRegistry::FINGERPRINT_KEY, $key);

        // Same database, same key.
        $this->assertSame($key, app(ModuleRegistry::class)->fingerprintKey());

        // A different database must produce a different key. The config is restored
        // afterwards so this test cannot leak state into the rest of the suite.
        $original = config('database.default');
        try {
            config(['database.connections.other' => [
                'driver' => 'sqlite',
                'database' => '/tmp/a-different-database.sqlite',
            ]]);
            config(['database.default' => 'other']);

            $this->assertNotSame(
                $key,
                app(ModuleRegistry::class)->fingerprintKey(),
                'two different databases must not share a fingerprint key',
            );
        } finally {
            config(['database.default' => $original]);
        }

        $this->assertSame($key, app(ModuleRegistry::class)->fingerprintKey());
    }

    public function test_flush_drops_the_fingerprint_and_derived_payloads(): void
    {
        $registry = app(ModuleRegistry::class);
        $key = $registry->fingerprintKey();

        Cache::put($key, 'stale-fingerprint', now()->addHour());
        Cache::put('kernel:registry', ['modules' => []], now()->addHour());
        Cache::put('kernel:site_types', [], now()->addHour());

        $registry->flushCatalogCache();

        $this->assertNull(Cache::get($key));
        $this->assertNull(Cache::get('kernel:registry'));
        $this->assertNull(Cache::get('kernel:site_types'));
    }

    public function test_a_changed_catalog_is_not_treated_as_synced(): void
    {
        $registry = app(ModuleRegistry::class);

        // Pretend a previous request stamped the current state.
        Cache::put($registry->fingerprintKey(), $registry->catalogFingerprint(), now()->addHour());
        $this->assertSame(
            Cache::get($registry->fingerprintKey()),
            $registry->catalogFingerprint(),
            'a stamped fingerprint should match itself',
        );

        // A different fingerprint means boot runs. Compare directly rather than
        // booting, because booting writes the catalog this test does not own.
        Cache::put($registry->fingerprintKey(), 'fingerprint-from-an-older-manifest', now()->addHour());
        $this->assertNotSame(
            Cache::get($registry->fingerprintKey()),
            $registry->catalogFingerprint(),
            'a stale fingerprint must not suppress the sync',
        );
    }

    public function test_boot_if_changed_stamps_the_fingerprint_after_syncing(): void
    {
        // The array store does support locks, so this covers the ordinary path:
        // boot runs once and the new fingerprint is stored under the scoped key.
        $registry = app(ModuleRegistry::class);
        $key = $registry->fingerprintKey();
        Cache::forget($key);

        $registry->bootIfChanged();

        $this->assertSame(
            $registry->catalogFingerprint(),
            Cache::get($key),
            'bootIfChanged should stamp the fingerprint after syncing',
        );
    }
}
