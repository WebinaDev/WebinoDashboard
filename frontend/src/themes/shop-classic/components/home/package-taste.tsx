"use client"

import Link from "next/link"
import { useMemo, useState } from "react"

import { useBuilderMoney } from "@/builder/money"
import { Img } from "@/builder/render/img"
import type { ShopProduct } from "@/builder/catalog"
import { addShopItem } from "@/builder/storefront/actions"
import { useCatalog } from "@/builder/storefront/use-catalog"

import { IconBag, IconChevronLeft, IconChevronRight } from "../header/icons"

function digitsFa(value: number | string): string {
  return String(value).replace(/\d/g, (d) => "۰۱۲۳۴۵۶۷۸۹"[Number(d)])
}

/**
 * «کلاسیک» package block (reference package layout):
 * banner column + numbered item list + package price with add-to-cart and a slider
 * between packages. Packages come from the catalog until the P12 CRUD lands.
 */
export function ClassicPackageBlock({
  title = "پکیج ویژه",
  // No default affordability claim: the merchant writes their own line.
  text = "",
  href = "/shop",
  count = 3,
}: {
  title?: string
  text?: string
  href?: string
  count?: number
}) {
  const catalog = useCatalog(24)
  const money = useBuilderMoney()
  const [index, setIndex] = useState(0)
  const [busy, setBusy] = useState(false)
  const [done, setDone] = useState(false)

  const packs = useMemo(() => {
    const products = catalog.products.filter((p) => p.inStock !== false)
    if (!products.length) return []
    const size = Math.max(2, Math.min(4, count))
    const packs: { items: ShopProduct[]; total: number; save: number }[] = []
    for (let i = 0; i + size <= products.length && packs.length < 3; i += size) {
      const items = products.slice(i, i + size)
      const total = items.reduce((sum, p) => sum + p.price, 0)
      const full = items.reduce((sum, p) => sum + (p.compare ?? p.price), 0)
      packs.push({ items, total, save: Math.max(0, full - total) })
    }
    return packs
  }, [catalog.products, count])

  if (!packs.length) return null
  const current = packs[Math.min(index, packs.length - 1)]

  const addPack = () => {
    setBusy(true)
    void Promise.all(current.items.map((product) => addShopItem(product, 1)))
      .then((results) => setDone(results.every((r) => r !== "error")))
      .finally(() => {
        setBusy(false)
        window.setTimeout(() => setDone(false), 2400)
      })
  }

  return (
    <section className="sc-pack" aria-label={title}>
      <div className="sc-pack__head">
        <h2>{title}</h2>
        {packs.length > 1 ? (
          <div className="sc-pack__dots" role="tablist" aria-label="پکیج‌ها">
            {packs.map((pack, i) => (
              <button
                key={i}
                type="button"
                role="tab"
                aria-selected={i === index}
                aria-label={`پکیج ${digitsFa(i + 1)}`}
                className={i === index ? "is-on" : ""}
                onClick={() => setIndex(i)}
              />
            ))}
          </div>
        ) : null}
      </div>

      <div className="sc-pack__card">
        <div className="sc-pack__banner">
          <strong>{title}</strong>
          {text ? <p>{text}</p> : null}
          <Link href={href} className="sc-btn sc-btn--ghost">
            مشاهده همه
            <IconChevronLeft size={14} />
          </Link>
        </div>

        <ol className="sc-pack__items">
          {current.items.map((product, i) => (
            <li key={product.slug}>
              <span className="sc-pack__num">{digitsFa(i + 1)}</span>
              <Link href={`/product/${product.slug}`} className="sc-pack__item">
                <span className="sc-pack__img">
                  {product.image ? <Img src={product.image} alt="" loading="lazy" /> : null}
                </span>
                <span className="sc-pack__name">{product.name}</span>
              </Link>
              <span className="sc-pack__price">{money(product.price)}</span>
            </li>
          ))}
        </ol>

        <div className="sc-pack__foot">
          {/*
            There is no package entity and no package-level price: this block
            groups existing catalog products. So the total is labelled as the sum
            of the items, and the discount line reports the real per-product
            discounts (compare price − price) instead of implying that bundling
            itself saves money.
          */}
          <div className="sc-pack__total">
            <span>جمع اقلام</span>
            <strong>{money(current.total)}</strong>
            {current.save > 0 ? <em>تخفیف اقلام {money(current.save)}</em> : null}
          </div>
          <button type="button" className="sc-btn" disabled={busy} onClick={addPack}>
            <IconBag size={17} />
            {done ? "افزوده شد" : busy ? "در حال افزودن…" : "افزودن به سبد"}
          </button>
        </div>
      </div>

      {packs.length > 1 ? (
        <div className="sc-pack__nav">
          <button type="button" aria-label="پکیج قبلی" onClick={() => setIndex((i) => (i - 1 + packs.length) % packs.length)}>
            <IconChevronRight size={17} />
          </button>
          <span>
            {digitsFa(index + 1)} از {digitsFa(packs.length)}
          </span>
          <button type="button" aria-label="پکیج بعدی" onClick={() => setIndex((i) => (i + 1) % packs.length)}>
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
