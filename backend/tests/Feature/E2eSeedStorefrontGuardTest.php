<?php

namespace Tests\Feature;

use App\Models\Tenant;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * The e2e seeder must be impossible to run against a database that holds real data.
 *
 * This is the case that matters and that a config-only check misses: a sqlite file
 * in a temp directory is indistinguishable from a production one by path alone, but
 * a production database *has rows*. The guard refuses on occupancy before writing
 * anything, so a live shop cannot be re-skinned by a mistyped command.
 */
class E2eSeedStorefrontGuardTest extends TestCase
{
    // These tests seed the guard's inputs and assert that nothing was written, so each
    // one needs a database it owns rather than whatever a previous test left behind.
    use RefreshDatabase;

    /**
     * A single seeded tenant is what `db:seed` creates in the e2e database, so the
     * guard must NOT refuse on that alone — otherwise it blocks the fixture it
     * exists to build. Business data is the discriminator.
     */
    public function test_a_lone_seeded_tenant_does_not_block_the_fixture(): void
    {
        Tenant::query()->create([
            'name' => 'Demo tenant',
            'slug' => 'demo',
            'domain' => 'localhost',
            'license_key' => 'dev-license',
            'setup_completed' => false,
            'store_display_name' => null,
            'default_currency' => 'IRT',
        ]);

        $this->assertSame(1, Tenant::query()->count());

        // The guard is what is under test here: it must not refuse because of a single
        // seeded tenant. Provisioning after the guard is a separate concern, so the
        // guard is asked directly rather than driving the whole command.
        $problems = \App\Support\E2e\E2eDatabaseGuard::fromConfig()->problems();

        $this->assertSame(
            [],
            array_values(array_filter(
                $problems,
                fn (string $p) => str_contains($p, 'tenant'),
            )),
            'one seeded tenant must not be treated as real data',
        );
    }

    public function test_refuses_a_database_with_more_than_one_tenant(): void
    {
        foreach (['demo', 'live-shop'] as $slug) {
            Tenant::query()->create([
                'name' => $slug,
                'slug' => $slug,
                'domain' => $slug.'.test',
                'license_key' => 'k',
                'setup_completed' => true,
                'store_display_name' => $slug,
                'default_currency' => 'IRR',
            ]);
        }

        $before = Tenant::query()->count();

        $this->artisan('webino:e2e-seed-storefront')
            ->expectsOutputToContain('Refusing to seed a storefront')
            ->assertExitCode(1);

        $this->assertSame($before, Tenant::query()->count(), 'a refusal must write nothing');
    }

    public function test_refuses_a_database_that_has_taken_orders(): void
    {
        // The strongest real-world signal: a shop that has orders is in use.
        if (! DB::getSchemaBuilder()->hasTable('orders')) {
            $this->markTestSkipped('orders table is not part of this schema');
        }

        // orders.user_id is NOT NULL with a foreign key, so the order needs a real
        // buyer: a shop that has taken orders has customers, which is the point.
        $tenant = Tenant::query()->create([
            'name' => 'Live shop',
            'slug' => 'live-shop',
            'domain' => 'live.test',
            'license_key' => 'k',
            'setup_completed' => true,
            'store_display_name' => 'Live shop',
            'default_currency' => 'IRR',
        ]);

        $userId = DB::table('users')->insertGetId([
            'name' => 'Buyer',
            'email' => 'buyer@example.com',
            'password' => bcrypt('secret'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        DB::table('orders')->insert([
            'tenant_id' => $tenant->id,
            'user_id' => $userId,
            'status' => 'paid',
            'total_minor' => 1000,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->artisan('webino:e2e-seed-storefront')
            ->expectsOutputToContain('Refusing to seed a storefront')
            ->assertExitCode(1);
    }

    public function test_refuses_when_app_env_is_production(): void
    {
        // A disposable sqlite path, but the app declares itself production: the
        // guard must still refuse, because APP_ENV is the operator's statement of
        // intent about this database.
        $this->app->detectEnvironment(fn () => 'production');

        $this->artisan('webino:e2e-seed-storefront')
            ->expectsOutputToContain('Refusing to seed a storefront')
            ->assertExitCode(1);
    }
}
