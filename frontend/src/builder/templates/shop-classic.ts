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

/**
 * What the P10 page templates bind to instead of shipping fake business data.
 *
 * Every field is optional and every empty field renders nothing: a fresh tenant
 * must never see another store's phone number, address, map pin, team or
 * honours. The real values come from «تنظیمات قالب» → `appearance.footer`
 * (`StorefrontAppearanceService::defaults()` already ships them empty).
 */
export type ShopClassicContactInfo = {
  /** `support_phone` — free text, may hold several lines. */
  phones?: string
  /** `support_phone` split into a `tel:` target (digits and a leading +). */
  phoneTel?: string
  email?: string
  address?: string
  hours?: string
  /**
   * `map_embed` — Neshan/Balad/OSM/Google URL. Honoured by the native contact
   * page; the builder document deliberately renders no map of its own, because
   * the `map` widget needs real coordinates and would otherwise pin a location
   * the merchant never set.
   */
  mapEmbed?: string
  socials?: Record<string, string | undefined>
}

export type ShopClassicAboutInfo = {
  lead?: string
  /** `counter` rows: value + label. Non-numeric values are skipped. */
  stats?: { value: string; label: string }[]
  honours?: { title: string; text: string }[]
  team?: { name: string; role: string }[]
}

const clean = (value: unknown): string => String(value ?? "").trim()

/**
 * ASCII digits for a `tel:` target.
 *
 * Persian storefronts type phone numbers with Persian (۰-۹) or Arabic (٠-٩)
 * digits, and `tel:` only works with ASCII — so a number typed the way the
 * merchant sees it would otherwise produce a dead or empty dial link.
 */
function asciiDigits(value: string): string {
  return value
    .replace(/[۰-۹]/g, (d) => String("۰۱۲۳۴۵۶۷۸۹".indexOf(d)))
    .replace(/[٠-٩]/g, (d) => String("٠١٢٣٤٥٦٧٨٩".indexOf(d)))
}

/** First phone number in the setting, as a `tel:` href (empty when unusable). */
function telHref(phones: string): string {
  const first = clean(phones).split(/\n|\s\/\s|\s،\s/)[0] ?? ""
  const digits = asciiDigits(first).replace(/[^\d+]/g, "")
  return digits.replace(/\D/g, "").length >= 6 ? `tel:${digits}` : ""
}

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
            { q: "بعد از اینکه سفارشم ثبت نهایی شد، چه زمانی می‌توانم آن را تحویل بگیرم؟", a: "زمان ارسال و تحویل به نشانی و روش ارسال شما بستگی دارد و هنگام تسویه حساب نمایش داده می‌شود. پس از ثبت سفارش می‌توانید وضعیت آن را در صفحه «سفارش‌های من» و صفحه پیگیری سفارش ببینید." },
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

/**
 * P10 · تماس با ما — reference info-card layout, bound to the tenant's real
 * contact details. A card whose setting is empty is omitted, so nothing is
 * ever invented: no default phone, address, map pin, e-mail or social handle.
 */
export function shopClassicContactDocument(
  info: ShopClassicContactInfo = {},
): BuilderDocument {
  const phones = clean(info.phones)
  const email = clean(info.email)
  const address = clean(info.address)
  const hours = clean(info.hours)
  const tel = clean(info.phoneTel) || telHref(phones)

  const cards: WidgetNode[] = []
  if (address) {
    cards.push(w("w_contact_addr", "icon-box", { icon: "location", title: "دفتر مرکزی", text: address, layout: "side" }))
  }
  if (email) {
    cards.push(w("w_contact_mail", "icon-box", { icon: "mail", title: "ایمیل", text: email, href: `mailto:${email}`, layout: "side" }))
  }
  if (hours) {
    cards.push(w("w_contact_hours", "icon-box", { icon: "clock", title: "ساعت پاسخگویی", text: hours, layout: "side" }))
  }

  const contactRow: WidgetNode[] = []
  if (phones) {
    contactRow.push(w("w_contact_phone", "icon-box", { icon: "phone", title: "شماره های تماس", text: phones, ...(tel ? { href: tel } : {}), layout: "side" }))
  }
  const socials = Object.entries(info.socials ?? {})
    .map(([network, href]) => ({ network, href: clean(href) }))
    .filter((s) => s.href && /^https?:\/\//i.test(s.href))
  if (socials.length) {
    contactRow.push(w("w_contact_socials", "social-icons", { items: socials }))
  }

  const sections: SectionNode[] = [
    sec("sec_contact_head", [
      col("col_contact_head", 12, [
        w("w_contact_title", "heading", { text: "تماس با ما", tag: "h1" }),
        w("w_contact_lead", "text", { text: "برای پیگیری سفارش، مشاوره خرید یا همکاری با ما از راه‌های زیر در ارتباط باشید." }),
      ]),
    ], true),
  ]
  if (cards.length) {
    sections.push(sec("sec_contact_cards", cards.map((widget, i) => col(`col_${widget.id}`, 6, [widget]))))
  }
  if (contactRow.length) {
    sections.push(sec("sec_contact_phones", contactRow.map((widget) => col(`col_${widget.id}`, 6, [widget]))))
  }
  sections.push(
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
      // No map in the default document: the `map` widget needs real lat/lng and
      // falls back to a hardcoded Tehran pin when they are missing, which would
      // show a fabricated location. The merchant can drop in a map widget with
      // their own coordinates (or use `appearance.footer.map_embed`, which the
      // native contact page honours), but we never guess.
    ]),
  )

  return doc(sections)
}

/**
 * P10 · درباره ما — reference layout (lead → stats → honours → team) with every
 * repeater bound to the tenant's own content.
 *
 * Stats, honours and team members are business facts, so there is no default
 * set: an empty or missing list drops its section instead of inventing numbers,
 * awards or people. The lead sentence is a neutral description of what the
 * storefront *is* (an online shop), never a claim about its history.
 */
export function shopClassicAboutDocument(info: ShopClassicAboutInfo = {}): BuilderDocument {
  const lead = clean(info.lead) || "فروشگاه آنلاین ما با تمرکز بر اصالت کالا، قیمت شفاف و پشتیبانی واقعی، تجربه خرید مطمئن را برای شما ساده می‌کند."

  const stats = (info.stats ?? [])
    .map((row) => ({ value: clean(row?.value), label: clean(row?.label) }))
    .filter((row) => row.value && row.label)

  const honours = (info.honours ?? [])
    .map((row) => ({ title: clean(row?.title), text: clean(row?.text) }))
    .filter((row) => row.title || row.text)

  const team = (info.team ?? [])
    .map((row) => ({ name: clean(row?.name), role: clean(row?.role) }))
    .filter((row) => row.name)

  const sections: SectionNode[] = [
    sec("sec_about_head", [
      col("col_about_head", 12, [
        w("w_about_title", "heading", { text: "درباره ما", tag: "h1" }),
        w("w_about_lead", "text", { text: lead }),
      ]),
    ], true),
  ]

  if (stats.length) {
    sections.push(
      sec("sec_about_stats", [
        col("col_about_stats", 12, [
          w("w_about_stats", "counter", { items: stats.map((row) => ({ ...row, suffix: "" })) }),
        ]),
      ]),
    )
  }

  if (honours.length) {
    sections.push(
      sec("sec_about_honors", [
        col("col_about_honors", 12, [
          w("w_about_honors_title", "heading", { text: "افتخارات", tag: "h2" }),
          ...honours.map((row, i) =>
            w(`w_about_honors_${i + 1}`, "icon-box", { icon: "badge", title: row.title, text: row.text, layout: "top" }),
          ),
        ]),
      ]),
    )
  }

  if (team.length) {
    sections.push(
      sec("sec_about_team", [
        col("col_about_team", 12, [
          w("w_about_team_title", "heading", { text: "اعضای تیم", tag: "h2" }),
          w("w_about_team", "testimonials", {
            title: "",
            source: "manual",
            limit: Math.min(24, team.length),
            layout: "grid",
            items: team.map((row) => ({ name: row.name, text: row.role, role: row.role })),
          }),
        ]),
      ]),
    )
  }

  return doc(sections)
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
