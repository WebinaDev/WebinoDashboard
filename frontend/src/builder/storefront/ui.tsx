"use client"

import { useBuilderMoney } from "../money"
import { footerMenuSlugs } from "../registry-nav-menus"
import { filterNavItems, navItemsToLinks, useFooterMenuColumns, useNavMenuItems } from "@/lib/nav-menus"
import { NavHeaderItem, NavItemLink } from "@/themes/ecommerce-classic/components/ClassicNavMenu"
import { InstallmentBadges } from "../../../modules/commerce/components/payments/InstallmentBadges"
import { trackAnalyticsEvent } from "@/lib/analytics-track"

import { ArrowLeft, Minus, Moon, Plus, Search, ShieldCheck, ShoppingBag, Sun, Trash2, Truck, UserRound } from "lucide-react"
import { useLocale, useTranslations } from "next-intl"
import dynamic from "next/dynamic"
import Link from "next/link"
import { useRouter, useSearchParams } from "next/navigation"
import { createContext, useContext, useEffect, useMemo, useState, useSyncExternalStore } from "react"

import { ApiError, api } from "@/lib/api"
import { formatDate, formatNumber, normalizeUiLocale, toLatinDigits, toLocaleDigits } from "@/lib/locale"

import { cartCount, cartLineKey, cartServerSnapshot, cartSnapshot, clearCart, setQty, subscribeCart } from "../cart"
import { toneClass, mapApiProduct, productCardSrcSet, type ShopProduct } from "../catalog"
import { parseLinks, propBool, propStr } from "../props"
import type { WidgetNode } from "../types"
import { addShopItem, removeServerLine, serverLinePrice, setServerLineQty, syncGuestCart, useGuestCheckoutAllowed, useServerCart } from "./actions"
import { SteppedCheckoutGate } from "./stepped-checkout"
import { VariantPicker, useVariantSelection } from "./variant-picker"
import { StoreMobileAccessBar, parseAccessBar, useSplitLines } from "./vivid-access-bar"
import { useStoreScheme } from "./store-scheme"
import { Img } from "../render/img"
// Live search and the drawer are opt-in and heavy: separate chunks, loaded only when a header enables them.
const StoreLiveSearch = dynamic(() => import("./vivid-chrome").then((m) => m.StoreLiveSearch), { ssr: false, loading: () => <div className="wsx-ph" aria-hidden /> })
const StoreMobileDrawer = dynamic(() => import("./vivid-chrome").then((m) => m.StoreMobileDrawer), { ssr: false })
import { useGatewayLabel } from "@/lib/gateway-label"
import { CartAddedModal, type CartAddedPayload } from "./cart-added-modal"
import { ProductPriceHistory } from "./storefront-extras"
import {
  StorefrontAccountShell,
  StorefrontBreadcrumbs,
  StorefrontMegaMenuPanel,
  StorefrontMobileNav,
  StorefrontTopBar,
  MobileNavToggle,
  StockAlertForm,
} from "./storefront-chrome"
import { quietApi } from "./session"
import { useCatalog } from "./use-catalog"
import { useProductSeed } from "./product-seed"
import { sanitizeBuilderHtml } from "@/builder/render/sanitize-html"
import { useIsClassicSkin } from "../render/runtime"
import { ClassicFilters } from "@/themes/ecommerce-classic/components/ClassicArchive"
import { ClassicCart, ClassicCheckoutSteps } from "@/themes/ecommerce-classic/components/ClassicCart"
import { ClassicCheckout, checkoutFieldOrder, isValidIranNationalId } from "@/themes/ecommerce-classic/components/ClassicCheckout"
import { useClassicThemeSettings } from "@/themes/shared/site-branding-context"
import { ClassicFooter } from "@/themes/ecommerce-classic/components/ClassicFooter"
import { CLASSIC_NAV, ClassicHeader } from "@/themes/ecommerce-classic/components/ClassicHeader"
import { ClassicProduct } from "@/themes/ecommerce-classic/components/ClassicProduct"
import { ClassicProductCard } from "@/themes/ecommerce-classic/components/ClassicProductCard"
import { gatewayBrandSrc, shippingBrandSrc } from "@/lib/checkout-brands"

const NAV = [
  { label: "خانه", href: "/" },
  { label: "فروشگاه", href: "/shop" },
  { label: "تازه‌ها", href: "/shop?sort=new" },
  { label: "مجله", href: "/blog" },
  { label: "درباره", href: "/about" },
]

const useMoney = () => useBuilderMoney()

function digits(value: number, locale: string) {
  return formatNumber(value, normalizeUiLocale(locale))
}

function DefaultStoreProductCard({ product }: { product: ShopProduct }) {
  const money = useMoney()
  const tCart = useTranslations("cart")
  const t = useTranslations("storefront")
  const locale = useLocale()
  const [liked, setLiked] = useState(false)
  const [note, setNote] = useState("")
  const [atcOpen, setAtcOpen] = useState(false)
  const [atcItem, setAtcItem] = useState<CartAddedPayload | null>(null)
  const [atcError, setAtcError] = useState<string | null>(null)
  const off =
    product.compare && product.compare > product.price
      ? Math.round((1 - product.price / product.compare) * 100)
      : 0
  return (
    <article className="sf-card sf-product-card relative flex flex-col p-3 transition hover:-translate-y-0.5">
      <div className="relative aspect-square overflow-hidden rounded-2xl bg-muted">
        {product.image ? (
          <img src={product.image} {...productCardSrcSet(product)} alt={product.name} className="h-full w-full object-cover" loading="lazy" decoding="async" />
        ) : (
          <div className={`grid h-full w-full place-items-center bg-gradient-to-br ${toneClass(product.tone)}`}>
            <span className="text-xs font-bold text-foreground/70">{product.brand}</span>
          </div>
        )}
        <button
          type="button"
          aria-label={t("favorite")}
          className="absolute end-2 top-2 z-10 grid size-8 place-items-center rounded-full bg-card text-foreground"
          onClick={() => {
            setLiked((value) => !value)
            if (product.id) {
              void quietApi(`/api/v1/account/favorites/${product.id}`, { method: "POST" })
            }
          }}
        >
          <span className={liked ? "text-destructive" : ""}>♥</span>
        </button>
        {off > 0 ? (
          <span className="sf-sale absolute start-2 top-2 rounded-full px-2 py-0.5 text-[11px] font-bold">
            {digits(off, locale)}٪
          </span>
        ) : null}
        {!product.inStock ? (
          <span className="absolute inset-x-2 bottom-2 rounded-full bg-foreground/80 px-2 py-1 text-center text-[11px] font-bold text-background">
            {t("stock_out")}
          </span>
        ) : null}
        {product.isNew ? (
          <span className="absolute bottom-2 start-2 rounded-full bg-primary px-2 py-0.5 text-[10px] font-bold text-primary-foreground">جدید</span>
        ) : null}
      </div>
      <h3 className="mt-3 line-clamp-2 min-h-10 text-sm font-bold">
        {/* Stretched link: the whole card opens the product; buttons sit above it (z-10). */}
        <Link href={`/product/${product.slug}`} className="after:absolute after:inset-0 after:z-[1] after:rounded-[inherit] after:content-['']">{product.name}</Link>
      </h3>
      <p className="mt-1 text-xs text-primary">{product.brand}</p>
      <div className="mt-auto flex items-end justify-between gap-2 pt-3">
        <div>
          <div className="text-sm font-bold">{money(product.price, product.compare || null)}</div>
        </div>
        <button
          type="button"
          disabled={!product.inStock}
          className="sf-add-icon relative z-10"
          aria-label={tCart("add_to_cart")}
          title={tCart("add_to_cart")}
          onClick={() => {
            // Variable products: the customer picks size/colour on the product page first.
            if (product.variants.length > 0) {
              window.location.assign(`/product/${product.slug}`)
              return
            }
            void addShopItem(product).then((result) => {
              if (result === "error") {
                setAtcError(t("add_failed"))
                setAtcItem(null)
                setAtcOpen(true)
                setNote(t("add_failed"))
                return
              }
              setNote("")
              setAtcError(null)
              setAtcItem({
                name: product.name,
                image: product.image,
                priceLabel: money(product.price),
                quantity: 1,
              })
              setAtcOpen(true)
            })
          }}
        >
          <ShoppingBag className="size-4" aria-hidden />
          <span className="sf-sr-only">{tCart("add_to_cart")}</span>
        </button>
      </div>
      {note ? <p className="mt-2 text-xs text-destructive">{note}</p> : null}
      <CartAddedModal open={atcOpen} item={atcItem} error={atcError} onClose={() => setAtcOpen(false)} />
    </article>
  )
}

function DefaultStoreFilters({ editing }: { editing: boolean }) {
  const router = useRouter()
  const params = useSearchParams()
  const catalog = useCatalog(12)
  const t = useTranslations("storefront")
  const category = params.get("category") ?? ""
  const brand = params.get("brand") ?? ""
  const inStock = params.get("in_stock") === "1"
  const onSale = params.get("on_sale") === "1"

  function setParam(key: string, value: string) {
    if (editing) return
    const next = new URLSearchParams(params.toString())
    if (!value || next.get(key) === value) next.delete(key)
    else next.set(key, value)
    next.delete("page")
    router.replace(`?${next.toString()}`, { scroll: false })
  }

  return (
    <aside className="sf-filters sf-card p-4">
      <div className="mb-3 text-sm font-bold">{t("filters")}</div>
      <details open className="border-b border-border py-2">
        <summary className="cursor-pointer text-sm font-semibold">{t("category")}</summary>
        <div className="mt-2 grid gap-1">
          {catalog.categories.map((item) => (
            <button
              key={item.slug}
              type="button"
              onClick={() => setParam("category", item.slug)}
              className={`rounded-xl px-2 py-1 text-start text-sm ${category === item.slug ? "bg-muted font-bold text-primary" : ""}`}
            >
              {item.name}
            </button>
          ))}
        </div>
      </details>
      <details open className="border-b border-border py-2">
        <summary className="cursor-pointer text-sm font-semibold">{t("brand")}</summary>
        <div className="mt-2 grid gap-1">
          {catalog.brands.map((item) => (
            <label key={item.slug} className="flex items-center justify-between gap-2 text-sm">
              <span>{item.name}</span>
              <input type="checkbox" checked={brand === item.slug} onChange={() => setParam("brand", item.slug)} />
            </label>
          ))}
        </div>
      </details>
      <label className="mt-3 flex items-center justify-between text-sm">
        <span>{t("in_stock")}</span>
        <input type="checkbox" checked={inStock} onChange={() => setParam("in_stock", inStock ? "" : "1")} />
      </label>
      <label className="mt-2 flex items-center justify-between text-sm">
        <span>{t("on_sale")}</span>
        <input type="checkbox" checked={onSale} onChange={() => setParam("on_sale", onSale ? "" : "1")} />
      </label>
    </aside>
  )
}

function DefaultStorefrontProduct({ slug, editing }: { slug?: string; editing: boolean }) {
  const money = useMoney()
  const t = useTranslations("storefront")
  const tCart = useTranslations("cart")
  const locale = useLocale()
  const catalog = useCatalog(8)
  const seeded = useProductSeed(slug)
  const [remote, setRemote] = useState<ShopProduct | null | undefined>(undefined)
  const [qty, setQuantity] = useState(1)
  const [image, setImage] = useState(0)
  const [tab, setTab] = useState("desc")
  const [note, setNote] = useState("")
  const [atcOpen, setAtcOpen] = useState(false)
  const [atcItem, setAtcItem] = useState<CartAddedPayload | null>(null)
  const [atcError, setAtcError] = useState<string | null>(null)
  const { auth } = useServerCart()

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
        if (!json?.data || typeof json.data !== "object") {
          setRemote(null)
          return
        }
        setRemote(mapApiProduct(json.data, 0))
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
    if (editing || !product?.id) return
    trackAnalyticsEvent("product_view", { productId: product.id })
  }, [editing, product?.id])
  const variantList = useMemo(() => product?.variants ?? [], [product])
  // Item endpoint ships the merchant's attribute rows (players, playtime, …) — the «مشخصات» tab
  // used to render variants only, so stores with plain products showed an empty tab.
  const specRows = useMemo(
    () => (product?.attributes ?? []).filter((row) => row.label && row.value),
    [product],
  )
  const selection = useVariantSelection(variantList)
  const variant = selection.variant
  const gallery = product?.images.length ? product.images : product?.image ? [product.image] : []
  const activeImage = variant?.image || gallery[image] || product?.image
  const blocked = !product?.inStock || (variant ? !variant.inStock : false)

  if (!product) {
    return <p className="sf-card p-8 text-center text-sm">{t("empty_none")}</p>
  }

  function add() {
    if (editing || blocked) return
    trackAnalyticsEvent("add_to_cart", { productId: product.id })
    if (product.variants.length > 0 && !variant) {
      setNote("لطفاً مدل محصول را انتخاب کنید.")
      return
    }
    void addShopItem(product as ShopProduct, qty, variant?.id ?? null).then((result) => {
      if (result === "error") {
        setNote(t("add_failed"))
        setAtcError(t("add_failed"))
        setAtcItem(null)
        setAtcOpen(true)
        return
      }
      setNote("")
      setAtcError(null)
      setAtcItem({
        name: product.name,
        image: activeImage || product.image,
        priceLabel: money(variant && variant.price > 0 ? variant.price : product.price),
        quantity: qty,
      })
      setAtcOpen(true)
    })
  }

  return (
    <div className="sf-pdp-shell mx-auto max-w-6xl px-4 py-6">
      <StorefrontBreadcrumbs
        items={[
          { label: t("categories"), href: "/shop" },
          { label: product.category, href: product.categorySlug ? `/shop?category=${product.categorySlug}` : "/shop" },
          { label: product.name },
        ]}
      />
    <div className="sf-pdp grid gap-6 lg:grid-cols-12">
      <div className="lg:col-span-5">
        <div className="aspect-square overflow-hidden rounded-[28px] border border-border bg-card">
          {activeImage ? (
            <img src={activeImage} alt={product.name} className="h-full w-full object-cover" />
          ) : (
            <div className={`grid h-full w-full place-items-center bg-gradient-to-br ${toneClass(product.tone)}`}>
              <span className="font-bold text-foreground/70">{product.brand}</span>
            </div>
          )}
        </div>
        {gallery.length > 1 ? (
          <div className="mt-3 flex gap-2 overflow-x-auto">
            {gallery.map((src, index) => (
              <button
                key={src + index}
                type="button"
                onClick={() => setImage(index)}
                className={`h-16 w-16 overflow-hidden rounded-2xl border ${index === image ? "border-primary" : "border-border"}`}
              >
                <img src={src} alt="" className="h-full w-full object-cover" />
              </button>
            ))}
          </div>
        ) : null}
      </div>
      <div className="lg:col-span-7">
        <p className="text-xs font-semibold text-primary">{product.brand}</p>
        <h1 className="mt-1 text-2xl font-bold md:text-3xl">{product.name}</h1>
        <p className="mt-2 text-sm text-muted-foreground">{product.inStock ? t("stock_in") : t("stock_out")}</p>
        {!product.inStock ? <StockAlertForm slug={product.slug} /> : null}
        <div className="mt-4 flex items-end gap-3">
          <div className="text-2xl font-bold">
            {money(variant?.price || product.price, (variant ? variant.compare : product.compare) || null)}
          </div>
        </div>
        {product.cashPrice && product.cashPrice !== product.price ? (
          <p className="mt-2 text-sm text-muted-foreground">{t("cash_hint", { amount: money.text(product.cashPrice) })}</p>
        ) : null}
        <InstallmentBadges productId={product.id} amountMinor={product.price} />
        {product.variants.length ? (
          <div className="mt-4">
            <VariantPicker variants={product.variants} selection={selection} title="انتخاب مدل" titleClass="text-sm font-bold" />
            {variant && typeof variant.stock === "number" ? <p className="mt-1 text-xs text-muted-foreground">{variant.inStock ? t("stock_in") : t("stock_out")}</p> : null}
          </div>
        ) : null}
        {product.installments.length ? (
          <div className="sf-muted mt-4 rounded-3xl p-4">
            <div className="text-sm font-bold">{t("installment_title")}</div>
            <ul className="mt-2 grid gap-1 text-sm">
              {product.installments.map((plan) => (
                <li key={plan.months}>{t("installment_row", { months: digits(plan.months, locale), amount: money.text(plan.monthly) })}</li>
              ))}
            </ul>
          </div>
        ) : null}
        <div className="mt-4 hidden items-center gap-3 md:flex">
          <QtyControl qty={qty} onChange={setQuantity} />
          <button type="button" disabled={editing || blocked} onClick={add} className="rounded-full bg-primary px-6 py-2.5 text-sm font-bold text-primary-foreground disabled:opacity-50">
            {tCart("add_to_cart")}
          </button>
          {product.id && auth === "auth" ? (
            <button
              type="button"
              className="rounded-full border border-border px-4 py-2.5 text-sm font-semibold"
              onClick={() => void quietApi(`/api/v1/cart/items/${product.id}/save-for-later`, { method: "POST" })}
            >
              {t("save_for_later")}
            </button>
          ) : null}
        </div>
        {note ? <p className="mt-2 text-xs text-muted-foreground">{note}</p> : null}
        <CartAddedModal open={atcOpen} item={atcItem} error={atcError} onClose={() => setAtcOpen(false)} />
        <div className="mt-3 flex flex-wrap gap-2">
          {product.id ? (
            <button
              type="button"
              className="rounded-full border border-border px-4 py-2 text-xs font-semibold"
              onClick={() => void quietApi(`/api/v1/public/compare/products/${product.id}`, { method: "POST" })}
            >
              {t("compare_add")}
            </button>
          ) : null}
          <Link href="/compare" className="rounded-full bg-muted px-4 py-2 text-xs font-semibold">
            {t("compare_title")}
          </Link>
        </div>
        <ProductPriceHistory slug={product.slug} />
        <div className="mt-6 flex gap-2 border-b border-border">
          {(
            [
              ["desc", t("tab_desc")],
              ["spec", t("tab_spec")],
              ["faq", t("tab_faq")],
            ] as const
          ).map(([id, label]) => (
            <button key={id} type="button" onClick={() => setTab(id)} className={`px-3 py-2 text-sm font-semibold ${tab === id ? "border-b-2 border-primary" : "text-muted-foreground"}`}>
              {label}
            </button>
          ))}
        </div>
        <div className="py-4 text-sm leading-7 text-foreground/80">
          {tab === "spec" ? (
            specRows.length || product.variants.length ? (
              <div className="grid gap-4">
                {specRows.length ? (
                  <dl className="sf-spec grid gap-x-6 gap-y-0 sm:grid-cols-2">
                    {specRows.map((row) => (
                      <div key={row.label} className="flex items-baseline justify-between gap-3 border-b border-border py-2">
                        <dt className="text-xs font-semibold text-muted-foreground">{row.label}</dt>
                        <dd className="text-sm font-medium text-foreground">{row.value}</dd>
                      </div>
                    ))}
                  </dl>
                ) : null}
                {product.variants.length ? (
                  <ul className="grid gap-2">
                    {product.variants.map((item) => (
                      <li key={item.id} className="flex justify-between gap-3 border-b border-border py-1">
                        <span>{item.name}</span>
                        <span>{item.inStock ? t("stock_in") : t("stock_out")}</span>
                      </li>
                    ))}
                  </ul>
                ) : null}
              </div>
            ) : (
              t("spec_empty")
            )
          ) : tab === "faq" ? (
            product.faqs?.length ? (
              <ul className="grid gap-3">
                {product.faqs.map((row) => (
                  <li key={row.question} className="rounded-2xl bg-muted p-3">
                    <div className="font-bold">{row.question}</div>
                    <div className="mt-1 text-muted-foreground">{row.answer}</div>
                  </li>
                ))}
              </ul>
            ) : (
              t("faq_empty")
            )
          ) : product.description ? (
            <div
              className="prose max-w-none text-foreground"
              dangerouslySetInnerHTML={{ __html: sanitizeBuilderHtml(product.description) }}
            />
          ) : (
            t("empty_none")
          )}
        </div>
      </div>
      <div className="sf-sticky-cta md:hidden">
        <div>
          <div className="text-xs text-muted-foreground">{product.inStock ? t("stock_in") : t("stock_out")}</div>
          <div className="font-bold">{money(product.price)}</div>
        </div>
        <button type="button" disabled={editing || blocked} onClick={add} className="rounded-full bg-primary px-5 py-2.5 text-sm font-bold text-primary-foreground disabled:opacity-50">
          {tCart("add_to_cart")}
        </button>
      </div>
    </div>
    </div>
  )
}

function QtyControl({ qty, onChange }: { qty: number; onChange: (qty: number) => void }) {
  const t = useTranslations("storefront")
  const locale = useLocale()
  return (
    <div className="flex items-center rounded-full border border-border">
      <button type="button" className="px-3 py-2" aria-label={t("qty_dec")} onClick={() => onChange(Math.max(1, qty - 1))}>
        −
      </button>
      <span className="w-8 text-center text-sm font-bold">{digits(qty, locale)}</span>
      <button type="button" className="px-3 py-2" aria-label={t("qty_inc")} onClick={() => onChange(Math.min(99, qty + 1))}>
        +
      </button>
    </div>
  )
}

function CartQtyStepper({ value, onChange, label }: { value: number; onChange: (next: number) => void; label: string }) {
  const locale = useLocale()
  return (
    <div className="sf-qty" role="group" aria-label={label}>
      <button type="button" onClick={() => onChange(value + 1)} aria-label="زیاد کردن" disabled={value >= 99}>
        <Plus className="size-3.5" aria-hidden />
      </button>
      <span aria-live="polite">{toLocaleDigits(String(value), locale)}</span>
      <button type="button" onClick={() => onChange(value - 1)} aria-label="کم کردن" disabled={value <= 1}>
        <Minus className="size-3.5" aria-hidden />
      </button>
    </div>
  )
}

function CartEmptyState() {
  const { emptyText } = useContext(CartTextsContext)
  const text = emptyText === undefined ? "سبد خریدت خالیه؛ یه سر به فروشگاه بزن." : emptyText
  return (
    <div className="sf-cart-empty">
      <span className="sf-cart-empty__icon" aria-hidden>
        <ShoppingBag className="size-8" />
      </span>
      <h2>سبد خرید شما خالی است</h2>
      {text ? <p>{text}</p> : null}
      <Link href="/shop" className="sf-cart-empty__cta">
        رفتن به فروشگاه
      </Link>
    </div>
  )
}

function CartSummary({
  itemsTotal,
  discount,
  total,
  checkoutHref,
  checkoutLabel,
  onClear,
  note,
}: {
  itemsTotal: number
  discount: number
  total: number
  checkoutHref: string
  checkoutLabel: string
  onClear?: () => void
  note?: string
}) {
  const money = useMoney()
  return (
    <aside className="sf-cart-summary">
      <h3 className="sf-cart-summary__title">خلاصه سفارش</h3>
      <dl className="sf-cart-summary__rows">
        <div>
          <dt>قیمت کالاها</dt>
          <dd>{money(itemsTotal)}</dd>
        </div>
        {discount > 0 ? (
          <div className="is-discount">
            <dt>تخفیف کالاها</dt>
            <dd>{money(discount)}</dd>
          </div>
        ) : null}
        <div className="is-total">
          <dt>جمع سبد خرید</dt>
          <dd>{money(total)}</dd>
        </div>
      </dl>
      {note ? <p className="sf-cart-summary__note">{note}</p> : null}
      <Link href={checkoutHref} className="sf-cart-summary__cta">
        {checkoutLabel}
        <ArrowLeft className="size-4" aria-hidden />
      </Link>
      <Link href="/shop" className="sf-cart-summary__back">
        ادامه خرید
      </Link>
      <CartSummaryTrust />
      {onClear ? (
        <button type="button" className="sf-cart-summary__clear" onClick={onClear}>
          خالی کردن سبد
        </button>
      ) : null}
    </aside>
  )
}

/* Cart texts: `lineBadges` (chips under each cart line) and `summaryTrust` (list under the cart summary) come from
 * the cart-lines widget props, one entry per line. Unset keeps the legacy defaults; an empty string hides them. */
const CartTextsContext = createContext<{ lineBadges?: string; summaryTrust?: string; emptyText?: string }>({})

function cartTextLines(value: string | undefined, fallback: string[]): string[] {
  if (typeof value !== "string") return fallback
  return value.split("\n").map((line) => line.trim()).filter(Boolean)
}

function CartLineChips() {
  const { lineBadges } = useContext(CartTextsContext)
  const items = cartTextLines(lineBadges, ["اصالت کالا", "ارسال مارس"])
  if (!items.length) return null
  return (
    <ul className="sf-cart-line__chips">
      {items.map((text, i) => (
        <li key={i}>
          {i % 2 === 0 ? <ShieldCheck className="size-3.5" aria-hidden /> : <Truck className="size-3.5" aria-hidden />}
          {text}
        </li>
      ))}
    </ul>
  )
}

function CartSummaryTrust() {
  const { summaryTrust } = useContext(CartTextsContext)
  const items = cartTextLines(summaryTrust, ["ضمانت اصالت کالا", "ارسال به سراسر ایران"])
  if (!items.length) return null
  return (
    <ul className="sf-cart-summary__trust">
      {items.map((text, i) => (
        <li key={i}>
          {i % 2 === 0 ? <ShieldCheck className="size-4" aria-hidden /> : <Truck className="size-4" aria-hidden />}
          {text}
        </li>
      ))}
    </ul>
  )
}

function DefaultStorefrontCart() {
  const money = useMoney()
  const t = useTranslations("storefront")
  const tCart = useTranslations("cart")
  const locale = useLocale()
  const local = useSyncExternalStore(subscribeCart, cartSnapshot, cartServerSnapshot)
  const { cart, auth } = useServerCart()
  const guestAllowed = useGuestCheckoutAllowed()
  // Optimistic quantities so the stepper feels instant while the server round-trip runs.
  const [pendingQty, setPendingQty] = useState<Record<string, number>>({})
  const lines = cart?.items ?? []
  const pricing = cart?.pricing

  if (auth === "loading") {
    return <div className="sf-card p-8 text-center text-sm text-muted-foreground">{t("loading")}</div>
  }

  if (auth === "auth") {
    if (!lines.length) return <CartEmptyState />
    const total = pricing?.subtotal_minor ?? lines.reduce((sum, line) => sum + line.product.price_minor * line.quantity, 0)
    const discount = lines.reduce((sum, line) => {
      const { price, regular } = serverLinePrice(cart, line)
      return sum + (regular > price ? (regular - price) * line.quantity : 0)
    }, 0)
    const itemsTotal = total + discount
    const count = lines.reduce((sum, line) => sum + line.quantity, 0)
    return (
      <div className="sf-cart-page">
        <header className="sf-cart-head">
          <h1>سبد خرید</h1>
          <span>{toLocaleDigits(String(count), locale)} کالا</span>
        </header>
        <div className="sf-cart-layout">
          <div className="sf-cart-lines">
            {lines.map((line) => {
              const { price, regular } = serverLinePrice(cart, line)
              const qty = pendingQty[`s${line.id}`] ?? line.quantity
              const image = line.product.cover_image_url || line.product.image_url
              return (
                <article key={line.id} className="sf-cart-line">
                  <Link href={line.product.slug ? `/product/${line.product.slug}` : "/shop"} className="sf-cart-line__media">
                    {image ? <img src={image} alt={line.product.name} loading="lazy" /> : <span className="sf-cart-line__ph" aria-hidden />}
                  </Link>
                  <div className="sf-cart-line__body">
                    <Link href={line.product.slug ? `/product/${line.product.slug}` : "/shop"} className="sf-cart-line__name">
                      {line.product.name}
                    </Link>
                    {line.variant?.name ? <p className="sf-cart-line__variant">{line.variant.name}</p> : null}
                    <CartLineChips />
                    <div className="sf-cart-line__price">
                      {money(price, regular || null)}
                    </div>
                  </div>
                  <div className="sf-cart-line__side">
                    <CartQtyStepper
                      value={qty}
                      label={tCart("quantity")}
                      onChange={(next) => {
                        const clamped = Math.max(1, Math.min(99, next))
                        setPendingQty((prev) => ({ ...prev, [`s${line.id}`]: clamped }))
                        void setServerLineQty(line.id, clamped).then(() => {
                          setPendingQty((prev) => {
                            const copy = { ...prev }
                            delete copy[`s${line.id}`]
                            return copy
                          })
                        })
                      }}
                    />
                    <button
                      type="button"
                      className="sf-cart-line__remove"
                      aria-label={`حذف ${line.product.name}`}
                      onClick={() => void removeServerLine(line.id)}
                    >
                      <Trash2 className="size-4" aria-hidden />
                      <span>حذف</span>
                    </button>
                  </div>
                </article>
              )
            })}
          </div>
          <CartSummary
            itemsTotal={itemsTotal}
            discount={discount}
            total={total}
            checkoutHref="/checkout"
            checkoutLabel="ثبت سفارش"
            note={pricing?.purchase_type === "installment" && pricing.installment_monthly_minor
              ? t("installment_row", {
                  months: digits(pricing.installment_months ?? 0, locale),
                  amount: money.text(pricing.installment_monthly_minor),
                })
              : undefined}
          />
        </div>
        <div className="sf-cart-mobilebar">
          <div>
            <span>جمع سبد</span>
            <strong>{money(total)}</strong>
          </div>
          <Link href="/checkout">ثبت سفارش</Link>
        </div>
      </div>
    )
  }

  const total = local.reduce((sum, line) => sum + line.price * line.qty, 0)
  if (!local.length) return <CartEmptyState />
  const discount = local.reduce((sum, line) => sum + (line.compare && line.compare > line.price ? (line.compare - line.price) * line.qty : 0), 0)
  const count = local.reduce((sum, line) => sum + line.qty, 0)
  const checkoutHref = guestAllowed ? "/checkout" : `/login?next=${encodeURIComponent("/checkout")}`
  return (
    <div className="sf-cart-page">
      <header className="sf-cart-head">
        <h1>سبد خرید</h1>
        <span>{toLocaleDigits(String(count), locale)} کالا</span>
      </header>
      <div className="sf-cart-layout">
        <div className="sf-cart-lines">
          <p className="sf-cart-guestnote">{t("guest_note")}</p>
          {local.map((line) => {
            const key = cartLineKey(line)
            const qty = pendingQty[`l${key}`] ?? line.qty
            return (
              <article key={key} className="sf-cart-line">
                <Link href={`/product/${line.slug}`} className="sf-cart-line__media">
                  {line.image ? <img src={line.image} alt={line.name} loading="lazy" /> : <span className="sf-cart-line__ph" aria-hidden />}
                </Link>
                <div className="sf-cart-line__body">
                  <Link href={`/product/${line.slug}`} className="sf-cart-line__name">
                    {line.name}
                  </Link>
                  {line.variantName ? <p className="sf-cart-line__variant">{line.variantName}</p> : null}
                  <CartLineChips />
                  <div className="sf-cart-line__price">{money(line.price, line.compare || null)}</div>
                </div>
                <div className="sf-cart-line__side">
                  <CartQtyStepper
                    value={qty}
                    label={tCart("quantity")}
                    onChange={(next) => {
                      const clamped = Math.max(1, Math.min(99, next))
                      setPendingQty((prev) => ({ ...prev, [`l${key}`]: clamped }))
                      setQty(key, clamped)
                    }}
                  />
                  <button
                    type="button"
                    className="sf-cart-line__remove"
                    aria-label={`حذف ${line.name}`}
                    onClick={() => setQty(key, 0)}
                  >
                    <Trash2 className="size-4" aria-hidden />
                    <span>حذف</span>
                  </button>
                </div>
              </article>
            )
          })}
        </div>
        <CartSummary
          itemsTotal={total + discount}
          discount={discount}
          total={total}
          checkoutHref={checkoutHref}
          checkoutLabel={guestAllowed ? "ثبت سفارش" : t("login_checkout")}
          onClear={() => clearCart()}
        />
      </div>
      <div className="sf-cart-mobilebar">
        <div>
          <span>جمع سبد</span>
          <strong>{money(total)}</strong>
        </div>
        <Link href={checkoutHref}>{guestAllowed ? "ثبت سفارش" : "ورود و ادامه"}</Link>
      </div>
    </div>
  )
}

type Gateway = {
  id: string
  title?: string
  logo_url?: string | null
  cash_enabled?: boolean
  installment_enabled?: boolean
  fee_percent?: number
  fee_payer?: string
  quote?: { fee_percent: number; fee_payer: string; fee_minor: number; base_minor: number; charge_minor: number }
}

type Rate = { instance_id: number; title: string; cost_minor: number }


function DefaultStorefrontCheckout() {
  const t = useTranslations("storefront")
  const tCheckout = useTranslations("checkout")
  const gatewayLabel = useGatewayLabel()

  useEffect(() => {
    trackAnalyticsEvent("checkout_start")
  }, [])
  const money = useMoney()
  const locale = useLocale()
  const params = useSearchParams()
  const { auth, cart } = useServerCart()
  const [states, setStates] = useState<{ code: string; name: string }[]>([])
  const [stateCode, setStateCode] = useState("")
  const [city, setCity] = useState("")
  const [postcode, setPostcode] = useState("")
  const [address, setAddress] = useState("")
  const [phone, setPhone] = useState("")
  const [nationalId, setNationalId] = useState("")
  const commerce = useClassicThemeSettings().commerce ?? {}
  const nationalMode = commerce.checkout_national_id === "optional" || commerce.checkout_national_id === "required" ? commerce.checkout_national_id : "hidden"
  const fieldOrder = checkoutFieldOrder(commerce.checkout_field_order)
  const [note, setNote] = useState("")
  const [coupon, setCoupon] = useState("")
  const [rates, setRates] = useState<Rate[]>([])
  const [rateId, setRateId] = useState<number | null>(null)
  const [orderId, setOrderId] = useState<number | null>(null)
  const [gateways, setGateways] = useState<Gateway[]>([])
  const [mode, setMode] = useState<"cash" | "installment">("cash")
  const [error, setError] = useState("")
  const [busy, setBusy] = useState(false)
  const flash = params.get("payment")

  useEffect(() => {
    void quietApi<{ states?: { code: string; name: string }[] }>("/api/v1/public/geo/states").then((res) => {
      if (res.ok) setStates(res.data.states ?? [])
    })
  }, [])

  useEffect(() => {
    if (auth !== "auth") return
    void syncGuestCart()
  }, [auth])

  useEffect(() => {
    if (cart?.pricing?.purchase_type === "installment") setMode("installment")
  }, [cart?.pricing?.purchase_type])

  useEffect(() => {
    if (!orderId || auth !== "auth") return
    void api<{ gateways?: Gateway[] }>(`/api/v1/payments/checkout-options?order_id=${orderId}`)
      .then((res) => setGateways(res.gateways ?? []))
      .catch(() => setGateways([]))
  }, [auth, orderId])

  const allowed = useMemo(
    () =>
      gateways.filter((gateway) => (mode === "installment" ? gateway.installment_enabled : gateway.cash_enabled)),
    [gateways, mode],
  )

  if (auth !== "auth") {
    if (auth === "loading") {
      return <div className="sf-card p-8 text-center text-sm text-muted-foreground">{t("loading")}</div>
    }
    return (
      <div className="sf-card p-8 text-center">
        <p className="text-sm">{t("guest_note")}</p>
        <Link href={`/login?next=${encodeURIComponent("/checkout")}`} className="mt-4 inline-flex rounded-full bg-primary px-5 py-2 text-sm font-bold text-primary-foreground">
          {t("login_checkout")}
        </Link>
      </div>
    )
  }

  async function quoteShipping() {
    setError("")
    try {
      const res = await api<{ rates?: Rate[] }>("/api/v1/shipping/quote", {
        method: "POST",
        json: {
          state_code: stateCode || null,
          postcode: postcode || null,
          cart_subtotal_minor: cart?.pricing?.subtotal_minor ?? 0,
        },
      })
      const next = res.rates ?? []
      setRates(next)
      setRateId(next[0]?.instance_id ?? null)
      if (!next.length) setError(t("shipping_empty"))
    } catch (err) {
      setError(err instanceof ApiError ? err.message : t("add_failed"))
    }
  }

  async function placeOrder() {
    if (nationalMode !== "hidden" && (nationalMode === "required" || nationalId) && !isValidIranNationalId(nationalId)) {
      setError(t("national_id_invalid"))
      return
    }
    setBusy(true)
    setError("")
    try {
      const shippingAddress = [stateCode, city, address, postcode].filter(Boolean).join("، ")
      const order = await api<{ id: number }>("/api/v1/checkout", {
        method: "POST",
        json: {
          shipping_address: shippingAddress || null,
          customer_phone: phone || null,
          customer_note: note || null,
          coupon_code: coupon || null,
          shipping_instance_id: rateId,
          shipping_state_code: stateCode || null,
          shipping_postcode: postcode || null,
          customer_national_id: nationalMode !== "hidden" ? nationalId || null : null,
        },
      })
      setOrderId(order.id)
    } catch (err) {
      setError(err instanceof ApiError ? err.message : t("add_failed"))
    } finally {
      setBusy(false)
    }
  }

  async function pay(provider: string) {
    if (!orderId) return
    setError("")
    try {
      const intent = await api<{ redirect_url: string | null }>("/api/v1/payments/intent", {
        method: "POST",
        json: { order_id: orderId, provider, mode },
      })
      if (intent.redirect_url?.startsWith("http")) {
        window.location.assign(intent.redirect_url)
        return
      }
      setError(t("pay_missing"))
    } catch (err) {
      setError(err instanceof ApiError ? err.message : t("add_failed"))
    }
  }

  return (
    <div className="sf-checkout grid gap-4 lg:grid-cols-[1fr_300px]">
      <form
        className="sf-card grid gap-3 p-5 md:grid-cols-2"
        onSubmit={(event) => {
          event.preventDefault()
          void placeOrder()
        }}
      >
        <h2 className="text-xl font-bold md:col-span-2">{tCheckout("title")}</h2>
        {flash === "success" ? <p className="text-sm text-primary md:col-span-2">{tCheckout("payment_ok")}</p> : null}
        {flash === "refund_pending" ? <p role="alert" className="text-sm text-destructive md:col-span-2">{tCheckout("payment_refund_pending")}</p> : null}
        {flash === "failed" ? <p className="text-sm text-destructive md:col-span-2">{tCheckout("payment_failed")}</p> : null}
        {fieldOrder.map((field) => {
          switch (field) {
          case "state":
            return (
              <label key="state" className="grid gap-1 text-sm">
                <span>{t("shipping_state")}</span>
                <select className="sf-field" value={stateCode} onChange={(event) => setStateCode(event.target.value)}>
                  <option value="">{t("choose")}</option>
                  {states.map((item) => (
                    <option key={item.code} value={item.code}>
                      {item.name}
                    </option>
                  ))}
                </select>
              </label>
            )
          case "city":
            return (
              <label key="city" className="grid gap-1 text-sm">
                <span>{t("shipping_city")}</span>
                <input className="sf-field" value={city} onChange={(event) => setCity(event.target.value)} />
              </label>
            )
          case "postcode":
            return (
              <label key="postcode" className="grid gap-1 text-sm">
                <span>{t("shipping_postcode")}</span>
                <input className="sf-field" dir="ltr" value={postcode} onChange={(event) => setPostcode(toLatinDigits(event.target.value).replace(/\D/g, ""))} />
              </label>
            )
          case "phone":
            return (
              <label key="phone" className="grid gap-1 text-sm">
                <span>{tCheckout("customer_phone")}</span>
                <input required className="sf-field" dir="ltr" value={phone} onChange={(event) => setPhone(event.target.value)} />
              </label>
            )
          case "address":
            return (
              <label key="address" className="grid gap-1 text-sm md:col-span-2">
                <span>{tCheckout("shipping_address")}</span>
                <textarea required className="sf-field min-h-24 py-2" value={address} onChange={(event) => setAddress(event.target.value)} />
              </label>
            )
          case "coupon":
            return (
              <label key="coupon" className="grid gap-1 text-sm">
                <span>{t("coupon")}</span>
                <input className="sf-field" value={coupon} onChange={(event) => setCoupon(event.target.value)} />
              </label>
            )
          case "note":
            return (
              <label key="note" className="grid gap-1 text-sm">
                <span>{tCheckout("customer_note")}</span>
                <input className="sf-field" value={note} onChange={(event) => setNote(event.target.value)} />
              </label>
            )
          case "national_id":
            return nationalMode === "hidden" ? null : (
              <label key="national_id" className="grid gap-1 text-sm">
                <span>{t("national_id")}</span>
                <input
                  className="sf-field"
                  dir="ltr"
                  inputMode="numeric"
                  autoComplete="off"
                  required={nationalMode === "required"}
                  pattern="\\d{10}"
                  value={nationalId}
                  onChange={(event) => setNationalId(toLatinDigits(event.target.value).replace(/\D/g, "").slice(0, 10))}
                />
              </label>
            )
          default:
            return null
          }
        })}
        <div className="md:col-span-2">
          <button type="button" className="rounded-full border border-border px-4 py-2 text-sm font-semibold" onClick={() => void quoteShipping()}>
            {t("shipping_quote")}
          </button>
          <div className="mt-3 grid gap-2">
            {rates.map((rate) => (
              <label key={rate.instance_id} className="sf-muted flex items-center justify-between gap-3 rounded-2xl bg-muted/40 px-3 py-2.5 text-sm">
                <span className="flex min-w-0 items-center gap-3">
                  <input type="radio" name="ship" checked={rateId === rate.instance_id} onChange={() => setRateId(rate.instance_id)} />
                  <img src={shippingBrandSrc(rate)} alt="" width={36} height={36} className="size-9 rounded-lg object-contain" loading="lazy" />
                  <span className="min-w-0">
                    <span className="block font-semibold">{rate.title}</span>
                    <span className="text-xs text-muted-foreground">{rate.cost_minor > 0 ? "هزینه ارسال" : "ارسال رایگان"}</span>
                  </span>
                </span>
                <span className="shrink-0 font-semibold">{money(rate.cost_minor)}</span>
              </label>
            ))}
          </div>
        </div>
        {error ? <p className="text-sm text-destructive md:col-span-2">{error}</p> : null}
        <button type="submit" disabled={busy || auth !== "auth"} className="h-11 rounded-full bg-primary text-sm font-bold text-primary-foreground disabled:opacity-50 md:col-span-2">
          {tCheckout("place_order")}
        </button>
        {orderId ? (
          <p className="text-sm text-muted-foreground md:col-span-2">
            {tCheckout("order_created")} #{digits(orderId, locale)}
          </p>
        ) : null}
      </form>
      <aside className="sf-card h-fit p-5">
        <h3 className="font-bold">{t("pay_title")}</h3>
        <div className="mt-3 flex gap-2">
          <button type="button" className={`rounded-full px-3 py-1 text-xs font-semibold ${mode === "cash" ? "bg-primary text-primary-foreground" : "bg-muted"}`} onClick={() => setMode("cash")}>
            {tCheckout("mode_cash")}
          </button>
          <button type="button" className={`rounded-full px-3 py-1 text-xs font-semibold ${mode === "installment" ? "bg-primary text-primary-foreground" : "bg-muted"}`} onClick={() => setMode("installment")}>
            {tCheckout("mode_installment")}
          </button>
        </div>
        <div className="mt-4 grid gap-2">
          {allowed.length === 0 ? <p className="text-sm text-muted-foreground">{tCheckout("no_gateway_mode")}</p> : null}
          {allowed.map((gateway) => (
            <button
              key={gateway.id}
              type="button"
              disabled={!orderId}
              onClick={() => void pay(gateway.id)}
              className="flex items-center gap-3 rounded-2xl bg-muted/40 px-3 py-3 text-start text-sm font-semibold disabled:opacity-50"
            >
              <img src={gatewayBrandSrc(gateway.id, gateway.logo_url)} alt="" width={40} height={40} className="size-10 rounded-lg object-contain" loading="lazy" />
              <span className="min-w-0">
                <span className="block">{gatewayLabel(gateway.id, gateway.title)}</span>
                {gateway.quote && gateway.quote.fee_percent > 0 ? (
                  <span className="mt-1 block text-xs font-normal text-muted-foreground">
                    {tCheckout("fee_line", { percent: toLocaleDigits(gateway.quote.fee_percent, locale) })}
                    {" · "}
                    {money(gateway.quote.charge_minor)}
                  </span>
                ) : (
                  <span className="mt-1 block text-xs font-normal text-muted-foreground">آماده پرداخت</span>
                )}
              </span>
            </button>
          ))}
        </div>
      </aside>
    </div>
  )
}

type AccountOrder = {
  id: number
  number?: string | null
  status: string
  total_minor?: number
  created_at?: string
}

export function StorefrontAccount() {
  const t = useTranslations("storefront")
  const tStatus = useTranslations("enums.order_status")
  const money = useMoney()
  const locale = useLocale()
  const { auth } = useServerCart()
  const [orders, setOrders] = useState<AccountOrder[] | null>(null)

  useEffect(() => {
    if (auth !== "auth") return
    void quietApi<AccountOrder[]>("/api/v1/account/orders").then((res) => {
      if (res.ok && Array.isArray(res.data)) setOrders(res.data)
      else setOrders([])
    })
  }, [auth])

  if (auth !== "auth") {
    return (
      <div className="grid gap-4 md:grid-cols-2">
        <Link href={`/login?next=${encodeURIComponent("/account")}`} className="sf-card p-5">
          <div className="font-bold">{t("account_login")}</div>
          <p className="mt-2 text-sm text-muted-foreground">{t("account_login_text")}</p>
        </Link>
        <Link href="/account/change-password" className="sf-card p-5">
          <div className="font-bold">{t("account_password")}</div>
          <p className="mt-2 text-sm text-muted-foreground">{t("account_password_text")}</p>
        </Link>
      </div>
    )
  }

  return (
    <StorefrontAccountShell>
      <div className="grid gap-4">
        <div className="flex flex-wrap items-center justify-between gap-3">
          <h2 className="text-lg font-bold">{t("account_orders")}</h2>
          <Link href="/dashboard/account/orders" className="text-sm font-semibold text-primary">
            {t("account_portal")}
          </Link>
        </div>
        {!orders?.length ? <p className="sf-card p-6 text-sm text-muted-foreground">{orders ? t("account_empty") : t("loading")}</p> : null}
        <div className="grid gap-3">
          {(orders ?? []).map((order) => {
            const key = order.status.replace(/-/g, "_")
            const label = tStatus.has(key) ? tStatus(key) : order.status
            return (
              <Link key={order.id} href={`/dashboard/account/orders/${order.id}`} className="sf-card flex flex-wrap items-center justify-between gap-3 p-4">
                <div>
                  <div className="font-bold">{order.number || `#${digits(order.id, locale)}`}</div>
                  <div className="text-xs text-muted-foreground">{order.created_at ? formatDate(order.created_at, normalizeUiLocale(locale)) : t("empty_none")}</div>
                </div>
                <div className="text-sm">{label}</div>
                {order.total_minor != null ? <div className="font-bold">{money(order.total_minor)}</div> : null}
              </Link>
            )
          })}
        </div>
      </div>
    </StorefrontAccountShell>
  )
}

function DefaultStorefrontHeader({
  widget,
  siteName,
  logoUrl,
}: {
  widget: WidgetNode
  siteName?: string
  logoUrl?: string | null
}) {
  const t = useTranslations("storefront")
  const locale = useLocale()
  const count = useSyncExternalStore(subscribeCart, cartCount, () => 0)
  const { cart, auth } = useServerCart()
  const serverCount = (cart?.items ?? []).reduce((sum, line) => sum + line.quantity, 0)
  const shown = auth === "auth" ? serverCount : count
  // Storefront scheme (data-sf-scheme on the shell), not the dashboard theme.
  const { dark, toggle: toggleScheme } = useStoreScheme()
  const [open, setOpen] = useState(false)
  const [mobileNav, setMobileNav] = useState(false)
  const [query, setQuery] = useState("")
  const router = useRouter()
  const catalog = useCatalog(8)
  const links = parseLinks(widget.props.links, NAV)
  const name = siteName || propStr(widget.props, "mark", "ویبینو")
  // «منوها»: assigned menus replace the widget's own links; nothing assigned keeps the defaults.
  const loggedIn = auth === "auth" ? true : auth === "guest" ? false : null
  const menuSlug = propStr(widget.props, "menu", "") || undefined
  const mainRaw = useNavMenuItems(menuSlug ? { slug: menuSlug } : { location: "header_main" })
  const mobileRaw = useNavMenuItems({ location: "mobile" })
  const megaRaw = useNavMenuItems({ location: "mega_menu" })
  const mainMenu = mainRaw ? filterNavItems(mainRaw, loggedIn) : null
  const megaMenu = megaRaw ? filterNavItems(megaRaw, loggedIn) : null
  const mobileLinks = mobileRaw ? navItemsToLinks(filterNavItems(mobileRaw, loggedIn)) : mainMenu ? navItemsToLinks(mainMenu) : links
  // Opt-in chrome (all default off): AJAX live search, compact phone header, drawer, glass bottom bar.
  const liveSearch = propBool(widget.props, "liveSearch", false)
  const compact = propBool(widget.props, "mobileCompact", false)
  const drawer = propBool(widget.props, "mobileDrawer", false) || compact
  const accessBar = propBool(widget.props, "mobileBar", false)
  const popular = useSplitLines(widget.props.searchPopular)
  const searchOptions = {
    placeholder: propStr(widget.props, "searchPlaceholder", "") || t("search_placeholder"),
    popular,
    bestTitle: propStr(widget.props, "searchBestTitle", "") || "پرفروش‌ترین‌ها",
    bannerImage: propStr(widget.props, "searchBannerImage", ""),
    bannerTitle: propStr(widget.props, "searchBannerTitle", ""),
    bannerText: propStr(widget.props, "searchBannerText", ""),
    bannerHref: propStr(widget.props, "searchBannerHref", ""),
  }
  const accountHref = loggedIn ? "/account" : `/login?next=${encodeURIComponent("/account")}`
  const hideOnPhone = compact ? "max-md:hidden!" : ""
  // Categories as a hover mega menu floating over the page (never pushes content).
  const megaOverlay = propBool(widget.props, "megaOverlay", false)
  // Mount (and download) the drawer chunk only after the first open.
  const [drawerReady, setDrawerReady] = useState(false)
  if (mobileNav && !drawerReady) setDrawerReady(true)

  return (
    <>
      {propBool(widget.props, "hideTopBar", false) ? null : <StorefrontTopBar />}
      {drawer && drawerReady ? (
        <StoreMobileDrawer
          open={mobileNav}
          onClose={() => setMobileNav(false)}
          links={mobileLinks}
          categories={catalog.categories}
          siteName={name}
          logoUrl={logoUrl}
          dark={dark}
          onToggleTheme={toggleScheme}
          instagram={propStr(widget.props, "instagram", "")}
          instagramLabel={propStr(widget.props, "instagramLabel", "")}
          account={{ href: accountHref, label: loggedIn ? "حساب کاربری" : t("account_login") }}
        />
      ) : (
        <StorefrontMobileNav open={mobileNav} onClose={() => setMobileNav(false)} links={mobileLinks} />
      )}
      {accessBar ? <StoreMobileAccessBar items={parseAccessBar(widget.props.mobileBarItems)} cartCount={shown} onMenu={() => setMobileNav(true)} accountHref={accountHref} /> : null}
      <header className={`sf-store-header ${compact ? "wsx-compact" : ""} ${propBool(widget.props, "sticky", true) ? "sticky top-0 z-40" : "relative z-40"} border-b border-border bg-card/95 backdrop-blur`}>
      <div className={`mx-auto flex max-w-6xl items-center gap-3 px-4 py-3 ${compact ? "relative" : ""}`}>
        <MobileNavToggle onOpen={() => setMobileNav(true)} />
        <Link href="/" className={`flex items-center gap-2 ${compact ? "max-md:absolute max-md:start-1/2 max-md:-translate-x-1/2 max-md:rtl:translate-x-1/2" : ""}`}>
          {logoUrl ? <img src={logoUrl} alt={name} className="h-11 w-auto" /> : <span className="grid size-11 place-items-center rounded-2xl bg-primary text-lg font-bold text-primary-foreground">{name.slice(0, 1)}</span>}
          <span className="hidden text-lg font-bold sm:inline">{name}</span>
        </Link>
        {liveSearch ? (
          <>
            <div className={`min-w-0 flex-1 ${compact ? "max-md:hidden" : ""}`}><StoreLiveSearch options={searchOptions} /></div>
            {compact ? <div className="ms-auto md:hidden"><StoreLiveSearch options={searchOptions} variant="icon" /></div> : null}
          </>
        ) : (
        <form
          className="sf-muted sf-search flex h-11 flex-1 items-center gap-2 rounded-full px-4"
          onSubmit={(event) => {
            event.preventDefault()
            router.push(query.trim() ? `/shop?q=${encodeURIComponent(query.trim())}` : "/shop")
          }}
        >
          <Search className="size-4 text-muted-foreground" />
          <input value={query} onChange={(event) => setQuery(event.target.value)} placeholder={t("search_placeholder")} className="w-full bg-transparent text-sm outline-none" />
        </form>
        )}
        <button
          type="button"
          className={`grid size-10 place-items-center rounded-full bg-muted ${hideOnPhone}`}
          aria-label={dark ? t("theme_to_light") : t("theme_to_dark")}
          onClick={toggleScheme}
        >
          {dark ? <Sun className="size-4" /> : <Moon className="size-4" />}
        </button>
        <Link href={drawer || accessBar ? accountHref : "/account"} className={`hidden items-center gap-2 rounded-full bg-muted px-4 py-2 text-sm font-semibold sm:inline-flex ${hideOnPhone}`}>
          <UserRound className="size-4" />
          {loggedIn && (drawer || accessBar) ? "حساب کاربری" : t("account_login")}
        </Link>
        {propBool(widget.props, "hideCompare", false) ? null : (
          <Link href="/compare" className="hidden rounded-full bg-muted px-3 py-2 text-xs font-semibold sm:inline-flex">
            {t("compare_add")}
          </Link>
        )}
        <Link href="/cart" className={`inline-flex items-center gap-2 rounded-full bg-primary px-4 py-2 text-sm font-bold text-primary-foreground ${hideOnPhone}`}>
          <ShoppingBag className="size-4" />
          {t("cart")}
          <span className="grid size-5 place-items-center rounded-full bg-card text-[11px] text-foreground">{digits(shown, locale)}</span>
        </Link>
      </div>
      <div
        className={`mx-auto flex max-w-6xl items-center gap-2 px-4 pb-3 ${hideOnPhone} ${megaOverlay ? "wsx-megahost" : ""}`}
        onMouseLeave={megaOverlay ? () => setOpen(false) : undefined}
      >
        <button
          type="button"
          className="inline-flex items-center gap-2 rounded-full px-2 py-1 text-sm font-bold"
          aria-expanded={open}
          onClick={() => setOpen((value) => !value)}
          onMouseEnter={megaOverlay ? () => setOpen(true) : undefined}
          onFocus={megaOverlay ? () => setOpen(true) : undefined}
        >
          {t("categories")}
        </button>
        {megaOverlay && open ? (
          <div className="wsx-mega" role="menu" onMouseEnter={() => setOpen(true)}>
            <div className="wsx-mega__grid">
              {catalog.categories.filter((c) => !c.parentId).slice(0, 12).map((item) => (
                <Link key={item.slug} role="menuitem" href={`/shop?category=${item.slug}`} className="wsx-mega__item" onClick={() => setOpen(false)}>
                  <span className="wsx-mega__img">
                    {item.image ? <Img src={item.image} alt="" loading="lazy" /> : <span aria-hidden>{item.name.slice(0, 1)}</span>}
                  </span>
                  <span className="wsx-mega__name">{item.name}</span>
                </Link>
              ))}
            </div>
            {megaMenu ? (
              <div className="wsx-mega__cols">
                {megaMenu.map((it) => (
                  <div key={it.id} className="grid content-start gap-1">
                    <NavItemLink item={it} className="inline-flex items-center gap-1 font-bold" onNavigate={() => setOpen(false)} />
                    {(it.children ?? []).map((c) => (
                      <NavItemLink key={c.id} item={c} className="inline-flex items-center gap-1 text-muted-foreground hover:text-foreground" onNavigate={() => setOpen(false)} />
                    ))}
                  </div>
                ))}
              </div>
            ) : null}
          </div>
        ) : null}
        <nav className="hidden flex-1 flex-wrap items-center justify-end gap-1 md:flex [&>a]:inline-flex [&>a]:items-center [&>a]:gap-1 [&>a]:rounded-full [&>a]:px-3 [&>a]:py-1.5 [&>a]:text-sm [&>a:hover]:bg-muted [&>div>a]:inline-flex [&>div>a]:items-center [&>div>a]:gap-1 [&>div>a]:rounded-full [&>div>a]:px-3 [&>div>a]:py-1.5 [&>div>a]:text-sm">
          {mainMenu ? mainMenu.map((it) => <NavHeaderItem key={it.id} item={it} />) : links.map((link) => (
            <Link key={link.href + link.label} href={link.href} className="rounded-full px-3 py-1.5 text-sm hover:bg-muted">
              {link.label}
            </Link>
          ))}
        </nav>
      </div>
      {open && !megaOverlay ? (
        <div className="border-t border-border bg-card pb-4">
          <div className="mx-auto hidden max-w-6xl px-4 pt-3 md:block">
            {megaMenu ? (
              <div className="grid gap-4 md:grid-cols-4">
                {megaMenu.map((it) => (
                  <div key={it.id} className="grid content-start gap-1">
                    <NavItemLink item={it} className="inline-flex items-center gap-1 font-bold" onNavigate={() => setOpen(false)} />
                    {(it.children ?? []).map((c) => (
                      <NavItemLink key={c.id} item={c} className="inline-flex items-center gap-1 text-sm text-muted-foreground hover:text-foreground" onNavigate={() => setOpen(false)} />
                    ))}
                  </div>
                ))}
              </div>
            ) : (
              <StorefrontMegaMenuPanel columnsText="" />
            )}
          </div>
          <div className="mx-auto grid max-w-6xl gap-2 px-4 py-3 md:hidden sm:grid-cols-3">
            {catalog.categories.map((item) => (
              <Link key={item.slug} href={`/shop?category=${item.slug}`} className="rounded-2xl bg-muted px-3 py-2 text-sm font-semibold" onClick={() => setOpen(false)}>
                {item.name}
              </Link>
            ))}
          </div>
        </div>
      ) : null}
    </header>
    </>
  )
}

function DefaultStorefrontFooter({ widget, siteName }: { widget: WidgetNode; siteName?: string }) {
  const t = useTranslations("storefront")
  const menuColumns = useFooterMenuColumns(footerMenuSlugs(widget.props))
  const bottomMenu = useNavMenuItems({ location: "footer_bottom" })
  const locale = useLocale()
  const about = propStr(widget.props, "about", "")
  const hideFixed = propBool(widget.props, "hideFixedTexts", false)
  const year = formatDate(new Date(), normalizeUiLocale(locale), { dateStyle: "short" }).split("/")[0] || digits(new Date().getFullYear(), locale)
  return (
    <footer className="mt-8 border-t border-border bg-card">
      <div className={`mx-auto grid max-w-6xl gap-6 px-4 py-10 ${hideFixed ? "md:grid-cols-2" : "md:grid-cols-3"}`}>
        <div>
          <h3 className="font-bold">{siteName}</h3>
          <p className="mt-2 text-sm leading-7 text-muted-foreground">{about}</p>
        </div>
        <div className="grid gap-2 text-sm">
          <div>{propStr(widget.props, "phone", "")}</div>
          <div>{propStr(widget.props, "email", "")}</div>
          {hideFixed ? null : <p className="text-muted-foreground">{t("footer_hours")}</p>}
        </div>
        {hideFixed ? null : (
          <div className="grid content-start gap-2 text-sm">
            <div className="rounded-2xl bg-muted px-3 py-2">{t("footer_pay")}</div>
            <div className="rounded-2xl bg-muted px-3 py-2">{t("footer_ship")}</div>
            <div className="rounded-2xl bg-muted px-3 py-2">{t("footer_trust")}</div>
          </div>
        )}
      </div>
      {menuColumns ? (
        <div className="mx-auto grid max-w-6xl gap-6 border-t border-border px-4 py-8 sm:grid-cols-2 md:grid-cols-4">
          {menuColumns.map((col) => (
            <div key={col.title} className="grid content-start gap-2 text-sm">
              <h3 className="font-bold">{col.title}</h3>
              {col.items.map((it) => (
                <NavItemLink key={it.id} item={it} className="inline-flex items-center gap-1 text-muted-foreground hover:text-foreground" />
              ))}
            </div>
          ))}
        </div>
      ) : null}
      <div className="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-3 px-4 pb-8 text-xs text-muted-foreground">
        <p>© {year} {siteName}</p>
        {bottomMenu ? (
          <nav className="flex flex-wrap gap-3">
            {filterNavItems(bottomMenu, false).map((it) => (
              <NavItemLink key={it.id} item={it} className="inline-flex items-center gap-1 hover:text-foreground" />
            ))}
          </nav>
        ) : null}
      </div>
    </footer>
  )
}


/* ------------------------------------------------------------------------
 * Theme-aware entry points. ecommerce-classic renders its own deep chrome
 * (header, card anatomy, archive filters, PDP buy box, cart stepper, footer);
 * every other theme keeps the shared default markup above.
 * --------------------------------------------------------------------- */

export function StoreProductCard({ product }: { product: ShopProduct }) {
  const classic = useIsClassicSkin()
  return classic ? <ClassicProductCard product={product} /> : <DefaultStoreProductCard product={product} />
}

export function StoreFilters({ editing }: { editing: boolean }) {
  const classic = useIsClassicSkin()
  return classic ? <ClassicFilters editing={editing} /> : <DefaultStoreFilters editing={editing} />
}

/** `layout`: "" = follow the theme · "classic" = full PDP (gallery+zoom, price chart, variants, tabs) on any theme · "simple" = shared default. */
export function StorefrontProduct({ slug, editing, layout = "", options }: { slug?: string; editing: boolean; layout?: string; options?: Record<string, unknown> }) {
  const themeClassic = useIsClassicSkin()
  const classic = layout === "classic" ? true : layout === "simple" ? false : themeClassic
  return classic ? <ClassicProduct slug={slug} editing={editing} options={options} /> : <DefaultStorefrontProduct slug={slug} editing={editing} />
}

export function StorefrontCart({ lineBadges, summaryTrust, emptyText }: { lineBadges?: string; summaryTrust?: string; emptyText?: string } = {}) {
  const classic = useIsClassicSkin()
  if (classic) return <ClassicCart />
  return (
    <CartTextsContext.Provider value={{ lineBadges, summaryTrust, emptyText }}>
      <DefaultStorefrontCart />
    </CartTextsContext.Provider>
  )
}

export function StorefrontCheckout() {
  const classic = useIsClassicSkin()
  return classic ? <ClassicCheckout /> : <SteppedCheckoutGate skin="default" legacy={<DefaultStorefrontCheckout />} />
}

export function StorefrontHeader({
  widget,
  siteName,
  logoUrl,
}: {
  widget: WidgetNode
  siteName?: string
  logoUrl?: string | null
}) {
  const classic = useIsClassicSkin()
  if (!classic) return <DefaultStorefrontHeader widget={widget} siteName={siteName} logoUrl={logoUrl} />
  const links = parseLinks(widget.props.links, CLASSIC_NAV)
  const name = siteName || propStr(widget.props, "mark", "ویبینو")
  return <ClassicHeader siteName={name} logoUrl={logoUrl} links={links} menu={propStr(widget.props, "menu", "") || undefined} />
}

export function StorefrontFooter({ widget, siteName }: { widget: WidgetNode; siteName?: string }) {
  const classic = useIsClassicSkin()
  if (!classic) return <DefaultStorefrontFooter widget={widget} siteName={siteName} />
  return (
    <ClassicFooter
      siteName={siteName || "ویبینو"}
      phone={propStr(widget.props, "phone", "")}
      email={propStr(widget.props, "email", "")}
      about={propStr(widget.props, "about", "")}
      address={propStr(widget.props, "address", "")}
      menus={footerMenuSlugs(widget.props)}
    />
  )
}
