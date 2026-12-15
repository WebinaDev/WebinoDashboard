"use client"

import Link from "next/link"
import { useEffect, useMemo, useState } from "react"

import type { ShopProduct, ShopProductType, ShopVariant } from "@/builder/catalog"
import { resolveProductState, toneClass } from "@/builder/catalog"
import { useBuilderMoney } from "@/builder/money"
import { Img } from "@/builder/render/img"
import { addShopItem } from "@/builder/storefront/actions"
import { CartAddedModal, type CartAddedPayload } from "@/builder/storefront/cart-added-modal"
import { useProductSeed } from "@/builder/storefront/product-seed"
import { quietApi } from "@/builder/storefront/session"
import { useCatalog } from "@/builder/storefront/use-catalog"
import { ClassicProductRail } from "../home/product-card"
import { useVariantSelection, variantAxes } from "@/builder/storefront/variant-picker"

import { useShopClassicSettings } from "../../lib/settings-client"
import { IconBag, IconChevronLeft, IconClock, IconClose, IconHeart, IconPhone, IconShield, IconStar, IconTruck } from "../header/icons"

/* «کلاسیک» product page (P7).
 *
 * Reference `product-main-content`: breadcrumb bar → two-column layout (gallery |
 * title + rating + price + buy box) → services strip → tabs (نقد و بررسی /
 * توضیحات تکمیلی / امتیاز و دیدگاه کاربران / پرسش‌ها) → related carousel →
 * recently viewed → sticky mobile bar.
 *
 * All six reference states are handled from data: simple, variable, external,
 * unavailable, call-for-price and free. */

function fa(value: number | string): string {
  return String(value).replace(/\d/g, (d) => "۰۱۲۳۴۵۶۷۸۹"[Number(d)])
}

const TYPE_LABELS: Record<ShopProductType, string> = {
  simple: "کالای اصل",
  variable: "چند گزینه‌ای",
  external: "خرید از فروشنده",
  unavailable: "ناموجود",
  call: "تماس بگیرید",
  free: "رایگان",
}

/**
 * State comes from the backend (`product_state`); `variantAxes` is folded in for
 * payloads that only expose variant rows. Note the previous version treated a
 * zero price as "free" and a missing state as "simple" — both guesses. A missing
 * state is now «call», never an invented free/priced claim.
 */
function productTypeOf(product: ShopProduct): ShopProductType {
  if (product.productType) return product.productType
  if (product.variants.length > 1 || variantAxes(product.variants).length > 0) return "variable"
  return resolveProductState(product)
}

/* --------------------------------------------------------------- buy box */

function Stepper({ value, max, onChange }: { value: number; max?: number; onChange: (next: number) => void }) {
  return (
    <div className="sc-pdp__stepper" role="group" aria-label="تعداد">
      <button type="button" aria-label="افزایش" onClick={() => onChange(Math.min(max ?? 99, value + 1))}>
        +
      </button>
      <span aria-live="polite">{fa(value)}</span>
      <button type="button" aria-label="کاهش" disabled={value <= 1} onClick={() => onChange(Math.max(1, value - 1))}>
        −
      </button>
    </div>
  )
}

/** Reference price block: previous price + discount badge, then the final price. */
function PriceBlock({
  price,
  compare,
  free,
  call,
}: {
  price: number
  compare?: number
  free?: boolean
  call?: boolean
}) {
  const money = useBuilderMoney()
  if (free) {
    // No struck-through "0": a free product has no previous price to show, and
    // printing a fake zero reads as a discount the merchant never offered.
    return (
      <div className="sc-pdp__price sc-pdp__price--free">
        <strong>رایگان!</strong>
      </div>
    )
  }
  if (call) {
    return (
      <div className="sc-pdp__price sc-pdp__price--call">
        <span className="sc-pdp__price-label">آخرین قیمت</span>
        <strong>تماس بگیرید</strong>
      </div>
    )
  }
  const off = compare && compare > price ? Math.round(((compare - price) / compare) * 100) : 0
  return (
    <div className="sc-pdp__price">
      {off > 0 ? (
        <span className="sc-pdp__price-top">
          <s className="sc-pdp__price-old">{money.text(compare!)}</s>
          <b className="sc-pdp__off">{fa(off)}٪</b>
        </span>
      ) : null}
      <strong className="sc-pdp__price-now">{money.text(price)}</strong>
    </div>
  )
}

/* ---------------------------------------------------------------- gallery */

function Gallery({
  product,
  thumbsLayout,
}: {
  product: ShopProduct
  thumbsLayout: "side" | "bottom"
}) {
  const shots = product.images.length ? product.images : product.image ? [product.image] : []
  const [active, setActive] = useState(0)
  const [zoom, setZoom] = useState(false)
  const current = shots[active] ?? null
  return (
    <div className={`sc-pdp__gallery sc-pdp__gallery--${thumbsLayout}`}>
      <div className="sc-pdp__stage">
        <button
          type="button"
          className={`sc-pdp__stage-btn${zoom ? " is-zoom" : ""}`}
          onClick={() => current && setZoom((v) => !v)}
          aria-label={zoom ? "بستن بزرگ‌نمایی" : "بزرگ‌نمایی تصویر"}
        >
          {current ? (
            <Img src={current} alt={product.name} priority />
          ) : (
            <span className={`sc-pdp__ph bg-gradient-to-br ${toneClass(product.tone)}`}>{product.brand?.slice(0, 2)}</span>
          )}
        </button>
      </div>
      {shots.length > 1 ? (
        <div className="sc-pdp__thumbs" role="tablist" aria-label="تصاویر محصول">
          {shots.map((src, index) => (
            <button
              key={src + index}
              type="button"
              role="tab"
              aria-selected={index === active}
              className={`sc-pdp__thumb${index === active ? " is-active" : ""}`}
              onClick={() => setActive(index)}
            >
              <Img src={src} alt={`${product.name} — تصویر ${fa(index + 1)}`} />
            </button>
          ))}
        </div>
      ) : null}
    </div>
  )
}

/* ------------------------------------------------------------ variant box */

function VariantBox({ product, onChange }: { product: ShopProduct; onChange: (variant: ShopVariant | null) => void }) {
  const selection = useVariantSelection(product.variants, onChange)
  const { axes, picked, variant, available, choose } = selection
  const money = useBuilderMoney()

  if (!product.variants.length) return null

  if (!axes.length) {
    return (
      <div className="sc-pdp__variants">
        <span className="sc-pdp__variants-label">مدل</span>
        <div className="sc-pdp__chips">
          {product.variants.map((item) => (
            <button
              key={item.id}
              type="button"
              aria-pressed={variant?.id === item.id}
              className={`sc-pdp__chip${variant?.id === item.id ? " is-active" : ""}`}
              disabled={!item.inStock}
              onClick={() => selection.setFlatId(item.id)}
            >
              {item.name}
            </button>
          ))}
        </div>
      </div>
    )
  }

  return (
    <div className="sc-pdp__variants">
      {axes.map((axis) => (
        <div key={axis.key} className="sc-pdp__variant-group">
          <span className="sc-pdp__variants-label">
            {axis.label}:<b>{picked[axis.key] || "انتخاب کنید"}</b>
          </span>
          <div className={axis.values.some((row) => row.swatch) ? "sc-pdp__swatches" : "sc-pdp__chips"}>
            {axis.values.map((row) => {
              const swatch = row.swatch
              const active = picked[axis.key] === row.value
              const disabled = !available(axis.key, row.value)
              if (swatch?.color || swatch?.image) {
                return (
                  <button
                    key={row.value}
                    type="button"
                    title={swatch.label || row.value}
                    aria-label={swatch.label || row.value}
                    aria-pressed={active}
                    disabled={disabled}
                    className={`sc-pdp__swatch${active ? " is-active" : ""}`}
                    style={{ background: swatch.image ? `center / cover no-repeat url(${JSON.stringify(swatch.image)})` : swatch.color ?? undefined }}
                    onClick={() => choose(axis.key, row.value)}
                  />
                )
              }
              return (
                <button
                  key={row.value}
                  type="button"
                  aria-pressed={active}
                  disabled={disabled}
                  className={`sc-pdp__chip${active ? " is-active" : ""}`}
                  onClick={() => choose(axis.key, row.value)}
                >
                  {row.value}
                </button>
              )
            })}
          </div>
        </div>
      ))}
      {variant ? (
        <p className="sc-pdp__variant-summary">
          {variant.inStock ? (
            <>
              موجودی این گزینه: <b>{variant.stock == null ? "نامشخص" : fa(variant.stock)}</b> عدد
            </>
          ) : (
            <b className="is-out">این ترکیب ناموجود است</b>
          )}
          <span className="sc-pdp__variant-price">{money.text(variant.price)}</span>
        </p>
      ) : null}
    </div>
  )
}

/* ------------------------------------------------------- stock alert form */

function NotifyForm({ slug, productName }: { slug: string; productName: string }) {
  const [email, setEmail] = useState("")
  const [phone, setPhone] = useState("")
  const [note, setNote] = useState("")
  const [sent, setSent] = useState(false)

  function submit(event: React.FormEvent) {
    event.preventDefault()
    const destination = email || phone
    void quietApi(`/api/v1/public/catalog/items/${encodeURIComponent(slug)}/stock-alerts`, {
      method: "POST",
      json: { alert_type: "back_in_stock", channel: email ? "email" : "sms", destination },
    }).then((res) => {
      if (res.ok) {
        setSent(true)
        setNote("به محض موجود شدن «" + productName + "» به شما اطلاع می‌دهیم.")
      } else {
        setNote("ثبت اطلاع‌رسانی انجام نشد؛ دوباره تلاش کنید.")
      }
    })
  }

  return (
    <form className="sc-pdp__notify" onSubmit={submit}>
      <p className="sc-pdp__notify-lead">این کالا فعلا موجود نیست اما می‌توانیم به محض موجود شدن، به شما خبر دهیم.</p>
      <strong className="sc-pdp__notify-title">اگر کالا موجود شد، چطور به شما اطلاع دهیم؟</strong>
      <label className="sc-pdp__notify-row">
        <span>ارسال ایمیل به</span>
        <input type="email" dir="ltr" placeholder="ایمیل شما" value={email} onChange={(e) => setEmail(e.target.value)} disabled={sent} />
      </label>
      <label className="sc-pdp__notify-row">
        <span>ارسال پیامک به</span>
        <input type="tel" dir="ltr" placeholder="تلفن همراه شما" value={phone} onChange={(e) => setPhone(e.target.value)} disabled={sent} />
      </label>
      <button type="submit" className="sc-btn" disabled={sent || (!email && !phone)}>
        {sent ? "ثبت شد" : "ثبت اطلاع‌رسانی"}
      </button>
      {note ? <p className="sc-pdp__notify-note">{note}</p> : null}
    </form>
  )
}

/* ------------------------------------------------------------------ tabs */

function Tabs({
  product,
  showSpec,
  showFaq,
  descriptionLimit = 0,
}: {
  product: ShopProduct
  showSpec: boolean
  showFaq: boolean
  /** Character count before the description is collapsed; 0 = never collapse. */
  descriptionLimit?: number
}) {
  const [tab, setTab] = useState<"desc" | "spec" | "reviews" | "faq">("desc")
  const [descOpen, setDescOpen] = useState(false)
  // The reference collapses a long description behind a «مشاهده بیشتر» control, and the
  // number of characters is a theme setting. Counting the rendered *text* rather than
  // the HTML is what makes the limit comparable to what the shopper sees; a limit of 0
  // means the merchant turned the clamp off.
  const descText = useMemo(() => String(product.description || "").replace(/<[^>]*>/g, " ").replace(/\s+/g, " ").trim(), [product.description])
  const descClamped = descriptionLimit > 0 && descText.length > descriptionLimit
  const descHtml = useMemo(() => {
    if (!descClamped || descOpen) return product.description
    // Truncate on the text and show it as text: slicing HTML mid-tag would emit
    // unbalanced markup, which is how a description used to break the whole panel.
    return `<p>${descText.slice(0, descriptionLimit).replace(/[<>&]/g, (c) => ({ "<": "&lt;", ">": "&gt;", "&": "&amp;" }[c] as string))}…</p>`
  }, [descClamped, descOpen, product.description, descText, descriptionLimit])
  const tabs = [
    { id: "desc" as const, label: "نقد و بررسی" },
    ...(showSpec ? [{ id: "spec" as const, label: "توضیحات تکمیلی" }] : []),
    { id: "reviews" as const, label: "امتیاز و دیدگاه کاربران" },
    ...(showFaq ? [{ id: "faq" as const, label: "پرسش‌ها" }] : []),
  ]
  return (
    <div className="sc-pdp__tabs">
      <div className="sc-pdp__tablist" role="tablist">
        {tabs.map((item) => (
          <button
            key={item.id}
            type="button"
            role="tab"
            aria-selected={tab === item.id}
            className={tab === item.id ? "is-active" : ""}
            onClick={() => setTab(item.id)}
          >
            {item.label}
          </button>
        ))}
      </div>
      <div className="sc-pdp__panel" role="tabpanel">
        {tab === "desc" ? (
          product.description ? (
            <>
              <div className="sc-pdp__rich" dangerouslySetInnerHTML={{ __html: descHtml }} />
              {descClamped ? (
                <button
                  type="button"
                  className="sc-pdp__readmore"
                  aria-expanded={descOpen}
                  onClick={() => setDescOpen((v) => !v)}
                >
                  {descOpen ? "بستن" : "مشاهده بیشتر"}
                </button>
              ) : null}
            </>
          ) : (
            <p className="sc-pdp__empty-note">توضیحی برای این کالا ثبت نشده است.</p>
          )
        ) : null}
        {tab === "spec" ? (
          product.attributes?.length ? (
            <table className="sc-pdp__spec">
              <tbody>
                {product.attributes.map((row) => (
                  <tr key={`${row.label}-${row.value}`}>
                    <th scope="row">{row.label}</th>
                    <td>{row.value}</td>
                  </tr>
                ))}
              </tbody>
            </table>
          ) : (
            <p className="sc-pdp__empty-note">مشخصاتی ثبت نشده است.</p>
          )
        ) : null}
        {tab === "reviews" ? <div id="sc-pdp-reviews" className="sc-pdp__reviews-slot" /> : null}
        {tab === "faq" ? (
          product.faqs.length ? (
            <ul className="sc-pdp__faq">
              {product.faqs.map((item) => (
                <li key={item.question}>
                  <details>
                    <summary>{item.question}</summary>
                    <p>{item.answer}</p>
                  </details>
                </li>
              ))}
            </ul>
          ) : (
            <p className="sc-pdp__empty-note">پرسشی ثبت نشده است.</p>
          )
        ) : null}
      </div>
    </div>
  )
}

/* ------------------------------------------------------------ price chart */

type PricePoint = { price_minor?: number; sale_price_minor?: number | null; recorded_at?: string }

/**
 * Price history sparkline (setting `commerce.pdp_price_chart`).
 *
 * Reads `/catalog/items/:slug/price-history`, which returns up to 90 real rows. With
 * fewer than two points there is no line to draw and nothing honest to say about the
 * trend, so the block stays hidden rather than showing a flat line — a one-point chart
 * reads as "the price never changed", which is a claim the data does not support.
 */
function PriceChart({ slug }: { slug: string }) {
  const [points, setPoints] = useState<PricePoint[] | null>(null)

  useEffect(() => {
    let alive = true
    void quietApi<{ data?: { points?: PricePoint[] } }>(`/api/v1/public/catalog/items/${encodeURIComponent(slug)}/price-history`).then((res) => {
      if (!alive) return
      // `QuietResult` is a union: the payload only exists when `ok` is true. Reading
      // `.data` first is a type error and, worse, would treat a failed request as an
      // empty history — the chart would then be hidden for a network error rather than
      // for having no data, which is the difference between "unknown" and "none".
      const rows = res.ok ? res.data?.data?.points : null
      setPoints(Array.isArray(rows) ? rows : [])
    })
    return () => {
      alive = false
    }
  }, [slug])

  if (!points || points.length < 2) return null

  const values = points
    .map((row) => Number(row.sale_price_minor ?? row.price_minor ?? 0))
    .filter((n) => n > 0)
    .reverse() // the API returns newest first; a chart reads left to right in time
  if (values.length < 2) return null

  const min = Math.min(...values)
  const max = Math.max(...values)
  const span = max - min || 1
  const width = 240
  const height = 56
  const path = values
    .map((v, i) => {
      const x = (i / (values.length - 1)) * width
      const y = height - ((v - min) / span) * (height - 4) - 2
      return `${i === 0 ? "M" : "L"}${x.toFixed(1)},${y.toFixed(1)}`
    })
    .join(" ")

  const dropped = values[values.length - 1] < values[0]

  return (
    <div className="sc-pdp__chart" role="img" aria-label={`نمودار تغییر قیمت در ${values.length} نقطه`}>
      <span className="sc-pdp__chart-title">روند قیمت</span>
      <svg viewBox={`0 0 ${width} ${height}`} width="100%" height={height} preserveAspectRatio="none" aria-hidden="true">
        <path d={path} fill="none" stroke={dropped ? "#1f9d55" : "#e0574f"} strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" />
      </svg>
      <span className="sc-pdp__chart-note">{dropped ? "کاهش نسبت به اولین ثبت" : "افزایش نسبت به اولین ثبت"}</span>
    </div>
  )
}

/* ------------------------------------------------------------------- page */

export function ClassicProductPage({ slug }: { slug?: string }) {
  const seeded = useProductSeed(slug)
  const catalog = useCatalog(12)
  const settings = useShopClassicSettings()
  const commerce = settings.commerce ?? {}
  const money = useBuilderMoney()

  const fromCatalog = useMemo(
    () => (slug ? catalog.products.find((item) => item.slug === slug) ?? null : null),
    [catalog.products, slug],
  )
  const product = seeded ?? fromCatalog

  const [qty, setQty] = useState(1)
  const [variant, setVariant] = useState<ShopVariant | null>(null)
  const [liked, setLiked] = useState(false)
  const [added, setAdded] = useState<CartAddedPayload | null>(null)
  const [error, setError] = useState<string | null>(null)
  const [busy, setBusy] = useState(false)

  if (!product) {
    return <p className="sc-container sc-pdp__missing">محصول مورد نظر پیدا نشد.</p>
  }

  const type = productTypeOf(product)
  // Every flag reads the resolved state. Do *not* add `|| product.price <= 0`
  // here: that made a call-for-price row (price withheld, therefore 0 in the
  // payload) render as «رایگان!» — a free claim the merchant never made.
  const free = type === "free"
  const call = type === "call"
  const external = type === "external"
  const unavailable = type === "unavailable"
  const price = variant?.price || product.price
  const compare = variant ? variant.compare : product.compare
  const stockLeft = variant ? variant.stock : product.stock
  const thumbsLayout: "side" | "bottom" = commerce.pdp_gallery_thumbs_layout === "bottom" ? "bottom" : "side"
  const description = product.description || product.shortDescription || ""

  // Related block. Three settings decide what it says:
  //   pdp_upsell_carousel — show the row at all (the reference always showed one)
  //   pdp_sold_out_related — on an unavailable product, offer what *is* buyable instead
  //                          of dead links, which is why the reference allows it
  // The rows come from the same catalog the page already fetched, so no extra request.
  const related = catalog.products.filter((item) => item.slug !== product.slug)
  const relatedRows = unavailable && !commerce.pdp_sold_out_related ? [] : related
  const relatedTitle = unavailable ? "محصولات موجود" : "محصولات مرتبط"

  // Both ends of the shipping window are settings; printing only the max hid the fact
  // that an order can arrive sooner, and printing the same number twice
  // («۲ تا ۲ روز») reads like a bug. One number when the window has no width.
  function shippingText(): string {
    const min = Math.max(0, Number(commerce.pdp_shipping_min_days ?? 0) || 0)
    const max = Math.max(0, Number(commerce.pdp_shipping_max_days ?? 4) || 0)
    if (min > 0 && max > 0 && min !== max) return `ارسال بین ${fa(min)} تا ${fa(max)} روز آینده`
    if (max > 0) return `ارسال تا ${fa(max)} روز آینده`
    return "ارسال به سراسر کشور"
  }

  async function addToCart() {
    if (!product || busy) return
    setBusy(true)
    setError(null)
    const result = await addShopItem(product, qty, variant?.id ?? null)
    setBusy(false)
    if (result === "error") {
      setError("افزودن به سبد انجام نشد؛ دوباره تلاش کنید.")
      return
    }
    setAdded({
      name: product.name,
      image: variant?.image || product.image || null,
      priceLabel: money.text(price * qty),
      quantity: qty,
    })
  }

  const buyButton = (compact = false) => {
    if (external) {
      return (
        <a className="sc-pdp__cta" href={product.externalUrl || "#"} rel="nofollow noopener" target="_blank">
          {product.externalLabel || "خرید از فروشنده"}
        </a>
      )
    }
    if (call) {
      const phone = product.callNumber || settings.footer?.support_phone || ""
      return (
        <a className="sc-pdp__cta" href={phone ? `tel:${phone}` : "#"} dir="ltr">
          <IconPhone size={17} />
          {compact ? "تماس" : "تماس بگیرید"}
        </a>
      )
    }
    if (unavailable) {
      return <span className="sc-pdp__cta is-disabled">{compact ? "ناموجود" : "ناموجود"}</span>
    }
    return (
      <button type="button" className="sc-pdp__cta" onClick={addToCart} disabled={busy}>
        <IconBag size={17} />
        {busy ? "در حال افزودن…" : compact ? "افزودن" : "افزودن به سبد خرید"}
      </button>
    )
  }

  return (
    <div className="sc-pdp">
      {/* breadcrumb bar */}
      <div className="sc-abar">
        <div className="sc-container sc-abar__inner">
          <nav className="sc-abar__crumbs" aria-label="مسیر راهنما">
            <span className="sc-abar__crumb">
              <Link href="/">خانه</Link>
            </span>
            <span className="sc-abar__crumb">
              <IconChevronLeft size={10} className="sc-abar__sep" />
              <Link href="/shop">فروشگاه</Link>
            </span>
            {product.categorySlug ? (
              <span className="sc-abar__crumb">
                <IconChevronLeft size={10} className="sc-abar__sep" />
                <Link href={`/shop?category=${encodeURIComponent(product.categorySlug)}`}>{product.category}</Link>
              </span>
            ) : null}
            <span className="sc-abar__crumb">
              <IconChevronLeft size={10} className="sc-abar__sep" />
              <span aria-current="page">{product.name}</span>
            </span>
          </nav>
          {product.sku ? <span className="sc-abar__count">کد کالا: {product.sku}</span> : null}
        </div>
      </div>

      <div className="sc-container sc-pdp__grid">
        {/* -------------------------------------------------------- gallery */}
        <div className="sc-pdp__media">
          <Gallery product={product} thumbsLayout={thumbsLayout} />
        </div>

        {/* --------------------------------------------------------- info */}
        <div className="sc-pdp__info">
          <div className="sc-pdp__labels">
            <span className="sc-pdp__label">{TYPE_LABELS[type]}</span>
            {product.isNew ? <span className="sc-pdp__label sc-pdp__label--new">جدید</span> : null}
            {/* The reference shows a «پرفروش»/«محبوب» ribbon on busy products; the
                setting is a switch, so it is shown only when the merchant turned it on
                AND this product is actually the hottest one in view — a ribbon on every
                product would be decoration, not information. */}
            {commerce.pdp_marketing_busy && product.isFeatured ? (
              <span className="sc-pdp__label sc-pdp__label--hot">پرفروش</span>
            ) : null}
          </div>

          <h1 className="sc-pdp__title">{product.name}</h1>
          {product.englishName ? (
            <p className="sc-pdp__en" dir="ltr">
              {product.englishName}
            </p>
          ) : null}

          <div className="sc-pdp__meta">
            {product.rating ? (
              <a href="#sc-pdp-reviews" className="sc-pdp__rating">
                <IconStar size={15} filled />
                <span>{fa(product.rating.toFixed(1))}</span>
              </a>
            ) : null}
            {product.brand ? (
              <Link href={product.brandSlug ? `/shop?brand=${encodeURIComponent(product.brandSlug)}` : "/shop"} className="sc-pdp__brand">
                برند: {product.brand}
              </Link>
            ) : null}
            <button type="button" className={`sc-pdp__like${liked ? " is-on" : ""}`} onClick={() => setLiked((v) => !v)}>
              <IconHeart size={16} filled={liked} />
              {liked ? "در علاقه‌مندی‌ها" : "افزودن به علاقه‌مندی"}
            </button>
          </div>

          {description ? (
            <div className="sc-pdp__dshort">
              <p>{product.shortDescription || description.replace(/<[^>]+>/g, " ").slice(0, 220)}</p>
              <a href="#sc-pdp-tabs" className="sc-pdp__more">
                بیشتر بخوانید
              </a>
            </div>
          ) : null}

          {type === "variable" ? <VariantBox product={product} onChange={setVariant} /> : null}

          {/* buy box */}
          <div className="sc-pdp__buy">
            <div className="sc-pdp__buy-price">
              <PriceBlock price={price} compare={compare} free={free} call={call} />
              {stockLeft != null && !unavailable ? (
                <span className="sc-pdp__stock">
                  <IconClock size={14} />
                  {fa(stockLeft)} عدد در انبار
                </span>
              ) : null}
            </div>

            {unavailable ? (
              <NotifyForm slug={product.slug} productName={product.name} />
            ) : (
              <div className="sc-pdp__buy-actions">
                {!free && !call && !external ? <Stepper value={qty} max={stockLeft ?? undefined} onChange={setQty} /> : null}
                {buyButton()}
              </div>
            )}

            {error ? <p className="sc-pdp__error">{error}</p> : null}

            <ul className="sc-pdp__assurances">
              <li>
                <IconShield size={15} />
                {commerce.pdp_warranty_text || "7 روز ضمانت بازگشت بی قید و شرط"}
              </li>
              <li>
                <IconTruck size={15} />
                {commerce.shipping_text || shippingText()}
              </li>
            </ul>

            {commerce.pdp_notice_content ? <p className="sc-pdp__notice">{commerce.pdp_notice_content}</p> : null}
            {commerce.pdp_price_chart && product.slug ? <PriceChart slug={product.slug} /> : null}
          </div>

          {/* installment box (reference `installment-purchase`) */}
          {commerce.installment_enabled !== false && !free && !call ? (
            <div className="sc-pdp__installment">
              <span className="sc-pdp__installment-title">{commerce.pdp_partpay_title || "خرید قسطی"}</span>
              <p>{commerce.pdp_partpay_text || "این کالا را می‌توانید با اقساط ماهانه خریداری کنید."}</p>
              {commerce.pdp_partpay_image ? (
                // eslint-disable-next-line @next/next/no-img-element -- merchant-supplied, any host
                <img className="sc-pdp__installment-art" src={commerce.pdp_partpay_image} alt={commerce.pdp_partpay_title || "خرید قسطی"} loading="lazy" />
              ) : null}
              {commerce.pdp_partpay_link ? (
                <a href={commerce.pdp_partpay_link} rel="nofollow noopener" target="_blank">
                  جزئیات خرید قسطی
                </a>
              ) : null}
            </div>
          ) : null}
        </div>
      </div>

      {/* tabs */}
      <div className="sc-container" id="sc-pdp-tabs">
        <Tabs
          product={product}
          showSpec={commerce.product_spec_tab !== false}
          showFaq={commerce.product_faq_tab !== false}
          descriptionLimit={Math.max(0, Number(commerce.pdp_description_limit ?? 0) || 0)}
        />
      </div>

      {commerce.pdp_upsell_carousel !== false && relatedRows.length ? (
        <div className="sc-container">
          <ClassicProductRail title={relatedTitle} products={relatedRows.slice(0, 10)} />
        </div>
      ) : null}

      {/* sticky mobile bar */}
      {!unavailable ? (
        <div className="sc-pdp__sticky">
          <span className="sc-pdp__sticky-price">{money.text(price * qty)}</span>
          {buyButton(true)}
        </div>
      ) : null}

      <CartAddedModal open={Boolean(added)} item={added} onClose={() => setAdded(null)} />
    </div>
  )
}
