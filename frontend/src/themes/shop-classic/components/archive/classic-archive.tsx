"use client"

import Link from "next/link"
import { useRouter } from "next/navigation"
import { useMemo, useState } from "react"

import type { ShopProduct } from "@/builder/catalog"
import { Img } from "@/builder/render/img"
import { useCatalog } from "@/builder/storefront/use-catalog"
import { useArchiveParams, useArchiveScope } from "@/builder/storefront/archive-scope"

import { useShopClassicSettings } from "../../lib/settings-client"
import { IconChevronLeft, IconClose, IconFilter, IconSort } from "../header/icons"
import { ClassicProductCard } from "../home/product-card"

/* «کلاسیک» archive (P6) — reference `archive-content`: breadcrumb bar with the
 * product counter, category slider, right-hand filter column, sort drop-down and
 * the product grid with reference pagination + empty state. */

function fa(value: number | string): string {
  return String(value).replace(/\d/g, (d) => "۰۱۲۳۴۵۶۷۸۹"[Number(d)])
}

export type ArchiveCrumb = { label: string; href?: string }

/* ------------------------------------------------------------ breadcrumb bar */

export function ClassicArchiveBar({
  trail,
  total,
  subtitle,
}: {
  trail: string
  total?: number
  subtitle?: string
}) {
  const items = parseTrail(trail)
  return (
    <div className="sc-abar">
      <div className="sc-container sc-abar__inner">
        <nav className="sc-abar__crumbs" aria-label="مسیر راهنما">
          {items.map((item, index) => (
            <span key={`${item.label}-${index}`} className="sc-abar__crumb">
              {index > 0 ? <IconChevronLeft size={10} className="sc-abar__sep" /> : null}
              {item.href && index < items.length - 1 ? <Link href={item.href}>{item.label}</Link> : <span aria-current={index === items.length - 1 ? "page" : undefined}>{item.label}</span>}
            </span>
          ))}
        </nav>
        <span className="sc-abar__count">{typeof total === "number" ? `${fa(total)} کالا` : subtitle || ""}</span>
      </div>
    </div>
  )
}

/* ----------------------------------------------------------- category slider */

export function ClassicArchiveCategories({ limit = 10 }: { limit?: number }) {
  const catalog = useCatalog(48)
  const top = useMemo(() => {
    const list = catalog.categories.filter((c) => !c.parentId)
    return (list.length ? list : catalog.categories).slice(0, limit)
  }, [catalog.categories, limit])
  if (!top.length) return null
  return (
    <div className="sc-acats">
      <div className="sc-container">
        <div className="sc-acats__track">
          {top.map((category) => (
            <Link key={category.slug} href={`/shop?category=${encodeURIComponent(category.slug)}`} className="sc-acats__card">
              <span className={`sc-acats__media tone-${category.tone || "rose"}`}>
                {category.image ? <Img src={category.image} alt={category.name} /> : <span>{category.name.slice(0, 1)}</span>}
              </span>
              <span className="sc-acats__title">{category.name}</span>
            </Link>
          ))}
        </div>
      </div>
    </div>
  )
}

/** Archive heading row (reference `archive-content__side-title`): title + mobile filter trigger. */
export function ClassicArchiveTitle({ text, hint }: { text?: string; hint?: string }) {
  return (
    <div className="sc-atitle">
      <h1>{text || "فروشگاه"}</h1>
      {hint ? <span className="sc-atitle__hint">{hint}</span> : null}
    </div>
  )
}

const SORTS = [
  { id: "new", label: "جدیدترین" },
  { id: "updated", label: "بروزترین ها" },
  { id: "best", label: "پرفروش ترین" },
  { id: "featured", label: "پربازدید ترین" },
  { id: "price", label: "ارزان ترین" },
  { id: "price_desc", label: "گران ترین" },
]

/* ------------------------------------------------------------------ sort bar */

export function ClassicArchiveSort({ total }: { total?: number }) {
  const router = useRouter()
  const params = useArchiveParams()
  const settings = useShopClassicSettings()
  const archiveSort = settings.archive?.default_sort
  const fallback = archiveSort === "price_asc" ? "price" : archiveSort === "price_desc" ? "price_desc" : archiveSort === "popular" ? "best" : "new"
  const current = params.get("sort") ?? fallback
  const active = SORTS.find((item) => item.id === current) ?? SORTS[0]

  function setSort(id: string) {
    const next = new URLSearchParams(params.toString())
    next.set("sort", id)
    next.delete("page")
    router.replace(`?${next.toString()}`, { scroll: false })
  }

  return (
    <div className="sc-sort">
      {typeof total === "number" ? <span className="sc-sort__count">{fa(total)} کالا</span> : null}
      <details className="sc-sort__dd">
        <summary className="sc-sort__btn">
          <IconSort size={17} />
          <span className="sc-sort__label">مرتب‌سازی</span>
          <strong>{active.label}</strong>
        </summary>
        <ul className="sc-sort__menu">
          {SORTS.map((item) => (
            <li key={item.id}>
              <button type="button" className={item.id === current ? "is-active" : ""} onClick={() => setSort(item.id)}>
                {item.label}
              </button>
            </li>
          ))}
        </ul>
      </details>
    </div>
  )
}

/* ---------------------------------------------------------------- filter panel */

export function ClassicArchiveFilters() {
  const router = useRouter()
  const params = useArchiveParams()
  const scope = useArchiveScope()
  const catalog = useCatalog(48)
  const settings = useShopClassicSettings()
  const archive = catalog.archive ?? {}
  const themeArchive = settings.archive ?? {}
  const openDefault = Boolean(archive.filters_open_default ?? themeArchive.filters_open_default)
  const [priceDraft, setPriceDraft] = useState<{ min: string; max: string } | null>(null)
  const [sheet, setSheet] = useState(false)
  const facets = catalog.facets

  const category = params.get("category") ?? ""
  const brand = params.get("brand") ?? ""
  const inStock = params.get("in_stock") === "1"
  const onSale = params.get("on_sale") === "1"
  const minPrice = params.get("min_price") ?? ""
  const maxPrice = params.get("max_price") ?? ""
  const attrSel = new Set((params.get("attr") ?? "").split(",").filter(Boolean))
  const hasAny = Boolean(category || brand || inStock || onSale || minPrice || maxPrice || attrSel.size)

  const counts = useMemo(() => {
    const cats = new Map<string, number>()
    const brands = new Map<string, number>()
    for (const item of catalog.products) {
      if (item.categorySlug) cats.set(item.categorySlug, (cats.get(item.categorySlug) ?? 0) + 1)
      if (item.brandSlug) brands.set(item.brandSlug, (brands.get(item.brandSlug) ?? 0) + 1)
    }
    return { cats, brands }
  }, [catalog.products])

  function setParam(key: string, value: string) {
    const next = new URLSearchParams(params.toString())
    const current = params.get(key)
    if (scope[key as "category" | "brand"] && (!value || current === value)) {
      next.delete(key)
      next.delete("page")
      router.push(`/shop${next.toString() ? `?${next}` : ""}`)
      return
    }
    if (!value || current === value) next.delete(key)
    else next.set(key, value)
    next.delete("page")
    router.replace(`?${next.toString()}`, { scroll: false })
  }

  function toggleAttr(pair: string) {
    const next = new Set(attrSel)
    if (next.has(pair)) next.delete(pair)
    else next.add(pair)
    setParam("attr", Array.from(next).join(","))
  }

  function applyPrice() {
    if (!priceDraft) return
    const clean = (v: string) => v.replace(/[^\d۰-۹]/g, "").replace(/[۰-۹]/g, (d) => String("۰۱۲۳۴۵۶۷۸۹".indexOf(d)))
    const next = new URLSearchParams(params.toString())
    const lo = clean(priceDraft.min)
    const hi = clean(priceDraft.max)
    if (lo) next.set("min_price", lo)
    else next.delete("min_price")
    if (hi) next.set("max_price", hi)
    else next.delete("max_price")
    next.delete("page")
    setPriceDraft(null)
    router.replace(`?${next.toString()}`, { scroll: false })
  }

  const body = (
    <div className="sc-filters">
      <div className="sc-filters__head">
        <strong>فیلترها</strong>
        {hasAny ? (
          <button type="button" onClick={() => router.replace("?", { scroll: false })}>
            حذف فیلترها
          </button>
        ) : null}
      </div>

      {catalog.categories.length ? (
        <FilterBlock title="دسته ها" count={catalog.categories.length} open={openDefault}>
          {catalog.categories.map((item) => (
            <label key={item.slug} className="sc-check">
              <input type="checkbox" checked={category === item.slug} onChange={() => setParam("category", item.slug)} />
              <span className="sc-check__box" aria-hidden="true" />
              <span className="sc-check__text">{item.name}</span>
              <span className="sc-check__n">{fa(counts.cats.get(item.slug) ?? 0)}</span>
            </label>
          ))}
        </FilterBlock>
      ) : null}

      {catalog.brands.length ? (
        <FilterBlock title="برند" count={catalog.brands.length} open={openDefault}>
          {catalog.brands.map((item) => (
            <label key={item.slug} className="sc-check">
              <input type="checkbox" checked={brand === item.slug} onChange={() => setParam("brand", item.slug)} />
              <span className="sc-check__box" aria-hidden="true" />
              <span className="sc-check__text">{item.name}</span>
              <span className="sc-check__n">{fa(counts.brands.get(item.slug) ?? 0)}</span>
            </label>
          ))}
        </FilterBlock>
      ) : null}

      {(facets?.attributes ?? []).map((attr) => (
        <FilterBlock key={attr.slug} title={attr.name} count={attr.terms.length} open={openDefault}>
          {attr.terms.map((term) => {
            const pair = `${attr.slug}:${term.slug}`
            return (
              <label key={pair} className="sc-check">
                <input type="checkbox" checked={attrSel.has(pair)} onChange={() => toggleAttr(pair)} />
                {term.color ? <span className="sc-check__swatch" style={{ background: term.color }} aria-hidden="true" /> : <span className="sc-check__box" aria-hidden="true" />}
                <span className="sc-check__text">{term.name}</span>
                <span className="sc-check__n">{fa(term.count)}</span>
              </label>
            )
          })}
        </FilterBlock>
      ))}

      {facets && facets.price.max > 0 ? (
        <FilterBlock title="محدوده قیمت" open={openDefault || Boolean(minPrice || maxPrice)}>
          <div className="sc-price">
            <label>
              <span>از</span>
              <input
                inputMode="numeric"
                dir="ltr"
                placeholder={fa(facets.price.min)}
                value={priceDraft?.min ?? minPrice}
                onChange={(e) => setPriceDraft({ min: e.target.value, max: priceDraft?.max ?? maxPrice })}
              />
            </label>
            <label>
              <span>تا</span>
              <input
                inputMode="numeric"
                dir="ltr"
                placeholder={fa(facets.price.max)}
                value={priceDraft?.max ?? maxPrice}
                onChange={(e) => setPriceDraft({ min: priceDraft?.min ?? minPrice, max: e.target.value })}
              />
            </label>
            <input
              type="range"
              min={facets.price.min}
              max={facets.price.max}
              step={Math.max(1, Math.round((facets.price.max - facets.price.min) / 100))}
              value={Number(priceDraft?.max ?? maxPrice) || facets.price.max}
              onChange={(e) => setPriceDraft({ min: priceDraft?.min ?? minPrice, max: e.target.value })}
              aria-label="حداکثر قیمت"
            />
            <button type="button" className="sc-btn sc-btn--sm" onClick={applyPrice} disabled={!priceDraft}>
              اعمال فیلتر قیمت
            </button>
          </div>
        </FilterBlock>
      ) : null}

      <FilterBlock title="سایر" open={openDefault || inStock || onSale}>
        <label className="sc-check sc-check--switch">
          <input type="checkbox" checked={inStock} onChange={() => setParam("in_stock", inStock ? "" : "1")} />
          <span className="sc-check__switch" aria-hidden="true" />
          <span className="sc-check__text">فقط کالاهای موجود</span>
        </label>
        <label className="sc-check sc-check--switch">
          <input type="checkbox" checked={onSale} onChange={() => setParam("on_sale", onSale ? "" : "1")} />
          <span className="sc-check__switch" aria-hidden="true" />
          <span className="sc-check__text">فقط کالاهای تخفیف‌دار</span>
        </label>
      </FilterBlock>
    </div>
  )

  return (
    <>
      <aside className="sc-aside">{body}</aside>
      <button type="button" className="sc-fab" onClick={() => setSheet(true)}>
        <IconFilter size={17} />
        فیلتر ها
      </button>
      {sheet ? (
        <div className="sc-sheet" role="dialog" aria-modal="true" aria-label="فیلترها">
          <div className="sc-sheet__backdrop" onClick={() => setSheet(false)} />
          <div className="sc-sheet__panel">
            <div className="sc-sheet__grab" aria-hidden="true" />
            <button type="button" className="sc-sheet__close" onClick={() => setSheet(false)} aria-label="بستن">
              <IconClose size={18} />
            </button>
            <div className="sc-sheet__body">{body}</div>
            <div className="sc-sheet__foot">
              <button type="button" className="sc-btn sc-btn--block" onClick={() => setSheet(false)}>
                مشاهده نتایج
              </button>
            </div>
          </div>
        </div>
      ) : null}
    </>
  )
}

function FilterBlock({ title, count, open, children }: { title: string; count?: number; open?: boolean; children: React.ReactNode }) {
  return (
    <details className="sc-fblock" open={open}>
      <summary className="sc-fblock__head">
        <span className="sc-fblock__title">
          {title}
          {typeof count === "number" ? <span className="sc-fblock__count">{fa(count)}</span> : null}
        </span>
        <span className="sc-fblock__toggle" aria-hidden="true" />
      </summary>
      <div className="sc-fblock__body">{children}</div>
    </details>
  )
}

/* -------------------------------------------------------------- product grid */

export function ClassicArchiveGrid({
  products,
  editing,
  title,
}: {
  products: ShopProduct[]
  editing?: boolean
  title?: string
}) {
  const settings = useShopClassicSettings()
  const columns = Math.min(5, Math.max(2, Number(settings.archive?.product_columns ?? 4)))
  if (!products.length) {
    return (
      <div className="sc-empty">
        <strong>کالایی پیدا نشد</strong>
        <span>فیلترها را تغییر دهید یا عبارت دیگری را جست‌وجو کنید.</span>
        <Link href="/shop" className="sc-btn">
          مشاهده همه کالاها
        </Link>
      </div>
    )
  }
  return (
    <div className="sc-grid2" style={{ ["--sc-cols" as string]: String(columns) }} aria-busy={editing || undefined}>
      {title ? <h2 className="sc-grid2__title">{title}</h2> : null}
      {products.map((product) => (
        <ClassicProductCard key={product.slug} product={product} variant="archive" />
      ))}
    </div>
  )
}

/* ---------------------------------------------------------------- pagination */

export function ClassicArchivePagination() {
  const router = useRouter()
  const params = useArchiveParams()
  const catalog = useCatalog(48)
  const perPage = 12
  const total = catalog.total || catalog.products.length
  const pages = Math.max(1, Math.ceil(total / perPage))
  const current = Math.max(1, Number(params.get("page") ?? "1") || 1)
  if (pages < 2) return null
  const go = (page: number) => {
    const next = new URLSearchParams(params.toString())
    if (page > 1) next.set("page", String(page))
    else next.delete("page")
    router.replace(next.toString() ? `?${next}` : "?", { scroll: false })
  }
  const list = Array.from({ length: pages }, (_, i) => i + 1).filter((page) => page === 1 || page === pages || Math.abs(page - current) <= 1)
  return (
    <nav className="sc-pager" aria-label="صفحه‌بندی">
      {current > 1 ? (
        <button type="button" className="sc-pager__next" onClick={() => go(current - 1)}>
          قبلی
          <IconChevronLeft size={13} className="sc-pager__flip" />
        </button>
      ) : null}
      {list.map((page, index) => (
        <span key={page} className="sc-pager__item">
          {index > 0 && page - list[index - 1] > 1 ? <span className="sc-pager__dots">…</span> : null}
          <button
            type="button"
            className={`sc-pager__num${page === current ? " is-active" : ""}`}
            aria-current={page === current ? "page" : undefined}
            aria-label={`برگه ${fa(page)}`}
            onClick={() => go(page)}
          >
            {fa(page)}
          </button>
        </span>
      ))}
      {current < pages ? (
        <button type="button" className="sc-pager__next" onClick={() => go(current + 1)}>
          بعدی
          <IconChevronLeft size={13} />
        </button>
      ) : null}
    </nav>
  )
}

/* --------------------------------------------------------------- shared bits */

export function ClassicArchiveEmpty() {
  return (
    <div className="sc-empty">
      <strong>کالایی پیدا نشد</strong>
      <span>فیلترها را تغییر دهید یا عبارت دیگری را جست‌وجو کنید.</span>
      <Link href="/shop" className="sc-btn">
        مشاهده همه کالاها
      </Link>
    </div>
  )
}

function parseTrail(trail: string): ArchiveCrumb[] {
  return trail
    .split("\n")
    .map((line) => line.trim())
    .filter(Boolean)
    .map((line) => {
      const [label, href] = line.split("|").map((part) => part.trim())
      return { label: label || "", href: href || undefined }
    })
}

