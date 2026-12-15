<?php

namespace Tests\Unit;

use App\Kernel\SiteTypeProfiles;
use App\Kernel\ThemeCatalog;
use PHPUnit\Framework\TestCase;

class SiteTypeProfilesBlogTest extends TestCase
{
    public function test_blog_site_type_is_registered_with_blog_module(): void
    {
        $this->assertContains('blog', SiteTypeProfiles::TYPES);
        $blog = SiteTypeProfiles::all()['blog'];
        $this->assertSame('وبلاگ', $blog['name_fa']);
        $this->assertSame('magazine-default', $blog['theme']);
        $this->assertSame(['posts', 'categories'], $blog['modules']['blog']);
        $this->assertArrayHasKey('core', $blog['modules']);
    }

    public function test_blog_default_theme_is_in_catalog_for_blog(): void
    {
        $themes = array_values(array_filter(ThemeCatalog::all(), fn (array $t): bool => $t['slug'] === 'magazine-default'));
        $this->assertCount(1, $themes);
        $this->assertContains('blog', $themes[0]['site_types']);
    }

    /**
     * `SiteTypeProfiles::$profile['theme']` is only a last-resort fallback, but it
     * drifted from `ThemeCatalog` (both ecommerce and coffee still said
     * `ecommerce-starter` while the resolver returned `shop-classic`). Pin the two
     * sources together for every type so the fallback can never re-introduce a
     * theme the catalog would not pick.
     */
    public function test_every_profile_fallback_theme_matches_the_catalog_resolver(): void
    {
        foreach (SiteTypeProfiles::all() as $slug => $profile) {
            $this->assertSame(
                ThemeCatalog::suggestedDefaultForSiteType($slug),
                $profile['theme'],
                "SiteTypeProfiles[$slug]['theme'] disagrees with ThemeCatalog::suggestedDefaultForSiteType()"
            );
        }
    }
}
