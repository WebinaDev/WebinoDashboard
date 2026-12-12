"use client"

import { useEffect, useState } from "react"
import Link from "next/link"
import { useLocale, useTranslations } from "next-intl"

import { formatNumber, normalizeUiLocale } from "@/lib/locale"
import { StorefrontCompareTable } from "@/builder/storefront/storefront-extras"
import { StorefrontPageShell } from "@/builder/storefront/storefront-chrome"
import dynamic from "next/dynamic"

import { mapApiProduct } from "@/builder/catalog"
import { useBuilderRuntime, useIsClassicSkin } from "@/builder/render/runtime"
import { ClassicComparePage } from "@/themes/ecommerce-classic/components/classic-pages"

const ShopClassicComparePage = dynamic(() => import("@/themes/shop-classic/components/cart/classic-cart").then((m) => m.ClassicComparePage))

type ShopCompareEntry = import("@/themes/shop-classic/components/cart/classic-cart").CompareEntry

type CompareItem = {
  id: number
  slug: string
  name: string
  price_minor: number
  image_url?: string | null
  brand?: string | null
  category?: string | null
  in_stock?: boolean
}

function DefaultComparePage() {
  const t = useTranslations("storefront")
  const locale = useLocale()
  const [items, setItems] = useState<CompareItem[]>([])
  const [query, setQuery] = useState("")
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    const base = process.env.NEXT_PUBLIC_API_URL ?? ""
    const url = `${base}/api/v1/public/compare${query.trim() ? `?q=${encodeURIComponent(query.trim())}` : ""}`
    fetch(url, { credentials: "include" })
      .then((res) => (res.ok ? res.json() : null))
      .then((json) => {
        setItems(Array.isArray(json?.data?.items) ? json.data.items : [])
      })
      .finally(() => setLoading(false))
  }, [query])

  const money = (minor: number) =>
    `${formatNumber(Math.round(minor), normalizeUiLocale(locale))} ${t("currency_toman")}`

  return (
    <StorefrontPageShell
      wide
      title={t("compare_title")}
      description={t("compare_hint")}
      trail={[
        { label: t("home_crumb"), href: "/" },
        { label: t("compare_title") },
      ]}
    >
      <div className="mb-6 flex flex-wrap items-end justify-end gap-3">
        <input
          className="sf-field h-11 min-w-[220px]"
          placeholder={t("compare_search")}
          value={query}
          onChange={(event) => setQuery(event.target.value)}
        />
      </div>
      {loading ? <p className="text-sm text-muted-foreground">{t("loading")}</p> : null}
      {!loading && !items.length ? (
        <div className="sf-card p-8 text-center">
          <p className="text-sm">{t("compare_empty")}</p>
          <Link href="/shop" className="mt-4 inline-flex rounded-full bg-primary px-5 py-2 text-sm font-bold text-primary-foreground">
            {t("continue_shop")}
          </Link>
        </div>
      ) : null}
      {!loading && items.length ? (
        <StorefrontCompareTable items={items} money={money} onRemove={(id) => setItems((rows) => rows.filter((row) => row.id !== id))} />
      ) : null}
    </StorefrontPageShell>
  )
}

/**
 * «کلاسیک» compare needs its own product fetch (raw API rows → ShopProduct with
 * attribute rows); shared modules keep theme-only components dynamically imported.
 */
function ShopClassicCompareRoute() {
  const [entries, setEntries] = useState<ShopCompareEntry[]>([])
  const [loading, setLoading] = useState(true)

  useEffect(() => {
    const base = process.env.NEXT_PUBLIC_API_URL ?? ""
    let cancel = false
    fetch(`${base}/api/v1/public/compare`, { credentials: "include" })
      .then((res) => (res.ok ? res.json() : null))
      .then((json) => {
        if (cancel) return
        const items: unknown[] = Array.isArray(json?.data?.items) ? json.data.items : []
        setEntries(
          items
            .filter((row): row is Record<string, unknown> => !!row && typeof row === "object")
            .map((row, index) => {
              const product = mapApiProduct(row, index)
              return {
                product,
                attributes: (product.attributes ?? []).map((attr) => ({ label: attr.label, value: attr.value })),
              }
            }),
        )
      })
      .finally(() => {
        if (!cancel) setLoading(false)
      })
    return () => {
      cancel = true
    }
  }, [])

  if (loading) return <p className="sc-container sc-pdp__missing">در حال بارگذاری…</p>
  return <ShopClassicComparePage entries={entries as never} />
}

export default function ComparePage() {
  const classic = useIsClassicSkin()
  const themeSlug = useBuilderRuntime().themeSlug
  if (classic) {
    return themeSlug === "shop-classic" ? <ShopClassicCompareRoute /> : <ClassicComparePage />
  }
  return <DefaultComparePage />
}
