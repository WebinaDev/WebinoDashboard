"use client"
import { OptImg } from "@/components/perf/OptImg"

import { useClassicThemeSettings } from "@/themes/shared/site-branding-context"

import Link from "next/link"
import { useRouter } from "next/navigation"
import { useEffect, useMemo, useState, type ReactNode } from "react"

import { InstallmentBadges } from "../../../../modules/commerce/components/payments/InstallmentBadges"
import { useBodyScrollLock } from "@/hooks/use-body-scroll-lock"
import { trackAnalyticsEvent } from "@/lib/analytics-track"
import { mapApiProduct, toneClass, type ShopProduct } from "@/builder/catalog"
import { addShopItem } from "@/builder/storefront/actions"
import { CartAddedModal, type CartAddedPayload } from "@/builder/storefront/cart-added-modal"
import { quietApi } from "@/builder/storefront/session"
import { LowerPriceReportForm, PriceDropAlertForm, ProductReviewsPanel, StockAlertForm } from "@/builder/storefront/storefront-chrome"
import { ProductPriceHistory } from "@/builder/storefront/storefront-extras"
import { useCatalog } from "@/builder/storefront/use-catalog"
import { VariantPicker, useVariantSelection } from "@/builder/storefront/variant-picker"
import { InstallmentBox, installmentOptions } from "@/builder/storefront/installment-box"
import { useProductSeed } from "@/builder/storefront/product-seed"
import { sanitizeBuilderHtml } from "@/builder/render/sanitize-html"

import { ClassicBreadcrumbBar } from "./ClassicArchive"
import {
  IconBadge,
  IconBell,
  IconCard,
  IconChart,
  IconChevronLeft,
  IconClose,
  IconCompare,
  IconEye,
  IconHeart,
  IconInfo,
  IconMinus,
  IconPlus,
  IconShare,
  IconShield,
  IconTruck,
} from "./icons"
import { promoStatsForProduct } from "@/themes/ecommerce-classic/lib/classic-chrome"
import { ClassicAmount, ClassicRating, rememberViewedProduct, useDigits, useMoneyText } from "./parts"
import { useClassicText } from "../lib/texts"
import { optImg } from "@/lib/image-url"

const TRUST_DEFAULTS = [
  { title: "ارسال سریع", text: "امکان تحویل اکسپرس", icon: "truck" },
  { title: "پرداخت", text: "امکان پرداخت اقساطی", icon: "card" },
  { title: "ضمانت", text: "هفت روز ضمانت بازگشت کالا", icon: "shield" },
  { title: "اصالت", text: "تضمین اصالت و اورجینال بودن کالا", icon: "badge" },
]

function trustIcon(icon: string): ReactNode {
  const key = icon.trim().toLowerCase()
  if (key === "truck") return <IconTruck size={22} />
  if (key === "card") return <IconCard size={22} />
  if (key === "shield") return <IconShield size={22} />
  if (/^https?:\/\//i.test(icon) || icon.startsWith("/")) {
    // eslint-disable-next-line @next/next/no-img-element
    return <OptImg loading="lazy" decoding="async" {...optImg(icon)} alt="" width={22} height={22} />
  }
  return <IconBadge size={22} />
}

/** Trust row. Items come from props (builder widget), else Theme Settings → فوتر → نشان‌های خدمات, else defaults. */
export function ClassicTrustStrip({ items }: { items?: { title?: string; text?: string; icon?: string }[] } = {}) {
  const theme = useClassicThemeSettings()
  const configured = Array.isArray(theme.footer?.service_badges) ? theme.footer?.service_badges : []
  const source = items && items.length ? items : configured && configured.length ? configured : TRUST_DEFAULTS
  const rows = source
    .map((item) => ({
      title: String(item.title ?? ""),
      text: String(item.text ?? ""),
      icon: String(item.icon ?? (item as { image?: string }).image ?? "badge"),
    }))
    .filter((row) => row.title || row.text)
  if (!rows.length) return null
  return (
    <div className="sfc-trust">
      {rows.map((item, index) => (
        <div key={`${item.title}-${index}`} className="sfc-trust__item">
          <span className="sfc-trust__icon">{trustIcon(item.icon)}</span>
          <div>
            <strong>{item.title}</strong>
            <span>{item.text}</span>
          </div>
        </div>
      ))}
    </div>
  )
}

/** parisma-style share sheet: Telegram, Eitaa, Bale + copy link. */
function ShareSheet({ name, onClose }: { name: string; onClose: () => void }) {
  const [copied, setCopied] = useState(false)
  const url = typeof window !== "undefined" ? window.location.href : ""
  const u = encodeURIComponent(url)
  const text = encodeURIComponent(name)
  const links = [
    { label: "تلگرام", href: `https://t.me/share/url?url=${u}&text=${text}` },
    { label: "ایتا", href: `https://eitaa.com/share/url?url=${u}&text=${text}` },
    { label: "بله", href: `https://ble.ir/share/url?url=${u}&text=${text}` },
  ]
  return (
    <div className="sfc-share" role="dialog" aria-label="اشتراک گذاری">
      <div className="sfc-share__head">
        <strong>اشتراک گذاری</strong>
        <button type="button" aria-label="بستن" onClick={onClose}>
          <IconClose size={16} />
        </button>
      </div>
      <p className="sfc-share__hint">این کالا را با دوستان خود به اشتراک بگذارید!</p>
      <div className="sfc-share__links">
        {links.map((l) => (
          <a key={l.label} href={l.href} target="_blank" rel="noopener noreferrer">
            {l.label}
          </a>
        ))}
      </div>
      <button
        type="button"
        className="sfc-share__copy"
        onClick={() => void navigator.clipboard?.writeText(url).then(() => setCopied(true))}
      >
        {copied ? "کپی شد" : "کپی لینک"}
      </button>
    </div>
  )
}

function Stepper({ qty, max, onChange }: { qty: number; max: number; onChange: (qty: number) => void }) {
  const digits = useDigits()
  return (
    <div className="sfc-stepper">
      <button type="button" aria-label="افزایش تعداد" onClick={() => onChange(Math.min(max, qty + 1))}>
        <IconPlus size={16} />
      </button>
      <span className="sfc-stepper__value" aria-live="polite">
        {digits(qty)}
      </span>
      <button type="button" aria-label="کاهش تعداد" onClick={() => onChange(Math.max(1, qty - 1))}>
        <IconMinus size={16} />
      </button>
    </div>
  )
}

/** `options`: product-detail widget props (variantTitle, imageSwatches, installment box). */
export function ClassicProduct({ slug, editing, options }: { slug?: string; editing: boolean; options?: Record<string, unknown> }) {
  const variantTitle = typeof options?.variantTitle === "string" ? options.variantTitle.trim() : ""
  const imageSwatches = options?.imageSwatches === true
  const installmentBox = installmentOptions(options)
  const tx = useClassicText()
  const digits = useDigits()
  const moneyText = useMoneyText()
  const theme = useClassicThemeSettings()
  const commerce = theme.commerce ?? {}
  const showShare = commerce.product_share !== false
  const showCompare = commerce.compare_enabled !== false
  const showRating = commerce.show_rating !== false
  const showStickyMobile = commerce.sticky_cart_mobile !== false && theme.sticky_add_to_cart !== false
  const showStickyDesktop = Boolean(commerce.sticky_cart_desktop)
  const stickySide = String(commerce.sticky_cart_side || "bottom")
  const lightboxEnabled = commerce.gallery_lightbox !== false
  const thumbsLayout = String(commerce.gallery_thumbs || theme.pdp_gallery_style || "bottom")
  const showFakeStats = Boolean(commerce.fake_stats_enabled)
  const showInstallmentBox = commerce.installment_enabled !== false
  const showShipping = commerce.shipping_text_enabled !== false
  const ajaxAdd = commerce.ajax_add_to_cart !== false
  const importantAttrs = Math.max(0, Math.min(20, Number(commerce.important_attrs_count ?? 4) || 0))
  const showFaqTab = commerce.product_faq_tab !== false
  const showSpecTab = commerce.product_spec_tab !== false
  const wishlistEnabled = commerce.wishlist_enabled !== false
  const router = useRouter()
  const catalog = useCatalog(8)
  const seeded = useProductSeed(slug)
  const [remote, setRemote] = useState<ShopProduct | null | undefined>(undefined)
  const [qty, setQty] = useState(1)
  const [image, setImage] = useState(0)
  const [lightbox, setLightbox] = useState(false)
  const [tab, setTab] = useState<"desc" | "spec" | "faq">("desc")
  const [liked, setLiked] = useState(false)
  const [atcOpen, setAtcOpen] = useState(false)
  const [atcItem, setAtcItem] = useState<CartAddedPayload | null>(null)
  const [atcError, setAtcError] = useState<string | null>(null)
  const [expanded, setExpanded] = useState(false)
  const [shareOpen, setShareOpen] = useState(false)

  useEffect(() => {
    if (!slug) {
      setRemote(null)
      return
    }
    let cancel = false
    const base = process.env.NEXT_PUBLIC_API_URL ?? ""
    fetch(`${base}/api/v1/public/catalog/items/${encodeURIComponent(slug)}`, { credentials: "include" })
      .then((res) => (res.ok ? res.json() : null))
      .then((json: { data?: Record<string, unknown> } | null) => {
        if (cancel) return
        setRemote(json?.data && typeof json.data === "object" ? mapApiProduct(json.data, 0) : null)
      })
      .catch(() => {
        if (!cancel) setRemote(null)
      })
    return () => {
      cancel = true
    }
  }, [slug])

  const fallback =
    seeded ??
    catalog.products.find((item) => item.slug === slug) ??
    (catalog.live ? null : catalog.products[0] ?? null)
  const product = remote === undefined ? fallback : (remote ?? fallback)

  useEffect(() => {
    if (editing || !product?.slug) return
    rememberViewedProduct(product.slug, product.categorySlug)
    if (product.id) trackAnalyticsEvent("product_view", { productId: product.id })
  }, [editing, product?.id, product?.slug, product?.categorySlug])

  // Variable products: per-attribute picker, pre-selects the first in-stock combination.
  const variantList = useMemo(() => product?.variants ?? [], [product])
  const selection = useVariantSelection(variantList, (v) => {
    if (v?.image) setImage(0)
  })

  const galleryLen = product
    ? (product.images.length ? product.images.length : product.image ? 1 : 0)
    : 0

  useBodyScrollLock(lightbox && lightboxEnabled)

  useEffect(() => {
    if (!lightbox) return
    const onKey = (event: KeyboardEvent) => {
      if (event.key === "Escape") setLightbox(false)
      if (event.key === "ArrowRight" && galleryLen) setImage((i) => (i + 1) % galleryLen)
      if (event.key === "ArrowLeft" && galleryLen) setImage((i) => (i - 1 + galleryLen) % galleryLen)
    }
    document.addEventListener("keydown", onKey)
    return () => document.removeEventListener("keydown", onKey)
  }, [lightbox, galleryLen])

  if (!product) {
    return <p className="sfc-container sfc-empty-note">{tx("product.not_found")}</p>
  }

  const variant = selection.variant
  const gallery = product.images.length ? product.images : product.image ? [product.image] : []
  const activeImage = variant?.image || gallery[image] || product.image
  const blocked = !product.inStock || (variant ? !variant.inStock : false)
  const price = variant?.price || product.price
  const compare = variant ? variant.compare : product.compare
  const off = compare && compare > price ? Math.round((1 - price / compare) * 100) : 0
  const stock = variant ? variant.stock : (product.stock ?? null)
  const maxQty = typeof stock === "number" && stock > 0 ? Math.min(stock, 99) : 99
  const promo = showFakeStats
    ? promoStatsForProduct(product.id || product.slug, {
        factor: Number(commerce.fake_stats_factor ?? 1),
        sensitivity: Number(commerce.fake_stats_sensitivity ?? 5),
      })
    : null

  function add() {
    if (editing || blocked || !product) return
    if (product.variants.length > 0 && !variant) {
      setAtcError("لطفاً مدل محصول را انتخاب کنید.")
      setAtcItem(null)
      setAtcOpen(true)
      return
    }
    trackAnalyticsEvent("add_to_cart", { productId: product.id })
    void addShopItem(product, qty, variant?.id ?? null).then((result) => {
      if (result === "error") {
        setAtcError("افزودن به سبد ناموفق بود. لطفاً دوباره تلاش کنید.")
        setAtcItem(null)
        setAtcOpen(true)
        return
      }
      if (!ajaxAdd) {
        // Theme Settings → «افزودن به سبد بدون رفرش» off: go to the cart like a classic form post.
        router.push("/cart")
        return
      }
      const label = variant?.name ? `${product.name} (${variant.name})` : product.name
      setAtcError(null)
      setAtcItem({
        name: label,
        image: activeImage || product.image,
        priceLabel: moneyText(price),
        quantity: qty,
      })
      setAtcOpen(true)
    })
  }

  const attrs: { label: string; value: string }[] = [
    { label: "برند", value: product.brand },
    { label: "دسته‌بندی", value: product.category },
    { label: "وضعیت", value: product.inStock ? tx("product.in_stock") : tx("product.out_of_stock") },
  ]
  if (product.sku) attrs.push({ label: "کد محصول", value: product.sku })
  if (typeof stock === "number") attrs.push({ label: "موجودی", value: `${digits(stock)} عدد` })
  if (product.variants.length) attrs.push({ label: "تنوع", value: `${digits(product.variants.length)} مدل` })
  for (const row of product.attributes ?? []) {
    if (!row.label || !row.value) continue
    attrs.push({ label: row.label, value: row.value })
  }

  return (
    <div className="sfc-pdp">
      <ClassicBreadcrumbBar
        items={[
          { label: "خانه", href: "/" },
          { label: "فروشگاه", href: "/shop" },
          { label: product.category, href: product.categorySlug ? `/shop?category=${product.categorySlug}` : "/shop" },
          { label: product.name },
        ]}
      />
      <div className="sfc-container sfc-pdp__headlink">
        <span className="sfc-pdp__headlink-code">
          {product.sku ? <>کد کالا: <bdi>{product.sku}</bdi></> : null}
        </span>
        <nav aria-label="پیوندهای محصول">
          {showFaqTab ? <a href="#sfc-tabs" onClick={() => setTab("faq")}>پرسش</a> : null}
          <a href="#sfc-reviews">دیدگاه</a>
        </nav>
      </div>
      <div className="sfc-container sfc-pdp__grid">
        <div className="sfc-pdp__main">
          <div className="sfc-pdp__head">
            <div className="sfc-pdp__tags">
              <Link href={product.categorySlug ? `/shop?category=${product.categorySlug}` : "/shop"} className="sfc-tag">
                {product.category}
              </Link>
              <Link href={`/shop?brand=${encodeURIComponent(product.brandSlug)}`} className="sfc-tag sfc-tag--alt">
                {product.brand}
              </Link>
              {product.isNew ? <span className="sfc-tag sfc-tag--pink">{tx("product.new_badge")}</span> : null}
            </div>
            <h1 className="sfc-pdp__title">{product.name}</h1>
            <p className="sfc-pdp__sub" dir={product.englishName ? "ltr" : undefined}>
              {product.englishName || product.brand}
            </p>
          </div>

          <div className="sfc-pdp__body">
            <aside className="sfc-pdp__rail" aria-label="ابزارهای محصول">
              <span className="sfc-pdp__rail-rating">
                {showRating ? <ClassicRating value={product.rating} /> : null}
              </span>
              {wishlistEnabled ? (
              <button
                type="button"
                aria-label="علاقه‌مندی"
                aria-pressed={liked}
                className={liked ? "is-on" : ""}
                onClick={() => {
                  setLiked((v) => !v)
                  if (product.id) void quietApi(`/api/v1/account/favorites/${product.id}`, { method: "POST" })
                }}
              >
                <IconHeart size={20} filled={liked} />
              </button>
              ) : null}
              {showShare ? (
                <button
                  type="button"
                  aria-label="اشتراک‌گذاری"
                  aria-expanded={shareOpen}
                  onClick={() => setShareOpen((v) => !v)}
                >
                  <IconShare size={20} />
                </button>
              ) : null}
              {showShare && shareOpen ? <ShareSheet name={product.name} onClose={() => setShareOpen(false)} /> : null}
              <a href="#sfc-stock-alert" aria-label="اطلاع از موجودی">
                <IconBell size={20} />
              </a>
              {showCompare ? (
                <button
                  type="button"
                  aria-label="افزودن به مقایسه"
                  onClick={() => product.id && void quietApi(`/api/v1/public/compare/products/${product.id}`, { method: "POST" })}
                >
                  <IconCompare size={20} />
                </button>
              ) : null}
              <a href="#sfc-price-chart" aria-label="نمودار قیمت">
                <IconChart size={20} />
              </a>
            </aside>

            <div className={`sfc-pdp__gallery ${thumbsLayout === "side" ? "sfc-pdp__gallery--side" : "sfc-pdp__gallery--bottom"}`}>
              <div className="sfc-pdp__image">
                {activeImage ? (
                  lightboxEnabled ? (
                    <button
                      type="button"
                      className="sfc-pdp__image-btn"
                      onClick={() => setLightbox(true)}
                      aria-label="بزرگ‌نمایی تصویر"
                    >
                      <OptImg loading="lazy" decoding="async" {...optImg(activeImage)} alt={product.name} />
                    </button>
                  ) : (
                    <OptImg loading="lazy" decoding="async" {...optImg(activeImage)} alt={product.name} />
                  )
                ) : (
                  <span className={`sfc-pdp__ph bg-gradient-to-br ${toneClass(product.tone)}`}>{product.brand}</span>
                )}
                {off > 0 ? <span className="sfc-pdp__off">{digits(off)}٪</span> : null}
              </div>
              {gallery.length > 1 ? (
                <div className="sfc-pdp__thumbs">
                  {gallery.map((src, index) => (
                    <button
                      key={src + index}
                      type="button"
                      onClick={() => setImage(index)}
                      className={index === image ? "is-active" : ""}
                      aria-label={`تصویر ${digits(index + 1)}`}
                    >
                      <OptImg loading="lazy" decoding="async" {...optImg(src)} alt="" />
                    </button>
                  ))}
                </div>
              ) : null}
            </div>

            <div className="sfc-pdp__info">
              <div className="sfc-attrs">
                {showRating ? (
                  <a href="#sfc-reviews" className="sfc-attr sfc-attr--rating">
                    <span className="sfc-attr__label">{tx("product.rating_label")}</span>
                    <ClassicRating value={product.rating} />
                    <IconChevronLeft size={16} className="sfc-attr__chev" />
                  </a>
                ) : null}
                {attrs.slice(0, importantAttrs).map((a) => (
                  <div key={a.label} className="sfc-attr">
                    <span className="sfc-attr__label">{a.label}</span>
                    <span className="sfc-attr__value">{a.value}</span>
                  </div>
                ))}
              </div>
              {promo ? (
                <p className="sfc-pdp__promo-stats" title="نمایش تشویقی — آمار واقعی فروشگاه نیست">
                  <IconEye size={16} />
                  <span>
                    {digits(promo.views)} بازدید · {digits(promo.sold)} فروش نمایشی
                  </span>
                  <em>{tx("product.stats_label")}</em>
                </p>
              ) : null}

              {product.variants.length ? (
                <div className="sfc-pdp__variants">
                  <VariantPicker
                    variants={product.variants}
                    selection={selection}
                    title={variantTitle || tx("product.select_model")}
                    preferTitle={Boolean(variantTitle)}
                    imageSwatches={imageSwatches}
                    listClass="sfc-pdp__variant-list"
                    titleClass="sfc-divider-title"
                  />
                </div>
              ) : null}

              <span className="sfc-divider-title">{tx("product.features_title")}</span>
              {expanded ? (
                <div
                  className="sfc-pdp__desc is-open sfc-prose"
                  dangerouslySetInnerHTML={{ __html: sanitizeBuilderHtml(product.description || "") }}
                />
              ) : (
                <p className="sfc-pdp__desc">
                  {product.shortDescription ||
                    product.description.replace(/<[^>]+>/g, " ").replace(/\s+/g, " ").trim()}
                </p>
              )}
              <button type="button" className="sfc-divider-title sfc-divider-title--btn" onClick={() => setExpanded((v) => !v)}>
                {expanded ? tx("product.desc_close") : tx("product.desc_open")}
              </button>

              {product.returnNotice || tx("product.return_notice") ? (
                <div className="sfc-notice">
                  <IconInfo size={18} />
                  <span>{product.returnNotice || tx("product.return_notice")}</span>
                </div>
              ) : null}

              {!product.inStock ? (
                <div id="sfc-stock-alert">
                  <StockAlertForm slug={product.slug} />
                </div>
              ) : (
                <details id="sfc-price-alert" className="mt-3">
                  <summary className="cursor-pointer text-xs font-bold">اطلاع از کاهش قیمت</summary>
                  <PriceDropAlertForm slug={product.slug} />
                </details>
              )}
            </div>
          </div>

          <div className="sfc-pdp__report">
            <details className="sfc-pdp__report-price">
              <summary className="cursor-pointer">
                <IconInfo size={16} /> قیمت بهتری سراغ دارید؟ اعلام کنید
              </summary>
              <LowerPriceReportForm slug={product.slug} />
            </details>
            <Link href={`/contact?subject=${encodeURIComponent(`گزارش مشخصات: ${product.name}`)}`}>
              <IconInfo size={16} /> گزارش مشخصات کالا یا موارد قانونی
            </Link>
          </div>

          <ClassicTrustStrip />

          <div className="sfc-tabs" id="sfc-tabs">
            <div className="sfc-tabs__head">
              <p className="sfc-tabs__title">{tab === "desc" ? tx("product.tab_desc") : tab === "spec" ? tx("product.tab_spec") : tx("product.tab_faq")}</p>
              <div className="sfc-tabs__links" role="tablist">
                {(
                  [
                    ["desc", tx("product.tab_desc")],
                    ...(showSpecTab ? [["spec", tx("product.tab_spec")] as const] : []),
                    ...(showFaqTab && product.faqs.length ? [["faq", tx("product.tab_faq")] as const] : []),
                  ] as const
                ).map(([id, label]) => (
                  <button key={id} type="button" role="tab" aria-selected={tab === id} className={tab === id ? "is-active" : ""} onClick={() => setTab(id)}>
                    {label}
                  </button>
                ))}
                <a href="#sfc-reviews">{tx("product.tab_reviews")}</a>
              </div>
            </div>
            <div className="sfc-tabs__body">
              {tab === "spec" ? (
                <dl className="sfc-spec">
                  {attrs.map((a) => (
                    <div key={a.label}>
                      <dt>{a.label}</dt>
                      <dd>{a.value}</dd>
                    </div>
                  ))}
                  {product.variants.map((item) => (
                    <div key={item.id}>
                      <dt>{item.name}</dt>
                      <dd>{item.inStock ? "موجود" : "ناموجود"}</dd>
                    </div>
                  ))}
                </dl>
              ) : tab === "faq" ? (
                product.faqs.length ? (
                  <div className="sfc-faq">
                    {product.faqs.map((row) => (
                      <details key={row.question}>
                        <summary>{row.question}</summary>
                        <p>{row.answer}</p>
                      </details>
                    ))}
                  </div>
                ) : (
                  <p className="sfc-empty-note">{tx("product.faq_empty")}</p>
                )
              ) : (
                <div className="sfc-prose">
                  <h2>{tx("product.reviews_title")}</h2>
                  <div
                    className="sfc-prose__body"
                    dangerouslySetInnerHTML={{ __html: sanitizeBuilderHtml(product.description || "") }}
                  />
                </div>
              )}
            </div>
          </div>
          {/* parisma product-reviews__wrapper: score sidebar + list + submit, under the tabs. */}
          <section id="sfc-reviews" className="sfc-pdp__reviews">
            <ProductReviewsPanel
              slug={product.slug}
              options={{
                title: "امتیاز و دیدگاه کاربران",
                intro: "",
                showAverage: showRating,
                allowSubmit: !editing,
                submitLabel: "ثبت دیدگاه",
                emptyText: "هنوز دیدگاهی ثبت نشده است.",
                limit: 0,
                editing,
              }}
            />
          </section>
          <div id="sfc-price-chart">
            <ProductPriceHistory slug={product.slug} />
          </div>
        </div>

        <aside className="sfc-pdp__buy">
          <div className="sfc-buy">
            {tx("product.guarantee_text") ? (
              <div className="sfc-buy__row sfc-buy__row--ok">
                <IconShield size={18} />
                <span>{tx("product.guarantee_text")}</span>
              </div>
            ) : null}
            <div className="sfc-buy__row">
              <span className={`sfc-dot ${product.inStock ? "is-ok" : "is-out"}`} aria-hidden="true" />
              <span>{product.inStock ? tx("product.in_stock") : tx("product.out_of_stock")}</span>
            </div>
            {typeof stock === "number" ? (
              <div className="sfc-buy__split">
                <span>
                  باقی مانده: <b>{digits(stock)}</b>
                </span>
              </div>
            ) : null}
            {showInstallmentBox && product.installments.length ? (
              <div className="sfc-buy__installments">
                {product.installments.slice(0, 2).map((plan) => (
                  <span key={plan.months}>
                    {digits(plan.months)} قسط ماهانه <ClassicAmount value={plan.monthly} />
                  </span>
                ))}
              </div>
            ) : null}
            {installmentBox ? (
              <InstallmentBox
                options={installmentBox}
                amount={price * qty}
                disabled={editing || blocked}
                onAdd={() => {
                  if (editing || blocked || !product) return
                  if (product.variants.length > 0 && !variant) {
                    add()
                    return
                  }
                  void addShopItem(product, qty, variant?.id ?? null).then((result) => {
                    if (result !== "error") router.push("/cart?mode=installment")
                    else add()
                  })
                }}
              />
            ) : (
              <InstallmentBadges productId={product.id} amountMinor={price} />
            )}
            <Stepper qty={qty} max={maxQty} onChange={setQty} />
            <button type="button" className="sfc-btn sfc-btn--block sfc-btn--lg" disabled={editing || blocked} onClick={add}>
              {blocked ? tx("product.out_of_stock") : tx("product.add_to_cart")}
            </button>
            <CartAddedModal
              open={atcOpen}
              item={atcItem}
              error={atcError}
              onClose={() => setAtcOpen(false)}
            />
            <div className="sfc-buy__price">
              {off > 0 ? (
                <div className="sfc-buy__old">
                  <del>{digits(compare ?? 0)}</del>
                  <span className="sfc-price__off">{digits(off)}٪</span>
                </div>
              ) : null}
              <ClassicAmount value={price} className="sfc-buy__now" />
            </div>
            {product.cashPrice && product.cashPrice !== price ? (
              <p className="sfc-buy__cash">
                قیمت نقدی: <ClassicAmount value={product.cashPrice} />
              </p>
            ) : null}
          </div>
        </aside>
      </div>



      {Array.isArray(commerce.features) && commerce.features.length ? (
        <div className="sfc-container sfc-pdp__features">
          {commerce.features.map((f, i) => (
            <div key={i} className="sfc-pdp__feature">
              <strong>{String(f.title ?? "")}</strong>
              <span>{String(f.text ?? "")}</span>
            </div>
          ))}
        </div>
      ) : null}
      {showShipping && commerce.shipping_text ? (
        <div className="sfc-container sfc-pdp__shipping-note">
          <p>{commerce.shipping_text}</p>
        </div>
      ) : null}
      {showInstallmentBox && (commerce.installment_title || commerce.installment_text) ? (
        <div className="sfc-container sfc-pdp__installment-box">
          {commerce.installment_image ? (
            // eslint-disable-next-line @next/next/no-img-element
            <OptImg src={commerce.installment_image} alt="" className="sfc-pdp__installment-img" loading="lazy" />
          ) : null}
          {commerce.installment_title ? <strong>{commerce.installment_title}</strong> : null}
          {commerce.installment_text ? <p>{commerce.installment_text}</p> : null}
          {commerce.installment_link ? (
            <a href={commerce.installment_link}>{tx("product.installment_guide")}</a>
          ) : null}
        </div>
      ) : null}
      {showStickyMobile || showStickyDesktop ? (
        <div
          className={[
            "sf-sticky-cta sfc-sticky-cta",
            showStickyMobile ? "sfc-sticky-cta--mobile" : "",
            showStickyDesktop ? "sfc-sticky-cta--desktop" : "",
            stickySide === "left" ? "sfc-sticky-cta--side-left" : "",
            stickySide === "right" ? "sfc-sticky-cta--side-right" : "sfc-sticky-cta--side-bottom",
          ]
            .filter(Boolean)
            .join(" ")}
        >
          {off > 0 ? <del className="sfc-price__old">{digits(compare ?? 0)}</del> : null}
          <ClassicAmount value={price} className="sfc-buy__now" />
          <button type="button" disabled={editing || blocked} onClick={add} className="sfc-btn">
            {tx("product.add_to_cart")}
          </button>
        </div>
      ) : null}

      {lightbox && lightboxEnabled && activeImage ? (
        <div
          className="sfc-lightbox"
          role="dialog"
          aria-modal="true"
          aria-label="گالری محصول"
          onClick={() => setLightbox(false)}
        >
          <button type="button" className="sfc-lightbox__close" aria-label="بستن" onClick={() => setLightbox(false)}>
            <IconClose size={22} />
          </button>
          <div className="sfc-lightbox__stage" onClick={(event) => event.stopPropagation()}>
            <OptImg loading="lazy" decoding="async" {...optImg(activeImage)} alt={product.name} />
            {gallery.length > 1 ? (
              <div className="sfc-lightbox__thumbs">
                {gallery.map((src, index) => (
                  <button
                    key={src + index}
                    type="button"
                    className={index === image ? "is-active" : ""}
                    onClick={() => setImage(index)}
                    aria-label={`تصویر ${digits(index + 1)}`}
                  >
                    <OptImg loading="lazy" decoding="async" {...optImg(src)} alt="" />
                  </button>
                ))}
              </div>
            ) : null}
          </div>
        </div>
      ) : null}
    </div>
  )
}
