# پلن جامع: تم «کلاسیک» — بازسازی کامل قالب فروشگاهی مرجع در سایت‌ساز وبینا

> **نقش سند:** منبع واحد حقیقت برای کل پروژه. ابزار اجرا (arena) فرض می‌شود هیچ دانش پیش‌زمینه‌ای ندارد؛ هر پرامپت اجرایی در `CLASSIC_THEME_PROMPTS.fa.md` به همین سند و به مواد `classic-reference/` ارجاع می‌دهد و همه‌چیز ضروری را داخل خودش نیز دارد.
> **مجری کد:** arena (یا هر ابزار دیگری) — این سند فقط پلن است.
> **قانون نام‌گذاری (الزامی و نقض‌ناپذیر):** نام قالب منبع (i-s-h-o-p) در هیچ کد، کامنت، UI، نام فایل، تنظیمات یا داکیومنتِ محصول ظاهر نمی‌شود. نام تم محصول: **«کلاسیک»** / slug: **`shop-classic`** / پیشوند کد: `classic-` یا `wb-`. مواد `classic-reference/` صرفاً اینونتی مرجع داخلی‌اند.

---

## ۰) خلاصه اجرایی

قالب فروشگاهی‌ای که سایت parisma.ir با آن ساخته شده (دموی سازنده + سورس PHP خوانا + ۲۰ صفحه رندرشده، همه در `classic-reference/`) باید **مو به مو، خط به خط، هم دسکتاپ هم موبایل** در سیستم سایت‌ساز وبینا (وبینودشبورد) بازسازی شود:

1. **تم جدید «کلاسیک»** (slug: `shop-classic`): هدر کامل (تاپ‌بار + سرچ زنده + سبد + حساب + مگامنوی ۳ سطحی + منوی موبایل)، فوتر کامل (۱۰ بلوک مرجع)، اسکین/توکن‌های رنگی و فونت YekanBakh.
2. **۶۴ ویجت صفحه‌ساز** با همان کامل بودن ویجت‌های المنتور مرجع (کاتالوگ کامل فیلدها در `classic-reference/WIDGET-CATALOG.fa.md`) — شامل: اسلایدر اصلی (دسکتاپ/موبایل جدا)، اسلایدر استوری (ویوئر با لایک/کامنت/ویدیو/محصول مرتبط)، ۳ واریانت شگفت‌انگیز (بنری/ساده/اسلایدری)، اسلایدر محصولات، کالکشن، دسته‌بندی، پکیج، باکس سلیقه، ۵ واریانت بلاگ، برند، کارت‌های گرید، درباره، تماس، سوالات متداول، هویت بصری + بلوک‌های هدر/فوتر/آرشیو/محصول/بلاگ-تک/سبد.
3. **تمپلیت‌های پیش‌فرض صفحات** برای همه ۲۰ صفحه مرجع (خانه، فروشگاه، ۶ حالت محصول، مقایسه، وبلاگ+تک‌نوشته، سوالات متداول، تماس، درباره، سبد، جشنواره، ورود/ثبت‌نام، پنل کاربری، ۴۰۴، هویت بصری، تسویه).
4. **هر بنر/اسلایدر/هدر دو نسخه**: تصویر دسکتاپ + تصویر موبایل (الگوی خود مرجع).
5. **پنل تنظیمات کامل در داشبورد** معادل پنل وردپرس قالب مرجع: ۴ صفحه (تنظیمات کلی تب‌دار، منوی اصلی/مگامنو، استوری‌ها، پکیج‌ها) + ۱۵۹ کلید تنظیم شناخته‌شده (فهرست در بخش ۶).
6. **صفحه‌ساز**: تک‌تک المان‌ها فونت/رنگ/اندازه/شعاع/فاصله قابل تغییر.
7. **پیش‌فرض فقط برای سایت‌های جدید** فروشگاهی (ecommerce و coffee) — سایت‌های موجود دست نمی‌خورند.
8. **دموی فوق‌جذاب**: سایت جدید از لحظه ساخت با ظاهر کامل و زیبای دمو بالا می‌آید (بنرها/استوری‌ها/منوها/محتوای فارسی دقیق مرجع).
9. **اعمال روی parisma.webinaagency.ir** (سایت موجود — سوییچ صریح، نه پیش‌فرض).

---

## ۱) خروجی مورد انتظار (Definition of Done)

- [ ] تم «کلاسیک» در لیست تم‌های داشبورد ظاهر می‌شود؛ فعال‌سازی، کل سایت را با ظاهر مرجع می‌کند (دسکتاپ+موبایل).
- [ ] ۶۴ ویجت با فیلدهای مطابق کاتالوگ در صفحه‌ساز موجود و قابل استفاده‌اند؛ داکیومنت هوم دمو از همان‌ها ساخته شده.
- [ ] هر ۲۰ صفحه مرجع با تطابق بالا رندر می‌شود (چک‌لیست بخش ۹).
- [ ] ۶ حالت محصول: ساده، متغیر (سواچ)، خارجی، ناموجود (+اطلاع‌رسانی)، تماس بگیرید، رایگان.
- [ ] هر بنر دو فیلد تصویر (دسکتاپ/موبایل) دارد و در هر دو درست لود می‌شود.
- [ ] استوری کامل: بار + ویوئر (تصویر/ویدیو با کنترل سفارشی، لایک، کامنت با فرم، محصولات مرتبط، ناوبری، بج‌های خوانده‌شده) + مدیریت در داشبورد.
- [ ] پنل تنظیمات معادل ۴ صفحه wp-admin + کلیدهای بخش ۶، همه مؤثر بر خروجی.
- [ ] صفحه‌ساز: هر ویجت پنل طراحی (فونت/رنگ/اندازه/شعاع/فاصله) دارد.
- [ ] سایت جدید ecommerce/coffee به‌صورت پیش‌فرض: تم کلاسیک + همه صفحات سیدشده با دموی کامل — **سایت‌های موجود تغییری نمی‌کنند**.
- [ ] parisma با تم کلاسیک بالا آمده، صفحات منتشر شده، URLهای وردپرسی ریدایرکت سالم.
- [ ] بیلد/تست‌ها سبز (بخش ۱۰).

---

## ۲) زمینه فنی — نقشه معماری فعلی (برای مجری)

### ۲.۱ فرانت‌اند (`WebinoDashboard/frontend/` — Next.js App Router + صفحه‌ساز اختصاصی)

| موضوع | فایل | نکته |
|---|---|---|
| لایوت سایت (بارگذاری تننت/تم، هدر/فوتر) | `src/app/(site)/layout.tsx` | تم از `active_theme_slug`؛ تمپلیت منتشرشده header/footer در صفحه‌ساز جایگزین کروم تم می‌شود. |
| لودر تم‌ها | `src/kernel/theme-loader.ts` | نقشه `THEME_LOADERS` — باید `shop-classic` اضافه شود. |
| کاتالوگ تم‌ها | `src/kernel/theme-catalog.ts` | آرایه `THEME_MANIFESTS`. |
| ساختار هر تم | `src/themes/<slug>/` | `manifest.ts` + `index.ts` + `components/SiteHeader.tsx` + `components/SiteFooter.tsx`. |
| اسکین فروشگاهی | `src/themes/storefront-skins.css` + `src/themes/shared/storefront-skin.ts` | کلاس `sf-shell sf-skin-*`؛ باید `.sf-skin-classic2` (یا مشابه) اضافه شود. توجه: `sf-skin-classic` قبلاً برای تم قدیمی `ecommerce-classic` مصرف شده — نام جدید نباید تصادم کند. |
| الگوی تمپلیت داکیومنت | `src/builder/templates/classic.ts` | helperهای `w()/col()/sec()/doc()` + توابع `classicHomeDocument()` و `storeProductDocument()` و... — الگوی ساخت فایل جدید `src/builder/templates/shop-classic.ts`. |
| رجیستری ویجت + فیلدها | `src/builder/registry.ts` + `src/builder/registry-commerce.ts` | ویجت‌های موجود: hero-slider، story-strip، product-grid، product-card، special-banners، amazing-offers، banner-grid (فیلد mobileImage دارد!)، product-detail، product-gallery، add-to-cart-box، cart-lines، checkout، account-dashboard، product-reviews، product-questions، breadcrumbs، filter-panel، archive-sort، related-products، brand-row، blog-slider، recently-viewed، trust-badges، newsletter، accordion، faq-categorized، form، map، counter، social-icons، testimonials و... — بازاستفاده حداکثری؛ ویجت‌های فهرست بخش ۵ اضافه/توسعه می‌شوند. |
| رندر ویجت‌ها | `src/builder/render/widgets.tsx` + `classic-widgets.tsx` + `src/builder/storefront/ui.tsx` + `storefront-chrome.tsx` (تاپ‌بار/مگاپنل/ناو موبایل/پنل دیدگاه/پرسش/حساب) | |
| مسیر صفحات فروشگاه | `modules/commerce/site/catalog-page.tsx` | `product/:slug`, `cart`, `checkout`, `account`, `shop` → `ThemeSlot` + تمپلیت fallback با انتخاب بر اساس `activeThemeSlug()` (الگوی شاخه `ecommerce-classic`). |
| صفحه اصلی | `src/kernel/pages/SiteHomePage.tsx` | fallback `classicHomeDocument()`؛ شاخه تم جدید اضافه می‌شود. |
| مسیرها و روت‌ها | `src/kernel/route-resolver.ts` + `modules/commerce/manifest.ts` (`siteRoutes`) + `modules/blog/manifest.ts` | `/shop`, `/product/:slug`, `/cart`, `/checkout`, `/account`, `/compare`, `/amazing-offers`, `/blog`, `/blog/:slug` و... |
| توکن رنگ از برند | `src/builder/storefront-tokens.ts` + `src/builder/globals.ts` + `globals-brand.ts` | رنگ/فونت گلوبال صفحه‌ساز → CSS var. |
| هاب تنظیمات داشبورد | `src/views/settings/SettingsHubPage.tsx` + `src/views/settings/panels/` | موجود: `ShopStoriesSettingsPanel`، `BrandStyleSettingsPanel`، `StorefrontAppearancePanel`، `MenusSettingsPanel`، `ThemeBuilderSettingsPanel`، `TemplatesSettingsPanel`، `SeoSettingsPanel` و ~۳۵ پنل دیگر — توسعه روی همین‌ها. |
| ادیتور صفحه‌ساز | `src/builder/editor/` (`BuilderEditor.tsx`, `style-panel.tsx`, `fields.tsx`, `BuilderGlobalsPanel.tsx`, `ThemeTemplatesPanel.tsx`) | |
| i18n و چک‌ها | `package.json` اسکریپت‌ها: `check:i18n`, `check:widgets`, `test:builder`, `check:guards`, `check:english` | |

### ۲.۲ بک‌اند (`WebinoDashboard/backend/` — Laravel، DB-per-tenant با PgBouncer)

| موضوع | فایل | نکته |
|---|---|---|
| کاتالوگ تم + پیش‌فرض | `app/Kernel/ThemeCatalog.php` (`resolveDefaultSlug`) + `app/Http/Controllers/Api/V1/ThemeController.php` | انتری جدید + پیش‌فرض ecommerce/coffee → `shop-classic`. |
| تخصیص خودکار تم | `app/Kernel/TenantActivationService.php` (~خط ۱۳۳) | فقط وقتی تم فعال خالی/نامعتبر است پیش‌فرض می‌گذارد — یعنی «فقط سایت‌های جدید/بدون تم»؛ رفتار باید preserve شود (سایت موجود با تم معتبر عوض نمی‌شود). |
| site type پیش‌فرض | `app/Models/SiteType.php` (`default_theme_slug`) + seederها (`database/seeders/DatabaseSeeder.php`) | |
| سید صفحات provisioning | `app/Services/Provision/ProvisionContentSeeder.php` + `SiteTypeDemoSeeder.php` + `ProvisionController.php` + `ProvisionBootstrapCommand.php` | سایت جدید → صفحات/تنظیمات/دموی کامل. |
| ایمپورت وردپرس (موجود) | `app/Services/WordpressImport/*` + کامندهای `RunWordpressImport/Reconcile/CheckWpPermalinks/ReclaimWordpressSlugs` + `WordpressRedirect` + `PublicSlugResolverController` | پاریسما قبلاً ایمپورت شده؛ سازگاری URL حفظ شود. |
| ظاهر فروشگاه | `app/Services/Shop/StorefrontAppearanceService.php` | |

### ۲.۳ زیرساخت parisma

- دامنه `parisma.webinaagency.ir` — کانتینرهای `ws-parisma-frontend/backend` + دیتابیس `ws-parisma-db` (~۷۱MB). ماژول‌ها: core, commerce, users, cms, blog, marketing, bots, analytics. ایمپورت WP انجام‌شده (۲۳٬۲۴۹ کاربر، ۴۴۳ سفارش).
- قوانین دپلوی ریپو: بدون بیلد روی پرود، بکاپ `/root/backups` قبل از تغییر داده، migrationهای idempotent، مسیر بازگشت ۴۸ ساعته (مستندات: `WebinoDashboard/deploy/` و `docker/`).

---

## ۳) توکن‌های طراحی (تأییدشده از `classic-reference/css/theme.css`)

| توکن | مقدار |
|---|---|
| فونت | `YekanBakh` — ۸ وزن (Hairline/Thin/Light/Regular/Medium/Bold/Heavy/Black) — فایل‌ها: ریشه ریپو `fonts/YekanBakhPro/` و `classic-reference/theme/assets/fonts/` — fallback طبق قانون ریپو: Vazirmatn |
| سرمه‌ای اصلی | `#021959` (تاپ‌بار، فوتر، تیترها، مگامنو) |
| آبی لینک | `#0650a3` |
| قرمز اکشن | `#f04055` (hover تیره‌تر `#d62f42`) — دکمه اصلی، بج تخفیف، شگفت‌انگیز |
| خطوط | `#e8edf3` نرم، `#d1d6ee`، hover `#bbc1e1` |
| سطوح | `#fff`، `#f7f9fc`، `#f3f5f8`، بدنه `#f8f9fb` |
| متن خاموش | `#879cbb`، `#4d5e8a`، `#516292` |
| متغیرهای پنلی مرجع | `--panel-heading:#021959`، `--panel-primary:#f03a50`، `--panel-primary-dark:#d62f42`، `--panel-muted:#879cbb`، `--panel-border:#e8edf3`، `--panel-surface:#fff`، `--panel-surface-soft:#f7f9fc`، `--panel-surface-strong:#f3f5f8` |
| آیکون | فونت icomoon مرجع → معادل lucide آفلاین با حفظ معنا |
| شبکه ستونی مرجع | گرید ۲۴ ستونه (`col-xl-18` و...) → معادل: گرید ۱۲ ستونی Tailwind با نگاشت نسبت‌ها |

---

## ۴) اینونتی صفحات مرجع (۲۰ صفحه)

فایل‌های رندرشده در `classic-reference/pages/` — ساختار دقیق هر صفحه از همین‌ها + سورس PHP (`classic-reference/theme/`):

| صفحه | فایل مرجع | نکات کلیدی ساختار |
|---|---|---|
| خانه | `home.html` + `theme/home.php` + `template-parts/blocks/*` | ترتیب سکشن‌ها در پرامپت P5؛ تیترهای دقیق فارسی استخراج‌شده: «دسته بندی ها»، «پرفروش ترین محصولات»، «راهنمای مشتریان»، «برندهای مطرح»، «ما در شبکه های اجتماعی»، «چگونه به مــــــا اعتماد کنید»، «دلایلی برای خرید گوشی ناتینگ فون یک»، «آخرین محصولاتی که بازدید کردید»؛ فوتر: «مرکز تماس مشتریان»، «دسترسی های سریع» |
| فروشگاه | `shop.html` + `theme/archive-product.php` + `template-parts/archive/*` | breadcrumb، فیلترها (درختی/برند/قیمت/ویژگی/موجودی/امتیاز/تخفیف)، تولبار سورت، گرید/لیست، صفحه‌بندی، درایور فیلتر موبایل |
| محصول (۶ حالت) | `product-*.html` + `template-parts/product-single/widgets/*` (۱۷ بلوک) | گالری+zoom، بلوک قیمت با درصد، buy-box با استپر، تب‌ها، مرتبط، upsell، خدمات زیر دکمه، استیکی موبایل، چارت قیمت، اقساط |
| مقایسه | `compare.html` + `theme/page-compare.php` | جدول مشخصات، حذف/افزودن، سبد هر ستون |
| وبلاگ + تک‌نوشته | `blog.html`, `blog-single.html` + `template-parts/single/*` (۹ بلوک) | کارت نوشته، نوار متا، علاقه‌مندی، TOC، نویسنده، مرتبط، دیدگاه‌ها |
| سوالات متداول | `faq.html` + `blocks/ishop-faq-block.php` (۵ فیلد) | آکاردئون + FAQ schema |
| تماس | `contact.html` + `blocks/ishop-contact-block.php` (۲۱ فیلد) | فرم + نقشه + کارت‌ها + شبکه‌ها |
| درباره | `about.html` + `blocks/ishop-about-block.php` (اعضا/افتخارات repeater) | سکشن‌های ترتیبی + شمارنده |
| سبد | `cart.html` + `woocommerce/cart/*` + `cart/widgets/*` | جدول، استپر، کد تخفیف، جمع‌ها، خالی |
| جشنواره | `offers.html` + `theme/page-offers.php` + بلوک شگفت‌انگیز بنری | بنر + تایمر + گرید ویژه |
| ورود/ثبت‌نام | `login.html` + `theme/page-login.php` + `account/widgets/ishop-login-block.php` | فرم‌ها، OTP/شروط، بنر ثبت‌نام کامل |
| پنل کاربری | `my-account.html` + `woocommerce/myaccount/*` (درج. باشگاه مشتریان `club.php`) | منوی کنار کامل + داشبورد + سفارش‌ها |
| ۴۰۴ | `404.html` + `theme/404.php` (کلید `main_404_background`) | تصویر/متن/جستجو |
| هویت بصری | `logo.html` + `blocks/ishop-identity-block.php` (۶ فیلد) | لوگوها/پالت/فونت/دانلود |

---

## ۵) نگاشت ۶۴ ویجت مرجع → صفحه‌ساز وبینا

کاتالوگ کامل: `classic-reference/WIDGET-CATALOG.fa.md` (کلید/لیبل/نوع/پیش‌فرض هر فیلد). استراتژی نگاشت:

**الف) بازاستفاده با ارتقا (ویجت موجود ≈ ویجت مرجع):**

| ویجت مرجع (`theme/template-parts/blocks/…`) | ویجت وبینا | ارتقای لازم |
|---|---|---|
| اسلایدر اصلی (۷ فیلد؛ ریپیتر جدا دسکتاپ/موبایل) | `hero-slider` | دو ریپیتر جدا + استایل مرجع |
| اسلایدر برند | `brand-row` / `brand-slider` | استایل |
| بلاگ ۱-۴ + اسلایدر بلاگ + عنوان بلاگ + عمومی | `blog-slider` + `blog-posts` | واریانت‌های چیدمان مرجع |
| پرفروش‌ترین | `product-grid` (source: best_selling) | استایل کارت |
| دسته‌بندی محصولات (۲۱ فیلد) | `category-grid`/`category-tiles` | چیدمان مرجع |
| تماس با ما (۲۱ فیلد) | `form` + `map` + `contact-info` | فرم کامل مرجع |
| سوالات متداول (۵ فیلد) | `accordion`/`faq-categorized` | - |
| درباره ما | `text`+`image`+`counter` | - |
| هویت بصری (۶ فیلد) | `image-gallery` + متن | - |
| فیلتر/سورت/صفحه‌بندی/توضیح دسته (آرشیو) | `filter-panel`, `archive-sort`, pagination داخلی گرید | استایل مرجع + درایور موبایل |

**ب) ویجت‌های جدید که باید ساخته شوند (فیلدها از کاتالوگ):**

1. **استوری کامل** (۸ فیلد: انتخاب استوری، حلقه، پخش خودکار+تأخیر، توقف در تعامل، سرعت، گروه رنگی رینگ/رنگ سفارشی) + ویوئر: ویدیو با کنترل سفارشی + زمان، لایک (وضعیت)، کامنت (فرم+لیست)، محصولات مرتبط، بک‌گراند ۱/۲/۳، thumbها، ناوبری بعدی/قبلی.
2. **محصولات شگفت‌انگیز بنری** (۲۷ فیلد: شعار بخش، تصویر بنر، نوع کوئری، دسته/برچسب/محصولات/مستثنی، تعداد، مرتب‌سازی، تایمر...) — بنر قرمز + اسلایدر پاپ‌آپ محصول + countdown.
3. **محصولات شگفت‌انگیز ساده** (۲۸ فیلد) و **اسلایدری** (۳۴ فیلد) — واریانت‌های چیدمان.
4. **اسلایدر محصولات** (۴۳ فیلد!) و **کالکشن محصولات** (۴۹ فیلد) — سوئیچ‌پذیر بین واریانت‌ها (در واقع یک ویجت هسته با چیدمان‌ها).
5. **پکیج محصولات** (۲ فیلد + رندر ۲۳۹ خط): کارت پکیج با لیست آیتم‌ها + بج شماره + قیمت + دکمه + دات‌هاندلر (slider) — متصل به CRUD داشبورد.
6. **باکس سلیقه** (۷ فیلد، رندر ۳۵۷ خط) — پیشنهاد بر اساس سلیقه.
7. **گرید کارت‌ها** (۹ فیلد) — بنرهای گریدی دسکتاپ/موبایل.
8. **بنر** (ریپیتر `ishop_banners` با فیلد ستون‌بندی) → توسعه `banner-grid` با فیلدهای گرید ۲۴ستونی مرجع.
9. بلوک‌های هدر (۸): amazing-header (شگفت‌انگیز هدر با تایمر)، cart، logo، megamenu، menu، myaccount-button، responsive-menu (رندر ۲۷۲ خط!)، search — در تم کلاسیک به‌صورت کروم تم پیاده می‌شوند (نه ویجت آزاد)، با تنظیمات داشبورد.
10. بلوک‌های فوتر (۱۰): درباره/تماس/کپی‌رایت/اعتبار توسعه‌دهنده/منوها/پرفروش‌ها+بازدید/روش‌های پرداخت/خدمات/اجتماعی/نماد اعتماد.
11. بلوک‌های محصول تک (۱۷): گالری، عنوان، امتیاز، قیمت، استوک، سواچ، افزودن به سبد با استپر، تب‌ها، خدمات، اشتراک، مرتبط، upsell، breadcrumb، بج تخفیف، excerpt، meta، خروجی هوک — به‌صورت پارت‌های تمپلیت محصول.
12. بلوک‌های بلاگ تک (۹) و سبد (۳: cart/checkout/thankyou) و ورود (۱).

---

## ۶) اینونتی تنظیمات (معادل پنل وردپرس — ۱۵۹ کلید شناخته‌شده)

چهار صفحه مدیریت وردپرس پاریسما باید به داشبورد وبینا منتقل شوند (ساختار دقیق تب‌ها/فیلدها از wp-admin زنده استخراج شود — اطلاعات ورود نزد کاربر):

1. **تنظیمات کلی قالب (تب‌دار)** — کلیدهای شناخته‌شده از کد خوانا:
   - عمومی: `website_logo`, `website_mobile_logo`, `first_color`, سفید-برچسب (`ishop_white_label_*` ← بازنام‌گذاری)
   - هدر/سرچ: `ajax_search_activation`, `ajax_search_banner(_link)`, `ajax_search_default_suggestion`, `ajax_search_suggestion_type`, `mobile_ajax_search_activation`, `search_by_voice_activation`, `header_search_placeholder`, تاریخچه جستجو (localStorage)
   - منو/مگامنو: `megamenu_activation`, `megamenu_title`, `header_offers_activation/date/link/link_text_title/link_text_subtitle/text` (نوار پیشنهاد شگفت‌انگیز هدر با تایمر)
   - فوتر: `footer_about_us`, `footer_address(_title)`, `footer_copyright_text/year`, `footer_how_to_trust`, `footer_pay_ways`, `footer_services`, `footer_mostsale_activation`, `trust_symbol_1/2/3`, `social_media_*` (instagram, telegram, whatsapp, twitter, facebook, bale, eita, rubika, sorosh, igap), `hide_footer_cart_activity`
   - محصول: `single_product_*` (gallery_thumbnails_layout، display_rating، price_chart_activity، partpay_* اقساط، shipping_* زمان ارسال با `shipping_time_holidays_activity` و methods، warranty_text، notice_content، marketing_(fake_)(level) — نمایش شلوغی خرید، description_limit_*)، `product_card_partpay_*` (تصویر+متن اقساط روی کارت)، `global_product_labels`، `product_compare_activity/page`، `product_review_image_activity`, `product_review_voice_upload_activity` (دیدگاه با تصویر/صدا!)
   - فروشگاه: `shop_sidebar_activity/type`, `shop_filters_defualt_opened`, `shop_sidebar_active_filters`, `archive_category_slider_activity/display_mode`, `top_featured_attributes(_count)`
   - سبد/تسویه: `purchase_free_shipping_activity/price/symbol`, `checkout_map_activity/type/services_api_key`, `checkout_(sections|methods)_direction`, `ajax_add_to_cart_activity`, `float_add_to_cart_activity`
   - ثبت‌نام/ورود: `register_custom_fields`, `register_require_complete_activity`, `register_complete_*` (بنر/متن/دکمه/اجبار تکمیل), `register_default_email/fullname/password_activity`, `login_custom_url(_activation)`, `login_icon_image`, `login_password_activation`, `login_rules_link`, `popup_login_activity`, `google_login_activation`, `digits_activation` (OTP), `otp_debuging_activity`
   - سیستم‌های فعال/غیرفعال: `betterprice_system_activity` (قیمت بهتری سراغ دارید؟), `illegalreport_system_activity` (گزارش تخلف), `ishop_club_activation` (باشگاه مشتریان), `invoice_*` (فاکتور: سیستم، لوگو، بارکد، آدرس/تلفن/کدپستی فروشگاه، تصویر و SKU محصول در فاکتور، جهت چینش، متن تشکر فاکتور/رسید), `label_*` (برچسب/لیبل ارسال), `thankyou_*` (صفحه تشکر + کد تخفیف پس از خرید), `post_atc_activity`, `single_sidebar_*`
   - ۴۰۴: `main_404_background`
   - پشتیبانی: `support_call_number(_2/_3/_title)`, `support_email(_title)`
2. **منوی اصلی/مگامنو** (`ishop-main-menu`): ساختار ۳ سطحی + تصویر/آیکون + ترتیب drag&drop.
3. **استوری‌ها** (`ishop-stories`): مدیریت استوری‌ها + اسلایدها + تنظیمات ویوئر.
4. **پکیج‌ها** (`ishop-packages`): CRUD پکیج‌ها (آیتم‌ها، قیمت، بنر).

> نکته: کلیدها بالا «شِمای واقعی» پنل هستند چون از خود کد خوانای مرجع استخراج شده‌اند؛ متن‌های فارسی تب‌ها/فیلدها باید از wp-admin زنده (یا خروجی HTML پنل) برداشته شود. در پیاده‌سازی وبینا، ذخیره‌سازی طبق الگوی پنل‌های موجود (`StorefrontAppearancePanel` و `use-tenant-settings.tsx`) و کلیدهای NEW با پیشوند `classic_` نام‌گذاری شوند.

---

## ۷) فازبندی (هر فاز = یک پرامپت در `CLASSIC_THEME_PROMPTS.fa.md`)

| فاز | عنوان | خروجی کلیدی |
|---|---|---|
| P0 | تحلیل و مستندسازی مرجع | اسناد تحلیل هر صفحه در `classic-reference/analysis/` |
| P1 | اسکلت تم «کلاسیک» + ثبت | `src/themes/shop-classic/` + ثبت فرانت/بک |
| P2 | اسکین + توکن‌ها + فونت | `.sf-skin-classic2` + YekanBakh |
| P3 | هدر کامل (۸ بلوک مرجع) | تاپ‌بار/سرچ زنده/سبد/حساب/مگامنو/موبایل |
| P4 | فوتر کامل (۱۰ بلوک مرجع) | ستون‌ها/خبرنامه/نمادها/کپی‌رایت |
| P5 | هوم + ویجت‌های اصلی (استوری/شگفت‌انگیزها/اسلایدر/بنرها/پکیج/سلیقه...) | `src/builder/templates/shop-classic.ts` + ویجت‌های جدید |
| P6 | فروشگاه | تمپلیت shop + فیلتر/سورت/موبایل |
| P7 | محصول (۶ حالت، ۱۷ پارت) | تمپلیت product کامل |
| P8 | مقایسه + سبد + جشنواره + تسویه | ۴ صفحه |
| P9 | وبلاگ (آرشیو + تک‌نوشته، ۹ بلوک) | ۲ صفحه |
| P10 | FAQ + تماس + درباره + ۴۰۴ + هویت بصری | ۵ صفحه |
| P11 | ورود/ثبت‌نام + پنل کاربری | ۲ صفحه |
| P12 | پنل تنظیمات داشبورد (۴ پنل + ۱۵۹ کلید) | بخش ۶ |
| P13 | صفحه‌ساز: پنل طراحی تک‌تک المان‌ها | فیلدهای design |
| P14 | پیش‌فرض سایت‌های جدید + دموی کامل | سیدر provisioning |
| P15 | اعمال روی parisma | سوییچ تم + صفحات + دپلوی |
| P16 | QA نهایی مو‌به‌مو (دسکتاپ+موبایل) | چک‌لیست بخش ۹ |

---

## ۸) قوانین طلایی (نقض = باطل شدن کار)

1. **نام‌گذاری**: نام قالب منبع در هیچ خروجی محصولی ظاهر نشود؛ همه‌جا «کلاسیک» / `classic-` / `wb-`.
2. **مو به مو**: مرجع فقط `classic-reference/` است؛ هیچ خلاقیت بصری مجاز نیست.
3. **دوگانه‌ی دستگاهی**: هر بنر/اسلایدر/هدر فیلد جدا موبایل/دسکتاپ.
4. **تم‌محوری**: تم‌های موجود (حتی `ecommerce-classic` قدیمی) نباید تغییر بصری بگیرند؛ تغییرات جدید فقط در تم/اسکین کلاسیک.
5. **پیش‌فرض فقط سایت‌های جدید**؛ سایت‌های موجود با تم معتبر دست نمی‌خورند (بررسی رفتار TenantActivationService).
6. **RTL و فارسی**: متن‌های دقیق مرجع؛ اعداد فارسی طبق سیستم فعلی.
7. **تنظیم‌پذیری مطلق**: هیچ متن/رنگ/تصویر هاردکدِ غیرقابل‌ویرایش.
8. **Clean-room**: کد PHP مرجع فقط برای فهم ساختار؛ انتقال کد ممنوع — همه‌چیز React/Next.js + Laravel بومی.
9. **APIهای واقعی**: سبد/سفارش/دسترسی/دیدگاه با APIهای فعلی.
10. **فونت YekanBakh** فقط استفاده داخلی ریپو (fallback Vazirmatn) — انتشار عمومی ممنوع طبق قانون ریپو.
11. **بدون بیلد روی پرود**؛ دپلوی parisma طبق مستندات deploy + بکاپ + مسیر بازگشت.

---

## ۹) چک‌لیست QA نهایی

برای هر ۲۰ صفحه، مقایسه کنار‌به‌کنار در **دو ویوپورت (دسکتاپ ≥1280 و موبایل 390px)**:
ترتیب/تعداد سکشن‌ها، متن‌های فارسی، فاصله/شعاع/سایه/رنگ، بنرهای دوتایی، استوری‌بار+ویوئر، کارت محصول (بج‌ها/قیمت دوخطی/استپر ایجکسی/علاقه/مقایسه)، مگامنو ۳ سطح، ۶ حالت محصول، عملکرد مقایسه/سبد/تسویه، پنل/ورود، ۴۰۴، هویت بصری، بدون خطای کنسول، بدون رگرسیون تم‌های دیگر.

---

## ۱۰) دروازه‌های راستی‌آزمایی (خروجی خام هر فاز)

```bash
# فرانت (WebinoDashboard/frontend/)
npm run build && npm run lint && npm run test:builder && npm run check:widgets && npm run check:i18n
# بک (WebinoDashboard/backend/)
php artisan test --filter=ThemeCatalog   # و تست‌های مرتبط هر فاز
php artisan test --filter=Provision
```
قانون صفر خوش‌بینی: بدون خروجی خام، هیچ فازی «تمام» نیست.

---

## ۱۱) ریسک‌ها و نکات

- **پنل تنظیمات وردپرس**: ۹ فایل هسته مرجع رمزگذاری‌اند؛ ساختار دقیق پنل فقط از wp-admin زنده پاریسما قابل استخراج است (اطلاعات ورود از کاربر) — گیت ورود فاز P12.
- **المنتور → صفحه‌ساز**: دموی هوم با المنتور ساخته شده؛ بازسازی با ویجت‌های بومی (نه HTML خام)، مگر بنرهای صرفاً تصویری.
- **آیکون‌ها**: فونت icomoon → معادل lucide.
- **رسانه دمو**: URLهای دمو فقط برای دمو؛ محصول از آپلودور.
- **تصادم نام**: تم قدیمی `ecommerce-classic` (نام نمایشی «فروشگاه - کلاسیک») موجود است — نام نمایشی‌اش به «کلاسیک (نسخه قدیمی)» تغییر کند تا تم جدیدِ «کلاسیک» بدون ابهام باشد؛ کد/رفتارش دست نخورد.
- **مسیرها**: ساختار URL فعلی وبینا حفظ شود + ریدایرکت سازگار با WordpressRedirect برای لینک‌های قدیمی پاریسما (`/offers` → `/amazing-offers`).
- **حجم**: بزرگ‌ترین ریسک نیمه‌کاره‌ماندن است — فازها مستقل و هرکدام با DoD خودش.
