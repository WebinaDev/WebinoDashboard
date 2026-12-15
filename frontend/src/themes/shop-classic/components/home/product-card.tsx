"use client"

import Link from "next/link"
import { useRouter } from "next/navigation"
import { useState } from "react"

import { productCardSrcSet, toneClass, type ShopProduct } from "@/builder/catalog"
import { useBuilderMoney } from "@/builder/money"
import { Img } from "@/builder/render/img"
import { addShopItem } from "@/builder/storefront/actions"
import { CartAddedModal, type CartAddedPayload } from "@/builder/storefront/cart-added-modal"
import { quietApi } from "@/builder/storefront/session"
import { useCatalog } from "@/builder/storefront/use-catalog"

import { useShopClassicSettings } from "../../lib/settings-client"
import { IconBag, IconChevronLeft, IconHeart, IconStar } from "../header/icons"

function digitsFa(value: number | string): string {
  return String(value).replace(/\d/g, (d) => "۰۱۲۳۴۵۶۷۸۹"[Number(d)])
}

function Rating({ value }: { value?: number }) {
  const rating = Number(value ?? 0)
  if (!rating) return null
  return (
    <span className="sc-card__rating" aria-label={`امتیاز ${digitsFa(rating)} از ۵`}>
      <IconStar size={13} filled />
      {digitsFa(rating.toFixed(1))}
    </span>
  )
}

/**
 * «کلاسیک» product card (reference `product-card-wrapper`):
 * wishlist · labels · square contained image · 2-line title · stock + rating ·
 * two-line price with a red discount badge · quantity stepper + AJAX add-to-cart.
 */
export function ClassicProductCard({
  product,
  variant = "slider",
}: {
  product: ShopProduct
  variant?: "slider" | "archive" | "mini"
}) {
  const router = useRouter()
  const settings = useShopClassicSettings()
  const commerce = settings.commerce ?? {}
  const money = useBuilderMoney()
  const showRating = commerce.show_rating !== false
  const showAtc = commerce.card_add_to_cart !== false
  const ajaxAdd = commerce.ajax_add_to_cart !== false
  const wishlistEnabled = commerce.wishlist_enabled !== false
  const variable = product.variants.length > 0
  const href = `/product/${product.slug}`

  const [liked, setLiked] = useState(false)
  const [state, setState] = useState<"idle" | "busy" | "done" | "error">("idle")
  const [qty, setQty] = useState(1)
  const [atcOpen, setAtcOpen] = useState(false)
  const [atcItem, setAtcItem] = useState<CartAddedPayload | null>(null)
  const [atcError, setAtcError] = useState<string | null>(null)

  const compare = Number(product.compare ?? 0)
  const price = Number(product.price ?? 0)
  const hasDiscount = compare > price
  const percent = hasDiscount ? Math.round(((compare - price) / compare) * 100) : 0
  const soldOut = product.inStock === false
  const stockLabel = soldOut
    ? "ناموجود"
    : typeof product.stock === "number" && product.stock > 0
      ? `${digitsFa(product.stock)} عدد در انبار`
      : "موجود در انبار"

  const add = (amount: number) => {
    setState("busy")
    void addShopItem(product, amount).then((result) => {
      if (result === "error") {
        setState("error")
        setAtcError("افزودن به سبد ناموفق بود. لطفاً دوباره تلاش کنید.")
        setAtcItem(null)
        setAtcOpen(true)
        return
      }
      setState("done")
      if (!ajaxAdd) {
        router.push("/cart")
        return
      }
      setAtcError(null)
      setAtcItem({
        name: product.name,
        image: product.image,
        priceLabel: money(product.price * amount),
        quantity: amount,
      })
      setAtcOpen(true)
    })
  }

  return (
    <article className={`sc-card sc-card--${variant}`}>
      {wishlistEnabled ? (
        <button
          type="button"
          aria-label="افزودن به علاقه‌مندی"
          aria-pressed={liked}
          className={`sc-card__wish ${liked ? "is-on" : ""}`}
          onClick={() => {
            setLiked((v) => !v)
            if (product.id) void quietApi(`/api/v1/account/favorites/${product.id}`, { method: "POST" })
          }}
        >
          <IconHeart size={18} filled={liked} />
        </button>
      ) : null}

      <div className="sc-card__labels">
        {product.isNew ? <span className="sc-card__label">جدید</span> : null}
        {soldOut ? <span className="sc-card__label sc-card__label--muted">ناموجود</span> : null}
      </div>

      <Link href={href} className="sc-card__media" tabIndex={-1} aria-hidden="true">
        {product.image ? (
          <Img src={product.image} {...productCardSrcSet(product)} alt="" loading="lazy" decoding="async" />
        ) : (
          <span className={`sc-card__ph ${toneClass(product.tone)}`}>{product.brand}</span>
        )}
        {percent > 0 ? <b className="sc-card__off">{digitsFa(percent)}٪</b> : null}
      </Link>

      <h3 className="sc-card__title">
        <Link href={href}>{product.name}</Link>
      </h3>

      <div className="sc-card__detail">
        <span className={`sc-card__stock ${soldOut ? "is-out" : ""}`}>{stockLabel}</span>
        {showRating ? <Rating value={product.rating} /> : null}
      </div>

      <div className="sc-card__price">
        {soldOut ? (
          <span className="sc-card__soldout">ناموجود</span>
        ) : (
          <>
            {hasDiscount ? <s>{money(product.compare)}</s> : null}
            <strong>{money(product.price)}</strong>
          </>
        )}
      </div>

      {showAtc ? (
        variable || soldOut ? (
          <Link href={href} className="sc-card__atc" aria-label="مشاهده محصول" title="مشاهده محصول">
            <IconChevronLeft size={19} />
          </Link>
        ) : (
          <div className="sc-card__buy">
            <div className="sc-card__qty" role="group" aria-label="تعداد">
              <button type="button" aria-label="کاهش" onClick={() => setQty((v) => Math.max(1, v - 1))} disabled={qty <= 1}>
                −
              </button>
              <span aria-live="polite">{digitsFa(qty)}</span>
              <button type="button" aria-label="افزایش" onClick={() => setQty((v) => Math.min(99, v + 1))}>
                +
              </button>
            </div>
            <button
              type="button"
              className={`sc-card__atc ${state === "done" ? "is-done" : state === "error" ? "is-error" : ""}`}
              disabled={state === "busy"}
              aria-label="افزودن به سبد خرید"
              title={state === "done" ? "افزوده شد" : state === "error" ? "خطا، دوباره تلاش کنید" : "افزودن به سبد خرید"}
              onClick={() => add(qty)}
            >
              <IconBag size={18} />
            </button>
          </div>
        )
      ) : null}

      <CartAddedModal open={atcOpen} item={atcItem} error={atcError} onClose={() => setAtcOpen(false)} />
    </article>
  )
}

/** Grid/slider of reference cards used by theme-owned home sections. */
export function ClassicProductRail({
  title,
  products,
  href = "/shop",
  variant = "slider",
}: {
  title?: string
  products: ShopProduct[]
  href?: string
  variant?: "slider" | "archive" | "mini"
}) {
  if (!products.length) return null
  return (
    <section className="sc-rail">
      {title ? (
        <div className="sf-section-head">
          <h2>{title}</h2>
          <Link href={href}>مشاهده همه</Link>
        </div>
      ) : null}
      <div className={`sc-rail__track sc-rail__track--${variant}`}>
        {products.map((product) => (
          <ClassicProductCard key={product.slug} product={product} variant={variant} />
        ))}
      </div>
    </section>
  )
}

/** Catalog-driven row used where a theme section has no builder widget (recent, best…). */
export function ClassicCatalogRail({ title, limit = 10, href = "/shop" }: { title?: string; limit?: number; href?: string }) {
  const catalog = useCatalog(limit)
  return <ClassicProductRail title={title} products={catalog.products.slice(0, limit)} href={href} />
}
