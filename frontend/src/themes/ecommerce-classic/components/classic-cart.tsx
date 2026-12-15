"use client"
import { OptImg } from "@/components/perf/OptImg"

import Link from "next/link"
import { useEffect, useMemo, useState, useSyncExternalStore, type ReactNode } from "react"

import { cartLineKey, cartServerSnapshot, cartSnapshot, clearCart, setQty, subscribeCart } from "@/builder/cart"
import { removeServerLine, serverLinePrice, setServerLineQty, useGuestCheckoutAllowed, useServerCart } from "@/builder/storefront/actions"
import { previewCoupon, readStoredCoupon, storeCoupon } from "@/builder/storefront/coupon"
import { usePublicPackageQuote } from "@/builder/storefront/use-packages"

import { useClassicThemeSettings } from "@/themes/shared/site-branding-context"

import { IconArrowRight, IconBag, IconCard, IconCheck, IconChevronLeft, IconMinus, IconPin, IconPlus, IconTruck, IconUser } from "./icons"
import { ClassicAmount, useDigits } from "./parts"
import { ClassicCouponChooser } from "./classic-coupon-chooser"
import { useClassicText } from "../lib/texts"
import { optImg } from "@/lib/image-url"
import "@/builder/storefront/stepped-checkout.css"

const STEPS: { label: string; icon: ReactNode }[] = [
  { label: "سبد خرید", icon: <IconBag size={18} /> },
  { label: "اطلاعات", icon: <IconPin size={18} /> },
  { label: "پرداخت", icon: <IconCard size={18} /> },
  { label: "تکمیل", icon: <IconCheck size={18} /> },
]

export function ClassicCheckoutSteps({ active = 0 }: { active?: number }) {
  const tx = useClassicText()
  return (
    <div className="sfc-steps-bar">
      <Link href="/shop" className="sfc-steps-bar__back">
        <IconArrowRight size={22} />
        <strong>{tx("cart.back_title")}</strong>
        <span>{tx("cart.back_subtitle")}</span>
      </Link>
      <ol className="sfc-steps">
        {STEPS.map((step, index) => (
          <li key={step.label} className={index === active ? "is-active" : index < active ? "is-done" : ""}>
            <span className="sfc-steps__icon">{step.icon}</span>
            <span className="sfc-steps__label">{step.label}</span>
          </li>
        ))}
      </ol>
    </div>
  )
}

function SadIcon() {
  return (
    <svg width="64" height="64" viewBox="0 0 64 64" aria-hidden="true" className="sfc-sad">
      <defs>
        <linearGradient id="sfc-sad-g" x1="0" x2="1" y1="0" y2="1">
          <stop offset="0" stopColor="var(--sfc-pink-hover, #ff5a6e)" />
          <stop offset="1" stopColor="var(--sfc-pink, #e80645)" />
        </linearGradient>
      </defs>
      <rect x="6" y="6" width="52" height="52" rx="16" fill="url(#sfc-sad-g)" />
      <circle cx="24" cy="27" r="3.4" fill="#fff" />
      <circle cx="40" cy="27" r="3.4" fill="#fff" />
      <path d="M22 44c5.5-6 14.5-6 20 0" stroke="#fff" strokeWidth="3.4" strokeLinecap="round" fill="none" />
    </svg>
  )
}

function Countdown() {
  const dealsEnd = useClassicThemeSettings().header?.deals_timer_end
  const digits = useDigits()
  const [now, setNow] = useState<number | null>(null)
  useEffect(() => {
    setNow(Date.now())
    const timer = window.setInterval(() => setNow(Date.now()), 1000)
    return () => window.clearInterval(timer)
  }, [])
  const end = useMemo(() => {
    const configured = dealsEnd ? Date.parse(String(dealsEnd)) : NaN
    if (Number.isFinite(configured)) return configured
    const d = new Date()
    d.setHours(23, 59, 59, 0)
    return d.getTime()
  }, [dealsEnd])
  const diff = now == null ? 0 : Math.max(0, end - now)
  const parts = [Math.floor(diff / 3600000), Math.floor((diff % 3600000) / 60000), Math.floor((diff % 60000) / 1000)]
  return (
    <div className="sfc-countdown" dir="ltr">
      {parts.map((value, index) => (
        <span key={index} className="sfc-countdown__group">
          {index > 0 ? <i>:</i> : null}
          {String(value)
            .padStart(2, "0")
            .split("")
            .map((ch, i) => (
              <b key={i} className={index === 2 ? "is-hot" : ""}>
                {digits(Number(ch))}
              </b>
            ))}
        </span>
      ))}
    </div>
  )
}

type Line = { key: string; name: string; variant?: string | null; image?: string | null; price: number; regular?: number; qty: number; href?: string; onQty: (qty: number) => void; onRemove?: () => void }


function FreeShippingBar({ total, threshold }: { total: number; threshold: number }) {
  const tx = useClassicText()
  const pct = Math.min(100, Math.round((total / Math.max(threshold, 1)) * 100))
  const remain = Math.max(0, threshold - total)
  return (
    <div className="sfc-free-ship">
      <div className="sfc-free-ship__copy">
        <IconTruck size={18} />
        <div>
          <strong>{tx("cart.free_ship_title")}</strong>
          <p>
            {remain <= 0 ? (
              <>{tx("cart.free_ship_done")}</>
            ) : (
              <>
                با حداقل خرید <ClassicAmount value={threshold} />؛ هنوز <ClassicAmount value={remain} /> مانده است
              </>
            )}
          </p>
        </div>
      </div>
      <div className="sfc-free-ship__bar" aria-hidden="true">
        <div className="sfc-free-ship__thumb" style={{ width: `${pct}%` }} />
      </div>
    </div>
  )
}

export function ClassicCart() {
  const tx = useClassicText()
  const digits = useDigits()
  const theme = useClassicThemeSettings()
  const commerce = theme.commerce ?? {}
  const showCoupon = commerce.cart_coupon !== false
  const showFreeShip = Boolean(commerce.free_shipping_bar_enabled)
  const freeShipThreshold = Math.max(0, Number(commerce.free_shipping_threshold ?? 500000))
  const showCountdown = commerce.cart_deals_countdown !== false
  const stickySummary = commerce.cart_sticky_summary !== false
  const [coupon, setCoupon] = useState("")
  const [couponNote, setCouponNote] = useState("")
  const [couponBusy, setCouponBusy] = useState(false)
  const [applied, setApplied] = useState<{ code: string; discount: number; freeShipping: boolean } | null>(null)
  useEffect(() => {
    const stored = readStoredCoupon()
    if (stored) setCoupon(stored)
  }, [])
  const local = useSyncExternalStore(subscribeCart, cartSnapshot, cartServerSnapshot)
  const { cart, auth } = useServerCart()
  const guestAllowed = useGuestCheckoutAllowed()
  const pricing = cart?.pricing
  const guestQuoteItems = useMemo(() => local.map((line) => ({
    product_id: Number(line.productId) || 0,
    product_variant_id: line.variantId ?? null,
    quantity: line.qty,
  })), [local])
  // The quote is public and independent of session state. Start it while the cart
  // session is still resolving so a slow authenticated-cart probe cannot delay a
  // guest's package discount; discard it if the server cart proves authenticated.
  const guestPackageQuote = usePublicPackageQuote(guestQuoteItems, auth !== "auth")
  // Guests go straight to checkout when the store allows guest orders; otherwise via login.
  const checkoutHref = auth === "auth" || guestAllowed ? "/checkout" : `/login?next=${encodeURIComponent("/checkout")}`

  const lines: Line[] =
    auth === "auth"
      ? (cart?.items ?? []).map((line) => {
          const { price, regular } = serverLinePrice(cart, line)
          return {
            key: String(line.id),
            name: line.product.name,
            variant: line.variant?.name ?? null,
            image: line.variant?.image_url || line.product.cover_image_url || line.product.image_url,
            price,
            regular,
            qty: line.quantity,
            href: line.product.slug ? `/product/${line.product.slug}` : undefined,
            onQty: (qty: number) => void setServerLineQty(line.id, qty),
            onRemove: () => void removeServerLine(line.id),
          }
        })
      : local.map((line) => ({
          key: cartLineKey(line),
          name: line.name,
          variant: line.variantName ?? null,
          image: line.image,
          price: line.price,
          regular: line.compare && line.compare > line.price ? line.compare : 0,
          qty: line.qty,
          href: `/product/${line.slug}`,
          onQty: (qty: number) => setQty(cartLineKey(line), qty),
          onRemove: () => setQty(cartLineKey(line), 0),
        }))
  const count = lines.reduce((sum, l) => sum + l.qty, 0)
  const localSubtotal = lines.reduce((sum, l) => sum + l.price * l.qty, 0)
  const total = auth === "auth" && pricing?.subtotal_minor != null
    ? pricing.subtotal_minor
    : guestPackageQuote?.subtotal_minor ?? localSubtotal
  const savings = lines.reduce((sum, l) => sum + (l.regular && l.regular > l.price ? (l.regular - l.price) * l.qty : 0), 0)
  const couponDiscount = applied ? Math.min(applied.discount, total) : 0
  const membershipDiscount = auth === "auth"
    ? Math.min(Math.max(0, cart?.membership_discount?.discount_minor ?? 0), Math.max(0, total - couponDiscount))
    : 0
  const packageDiscountRaw = auth === "auth"
    ? Math.max(0, cart?.package_discount_minor ?? cart?.package_discount?.discount_minor ?? 0)
    : Math.max(0, guestPackageQuote?.package_discount_minor ?? 0)
  const packageDiscount = Math.min(packageDiscountRaw, Math.max(0, total - couponDiscount - membershipDiscount))
  const packageDiscountLabel = cart?.package_discount?.label
    || (guestPackageQuote?.package_discount?.title ? `تخفیف پکیج «${guestPackageQuote.package_discount.title}»` : "تخفیف پکیج")
  const payable = Math.max(0, total - couponDiscount - membershipDiscount - packageDiscount)

  async function applyCoupon(override?: string) {
    const code = (override ?? coupon).trim()
    if (override) setCoupon(override)
    if (!code) {
      setCouponNote(tx("cart.coupon_empty"))
      return
    }
    setCouponBusy(true)
    const res = await previewCoupon(code, total)
    setCouponBusy(false)
    if (!res.ok) {
      setApplied(null)
      storeCoupon(null)
      setCouponNote(res.message || tx("cart.coupon_invalid"))
      return
    }
    setApplied({ code: res.data.code, discount: res.data.discount_minor, freeShipping: res.data.free_shipping })
    storeCoupon(res.data.code)
    setCouponNote(tx("cart.coupon_applied"))
  }

  return (
    <div className="sfc-cart sfc-container">
      {!lines.length && auth !== "loading" ? <p className="sfc-cart__flash">{tx("cart.empty_flash")}</p> : null}
      <ClassicCheckoutSteps active={0} />
      {showFreeShip && freeShipThreshold > 0 ? (
        <FreeShippingBar total={total} threshold={freeShipThreshold} />
      ) : null}
      {/* The step bar already carries the page title; the old H1 repeated it verbatim. */}
      {showCoupon && lines.length ? (
        <ClassicCouponChooser
          subtotal={total}
          appliedCode={applied?.code ?? null}
          busy={couponBusy}
          onApply={(code) => void applyCoupon(code)}
          onRemove={() => {
            setApplied(null)
            storeCoupon(null)
            setCoupon("")
            setCouponNote("")
          }}
        />
      ) : null}
      <div className="sfc-cart__grid">
        <div className="sfc-cart__main">
          {auth === "loading" ? (
            <div className="sfc-box sfc-cart__empty">
              <span className="sfc-empty-note">{tx("header.loading")}</span>
            </div>
          ) : !lines.length ? (
            <div className="sfc-box sfc-cart__empty">
              <SadIcon />
              <h2>{tx("cart.empty_title")}</h2>
              <p>{tx("cart.empty_text")}</p>
              <div className="sfc-cart__links">
                <Link href="/shop">
                  مشاهده همه محصولات <IconChevronLeft size={12} />
                </Link>
                <Link href="/amazing-offers">
                  محصولات شگفت‌انگیز <IconChevronLeft size={12} />
                </Link>
              </div>
            </div>
          ) : (
            <div className="sfc-box sfc-cart__lines">
              {auth !== "auth" ? <p className="sfc-cart__guest">{tx("cart.guest_note")}</p> : null}
              {lines.map((line) => (
                <div key={line.key} className="sfc-cart-line">
                  <span className="sfc-cart-line__img">{line.image ? <OptImg loading="lazy" decoding="async" {...optImg(line.image)} alt="" /> : null}</span>
                  <div className="sfc-cart-line__body">
                    {line.href ? (
                      <Link href={line.href} className="sfc-cart-line__name">
                        {line.name}
                      </Link>
                    ) : (
                      <span className="sfc-cart-line__name">{line.name}</span>
                    )}
                    {line.variant ? <span className="sfc-cart-line__variant">{line.variant}</span> : null}
                    <span className="sfc-cart-line__prices">
                      {line.regular && line.regular > line.price ? (
                        <del className="sfc-price__old" aria-label="قیمت قبل از تخفیف">{digits(line.regular)}</del>
                      ) : null}
                      <ClassicAmount value={line.price} className="sfc-cart-line__price" />
                    </span>
                  </div>
                  <div className="sfc-cart-line__controls">
                    <div className="sfc-stepper sfc-stepper--sm">
                      <button type="button" aria-label="افزایش" onClick={() => line.onQty(Math.min(99, line.qty + 1))}>
                        <IconPlus size={14} />
                      </button>
                      <span className="sfc-stepper__value">{digits(line.qty)}</span>
                      <button type="button" aria-label="کاهش" onClick={() => line.onQty(Math.max(0, line.qty - 1))}>
                        <IconMinus size={14} />
                      </button>
                    </div>
                    {line.onRemove ? (
                      <button type="button" className="sfc-link-btn sfc-cart-line__remove" onClick={() => line.onRemove?.()}>
                        حذف
                      </button>
                    ) : null}
                  </div>
                  <ClassicAmount value={line.price * line.qty} className="sfc-cart-line__total" />
                </div>
              ))}
              {auth !== "auth" ? (
                <button type="button" className="sfc-link-btn" onClick={() => clearCart()}>
                  {tx("cart.clear")}
                </button>
              ) : null}
              {showCoupon ? (
                <form
                  className="sfc-coupon"
                  onSubmit={(event) => {
                    event.preventDefault()
                    void applyCoupon()
                  }}
                >
                  <input
                    value={coupon}
                    onChange={(e) => setCoupon(e.target.value)}
                    placeholder={tx("cart.coupon_placeholder")}
                    aria-label={tx("checkout.coupon_label")}
                  />
                  <button type="submit" className="sfc-btn sfc-btn--sm" disabled={couponBusy}>
                    {tx("cart.coupon_apply")}
                  </button>
                  {couponNote ? <span className="sfc-coupon__note">{couponNote}</span> : null}
                </form>
              ) : null}
            </div>
          )}
        </div>
        <aside className={`sfc-cart__side ${stickySummary ? "is-sticky" : ""}`} data-sticky-summary={stickySummary ? "1" : "0"}>
          {lines.length ? (
            <>
            <div className="sfc-box sfc-summary">
              <div className="sfc-summary__row">
                <span>قیمت کالاها ({digits(count)})</span>
                <ClassicAmount value={total} />
              </div>
              {savings > 0 ? (
                <div className="sfc-summary__row sfc-summary__row--discount">
                  <span>سود شما از تخفیف کالاها</span>
                  <ClassicAmount value={savings} />
                </div>
              ) : null}
              {pricing?.purchase_type === "installment" && pricing.installment_monthly_minor ? (
                <div className="sfc-summary__row">
                  <span>{digits(pricing.installment_months ?? 0)} قسط ماهانه</span>
                  <ClassicAmount value={pricing.installment_monthly_minor} />
                </div>
              ) : null}
              {couponDiscount > 0 && applied ? (
                <div className="sfc-summary__row sfc-summary__row--discount">
                  <span>
                    {tx("cart.discount_label")} ({applied.code})
                  </span>
                  <ClassicAmount value={couponDiscount} />
                </div>
              ) : null}
              {membershipDiscount > 0 ? (
                <div className="sfc-summary__row sfc-summary__row--discount">
                  <span>{cart?.membership_discount?.label || "تخفیف عضویت"}</span>
                  <ClassicAmount value={membershipDiscount} />
                </div>
              ) : null}
              {packageDiscount > 0 ? (
                <div className="sfc-summary__row sfc-summary__row--discount">
                  <span>{packageDiscountLabel}</span>
                  <ClassicAmount value={packageDiscount} />
                </div>
              ) : null}
              <div className="sfc-summary__row sfc-summary__row--total">
                <span>{tx("cart.total_label")}</span>
                <ClassicAmount value={payable} />
              </div>
              <Link
                href={checkoutHref}
                className="sfc-btn sfc-btn--block sfc-btn--lg sfc-cart__checkout-cta"
              >
                {auth === "auth" || guestAllowed ? "ادامه فرایند خرید" : "ورود و ادامه خرید"}
              </Link>
            </div>
            {stickySummary ? (
              <div className="sfc-cart__mobile-bar" aria-hidden="false">
                <div>
                  <span>قابل پرداخت</span>
                  <ClassicAmount value={payable} />
                </div>
                <Link
                  href={checkoutHref}
                  className="sfc-btn sfc-btn--sm"
                >
                  تسویه
                </Link>
              </div>
            ) : null}
            </>
          ) : null}
          {auth !== "auth" ? (
            <Link href={`/login?next=${encodeURIComponent("/cart")}`} className="sfc-box sfc-side-card">
              <span className="sfc-side-card__head">
                <span className="sfc-side-card__icon">
                  <IconUser size={16} />
                </span>
                <strong>{tx("cart.login_card_title")}</strong>
                <IconChevronLeft size={16} className="sfc-side-card__chev" />
              </span>
              <span className="sfc-side-card__text">{tx("cart.login_card_text")}</span>
            </Link>
          ) : null}
          {showCountdown ? (
            <div className="sfc-box sfc-side-card">
              <span className="sfc-side-card__head">
                <strong>{tx("cart.deals_card_title")}</strong>
                <Link href="/amazing-offers" className="sfc-side-card__more">
                  مشاهده محصولات <IconChevronLeft size={12} />
                </Link>
              </span>
              <Countdown />
            </div>
          ) : null}
        </aside>
      </div>
    </div>
  )
}
