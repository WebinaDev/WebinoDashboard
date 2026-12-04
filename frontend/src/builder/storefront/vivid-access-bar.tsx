"use client"

/** Webina storefront mobile access bar + small header helpers (kept out of the lazy live-search chunk). */
import { Grid2x2, Home, Menu, Search, ShoppingBag, UserRound } from "lucide-react"
import Link from "next/link"
import { usePathname } from "next/navigation"
import { useEffect, useMemo, useRef, useState, type ReactNode } from "react"
import { createPortal } from "react-dom"

import { formatNumber, normalizeUiLocale } from "@/lib/locale"
import { useLocale } from "next-intl"
import "./vivid-chrome.css"

function reduceMotion() {
  return typeof window !== "undefined" && window.matchMedia?.("(prefers-reduced-motion: reduce)").matches
}

export function Instagram(props: { "aria-hidden"?: boolean; className?: string }) {
  return (
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" width="1em" height="1em" {...props}>
      <rect x="3" y="3" width="18" height="18" rx="5" />
      <circle cx="12" cy="12" r="4" />
      <circle cx="17.5" cy="6.5" r="0.6" fill="currentColor" />
    </svg>
  )
}

export type AccessBarItem = { label: string; href: string; icon: string }

export const DEFAULT_ACCESS_BAR: AccessBarItem[] = [
  { label: "خانه", href: "/", icon: "home" },
  { label: "دسته‌بندی", href: "#menu", icon: "grid" },
  { label: "سبد خرید", href: "/cart", icon: "bag" },
  { label: "حساب کاربری", href: "/account", icon: "user" },
]

function barIcon(icon: string): ReactNode {
  switch (icon) {
    case "home":
      return <Home aria-hidden />
    case "grid":
      return <Grid2x2 aria-hidden />
    case "bag":
    case "cart":
      return <ShoppingBag aria-hidden />
    case "user":
      return <UserRound aria-hidden />
    case "search":
      return <Search aria-hidden />
    case "instagram":
      return <Instagram aria-hidden />
    default:
      return <Menu aria-hidden />
  }
}

export function parseAccessBar(raw: unknown): AccessBarItem[] {
  if (typeof raw !== "string" || !raw.trim()) return DEFAULT_ACCESS_BAR
  const rows = raw
    .split("\n")
    .map((line) => line.split("|").map((s) => s.trim()))
    .filter(([label, href]) => label && href)
    .map(([label, href, icon]) => ({ label, href, icon: icon || "menu" }))
  return rows.length ? rows.slice(0, 5) : DEFAULT_ACCESS_BAR
}

/** Sticky glass bottom bar for phones. `#menu` opens the drawer; `/cart` carries the cart count. */
export function StoreMobileAccessBar({ items, cartCount, onMenu, accountHref }: { items: AccessBarItem[]; cartCount: number; onMenu: () => void; accountHref: string }) {
  const pathname = usePathname() || "/"
  const locale = useLocale()
  const bar = useRef<HTMLElement>(null)
  const prevCount = useRef(cartCount)
  useEffect(() => {
    if (cartCount > prevCount.current && !reduceMotion() && bar.current) {
      const badge = bar.current.querySelector(".wsx-bar__badge")
      if (badge) void import("gsap").then(({ gsap }) => gsap.fromTo(badge, { scale: 0.4 }, { scale: 1, duration: 0.5, ease: "back.out(3)" }))
    }
    prevCount.current = cartCount
  }, [cartCount])
  const isActive = (href: string) => (href === "/" ? pathname === "/" : href.startsWith("/") && pathname.startsWith(href))
  // Portal to <body>: a transformed/filtered ancestor (sticky header blur, motion wrappers) breaks
  // both position:fixed and backdrop-filter, which made the bar look flat instead of glass.
  const [host, setHost] = useState<HTMLElement | null>(null)
  useEffect(() => setHost(document.body), [])
  if (!host) return null
  return createPortal(
    <div className="wsx-bar-host">
      <nav ref={bar} className="wsx-bar" aria-label="دسترسی سریع">
        {items.map((item) => {
          const href = item.href === "/account" ? accountHref : item.href
          const content = (
            <>
              <span className="wsx-bar__icon">
                {barIcon(item.icon)}
                {item.href === "/cart" && cartCount > 0 ? <span className="wsx-bar__badge">{formatNumber(cartCount, normalizeUiLocale(locale))}</span> : null}
              </span>
            </>
          )
          if (item.href === "#menu") {
            return (
              <button key={item.label} type="button" className="wsx-bar__item" aria-label={item.label} title={item.label} onClick={onMenu}>
                {content}
              </button>
            )
          }
          return (
            <Link key={item.label} href={href} className={`wsx-bar__item ${isActive(item.href) ? "is-active" : ""}`} aria-label={item.href === "/cart" && cartCount > 0 ? `${item.label} (${cartCount})` : item.label} title={item.label} aria-current={isActive(item.href) ? "page" : undefined}>
              {content}
            </Link>
          )
        })}
      </nav>
    </div>,
    host,
  )
}

export function useSplitLines(raw: unknown): string[] {
  return useMemo(
    () => (typeof raw === "string" ? raw.split(/\n|،|,/).map((s) => s.trim()).filter(Boolean).slice(0, 12) : []),
    [raw],
  )
}
