"use client"

import Link from "next/link"
import { useMemo, useState } from "react"

import { useBuilderMoney } from "@/builder/money"
import { Img } from "@/builder/render/img"
import type { ShopProduct } from "@/builder/catalog"
import { addPublicPackageToCart, usePackageTimeRemaining, usePublicPackages } from "@/builder/storefront/use-packages"
import { useCatalog } from "@/builder/storefront/use-catalog"

import { IconBag, IconChevronLeft, IconChevronRight } from "../header/icons"

function digitsFa(value: number | string): string {
  return String(value).replace(/\d/g, (d) => "۰۱۲۳۴۵۶۷۸۹"[Number(d)])
}

function timerLabel(seconds: number | null): string | null {
  if (seconds === null) return null
  if (seconds <= 0) return "مهلت این پکیج به پایان رسیده"
  const days = Math.floor(seconds / 86_400)
  const hours = Math.floor((seconds % 86_400) / 3_600)
  const minutes = Math.floor((seconds % 3_600) / 60)
  const rest = seconds % 60
  return `زمان باقی‌مانده: ${days ? `${digitsFa(days)} روز ` : ""}${digitsFa(hours)}:${digitsFa(minutes).padStart(2, "۰")}:${digitsFa(rest).padStart(2, "۰")}`
}

/** Classic package widget backed by the merchant's active package records. */
export function ClassicPackageBlock({
  title = "پکیج ویژه",
  text = "",
  href = "/shop",
  limit = 3,
}: {
  title?: string
  text?: string
  href?: string
  limit?: number
}) {
  const { packages } = usePublicPackages()
  const money = useBuilderMoney()
  const [index, setIndex] = useState(0)
  const [busy, setBusy] = useState(false)
  const [done, setDone] = useState(false)
  const [failed, setFailed] = useState(false)
  const packs = packages.slice(0, Math.max(1, Math.min(12, Number(limit) || 3)))
  const current = packs[Math.min(index, Math.max(0, packs.length - 1))]
  const remaining = usePackageTimeRemaining(current?.timer_ends_at)
  const heroImage = current?.desktop_image || current?.header_image || current?.mobile_image || ""

  const addPack = async () => {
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
      window.setTimeout(() => setDone(false), 2400)
    }
  }

  if (!current) return null

  return (
    <section className="sc-pack" aria-label={title}>
      <div className="sc-pack__head">
        <h2>{title}</h2>
        {packs.length > 1 ? (
          <div className="sc-pack__dots" role="tablist" aria-label="پکیج‌ها">
            {packs.map((pack, i) => (
              <button
                key={pack.id}
                type="button"
                role="tab"
                aria-selected={i === index}
                aria-label={`پکیج ${digitsFa(i + 1)}: ${pack.title}`}
                className={i === index ? "is-on" : ""}
                onClick={() => { setIndex(i); setDone(false) }}
              />
            ))}
          </div>
        ) : null}
      </div>

      <div className="sc-pack__card">
        <div className="sc-pack__banner">
          {heroImage || current.mobile_image ? (
            <picture className="sc-pack__picture">
              {current.mobile_image ? <source media="(max-width: 767px)" srcSet={current.mobile_image} /> : null}
              {heroImage ? <Img src={heroImage} alt={current.title} loading="lazy" className="sc-pack__image" /> : null}
            </picture>
          ) : null}
          <strong>{current.title}</strong>
          {text ? <p>{text}</p> : null}
          {timerLabel(remaining) ? <span className="sc-pack__timer">{timerLabel(remaining)}</span> : null}
          <Link href={href} className="sc-btn sc-btn--ghost">
            مشاهده همه
            <IconChevronLeft size={14} />
          </Link>
        </div>

        <ol className="sc-pack__items">
          {current.items.map((item, i) => (
            <li key={`${item.product_id}-${item.product_variant_id ?? "any"}-${i}`}>
              <span className="sc-pack__num">{digitsFa(i + 1)}</span>
              <Link href={item.slug ? `/product/${encodeURIComponent(item.slug)}` : "/shop"} className="sc-pack__item">
                <span className="sc-pack__img">
                  {item.image_url ? <Img src={item.image_url} alt="" loading="lazy" /> : null}
                </span>
                <span className="sc-pack__name">
                  {item.name}
                  {item.variant_name ? <small>{item.variant_name}</small> : null}
                  {item.qty > 1 ? <small>× {digitsFa(item.qty)}</small> : null}
                </span>
              </Link>
              <span className="sc-pack__price">{money(item.line_total_minor)}</span>
            </li>
          ))}
        </ol>

        <div className="sc-pack__foot">
          <div className="sc-pack__total">
            <span>قیمت پکیج</span>
            {current.regular_total_minor > current.final_total_minor ? <s>{money(current.regular_total_minor)}</s> : null}
            <strong>{money(current.final_total_minor)}</strong>
            {current.discount_minor > 0 ? <em>تخفیف پکیج {money(current.discount_minor)}</em> : null}
          </div>
          <button type="button" className="sc-btn" disabled={busy || !current.is_available || (remaining !== null && remaining <= 0)} onClick={() => void addPack()}>
            <IconBag size={17} />
            {remaining !== null && remaining <= 0 ? "پایان مهلت" : !current.is_available ? "در حال حاضر ناموجود" : done ? "افزوده شد" : busy ? "در حال افزودن…" : current.cta_label || "افزودن به سبد"}
          </button>
          {failed ? <span className="sc-pack__timer" role="alert">افزودن همه اقلام انجام نشد؛ سبد را بررسی کنید.</span> : null}
        </div>
      </div>

      {packs.length > 1 ? (
        <div className="sc-pack__nav">
          <button type="button" aria-label="پکیج قبلی" onClick={() => { setIndex((i) => (i - 1 + packs.length) % packs.length); setDone(false) }}>
            <IconChevronRight size={17} />
          </button>
          <span>{digitsFa(index + 1)} از {digitsFa(packs.length)}</span>
          <button type="button" aria-label="پکیج بعدی" onClick={() => { setIndex((i) => (i + 1) % packs.length); setDone(false) }}>
            <IconChevronLeft size={17} />
          </button>
        </div>
      ) : null}
    </section>
  )
}

/**
 * «کلاسیک» taste box (reference taste layout): preference
 * cards built from real categories the shopper has visited, falling back to the
 * catalog so the section is never empty.
 */
export function ClassicTasteBox({ title = "پیشنهاد برای سلیقه شما", limit = 4 }: { title?: string; limit?: number }) {
  const catalog = useCatalog(Math.max(8, limit * 2))
  const [active, setActive] = useState(0)

  const groups = useMemo(() => {
    const byCategory = new Map<string, ShopProduct[]>()
    for (const product of catalog.products) {
      const key = product.category || product.brand || "پیشنهادی"
      const list = byCategory.get(key) ?? []
      list.push(product)
      byCategory.set(key, list)
    }
    return [...byCategory.entries()]
      .filter(([, items]) => items.length >= 2)
      .slice(0, 4)
      .map(([label, items]) => ({ label, items: items.slice(0, limit) }))
  }, [catalog.products, limit])

  if (!groups.length) return null
  const current = groups[Math.min(active, groups.length - 1)]

  return (
    <section className="sc-taste" aria-label={title}>
      <div className="sc-taste__head">
        <h2>{title}</h2>
        <div className="sc-taste__tabs" role="tablist" aria-label={title}>
          {groups.map((group, i) => (
            <button
              key={group.label}
              type="button"
              role="tab"
              aria-selected={i === active}
              className={i === active ? "is-on" : ""}
              onClick={() => setActive(i)}
            >
              {group.label}
            </button>
          ))}
        </div>
      </div>
      <div className="sc-taste__grid">
        {current.items.map((product) => (
          <Link key={product.slug} href={`/product/${product.slug}`} className="sc-taste__card">
            <span className="sc-taste__img">
              {product.image ? <Img src={product.image} alt="" loading="lazy" /> : null}
            </span>
            <span className="sc-taste__brand">{product.brand}</span>
            <span className="sc-taste__name">{product.name}</span>
          </Link>
        ))}
      </div>
    </section>
  )
}
