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

    /**
     * The setup API used to advertise `SiteTypeProfiles::$profile['theme']` while
     * `applySiteType()` installed `ThemeCatalog::resolveDefaultSlug()`. For
     * «coffee» those disagreed (`ecommerce-starter` vs `shop-classic`), so the
     * dashboard told the merchant one thing and created another. Whatever the
     * API reports as `default_theme_slug` must be the theme a new site gets.
     */
    public function test_advertised_default_theme_matches_the_theme_a_new_site_receives(): void
    {
        foreach (array_keys(\App\Kernel\SiteTypeProfiles::all()) as $slug) {
            $advertised = ThemeCatalog::suggestedDefaultForSiteType($slug);
            $applied = ThemeCatalog::resolveDefaultSlug($slug, null);

            $this->assertNotNull($advertised, "site type «{$slug}» advertises no default theme");
            $this->assertSame(
                $advertised,
                $applied,
                "site type «{$slug}» advertises «{$advertised}» but a new site gets «{$applied}»"
            );
            $this->assertTrue(
                ThemeCatalog::isAllowedForSiteType((string) $advertised, $slug),
                "advertised theme «{$advertised}» is not allowed for site type «{$slug}»"
            );
        }
    }

    /** «coffee» is a shop vertical, not a second café type: it builds a storefront. */
    public function test_coffee_type_resolves_to_the_shop_theme_not_the_cafe_theme(): void
    {
        $this->assertSame('shop-classic', ThemeCatalog::suggestedDefaultForSiteType('coffee'));
        $this->assertNotSame('cafe-starter', ThemeCatalog::suggestedDefaultForSiteType('coffee'));
        $this->assertSame('cafe-starter', ThemeCatalog::suggestedDefaultForSiteType('cafe'));
    }
}
