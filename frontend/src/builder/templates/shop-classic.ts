import type { BuilderDocument, ColumnNode, SectionNode, WidgetNode } from "../types"

/* «کلاسیک» (shop-classic) default page templates.
 *
 * The section order and every Persian heading/placeholder below are taken from
 * classic-reference/analysis/home.md (P0). Widgets are all registered builder
 * widgets — no raw HTML — so every block stays editable in the page builder.
 */

function w(id: string, type: string, props: Record<string, unknown> = {}): WidgetNode {
  return { id, type, props }
}

function col(id: string, span: number, widgets: WidgetNode[], mobileSpan = 12): ColumnNode {
  return { id, span, mobileSpan, widgets }
}

function sec(id: string, columns: ColumnNode[], fullWidth = false): SectionNode {
  return { id, fullWidth, columns }
}

function doc(sections: SectionNode[]): BuilderDocument {
  return { version: 1, sections }
}

const NAV = "خانه|/\nفروشگاه|/shop\nمجله|/blog\nسوالات متداول|/pages/faq\nتماس با ما|/pages/contact\nدرباره ما|/pages/about"

/** Reference home composition (analysis page `home`, 21 blocks). */
export function shopClassicHomeDocument(): BuilderDocument {
  return doc([
    // 1 — استوری‌بار
    sec("sec_stories", [col("col_stories", 12, [w("w_stories", "story-strip", { title: "هایلایت‌ها", layout: "rings", showCoverFrame: true })])]),
    // 2 — اسلایدر اصلی (دو ریپیتر دسکتاپ/موبایل در P5-D)
    sec("sec_hero", [col("col_hero", 12, [w("w_hero", "hero-slider", { variant: "overlay", autoplay: true, sliderInterval: 6 })])], true),
    // 3 — دسته‌بندی‌ها
    sec("sec_cats", [col("col_cats", 12, [w("w_cats", "category-grid", { title: "دسته بندی ها", variant: "popular" })])]),
    // 4 — پیشنهاد شگفت‌انگیز ساده
    sec("sec_offers", [col("col_offers", 12, [w("w_offers", "amazing-offers", { title: "پیشنهادهای شگفت‌انگیز", layout: "simple" })])]),
    // 5 — پرفروش‌ترین محصولات
    sec("sec_best", [col("col_best", 12, [w("w_best", "best-sellers", { title: "پرفروش ترین محصولات", limit: 9 })])]),
    // 6 — بنر میانی (بنر + تصویر موبایل)
    sec("sec_banner_a", [col("col_banner_a", 12, [w("w_banner_a", "banner-grid", { items: "", columns: 2, ratio: "16/7", radius: 19 })])], true),
    // 7 — کالکشن محصولات
    sec("sec_collection", [col("col_collection", 12, [w("w_collection", "collection-products", { title: "پیشنهاد برای شما", sort: "newest", limit: 10 })])]),
    // 8 — شگفت‌انگیز اسلایدری
    sec("sec_special_slider", [col("col_special_slider", 12, [w("w_special_slider", "amazing-offers", { title: "پیشنهاد شگفت‌انگیز", layout: "slider" })])]),
    // 9 — شگفت‌انگیز بنری با تایمر و پاپ‌آپ
    sec("sec_special_banner", [col("col_special_banner", 12, [w("w_special_banner", "amazing-offers", { title: "شگفت‌انگیز", slogan: "تا ۵۰٪ تخفیف", layout: "banner" })])]),
    // 10 — باکس سلیقه
    sec("sec_taste", [col("col_taste", 12, [w("w_taste", "taste-box", { title: "پیشنهاد برای سلیقه شما" })])]),
    // 11 — بنر
    sec("sec_banner_b", [col("col_banner_b", 12, [w("w_banner_b", "banner-grid", { items: "", columns: 1, ratio: "21/5", radius: 19 })])], true),
    // 12 — پکیج محصولات
    sec("sec_package", [col("col_package", 12, [w("w_package", "package-block", { title: "پکیج ویژه", text: "چند محصول مکمل با قیمت به‌صرفه" })])]),
    // 13 — بنر
    sec("sec_banner_c", [col("col_banner_c", 12, [w("w_banner_c", "banner-grid", { items: "", columns: 2, ratio: "16/6", radius: 19 })])], true),
    // 14 — برندهای مطرح
    sec("sec_brands", [col("col_brands", 12, [w("w_brands", "brand-row", { title: "برندهای مطرح" })])]),
    // 15 — راهنمای مشتریان
    sec(
      "sec_guide",
      [
        col("col_guide_title", 12, [w("w_guide_title", "heading", { text: "راهنمای مشتریان", tag: "h2" })]),
        col("col_guide", 12, [w("w_guide", "customer-guide")]),
      ],
      true,
    ),
    // 16 — چگونه به ما اعتماد کنید
    sec("sec_trust", [col("col_trust", 12, [w("w_trust", "trust-badges", { title: "چگونه به مــــــا اعتماد کنید" })])]),
    // 17 — دلایلی برای خرید (محتوا)
    sec("sec_reasons", [col("col_reasons", 12, [w("w_reasons", "icon-box", { title: "دلایلی برای خرید گوشی ناتینگ فون یک" })])]),
    // 18 — ما در شبکه‌های اجتماعی
    sec("sec_social", [col("col_social", 12, [w("w_social", "social-icons", { title: "ما در شبکه های اجتماعی" })])]),
    // 19 — مجله
    sec("sec_blog", [col("col_blog", 12, [w("w_blog", "blog-slider", { title: "مجله" })])]),
    // 20 — آخرین محصولاتی که بازدید کردید
    sec("sec_recent", [col("col_recent", 12, [w("w_recent", "recently-viewed", { title: "آخرین محصولاتی که بازدید کردید" })])]),
  ])
}

export function shopClassicHeaderDocument(siteName = ""): BuilderDocument {
  return doc([sec("sec_header", [col("col_header", 12, [w("w_header", "store-header", { mark: siteName, links: NAV })])], true)])
}

export function shopClassicFooterDocument(_siteName = ""): BuilderDocument {
  return doc([
    sec("sec_footer", [col("col_footer", 12, [w("w_footer", "store-footer", { phone: "", email: "", about: "" })])], true),
  ])
}

/** Reference archive composition (analysis page `shop`). */
export function shopClassicShopDocument(): BuilderDocument {
  return doc([
    // مسیر راهنما + شمارنده کالا
    sec("sec_shop_bc", [col("col_shop_bc", 12, [w("w_shop_bc", "breadcrumbs", { trail: "خانه|/\nفروشگاه|/shop" })])], true),
    // اسلایدر دسته‌ها
    sec("sec_shop_cats", [col("col_shop_cats", 12, [w("w_shop_cats", "category-grid", { variant: "strip", limit: 10 })])], true),
    // ستون فیلتر (سمت راست) + عنوان آرشیو + مرتب‌سازی + گرید + صفحه‌بندی
    sec("sec_shop_grid", [
      col("col_filters", 3, [w("w_shop_title", "archive-title", { fallback: "فروشگاه" }), w("w_filters", "filter-panel")], 12),
      col("col_grid", 9, [w("w_grid", "product-grid", { title: "", limit: 12, source: "all", showSort: true, layout: "grid" })], 12),
    ]),
    // توضیح آرشیو (دسته/فروشگاه)
    sec("sec_shop_desc", [col("col_shop_desc", 12, [w("w_shop_desc", "archive-description")])]),
  ])
}

export function shopClassicProductDocument(): BuilderDocument {
  return doc([
    sec("sec_pdp", [col("col_pdp", 12, [w("w_pdp", "product-detail")])], true),
    sec("sec_reviews", [col("col_reviews", 12, [w("w_reviews", "product-reviews")])]),
    sec("sec_questions", [col("col_questions", 12, [w("w_questions", "product-questions")])]),
    sec("sec_related", [col("col_related", 12, [w("w_related", "product-grid", { title: "محصولات مرتبط", limit: 10, source: "related", layout: "slider" })])]),
    sec("sec_recent", [col("col_recent", 12, [w("w_recent", "recently-viewed", { title: "آخرین محصولاتی که بازدید کردید" })])]),
  ])
}

/* ---------------------------------------------------- P10 static pages */

const SUPPORT_PHONES = "۰۲۱-۹۱۰۰۱۰۱۰\n۰۲۱-۹۱۰۰۱۰۱۱"
const CONTACT_ADDRESS = "تهران، میدان آرژانتین، خیابان الوند، برج نگین، طبقه ۵، واحد ۵۰۲"

/** P10 · سوالات متداول — reference FAQ questions + real answers, FAQ schema on. */
export function shopClassicFaqDocument(): BuilderDocument {
  return doc([
    sec("sec_faq_head", [
      col("col_faq_head", 12, [
        w("w_faq_title", "heading", { text: "پرتکرار ترین پرسش ها", tag: "h1" }),
        w("w_faq_lead", "text", { text: "پاسخ پرتکرارترین پرسش‌های کاربران درباره سفارش، پرداخت و حساب کاربری." }),
      ]),
    ], true),
    sec("sec_faq_body", [
      col("col_faq_body", 12, [
        w("w_faq_list", "accordion", {
          title: "پرسش‌ها",
          firstOpen: true,
          faqSchema: true,
          items: [
            { q: "من دو حساب کاربری در فروشگاه دارم، آیا می‌توانم آنها را ادغام کنم؟", a: "اگر هر دو حساب با دو شماره تماس متفاوت ساخته شده باشند، برای ادغام و انتقال سفارش‌ها و اعتبار کیف پول با پشتیبانی تماس بگیرید. هر حساب فقط با یک شماره موبایل قابل تأیید است." },
            { q: "چطور می‌توانم با حساب کاربری خود برای شرکت یا ارگان حقوقی خرید کنم؟", a: "در صفحه تسویه هنگام ثبت سفارش گزینه «خرید سازمانی» را انتخاب و اطلاعات رسمی شرکت شامل نام، کد اقتصادی و کد پستی را وارد کنید؛ فاکتور رسمی با مهر و امضا برای سفارش صادر می‌شود." },
            { q: "چطور می‌توانم مشخصات کاربری و ایمیل خود را ویرایش کنم؟", a: "از پنل کاربری وارد بخش «اطلاعات حساب» شوید و فیلدهای نام، ایمیل و آدرس را ویرایش کنید. برای تغییر شماره موبایل، کد تأیید پیامک‌شده به شماره جدید را وارد نمایید." },
            { q: "رمز عبور خود را فراموش کردم، چطور می‌توانم از طریق نسخه وب رمز خود را بازیابی کنم؟", a: "در صفحه ورود روی «رمز عبور را فراموش کرده‌اید؟» بزنید و شماره موبایل حساب خود را وارد کنید؛ کد بازیابی پیامک شده و می‌توانید رمز جدید تعیین کنید." },
            { q: "بعد از اینکه سفارشم ثبت نهایی شد، چه زمانی می‌توانم آن را تحویل بگیرم؟", a: "سفارش‌های شهر تهران معمولاً ظرف ۲۴ ساعت کاری و سفارش‌های سایر شهرها بین ۲ تا ۴ روز کاری ارسال می‌شوند. زمان دقیق در صفحه پیگیری سفارش نمایش داده می‌شود." },
            { q: "می‌توانم بعد از فاکتور شدن سفارش درخواست تغییر در مندرجات فاکتور را بدهم؟", a: "پیش از ارسال مرسوله با پشتیبانی تماس بگیرید تا فاکتور اصلاح شود؛ پس از ارسال تنها امکان صدور فاکتور اصلاحی با هماهنگی حسابداری وجود دارد." },
            { q: "سفارشاتی که از طریق پست پیشتاز ارسال می‌شوند را چگونه می‌توان پیگیری کرد؟", a: "کد رهگیری مرسوله پس از تحویل به پست در صفحه «سفارش‌های من» و پیامک نمایش داده می‌شود و از سامانه رهگیری پست قابل پیگیری است." },
          ],
        }),
      ]),
    ]),
    sec("sec_faq_cta", [
      col("col_faq_cta", 12, [
        w("w_faq_cta_title", "heading", { text: "پاسخ سؤال خود را پیدا نکردید؟", tag: "h2" }),
        w("w_faq_cta_text", "text", { text: "کارشناسان پشتیبانی شنبه تا پنجشنبه، ساعت ۸ تا ۱۶ آماده راهنمایی شما هستند." }),
        w("w_faq_cta_btn", "button", { label: "تماس با ما", href: "/pages/contact", tone: "pink" }),
      ]),
    ]),
  ])
}

/** P10 · تماس با ما — reference info cards, socials and the exact form placeholders. */
export function shopClassicContactDocument(): BuilderDocument {
  return doc([
    sec("sec_contact_head", [
      col("col_contact_head", 12, [
        w("w_contact_title", "heading", { text: "تماس با ما", tag: "h1" }),
        w("w_contact_lead", "text", { text: "برای پیگیری سفارش، مشاوره خرید یا همکاری با ما از راه‌های زیر در ارتباط باشید." }),
      ]),
    ], true),
    sec("sec_contact_cards", [
      col("col_contact_addr", 6, [
        w("w_contact_addr", "icon-box", { icon: "location", title: "دفتر مرکزی", text: CONTACT_ADDRESS, layout: "side" }),
      ]),
      col("col_contact_shop", 6, [
        w("w_contact_shop", "icon-box", { icon: "map", title: "فروشگاه", text: "تهران، خیابان ولیعصر، نبش کوچه بهار، پلاک ۱۲۴", layout: "side" }),
      ]),
      col("col_contact_mail", 6, [
        w("w_contact_mail", "icon-box", { icon: "mail", title: "ایمیل", text: "info@example.com", href: "mailto:info@example.com", layout: "side" }),
      ]),
      col("col_contact_hours", 6, [
        w("w_contact_hours", "icon-box", { icon: "clock", title: "ساعت پاسخگویی", text: "شنبه تا پنج شنبه ۸:۰۰ الی ۱۶:۰۰", layout: "side" }),
      ]),
    ]),
    sec("sec_contact_phones", [
      col("col_contact_phone", 6, [
        w("w_contact_phone", "icon-box", { icon: "phone", title: "شماره های تماس", text: SUPPORT_PHONES, layout: "side" }),
      ]),
      col("col_contact_socials", 6, [
        w("w_contact_socials", "social-icons", {
          items: [
            { network: "telegram", href: "https://t.me/" },
            { network: "whatsapp", href: "https://wa.me/" },
            { network: "x", href: "https://x.com/" },
            { network: "instagram", href: "https://instagram.com/" },
          ],
        }),
      ]),
    ]),
    sec("sec_contact_form", [
      col("col_contact_form", 7, [
        w("w_contact_form", "form", {
          title: "",
          fields: "نام و نام خانوادگی|name|text||yes\nایمیل (اختیاری)|email|email||no\nشماره تماس|phone|text||yes\nموضوع (اختیاری)|subject|text||no\nتوضیحات|message|textarea||yes",
          submit: "ثبت و ارسال",
          success: "درخواست شما با موفقیت ارسال شد. به زودی با شما تماس خواهیم گرفت.",
          columns: "1",
          showPhone: false,
          showEmail: false,
        }),
      ]),
      col("col_contact_map", 5, [
        w("w_contact_map", "map", { lat: "35.7562792", lng: "51.218427", zoom: 15, height: 320, address: CONTACT_ADDRESS, shadow: true }),
      ]),
    ]),
  ])
}

/** P10 · درباره ما — reference honors + team with editable repeaters. */
export function shopClassicAboutDocument(): BuilderDocument {
  return doc([
    sec("sec_about_head", [
      col("col_about_head", 12, [
        w("w_about_title", "heading", { text: "درباره ما", tag: "h1" }),
        w("w_about_lead", "text", { text: "ما یک فروشگاه آنلاین کالای دیجیتال هستیم که با تمرکز بر اصالت کالا، قیمت منصفانه و پشتیبانی واقعی، تجربه خرید مطمئن را برای شما ساده می‌کند." }),
      ]),
    ], true),
    sec("sec_about_stats", [
      col("col_about_stats", 12, [
        w("w_about_stats", "counter", {
          items: [
            { value: "12", label: "سال تجربه", suffix: "" },
            { value: "850", label: "برند معتبر", suffix: "" },
            { value: "240", label: "هزار سفارش موفق", suffix: "" },
            { value: "98", label: "درصد رضایت مشتریان", suffix: "٪" },
          ],
        }),
      ]),
    ]),
    sec("sec_about_honors", [
      col("col_about_honors", 12, [
        w("w_about_honors_title", "heading", { text: "افتخارات", tag: "h2" }),
        w("w_about_honors", "icon-box", { icon: "badge", title: "لوح تقدیر", text: "سازمان صدا و سیما — سال ۱۳۹۹", layout: "top" }),
        w("w_about_honors_2", "icon-box", { icon: "badge", title: "جایزه بهترین کیفیت", text: "سازمان استاندارد ملی — سال ۱۴۰۰", layout: "top" }),
        w("w_about_honors_3", "icon-box", { icon: "badge", title: "لوح برنده", text: "سازمان صدا و سیما — سال ۱۴۰۱", layout: "top" }),
        w("w_about_honors_4", "icon-box", { icon: "badge", title: "سیمرغ", text: "سازمان فرهنگ و ارشاد — سال ۱۴۰۲", layout: "top" }),
      ]),
    ]),
    sec("sec_about_team", [
      col("col_about_team", 12, [
        w("w_about_team_title", "heading", { text: "اعضای تیم", tag: "h2" }),
        w("w_about_team", "testimonials", {
          title: "",
          source: "manual",
          limit: 5,
          layout: "grid",
          items: [
            { name: "ساسان مهرابی", text: "بنیان‌گذار فروشگاه", role: "مدیریت و موسس" },
            { name: "ستاره بیاتی", text: "راهبردی برند و کمپین‌ها", role: "مدیریت مارکتینگ" },
            { name: "مجتبی حیدری", text: "توسعه تیم و فرهنگ سازمانی", role: "مدیریت منابع انسانی" },
            { name: "نازنین جلالی", text: "راهبری تیم فروش", role: "مدیر ارشد فروش" },
            { name: "ستاره خدابخش", text: "شفافیت مالی و گزارش‌ها", role: "مدیر حسابداری" },
          ],
        }),
      ]),
    ]),
  ])
}

/** P10 · ۴۰۴ — reference search + countdown + two footer links. */
export function shopClassicNotFoundPageDocument(): BuilderDocument {
  return doc([sec("sec_404", [col("col_404", 12, [w("w_404", "classic-not-found")])], true)])
}

/** P10 · هویت بصری — logo variants, palette and type samples (all editable). */
export function shopClassicBrandIdentityDocument(): BuilderDocument {
  return doc([
    sec("sec_brand_head", [
      col("col_brand_head", 12, [
        w("w_brand_title", "heading", { text: "هویت بصری", tag: "h1" }),
        w("w_brand_lead", "text", { text: "لوگوها، پالت رنگ و نمونه وزن‌های فونت رسمی فروشگاه. فایل‌ها برای استفاده در شبکه‌های اجتماعی و همکاری تجاری قابل دانلود هستند." }),
      ]),
    ], true),
    sec("sec_brand_logos", [
      col("col_brand_logos", 12, [
        w("w_brand_logos_title", "heading", { text: "نسخه‌های لوگو", tag: "h2" }),
        w("w_brand_logos", "image-gallery", { images: "لوگوی اصلی\nلوگوی تیره\nلوگوی روشن\nلوگوی تک‌رنگ", columns: 2, lightbox: true }),
      ]),
    ]),
    sec("sec_brand_palette", [
      col("col_brand_palette", 12, [
        w("w_brand_palette_title", "heading", { text: "پالت رنگ", tag: "h2" }),
        w("w_brand_colors", "icon-box", { icon: "sparkles", title: "سرمه‌ای #021959", text: "رنگ اصلی برند — سربرگ، فوتر و عنوان‌ها", layout: "side" }),
        w("w_brand_colors_2", "icon-box", { icon: "sparkles", title: "آبی #0650a3", text: "رنگ تعاملی — پیوندها و حالت‌های فعال", layout: "side" }),
        w("w_brand_colors_3", "icon-box", { icon: "sparkles", title: "قرمز #f04055", text: "رنگ تأکیدی — دکمه‌های خرید و شگفت‌انگیز", layout: "side" }),
      ]),
    ]),
    sec("sec_brand_type", [
      col("col_brand_type", 12, [
        w("w_brand_type_title", "heading", { text: "تایپوگرافی", tag: "h2" }),
        w("w_brand_type_body", "text", { text: "فونت رسمی فروشگاه YekanBakh است. عناوین با وزن Bold و ExtraBold، متن اصلی با وزن Regular و توضیحات تکمیلی با وزن Light نمایش داده می‌شوند." }),
        w("w_brand_type_h", "heading", { text: "نمونه عنوان اصلی — YekanBakh ExtraBold", tag: "h2" }),
        w("w_brand_type_h3", "heading", { text: "نمونه عنوان بخش — YekanBakh Bold", tag: "h3" }),
      ]),
    ]),
  ])
}

export function shopClassicCartDocument(): BuilderDocument {
  return doc([sec("sec_cart", [col("col_cart", 12, [w("w_cart", "cart-lines")])])])
}

export function shopClassicCheckoutDocument(): BuilderDocument {
  return doc([sec("sec_checkout", [col("col_checkout", 12, [w("w_checkout", "checkout")])], true)])
}

export function shopClassicAccountDocument(): BuilderDocument {
  return doc([sec("sec_account", [col("col_account", 12, [w("w_account", "account-dashboard")])], true)])
}

export function shopClassicNotFoundDocument(): BuilderDocument {
  return doc([sec("sec_404", [col("col_404", 12, [w("w_404", "classic-not-found")])], true)])
}

export const SHOP_CLASSIC_PAGE_TEMPLATES: { slug: string; title: string; document: BuilderDocument }[] = [
  { slug: "home", title: "خانه", document: shopClassicHomeDocument() },
  { slug: "shop", title: "فروشگاه", document: shopClassicShopDocument() },
  { slug: "product", title: "محصول", document: shopClassicProductDocument() },
  { slug: "cart", title: "سبد خرید", document: shopClassicCartDocument() },
  { slug: "checkout", title: "تسویه", document: shopClassicCheckoutDocument() },
  { slug: "account", title: "حساب کاربری", document: shopClassicAccountDocument() },
  { slug: "faq", title: "سوالات متداول", document: shopClassicFaqDocument() },
  { slug: "contact", title: "تماس با ما", document: shopClassicContactDocument() },
  { slug: "about", title: "درباره ما", document: shopClassicAboutDocument() },
  { slug: "not-found", title: "صفحه ۴۰۴", document: shopClassicNotFoundPageDocument() },
  { slug: "brand", title: "هویت بصری", document: shopClassicBrandIdentityDocument() },
]
