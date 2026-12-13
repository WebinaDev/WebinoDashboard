<?php

namespace Tests\Feature;

use App\Models\Tenant;
use App\Models\User;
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
    public function test_refuses_a_database_that_already_holds_tenants(): void
    {
        // Tenant #1 with real-looking data, exactly like a live installation.
        Tenant::query()->create([
            'name' => 'Live shop',
            'slug' => 'live-shop',
            'domain' => 'example.com',
            'license_key' => 'real',
            'setup_completed' => true,
            'store_display_name' => 'Live shop',
            'default_currency' => 'IRR',
        ]);

        $before = [
            'tenants' => Tenant::query()->count(),
            'name' => Tenant::query()->orderBy('id')->value('name'),
        ];

        $this->artisan('webino:e2e-seed-storefront')
            ->expectsOutputToContain('Refusing to seed a storefront')
            ->assertExitCode(1);

        // Nothing was written or renamed.
        $this->assertSame($before['tenants'], Tenant::query()->count());
        $this->assertSame($before['name'], Tenant::query()->orderBy('id')->value('name'));
    }

    public function test_refuses_when_users_exist_even_without_tenants(): void
    {
        // Only the columns the base users migration defines: role/tenant_id arrive
        // from later migrations, and this test is about occupancy, not schema.
        DB::table('users')->insert([
            'name' => 'Owner',
            'email' => 'owner@example.com',
            'password' => bcrypt('secret'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertSame(1, User::query()->count());

        $this->artisan('webino:e2e-seed-storefront')
            ->expectsOutputToContain('Refusing to seed a storefront')
            ->assertExitCode(1);

        $this->assertSame(1, User::query()->count());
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
