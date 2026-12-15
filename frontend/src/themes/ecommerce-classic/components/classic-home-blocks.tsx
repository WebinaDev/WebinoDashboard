"use client"

import Link from "next/link"
import { useRef, useState } from "react"

import { addPublicPackageToCart, usePackageTimeRemaining, usePublicPackages } from "@/builder/storefront/use-packages"
import { useProductQuery } from "@/builder/storefront/use-catalog"
import { OptImg } from "@/components/perf/OptImg"
import { optImg } from "@/lib/image-url"

import { ClassicProductCard } from "./classic-product-card"
import { IconChevronLeft, IconChevronRight, IconStar } from "./icons"
import { ClassicAmount, useDigits } from "./parts"

/* ------------------------------------------------ collection products (parisma classic-collection) */

export function ClassicCollectionProducts({
  title,
  category,
  sort,
  limit,
  banner,
  bannerHref,
  more,
}: {
  title: string
  category?: string
  sort?: string
  limit?: number
  banner?: string
  bannerHref?: string
  more?: string
}) {
  const { products } = useProductQuery({ category, sort: sort || "newest", limit: limit && limit > 0 ? limit : 10 })
  const track = useRef<HTMLDivElement>(null)
  const scroll = (dir: 1 | -1) => track.current?.scrollBy({ left: dir * track.current.clientWidth * 0.8, behavior: "smooth" })
  if (!products.length) return null
  const href = more || (category ? `/shop?category=${encodeURIComponent(category)}` : "/shop")
  return (
    <section className="sfc-collection">
      <div className="sfc-collection__inner">
        <div className="sfc-collection__navigation">
          <span className="sfc-collection__icon">
            <IconStar size={22} />
          </span>
          <h2 className="sfc-collection__title">{title}</h2>
          <Link href={href} className="sfc-collection__more">
            مشاهده همه <IconChevronLeft size={12} />
          </Link>
          <div className="sfc-collection__arrows">
            <button type="button" aria-label="قبلی" onClick={() => scroll(1)}>
              <IconChevronRight size={16} />
            </button>
            <button type="button" aria-label="بعدی" onClick={() => scroll(-1)}>
              <IconChevronLeft size={16} />
            </button>
          </div>
        </div>
        <div className="sfc-collection__collections" ref={track}>
          {products.map((p) => (
            <div key={p.slug} className="sfc-collection__cell">
              <ClassicProductCard product={p} />
            </div>
          ))}
        </div>
        {banner ? (
          <Link href={bannerHref || href} className="sfc-collection__baner">
            <OptImg loading="lazy" decoding="async" {...optImg(banner)} alt={title} />
          </Link>
        ) : null}
      </div>
    </section>
  )
}

/* ------------------------------------------------ package offer (prices and membership are server-owned) */

export function ClassicPackageSide({
  title,
  packageSlug,
  limit,
}: {
  title?: string
  packageSlug?: string
  limit?: number
}) {
  const digits = useDigits()
  const { packages } = usePublicPackages()
  const [index, setIndex] = useState(0)
  const [busy, setBusy] = useState(false)
  const [done, setDone] = useState(false)
  const [failed, setFailed] = useState(false)
  const candidates = packageSlug?.trim()
    ? packages.filter((item) => item.slug === packageSlug.trim())
    : packages.slice(0, Math.max(1, Math.min(12, Number(limit) || 4)))
  const current = candidates[Math.min(index, Math.max(0, candidates.length - 1))]
  const remaining = usePackageTimeRemaining(current?.timer_ends_at)

  async function buy() {
    if (!current || busy) return
    setBusy(true)
    setDone(false)
    setFailed(false)
    try {
      const ok = await addPublicPackageToCart(current)
      setDone(ok)
      setFailed(!ok)
    } finally {
      setBusy(false)
    }
  }

  if (!current) return null
  const heading = title?.trim() ? title : current.title
  const timeLeft = remaining === null
    ? null
    : remaining <= 0
      ? "مهلت این پکیج به پایان رسیده"
      : `زمان باقی‌مانده: ${digits(Math.floor(remaining / 86_400))} روز ${digits(Math.floor((remaining % 86_400) / 3_600))}:${digits(Math.floor((remaining % 3_600) / 60))}:${digits(remaining % 60)}`

  return (
    <section className="sfc-package">
      <div className="sfc-package__head">
        <strong>{heading}</strong>
        {current.discount_percent > 0 ? <span className="sfc-package__badge">{digits(current.discount_percent)}٪ تخفیف پکیج</span> : null}
      </div>
      {title?.trim() && title.trim() !== current.title ? <p className="sfc-package__title">{current.title}</p> : null}
      {timeLeft ? <p className="sfc-package__timer">{timeLeft}</p> : null}
      <ul className="sfc-package__list">
        {current.items.map((item, itemIndex) => (
          <li key={`${item.product_id}-${item.product_variant_id ?? "any"}-${itemIndex}`}>
            <span className="sfc-package__check" aria-hidden="true">✓</span>
            <span className="sfc-package__img">
              {item.image_url ? <OptImg loading="lazy" decoding="async" {...optImg(item.image_url)} alt="" /> : null}
            </span>
            <span className="sfc-package__name">
              {item.slug ? <Link href={`/product/${encodeURIComponent(item.slug)}`}>{item.name}</Link> : item.name}
              {item.variant_name ? <small>{item.variant_name}</small> : null}
              {item.qty > 1 ? <small>× {digits(item.qty)}</small> : null}
            </span>
            <ClassicAmount value={item.line_total_minor} className="sfc-package__price" />
          </li>
        ))}
      </ul>
      <div className="sfc-package__footer">
        <div className="sfc-package__action">
          <span className="sfc-package__count">{digits(current.items.length)} کالا</span>
          <button type="button" className="sfc-btn" disabled={busy || !current.is_available || (remaining !== null && remaining <= 0)} onClick={() => void buy()}>
            {remaining !== null && remaining <= 0 ? "پایان مهلت" : !current.is_available ? "در حال حاضر ناموجود" : done ? "به سبد اضافه شد" : busy ? "در حال افزودن…" : current.cta_label || "میخرم"}
          </button>
        </div>
        <div className="sfc-package__total">
          {current.regular_total_minor > current.final_total_minor ? <del><ClassicAmount value={current.regular_total_minor} /></del> : null}
          <ClassicAmount value={current.final_total_minor} />
          {current.discount_minor > 0 ? <small>تخفیف پکیج <ClassicAmount value={current.discount_minor} /></small> : null}
        </div>
      </div>
      {failed ? <p className="sfc-package__timer" role="alert">افزودن همه اقلام انجام نشد؛ سبد را بررسی کنید.</p> : null}
      {candidates.length > 1 ? (
        <div className="sfc-package__nav">
          <button type="button" aria-label="پکیج قبلی" onClick={() => { setIndex((i) => (i - 1 + candidates.length) % candidates.length); setDone(false) }}>
            <IconChevronRight size={14} />
          </button>
          <span>{digits(index + 1)} / {digits(candidates.length)}</span>
          <button type="button" aria-label="پکیج بعدی" onClick={() => { setIndex((i) => (i + 1) % candidates.length); setDone(false) }}>
            <IconChevronLeft size={14} />
          </button>
        </div>
      ) : null}
      {done ? (
        <Link href="/cart" className="sfc-package__cart">
          مشاهده سبد خرید <IconChevronLeft size={12} />
        </Link>
      ) : null}
    </section>
  )
}
