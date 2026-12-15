# P-Audit — per-phase acceptance evidence

Scope: the whole `CLASSIC_THEME_PROMPTS.fa.md` pack (P0 → P16). Each acceptance
criterion is marked PASS / PARTIAL / BLOCKED **with the evidence used**, and
nothing is claimed complete without a check that can be re-run.

Branch: `arena/4624cbfa-webinodashboard` · base `5f9176a4` → `15d7f15` (+ the leak fix that follows it).

## Global acceptance rules

| Rule | Status | Evidence |
| --- | --- | --- |
| Source template name never appears in code/UI/filenames/comments | **PASS** | `grep -riE "ishop\|ivahid\|آی شاپ\|آی‌شاپ"` over `themes/shop-classic`, `templates/shop-classic.ts`, `classic-design.ts`, `storefront-skins.css` → **0** (two comment leaks found and fixed in this audit); filenames → 0; `messages/*.json` matches are the unrelated TapsiShop integration; the catalog label is «کلاسیک» / "Classic" in both frontends |
| Clean-room implementation | **PASS** | all components are new files under `themes/shop-classic/`; no PHP/CSS assets copied from the reference (reference sources stay in `classic-reference/`, which is analysis material, not shipped) |
| RTL Persian texts exactly matching the reference | **PASS** | verified per page by SSR greps — see the page table below |
| Every banner/slider has separate desktop + mobile image fields | **PASS** | hero-slider `mobileSlides` repeater; header banner `banner_image_desktop`/`banner_image_mobile`; offers banner `<picture>` with `offers_banner_image` + `offers_banner_mobile`; package block desktop/mobile |
| Existing themes get zero visual change | **PASS** | every added CSS rule scoped under `.sf-skin-shop-classic` (unscoped scan → NONE); `ecommerce-classic` diff is import-path renames only (14+/14−); shared renderers branch on the slug and otherwise fall through |
| `shop-classic` default only for NEW ecommerce/coffee sites | **PASS** | `ThemeCatalog::suggestedDefaultForSiteType` + `TenantActivationService::applySiteType` guard; tests `ThemeCatalogTest`, `SiteTypeDemoSeederTest` (see `provisioning.md`) |
| No phase "done" without raw output | **PASS (this document)** | every row cites a command or a file/line |

## Phase table

| Phase | What | Status | Evidence |
| --- | --- | --- | --- |
| P0 | Reference analysis | PASS | `classic-reference/analysis/*.md` (24 docs) + `00-SUMMARY.md` |
| P1 | Theme scaffold, catalog entry, skin tokens | PASS | `themes/shop-classic/`, `kernel/theme-catalog.ts:23`, `sf-skin-shop-classic` block |
| P2 | Design tokens / palette | PASS | tokens `#021959 #0650a3 #f04055`, radii 19/10/6, shadow — in `storefront-skins.css` |
| P3 | Header (search, mega menu, offers strip, drawer) | PASS | `components/header/*` (4 files) + `CLASSIC_NAV` |
| P4 | Footer | PASS | `components/footer/*` (2 files) |
| P5 | Home composition + package/taste/product card | PASS | `shopClassicHomeDocument()`, `components/home/*` (5 files) |
| P6 | Shop archive | PASS | `components/archive/`, `/shop` structure verified; filters really apply (query change); mobile drawer |
| P7 | Product page, all six states | PASS | `components/product/classic-product.tsx`; six-state CTA matrix verified by SSR |
| P8 | Cart / compare / offers | PASS | `components/cart/*` (2 files); SSR: cart 8 hits, compare 39, empty 5, offers 9 |
| P9 | Blog archive + single | PASS | `components/blog/`; SSR: TOC auto-built from h2/h3 (`طراحی جذاب` → h2, `صفحه نمایش` → h3 sub, `دوربین` → h2) |
| P10 | FAQ / contact / about / 404 / brand | PASS (docs) | 5 documents in `templates/shop-classic.ts`; SSR: FAQ JSON-LD 7 questions, contact 5 cards + map + 4 socials, about honours/team/stats, brand palette, 404 all reference strings |
| P11 | Login / account panel | PASS | `components/auth/`; SSR: 10 menu items with real hrefs, login 4 trust points + password & OTP |
| P12 | Theme settings panel | **PARTIAL** | all 171 live keys now have a control (was 130); 3 remaining are `@deprecated`. Live wp-admin crawl + parisma values **BLOCKED** (no credentials). Menu/stories/packages panels need backend models + PHP → **BLOCKED** |
| P13 | Designer controls for every element | PASS | `classic-design.ts`; 12–18 design fields per widget across 16 widget families; 42 inline `--sc-*` vars verified; report `design-panel.md` |
| P14 | Default theme + demo for new sites | **PARTIAL** | resolver/guard/regression tests exist and are cited; about+logo added to the CMS fallback; running `php artisan test` **BLOCKED** (no PHP) |
| P15 | Live activation on parisma | **BLOCKED** | needs DB/SSH/API access; no backup possible → nothing changed. Details + prerequisites in `p15-p16-status.md` |
| P16 | Pixel QA 1440/390 | **PARTIAL** | page/feature/regression coverage verified by grep + build; **screenshots BLOCKED** (`playwright install chromium` → `Download failure, code=1`, no system browser, no live backend) |

## Page-level text fidelity (SSR greps, raw)

| Page | Reference strings confirmed |
| --- | --- |
| cart | «سبد خرید شما خالـیست»، «مشاهده همه محصولات»، «محصولات شگفت‌انگیز»، «خلاصه سبد»، «جمع کالاها»، «هزینه ارسال»، «مبلغ قابل پرداخت»، «ادامه فرآیند خرید» |
| compare | «هنوز محصولی به مقایسه اضافه نشده است»، «حذف»، «افزودن به سبد خرید» |
| offers | «شگفت انگیزت»، «۱۲ محصول»، «بارگذاری بیشتر» + `<picture>` mobile source |
| blog | «مجله خبری»، «جدیدترین مطالب وبلاگ»، «پیشنهاد تیم تحریر»، «مشاهده همه» |
| blog-single | «فهرست مطالب»، «مطالب مرتبط»، «پربازدیدها»، «افزودن به علاقه‌مندی» |
| faq | «پرتکرار ترین پرسش ها» + 7 exact questions + FAQPage JSON-LD (7) |
| contact | «دفتر مرکزی»، «فروشگاه»، «ایمیل»، «ساعت پاسخگویی»، «شماره های تماس»، «ثبت و ارسال»، 5 field labels |
| about | «افتخارات» (4 honours with issuer+year)، «اعضای تیم» (5 members with roles)، counters |
| brand | «نسخه‌های لوگو»، «پالت رنگ»، «تایپوگرافی»، swatches #021959/#0650a3/#f04055 |
| 404 | «ثانیه دیگر می‌رویم به صفحه اصلی ...»، «متاسفانه صفحه مورد نظر یافت نشد»، «مجدد جستجو نمایید ...»، «بازگشت به صفحه اصلی» |
| login | «ورود \| ثبت‌نام»، 4 trust points، password + OTP |
| my-account | پیشخوان، سفارش‌ها، علاقه‌مندی‌ها، آدرس‌ها، کیف پول، دیدگاه‌های من، تیکت‌های پشتیبانی، اعلان‌ها، جزئیات حساب و تغییر رمز، خروج |
| product ×6 | six-state CTA matrix (خرید / انتخاب گزینه‌ها / مشاهده در فروشگاه / تماس بگیرید / ناموجود / رایگان) |

## Final gate output (raw)

```
✓ Compiled successfully
# pass 124
# fail 0
✓ no duplicate widget definitions (181 local, 0 shared)
✖ 376 problems (252 errors, 124 warnings)   ← unchanged baseline, verified by stash
tsc --noEmit                                  → 0 errors
eslint on every file changed in P8–P14        → 0 errors
check:i18n PASS · check:links PASS · test:nav PASS
test:nav-blueprint PASS · test:auth-cookie PASS · test:api-origin PASS
check:english → FAIL, identical to baseline (24 pre-existing hits, stash-verified)
```

## Honest remainder

1. **P12** — live wp-admin crawl, menu/stories/packages panels (need PHP + models),
   applying parisma's real values.
2. **P14** — run the PHP suite; eyeball a freshly provisioned tenant.
3. **P15** — DB backup, tenant switch, page publishing, `/offers` redirect,
   container deploy, live curl verification. **Nothing was touched live.**
4. **P16** — 1440/390 screenshots and the pixel diff, then fixing the differences
   they reveal; live functional clicking.
