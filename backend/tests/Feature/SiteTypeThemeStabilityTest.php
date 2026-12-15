<?php

namespace Tests\Feature;

use App\Kernel\TenantActivationService;
use App\Services\Provision\SiteTypeDemoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * «قالب پیش‌فرض» must never rewrite a site that already exists.
 *
 * Requirement: «کلاسیک» is installed only when a *new* shop site is created. An
 * existing site keeps its theme, its content and its settings, and re-applying
 * the site type (upgrade path, settings panel re-save, provisioning re-run) is a
 * no-op for the theme. These tests pin that behaviour so a future change to
 * `applySiteType()` cannot silently re-skin live stores.
 */
class SiteTypeThemeStabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_a_new_shop_site_gets_classic(): void
    {
        $tenant = $this->createTenant([
            'setup_completed' => false,
            'site_type_slug' => null,
            'business_type_slug' => null,
            'active_theme_slug' => null,
        ]);

        app(TenantActivationService::class)->applySiteType($tenant, 'ecommerce');

        $tenant->refresh();
        $this->assertSame('shop-classic', $tenant->active_theme_slug);
        $this->assertSame('ecommerce', $tenant->site_type_slug);
    }

    public function test_a_new_coffee_site_gets_the_shop_theme(): void
    {
        $tenant = $this->createTenant([
            'setup_completed' => false,
            'site_type_slug' => null,
            'business_type_slug' => null,
            'active_theme_slug' => null,
        ]);

        app(TenantActivationService::class)->applySiteType($tenant, 'coffee');

        $tenant->refresh();
        $this->assertSame('shop-classic', $tenant->active_theme_slug);
    }

    public function test_re_applying_the_same_site_type_does_not_change_an_existing_theme(): void
    {
        $tenant = $this->createTenant([
            'site_type_slug' => 'ecommerce',
            'business_type_slug' => 'ecommerce',
            'active_theme_slug' => 'ecommerce-vivid',
            'theme_preset' => 'ecommerce',
        ]);

        app(TenantActivationService::class)->applySiteType($tenant, 'ecommerce');

        $tenant->refresh();
        $this->assertSame(
            'ecommerce-vivid',
            $tenant->active_theme_slug,
            're-applying the site type must not swap a live site back to the default theme'
        );
    }

    public function test_a_live_site_keeps_its_chosen_theme_even_when_it_is_not_the_default(): void
    {
        // A merchant picked a non-default but valid shop theme.
        $tenant = $this->createTenant([
            'site_type_slug' => 'ecommerce',
            'business_type_slug' => 'ecommerce',
            'active_theme_slug' => 'ecommerce-default',
            'theme_preset' => 'ecommerce',
        ]);

        app(TenantActivationService::class)->applySiteType($tenant, 'ecommerce');

        $this->assertSame('ecommerce-default', $tenant->refresh()->active_theme_slug);
    }

    public function test_an_existing_theme_that_is_invalid_for_the_new_type_is_replaced(): void
    {
        // Re-typing a resume site as a shop *should* move it off a resume theme:
        // that theme cannot render a storefront at all.
        $tenant = $this->createTenant([
            'site_type_slug' => 'resume',
            'business_type_slug' => 'resume',
            'active_theme_slug' => 'resume-default',
            'setup_completed' => false,
        ]);

        app(TenantActivationService::class)->applySiteType($tenant, 'ecommerce');

        $this->assertSame('shop-classic', $tenant->refresh()->active_theme_slug);
    }

    public function test_applying_a_site_type_never_seeds_demo_content_onto_a_live_site(): void
    {
        // Guard the "no destructive / no seeding on production" requirement at the
        // unit level: a completed site is not auto-seedable, so the demo seeder
        // must refuse it.
        $tenant = $this->createTenant([
            'site_type_slug' => 'ecommerce',
            'business_type_slug' => 'ecommerce',
            'active_theme_slug' => 'shop-classic',
            'setup_completed' => true,
        ]);

        $this->assertFalse(
            app(SiteTypeDemoSeeder::class)->shouldAutoSeed($tenant),
            'a live (setup_completed) site must never be auto-seeded'
        );
    }

    public function test_the_demo_seeder_is_disabled_outright_in_production(): void
    {
        // Explicit hard stop: even a half-configured site must not receive demo
        // rows on the production database.
        //
        // Set the env bucket directly — the same thing `environment()` and therefore
        // `shouldAutoSeed()` read — rather than through app()->detectEnvironment(),
        // which also re-derives the env from argv and writes it without restoring it.
        // Laravel's TestCase flushes the application in tearDown, so a fresh app is
        // built for each test and the value does not outlive this one; the finally
        // restores it anyway so nothing inside this test can observe it either.
        $this->app['env'] = 'production';
        try {
            $tenant = $this->createTenant([
                'setup_completed' => false,
                'site_type_slug' => null,
                'business_type_slug' => null,
                'active_theme_slug' => null,
            ]);

            $this->assertFalse(app(SiteTypeDemoSeeder::class)->shouldAutoSeed($tenant));
        } finally {
            $this->app['env'] = 'testing';
        }
    }
}
