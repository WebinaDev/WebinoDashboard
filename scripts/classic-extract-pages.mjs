#!/usr/bin/env node
/**
 * P0 — extract the structural map of the 20 reference demo pages into
 * classic-reference/analysis/*.md. Read-only: it never touches product code.
 *
 * Usage: node scripts/classic-extract-pages.mjs
 */
import fs from "node:fs"
import path from "node:path"

const ROOT = path.resolve(import.meta.dirname, "..")
const PAGES = path.join(ROOT, "classic-reference", "pages")
const OUT = path.join(ROOT, "classic-reference", "analysis")

const PAGE_TITLES = {
  home: "صفحه اصلی",
  shop: "فروشگاه / آرشیو محصول",
  "product-simple": "محصول ساده",
  "product-variable": "محصول متغیر",
  "product-external": "محصول خارجی (خرید از فروشنده)",
  "product-unavailable": "محصول ناموجود",
  "product-callforprice": "محصول «تماس بگیرید»",
  "product-free": "محصول رایگان",
  compare: "مقایسه محصولات",
  blog: "آرشیو مجله",
  "blog-single": "تک نوشته مجله",
  faq: "سوالات متداول",
  contact: "تماس با ما",
  about: "درباره ما",
  cart: "سبد خرید",
  offers: "جشنواره فروش (شگفت‌انگیز)",
  login: "ورود / ثبت‌نام",
  "my-account": "پنل کاربری",
  "404": "صفحه ۴۰۴",
  logo: "هویت بصری / لوگو",
}

/** Reference widget → the Webino builder widget we plan to render it with. */
const WIDGET_MAP = {
  ishop_story_slider_block: ["story-strip (ارتقایافته در P5-A)", "بازنویسی ویوئر کامل"],
  ishop_slider_block: ["hero-slider (ارتقایافته در P5-D)", "ارتقا"],
  ishop_special_product_block: ["amazing-offers / amazing-product-banner (جدید P5-B)", "جدید"],
  ishop_category_block: ["category-grid", "موجود"],
  ishop_simple_product: ["product-grid / best-sellers", "موجود"],
  ishop_banner_block: ["banner-grid (ارتقایافته در P5-E)", "ارتقا"],
  ishop_collection_product: ["collection-products", "موجود"],
  ishop_special_slider_product_block: ["amazing-offers (layout=slider)", "ارتقا"],
  ishop_special_banner_product_block: ["amazing-offers (layout=banner)", "جدید"],
  ishop_taste_box_block: ["taste-box (ارتقایافته در P5-G)", "ارتقا"],
  ishop_package_block: ["package-block (ارتقایافته در P5-F)", "ارتقا"],
  ishop_best_seller_block: ["best-sellers", "موجود"],
  ishop_brand_block: ["brand-row / brand-slider", "موجود"],
  ishop_blog_block: ["blog-slider", "موجود"],
  ishop_blog2_block: ["blog-slider", "موجود"],
  ishop_blog3_block: ["blog-slider", "موجود"],
  ishop_blog4_block: ["blog-slider", "موجود"],
  ishop_blog_title_block: ["heading", "موجود"],
  ishop_blog_general: ["blog-posts", "موجود"],
  ishop_faq_block: ["accordion", "موجود"],
  ishop_contact_block: ["form + map + icon-box", "موجود"],
  ishop_about_block: ["text + counter + image-gallery", "موجود"],
  ishop_identity_block: ["image-gallery + heading", "موجود"],
}

function strip(html) {
  return html
    .replace(/<script[\s\S]*?<\/script>/gi, "")
    .replace(/<style[\s\S]*?<\/style>/gi, "")
    .replace(/<!--[\s\S]*?-->/g, "")
    .replace(/<svg[\s\S]*?<\/svg>/gi, "")
}

function text(html) {
  return html
    .replace(/<[^>]+>/g, " ")
    .replace(/&nbsp;/g, " ")
    .replace(/&amp;/g, "&")
    .replace(/&quot;/g, '"')
    .replace(/&#?\w+;/g, "")
    .replace(/\s+/g, " ")
    .trim()
}

function bodyOf(html) {
  const m = html.match(/<body[^>]*>([\s\S]*)<\/body>/i)
  return strip(m ? m[1] : html)
}

/** Ordered top-level composer blocks: composer widget types and plain archive markers. */
function blocksOf(body) {
  const out = []
  const re = /data-widget_type="([a-z0-9_]+)\.default"/g
  let m
  while ((m = re.exec(body))) out.push({ kind: "widget", name: m[1], index: m.index })
  return out
}

/** Section headings (h2/h3/h4) in reading order with their class. */
function headingsOf(body) {
  const out = []
  const re = /<h([2-4])\b([^>]*)>([\s\S]*?)<\/h\1>/gi
  let m
  while ((m = re.exec(body))) {
    const cls = (m[2].match(/class="([^"]*)"/) || [])[1] || ""
    const t = text(m[3])
    if (t) out.push({ tag: `h${m[1]}`, cls, t })
  }
  return out
}

/** Every class token that appears in the page, with its count. */
function classCounts(body) {
  const map = new Map()
  const re = /class="([^"]*)"/g
  let m
  while ((m = re.exec(body))) {
    for (const c of m[1].split(/\s+/)) {
      if (!c) continue
      map.set(c, (map.get(c) || 0) + 1)
    }
  }
  return map
}

/** Labels of form controls (placeholders + button text) — the exact Persian copy. */
function formCopy(body) {
  const out = []
  const re = /<input\b[^>]*placeholder="([^"]+)"/g
  let m
  while ((m = re.exec(body))) if (!out.includes(m[1])) out.push(m[1])
  return out
}

/** Button CTA copy. */
function ctaCopy(body) {
  const out = []
  const re = /<button\b[^>]*>([\s\S]*?)<\/button>/gi
  let m
  while ((m = re.exec(body))) {
    const t = text(m[1])
    if (t && t.length < 60 && !out.includes(t)) out.push(t)
  }
  return out
}

/** Repeating item structures, by their item class. */
function repeatingOf(body) {
  const classes = classCounts(body)
  const wanted = [
    "story-item", "story-slide-item", "story-bottom-bar", "product-card", "product-card--inner",
    "megaMenu-childs-cat-col--item", "megamenu-item", "main-nav__item", "site-header__menu-item",
    "brand-item", "blog-item", "post-item", "cat-index__item", "ishop-archive-filter-wrapper",
    "compare-table-row", "cart_item", "woocommerce-cart-form__cart-item", "banner-item",
    "ishop-package-item", "taste-box__item", "shop_table", "product-special-banner-inner",
    "service-item", "footer-col", "site-footer__col", "social-item", "payment-item",
    "product-main-content__item", "woocommerce-tabs", "tab-item", "related-item",
  ]
  return wanted.filter((c) => classes.has(c)).map((c) => ({ cls: c, count: classes.get(c) }))
}

/** Media queries that mention a class — the mobile/desktop split evidence. */
function mediaQueriesFor(css, classNames) {
  if (!css) return []
  const out = []
  const re = /@media[^{]+\{/g
  let m
  while ((m = re.exec(css))) {
    // find matching closing brace (single nesting level is enough for grepping)
    let depth = 1
    let i = re.lastIndex
    while (i < css.length && depth > 0) {
      if (css[i] === "{") depth++
      else if (css[i] === "}") depth--
      i++
    }
    const block = css.slice(re.lastIndex, i)
    const hit = classNames.filter((c) => block.includes("." + c))
    if (hit.length) out.push({ query: m[0].replace(/\{.*/, "").trim(), classes: hit.slice(0, 12) })
  }
  return out
}

function ensureDir(p) {
  fs.mkdirSync(p, { recursive: true })
}

function renderPage(page) {
  const html = fs.readFileSync(path.join(PAGES, `${page}.html`), "utf8")
  const body = bodyOf(html)
  const blocks = blocksOf(body)
  const title = PAGE_TITLES[page] || page
  const classes = classCounts(body)
  const headings = headingsOf(body)
  const inputs = formCopy(body)
  const ctas = ctaCopy(body)
  const repeats = repeatingOf(body)

  const lines = []
  lines.push(`# تحلیل مرجع — ${title} (\`${page}\`)`)
  lines.push("")
  lines.push(`> فایل منبع: \`classic-reference/pages/${page}.html\` — حجم محتوا پس از حذف اسکریپت/استایل: ${body.length.toLocaleString("en-US")} کاراکتر.`)
  lines.push("> این سند خروجی خودکار P0 از HTML مرجع است: ترتیب عناصر، کلاس‌های CSS، متن‌های فارسی و ساختارهای تکرارشونده.`")
  lines.push("")

  lines.push("## ۱. ترتیب بلوک‌ها از بالا به پایین (کامپوزر مرجع)")
  lines.push("")
  if (blocks.length) {
    lines.push("| # | بلوک (widget مرجع) | کلاس/نقش |")
    lines.push("|---|---|---|")
    blocks.forEach((b, i) => lines.push(`| ${i + 1} | \`${b.name}\` | composer container |`))
  } else {
    lines.push("این صفحه با کامپوزر ساخته نشده است؛ ساختار از قالب‌های PHP (archive/single/woocommerce) می‌آید. نشانگرهای ساختاری صفحه در بخش ۲ آمده است.")
  }
  lines.push("")

  lines.push("## ۲. نشانگرهای ساختاری (کلاس‌های پرتکرار صفحه)")
  lines.push("")
  const topClasses = [...classes.entries()]
    .filter(([c]) => /^(ishop|sf|woocommerce|story|mega|menu|header|footer|product|shop|cart|compare|blog|faq|contact|about|login|account|offer|banner|cat-|site-|single|archive|nav|home|package|taste|brand|service|social|payment|trust|tab|related)/.test(c))
    .sort((a, b) => b[1] - a[1])
    .slice(0, 60)
  lines.push("| کلاس | تکرار |")
  lines.push("|---|---|")
  topClasses.forEach(([c, n]) => lines.push(`| \`${c}\` | ${n} |`))
  lines.push("")

  lines.push("## ۳. تیترها و متن‌های فارسی دقیق به ترتیب ظهور")
  lines.push("")
  if (headings.length) {
    lines.push("| # | تگ | کلاس | متن |")
    lines.push("|---|---|---|---|")
    headings.slice(0, 60).forEach((h, i) => lines.push(`| ${i + 1} | ${h.tag} | \`${h.cls}\` | ${h.t} |`))
  } else {
    lines.push("— تیتر h2/h3/h4 در این صفحه نیست (صفحه فرم‌محور).")
  }
  lines.push("")

  if (inputs.length) {
    lines.push("### placeholderهای فرم")
    lines.push("")
    inputs.slice(0, 40).forEach((p) => lines.push(`- ${p}`))
    lines.push("")
  }
  if (ctas.length) {
    lines.push("### متن دکمه‌ها")
    lines.push("")
    ctas.slice(0, 40).forEach((p) => lines.push(`- «${p}»`))
    lines.push("")
  }

  lines.push("## ۴. عناصر تکرارشونده (کارت/آیتم) و تعدادشان در دمو")
  lines.push("")
  if (repeats.length) {
    lines.push("| آیتم | تعداد در دمو |")
    lines.push("|---|---|")
    repeats.forEach((r) => lines.push(`| \`${r.cls}\` | ${r.count} |`))
  } else {
    lines.push("— آیتم تکرارشونده شناسایی‌نشده (صفحه تک‌نما یا فرم).")
  }
  lines.push("")

  lines.push("## ۵. تفاوت دسکتاپ / موبایل")
  lines.push("")
  const cssPath = path.join(ROOT, "classic-reference", "css", "theme.css")
  let media = []
  if (fs.existsSync(cssPath)) {
    const css = fs.readFileSync(cssPath, "utf8")
    const key = [...classes.keys()].filter((c) => c.startsWith("ishop") || c.startsWith("story") || c.startsWith("header") || c.startsWith("footer") || c.startsWith("product-card"))
    media = mediaQueriesFor(css, key).slice(0, 15)
  }
  if (media.length) {
    lines.push("| Media query | کلاس‌های متأثر |")
    lines.push("|---|---|")
    media.forEach((row) => lines.push(`| \`${row.query}\` | ${row.classes.map((c) => "`." + c + "`").join(", ")} |`))
  } else {
    lines.push("— قاعده اختصاصی در theme.css برای کلاس‌های این صفحه پیدا نشد؛ رفتار ریسپانسیو از گرید عمومی می‌آید.")
  }
  lines.push("")

  lines.push("## ۶. جدول «سکشن → ویجت وبینا»")
  lines.push("")
  lines.push("| سکشن مرجع | ویجت وبینا | وضعیت |")
  lines.push("|---|---|---|")
  if (blocks.length) {
    for (const b of blocks) {
      const [widget, status] = WIDGET_MAP[b.name] || ["— (بررسی در فاز مربوطه)", "جدید"]
      lines.push(`| \`${b.name}\` | ${widget} | ${status} |`)
    }
  } else {
    lines.push("| ساختار قالب (بدون کامپوزر) | ویجت‌های موجود: filter-panel، archive-sort، product-grid، product-detail، cart-lines، accordion، form، map | موجود |")
  }
  lines.push("")
  return lines.join("\n")
}

function renderSummary(reports) {
  const lines = []
  lines.push("# خلاصه تحلیل مرجع — نقشه ۲۰ صفحه → سکشن → ویجت")
  lines.push("")
  lines.push("خروجی خودکار فاز P0. برای هر صفحه یک سند جدا در همین پوشه هست.")
  lines.push("")
  lines.push("| صفحه | بلوک‌های کامپوزر | تیترهای اصلی | سند |")
  lines.push("|---|---|---|---|")
  for (const r of reports) {
    lines.push(`| \`${r.page}\` | ${r.blocks} | ${r.headings} | [${r.page}.md](${r.page}.md) |`)
  }
  lines.push("")
  lines.push("## ویجت‌های جدید/ارتقای لازم (خروجی P0)")
  lines.push("")
  lines.push("| نیاز | ویجت | فاز |")
  lines.push("|---|---|---|")
  lines.push("| استوری کامل مرجع (ویوئر، لایک/کامنت، ویدیو، محصولات مرتبط) | story-strip | P5-A |")
  lines.push("| شگفت‌انگیز بنری با تایمر و پاپ‌آپ | amazing-offers (layout=banner) | P5-B |")
  lines.push("| شگفت‌انگیز ساده/اسلایدری | amazing-offers (layout=simple/slider) | P5-C |")
  lines.push("| اسلایدر دسکتاپ+موبایل جدا | hero-slider | P5-D |")
  lines.push("| بنر با تصویر موبایل و ستون‌بندی مرجع | banner-grid | P5-E |")
  lines.push("| پکیج محصولات | package-block | P5-F |")
  lines.push("| باکس سلیقه مطابق رندر مرجع | taste-box | P5-G |")
  lines.push("| کارت محصول با استپر و افزودن ایجکسی | product-card | P5-H |")
  lines.push("| فیلتر/مرتب‌سازی آرشیو مطابق مرجع | filter-panel / archive-sort | P6 |")
  lines.push("| گالری و باکس خرید محصول مطابق مرجع (۶ حالت) | product-gallery / add-to-cart-box | P7 |")
  lines.push("")
  return lines.join("\n")
}

ensureDir(OUT)
const reports = []
for (const page of Object.keys(PAGE_TITLES)) {
  const file = path.join(PAGES, `${page}.html`)
  if (!fs.existsSync(file)) continue
  const md = renderPage(page)
  fs.writeFileSync(path.join(OUT, `${page}.md`), md)
  const blocks = (md.match(/^\| \d+ \| `ishop_/gm) || []).length
  const headings = (md.match(/^\| \d+ \| h[234] /gm) || []).length
  reports.push({ page, blocks, headings })
}

fs.writeFileSync(path.join(OUT, "00-SUMMARY.md"), renderSummary(reports))

console.log(`✅ ${reports.length} سند تحلیل ساخته شد:`)
for (const r of reports) console.log(`  - classic-reference/analysis/${r.page}.md`)
console.log("  - classic-reference/analysis/00-SUMMARY.md")
