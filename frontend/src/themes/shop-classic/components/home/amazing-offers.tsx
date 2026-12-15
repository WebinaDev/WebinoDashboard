"use client"

import Link from "next/link"
import { useCallback, useEffect, useMemo, useState } from "react"

import { BuilderPrice } from "@/builder/money"
import { Img } from "@/builder/render/img"
import type { ShopProduct } from "@/builder/catalog"
import { useCatalog } from "@/builder/storefront/use-catalog"

import { IconChevronLeft, IconClose, IconPercent } from "../header/icons"

/* --------------------------------------------------------------- helpers */

export type AmazingLayout = "banner" | "simple" | "slider"

function parseCsv(value: string): string[] {
  return value
    .split(/[,\n]/)
    .map((s) => s.trim())
    .filter(Boolean)
}

function useCountdown(endInput?: string) {
  const end = useMemo(() => {
    if (endInput) {
      const parsed = Date.parse(endInput)
      if (Number.isFinite(parsed)) return parsed
    }
    const midnight = new Date()
    midnight.setHours(23, 59, 59, 0)
    return midnight.getTime()
  }, [endInput])
  const [now, setNow] = useState<number | null>(null)
  useEffect(() => {
    const id = window.setInterval(() => setNow(Date.now()), 1000)
    return () => window.clearInterval(id)
  }, [])
  const diff = Math.max(0, end - (now ?? end))
  return {
    expired: now != null && diff <= 0,
    days: Math.floor(diff / 86400000),
    hours: Math.floor((diff % 86400000) / 3600000),
    minutes: Math.floor((diff % 3600000) / 60000),
    seconds: Math.floor((diff % 60000) / 1000),
  }
}

function Timer({ endInput, large = false }: { endInput?: string; large?: boolean }) {
  const t = useCountdown(endInput)
  if (t.expired) return null
  const cells = t.days > 0 ? [t.days, t.hours, t.minutes, t.seconds] : [t.hours, t.minutes, t.seconds]
  return (
    <span className={`sc-timer ${large ? "sc-timer--lg" : ""}`} dir="ltr" aria-live="off" aria-label="زمان باقی‌مانده">
      {cells.map((value, i) => (
        <span key={i}>
          {i > 0 ? <i>:</i> : null}
          <b>{String(value).padStart(2, "0")}</b>
        </span>
      ))}
    </span>
  )
}

/* ----------------------------------------------------------- product card */

export function AmazingCard({ product, onOpen }: { product: ShopProduct; onOpen?: (p: ShopProduct) => void }) {
  const off = product.compare && product.compare > product.price
    ? Math.round(((product.compare - product.price) / product.compare) * 100)
    : 0
  return (
    <div className="sc-amazing-card">
      <button type="button" className="sc-amazing-card__media" onClick={() => onOpen?.(product)} aria-label={product.name}>
        {product.image ? <Img src={product.image} alt={product.name} loading="lazy" /> : <span>{product.name.slice(0, 1)}</span>}
        {off > 0 ? <b className="sc-amazing-card__off">{off.toLocaleString("fa-IR")}٪</b> : null}
      </button>
      <Link href={`/product/${product.slug}`} className="sc-amazing-card__name">
        {product.name}
      </Link>
      <BuilderPrice amount={product.price} original={product.compare} />
    </div>
  )
}

/* --------------------------------------------------------------- popup */

function ProductPopup({ product, onClose }: { product: ShopProduct | null; onClose: () => void }) {
  useEffect(() => {
    if (!product) return
    const onKey = (e: KeyboardEvent) => {
      if (e.key === "Escape") onClose()
    }
    document.addEventListener("keydown", onKey)
    return () => document.removeEventListener("keydown", onKey)
  }, [onClose, product])

  if (!product) return null
  const gallery = product.images?.length ? product.images : product.image ? [product.image] : []
  return (
    <div className="sc-pop" role="dialog" aria-modal="true" aria-label={product.name}>
      <button type="button" className="sc-pop__scrim" aria-label="بستن" onClick={onClose} />
      <div className="sc-pop__panel">
        <button type="button" className="sc-pop__close" aria-label="بستن" onClick={onClose}>
          <IconClose size={18} />
        </button>
        <div className="sc-pop__gallery">
          {gallery.length ? (
            gallery.slice(0, 4).map((src) => (
              <span key={src} className="sc-pop__thumb">
                <Img src={src} alt="" loading="lazy" />
              </span>
            ))
          ) : (
            <span className="sc-pop__thumb sc-pop__thumb--empty">{product.name.slice(0, 1)}</span>
          )}
        </div>
        <div className="sc-pop__body">
          <strong className="sc-pop__brand">{product.brand}</strong>
          <h3>{product.name}</h3>
          {product.rating ? <span className="sc-pop__rating">{product.rating.toLocaleString("fa-IR")} از ۵</span> : null}
          <BuilderPrice amount={product.price} original={product.compare} />
          <p className="sc-pop__stock">{product.inStock === false ? "ناموجود" : "موجود در انبار"}</p>
          <div className="sc-pop__actions">
            <Link href={`/product/${product.slug}`} className="sc-btn">
              مشاهده محصول
            </Link>
            <Link href={`/product/${product.slug}#buy`} className="sc-btn sc-btn--ghost">
              افزودن به سبد
            </Link>
          </div>
        </div>
      </div>
    </div>
  )
}

/* --------------------------------------------------------------- widget */

export function AmazingOffers({
  title = "پیشنهادهای شگفت‌انگیز",
  // Empty by default: a "up to 50% off" claim is a fact about one store's stock.
  // When unset, the banner shows the real maximum discount found in `list`.
  slogan = "",
  bannerImage = "",
  bannerMobileImage = "",
  bannerHref = "/amazing-offers",
  bannerAlt = "",
  layout = "simple",
  source = "sale",
  categories = "",
  brands = "",
  productsCsv = "",
  exclude = "",
  count = 8,
  sort = "newest",
  timerEnd = "",
  ctaLabel = "مشاهده همه",
  showTimer = true,
}: {
  title?: string
  slogan?: string
  bannerImage?: string
  bannerMobileImage?: string
  bannerHref?: string
  bannerAlt?: string
  layout?: AmazingLayout
  source?: "sale" | "category" | "brand" | "products"
  categories?: string
  brands?: string
  productsCsv?: string
  exclude?: string
  count?: number
  sort?: "newest" | "price" | "price_desc" | "discount"
  timerEnd?: string
  ctaLabel?: string
  showTimer?: boolean
}) {
  const catalog = useCatalog(Math.max(24, count))
  const [popup, setPopup] = useState<ShopProduct | null>(null)

  const list = useMemo(() => {
    const wanted = parseCsv(productsCsv)
    const cats = parseCsv(categories)
    const brandsWanted = parseCsv(brands)
    const skip = new Set(parseCsv(exclude))
    let rows = catalog.products.filter((p) => !skip.has(p.slug) && !skip.has(p.name))
    if (wanted.length) rows = rows.filter((p) => wanted.includes(p.slug))
    if (cats.length) rows = rows.filter((p) => (p.categorySlug ?? p.category ?? "") && cats.includes(p.categorySlug ?? p.category ?? ""))
    if (brandsWanted.length) rows = rows.filter((p) => (p.brandSlug ?? p.brand ?? "") && brandsWanted.includes(p.brandSlug ?? p.brand ?? ""))
    if (source === "sale") rows = rows.filter((p) => p.compare && p.compare > p.price)
    const discount = (p: ShopProduct) => (p.compare && p.compare > p.price ? (p.compare - p.price) / p.compare : 0)
    if (sort === "price") rows.sort((a, b) => a.price - b.price)
    else if (sort === "price_desc") rows.sort((a, b) => b.price - a.price)
    else if (sort === "discount") rows.sort((a, b) => discount(b) - discount(a))
    return rows.slice(0, Math.max(1, count))
  }, [brands, categories, catalog.products, count, exclude, productsCsv, sort, source])

  const hasBanner = Boolean(bannerImage || bannerMobileImage || bannerHref)

  // Real maximum discount across the products actually shown, so the banner never
  // advertises a percentage the storefront cannot back up.
  const maxOff = useMemo(
    () =>
      list.reduce((best, p) => {
        const off = p.compare && p.compare > p.price ? Math.round(((p.compare - p.price) / p.compare) * 100) : 0
        return Math.max(best, off)
      }, 0),
    [list],
  )
  const effectiveSlogan = slogan.trim() || (maxOff > 0 ? `تا ${maxOff.toLocaleString("fa-IR")}٪ تخفیف` : "")

  if (!list.length && !(layout === "banner" && hasBanner)) return null

  const head = (extra?: React.ReactNode) => (
    <div className="sc-amazing__head">
      <strong className="sc-amazing__title">
        <IconPercent size={16} />
        {title}
      </strong>
      {extra}
      {ctaLabel ? (
        <Link href={bannerHref || "/amazing-offers"} className="sc-amazing__all">
          {ctaLabel}
          <IconChevronLeft size={14} />
        </Link>
      ) : null}
    </div>
  )

  if (layout === "banner") {
    return (
      <section className="sc-amazing sc-amazing--banner" aria-label={title}>
        <div className="sc-amazing__banner">
          <div className="sc-amazing__pitch">
            <strong className="sc-amazing__slogan">{effectiveSlogan}</strong>
            {title ? <span className="sc-amazing__banner-title">{title}</span> : null}
            {showTimer ? <Timer endInput={timerEnd} large /> : null}
          </div>
          {bannerImage || bannerMobileImage ? (
            <Link href={bannerHref || "/amazing-offers"} className="sc-amazing__banner-media">
              <picture>
                {bannerMobileImage ? <source media="(max-width: 767px)" srcSet={bannerMobileImage} /> : null}
                <Img src={bannerImage || bannerMobileImage} alt={bannerAlt || title} loading="lazy" />
              </picture>
            </Link>
          ) : null}
          <div className="sc-amazing__rail">
            {list.map((product) => (
              <AmazingCard key={product.slug} product={product} onOpen={setPopup} />
            ))}
          </div>
        </div>
        <ProductPopup product={popup} onClose={() => setPopup(null)} />
      </section>
    )
  }

  if (layout === "slider") {
    return (
      <section className="sc-amazing sc-amazing--slider" aria-label={title}>
        {head(showTimer ? <Timer endInput={timerEnd} /> : null)}
        <div className="sc-amazing__rail">
          {list.map((product) => (
            <AmazingCard key={product.slug} product={product} onOpen={setPopup} />
          ))}
        </div>
        <ProductPopup product={popup} onClose={() => setPopup(null)} />
      </section>
    )
  }

  return (
    <section className="sc-amazing sc-amazing--simple" aria-label={title}>
      {head(showTimer ? <Timer endInput={timerEnd} /> : null)}
      <div className="sc-amazing__grid">
        {list.map((product) => (
          <AmazingCard key={product.slug} product={product} onOpen={setPopup} />
        ))}
      </div>
      <ProductPopup product={popup} onClose={() => setPopup(null)} />
    </section>
  )
}
