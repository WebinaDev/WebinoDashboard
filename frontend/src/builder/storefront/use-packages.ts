"use client"

import { useEffect, useState } from "react"

import type { ShopProduct } from "@/builder/catalog"
import { addManyToCart, cartSnapshot, type CartLine } from "@/builder/cart"
import { api } from "@/lib/api"
import { notifyCart, quietApi } from "./session"

export type PublicPackageItem = {
  id: number
  product_id: number
  product_variant_id?: number | null
  qty: number
  name: string
  variant_name?: string | null
  slug?: string | null
  image_url?: string | null
  regular_price_minor: number
  price_minor: number
  regular_line_total_minor: number
  line_total_minor: number
  on_sale: boolean
  point_x?: number | null
  point_y?: number | null
  is_available?: boolean
}

export type PublicPackage = {
  id: number
  title: string
  slug?: string | null
  desktop_image?: string | null
  mobile_image?: string | null
  header_image?: string | null
  discount_type: "none" | "percentage" | "fixed" | "total"
  discount_value: number
  timer_ends_at?: string | null
  cta_label?: string | null
  sort_order: number
  items: PublicPackageItem[]
  regular_total_minor: number
  items_total_minor: number
  discount_minor: number
  final_total_minor: number
  discount_percent: number
  is_available: boolean
}

export type PublicPackageQuoteLine = {
  product_id: number
  product_variant_id?: number | null
  quantity: number
}

export type PublicPackageQuote = {
  package_discount_minor: number
  package_discount: { title?: string | null; label?: string | null } | null
  subtotal_minor: number
}

function object(value: unknown): Record<string, unknown> | null {
  return value && typeof value === "object" && !Array.isArray(value) ? (value as Record<string, unknown>) : null
}

function parseItem(value: unknown): PublicPackageItem | null {
  const row = object(value)
  if (!row) return null
  const productId = Number(row.product_id)
  if (!Number.isFinite(productId) || productId <= 0) return null
  return {
    id: Number(row.id) || productId,
    product_id: productId,
    product_variant_id: row.product_variant_id == null ? null : Number(row.product_variant_id) || null,
    qty: Math.max(1, Number(row.qty) || 1),
    name: String(row.name ?? ""),
    variant_name: row.variant_name == null ? null : String(row.variant_name),
    slug: row.slug == null ? null : String(row.slug),
    image_url: row.image_url == null ? null : String(row.image_url),
    regular_price_minor: Math.max(0, Number(row.regular_price_minor) || 0),
    price_minor: Math.max(0, Number(row.price_minor) || 0),
    regular_line_total_minor: Math.max(0, Number(row.regular_line_total_minor) || 0),
    line_total_minor: Math.max(0, Number(row.line_total_minor) || 0),
    on_sale: Boolean(row.on_sale),
    point_x: row.point_x == null ? null : Number(row.point_x),
    point_y: row.point_y == null ? null : Number(row.point_y),
    is_available: row.is_available == null ? true : Boolean(row.is_available),
  }
}

function parsePackage(value: unknown): PublicPackage | null {
  const row = object(value)
  if (!row || Number(row.id) <= 0) return null
  const items = Array.isArray(row.items) ? row.items.map(parseItem).filter((item): item is PublicPackageItem => item !== null) : []
  if (items.length === 0) return null
  const types: PublicPackage["discount_type"][] = ["none", "percentage", "fixed", "total"]
  const type = String(row.discount_type ?? "none") as PublicPackage["discount_type"]
  return {
    id: Number(row.id),
    title: String(row.title ?? ""),
    slug: row.slug == null ? null : String(row.slug),
    desktop_image: row.desktop_image == null ? null : String(row.desktop_image),
    mobile_image: row.mobile_image == null ? null : String(row.mobile_image),
    header_image: row.header_image == null ? null : String(row.header_image),
    discount_type: types.includes(type) ? type : "none",
    discount_value: Math.max(0, Number(row.discount_value) || 0),
    timer_ends_at: row.timer_ends_at == null ? null : String(row.timer_ends_at),
    cta_label: row.cta_label == null ? null : String(row.cta_label),
    sort_order: Number(row.sort_order) || 0,
    items,
    regular_total_minor: Math.max(0, Number(row.regular_total_minor) || 0),
    items_total_minor: Math.max(0, Number(row.items_total_minor) || 0),
    discount_minor: Math.max(0, Number(row.discount_minor) || 0),
    final_total_minor: Math.max(0, Number(row.final_total_minor) || 0),
    discount_percent: Math.max(0, Number(row.discount_percent) || 0),
    is_available: row.is_available == null ? true : Boolean(row.is_available),
  }
}

function parsePackages(value: unknown): PublicPackage[] {
  const outer = object(value)
  const data = object(outer?.data)
  const rows = Array.isArray(value)
    ? value
    : Array.isArray(data?.items)
      ? data.items
      : Array.isArray(outer?.items)
        ? outer.items
        : []
  return rows.map(parsePackage).filter((row): row is PublicPackage => row !== null)
}

let pending: Promise<PublicPackage[]> | null = null
let cached: { value: PublicPackage[]; expires: number } | null = null

export function fetchPublicPackages(): Promise<PublicPackage[]> {
  if (cached && cached.expires > Date.now()) return Promise.resolve(cached.value)
  if (!pending) {
    pending = api<unknown>("/api/v1/public/packages")
      .then(parsePackages)
      .catch(() => [])
      .then((items) => {
        cached = { value: items, expires: Date.now() + 20_000 }
        return items
      })
      .finally(() => {
        pending = null
      })
  }
  return pending
}

export function usePublicPackages(): { packages: PublicPackage[]; loading: boolean } {
  const [packages, setPackages] = useState<PublicPackage[]>([])
  const [loading, setLoading] = useState(true)
  useEffect(() => {
    let live = true
    void fetchPublicPackages().then((rows) => {
      if (live) {
        setPackages(rows)
        setLoading(false)
      }
    })
    return () => {
      live = false
    }
  }, [])
  return { packages, loading }
}

/** Server-priced package preview for a guest's local cart. */
export function usePublicPackageQuote(items: PublicPackageQuoteLine[], enabled = true): PublicPackageQuote | null {
  const valid = items.every((item) => Number.isSafeInteger(item.product_id) && item.product_id > 0
    && Number.isSafeInteger(item.quantity) && item.quantity > 0 && item.quantity <= 999
    && (item.product_variant_id == null || (Number.isSafeInteger(item.product_variant_id) && item.product_variant_id > 0)))
  const requestKey = enabled && valid && items.length > 0
    ? items.map((item) => `${item.product_id}:${item.product_variant_id ?? 0}:${item.quantity}`).join("|")
    : ""
  const [quote, setQuote] = useState<{ key: string; value: PublicPackageQuote } | null>(null)

  useEffect(() => {
    if (!requestKey) return

    let live = true
    const requestItems = requestKey.split("|").map((part) => {
      const [productId, variantId, quantity] = part.split(":").map(Number)
      return {
        product_id: productId,
        product_variant_id: variantId > 0 ? variantId : null,
        quantity,
      }
    })
    const timer = window.setTimeout(() => {
      void quietApi<unknown>("/api/v1/public/packages/quote", {
        method: "POST",
        json: { items: requestItems },
      }).then((result) => {
        if (!live || !result.ok) return
        const outer = object(result.data)
        const data = object(outer?.data) ?? outer
        if (!data) return
        const packageRow = object(data.package_discount)
        const value: PublicPackageQuote = {
          package_discount_minor: Math.max(0, Number(data.package_discount_minor ?? packageRow?.discount_minor) || 0),
          package_discount: packageRow ? {
            title: packageRow.title == null ? null : String(packageRow.title),
            label: packageRow.label == null ? null : String(packageRow.label),
          } : null,
          subtotal_minor: Math.max(0, Number(data.subtotal_minor) || 0),
        }
        setQuote({ key: requestKey, value })
      })
    }, 120)

    return () => {
      live = false
      window.clearTimeout(timer)
    }
  }, [requestKey])

  return quote?.key === requestKey ? quote.value : null
}

/** Seconds until the package offer expires; null means the merchant set no timer. */
export function usePackageTimeRemaining(endsAt?: string | null): number | null {
  const [now, setNow] = useState<number | null>(null)
  const end = endsAt ? new Date(endsAt).getTime() : Number.NaN
  useEffect(() => {
    if (!Number.isFinite(end)) return
    const tick = () => setNow(Date.now())
    const initial = window.setTimeout(tick, 0)
    const timer = window.setInterval(tick, 1000)
    return () => {
      window.clearTimeout(initial)
      window.clearInterval(timer)
    }
  }, [end])
  return Number.isFinite(end) && now !== null ? Math.max(0, Math.ceil((end - now) / 1000)) : null
}

/** Bridge a server package item into the cart action's existing catalog contract. */
export function packageCartProduct(item: PublicPackageItem): ShopProduct {
  const hasVariant = Number(item.product_variant_id) > 0
  const variant = hasVariant
    ? {
        id: Number(item.product_variant_id),
        name: item.variant_name || "",
        price: item.price_minor,
        compare: item.regular_price_minor > item.price_minor ? item.regular_price_minor : undefined,
        image: item.image_url,
        stock: null,
        inStock: true,
      }
    : null
  return {
    id: item.product_id,
    slug: item.slug || String(item.product_id),
    name: item.name,
    price: item.price_minor,
    compare: item.regular_price_minor > item.price_minor ? item.regular_price_minor : undefined,
    tone: "rose",
    category: "",
    categorySlug: "",
    brand: "",
    brandSlug: "",
    image: item.image_url,
    images: item.image_url ? [item.image_url] : [],
    description: "",
    live: true,
    inStock: true,
    variants: variant ? [variant] : [],
    installments: [],
    faqs: [],
  }
}

function packageRequestKey(): string {
  if (typeof crypto !== "undefined" && typeof crypto.randomUUID === "function") return crypto.randomUUID()
  return `${Date.now()}.${Math.random().toString(36).slice(2)}`
}

/**
 * Add a package in one operation. Signed-in carts use the transactional package endpoint;
 * guest carts first ask the server to resolve current products, variants, prices and stock,
 * then commit the entire batch with one localStorage write.
 */
export async function addPublicPackageToCart(bundle: PublicPackage): Promise<boolean> {
  const idempotencyKey = packageRequestKey()
  const serverPath = `/api/v1/cart/packages/${encodeURIComponent(String(bundle.id))}`
  const serverBody = { idempotency_key: idempotencyKey }
  let serverResult = await quietApi<unknown>(serverPath, { method: "POST", json: serverBody })
  if (!serverResult.ok && (serverResult.status === 0 || serverResult.status >= 500)) {
    await new Promise((resolve) => setTimeout(resolve, 350))
    serverResult = await quietApi<unknown>(serverPath, { method: "POST", json: serverBody })
  }
  if (serverResult.ok) {
    notifyCart()
    return true
  }
  if (serverResult.status !== 401 && serverResult.status !== 403) return false

  const current = cartSnapshot().filter((line) => Number(line.productId) > 0)
  const prepared = await quietApi<unknown>("/api/v1/public/packages/cart-prepare", {
    method: "POST",
    json: {
      package_id: bundle.id,
      cart_items: current.map((line) => ({
        product_id: line.productId,
        product_variant_id: line.variantId ?? null,
        quantity: line.qty,
      })),
    },
  })
  if (!prepared.ok) return false

  const root = object(prepared.data)
  const data = object(root?.data) ?? root
  const rows = Array.isArray(data?.items) ? data.items : []
  if (rows.length === 0) return false

  const additions: Array<{ line: Omit<CartLine, "qty">; qty: number }> = []
  for (const value of rows) {
    const row = object(value)
    const productId = Number(row?.product_id)
    const quantity = Number(row?.quantity ?? row?.qty)
    const price = Number(row?.price_minor)
    const regular = Number(row?.regular_price_minor)
    if (!row || !Number.isSafeInteger(productId) || productId < 1
      || !Number.isSafeInteger(quantity) || quantity < 1 || quantity > 999
      || !Number.isSafeInteger(price) || price < 0
      || !Number.isSafeInteger(regular) || regular < 0) {
      return false
    }
    const variantId = row.product_variant_id == null ? null : Number(row.product_variant_id)
    additions.push({
      qty: quantity,
      line: {
        slug: String(row.slug || productId),
        name: String(row.name || ""),
        price,
        ...(regular > price ? { compare: regular } : {}),
        tone: "rose",
        image: row.image_url == null ? null : String(row.image_url),
        productId,
        ...(variantId && Number.isSafeInteger(variantId) && variantId > 0
          ? { variantId, variantName: row.variant_name == null ? "" : String(row.variant_name) }
          : {}),
      },
    })
  }

  try {
    addManyToCart(additions)
    notifyCart()
    return true
  } catch {
    return false
  }
}
