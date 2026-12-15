"use client"

import { useEffect, useRef, useState } from "react"
import { useTranslations } from "next-intl"

import { Button } from "@/components/ui/button"
import { Input } from "@/components/ui/input"
import { Label } from "@/components/ui/label"
import { api } from "@/lib/api"

export type ProductPickerVariant = {
  id: number
  name: string
  price_minor: number | null
  sale_price_minor: number | null
  image_url: string | null
}

export type ProductPickerProduct = {
  id: number
  name: string
  slug: string
  image_url?: string | null
  price_minor?: number | null
  variants: ProductPickerVariant[]
}

function record(value: unknown): Record<string, unknown> | null {
  return value && typeof value === "object" && !Array.isArray(value) ? (value as Record<string, unknown>) : null
}

function asProduct(value: unknown): ProductPickerProduct | null {
  const outer = record(value)
  if (!outer) return null
  const nested = record(outer.product)
  const data = record(outer.data)
  const row = nested ?? data ?? outer
  const id = Number(row.id ?? row.product_id)
  if (!Number.isFinite(id) || id <= 0) return null
  const variants = Array.isArray(row.variants)
    ? row.variants
        .map((v) => {
          const variant = record(v)
          if (!variant) return null
          const variantId = Number(variant.id)
          if (!Number.isFinite(variantId) || variantId <= 0) return null
          return {
            id: variantId,
            name: String(variant.name ?? variant.title ?? `#${variantId}`),
            price_minor: variant.price_minor == null ? null : Number(variant.price_minor),
            sale_price_minor: variant.sale_price_minor == null ? null : Number(variant.sale_price_minor),
            image_url: typeof variant.image_url === "string" ? variant.image_url : null,
          }
        })
        .filter((v): v is ProductPickerVariant => v !== null)
    : []

  return {
    id,
    name: String(row.name ?? row.title ?? `#${id}`),
    slug: String(row.slug ?? ""),
    image_url: typeof row.image_url === "string" ? row.image_url : typeof row.image === "string" ? row.image : null,
    price_minor: row.price_minor == null ? null : Number(row.price_minor),
    variants,
  }
}

function productRows(value: unknown): ProductPickerProduct[] {
  if (Array.isArray(value)) return value.map(asProduct).filter((p): p is ProductPickerProduct => p !== null)
  const outer = record(value)
  if (!outer) return []
  const data = outer.data
  if (Array.isArray(data)) return data.map(asProduct).filter((p): p is ProductPickerProduct => p !== null)
  const nested = record(data)
  const rows = Array.isArray(nested?.data) ? nested.data : Array.isArray(nested?.items) ? nested.items : Array.isArray(outer.items) ? outer.items : []
  return rows.map(asProduct).filter((p): p is ProductPickerProduct => p !== null)
}

/** Search and select an existing tenant product, with an optional variant constraint. */
export function ProductPickerField({
  label,
  productId,
  productName,
  variantId,
  variantName,
  onChange,
}: {
  label: string
  productId: number | null
  productName?: string | null
  variantId: number | null
  variantName?: string | null
  onChange: (product: ProductPickerProduct | null, variantId: number | null) => void
}) {
  const t = useTranslations("settings_hub.product_picker")
  const [searchOpen, setSearchOpen] = useState(false)
  const [query, setQuery] = useState("")
  const [matches, setMatches] = useState<ProductPickerProduct[]>([])
  const [selectedProduct, setSelectedProduct] = useState<ProductPickerProduct | null>(null)
  const [loading, setLoading] = useState(false)
  const [loadError, setLoadError] = useState(false)
  const sequence = useRef(0)

  useEffect(() => {
    if (!productId) return
    let live = true
    void api<unknown>(`/api/v1/products/${productId}`)
      .then((response) => {
        if (!live) return
        const product = asProduct(response)
        setSelectedProduct(product)
        setLoadError(!product)
      })
      .catch(() => {
        if (live) {
          setSelectedProduct(null)
          setLoadError(true)
        }
      })
    return () => {
      live = false
    }
  }, [productId])

  useEffect(() => {
    if (!searchOpen) return
    const request = ++sequence.current
    const timer = window.setTimeout(() => {
      setLoading(true)
      setLoadError(false)
      const params = new URLSearchParams({ status: "publish", per_page: "50", page: "1" })
      if (query.trim()) params.set("search", query.trim())
      void api<unknown>(`/api/v1/products?${params.toString()}`)
        .then((response) => {
          if (request === sequence.current) setMatches(productRows(response))
        })
        .catch(() => {
          if (request === sequence.current) {
            setMatches([])
            setLoadError(true)
          }
        })
        .finally(() => {
          if (request === sequence.current) setLoading(false)
        })
    }, query.trim() ? 250 : 0)
    return () => window.clearTimeout(timer)
  }, [query, searchOpen])

  const resolvedProduct = selectedProduct?.id === productId ? selectedProduct : null
  const variants = resolvedProduct?.variants ?? []

  function choose(product: ProductPickerProduct) {
    setSelectedProduct(product)
    setSearchOpen(false)
    setQuery("")
    onChange(product, null)
  }

  return (
    <div className="grid gap-2">
      <Label>{label}</Label>
      {productId ? (
        <div className="flex flex-wrap items-center gap-2 rounded-md border p-2 text-sm">
          {resolvedProduct?.image_url ? (
            // eslint-disable-next-line @next/next/no-img-element
            <img src={resolvedProduct.image_url} alt="" className="size-10 rounded object-cover" />
          ) : null}
          <span className="min-w-0 flex-1 truncate">{resolvedProduct?.name ?? productName ?? t("product_id", { id: productId })}</span>
          {loadError ? <span className="text-xs text-muted-foreground">{t("variant_load_failed")}</span> : null}
          <Button type="button" size="sm" variant="outline" onClick={() => setSearchOpen((open) => !open)}>
            {searchOpen ? t("close") : t("change")}
          </Button>
          <Button type="button" size="sm" variant="ghost" onClick={() => onChange(null, null)}>
            {t("remove")}
          </Button>
        </div>
      ) : null}

      {!productId || searchOpen ? (
        <div className="grid gap-2">
          <Input
            type="search"
            value={query}
            placeholder={t("search_placeholder")}
            onFocus={() => setSearchOpen(true)}
            onChange={(event) => {
              setQuery(event.target.value)
              setSearchOpen(true)
            }}
          />
          {searchOpen ? (
            <div className="max-h-56 overflow-y-auto rounded-md border" role="listbox" aria-label={label}>
              {loading ? <p className="p-3 text-sm text-muted-foreground">{t("loading")}</p> : null}
              {!loading && loadError ? <p className="p-3 text-sm text-destructive">{t("load_failed")}</p> : null}
              {!loading && !loadError && matches.length === 0 ? <p className="p-3 text-sm text-muted-foreground">{t("no_results")}</p> : null}
              {!loading
                ? matches.map((product) => (
                    <button
                      key={product.id}
                      type="button"
                      role="option"
                      aria-selected={product.id === productId}
                      className="flex w-full items-center gap-2 border-b p-2 text-start text-sm last:border-b-0 hover:bg-muted"
                      onClick={() => choose(product)}
                    >
                      <span className="min-w-0 flex-1 truncate">{product.name}</span>
                      {product.variants.length ? <span className="text-xs text-muted-foreground">{t("variants_count", { count: product.variants.length })}</span> : null}
                    </button>
                  ))
                : null}
            </div>
          ) : null}
        </div>
      ) : null}

      {variants.length > 0 ? (
        <div className="grid gap-1">
          <Label className="text-xs text-muted-foreground">{t("variant")}</Label>
          <select
            className="h-9 rounded-md border bg-background px-3 text-sm"
            value={variantId == null ? "" : String(variantId)}
            onChange={(event) => onChange(resolvedProduct, event.target.value ? Number(event.target.value) : null)}
          >
            <option value="">{t("any_variant")}</option>
            {variants.map((variant) => (
              <option key={variant.id} value={variant.id}>{variant.name}</option>
            ))}
          </select>
        </div>
      ) : variantId && variantName ? (
        <p className="text-xs text-muted-foreground">{t("variant")}: {variantName}</p>
      ) : null}
    </div>
  )
}
