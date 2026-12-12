<?php

namespace Tests\Feature;

use App\Kernel\ThemeCatalog;
use Tests\TestCase;

class ThemeCatalogTest extends TestCase
{
    public function test_shop_classic_is_registered_for_ecommerce_and_coffee(): void
    {
        $theme = ThemeCatalog::find('shop-classic');

        $this->assertNotNull($theme);
        $this->assertSame('کلاسیک', $theme['name_fa']);
        $this->assertSame('Classic', $theme['name_en']);
        $this->assertFalse($theme['is_demo']);
        $this->assertContains('ecommerce', $theme['site_types']);
        $this->assertContains('coffee', $theme['site_types']);
    }

    public function test_default_theme_for_new_ecommerce_and_coffee_sites_is_shop_classic(): void
    {
        $this->assertSame('shop-classic', ThemeCatalog::resolveDefaultSlug('ecommerce', null));
        $this->assertSame('shop-classic', ThemeCatalog::resolveDefaultSlug('coffee', null));
        $this->assertSame('shop-classic', ThemeCatalog::suggestedDefaultForSiteType('ecommerce'));
        $this->assertSame('shop-classic', ThemeCatalog::suggestedDefaultForSiteType('coffee'));
    }

    public function test_branding_override_wins_when_allowed(): void
    {
        $this->assertSame(
            'ecommerce-vivid',
            ThemeCatalog::resolveDefaultSlug('ecommerce', ['default_theme_slug' => 'ecommerce-vivid'])
        );
        // Not allowed for the site type → ignored, suggested wins.
        $this->assertSame(
            'shop-classic',
            ThemeCatalog::resolveDefaultSlug('ecommerce', ['default_theme_slug' => 'resume-default'])
        );
    }

    public function test_other_site_types_keep_their_defaults(): void
    {
        $this->assertSame('cafe-starter', ThemeCatalog::suggestedDefaultForSiteType('cafe'));
        $this->assertSame('resume-default', ThemeCatalog::suggestedDefaultForSiteType('resume'));
        $this->assertSame('magazine-default', ThemeCatalog::suggestedDefaultForSiteType('magazine'));
    }

    public function test_legacy_classic_theme_is_disambiguated_in_the_catalog_list(): void
    {
        $legacy = ThemeCatalog::find('ecommerce-classic');
        $this->assertNotNull($legacy);
        $this->assertSame('کلاسیک (نسخه قدیمی)', $legacy['name_fa']);
    }
}
