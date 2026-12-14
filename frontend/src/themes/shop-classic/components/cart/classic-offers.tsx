"use client"

import Link from "next/link"
import { useEffect, useMemo, useState } from "react"

import type { ShopProduct } from "@/builder/catalog"
import { useCatalog } from "@/builder/storefront/use-catalog"

import { useShopClassicSettings } from "../../lib/settings-client"
import { IconChevronLeft, IconPercent } from "../header/icons"
import { AmazingCard } from "../home/amazing-offers"

/* «کلاسیک» offers page (P8) — reference `page-offers.php`:
 * red amazing header strip with the live countdown → offers banner (desktop and
 * mobile art) → «N محصول» counter → grid of amazing cards → «بارگذاری بیشتر». */

function fa(value: number | string): string {
  return String(value).replace(/\d/g, (d) => "۰۱۲۳۴۵۶۷۸۹"[Number(d)])
}

function pad(value: number): string {
  return fa(value).padStart(2, "۰")
}

/** Live D:H:M:S countdown — same ticks as the reference `cart-side-offer-timer`. */
function useCountdown(endInput: string) {
  const end = useMemo(() => {
    if (!endInput) return 0
    const parsed = Date.parse(endInput)
    return Number.isFinite(parsed) ? parsed : 0
  }, [endInput])
  // The interval owns the clock: the first tick lands one second in, so no
  // synchronous setState inside the effect (which would cascade renders).
  const [now, setNow] = useState(() => Date.now())

  useEffect(() => {
    if (!end) return
    const timer = window.setInterval(() => setNow(Date.now()), 1000)
    return () => window.clearInterval(timer)
  }, [end])

  if (!end) return null
  const diff = Math.max(0, end - now)
  const days = Math.floor(diff / 86400000)
  const hours = Math.floor((diff % 86400000) / 3600000)
  const minutes = Math.floor((diff % 3600000) / 60000)
  const seconds = Math.floor((diff % 60000) / 1000)
  return { days, hours, minutes, seconds, done: diff === 0 }
}

export function ClassicOffersPage({
  bannerImage,
  bannerMobileImage,
  bannerHref,
  title = "پیشنهادهای شگفت‌انگیز",
  slogan = "شگفت انگیزت",
  timerEnd = "",
}: {
  bannerImage?: string
  bannerMobileImage?: string
  bannerHref?: string
  title?: string
  slogan?: string
  timerEnd?: string
}) {
  const settings = useShopClassicSettings()
  const commerce = settings.commerce ?? {}
  // The banner block below (desktop art + a `max-width:767px` source for mobile) was
  // always rendered but nothing fed it: the settings panel edits
  // `commerce.offers_banner_*` and the page dropped them on the floor, so a merchant
  // could upload two banners and see neither. An explicit widget prop still wins, so
  // a builder-authored offers block keeps its own art.
  const bannerDesktop = bannerImage || String(commerce.offers_banner_image ?? "").trim()
  const bannerMobile = bannerMobileImage || String(commerce.offers_banner_mobile ?? "").trim()
  const bannerLink = bannerHref || String(commerce.offers_banner_href ?? "").trim()
  const bannerTimer = timerEnd || String(commerce.offers_timer_end ?? "").trim()
  const catalog = useCatalog(48)
  const [visible, setVisible] = useState(24)
  const timer = useCountdown(bannerTimer)

  const offers = useMemo(
    () => catalog.products.filter((product) => product.compare && product.compare > product.price),
    [catalog.products],
  )
  const rows = offers.length ? offers : catalog.products
  const shown = rows.slice(0, visible)

  return (
    <div className="sc-offers">
      {/* amazing header strip (reference red bar + timer) */}
      <div className="sc-offers__header">
        <div className="sc-container sc-offers__header-inner">
          <span className="sc-offers__slogan">
            <IconPercent size={17} />
            {slogan}
          </span>
          {timer ? (
            <span className="sc-timer sc-timer--lg" dir="ltr" aria-live="off" aria-label="زمان باقی‌مانده">
              <span>
                <b>{pad(timer.seconds)}</b>
              </span>
              <span>
                <i>:</i>
                <b>{pad(timer.minutes)}</b>
              </span>
              <span>
                <i>:</i>
                <b>{pad(timer.hours)}</b>
              </span>
              <span>
                <i>:</i>
                <b>{pad(timer.days)}</b>
              </span>
            </span>
          ) : null}
        </div>
      </div>

      {/* banner — desktop and mobile art */}
      {bannerDesktop || bannerMobile ? (
        <div className="sc-container">
          <section className="sc-offers__banner">
            <Link href={bannerLink || "/amazing-offers"}>
              <picture>
                {bannerMobile ? <source media="(max-width: 767px)" srcSet={bannerMobile} /> : null}
                <img src={bannerDesktop || bannerMobile} alt={title} loading="eager" />
              </picture>
            </Link>
          </section>
        </div>
      ) : null}

      <section className="sc-container sc-offers__content">
        <div className="sc-offers__title">
          <h1>{title}</h1>
          <span className="sc-offers__count">
            <em>{fa(rows.length)}</em>
            <span>محصول</span>
          </span>
        </div>

        {shown.length === 0 ? (
          <div className="sc-empty">
            <strong>در حال حاضر پیشنهاد شگفت‌انگیزی فعال نیست</strong>
            <span>به‌زودی پیشنهادهای جدید در این صفحه منتشر می‌شود.</span>
            <Link href="/shop" className="sc-btn">
              مشاهده همه کالاها
            </Link>
          </div>
        ) : (
          <>
            <div className="sc-offers__grid">
              {shown.map((product) => (
                <AmazingCard key={product.slug} product={product} />
              ))}
            </div>
            {rows.length > visible ? (
              <div className="sc-offers__more">
                <button type="button" className="sc-btn sc-btn--ghost" onClick={() => setVisible((v) => v + 24)}>
                  بارگذاری بیشتر
                  <IconChevronLeft size={14} />
                </button>
              </div>
            ) : null}
          </>
        )}

        {commerce.cart_sticky_summary ? <span hidden aria-hidden="true" /> : null}
      </section>
    </div>
  )
}

export type { ShopProduct }
