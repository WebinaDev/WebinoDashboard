"use client"

import Link from "next/link"
import { useRouter } from "next/navigation"
import { useMemo, useState, useSyncExternalStore } from "react"

import { resolveProductState, type ShopProduct } from "@/builder/catalog"
import { toneClass } from "@/builder/catalog"
import { useBuilderMoney } from "@/builder/money"
import { Img } from "@/builder/render/img"
import { cartLineKey, cartServerSnapshot, cartSnapshot, setQty, subscribeCart } from "@/builder/cart"
import { previewCoupon, readStoredCoupon, storeCoupon } from "@/builder/storefront/coupon"
import { serverLinePrice, useServerCart } from "@/builder/storefront/actions"
import { quietApi } from "@/builder/storefront/session"
import { usePublicPackageQuote } from "@/builder/storefront/use-packages"

import { useShopClassicSettings } from "../../lib/settings-client"
import { IconBag, IconChevronLeft, IconClose } from "../header/icons"

/* «کلاسیک» cart (P8) — reference `purchase-wrapper`:
 * title row with the item count → item table (thumbnail · name · unit price ·
 * stepper · row total · remove) → coupon box → totals → free-shipping bar →
 * «ادامه فرآیند خرید» plus the reference empty state. */

function fa(value: number | string): string {
  return String(value).replace(/\d/g, (d) => "۰۱۲۳۴۵۶۷۸۹"[Number(d)])
}

type Line = {
  key: string
  slug: string
  name: string
  qty: number
  price: number
  image?: string | null
  tone?: string
  variantName?: string | null
}

export function ClassicCartPage() {
  const { cart, auth, reload } = useServerCart()
  const money = useBuilderMoney()
  const settings = useShopClassicSettings()
  const commerce = settings.commerce ?? {}
  // Guests keep their lines in localStorage; signed-in buyers in the server cart.
  const local = useSyncExternalStore(subscribeCart, cartSnapshot, cartServerSnapshot)
  const [coupon, setCoupon] = useState<string>(() => readStoredCoupon() ?? "")
  const [appliedCoupon, setAppliedCoupon] = useState<string | null>(null)
  const [couponNote, setCouponNote] = useState<string | null>(null)
  const [couponDiscountRaw, setCouponDiscountRaw] = useState(0)
  const [busy, setBusy] = useState(false)
  const guestQuoteItems = useMemo(() => local.map((line) => ({
    product_id: Number(line.productId) || 0,
    product_variant_id: line.variantId ?? null,
    quantity: line.qty,
  })), [local])
  // The active shop-classic cart renders its own cart UI, so quote guest packages here
  // rather than only in the shared/ecommerce cart components.
  const guestPackageQuote = usePublicPackageQuote(guestQuoteItems, auth !== "auth")

  const serverLines: Line[] = (cart?.items ?? []).map((item) => {
    const priced = serverLinePrice(cart, item)
    return {
      key: String(item.id),
      slug: item.product.slug ? String(item.product.slug) : String(item.product.id),
      name: item.product.name,
      qty: item.quantity ?? 1,
      price: priced.price,
      image: item.variant?.image_url || item.product.cover_image_url || item.product.image_url || null,
      tone: "rose",
      variantName: item.variant?.name ?? null,
    }
  })
  const guestLines: Line[] = local.map((line) => ({
    key: cartLineKey(line),
    slug: line.slug,
    name: line.name,
    qty: line.qty,
    price: line.price,
    image: line.image ?? null,
    tone: line.tone,
    variantName: line.variantName ?? null,
  }))
  const lines = auth === "auth" ? serverLines : guestLines

  const lineSubtotal = lines.reduce((sum, line) => sum + line.price * line.qty, 0)
  const subtotal = auth === "auth" && cart?.pricing?.subtotal_minor != null
    ? cart.pricing.subtotal_minor
    : guestPackageQuote?.subtotal_minor ?? lineSubtotal
  const couponDiscount = Math.min(Math.max(0, couponDiscountRaw), Math.max(0, subtotal))
  const membershipDiscountRaw = auth === "auth" ? Math.max(0, cart?.membership_discount?.discount_minor ?? 0) : 0
  const membershipDiscount = Math.min(membershipDiscountRaw, Math.max(0, subtotal - couponDiscount))
  const packageDiscountRaw = auth === "auth"
    ? Math.max(0, cart?.package_discount_minor ?? cart?.package_discount?.discount_minor ?? 0)
    : Math.max(0, guestPackageQuote?.package_discount_minor ?? 0)
  const packageDiscount = Math.min(packageDiscountRaw, Math.max(0, subtotal - couponDiscount - membershipDiscount))
  const packageDiscountLabel = cart?.package_discount?.label
    || guestPackageQuote?.package_discount?.label
    || (guestPackageQuote?.package_discount?.title ? `تخفیف پکیج «${guestPackageQuote.package_discount.title}»` : "تخفیف پکیج")
  const membershipDiscountLabel = cart?.membership_discount?.label || "تخفیف عضویت"
  const shipping = 0
  const total = Math.max(0, subtotal - couponDiscount - membershipDiscount - packageDiscount) + shipping
  const threshold = Number(commerce.free_shipping_threshold ?? 0)
  const remaining = Math.max(0, threshold - subtotal)
  const progress = threshold > 0 ? Math.min(100, Math.round((subtotal / threshold) * 100)) : 100
  const count = lines.reduce((sum, line) => sum + line.qty, 0)

  async function updateQty(line: Line, qty: number) {
    const next = Math.max(1, Math.min(99, qty))
    setBusy(true)
    if (auth === "auth") {
      await quietApi(`/api/v1/cart/items/${encodeURIComponent(line.key)}`, { method: "PATCH", json: { quantity: next } }).catch(() => null)
      await reload()
    } else {
      setQty(line.key, next)
    }
    setBusy(false)
  }

  async function removeLine(line: Line) {
    setBusy(true)
    if (auth === "auth") {
      await quietApi(`/api/v1/cart/items/${encodeURIComponent(line.key)}`, { method: "DELETE" }).catch(() => null)
      await reload()
    } else {
      setQty(line.key, 0)
    }
    setBusy(false)
  }

  async function applyCoupon() {
    const code = coupon.trim()
    if (!code) return
    const preview = await previewCoupon(code, subtotal).catch(() => null)
    if (preview?.ok) {
      storeCoupon(code)
      setAppliedCoupon(code)
      setCouponDiscountRaw(Math.max(0, Number(preview.data.discount_minor) || 0))
      setCouponNote("کد تخفیف اعمال شد.")
    } else {
      storeCoupon(null)
      setAppliedCoupon(null)
      setCouponDiscountRaw(0)
      setCouponNote("این کد تخفیف معتبر نیست.")
    }
  }

  return (
    <div className="sc-cart">
      <div className="sc-container">
        <div className="sc-cart__title">
          <span className="sc-cart__count">{fa(count)}</span>
          <strong>سبد خرید</strong>
        </div>

        {lines.length === 0 ? (
          <div className="sc-cart__empty">
            <div className="sc-cart__empty-art" aria-hidden="true">
              <IconBag size={46} />
            </div>
            <strong className="sc-cart__empty-title">سبد خرید شما خالـیست</strong>
            <p className="sc-cart__empty-text">می‌توانید برای مشاهده محصولات بیشتر به صـفحات زیر بروید</p>
            <div className="sc-cart__empty-links">
              <Link href="/shop">
                مشاهده همه محصولات
                <IconChevronLeft size={13} />
              </Link>
              <Link href="/amazing-offers">
                محصولات شگفت‌انگیز
                <IconChevronLeft size={13} />
              </Link>
            </div>
          </div>
        ) : (
          <div className="sc-cart__wrap">
            <div className="sc-cart__main">
              <div className="sc-cart__table" role="table" aria-label="اقلام سبد خرید">
                {lines.map((line) => (
                  <div key={line.key} className="sc-cart__row" role="row">
                    <div className="sc-cart__thumb">
                      {line.image ? (
                        <Img src={line.image} alt={line.name} />
                      ) : (
                        <span className={`sc-cart__ph bg-gradient-to-br ${toneClass(line.tone ?? "rose")}`}>{line.name[0]}</span>
                      )}
                    </div>
                    <div className="sc-cart__name">
                      <Link href={`/product/${line.slug}`}>{line.name}</Link>
                      {line.variantName ? <span className="sc-cart__variant">{line.variantName}</span> : null}
                    </div>
                    <span className="sc-cart__price">{money.text(line.price)}</span>
                    <div className="sc-cart__stepper">
                      <button type="button" aria-label="افزایش" disabled={busy} onClick={() => updateQty(line, line.qty + 1)}>
                        +
                      </button>
                      <span aria-live="polite">{fa(line.qty)}</span>
                      <button type="button" aria-label="کاهش" disabled={busy || line.qty <= 1} onClick={() => updateQty(line, line.qty - 1)}>
                        −
                      </button>
                    </div>
                    <strong className="sc-cart__sum">{money.text(line.price * line.qty)}</strong>
                    <button type="button" className="sc-cart__remove" aria-label={`حذف ${line.name}`} disabled={busy} onClick={() => removeLine(line)}>
                      <IconClose size={15} />
                    </button>
                  </div>
                ))}
              </div>

              {commerce.cart_coupon !== false ? (
                <div className="sc-cart__coupon">
                  <label>
                    <span>کد تخفیف</span>
                    <input value={coupon} onChange={(e) => setCoupon(e.target.value)} placeholder="کد تخفیف را وارد کنید" dir="ltr" />
                  </label>
                  <button type="button" className="sc-btn sc-btn--ghost" onClick={applyCoupon}>
                    اعمال کد
                  </button>
                  {couponNote ? <p className="sc-cart__coupon-note">{couponNote}</p> : null}
                </div>
              ) : null}
            </div>

            <aside className="sc-cart__side">
              {threshold > 0 && commerce.free_shipping_bar_enabled !== false ? (
                <div className="sc-cart__ship">
                  <p>
                    {remaining > 0 ? (
                      <>
                        <b>{money.text(remaining)}</b> تا ارسال رایگان باقی مانده
                      </>
                    ) : (
                      "ارسال این سفارش رایگان است"
                    )}
                  </p>
                  <span className="sc-cart__ship-bar" aria-hidden="true">
                    <span style={{ width: `${progress}%` }} />
                  </span>
                </div>
              ) : null}

              <div className="sc-cart__totals">
                <h2>خلاصه سبد</h2>
                <dl>
                  <div>
                    <dt>جمع کالاها</dt>
                    <dd>{money.text(subtotal)}</dd>
                  </div>
                  <div>
                    <dt>هزینه ارسال</dt>
                    <dd>{shipping > 0 ? money.text(shipping) : "رایگان"}</dd>
                  </div>
                  {couponDiscount > 0 && appliedCoupon ? (
                    <div className="sc-cart__totals-coupon-discount">
                      <dt>تخفیف کد {appliedCoupon}</dt>
                      <dd>−{money.text(couponDiscount)}</dd>
                    </div>
                  ) : null}
                  {membershipDiscount > 0 ? (
                    <div className="sc-cart__totals-membership-discount">
                      <dt>{membershipDiscountLabel}</dt>
                      <dd>−{money.text(membershipDiscount)}</dd>
                    </div>
                  ) : null}
                  {packageDiscount > 0 ? (
                    <div className="sc-cart__totals-package-discount" data-testid="package-discount">
                      <dt>{packageDiscountLabel}</dt>
                      <dd>−{money.text(packageDiscount)}</dd>
                    </div>
                  ) : null}
                  <div className="sc-cart__totals-final">
                    <dt>مبلغ قابل پرداخت</dt>
                    <dd>{money.text(total)}</dd>
                  </div>
                </dl>
                <Link href="/checkout" className="sc-cart__checkout">
                  ادامه فرآیند خرید
                  <IconChevronLeft size={15} />
                </Link>
                <Link href="/shop" className="sc-cart__continue">
                  ادامه خرید
                </Link>
              </div>
            </aside>
          </div>
        )}
      </div>
    </div>
  )
}

/* ------------------------------------------------------------------ compare */

export type CompareRow = { label: string; group?: string }
export type CompareEntry = {
  product: ShopProduct
  attributes: Array<{ label: string; value: string; group?: string }>
}

/**
 * Price cell for the compare table. A comparison column must not invent a state:
 * «تماس بگیرید» only for call-for-price, a real «رایگان» for free, and the
 * unavailable/external states read as such instead of showing a price.
 */
function comparePriceLabel(product: ShopProduct, money: ReturnType<typeof useBuilderMoney>) {
  const state = resolveProductState(product)
  if (state === "call") return "تماس بگیرید"
  if (state === "free") return "رایگان"
  if (state === "unavailable") return "ناموجود"
  if (state === "external") return "خرید از فروشنده"
  return money.text(product.price)
}

export function ClassicComparePage({ entries, onRemove }: { entries: CompareEntry[]; onRemove?: (slug: string) => void }) {
  const money = useBuilderMoney()
  const router = useRouter()

  if (!entries.length) {
    return (
      <div className="sc-compare">
        <div className="sc-container">
          <div className="sc-compare__head">
            <div className="sc-compare__empty" />
            <div className="sc-compare__new">
              <span>افزودن محصول</span>
              <Link href="/shop">مشاهده فروشگاه</Link>
            </div>
          </div>
          <div className="sc-compare__empty-state">
            <strong>هنوز محصولی به مقایسه اضافه نشده است</strong>
            <p>برای مقایسه، محصولات مورد نظر را از فروشگاه انتخاب کنید.</p>
            <Link href="/shop" className="sc-btn">
              افزودن به مقایسه
            </Link>
          </div>
        </div>
      </div>
    )
  }

  // Union of attribute names, grouped like the reference «مشخصات کلی».
  const names = new Map<string, { label: string; group: string }>()
  for (const entry of entries) {
    for (const attr of entry.attributes) {
      if (!names.has(attr.label)) names.set(attr.label, { label: attr.label, group: attr.group || "مشخصات کلی" })
    }
  }
  const groups = new Map<string, string[]>()
  for (const [label, meta] of names) {
    const list = groups.get(meta.group) ?? []
    list.push(label)
    groups.set(meta.group, list)
  }

  return (
    <div className="sc-compare">
      <div className="sc-container">
        <div className="sc-compare__head" style={{ ["--sc-compare-cols" as string]: String(entries.length) }}>
          <div className="sc-compare__corner">
            <strong>مقایسه محصولات</strong>
            <span>{fa(entries.length)} کالا</span>
          </div>
          {entries.map((entry) => {
            const product = entry.product
            const off = product.compare && product.compare > product.price ? Math.round(((product.compare - product.price) / product.compare) * 100) : 0
            return (
              <div key={product.slug} className="sc-compare__col">
                <Link href={`/product/${product.slug}`} className="sc-compare__thumb">
                  {product.image ? <Img src={product.image} alt={product.name} /> : <span>{product.name.slice(0, 1)}</span>}
                </Link>
                <Link href={`/product/${product.slug}`} className="sc-compare__title">
                  {product.name}
                </Link>
                <div className="sc-compare__price">
                  {off > 0 ? <s>{money.text(product.compare!)}</s> : null}
                  <strong>{comparePriceLabel(product, money)}</strong>
                </div>
                <div className="sc-compare__actions">
                  <button
                    type="button"
                    className="sc-compare__remove"
                    onClick={() => {
                      if (onRemove) onRemove(product.slug)
                      else router.refresh()
                    }}
                  >
                    حذف
                  </button>
                  <Link href={`/product/${product.slug}`} className="sc-compare__add">
                    افزودن به سبد خرید
                  </Link>
                </div>
              </div>
            )
          })}
        </div>

        <div className="sc-compare__body" style={{ ["--sc-compare-cols" as string]: String(entries.length) }}>
          {[...groups.entries()].map(([group, labels]) => (
            <div key={group} className="sc-compare__group">
              <div className="sc-compare__group-title">{group}</div>
              {labels.map((label) => (
                <div key={label} className="sc-compare__attr">
                  <div className="sc-compare__attr-name">{label}</div>
                  {entries.map((entry) => {
                    const value = entry.attributes.find((attr) => attr.label === label)?.value
                    return (
                      <div key={entry.product.slug} className="sc-compare__attr-value">
                        {value || "—"}
                      </div>
                    )
                  })}
                </div>
              ))}
            </div>
          ))}
        </div>
      </div>
    </div>
  )
}
