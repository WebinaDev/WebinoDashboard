# P14 — new shops boot into «کلاسیک» with a full demo

## 1. Default theme — verified in code + tests

| Requirement | Where | Status |
| --- | --- | --- |
| `resolveDefaultSlug('ecommerce')` → `shop-classic` | `app/Kernel/ThemeCatalog.php::suggestedDefaultForSiteType` | ✓ (explicit branch for `ecommerce` + `coffee`) |
| `resolveDefaultSlug('coffee')` → `shop-classic` | same | ✓ |
| Applied only when the tenant has no usable theme | `TenantActivationService::applySiteType` → `$applySuggestedTheme = shouldAutoSeed \|\| !filled(active_theme_slug) \|\| !isAllowedForSiteType(...)` | ✓ |
| Branding override still wins when allowed | `ThemeCatalog::resolveDefaultSlug` | ✓ |
| Other site types untouched | `suggestedDefaultForSiteType` returns `SiteTypeProfiles::all()[…]['theme']` | ✓ (`cafe-starter`, `resume-default`, `magazine-default`) |

Existing tests that already prove this (`backend/tests/Feature/`):

- `ThemeCatalogTest::test_default_theme_for_new_ecommerce_and_coffee_sites_is_shop_classic`
- `ThemeCatalogTest::test_branding_override_wins_when_allowed`
- `ThemeCatalogTest::test_other_site_types_keep_their_defaults`
- `ThemeCatalogTest::test_shop_classic_is_registered_for_ecommerce_and_coffee`
- `ThemeCatalogTest::test_legacy_classic_theme_is_disambiguated_in_the_catalog_list`
- `SiteTypeDemoSeederTest::test_ecommerce_apply_seeds_webina_products_and_theme`
  → asserts `active_theme_slug === 'shop-classic'` **and** ≥3 demo products on a fresh site
- `SiteTypeDemoSeederTest::test_existing_site_reapply_does_not_reseed_or_clobber_theme`
  → an existing site on `ecommerce-classic` keeps it; merchant product survives; no demo row appears

> `php` is not installed in this sandbox, so the suite could not be executed here —
> the assertions above are read from the test source. Run
> `php artisan test --filter=ThemeCatalog` and `--filter=SiteTypeDemo` in an
> environment with PHP to get raw output.

## 2. Pages available on day one

Every classic route renders a reference-complete page even before the merchant
saves anything from the builder:

| Route | Source | Notes |
| --- | --- | --- |
| `/` | `shopClassicHomeDocument()` | used as the home fallback in `SiteHomePage` when the theme slug is `shop-classic` |
| `/shop`, `/product/:slug`, `/cart`, `/checkout`, `/account` | `SHOP_CLASSIC_PAGE_TEMPLATES` | documents exist in `builder/templates/shop-classic.ts` |
| `/amazing-offers`, `/compare` | dedicated routes | theme-branched in the commerce module |
| `/blog`, `/blog/:slug` | dedicated components | theme-branched in the blog module |
| `/pages/faq`, `/pages/contact` | `shopClassicFaqDocument()`, `shopClassicContactDocument()` | CMS fallback in `modules/cms/site/pages-page.tsx` |
| `/pages/about` | `shopClassicAboutDocument()` | **added in this phase** to the same CMS fallback |
| `/pages/logo` | `shopClassicBrandIdentityDocument()` | **added in this phase** |
| any 404 | `shopClassicNotFoundPageDocument()` | `(site)/not-found.tsx` branch |
| header nav | `CLASSIC_NAV` | خانه / فروشگاه / مجله / سوالات متداول / تماس با ما / درباره ما — the reference menu |

Slug aliases accepted by the CMS fallback: `faq|faqs|سوالات-متداول|پرسش-های-متداول`,
`contact|contact-us|تماس-با-ما|ارتباط-با-ما`, `about|about-us|درباره-ما|درباره`,
`logo|logos|brand|brand-identity|هویت-بصری|لوگو|لوگوها`.

## 3. Demo content

`SiteTypeDemoSeeder` already seeds the Webina demo products for ecommerce sites
(`webina-starter-kit` et al.) and runs before the theme suggestion, so a new shop
opens with a populated catalog. Demo imagery comes from the seeder's own media —
no external domain dependency.

## 4. What still needs the live environment

- Running the PHP test suite (no PHP in this sandbox).
- Creating a throwaway tenant in a dev environment to eyeball the seeded demo
  (banners, stories, packages with a timer) — this belongs to **P15**, which
  already requires the live environment and a database backup.

## Frontend gate (this phase's code change)

`npm run build` ✓ · `test:builder` 124 · `check:widgets` 181 · `tsc` 0 ·
`lint` 376/252 (unchanged baseline).
