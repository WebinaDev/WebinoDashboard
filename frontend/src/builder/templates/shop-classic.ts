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
]
