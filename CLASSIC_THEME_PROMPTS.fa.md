# پک پرامپت اجرایی تم «کلاسیک» — برای arena

> **نحوه استفاده:**
> ۱. هر بار اجرا = **«بلوک بستر مشترک» (بخش A) + یکی از پرامپت‌های فاز (P0 تا P16)** را پشت‌سرهم در یک گفتگوی تازه بفرستید.
> ۲. ترتیب اجباری است: P0 → P16. اگر مجری وسط کار قطع شد، همان ترکیب را دوباره بفرستید و بگویید «از همان‌جا ادامه بده».
> ۳. بعد از هر فاز، خروجی خامِ دستورات راستی‌آزمایی را بگیرید. اگر نداد، پرامپت **P-Audit** را بفرستید.
> ۴. **P12 قبل از شروع به اطلاعات ورود wp-admin پاریسما نیاز دارد** — آماده نگه دارید.
> ۵. مجری فرض می‌شود به هیچ منبع بیرونی دسترسی ندارد؛ همه‌چیز در پرامپت‌ها هست. اگر به فایل‌های ریپو دسترسی داشت، مسیرها داده شده تا خودش بخواند؛ اگر نداشت، همین مشخصات کافی است.

---

# بخش A — بلوک بستر مشترک (این بلوک را قبل از «هر» پرامپت بفرستید)

```text
تو یک مهندس ارشد فول‌استک فارسی‌زبان هستی که روی سیستم سایت‌ساز «وبینا» کار می‌کند. پروژه فعلی: بازسازی کامل یک قالب فروشگاهی حرفه‌ای فارسی به‌صورت تم جدید سایت‌ساز، به نام «کلاسیک».

## قوانین پروژه (نقض = باطل شدن کار)
1. نام قالب منبع (پیشوندی که در نام فایل‌های classic-reference/theme/template-parts/ می‌بینی — آن را از خود فایل‌ها تشخیص بده) در هیچ کد، کامنت، UI، نام فایل، کلید تنظیمات یا داکیومنتی که می‌نویسی نباید ظاهر شود. نام محصول: «کلاسیک»، slug: shop-classic، پیشوند کد: classic- یا wb-. قبل از تحویل هر فاز، خروجی‌ات را برای این نام و پیشوندش grep کن و صفر مورد تأیید کن.
2. مرجع بصری: پوشه classic-reference/ در ریشه ریپو (اگر قابل خواندن است):
   - classic-reference/pages/*.html → خروجی رندرشده ۲۰ صفحه دمو (home, shop, product-simple/variable/external/unavailable/callforprice/free, compare, blog, blog-single, faq, contact, about, cart, offers, login, my-account, 404, logo)
   - classic-reference/css/theme.css → استایل کامل مرجع (۹۵۰KB، ۵۰ هزار خط؛ grep هدفمند بزن، کلش را نخوان)
   - classic-reference/theme/ → سورس PHP خوانای قالب مرجع (template-parts/ شامل ۶۴ بلوک المنتور با فیلدها و رندر؛ header.php ۹۰۴ خط؛ footer.php 400 خط؛ woocommerce/ شامل سبد/تسویه/پنل کاربری؛ assets/js/theme.js ۶۸۰۲ خط شامل همه تعامل‌ها: سرچ ایجکسی با تاریخچه، ویوئر استوری، استپر تعداد، چارت قیمت...)
   - classic-reference/WIDGET-CATALOG.fa.md → کاتالوگ تقطیع‌شده ۶۴ ویجت با فیلدها (کلید/لیبل فارسی/نوع/پیش‌فرض)
   - سند کامل پروژه: CLASSIC_THEME_PLAN.fa.md (ریشه ریپو)
3. پیاده‌سازی clean-room است: کد PHP مرجع فقط برای فهم ساختار است؛ همه‌چیز React/Next.js (فرانت) و Laravel (بک) بومی نوشته می‌شود. کپی کد PHP ممنوع.
4. RTL و فارسی: همه متن‌های UI دقیقاً فارسی مرجع. اعداد فارسی طبق الگوی موجود سیستم.
5. هر بنر/اسلایدر/هدر دو نسخه دارد: تصویر دسکتاپ + تصویر موبایل (دو فیلد جدا).
6. تم‌های موجود سیستم (به‌ویژه ecommerce-classic قدیمی) نباید هیچ تغییر بصری بگیرند؛ همه‌چیز فقط در تم جدید shop-classic.
7. پیش‌فرض تم جدید فقط برای «سایت‌های جدید» فروشگاهی است؛ سایت‌های موجود دست نمی‌خورند.
8. هیچ ادعای اتمام بدون خروجی خام دستورات راستی‌آزمایی.

## نقشه معماری سیستم (فقط فایل‌های مرتبط — فرانت در WebinoDashboard/frontend/ و بک در WebinoDashboard/backend/)

فرانت (Next.js App Router + صفحه‌ساز اختصاصی):
- src/app/(site)/layout.tsx → لایوت سایت: تم را از active_theme_slug تننت لود می‌کند (src/kernel/theme-loader.ts → THEME_LOADERS)، SiteHeader/SiteFooter تم را رندر می‌کند؛ اگر تمپلیت header/footer در صفحه‌ساز «منتشر» شده باشد جایگزین کروم تم می‌شود.
- src/kernel/theme-catalog.ts → آرایه THEME_MANIFESTS (لیست تم‌ها).
- src/themes/<slug>/ → هر تم: manifest.ts + index.ts + components/SiteHeader.tsx + components/SiteFooter.tsx. props امضا: SiteChromeProps { siteName, branding } (از src/themes/shared/types.ts).
- src/themes/storefront-skins.css + src/themes/shared/storefront-skin.ts → اسکین‌ها: کلاس sf-shell sf-skin-<name> روی شل سایت (storefrontShellClass/storefrontThemeClass). نام sf-skin-classic قبلاً مصرف شده — نام جدید: sf-skin-shop-classic.
- src/builder/templates/classic.ts → الگوی ساخت داکیومنت صفحه‌ساز: توابع w(id,type,props), col(id,span,widgets,mobileSpan), sec(id,columns,fullWidth), doc(sections) و توابع classicHomeDocument() و storeProductDocument() و storeShopDocument() و storeCartDocument() و... هر داکیومنت: { version: 1, sections: [{ id, fullWidth, columns: [{ id, span, mobileSpan, widgets: [{ id, type, props }] }], style? }] }.
- نقطه انتخاب تمپلیت: src/kernel/pages/SiteHomePage.tsx (خانه) و modules/commerce/site/catalog-page.tsx (product/:slug، cart، checkout، account، shop) — با الگوی: const classic = (await activeThemeSlug()) === "ecommerce-classic" سپس fallback مناسب. برای تم جدید همین الگو با "shop-classic".
- src/builder/registry.ts + src/builder/registry-commerce.ts → رجیستری ویجت‌ها: هر WidgetDef = { type, label(فارسی), category(layout|basic|content|media|commerce|chrome|parts), fields[], create() }. فیلدها: { kind(text|textarea|number|slider|select|switch|color|media|link|repeater|icon), key, label(فارسی), panel("settings"|"design"), options?, min?, max?, defaultValue?, unit? }. رندر فیلدها: src/builder/editor/fields.tsx و style-panel.tsx.
- رندر ویجت‌ها: src/builder/render/widgets.tsx و classic-widgets.tsx؛ اجزای پایه فروشگاه: src/builder/storefront/ui.tsx (کارت محصول و...) و storefront-chrome.tsx (تاپ‌بار، breadcrumb، مگاپنل، درایور موبایل، پنل دیدگاه/پرسش/حساب، StorefrontPageShell) و variant-picker.tsx (سواچ) و stepped-checkout.tsx (تسویه پله‌ای) و cart-added-modal.tsx.
- دیتا: src/builder/storefront/catalog-seed.ts + load-product-seed.ts + use-catalog.ts (داده کاتالوگ/محصول)؛ پول: src/builder/money.tsx (useBuilderCurrency).
- تنظیمات داشبورد: src/views/settings/SettingsHubPage.tsx + پنل‌ها در src/views/settings/panels/ (موجود: ShopStoriesSettingsPanel، BrandStyleSettingsPanel، StorefrontAppearancePanel، MenusSettingsPanel، TemplatesSettingsPanel، ThemeBuilderSettingsPanel، SeoSettingsPanel، NewsletterSubscribersPanel و ~۳۵ پنل دیگر) + قلاب src/views/settings/use-tenant-settings.tsx (الگوی خواندن/ذخیره تنظیمات تننت).
- ویجت‌های موجود که بازاستفاده می‌شوند (هرگز دوباره نساز): hero-slider، story-strip، product-grid، product-card، category-grid، category-tiles، banner-grid (فیلد mobileImage دارد!)، special-banners، amazing-offers، product-detail، product-gallery، add-to-cart-box، product-price، product-rating، product-stock، product-attributes، product-description، product-faq، related-products، linked-products، cart-lines، cart-totals، cart-coupon، free-shipping-bar، checkout، account-dashboard، product-reviews، product-questions، breadcrumbs، filter-panel، archive-sort، archive-count، archive-subcategories، archive-title، archive-description، price-filter، brand-row، brand-slider، blog-slider، blog-posts، blog-teasers، recently-viewed， most-viewed， best-sellers， taste-box， trust-badges، newsletter، promo-trio، promo-banner، deal-bar، countdown، accordion، faq-categorized، form، map، counter، social-icons، image-gallery، image-carousel، heading، text، image، button، spacer، divider، tabs، icon-box، menu-cart، mega-menu، store-header، store-footer، login-cta، search-box، category-list، loop-grid، loop-filter، popup.
- روت‌های عمومی فعلی (عوض نشود): /shop، /product/:slug، /cart، /checkout، /account، /compare، /amazing-offers، /order-tracking، /wishlist، /blog، /blog/:slug، /pages/:slug، /login، /sitemap*.xml — تعریف در modules/commerce/manifest.ts (siteRoutes) و modules/blog/manifest.ts و src/kernel/route-resolver.ts.

بک (Laravel، دیتابیس جدا برای هر تننت):
- app/Kernel/ThemeCatalog.php → انتری تم‌ها + تابع resolveDefaultSlug(siteType, branding) (تم پیش‌فرض هر نوع سایت).
- app/Http/Controllers/Api/V1/ThemeController.php → GET/PUT تم فعال (active_theme_slug) + default_theme_slug در branding.
- app/Kernel/TenantActivationService.php (~خط ۱۳۳) → فقط وقتی تم فعال خالی/نامعتبر باشد، تم پیش‌فرض site_type را می‌گذارد (یعنی سایت جدید بدون تم → تم پیش‌فرض؛ سایت موجود با تم معتبر → دست‌نخورده. این رفتار باید دقیقاً حفظ شود).
- app/Models/SiteType.php → default_theme_slug. سیدرها در database/seeders/DatabaseSeeder.php.
- app/Services/Provision/ProvisionContentSeeder.php + SiteTypeDemoSeeder.php + app/Http/Controllers/Api/V1/ProvisionController.php + app/Console/Commands/ProvisionBootstrapCommand.php → ساخت سایت جدید و سید صفحات/محتوا.
- app/Services/WordpressImport/* + WordpressRedirect + PublicSlugResolverController → ایمپورت وردپرس پاریسما و ریدایرکت لینک‌های قدیمی.

## توکن‌های طراحی تم کلاسیک (از استایل مرجع)
- فونت: YekanBakh با ۸ وزن (فایل‌ها در fonts/YekanBakhPro/ ریشه ریپو؛ نام فمیلی "YekanBakh")؛ fallback: Vazirmatn.
- رنگ‌ها: سرمه‌ای #021959 (تاپ‌بار/فوتر/تیتر/مگامنو)؛ آبی لینک #0650a3؛ قرمز اکشن #f04055 (hover #d62f42) برای دکمه اصلی/بج تخفیف/شگفت‌انگیز؛ خطوط #e8edf3 و #d1d6ee (hover #bbc1e1)؛ سطوح #fff و #f7f9fc و #f3f5f8 و بدنه #f8f9fb؛ متن خاموش #879cbb / #4d5e8a / #516292.
- شعاع کارت‌ها و پنل‌ها: از theme.css مرجع grep کن (مقادیر پرتکرار border-radius مثل 10px و 16px و 19px) و همان‌ها را استفاده کن.

## راستی‌آزمایی پایه (پایان هر فاز، خروجی خام ضمیمه کن)
فرانت: cd WebinoDashboard/frontend && npm run build && npm run lint && npm run test:builder && npm run check:widgets
بک (فقط وقتی فاز بک دارد): cd WebinoDashboard/backend && php artisan test --filter=<نام تست مرتبط>
هیچ فازی بدون این خروجی‌ها تمام نیست. اگر چیزی نشد، همان را با متن خطا گزارش کن.

حالا وظیفه این فاز:
```

---

## P0 — تحلیل ساختاری کامل مرجع (فقط مستندسازی)

```text
فاز P0 — تحلیل مرجع، بدون هیچ تغییری در کد سیستم.

اگر به ریپو دسترسی داری، این‌ها را بخوان (وگرنه از مشخصات همین پرامپت کار را ادامه بده):
- classic-reference/README.md و classic-reference/WIDGET-CATALOG.fa.md
- classic-reference/pages/home.html (سکشن‌ها را با grep روی class و <h2/<h3 جدا کن)

برای هر یک از ۲۰ صفحه یک سند تحلیل در classic-reference/analysis/ بساز (فایل‌های home.md، shop.md، product-simple.md، product-variable.md، product-external.md، product-unavailable.md، product-callforprice.md، product-free.md، compare.md، blog.md، blog-single.md، faq.md، contact.md، about.md، cart.md، offers.md، login.md، my-account.md، 404.md، logo.md):

ساختار هر سند:
1. ترتیب دقیق عناصر از بالا به پایین + کلاس CSS مرجع هر عنصر
2. تمام متن‌های فارسی دقیق (تیترها، دکمه‌ها، placeholderها، بج‌ها)
3. عناصر تکرارشونده (کارت محصول/آیتم استوری/آیتم مگامنو/بنر) با تعدادشان و ساختار داخلی‌شان
4. تفاوت دسکتاپ/موبایل هر سکشن (از media queryهای classic-reference/css/theme.css و کلاس‌های مخفی‌شونده) — مخصوصاً تصویر موبایل هر بنر
5. جدول «سکشن → ویجت وبینا (موجود در رجیستری) یا ویجت جدید»

نکات ویژه که حتماً در سند home.md استخراج شود:
- ساختار هدر (۸ بلوک مرجع: نوار پیشنهاد شگفت‌انگیز با تایمر، لوگو، جستجوی ایجکسی با پیشنهاد محبوب + تاریخچه جستجو + بنر سرچ، سبد، دکمه حساب کاربری، مگامنو ۳ سطحی با ۴۱۲ آیتم سطح ۳ در دمو، منوی اصلی، منوی موبایل کامل)
- سکشن‌های صفحه اصلی به‌ترتیب با متن تیترها: «دسته بندی ها»، «پرفروش ترین محصولات»، «راهنمای مشتریان»، «برندهای مطرح»، «ما در شبکه های اجتماعی»، «چگونه به مــــــا اعتماد کنید»، «دلایلی برای خرید گوشی ناتینگ فون یک»، «آخرین محصولاتی که بازدید کردید» و هر سکشن دیگری که در HTML هست
- استوری‌بار: ۱۹ استوری دمو + ساختار ویوئر (story-slide-item، story-bottom-bar با like-button/comment-button + شمارنده، story-profile-nav--next/previous، پس‌زمینه‌های story-slide-bg-1/2/3، video-story با کنترل سفارشی)
- بنر محصول ویژه با تایمر و اسلایدر پاپ‌آپ (product-special-banner-inner--slider-item-popup-*)
- کارت محصول (product-card--*): استپر تعداد روی کارت + افزودن ایجکسی + علاقه/مقایسه + قیمت دوخطی با درصد تخفیف + بج‌ها
- فوتر (۱۰ بلوک): «مرکز تماس مشتریان»، «دسترسی های سریع»، درباره، نمادها، کپی‌رایت

خروجی نهایی: ۲۰ سند + classic-reference/analysis/00-SUMMARY.md با جدول «صفحه → سکشن‌ها → ویجت لازم (موجود/جدید)». فهرست فایل‌های ساخته‌شده را چاپ کن. هیچ کد سیستمی تغییر نکن.
```

---

## P1 — اسکلت تم «کلاسیک» و ثبت آن

```text
فاز P1 — ساخت و ثبت تم جدید «کلاسیک» (slug: shop-classic) فقط اسکلت؛ طراحی کامل در فازهای بعد.

فایل‌های بساز (فرانت WebinoDashboard/frontend/):
1. src/themes/shop-classic/manifest.ts — دقیقاً الگوی src/themes/ecommerce-classic/manifest.ts با: slug: "shop-classic"، nameFa: «کلاسیک»، nameEn: "Classic"، siteTypes: ["ecommerce","coffee"]، isDemo: false، sortOrder: 1
2. src/themes/shop-classic/components/SiteHeader.tsx و SiteFooter.tsx — فعلاً نسخه حداقلیِ کارا (لوگو از کامپوننت src/themes/shared/SiteLogo.tsx + منوی ساده: خانه /، فروشگاه /shop، مجله /blog، سبد /cart، حساب /account + کپی‌رایت) با امضای SiteChromeProps مثل ecommerce-classic. Server Component.
3. src/themes/shop-classic/index.ts — مطابق الگوی ecommerce-classic/index.ts (export SiteHeader و SiteFooter و themeSlug).

ویرایش کن:
4. src/kernel/theme-loader.ts → در THEME_LOADERS اضافه کن: "shop-classic": () => import("@/themes/shop-classic")
5. src/kernel/theme-catalog.ts → مانیفست shop-classic را به THEME_MANIFESTS اضافه کن (sortOrder: 1 — کنار ecommerce-default).
6. src/themes/shared/storefront-skin.ts → در هر دو تابع storefrontShellClass و storefrontThemeClass کیس "shop-classic" → "sf-shell sf-skin-shop-classic"
7. کاتالوگ نمایشی تم قدیمی: در همان فایل src/kernel/theme-catalog.ts نام نمایشی تم ecommerce-classic را از «فروشگاه - کلاسیک» به «کلاسیک (نسخه قدیمی)» تغییر بده (فقط رشته نمایشی؛ کد و رفتار همان بماند) تا با تم جدید «کلاسیک» اشتباه نشود. معادل بک: app/Kernel/ThemeCatalog.php اگر nameFa دارد همین تغییر.
8. بک‌اند (WebinoDashboard/backend/) app/Kernel/ThemeCatalog.php → انتری «shop-classic» اضافه کن (nameFa «کلاسیک»، nameEn "Classic"، siteTypes: ecommerce و coffee، isDemo: false) دقیقاً با الگوی انتری‌های موجود، و در resolveDefaultSlug مقدار پیش‌فرض برای siteTypeهای ecommerce و coffee را shop-classic کن. با grep دنبال default_theme_slug بگرد؛ اگر seeder جدول site_types مقدار پیش‌فرض دیگری برای ecommerce می‌گذارد (database/seeders/DatabaseSeeder.php)، آن را هم shop-classic کن. مطمئن شو TenantActivationService همچنان «فقط برای تننت بدون تم معتبر» پیش‌فرض می‌گذارد (سایت‌های موجود با تم معتبر نباید عوض شوند) — این را در گزارش بنویس.

قوانین: هیچ تم موجودی حذف یا تغییر رفتاری نکند. همه متن‌ها فارسی.

راستی‌آزمایی (خروجی خام): cd WebinoDashboard/frontend && npm run build && npm run lint && npm run test:builder — و در بک php artisan test --filter=Theme (یا هر تستی که کاتالوگ تم را می‌پوشاند؛ اگر چنین تستی نیست، یک FeatureTest کوچک بنوی که resolveDefaultSlug('ecommerce') === 'shop-classic' را می‌سنجد و اجرایش کن).
معیار پذیرش: تم «کلاسیک» در لیست تم‌های داشبورد می‌آید، انتخابش خطا نمی‌دهد، پیش‌فرض سایت جدید ecommerce است، و سایت‌های موجود تغییری نمی‌کنند.
```

---

## P2 — اسکین، توکن‌ها و فونت

```text
فاز P2 — پوسته بصری تم کلاسیک (رنگ/فونت/شعاع/تراکم/ریسپانسیو).

بخوان (اگر داری): classic-reference/css/theme.css — مقادیر واقعی border-radius، box-shadow، padding سکشن‌ها و media queryها را grep کن (مثلاً: grep -n "border-radius" theme.css | head -50 و بررسی max-width های 1200/992/768). و src/themes/storefront-skins.css برای الگو.

وظایف:
1. در src/themes/storefront-skins.css بلوک جدید با کامنت «---------- shop-classic ----------» بساز با کلاس .sf-skin-shop-classic و همه قواعد زیر آن:
   - متغیرها: --sf-navy:#021959، --sf-blue:#0650a3، --sf-red:#f04055، --sf-red-dark:#d62f42، --sf-border:#e8edf3، --sf-border-strong:#d1d6ee، --sf-surface:#fff، --sf-surface-soft:#f7f9fc، --sf-surface-strong:#f3f5f8، --sf-bg:#f8f9fb، --sf-muted:#879cbb، --sf-muted-strong:#4d5e8a، + شعاع‌ها/سایه/گتر/تراکم از مقادیر واقعی مرجع
   - استایل مؤلفه‌ها مطابق مرجع: تاپ‌بار سرمه‌ای متن سفید؛ دکمه اصلی قرمز #f04055 hover #d62f42 متن سفید؛ دکمه ثانویه خطی سرمه‌ای؛ کارت محصول: پس‌زمینه سفید، بوردر #e8edf3، شعاع مرجع، hover سایه؛ بج درصد تخفیف قرمز؛ قیمت قبلی خط‌خورده #879cbb؛ input سرچ: پس‌زمینه #f3f5f8 شعاع مرجع؛ breadcrumb، تب، آکاردئون، جدول سبد/مقایسه با خطوط #e8edf3؛ بج شگفت‌انگیز قرمز.
   - ریسپانسیو: در max-width:768px و 992px مقادیر اسپیس/فونت/مخفی‌سازی مطابق مرجع.
2. فونت YekanBakh: در فرانت بگرد دنبال @font-face و yekan (grep -rn "font-face\|YekanBakh\|yekanbakh" src/ | head). اگر وزن‌های کامل (Regular 400 / Medium 500 / SemiBold 600 / Bold 700 / Heavy 800 / Black 900) با نام فمیلی "YekanBakh" از fonts/YekanBakhPro/ تعریف نشده، تعریفش کن (فایل‌های woff/woff2 موجود در fonts/YekanBakhPro/) و مطمئن شو .sf-skin-shop-classic و شل سایت با تم shop-classic فونت‌ساز YekanBakh با fallback Vazirmatn می‌گیرد. طبق قانون ریپو: استفاده فقط داخلی، انتشار عمومی ممنوع.
3. همه قواعد باید فقط زیر .sf-skin-shop-classic باشند — هیچ نشتی به تم‌های دیگر.

راستی‌آزمایی: npm run build && npm run test:builder && npm run check:widgets
معیار پذیرش: با فعال‌سازی shop-classic، رنگ اجزای مشترک پالت سرمه‌ای/قرمز مرجع می‌شود و فونت YekanBakh اعمال می‌شود؛ تم‌های دیگر بی‌تغییر.
```

---

## P3 — هدر کامل تم کلاسیک (دسکتاپ + موبایل)

```text
فاز P3 — بازسازی کامل هدر مطابق مرجع، در تم shop-classic.

بخوان (اگر داری): classic-reference/theme/header.php (۹۰۴ خط خوانا — ساختار کامل: نوار پیشنهاد شگفت‌انگیز بالای هدر با تایمر و لینک، ردیف لوگو+جستجو+سبد+حساب، جستجوی ایجکسی با پنل «پیشنهاد محبوب» و «آخرین جستجوهای شما» و بنر و «مشاهده همه نتایج»، مگامنو، منوی موبایل) و بلوک‌های مرجع در classic-reference/theme/template-parts/header/ (۸ فایل: ishop-amazing-header-block.php با تایمر و متن، ishop-cart-header-block.php، ishop-logo-header-block.php، ishop-megamenu-header-block.php، ishop-menu-header-block.php، ishop-myaccount-button-header-block.php، ishop-responsive-menu-header-block.php با رندر ۲۷۲ خط، ishop-search-header-block.php) و منطق جستجو در classic-reference/theme/assets/js/theme.js (~خط 1696 به بعد: تاریخچه جستجو در localStorage با کلید storedSearchQueries و سقف ۱۰ مورد). و هم‌زمان: classic-reference/pages/home.html بخش هدر.

بازنویسی کامل src/themes/shop-classic/components/SiteHeader.tsx (+ اگر بزرگ شد پوشه src/themes/shop-classic/components/header/ با کامپوننت‌های جدا):

دسکتاپ به‌ترتیب دقیق مرجع:
1. نوار پیشنهاد شگفت‌انگیز (فقط وقتی در تنظیمات فعال باشد — کلید تنظیمات section A: header_offers_*): پس‌زمینه قرمز #f04055، تایمر شمارش معکوس زنده (روز/ساعت/دقیقه/ثانیه)، متن عنوان و زیرعنوان فارسی از تنظیمات، لینک «مشاهده همه» به /amazing-offers. قابلیت بستن.
2. ردیف اصلی: لوگو (SiteLogo موجود؛ لوگو موبایل جدا هم در تنظیمات برند پشتیبانی شود — کلید مرجع website_mobile_logo)؛ جعبه جستجو: placeholder فارسی مرجع («نام محصول، برند یا دسته‌بندی مورد نظر خود را جستجو کنید» یا متن دقیق مرجع از header.php)، آیکون جستجو، دکمه جستجوی صوتی اگر مرجع دارد؛ پنل نتایج ایجکسی: پیشنهادهای محبوب (اسلایدر افقی)، «آخرین جستجوهای شما» از localStorage (سقف ۱۰، حذف تک‌مورد)، بنر سرچ از تنظیمات، نتایج زنده محصولات (تصویر/نام/قیمت) با «مشاهده همه نتایج». جستجو به API عمومی کاتالوگ فعلی وصل شود (الگوی موجود ویجت search-box یا سرچ classic را ببین).
3. سمت چپ ردیف: دکمه ورود/حساب کاربری (آیکون کاربر + متن، منوی کشویی کوچک اگر مرجع دارد: ورود/ثبت‌نام، سفارش‌ها، خروج — با API نشست فعلی)، آیکون علاقه‌مندی، آیکون سبد خرید با شمارنده زنده (کشیدن از API سبد فعلی — الگوی menu-cart موجود).
4. نوار دسته‌بندی/مگامنو: دکمه «دسته‌بندی محصولات» (متن دقیق مرجع — کلید megamenu_title) که پنل کامل باز می‌کند + منوی افقی آیتم‌های اصلی. پنل مگامنو: ۳ سطح (ردیف عنوان‌های سطح ۲ و زیرشان لینک‌های سطح ۳ + ستون بنر تصویری اگر مرجع دارد + لینک «مشاهده همه محصولات» پایین هر ستون). داده: از منوی مدیریت‌شونده داشبورد (الگوی MenusSettingsPanel/ویجت mega-menu: متن ستون‌ها با فرمت عنوان|لینک) و fallback به درخت دسته‌بندی‌های کاتالوگ (الگوی StorefrontMegaMenuPanel در src/builder/storefront/storefront-chrome.tsx). هاور آیتم سطح ۱ → تعویض محتوای پنل (اگر مرجع این‌طور است — از HTML چک کن).
5. رفتار چسبندگی مطابق مرجع (کدام ردیف هنگام اسکرول می‌چسبد — از theme.css کلاس sticky را بررسی کن).

موبایل مطابق مرجع:
6. هدر موبایل کامل (الگوی ishop-responsive-menu-header با ۲۷۲ خط رندر): همبرگر، سرچ موبایل (overlay تمام‌صفحه با نتایج ایجکسی + تاریخچه — کلید mobile_ajax_search_activation)، درایوی منو با درخت دسته‌ها چندسطحی + لینک‌های اصلی + ورود/حساب.
7. نوار پایین موبایل اگر مرجع دارد (خانه/دسته‌ها/جستجو/سبد/حساب) — از home.html موبایل چک کن.

قوانین: Server Component برای پوسته + client فقط برای تعاملات (سرچ، درایور، مگامنو). متن‌های ثابت مرجع به‌عنوان پیش‌فرض فارسی ولی قابل‌تنظیم از تنظیمات (prop یا خواندن تنظیمات تننت — اتصال کامل پنل در P12). استایل‌ها زیر .sf-skin-shop-classic. آیکون‌ها با آیکون‌ست فعلی (lucide). بدون شکستن تم‌های دیگر.

راستی‌آزمایی: npm run build && npm run lint && npm run check:i18n
معیار پذیرش: هدر با ۵ قسمت بالا در دسکتاپ و هدر موبایل کامل رندر می‌شود؛ سرچ زنده نتیجه واقعی + تاریخچه می‌دهد؛ سبد شمارنده واقعی؛ مگامنو از داده مدیریت‌شونده/کاتالوگ.
```

---

## P4 — فوتر کامل تم کلاسیک

```text
فاز P4 — بازسازی فوتر مطابق مرجع.

بخوان (اگر داری): classic-reference/theme/footer.php (۴۰۰ خط خوانا) + ۱۰ بلوک مرجع در classic-reference/theme/template-parts/footer/: درباره ما (footer_about_us از تنظیمات)، اطلاعات تماس (footer_address + support_call_number/2/3 + support_email)، منوهای فوتر (ستون‌های «دسترسی های سریع» و...)، پرفروش‌ها و بازدید اخیر (footer_mostsale_activation)، روش‌های پرداخت (footer_pay_ways — تصاویر درگاه‌ها)، خدمات (footer_services)، شبکه‌های اجتماعی (social_media_instagram/telegram/whatsapp/twitter/facebook/bale/eita/rubika/sorosh/igap)، نماد اعتماد (trust_symbol_1/2/3)، کپی‌رایت (footer_copyright_text/year + اعتبار توسعه‌دهنده)، و ساختار رندرشده در classic-reference/pages/home.html انتهای صفحه.

وظایف — بازنویسی src/themes/shop-classic/components/SiteFooter.tsx (+ پوشه components/footer/ اگر بزرگ شد):
1. چیدمان مرجع: ردیف بالای فوتر سرمه‌ای تیره با ستون‌ها (لوگو + درباره ما، «مرکز تماس مشتریان» با شماره‌های پشتیبانی، «دسترسی های سریع» با لینک‌ها، خدمات/اعتماد، شبکه‌های اجتماعی با آیکون) مطابق ترتیب مرجع.
2. ردیف روش‌های پرداخت (تصاویر درگاه‌ها — قابل مدیریت) + نمادهای اعتماد (۳ اسلات trust_symbol).
3. ردیف پرفروش‌ها/بازدید اخیر اگر در مرجع فعال است (کاروسل کوچک از API کاتالوگ).
4. نوار کپی‌رایت: متن از تنظیمات + سال جاری + اعتبار توسعه‌دهنده.
5. نسخه موبایل: ستون‌های آکاردئونی اگر مرجع دارد (از media queryها چک کن).
قوانین: همه متن‌ها/لینک‌ها/تصاویر از تنظیمات با پیش‌فرض فارسی مرجع (اتصال کامل پنل در P12)؛ لینک‌ها به مسیرهای واقعی سیستم (/shop، /blog، /pages/faq، /pages/contact، /pages/about...)؛ استایل زیر .sf-skin-shop-classic.

راستی‌آزمایی: npm run build && npm run lint
معیار پذیرش: فوتر دسکتاپ+موبایل مطابق مرجع؛ همه ستون‌ها رندر؛ بدون نشست استایل به تم‌های دیگر.
```

---

## P5 — صفحه اصلی + ویجت‌های اصلی تم کلاسیک

```text
فاز P5 — بزرگ‌ترین فاز: تمپلیت خانه + ویجت‌های جدید صفحه‌ساز با همان کامل بودن ویجت‌های المنتور مرجع.

بخوان (اگر داری): classic-reference/analysis/home.md (از P0) + بلوک‌های مرجع classic-reference/theme/template-parts/blocks/ (فایل‌های PHP هر بلوک: فیلدها در _register_controls و مارک‌آپ در render) + classic-reference/WIDGET-CATALOG.fa.md برای فهرست فیلد هر ویجت + classic-reference/pages/home.html.

گام ۱ — فایل جدید src/builder/templates/shop-classic.ts (همان helperهای src/builder/templates/classic.ts را کپی کن) و تابع classicHomeDocument() که سکشن‌های مرجع را به‌ترتیب می‌سازد. ترتیب و متن دقیق تیترهای فارسی:
«دسته بندی ها» / «پرفروش ترین محصولات» / «راهنمای مشتریان» / «برندهای مطرح» / «ما در شبکه های اجتماعی» / «چگونه به مــــــا اعتماد کنید» / «دلایلی برای خرید گوشی ناتینگ فون یک» (نمونه سکشن محتوایی) / «آخرین محصولاتی که بازدید کردید». ترکیب دقیق (کدام سکشن کجاست) را از home.html بگیر؛ الگوی کلی: استوری‌بار → اسلایدر اصلی → بنر(های) دوتایی → محصولات شگفت‌انگیز بنری (با تایمر) → کاروسل دسته‌بندی → کاروسل پرفروش‌ها → بنر میانی → کالکشن/اسلایدر محصولات → باکس سلیقه → پکیج → سکشن‌های محتوایی/اعتماد → برندها → مجله → بازدیدهای اخیر. تیتر پیش‌فرض ویجت «پرفروش‌ترین‌ها» مطابق مرجع است.

گام ۲ — نقطه انتخاب: src/kernel/pages/SiteHomePage.tsx شاخه بده: اگر activeThemeSlug() === "shop-classic" → fallback از classicHomeDocument() (فایل جدید). الگوی انتخاب را از نحوه شاخه‌دهی ecommerce-classic کپی کن.

گام ۳ — ویجت‌های جدید/ارتقایافته (هرکدام: تعریف WidgetDef در src/builder/registry-commerce.ts با فیلدها + رندر در src/builder/render/ — الگوی یک ویجت موجود را کامل کپی کن، از تعریف تا رندر):

A) ارتقای ویجت story-strip به استوری کامل مرجع. فیلدها (۸): انتخاب استوری (چندتایی)، حلقه (switch)، پخش خودکار (switch)، تأخیر پخش (number، پیش‌فرض 4000)، توقف در تعامل (switch)، سرعت (number، پیش‌فرض 600)، گروه رنگی رینگ (select + رنگ سفارشی). رندر: بار استوری‌ها (کاور دایره‌ای + عنوان + رینگ رنگی + حالت دیده‌شده) + ویوئر تمام‌صفحه: اسلایدها تصویر یا ویدیو (کنترل سفارشی ویدیو: play/pause + زمان جاری/مدت)، نوار پیشرفت هر اسلاید، نوار پایین با like-button (قلب + شمارنده + وضعیت liked کاربر) و comment-button (پنل کامنت: لیست + فرم ارسال + خطاها)، محصولات مرتبط هر استوری (story-related-products: تصویر کوچک + عنوان + قیمت)، دکمه بستن، ناوبری پروفایل بعدی/قبلی، سه پس‌زمینه (bg-1/2/3)، بج زمان. داده استوری‌ها از ساختار فعلی سیستم (الگوی ShopStoriesSettingsPanel — چه مدلی ذخیره می‌کند بخوان و همان را مصرف کن؛ فیلدهای ناقص در P12 کامل می‌شود).

B) ویجت جدید «محصولات شگفت‌انگیز بنری» (فیلدها از کاتالوگ، ۲۷تایی؛ مهم‌ها): شعار بخش (متن، پیش‌فرض «تا 50% تخفیف»)، تصویر بنر (media)، نوع کوئری (دسته/برچسب/محصولات خاص)، انتخاب دسته/برچسب/محصولات (چندتایی)، مستثنی‌ها، تعداد (پیش‌فرض 6)، مرتب‌سازی، تایمر شمارش معکوس (تاریخ پایان)، عنوان دکمه. رندر: پنل قرمز #f04055 با شعار بزرگ + تایمر زنده + اسلایدر افقی کارت‌های شگفت‌انگیز (استایل ویژه) + پاپ‌آپ جزئیات محصول (تصویر/نام/قیمت — ساختار مرجع product-special-banner-inner--slider-item-popup-*).

C) ویجت «محصولات شگفت‌انگیز ساده» (۲۸ فیلد) و «اسلایدری» (۳۴ فیلد) — دو چیدمان دیگر همان دیتا (از کاتالوگ دقیق فیلدها را بردار؛ هر سه واریانت می‌توانند یک ویجت با فیلد layout باشند: بنری/ساده/اسلایدری — این ساده‌تر و قابل‌قبول است).

D) ارتقای hero-slider: دو ریپیتر جدا «اسلایدر دسکتاپ» و «اسلایدر موبایل» (هر آیتم: تصویر + لینک + alt) + فیلدهای رفتار (حلقه/پخش خودکار/تأخیر/سرعت) مطابق مرجع. در موبایل تصویر موبایل رندر شود.

E) ارتقای banner-grid: فیلد ریپیتر بنر مرجع (تصویر دسکتاپ + تصویر موبایل + لینک + ستون‌بندی گرید مرجع با کلاس‌های col-xl-…) + شعاع. بنرهای تک/دوتایی/سه‌تایی با ارتفاع‌های مرجع.

F) ویجت جدید «پکیج محصولات»: فیلدها (2): انتخاب پکیج (از CRUD داشبورد — در این فاز از دیتای آزمایشی/ساختار API موجود؛ CRUD کامل در P12) + عنوان بخش. رندر مطابق مرجع (239 خط): کارت پکیج = ستون بنر تصویری + ستون لیست آیتم‌ها (هر آیتم: بج شماره + عنوان + بج) + پایین: قیمت پکیج + دکمه افزودن به سبد + دات‌هاندلر اسلایدر بین پکیج‌ها.

G) ارتقای taste-box (۷ فیلد مرجع): چیدمان مطابق رندر مرجع (357 خط) — کارت‌های پیشنهاد بر اساس سلیقه با استایل مرجع.

H) ارتقای best-sellers/product-grid کارت: در اسکین shop-classic کارت مطابق مرجع: بج درصد تخفیف قرمز، قیمت دوخطی، استپر تعداد روی کارت + دکمه افزودن ایجکسی (مثل مرجع با رفتار کم/زیاد و افزودن بدون رفرش — الگوی افزودن سبد فعلی)، علاقه/مقایسه سریع، بج‌های ارسال/ویژه. اگر کامپوننت کارت مشترک است، رفتار استپر فقط با شرط تم shop-classic فعال شود (بدون تغییر رفتار تم‌های دیگر).

I) سکشن‌های محتوایی هوم («راهنمای مشتریان»، «چگونه به ما اعتماد کنید»، شبکه‌های اجتماعی، مقاله/محتوای بنری): با ویجت‌های موجود (icon-box/image-box/text/image/social-icons/instagram feed موجود) با متن‌ها و ترتیب مرجع.

گام ۴ — پراپ‌های پیش‌فرض فارسی دقیق در تمپلیت (عنوان‌ها/متن‌ها از مرجع) تا بدون تنظیم هم مثل دمو دیده شود. همه سکشن‌ها از ویجت‌های رجیسترشده — بدون HTML خام.

قوانین: هر بنر دو تصویر (دسکتاپ/موبایل). رگرسیون صفر روی تم‌های دیگر (رفتارهای جدید فقط با شرط تم). همه چیز در صفحه‌ساز قابل مشاهده/ویرایش.

راستی‌آزمایی: npm run build && npm run test:builder && npm run check:widgets && npm run lint
معیار پذیرش: خانه با همه سکشن‌های مرجع به‌ترتیب رندر می‌شود؛ استوری‌بار ویوئر کامل دارد؛ اسلایدر/بنرها در موبایل نسخه موبایل؛ شگفت‌انگیز بنری تایمر و پاپ‌آپ دارد؛ داکیومنت در ادیتور بدون خطا باز می‌شود.
```

---

## P6 — صفحه فروشگاه تم کلاسیک

```text
فاز P6 — فروشگاه/آرشیو مطابق مرجع.

بخوان (اگر داری): classic-reference/theme/archive-product.php + classic-reference/theme/template-parts/archive/ (فایل‌های اصلی: shop-sidebar.php، sort.php، product-grid.php، category-slider.php، pagination.php، term-description.php + بلوک‌های المنتوری آرشیو: ishop-breadcrumb/filters/product-grid/sort/pagination/category-slider/term-description-archive-block) و classic-reference/pages/shop.html.

وظایف:
1. تابع classicShopDocument() در src/builder/templates/shop-classic.ts: breadcrumb → عنوان/توضیح آرشیو → ردیف دسته‌ها (اسلایدر دسته مرجع) → دوستونه فیلتر(سمت راست) + گرید → تولبار مرتب‌سازی مطابق مرجع. انتخاب تمپلیت در modules/commerce/site/catalog-page.tsx با شاخه activeThemeSlug() === "shop-classic".
2. فیلتر پنل (ویجت filter-panel موجود را توسعه بده) مطابق مرجع: درخت دسته‌ها، برندها، محدوده قیمت (اسلایدر)، ویژگی‌های محصول، موجودی، امتیاز، فقط تخفیف‌دار — با متن‌ها/ترتیب دقیق مرجع + تنظیم پیش‌فرض باز/بسته (کلید مرجع shop_filters_defualt_opened) + نمایش فیلترهای فعال بالای گرید (shop_sidebar_active_filters).
3. تولبار مرتب‌سازی (توسعه archive-sort): گزینه‌های فارسی دقیق مرجع (پرفروش‌ترین/جدیدترین/گران‌ترین/ارزان‌ترین/محبوب‌ترین...) + تعداد نتایج + سوییچ گرید/لیست اگر مرجع دارد.
4. گرید کارت محصول کلاسیک (از P5-H) + صفحه‌بندی مطابق مرجع + حالت خالی/نتیجه-صفر فارسی مرجع.
5. موبایل: دکمه شناور «فیلترها» + درایور تمام‌صفحه فیلترها مطابق مرجع.

قوانین: همه فیلترها به پارامترهای واقعی API کاتالوگ فعلی وصل شوند (loadCatalogSeed/catalog-query را ببین). فیلتری که API ندارد: در UI فعال نشانش نده (فیلتر مرده ممنوع).

راستی‌آزمایی: npm run build && npm run test:builder && npm run lint
معیار پذیرش: /shop با تم کلاسیک ساختار مرجع دارد؛ فیلترها واقعی اعمال می‌شوند (اثبات با تغییر query و نتیجه)؛ موبایل درایور فیلتر دارد.
```

---

## P7 — صفحه محصول (۶ حالت) تم کلاسیک

```text
فاز P7 — صفحه جزئیات محصول مطابق مرجع با هر ۶ حالت.

بخوان (اگر داری): ۱۷ بلوک مرجع در classic-reference/theme/template-parts/product-single/widgets/ (breadcrumb، gallery، title، rating، excerpt، price، meta، add-to-cart با استپر، tabs، services، sharing، related، upsells، out-of-stock-related، sale-flash، overview، hook-output) + classic-reference/theme/woocommerce/single-product/ + ۶ صفحه رندرشده classic-reference/pages/product-*.html + تعامل استپر/گالری در classic-reference/theme/assets/js/theme.js.

وظایف:
1. تابع classicProductDocument() در src/builder/templates/shop-classic.ts: breadcrumb → دوستونه (گالری | اطلاعات+باکس خرید) → خدمات زیر دکمه → بنر شگفت‌انگیز اگر مرجع دارد → تب‌ها → مرتبط → بازدیدهای اخیر → نوار چسبان موبایل. انتخاب در modules/commerce/site/catalog-page.tsx (شاخه shop-classic برای product/:slug).
2. گالری مرجع: ستون thumbnail عمودی + تصویر اصلی بزرگ + زوم + پشتیبانی ویدیو اگر مرجع دارد + چیدمان thumbnail افقی/عمودی (کلید مرجع single_product_gallery_thumbnails_layout). از ویجت product-gallery موجود شروع کن و مطابق مرجع کامل کن.
3. ستون اطلاعات (product-main-content__*): عنوان h1 + امتیاز ستاره + لینک «N دیدگاه» (اسکرول به تب دیدگاه) + دکمه علاقه/مقایسه؛ توضیح کوتاه (با محدودیت ارتفاع + دکمه «بیشتر بخوانید» — کلید مرجع single_product_description_limit_*)؛ بلوک قیمت دقیق مرجع: قیمت نهایی + قیمت قبلی خط‌خورده + بج درصد تخفیف (همان ترتیب/استایل)؛ موجودی/SKU/دسته/برچسب.
4. باکس خرید: استپر تعداد مرجع + دکمه افزودن به سبد ایجکسی (افزودن بدون رفرش + مودال «به سبد اضافه شد» — الگوی cart-added-modal موجود) + نمایش اقساط (partpay مرجع: تصویر+متن+لینک، کلیدهای single_product_partpay_*) + چارت تاریخ قیمت (کلید single_product_price_chart_activity — اگر API مشابه در سیستم نیست، بخش را شرطی کن و در گزارش بنویس) + متن زمان ارسال (single_product_shipping_* با محاسبه تقریبی مطابق مرجع) + گارانتی (single_product_warranty_text) + متن هشدار بالای دکمه (single_product_notice_content) + نمایش «شلوغی خرید» فقط اگر صریحاً فعال شود (single_product_marketing_fake_*).
5. حالت‌ها (مطابق ۶ فایل مرجع):
   - متغیر: سواچ رنگ دایره‌ای + دکمه‌های گزینه (حافظه/...) + خلاصه واریانت + موجودی هر واریانت + قیمت واریانت (الگوی src/builder/storefront/variant-picker.tsx را مطابق مرجع بساز)
   - خارجی: دکمه «خرید از فروشنده» با label/href بیرونی (به‌جای افزودن به سبد)
   - ناموجود: بج ناموجود + فرم «اطلاع‌رسانی موجود شدن» (StockAlertForm موجود) مطابق مرجع
   - تماس بگیرید: به‌جای قیمت/دکمه، متن + دکمه تماس (شماره از تنظیمات support_call_number)
   - رایگان: قیمت «رایگان!» / «۰ تومان» مطابق مرجع
   اگر بک‌اند فعلی فیلدی برای «تماس بگیرید»/«رایگان» ندارد: فرانت را با شرط داده آماده کن و در گزارش دقیق بنویس چه فیلدی در بک لازم است (در P15 بسته می‌شود).
6. تب‌ها مرجع: توضیحات / مشخصات (جدول ویژگی‌ها) / دیدگاه‌ها (ProductReviewsPanel موجود با استایل مرجع + پشتیبانی تصویر/صدا در دیدگاه اگر داده موجود است) / پرسش و پاسخ (ProductQuestionsPanel موجود) + هر تب دیگر مرجع. محصولات مرتبط (related) و پیشنهاد ارتقا (upsell) با کاروسل مرجع + «محصولات مرتبط با ناموجودها» (out-of-stock-related مرجع).
7. نوار چسبان موبایل: قیمت + دکمه افزودن، فقط موبایل، مطابق مرجع.

راستی‌آزمایی: npm run build && npm run test:builder && npm run lint
معیار پذیرش: هر ۶ حالت با seed دمو رندر درست (مسیر seed: src/builder/storefront/load-product-seed.ts)؛ افزودن به سبد از PDP با استپر واقعی کار می‌کند؛ سواچ واریانت قیمت/موجودی را عوض می‌کند؛ موبایل استیکی دارد.
```

---

## P8 — مقایسه، سبد، جشنواره، تسویه

```text
فاز P8 — چهار صفحه مطابق مرجع.

بخوان (اگر داری): classic-reference/pages/{compare,cart,offers}.html + classic-reference/theme/page-compare.php + classic-reference/theme/template-parts/cart/widgets/ (cart/checkout/thankyou) + classic-reference/theme/woocommerce/cart/ و checkout/ + بلوک هدر شگفت‌انگیز (amazing-header با تایمر).

وظایف:
1. مقایسه (/compare — فایل modules/commerce/site/compare-page.tsx موجود): جدول مرجع: ستون مشخصات + ستون هر محصول (تصویر، نام، قیمت مرجع، دکمه افزودن به سبد، دکمه حذف)؛ ردیف‌های مشخصات مطابق مرجع؛ دکمه «افزودن محصول به مقایسه»؛ حالت خالی مطابق مرجع. API مقایسه فعلی دست‌نخورده.
2. سبد (/cart): classicCartDocument() در templates/shop-classic.ts مطابق cart.html: breadcrumb/عنوان، جدول اقلام (تصویر/نام/قیمت واحد/استپر مرجع/جمع سطر/حذف)، باکس کد تخفیف (cart-coupon موجود)، جمع‌ها (جمع/ارسال/نهایی — cart-totals موجود)، نوار ارسال رایگان (free-shipping-bar موجود — کلیدهای مرجع purchase_free_shipping_*)، دکمه ادامه، حالت خالی با CTA، cross-sell مرجع. شاخه انتخاب تمپلیت در catalog-page.tsx.
3. جشنواره (/amazing-offers = مرجع offers.html): بازسازی صفحه با بلوک amazing-header (نوار قرمز + تایمر + متن مرجع) + بنر جشنواره دسکتاپ/موبایل + گرید کارت‌های شگفت‌انگیز با استایل ویژه مرجع + سکشن‌بندی دسته‌ای مرجع. فایل ماژول: modules/commerce/site/amazing-offers-page.tsx (موجود) + ویجت amazing-offers — مطابق مرجع.
4. تسویه (/checkout): استایل stepped-checkout موجود (src/builder/storefront/stepped-checkout.tsx) را با هویت کلاسیک (پالت/فونت/شعاع) هماهنگ کن + نقشه اگر فعال است (کلید مرجع checkout_map_*) + جهت چینش (checkout_sections_direction) — بدون تغییر جریان منطقی پرداخت.

راستی‌آزمایی: npm run build && npm run test:builder && npm run lint
معیار پذیرش: هر ۴ صفحه دسکتاپ+موبایل مطابق مرجع؛ سبد واقعی (افزودن/حذف/استپر/کد تخفیف)؛ مقایسه افزودن/حذف واقعی؛ جشنواره تایمر زنده دارد.
```

---

## P9 — وبلاگ (آرشیو + تک‌نوشته)

```text
فاز P9 — وبلاگ مطابق مرجع.

بخوان (اگر داری): classic-reference/pages/{blog,blog-single}.html + ۹ بلوک مرجع در classic-reference/theme/template-parts/single/widgets/ (breadcrumb، hero=عنوان+تصویر شاخص، card=کارت نویسنده+اطلاعات، rating=امتیاز+اشتراک، toc=فهرست مطالب، content، comments، related، mostviewed) + classic-reference/theme/single.php + page-blog.php.

وظایف (روی ماژول بلاگ فعلی — modules/blog/site/ — بدون تغییر API):
1. آرشیو /blog: کارت نوشته مرجع (تصویر/تاریخ/عنوان/خلاصه/نویسنده)، سایدبار مرجع اگر هست (آخرین نوشته‌ها/دسته‌ها)، صفحه‌بندی، متن‌های دقیق.
2. تک‌نوشته /blog/:slug: به‌ترتیب مرجع: breadcrumb+اشتراک‌گذاری → hero (تصویر شاخص + عنوان) → نوار متادیتا (نویسنده/تاریخ/زمان مطالعه/بازدید/دیدگاه‌ها) + دکمه علاقه‌مندی (الگوی favoriteBtn مرجع — به API علاقه‌مندی فعلی) + امتیاز/اشتراک → کارت نویسنده → فهرست مطالب (TOC خودکار مطابق مرجع) → محتوای تایپوگرافی مرجع (h2/h3، نقل‌قول، جدول، کد — از sanitize-html فعلی) → برچسب‌ها → مطالب مرتبط → پربازدیدها → دیدگاه‌ها (فرم + لیست + پاسخ تودرتو) با API دیدگاه فعلی.
3. موبایل مطابق مرجع (سایدبار/TOC رفتار موبایل — از media queryها).

راستی‌آزمایی: npm run build && npm run lint
معیار پذیرش: هر دو صفحه مطابق مرجع؛ علاقه‌مندی وضعیت واقعی کاربر؛ دیدگاه واقعی ثبت می‌شود؛ TOC از تیترهای محتوا ساخته می‌شود.
```

---

## P10 — صفحات ثابت: سوالات متداول، تماس، درباره، ۴۰۴، هویت بصری

```text
فاز P10 — پنج صفحه ثابت به‌صورت داکیومنت صفحه‌ساز (قابل ویرایش کامل) در src/builder/templates/shop-classic.ts: classicFaqDocument()، classicContactDocument()، classicAboutDocument()، classicNotFoundDocument()، classicBrandIdentityDocument().

بخوان (اگر داری): classic-reference/pages/{faq,contact,about,404,logo}.html + بلوک‌های مرجع blocks/ishop-faq-block.php (۵ فیلد) و blocks/ishop-contact-block.php (۲۱ فیلد) و blocks/ishop-about-block.php (اعضا/افتخارات) و blocks/ishop-identity-block.php (۶ فیلد) + theme/404.php.

وظایف (با ویجت‌های موجود: accordion/faq-categorized، form، map، icon-box، counter، image-gallery، heading، text، image، button، social-icons، testimonials):
1. سوالات متداول (/pages/faq): عنوان + آکاردئون پرسش/پاسخ با متن‌های دقیق مرجع (از faq.html بردار) + FAQ schema فعال (فیلد faqSchema ویجت accordion) + CTA تماس مرجع.
2. تماس (/pages/contact): فرم با فیلدها/لیبل/placeholder دقیق مرجع (form موجود) + نقشه (map موجود — مختصات مرجع) + کارت‌های اطلاعات (آدرس/تلفن‌های پشتیبانی/ایمیل/ساعات — از تنظیمات footer_address و support_*) + شبکه‌های اجتماعی.
3. درباره (/pages/about): سکشن‌های ترتیبی مرجع با متن‌های دقیق: معرفی + آمار شمارنده (counter) + اعضا (repeater مرجع aboutusmembers) + افتخارات (aboutushonors) + تصاویر.
4. ۴۰۴: تصویر پس‌زمینه (کلید مرجع main_404_background) + متن‌ها + جستجو + دکمه‌ها مطابق مرجع — هم به‌عنوان تمپلیت و هم در src/app/(site)/not-found.tsx با شرط تم shop-classic (الگوی classic-not-found موجود).
5. هویت بصری (/pages/logo): نسخه‌های لوگو (اصلی/تیره/روشن/تک‌رنگ از media برند)، پالت رنگ با سواچ‌های #021959/#0650a3/#f04055/…، نمونه وزن‌های فونت YekanBakh، لینک دانلود فایل‌ها — با image-gallery و بلوک‌های قابل ویرایش.
6. اتصال رندر: صفحات CMS از مسیر /pages/:slug رندر می‌شوند؛ مطمئن شو برای تم کلاسیک native fallback های faq/contact (در src/kernel/render-pages.tsx — NATIVE_FALLBACK_SLUGS) هم با ظاهر مرجع کامل هستند.

راستی‌آزمایی: npm run build && npm run test:builder && npm run lint
معیار پذیرش: هر ۵ صفحه دسکتاپ+موبایل مطابق مرجع؛ همه متن‌ها از داکیومنت قابل ویرایش در صفحه‌ساز.
```

---

## P11 — ورود/ثبت‌نام + پنل کاربری

```text
فاز P11 — دو صفحه مطابق مرجع.

بخوان (اگر داری): classic-reference/pages/{login,my-account}.html + classic-reference/theme/page-login.php + template-parts/account/widgets/ishop-login-block.php + classic-reference/theme/woocommerce/myaccount/ (شامل club.php = باشگاه مشتریان مرجع).

وظایف:
1. ورود/ثبت‌نام (مسیر فعلی /login — فایل‌های src/app/login/): چیدمان مرجع (دوفرم/تب ورود-ثبت‌نام) + فیلدهای دقیق مرجع (موبایل/ایمیل، رمز، تکرار رمز، مرا به خاطر بسپار، فراموشی، شرايط استفاده، دکمه OTP اگر سیستم فعلی دارد) + بنر «تکمیل ثبت‌نام» مرجع (register_complete_*: عنوان/متن/دکمه/اجبار) + آیکون ورود (login_icon_image). منطق احراز هویت فعلی دست‌نخورده — فقط چیدمان/استایل/متن مطابق مرجع.
2. پنل کاربری (/account): StorefrontAccountShell (در src/builder/storefront/storefront-chrome.tsx) را برای تم shop-classic مطابق مرجع بازسازی کن: منوی کنار با همه آیتم‌های مرجع (سفارش‌ها/دانلودها/آدرس‌ها/کیف پول/باشگاه مشتریان/علاقه‌مندی/جزئیات حساب/تغییر رمز/تیکت‌ها/اعلان‌ها/خروج — آیتم بدون ماژول فعال نمایش نده) + داشبورد خلاصه + جدول سفارش‌های اخیر مطابق مرجع + موبایل: منوی درایور/تب‌بار مرجع. صفحات فرعی به مسیرهای واقعی dashboard/account موجود لینک شوند.

راستی‌آزمایی: npm run build && npm run lint
معیار پذیرش: ورود با کاربر تست واقعی انجام می‌شود؛ پنل با منوی کامل مرجع رندر و لینک‌ها سالم‌اند؛ باشگاه مشتریان فقط اگر ماژولش فعال است دیده می‌شود.
```

---

## P12 — پنل تنظیمات داشبورد (معادل پنل وردپرس قالب)

```text
فاز P12 — انتقال تنظیمات قالب از پنل مدیریت وردپرس پاریسما به داشبورد وبینا.

⚠️ گیت ورود: اطلاعات wp-admin پاریسما را از کاربر بگیر. اگر نداری، در ابتدای پاسخ بنویس «برای استخراج ساختار پنل، اطلاعات ورود wp-admin پاریسما لازم است» و فقط کارهایی که بدون آن ممکن است را انجام بده (اسکیمای زیر از کد خوانای مرجع استخراج شده و قابل پیاده‌سازی است).

مرحله ۱ — استخراج زنده (با لاگین):
این ۴ صفحه را باز کن و ساختار کامل (تب‌ها، فیلدها، لیبل فارسی، مقدار فعلی پاریسما) را در classic-reference/analysis/wp-settings.md مستند کن:
1. /wp-admin/admin.php?page=ishopoptions&tab=ishop-options-dashboard-section (+ همه تب‌های دیگر)
2. /wp-admin/admin.php?page=ishop-main-menu
3. /wp-admin/admin.php?page=ishop-stories
4. /wp-admin/admin.php?page=ishop-packages

مرحله ۲ — پیاده‌سازی داشبورد (توسعه پنل‌های موجود در src/views/settings/panels/ — سیستم جدید نساز؛ الگوی ذخیره/خواندن از یک پنل موجود + src/views/settings/use-tenant-settings.tsx):

پنل «تنظیمات قالب کلاسیک» (جدید، تب‌دار، معادل پنل تنظیمات قالب مرجع در wp-admin — همان صفحه‌ای که در مرحله ۱ باز می‌کنی) — اسکیمای کلیدها (از کد خوانای مرجع؛ در وبینا با پیشوند classic_ ذخیره کن):
- عمومی: لوگو (website_logo)، لوگوی موبایل (website_mobile_logo)، رنگ اصلی (first_color → #f04055)
- هدر: نوار شگفت‌انگیز (header_offers_activation/date/link/link_text_title/link_text_subtitle/text)، سرچ (ajax_search_activation، ajax_search_banner(_link)، ajax_search_default_suggestion، ajax_search_suggestion_type، mobile_ajax_search_activation، search_by_voice_activation، header_search_placeholder)، مگامنو (megamenu_activation، megamenu_title)
- فوتر: footer_about_us، footer_address(_title)، footer_copyright_text/year، footer_how_to_trust، footer_pay_ways، footer_services، footer_mostsale_activation، trust_symbol_1/2/3، hide_footer_cart_activity، شبکه‌های اجتماعی (social_media_instagram/telegram/whatsapp/twitter/facebook/bale/eita/rubika/sorosh/igap)
- محصول: single_product_gallery_thumbnails_layout، single_product_display_rating_activity، single_product_price_chart_activity، single_product_partpay_* (عنوان/توضیح/تصویر/راهنما)، single_product_shipping_* (زمان ارسال/دقیق/تعطیلات/روش‌ها)، single_product_warranty_text، single_product_notice_content، single_product_description_limit_*(فعال/ارتفاع)، single_product_marketing_* (فعال/ساختگی/سطح ساختگی)، product_card_partpay_* (تصویر/متن روی کارت)، global_product_labels
- فروشگاه: shop_sidebar_activity، shop_sidebar_filter_type، shop_filters_defualt_opened، shop_sidebar_active_filters، archive_category_slider_activity/display_mode، top_featured_attributes(_count)
- سبد/تسویه: purchase_free_shipping_activity/price/symbol، checkout_map_activity/type/services_api_key، checkout_(sections|methods)_direction، ajax_add_to_cart_activity، float_add_to_cart_activity
- ثبت‌نام/ورود: register_custom_fields، register_require_complete_activity، register_complete_* (بنر/متن/دکمه/اجبار)، register_default_email/fullname/password_activity، login_custom_url(_activation)، login_icon_image، login_password_activation، login_rules_link، popup_login_activity
- سیستم‌ها (سوییچ فعال/غیرفعال): betterprice_system_activity، illegalreport_system_activity، club_activation (باشگاه مشتریان)، invoice_* (فاکتور: سیستم/لوگو/بارکد/آدرس/تلفن/کدپستی/تصویر و SKU محصول/جهت چینش/متن تشکر فاکتور و رسید)، label_* (برچسب ارسال: لوگو/بارکد/جزئیات/جهت)، thankyou_* (عنوان صفحه تشکر + کد تخفیف پس از خرید: فعال/کد/درصد/توضیح)، product_compare_activity (+ صفحه مقایسه)، product_review_image_activity، product_review_image_upload_activity، product_review_voice_upload_activity
- پشتیبانی: support_call_number(_2/_3/_title)، support_email(_title)
- ۴۰۴: main_404_background
هیچ سوئیچی در UI نباید مرده باشد: هر کلید باید خوانده و روی خروجی اثر کند (اتصال به propهای P3/P4/P5/P7 که از قبل تعبیه شده).

پنل «منوی اصلی/مگامنو» (توسعه MenusSettingsPanel): ساختار ۳ سطحی + تصویر/آیکون آیتم + ترتیب drag&drop + دکمه دیده‌شدن. خروجی همان ساختاری که هدر P3 می‌خواند.

پنل «استوری‌ها» (توسعه ShopStoriesSettingsPanel): CRUD کامل: عنوان، کاور، اسلایدها (تصویر/ویدیو + مدت)، CTA/لینک، محصولات مرتبط، فعال/غیرفعال، ترتیب drag&drop + تنظیمات ویوئر (پخش خودکار/رینگ رنگی). اگر مدل/API فعلی فیلد ندارد: migration idempotent + endpoint + تست Feature اضافه کن (الگوی ماژول‌های موجود).

پنل «پکیج‌ها» (جدید + CRUD بک با migration idempotent): عنوان، تصویر دسکتاپ، تصویر موبایل، آیتم‌ها (محصولات)، قیمت پکیج، تایمر، CTA، فعال/ترتیب. ویجت پکیج (P5-F) به این CRUD وصل شود.

مرحله ۳ — مقادیر واقعی پاریسما: مقادیر استخراج‌شده مرحله ۱ را برای تنت parisma اعمال کن (API یا artisan) و verify کن (اگر محیط تست داری؛ وگرنت مستندسازی برای P15).

راستی‌آزمایی: فرانت npm run build && npm run lint؛ بک php artisan test (تست‌های جدید CRUD استوری/پکیج + تست ذخیره تنظیمات) — خروجی خام.
معیار پذیرش: همه فیلدهای ۴ پنل وردپرس در داشبورد هستند، ذخیره می‌شوند و اثرشان روی خروجی سایت قابل مشاهده است (حداقل ۱۰ مورد را صریح اثبات کن: نوار شگفت‌انگیز، متن سرچ، لوگو موبایل، نمادها، قیمت ارسال رایگان، سوییچ اقساط، کامنت استوری و...).
```

---

## P13 — صفحه‌ساز: پنل طراحی برای تک‌تک المان‌ها

```text
فاز P13 — هر عنصر تم کلاسیک در صفحه‌ساز باید فونت/رنگ/اندازه/شعاع/فاصله قابل تغییر داشته باشد.

بخوان: src/builder/registry-commerce.ts (تعریف فیلد با panel:"design") + src/builder/editor/style-panel.tsx و src/builder/editor/fields.tsx (رندر پنل) + الگوی یک ویجت موجود که فیلد design دارد.

وظایف:
1. برای تک‌تک ویجت‌های تم کلاسیک (همه ویجت‌های تمپلیت‌های P5-P10 + هر واریانت شگفت‌انگیز + استوری + پکیج + سلیقه + بنرها + اسلایدرها + کارت محصول) فیلدهای panel:"design" اضافه کن:
   - تایپوگرافی: اندازه فونت عنوان/متن (slider px)، وزن فونت (select)، رنگ متن عنوان/بدنه (color)
   - رنگ: پس‌زمینه سکشن، رنگ تاکیدی (دکمه/بج)، رنگ بج تخفیف
   - ابعاد: شعاع کارت/دکمه (slider)، فاصله بین آیتم‌ها (slider)، ارتفاع اسلایدر/بنر (slider)، padding سکشن (slider)
   - settings: نمایش/مخفی عنوان، متن دکمه، تعداد نمایش
2. مطمئن شو style-panel همه فیلدهای جدید را رندر می‌کند و تغییر در preview زنده اعمال و با ذخیره منتشر می‌شود (مکانیزم props→style را از یک ویجت موجود کپی کن).
3. BuilderGlobalsPanel (globals صفحه‌ساز): پالت کلاسیک مقادیر اولیه، ولی همه رنگ‌ها/فونت سطح سایت قابل تغییر و روی کل داکیومنت اثرگذار (storefrontColorAliases موجود).
4. گزارش: جدول «ویجت → فیلدهای design اضافه‌شده» — هیچ استایل هاردکدِ غیرقابل‌ویرایش باقی نماند.

راستی‌آزمایی: npm run build && npm run check:widgets && npm run test:builder && npm run lint
معیار پذیرش: در ادیتور، تغییر فونت/رنگ/اندازه/شعاع حداقل ۱۰ سکشن مختلف فوراً اعمال و ذخیره/انتشار می‌شود.
```

---

## P14 — پیش‌فرض سایت‌های جدید + دموی کامل

```text
فاز P14 — هر سایت فروشگاهی جدید از لحظه ساخت با تم کلاسیک و دموی کامل بالا بیاید (فقط سایت‌های جدید).

بخوان: app/Services/Provision/ProvisionContentSeeder.php + SiteTypeDemoSeeder.php + app/Http/Controllers/Api/V1/ProvisionController.php + app/Console/Commands/ProvisionBootstrapCommand.php + app/Kernel/TenantActivationService.php + نحوه سید صفحات فعلی (چطور داکیومنت classic برای سایت جدید منتشر می‌شود — همان سازوکار را برای shop-classic موازی کن).

وظایف:
1. تم پیش‌فرض: verify کن resolveDefaultSlug('ecommerce') و ('coffee') → shop-classic و TenantActivationService فقط برای تننت بدون تم معتبر اعمالش می‌کند (گزارش رفتار).
2. سید صفحات: provisioning سایت جدید ecommerce/coffee → صفحات منتشرشده با تمپلیت‌های کلاسیک: home (از classicHomeDocument) + shop + product + cart + checkout + account + 404 + صفحات CMS: faq/contact/about/logo (هویت بصری) + منوی اصلی پیش‌فرض مطابق مرجع + تنظیمات پیش‌فرض فارسی (نوار شگفت‌انگیز، متن‌ها، نمادها).
3. دموی جذاب: محتوای دمو (بنرها دسکتاپ/موبایل، استوری‌ها، شگفت‌انگیزها با تایمر، پکیج‌ها، دسته‌ها، برندها) با متن‌های فارسی مرجع سید شود تا سایت جدید از اول «پر و خوش‌گل» باشد. تصاویر دمو از رسانه پیش‌فرض/placeholder سیستم (بدون وابستگی به دامنه بیرونی).
4. FeatureTest: ساخت سایت آزمایشی در تست → تم فعال shop-classic + صفحات سیدشده موجود (الگوی تست‌های Provision موجود). اجرا و خروجی خام.

قوانین: سایت‌های موجود هیچ تغییری نمی‌گیرند (در تست اثبات کن: تننت موجود با تم معتبر → تمش عوض نمی‌شود).

راستی‌آزمایی: بک php artisan test --filter=Provision (+ تست جدید) — فرانت npm run build.
معیار پذیرش: در محیط dev با ساخت سایت آزمایشی: تم کلاسیک فعال + همه صفحات با محتوای دمو بالا می‌آید + سایت موجودی تغییر نکرده.
```

---

## P15 — اعمال روی parisma.webinaagency.ir

```text
فاز P15 — فعال‌سازی روی تنت واقعی parisma + بستن فاصله‌های بک‌اند گزارش‌شده.

⚠️ قبل از هر تغییری: بکاپ دیتابیس (طبق قانون ریپو در /root/backups) + مستندسازی مسیر بازگشت ۴۸ ساعته. دپلوی بدون بیلد روی پرود، فقط وقتی بار سرور کم.

زمینه: کانتینرهای ws-parisma-frontend/ws-parisma-backend، دیتابیس ws-parisma-db؛ ماژول‌های فعال: core,commerce,users,cms,blog,marketing,bots,analytics؛ ایمپورت WP قبلاً انجام شده؛ ریدایرکت‌های WP توسط WordpressRedirect/PublicSlugResolverController مدیریت می‌شود.

وظایف:
1. فاصله‌های بک‌اند فازهای قبل را ببند: هر فیلد داده‌ای که برای ۶ حالت محصول یا استوری/پکیج در گزارش‌ها نوشته شده (migration idempotent + مدل/API + تست).
2. فعال‌سازی برای parisma: active_theme_slug=shop-classic (از ThemeController/API یا artisan یک‌بارمصرف) + انتشار صفحات کلاسیک برای این تنت (home/shop/product/cart/checkout/account/404/faq/contact/about/logo) + اعمال تنظیمات و مقادیر واقعی استخراج‌شده در P12 (منو/بنرها/استوری/پکیج/رنگ‌ها/شبکه‌ها).
3. سازگاری URL: /offers قدیمی → /amazing-offers و لینک‌های WP قبلی سالم (اجرای CheckWpPermalinksCommand اگر لازم و گزارش نتیجه).
4. دپلوی کانتینرهای parisma طبق مستندات WebinoDashboard/deploy و docker/ + سلامت سرویس (health + صفحات کلیدی).
5. راستی‌آزمایی زنده: curl صفحات کلیدی parisma.webinaagency.ir (خانه/shop/یک محصول/سبد/بلاگ/faq/404) و وجود امضای تم کلاسیک در HTML (کلاس sf-skin-shop-classic) + بدون خطا در لاگ‌ها.

راستی‌آزمایی: خروجی خام همه curlها + گزارش قبل/بعد + تست‌های بک سبز.
معیار پذیرش: parisma در دسکتاپ+موبایل با ظاهر مرجع بالا آمده؛ مسیرها سالم؛ بکاپ و مسیر بازگشت مستند.
```

---

## P16 — QA نهایی مو‌به‌مو + فیکس

```text
فاز P16 — تطابق نهایی با مرجع (چک‌لیست بخش ۹ سند CLASSIC_THEME_PLAN.fa.md).

1. برای هر ۲۰ صفحه: دو اسکرین‌شات از سیستم ما (ویوپورت دسکتاپ 1440px و موبایل 390px — با Playwright؛ الگوی اسکریپت‌های موجود WebinoDashboard/frontend مثل ak_shot2.mjs) در برابر خروجی مرجع (classic-reference/pages/*.html رندرشده یا دموی زنده اگر دسترسی داری). تفاوت‌ها را فهرست کن و هر تفاوت ریز (فاصله/رنگ/متن/ترتیب/نسخه موبایل بنر/بج) را فیکس کن — مرجع حقیقت است.
2. عملکردها روی dev/staging: سرچ زنده+تاریخچه، مگامنو ۳ سطح، استوری ویوئر (لایک/کامنت/ویدیو/محصول مرتبط)، افزودن به سبد از کارت و PDP با استپر، سواچ واریانت، سبد/کد تخفیف/نوار ارسال رایگان، مقایسه، تایمر جشنواره، خبرنامه، لینک‌های منو/فوتر، ورود/پنل، ۴۰۴، هویت بصری.
3. رگرسیون تم‌های دیگر: در dev یک تنت با ecommerce-classic قدیمی و یکی با cafe را چک کن — هیچ تغییر بصری نباید داشته باشند.
4. اجرا: npm run build && npm run test:builder && npm run check:widgets && npm run check:guards && npm run lint + تست‌های بک مرتبط.
5. گزارش نهایی: جدول «صفحه → درصد تطابق → باقی‌مانده‌ها» + خروجی خام دستورات. باقی‌مانده را صادقانه بنویس — ادعای اتمام بدون مدرک ممنوع.
```

---

## P-Audit — ممیزی فاز (وقتی مجری ادعای اتمام بدون مدرک کرد)

```text
فاز «X» طبق گزارش قبلا «تمام» اعلام شده. ممیزی کن:
1. پرامپت همان فاز و سند CLASSIC_THEME_PLAN.fa.md را بخوان؛ معیارهای پذیرش فاز را فهرست کن.
2. برای هر معیار مدرک خام بررسی کن (خروجی build/test، ساختار فایل، کد واقعی). هر مورد = PASS یا FAIL با دلیل.
3. موارد FAIL را فیکس کن و دوباره راستی‌آزمایی کن.
4. گزارش نهایی: جدول معیار → وضعیت → مدرک. بدون خروجی خام PASS ممنوع.
```

---

# نکات پایانی برای شما (کاربر)

- **ترتیب اجباری**: هر پرامپت روی خروجی قبلی بنا شده است.
- **P12 گیت ورود دارد**: اطلاعات wp-admin پاریسما را آماده نگه دارید (یا فقط اسکیمای داخل پرامپت را اجرا کنید و مرحله ۱ را خودتان انجام دهید و خروجی را به مجری بدهید).
- **تأیید خروجی**: بعد از هر فاز خروجی خام راستی‌آزمایی را بگیرید؛ اگر نداد P-Audit را بفرستید.
- **قانون نام**: اگر در هر خروجی مجری نام قالب منبع یا پیشوند فایل‌های مرجع ظاهر شد، همان فاز را با یادآوری قانون ۱ بلوک بستر تکرار کنید.
