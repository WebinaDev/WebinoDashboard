"use client"

import Link from "next/link"
import { useEffect, useState } from "react"

import { IconChevronLeft, IconClose, IconHeart } from "../header/icons"

/* «کلاسیک» 404 (P10) — reference `notfound` composition: circular countdown that
 * walks the visitor back home, big 404 mark, search box and the two footer links
 * (back home + brand credit). All strings are Persian, tone follows the skin. */

const SECONDS = 10

export function ClassicSiteNotFound({
  homeHref = "/",
  seconds = SECONDS,
  credit = "",
}: {
  homeHref?: string
  seconds?: number
  credit?: string
}) {
  const [left, setLeft] = useState(seconds)
  const [query, setQuery] = useState("")

  useEffect(() => {
    const timer = window.setInterval(() => setLeft((value) => (value > 0 ? value - 1 : 0)), 1000)
    return () => window.clearInterval(timer)
  }, [])

  useEffect(() => {
    if (left > 0) return
    const go = window.setTimeout(() => {
      window.location.href = homeHref
    }, 600)
    return () => window.clearTimeout(go)
  }, [left, homeHref])

  const progress = Math.max(0, Math.min(1, left / seconds))
  const circumference = 2 * Math.PI * 28

  return (
    <div className="sc-notfound">
      <div className="sc-container sc-notfound__inner">
        <div className="sc-notfound__timer">
          <span className="sc-notfound__ring">
            <svg width="60" height="60" aria-hidden="true">
              <circle cx="30" cy="30" r="28" fill="transparent" className="sc-notfound__ring-base" />
              <circle
                cx="30"
                cy="30"
                r="28"
                fill="transparent"
                className="sc-notfound__ring-fill"
                strokeLinecap="round"
                strokeDasharray={circumference}
                strokeDashoffset={circumference * (1 - progress)}
              />
            </svg>
            <em>{String(left).replace(/\d/g, (d) => "۰۱۲۳۴۵۶۷۸۹"[Number(d)])}</em>
          </span>
          <span>ثانیه دیگر می‌رویم به صفحه اصلی ...</span>
        </div>

        <strong className="sc-notfound__mark" aria-hidden="true">
          ۴۰۴
        </strong>
        <h1 className="sc-notfound__txt">متاسفانه صفحه مورد نظر یافت نشد</h1>

        <form
          className="sc-notfound__form"
          role="search"
          action="/search"
          onSubmit={(event) => {
            event.preventDefault()
            const value = query.trim()
            window.location.href = value ? `/search?q=${encodeURIComponent(value)}` : "/search"
          }}
        >
          <input type="search" name="q" value={query} onChange={(event) => setQuery(event.target.value)} placeholder="مجدد جستجو نمایید ..." aria-label="جستجو" />
          <button type="submit" aria-label="جستجو">
            <IconChevronLeft size={15} />
          </button>
        </form>

        <div className="sc-notfound__footer">
          <Link href={homeHref} className="sc-notfound__home">
            بازگشت به صفحه اصلی
            <IconChevronLeft size={14} />
          </Link>
          {credit ? (
            <span className="sc-notfound__credit">
              <IconHeart size={13} filled />
              {credit}
            </span>
          ) : (
            <span className="sc-notfound__credit" aria-hidden="true">
              <IconClose size={13} />
            </span>
          )}
        </div>
      </div>
    </div>
  )
}
