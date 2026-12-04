"use client"

/**
 * Webina storefront chrome extras (opt-in via store-header props):
 * AJAX live search with a focus panel, a mobile drawer and a glass bottom access bar.
 * Nothing here renders unless the header widget turns it on, so other storefronts stay as they were.
 */
import { Grid2x2, Home, Menu, Moon, Search, ShoppingBag, Sun, Trash2, UserRound, X, ChevronLeft, Clock3, Flame, Sparkles } from "lucide-react"
import Link from "next/link"
import { usePathname, useRouter } from "next/navigation"
import { useLocale } from "next-intl"
import { useCallback, useEffect, useMemo, useRef, useState, type ReactNode } from "react"

import { formatNumber, normalizeUiLocale } from "@/lib/locale"
import { useBuilderMoney } from "../money"
import type { ShopCategory, ShopProduct } from "../catalog"
import { fetchCatalogPayload } from "./use-catalog"
import "./vivid-chrome.css"

/** Instagram glyph (brand icons are not shipped by lucide). */
export function Instagram(props: { "aria-hidden"?: boolean; className?: string }) {
  return (
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" strokeWidth="2" strokeLinecap="round" strokeLinejoin="round" width="1em" height="1em" {...props}>
      <rect x="3" y="3" width="18" height="18" rx="5" />
      <circle cx="12" cy="12" r="4" />
      <circle cx="17.5" cy="6.5" r="0.6" fill="currentColor" />
    </svg>
  )
}

const HISTORY_KEY = "wb_search_history"

function readHistory(): string[] {
  if (typeof window === "undefined") return []
  try {
    const parsed = JSON.parse(window.localStorage.getItem(HISTORY_KEY) || "[]") as unknown
    return Array.isArray(parsed) ? parsed.filter((s): s is string => typeof s === "string" && s.trim() !== "").slice(0, 8) : []
  } catch {
    return []
  }
}

function writeHistory(list: string[]) {
  try {
    if (list.length) window.localStorage.setItem(HISTORY_KEY, JSON.stringify(list.slice(0, 8)))
    else window.localStorage.removeItem(HISTORY_KEY)
  } catch {
    /* private mode */
  }
}

function useNarrow(query = "(max-width: 767px)") {
  const [narrow, setNarrow] = useState(false)
  useEffect(() => {
    const mq = window.matchMedia(query)
    const sync = () => setNarrow(mq.matches)
    sync()
    mq.addEventListener("change", sync)
    return () => mq.removeEventListener("change", sync)
  }, [query])
  return narrow
}

function useScrollLock(locked: boolean) {
  useEffect(() => {
    if (!locked) return
    const html = document.documentElement
    const prev = html.style.overflow
    html.style.overflow = "hidden"
    return () => {
      html.style.overflow = prev
    }
  }, [locked])
}

function reduceMotion() {
  return typeof window !== "undefined" && window.matchMedia("(prefers-reduced-motion: reduce)").matches
}

/** Stagger children in with GSAP (lazy-loaded, skipped for reduced motion). */
function useStaggerIn(active: boolean, root: React.RefObject<HTMLElement | null>, selector: string) {
  useEffect(() => {
    if (!active || reduceMotion() || !root.current) return
    let alive = true
    void import("gsap").then(({ gsap }) => {
      if (!alive || !root.current) return
      const items = root.current.querySelectorAll(selector)
      if (!items.length) return
      gsap.fromTo(items, { opacity: 0, y: 14 }, { opacity: 1, y: 0, duration: 0.42, ease: "power2.out", stagger: 0.035, clearProps: "opacity,transform" })
    })
    return () => {
      alive = false
    }
  }, [active, root, selector])
}

export type LiveSearchOptions = {
  placeholder: string
  popular: string[]
  bestTitle: string
  bannerImage: string
  bannerTitle: string
  bannerText: string
  bannerHref: string
}

/**
 * Debounced AJAX product search. Inline field on desktop (dropdown panel), full-screen sheet on
 * phones. Before typing: popular chips, recent searches (localStorage, clearable), best sellers and
 * an optional promo banner.
 */
export function StoreLiveSearch({ options, variant = "inline" }: { options: LiveSearchOptions; variant?: "inline" | "icon" }) {
  const router = useRouter()
  const money = useBuilderMoney()
  const narrow = useNarrow()
  const [open, setOpen] = useState(false)
  const [query, setQuery] = useState("")
  const [hits, setHits] = useState<ShopProduct[] | null>(null)
  const [loading, setLoading] = useState(false)
  const [best, setBest] = useState<ShopProduct[]>([])
  const [history, setHistory] = useState<string[]>([])
  const wrap = useRef<HTMLDivElement>(null)
  const panel = useRef<HTMLDivElement>(null)
  const input = useRef<HTMLInputElement>(null)
  const seq = useRef(0)
  const sheet = open && (narrow || variant === "icon")
  useScrollLock(sheet)

  useEffect(() => setHistory(readHistory()), [])

  // Best sellers load once, the first time the panel opens.
  const bestLoaded = useRef(false)
  useEffect(() => {
    if (!open || bestLoaded.current) return
    bestLoaded.current = true
    void fetchCatalogPayload(new URLSearchParams({ per_page: "12", page: "1", sort: "best_selling" }).toString()).then((payload) => {
      setBest((payload?.items ?? []).slice(0, 4))
    })
  }, [open])

  // Debounced query (250ms); stale responses are dropped.
  const term = query.trim()
  useEffect(() => {
    if (term.length < 2) {
      setHits(null)
      setLoading(false)
      return
    }
    setLoading(true)
    const id = ++seq.current
    const timer = window.setTimeout(() => {
      void fetchCatalogPayload(new URLSearchParams({ per_page: "12", page: "1", sort: "newest", q: term }).toString()).then((payload) => {
        if (id !== seq.current) return
        setHits((payload?.items ?? []).slice(0, 6))
        setLoading(false)
      })
    }, 250)
    return () => window.clearTimeout(timer)
  }, [term])

  useEffect(() => {
    if (!open) return
    const onDoc = (event: MouseEvent) => {
      if (sheet) return
      if (!wrap.current?.contains(event.target as Node)) setOpen(false)
    }
    const onKey = (event: KeyboardEvent) => {
      if (event.key === "Escape") setOpen(false)
    }
    document.addEventListener("mousedown", onDoc)
    document.addEventListener("keydown", onKey)
    return () => {
      document.removeEventListener("mousedown", onDoc)
      document.removeEventListener("keydown", onKey)
    }
  }, [open, sheet])

  useEffect(() => {
    if (sheet) window.setTimeout(() => input.current?.focus(), 60)
  }, [sheet])

  useStaggerIn(open, panel, ".wsx-anim")

  const submit = useCallback(
    (override?: string) => {
      const value = (override ?? query).trim()
      if (value) {
        const next = [value, ...readHistory().filter((s) => s !== value)].slice(0, 8)
        writeHistory(next)
        setHistory(next)
      }
      setOpen(false)
      router.push(value ? `/shop?q=${encodeURIComponent(value)}` : "/shop")
    },
    [query, router],
  )

  const field = (
    <form
      className="wsx-search__field"
      role="search"
      autoComplete="off"
      onSubmit={(event) => {
        event.preventDefault()
        submit()
      }}
    >
      <Search className="wsx-search__icon" aria-hidden />
      <input
        ref={input}
        value={query}
        onChange={(event) => {
          setQuery(event.target.value)
          setOpen(true)
        }}
        onFocus={() => setOpen(true)}
        placeholder={options.placeholder}
        aria-label={options.placeholder}
        aria-expanded={open}
        enterKeyHint="search"
      />
      {query ? (
        <button type="button" className="wsx-search__clear" aria-label="پاک کردن" onClick={() => setQuery("")}>
          <X aria-hidden />
        </button>
      ) : null}
      {sheet ? (
        <button type="button" className="wsx-search__cancel" onClick={() => setOpen(false)}>
          بستن
        </button>
      ) : null}
    </form>
  )

  const productRow = (p: ShopProduct) => (
    <Link key={p.slug} href={`/product/${p.slug}`} className="wsx-hit wsx-anim" onClick={() => setOpen(false)}>
      <span className="wsx-hit__img">{p.image ? <img src={p.imageCard || p.image} alt="" loading="lazy" /> : <span>{p.name.slice(0, 1)}</span>}</span>
      <span className="wsx-hit__body">
        <strong>{p.name}</strong>
        {p.category ? <small>{p.category}</small> : null}
      </span>
      <span className="wsx-hit__price">{money(p.price, p.compare || null)}</span>
    </Link>
  )

  const body = (
    <div ref={panel} className="wsx-panel" role="listbox">
      {term.length >= 2 ? (
        <>
          {loading && !hits ? <div className="wsx-skeleton wsx-anim" aria-hidden><span /><span /><span /></div> : null}
          {hits && hits.length ? <div className="wsx-hits">{hits.map(productRow)}</div> : null}
          {hits && !hits.length && !loading ? <p className="wsx-empty wsx-anim">نتیجه‌ای برای «{term}» پیدا نشد.</p> : null}
          <button type="button" className="wsx-all wsx-anim" onClick={() => submit()}>
            مشاهده همه نتایج «{term}»
            <ChevronLeft aria-hidden />
          </button>
        </>
      ) : (
        <>
          {options.popular.length ? (
            <section className="wsx-block wsx-anim">
              <h4><Flame aria-hidden />جستجوهای پرطرفدار</h4>
              <div className="wsx-chips">
                {options.popular.map((kw) => (
                  <button key={kw} type="button" className="wsx-chip" onClick={() => { setQuery(kw); submit(kw) }}>
                    {kw}
                  </button>
                ))}
              </div>
            </section>
          ) : null}
          {history.length ? (
            <section className="wsx-block wsx-anim">
              <h4>
                <Clock3 aria-hidden />جستجوهای اخیر شما
                <button type="button" className="wsx-block__clear" aria-label="پاک کردن جستجوهای اخیر" onClick={() => { writeHistory([]); setHistory([]) }}>
                  <Trash2 aria-hidden />
                </button>
              </h4>
              <div className="wsx-chips">
                {history.map((kw) => (
                  <button key={kw} type="button" className="wsx-chip is-muted" onClick={() => { setQuery(kw); submit(kw) }}>
                    {kw}
                  </button>
                ))}
              </div>
            </section>
          ) : null}
          {best.length ? (
            <section className="wsx-block wsx-anim">
              <h4><Sparkles aria-hidden />{options.bestTitle}</h4>
              <div className="wsx-best">
                {best.map((p) => (
                  <Link key={p.slug} href={`/product/${p.slug}`} className="wsx-best__card" onClick={() => setOpen(false)}>
                    <span className="wsx-best__img">{p.image ? <img src={p.imageCard || p.image} alt="" loading="lazy" /> : null}</span>
                    <strong>{p.name}</strong>
                    <span className="wsx-hit__price">{money(p.price, p.compare || null)}</span>
                  </Link>
                ))}
              </div>
            </section>
          ) : null}
          {options.bannerImage ? (
            <a href={options.bannerHref || "/shop"} className="wsx-banner wsx-anim" onClick={() => setOpen(false)}>
              <img src={options.bannerImage} alt="" loading="lazy" />
              {options.bannerTitle || options.bannerText ? (
                <span className="wsx-banner__copy">
                  {options.bannerTitle ? <strong>{options.bannerTitle}</strong> : null}
                  {options.bannerText ? <small>{options.bannerText}</small> : null}
                </span>
              ) : null}
            </a>
          ) : null}
        </>
      )}
    </div>
  )

  if (variant === "icon" && !open) {
    return (
      <button type="button" className="wsx-icon-btn" aria-label={options.placeholder} onClick={() => setOpen(true)}>
        <Search aria-hidden />
      </button>
    )
  }

  if (sheet) {
    return (
      <>
        {variant === "icon" ? (
          <button type="button" className="wsx-icon-btn" aria-label={options.placeholder} onClick={() => setOpen(true)}>
            <Search aria-hidden />
          </button>
        ) : (
          <div className="wsx-search wsx-search--placeholder">{field}</div>
        )}
        <div className="wsx-sheet" role="dialog" aria-modal="true" aria-label={options.placeholder}>
          <div className="wsx-sheet__head">{field}</div>
          <div className="wsx-sheet__body">{body}</div>
        </div>
      </>
    )
  }

  return (
    <div ref={wrap} className={`wsx-search ${open ? "is-open" : ""}`}>
      {field}
      {open ? <div className="wsx-dropdown">{body}</div> : null}
    </div>
  )
}

export type DrawerLink = { label: string; href: string }

export function StoreMobileDrawer({
  open,
  onClose,
  links,
  categories,
  siteName,
  logoUrl,
  dark,
  onToggleTheme,
  instagram,
  instagramLabel,
  account,
}: {
  open: boolean
  onClose: () => void
  links: DrawerLink[]
  categories: ShopCategory[]
  siteName: string
  logoUrl?: string | null
  dark: boolean
  onToggleTheme: () => void
  instagram?: string
  instagramLabel?: string
  account: { href: string; label: string }
}) {
  const sheet = useRef<HTMLDivElement>(null)
  const [shown, setShown] = useState(false)
  useScrollLock(open)
  useEffect(() => {
    if (!open) {
      setShown(false)
      return
    }
    const id = window.requestAnimationFrame(() => setShown(true))
    const onKey = (event: KeyboardEvent) => {
      if (event.key === "Escape") onClose()
    }
    document.addEventListener("keydown", onKey)
    return () => {
      window.cancelAnimationFrame(id)
      document.removeEventListener("keydown", onKey)
    }
  }, [open, onClose])
  useStaggerIn(shown, sheet, ".wsx-anim")
  if (!open) return null
  const igHandle = instagram ? instagram.replace(/^https?:\/\/(www\.)?instagram\.com\//i, "").replace(/\/.*$/, "") : ""
  return (
    <div className={`wsx-drawer ${shown ? "is-shown" : ""}`} role="dialog" aria-modal="true" aria-label="منو">
      <button type="button" className="wsx-drawer__scrim" aria-label="بستن منو" onClick={onClose} />
      <div ref={sheet} className="wsx-drawer__sheet">
        <div className="wsx-drawer__head">
          <Link href="/" className="wsx-drawer__brand" onClick={onClose}>
            {logoUrl ? <img src={logoUrl} alt={siteName} /> : <span className="wsx-drawer__mark">{siteName.slice(0, 1)}</span>}
            <strong>{siteName}</strong>
          </Link>
          <button type="button" className="wsx-icon-btn" aria-label="بستن منو" onClick={onClose}>
            <X aria-hidden />
          </button>
        </div>
        <nav className="wsx-drawer__nav" aria-label="منوی اصلی">
          {links.map((link) => (
            <Link key={link.href + link.label} href={link.href} className="wsx-drawer__link wsx-anim" onClick={onClose}>
              <span>{link.label}</span>
              <ChevronLeft aria-hidden />
            </Link>
          ))}
        </nav>
        {categories.length ? (
          <section className="wsx-drawer__cats">
            <h4 className="wsx-anim">دسته‌بندی‌ها</h4>
            <div className="wsx-drawer__cat-grid">
              {categories.slice(0, 12).map((cat) => (
                <Link key={cat.slug} href={`/shop?category=${cat.slug}`} className="wsx-drawer__cat wsx-anim" onClick={onClose}>
                  <span className="wsx-drawer__cat-img">{cat.image ? <img src={cat.image} alt="" loading="lazy" /> : <Grid2x2 aria-hidden />}</span>
                  <span>{cat.name}</span>
                </Link>
              ))}
            </div>
          </section>
        ) : null}
        <div className="wsx-drawer__foot">
          <Link href={account.href} className="wsx-drawer__row wsx-anim" onClick={onClose}>
            <UserRound aria-hidden />
            <span>{account.label}</span>
          </Link>
          <button type="button" className="wsx-drawer__row wsx-anim" onClick={onToggleTheme}>
            {dark ? <Sun aria-hidden /> : <Moon aria-hidden />}
            <span>{dark ? "حالت روشن" : "حالت تیره"}</span>
          </button>
          {instagram ? (
            <a href={instagram} target="_blank" rel="noopener noreferrer" className="wsx-ig wsx-anim">
              <span className="wsx-ig__icon"><Instagram aria-hidden /></span>
              <span className="wsx-ig__copy">
                <strong>{instagramLabel || "ما را در اینستاگرام دنبال کن"}</strong>
                {igHandle ? <small dir="ltr">@{igHandle}</small> : null}
              </span>
              <ChevronLeft aria-hidden />
            </a>
          ) : null}
        </div>
      </div>
    </div>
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
  return (
    <>
      <div className="wsx-bar-spacer" aria-hidden />
      <nav ref={bar} className="wsx-bar" aria-label="دسترسی سریع">
        {items.map((item) => {
          const href = item.href === "/account" ? accountHref : item.href
          const content = (
            <>
              <span className="wsx-bar__icon">
                {barIcon(item.icon)}
                {item.href === "/cart" && cartCount > 0 ? <span className="wsx-bar__badge">{formatNumber(cartCount, normalizeUiLocale(locale))}</span> : null}
              </span>
              <span className="wsx-bar__label">{item.label}</span>
            </>
          )
          if (item.href === "#menu") {
            return (
              <button key={item.label} type="button" className="wsx-bar__item" onClick={onMenu}>
                {content}
              </button>
            )
          }
          return (
            <Link key={item.label} href={href} className={`wsx-bar__item ${isActive(item.href) ? "is-active" : ""}`} aria-current={isActive(item.href) ? "page" : undefined}>
              {content}
            </Link>
          )
        })}
      </nav>
    </>
  )
}

export function useSplitLines(raw: unknown): string[] {
  return useMemo(
    () => (typeof raw === "string" ? raw.split(/\n|،|,/).map((s) => s.trim()).filter(Boolean).slice(0, 12) : []),
    [raw],
  )
}
