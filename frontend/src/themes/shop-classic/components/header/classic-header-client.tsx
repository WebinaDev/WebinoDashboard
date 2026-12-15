"use client"

import Link from "next/link"
import { usePathname, useRouter } from "next/navigation"
import {
  useCallback,
  useEffect,
  useMemo,
  useRef,
  useState,
  useSyncExternalStore,
  type KeyboardEvent as ReactKeyboardEvent,
} from "react"

import { cartCount, subscribeCart } from "@/builder/cart"
import type { ShopProduct } from "@/builder/catalog"
import { fetchCatalogPayload, useCatalog } from "@/builder/storefront/use-catalog"
import { useServerCart } from "@/builder/storefront/actions"
import { useNavMenuItems, filterNavItems, navItemsToLinks, type NavMenuItem } from "@/lib/nav-menus"

import { CLASSIC_NAV, LinkOrAnchor, safeHref, type ClassicNavLink } from "../../lib/chrome"
import {
  IconBag,
  IconBook,
  IconChevronDown,
  IconChevronLeft,
  IconClock,
  IconClose,
  IconGrid,
  IconHome,
  IconInfo,
  IconMail,
  IconMenu,
  IconMic,
  IconPercent,
  IconQuestion,
  IconSearch,
  IconUser,
} from "./icons"

/** Editable UI copy (`appearance.texts.header`), so a merchant can reword the
 * cart, search and minicart labels without touching code. Every key has the
 * current Persian string as fallback. */
export type HeaderCopy = {
  cart: string
  minicartEmpty: string
  minicartSubtotal: string
  minicartView: string
  minicartCheckout: string
  minicartRemove: string
  searchPopular: string
  searchRecent: string
  searchLoading: string
}

export const DEFAULT_HEADER_COPY: HeaderCopy = {
  cart: "سبد خرید",
  minicartEmpty: "سبد خرید شما خالی است.",
  minicartSubtotal: "جمع جزء",
  minicartView: "مشاهده سبد",
  minicartCheckout: "تسویه حساب",
  minicartRemove: "حذف",
  searchPopular: "جستجوهای پرتکرار",
  searchRecent: "آخرین جستجوهای شما",
  searchLoading: "در حال جستجو…",
}

export type HeaderSettings = {
  searchPlaceholder: string
  ajaxSearch: boolean
  ajaxSearchMobile: boolean
  voiceSearch: boolean
  popularKeywords: string[]
  searchBannerImage: string
  searchBannerLink: string
  megaMenuEnabled: boolean
  megaMenuTitle: string
  /** How many top-level categories the mega panel lists before it stops. */
  megaCategoryLimit: number
  /** How many child links one category shows. */
  megaChildLimit: number
  dealsEnabled: boolean
  dealsTitle: string
  dealsSubtitle: string
  dealsLink: string
  dealsTimerEnd: string
}

const SEARCH_HISTORY_KEY = "classic_search_history"
const SEARCH_HISTORY_MAX = 10

function readHistory(): string[] {
  try {
    const raw = window.localStorage.getItem(SEARCH_HISTORY_KEY)
    const parsed = raw ? (JSON.parse(raw) as unknown) : []
    return Array.isArray(parsed)
      ? parsed.filter((s): s is string => typeof s === "string" && s.trim().length > 0).slice(0, SEARCH_HISTORY_MAX)
      : []
  } catch {
    return []
  }
}

function pushHistory(term: string) {
  const clean = term.trim()
  if (!clean) return
  try {
    const next = [clean, ...readHistory().filter((t) => t !== clean)].slice(0, SEARCH_HISTORY_MAX)
    window.localStorage.setItem(SEARCH_HISTORY_KEY, JSON.stringify(next))
  } catch {
    /* storage unavailable */
  }
}

function removeHistory(term: string) {
  try {
    window.localStorage.setItem(
      SEARCH_HISTORY_KEY,
      JSON.stringify(readHistory().filter((t) => t !== term)),
    )
  } catch {
    /* ignore */
  }
}

/** Media-query flag without a setState-in-effect (React 19 lint). */
function useIsNarrow(query = "(max-width: 991px)"): boolean {
  const subscribe = useCallback((onChange: () => void) => {
    const mq = window.matchMedia(query)
    mq.addEventListener("change", onChange)
    return () => mq.removeEventListener("change", onChange)
  }, [query])
  return useSyncExternalStore(
    subscribe,
    () => window.matchMedia(query).matches,
    () => false,
  )
}

/* --------------------------------------------------------------- countdown */

function useCountdown(endInput: string) {
  const end = useMemo(() => {
    const t = Date.parse(endInput)
    return Number.isFinite(t) ? t : null
  }, [endInput])
  const [now, setNow] = useState<number | null>(null)
  useEffect(() => {
    if (end == null) return
    const id = window.setInterval(() => setNow(Date.now()), 1000)
    return () => window.clearInterval(id)
  }, [end])
  if (end == null) return null
  const ms = Math.max(0, end - (now ?? end))
  return {
    expired: ms <= 0,
    days: Math.floor(ms / 86400000),
    hours: Math.floor((ms % 86400000) / 3600000),
    minutes: Math.floor((ms % 3600000) / 60000),
    seconds: Math.floor((ms % 60000) / 1000),
  }
}

function TimerBadge({ end }: { end: string }) {
  const parts = useCountdown(end)
  if (!parts || parts.expired) return null
  const cells =
    parts.days > 0
      ? [parts.days, parts.hours, parts.minutes, parts.seconds]
      : [parts.hours, parts.minutes, parts.seconds]
  return (
    <span className="sc-timer" dir="ltr" aria-live="polite">
      {cells.map((value, i) => (
        <span key={i}>
          {i > 0 ? <i>:</i> : null}
          <b>{String(value).padStart(2, "0")}</b>
        </span>
      ))}
    </span>
  )
}

/* ------------------------------------------------------------- live search */

function LiveSearch({
  settings,
  onNavigate,
  compact = false,
  copy = DEFAULT_HEADER_COPY,
}: {
  settings: HeaderSettings
  onNavigate?: () => void
  compact?: boolean
  copy?: HeaderCopy
}) {
  const router = useRouter()
  const [query, setQuery] = useState("")
  const [open, setOpen] = useState(false)
  // Start empty and fill from localStorage in an effect.
  //
  // Reading localStorage in the initialiser made the first client render differ
  // from the server's, which is a hydration mismatch: React discards the server
  // tree and re-renders, and during that window the header's handlers are not
  // attached — hovering the mega menu or tapping the burger did nothing. Starting
  // from the same empty list on both sides keeps hydration clean.
  const [history, setHistory] = useState<string[]>([])
  const [hits, setHits] = useState<ShopProduct[]>([])
  const [searching, setSearching] = useState(false)
  const wrap = useRef<HTMLFormElement>(null)
  const q = query.trim()
  const narrow = useIsNarrow()

  const ajaxActive = settings.ajaxSearch && (!narrow || settings.ajaxSearchMobile)

  useEffect(() => {
    const timer = window.setTimeout(() => setHistory(readHistory()), 0)
    return () => window.clearTimeout(timer)
  }, [])

  useEffect(() => {
    if (!open || !ajaxActive || !q) return
    let cancelled = false
    const timer = window.setTimeout(() => {
      setSearching(true)
      const params = new URLSearchParams({ q: q.slice(0, 150), per_page: "6", page: "1" })
      void fetchCatalogPayload(params.toString()).then((payload) => {
        if (cancelled) return
        setHits(payload?.items ?? [])
        setSearching(false)
      })
    }, 250)
    return () => {
      cancelled = true
      window.clearTimeout(timer)
    }
  }, [open, ajaxActive, q])
  const activeHits = open && ajaxActive && q ? hits : []

  useEffect(() => {
    const onDoc = (event: MouseEvent) => {
      if (!wrap.current?.contains(event.target as Node)) setOpen(false)
    }
    document.addEventListener("mousedown", onDoc)
    return () => document.removeEventListener("mousedown", onDoc)
  }, [])

  const submit = useCallback(
    (override?: string) => {
      const term = (override ?? query).trim()
      if (term) {
        pushHistory(term)
        setHistory(readHistory())
      }
      setOpen(false)
      setQuery(term)
      onNavigate?.()
      router.push(term ? `/shop?q=${encodeURIComponent(term)}` : "/shop")
    },
    [query, router, onNavigate],
  )

  const empty = open && q.length < 1
  const showHits = open && ajaxActive && q.length >= 1

  return (
    <form
      ref={wrap}
      className={`sc-search ${compact ? "sc-search--compact" : ""}`}
      role="search"
      autoComplete="off"
      onSubmit={(e) => {
        e.preventDefault()
        submit()
      }}
    >
      <input
        type="search"
        name="q"
        value={query}
        onChange={(e) => {
          setQuery(e.target.value)
          setOpen(true)
        }}
        onFocus={() => setOpen(true)}
        placeholder={settings.searchPlaceholder}
        aria-label={settings.searchPlaceholder}
        aria-autocomplete="list"
      />
      {settings.voiceSearch ? (
        <button type="button" className="sc-search__mic" aria-label="جستجوی صوتی" title="جستجوی صوتی">
          <IconMic size={18} />
        </button>
      ) : null}
      <button type="submit" className="sc-search__submit" aria-label="جستجو">
        <IconSearch size={18} />
      </button>

      {empty ? (
        <div className="sc-search__panel" role="listbox">
          {settings.popularKeywords.length ? (
            <div className="sc-search__block">
              <span className="sc-search__block-title">
                <IconPercent size={14} /> {copy.searchPopular}
              </span>
              <div className="sc-search__chips">
                {settings.popularKeywords.map((kw) => (
                  <button key={kw} type="button" className="sc-search__chip" onClick={() => submit(kw)}>
                    {kw}
                  </button>
                ))}
              </div>
            </div>
          ) : null}
          <div className="sc-search__block">
            <span className="sc-search__block-title">
              <IconClock size={14} /> {copy.searchRecent}
            </span>
            {history.length ? (
              <div className="sc-search__chips">
                {history.map((term) => (
                  <span key={term} className="sc-search__chip sc-search__chip--muted">
                    <button type="button" onClick={() => submit(term)}>
                      {term}
                    </button>
                    <button
                      type="button"
                      className="sc-search__chip-x"
                      aria-label={`حذف ${term}`}
                      onClick={() => {
                        removeHistory(term)
                        setHistory(readHistory())
                      }}
                    >
                      <IconClose size={11} />
                    </button>
                  </span>
                ))}
              </div>
            ) : (
              <p className="sc-search__note">موردی وجود ندارد</p>
            )}
          </div>
          {settings.searchBannerImage ? (
            <LinkOrAnchor href={settings.searchBannerLink} className="sc-search__banner">
              {/* eslint-disable-next-line @next/next/no-img-element */}
              <img src={settings.searchBannerImage} alt="" loading="lazy" />
            </LinkOrAnchor>
          ) : null}
        </div>
      ) : null}

      {showHits ? (
        <div className="sc-search__panel" role="listbox">
          {searching && !activeHits.length ? (
            <p className="sc-search__note">{copy.searchLoading}</p>
          ) : activeHits.length ? (
            activeHits.map((product) => (
              <Link
                key={product.slug}
                href={`/product/${product.slug}`}
                role="option"
                className="sc-search__hit"
                onClick={() => {
                  setOpen(false)
                  onNavigate?.()
                }}
              >
                <span className="sc-search__hit-img">
                  {product.image ? (
                    // eslint-disable-next-line @next/next/no-img-element
                    <img src={product.image} alt="" loading="lazy" />
                  ) : (
                    <span>{product.name.slice(0, 1)}</span>
                  )}
                </span>
                <span className="sc-search__hit-body">
                  <strong>{product.name}</strong>
                  <span>{product.brand}</span>
                </span>
                <span className="sc-search__hit-price">{Number(product.price).toLocaleString("fa-IR")} تومان</span>
              </Link>
            ))
          ) : (
            <p className="sc-search__note">نتیجه‌ای یافت نشد</p>
          )}
          <button type="button" className="sc-search__all" onClick={() => submit()}>
            مشاهده همه نتایج
          </button>
        </div>
      ) : null}
    </form>
  )
}

/* ------------------------------------------------------------- mega menu */

type MegaNode = { label: string; href: string; children: MegaNode[] }

function buildMegaFromMenu(items: NavMenuItem[] | null): MegaNode[] | null {
  if (!items?.length) return null
  const links = navItemsToLinks(items)
  return links.map((l) => ({
    label: l.label,
    href: l.href,
    children: (l.children ?? []).map((c) => ({ label: c.label, href: c.href, children: [] })),
  }))
}

function MegaPanel({
  categories,
  menuTree,
  title,
  categoryLimit,
  childLimit,
  onClose,
}: {
  categories: { slug: string; name: string; children?: { slug: string; name: string }[] }[]
  menuTree: MegaNode[] | null
  title: string
  categoryLimit: number
  childLimit: number
  onClose: () => void
}) {
  const [active, setActive] = useState(0)
  if (menuTree?.length) {
    return (
      <div className="sc-mega__panel">
        <div className="sc-mega__cols">
          {menuTree.map((node, i) => (
            <button
              key={`${node.href}-${i}`}
              type="button"
              className={`sc-mega__col ${i === active ? "is-active" : ""}`}
              onMouseEnter={() => setActive(i)}
            >
              {node.label}
              <IconChevronLeft size={14} />
            </button>
          ))}
        </div>
        <div className="sc-mega__body">
          {menuTree[active]?.children?.length ? (
            <div className="sc-mega__links">
              {menuTree[active].children.map((child) => (
                <Link key={`${child.href}-${child.label}`} href={safeHref(child.href)} onClick={onClose}>
                  {child.label}
                </Link>
              ))}
            </div>
          ) : (
            <Link href={safeHref(menuTree[active]?.href)} className="sc-mega__all" onClick={onClose}>
              مشاهده همه محصولات
            </Link>
          )}
        </div>
      </div>
    )
  }
  if (!categories.length) {
    return (
      <div className="sc-mega__panel">
        <p className="sc-mega__empty">هنوز دسته‌بندی ثبت نشده است.</p>
      </div>
    )
  }
  const current = categories[Math.min(active, categories.length - 1)]
  return (
    <div className="sc-mega__panel">
      <div className="sc-mega__cols sc-mega__cols--cats">
        {categories.slice(0, Math.max(1, categoryLimit)).map((cat, i) => (
          <button
            key={cat.slug}
            type="button"
            className={`sc-mega__col ${i === active ? "is-active" : ""}`}
            onMouseEnter={() => setActive(i)}
          >
            {cat.name}
            <IconChevronLeft size={14} />
          </button>
        ))}
      </div>
      <div className="sc-mega__body">
        <div className="sc-mega__group">
          <span className="sc-mega__group-title">{current?.name}</span>
          <div className="sc-mega__links">
            {(current?.children ?? []).slice(0, Math.max(1, childLimit)).map((child) => (
              <Link key={child.slug} href={`/shop?category=${encodeURIComponent(child.slug)}`} onClick={onClose}>
                {child.name}
              </Link>
            ))}
            {!current?.children?.length ? <span className="sc-mega__empty">زیردسته‌ای ثبت نشده است.</span> : null}
          </div>
        </div>
        <Link
          href={current ? `/shop?category=${encodeURIComponent(current.slug)}` : "/shop"}
          className="sc-mega__all"
          onClick={onClose}
        >
          {title}
        </Link>
      </div>
    </div>
  )
}

/* --------------------------------------------------------------- header */

function navIcon(href: string, label: string) {
  const key = `${href} ${label}`
  if (href === "/") return <IconHome size={16} />
  if (/shop|فروشگاه/.test(key)) return <IconBag size={16} />
  if (/blog|مجله/.test(key)) return <IconBook size={16} />
  if (/faq|سوال/.test(key)) return <IconQuestion size={16} />
  if (/contact|تماس/.test(key)) return <IconMail size={16} />
  if (/about|درباره/.test(key)) return <IconUser size={16} />
  return <IconInfo size={16} />
}

export function ClassicHeaderClient({
  siteName,
  logoUrl,
  mobileLogoUrl,
  settings,
  links,
  copy = DEFAULT_HEADER_COPY,
}: {
  siteName: string
  logoUrl: string | null
  mobileLogoUrl: string | null
  settings: HeaderSettings
  links?: ClassicNavLink[]
  /** Editable copy from `appearance.texts.header`. */
  copy?: HeaderCopy
}) {
  const pathname = usePathname() || "/"
  const [mega, setMega] = useState(false)
  const [drawer, setDrawer] = useState(false)
  const [cartOpen, setCartOpen] = useState(false)
  const [scrolled, setScrolled] = useState(false)
  const [hidden, setHidden] = useState(false)
  const lastY = useRef(0)
  const megaRef = useRef<HTMLDivElement>(null)
  const cartRef = useRef<HTMLDivElement>(null)
  const closeTimer = useRef<number | null>(null)

  const localCount = useSyncExternalStore(subscribeCart, cartCount, () => 0)
  const { cart, auth } = useServerCart()
  const count = auth === "auth" ? (cart?.items ?? []).reduce((s, l) => s + l.quantity, 0) : localCount

  const catalog = useCatalog(24)
  const categories = useMemo(
    () => catalog.categories.map((c) => ({ slug: c.slug, name: c.name, children: c.children ?? [] })),
    [catalog.categories],
  )
  const mainMenuRaw = useNavMenuItems({ location: "header_main" })
  const megaMenuRaw = useNavMenuItems({ location: "mega_menu" })
  const mainMenu = mainMenuRaw
    ? filterNavItems(mainMenuRaw, auth === "auth" ? true : auth === "guest" ? false : null)
    : null
  const megaTree = buildMegaFromMenu(megaMenuRaw)
  const navLinks: ClassicNavLink[] = mainMenu?.length
    ? navItemsToLinks(mainMenu).map((l) => ({ label: l.label, href: l.href }))
    : links?.length
      ? links
      : CLASSIC_NAV

  useEffect(() => {
    let raf = 0
    const onScroll = () => {
      cancelAnimationFrame(raf)
      raf = requestAnimationFrame(() => {
        const y = window.scrollY
        setScrolled(y > 8)
        if (y < 120) setHidden(false)
        else if (y - lastY.current > 6) setHidden(true)
        else if (y - lastY.current < -6) setHidden(false)
        lastY.current = y
      })
    }
    window.addEventListener("scroll", onScroll, { passive: true })
    return () => {
      cancelAnimationFrame(raf)
      window.removeEventListener("scroll", onScroll)
    }
  }, [])

  useEffect(() => {
    if (!mega && !cartOpen) return
    const onDoc = (e: MouseEvent) => {
      const t = e.target as Node
      if (mega && megaRef.current && !megaRef.current.contains(t)) setMega(false)
      if (cartOpen && cartRef.current && !cartRef.current.contains(t)) setCartOpen(false)
    }
    const onKey = (e: KeyboardEvent) => {
      if (e.key === "Escape") {
        setMega(false)
        setCartOpen(false)
      }
    }
    document.addEventListener("mousedown", onDoc)
    document.addEventListener("keydown", onKey)
    return () => {
      document.removeEventListener("mousedown", onDoc)
      document.removeEventListener("keydown", onKey)
    }
  }, [mega, cartOpen])

  const onMegaKey = (event: ReactKeyboardEvent) => {
    if (event.key === "Enter" || event.key === " ") {
      event.preventDefault()
      setMega((v) => !v)
    } else if (event.key === "ArrowDown") {
      event.preventDefault()
      setMega(true)
    } else if (event.key === "Escape") setMega(false)
  }

  const scheduleMegaClose = () => {
    if (closeTimer.current) window.clearTimeout(closeTimer.current)
    closeTimer.current = window.setTimeout(() => setMega(false), 140)
  }
  const cancelMegaClose = () => {
    if (closeTimer.current) window.clearTimeout(closeTimer.current)
  }

  const cartShown = auth === "auth" ? (cart?.items ?? []) : []
  const cartTotal = cartShown.reduce((sum, line) => sum + line.product.price_minor * line.quantity, 0)

  return (
    <div className="sc-header-wrap">
      {/* 1 — amazing-offer strip with live countdown */}
      {settings.dealsEnabled && (settings.dealsTitle || settings.dealsTimerEnd) ? (
        <div className="sc-offer-strip">
          <div className="sc-container sc-offer-strip__inner">
            <Link href={safeHref(settings.dealsLink)} className="sc-offer-strip__title">
              <IconPercent size={14} />
              {settings.dealsTitle || "پیشنهاد شگفت‌انگیز"}
            </Link>
            {settings.dealsSubtitle ? <span className="sc-offer-strip__sub">{settings.dealsSubtitle}</span> : null}
            {settings.dealsTimerEnd ? <TimerBadge end={settings.dealsTimerEnd} /> : null}
            <Link href={safeHref(settings.dealsLink)} className="sc-offer-strip__more">
              مشاهده همه
              <IconChevronLeft size={14} />
            </Link>
          </div>
        </div>
      ) : null}

      <header className={`sc-header ${scrolled ? "is-scrolled" : ""} ${hidden ? "is-hidden" : ""}`}>
        {/* 2 — logo + search + account/cart */}
        <div className="sc-container sc-header__top">
          <div className="sc-header__brand">
            <button type="button" className="sc-header__burger" aria-label="منو" onClick={() => setDrawer(true)}>
              <IconMenu size={22} />
            </button>
            <Link href="/" className="sc-header__logo" aria-label={siteName}>
              {logoUrl ? (
                // eslint-disable-next-line @next/next/no-img-element
                <img src={logoUrl} alt={siteName} className="sc-header__logo-img" fetchPriority="high" />
              ) : (
                <span className="sc-header__mark">{siteName.slice(0, 1)}</span>
              )}
              {mobileLogoUrl ? (
                // eslint-disable-next-line @next/next/no-img-element
                <img src={mobileLogoUrl} alt={siteName} className="sc-header__logo-mobile" />
              ) : null}
            </Link>
          </div>
          <LiveSearch settings={settings} copy={copy} />
          <div className="sc-header__actions">
            <Link href="/account" className="sc-header__account" aria-label="حساب کاربری">
              <span className="sc-header__icon-pill">
                <IconUser size={20} />
              </span>
              <span className="sc-header__account-text">{auth === "auth" ? "حساب کاربری" : "ورود و عضویت"}</span>
            </Link>
            <Link href="/wishlist" className="sc-header__wish" aria-label="علاقه‌مندی‌ها">
              <span className="sc-header__icon-pill">
                <IconHeartIcon />
              </span>
            </Link>
            <div ref={cartRef} className="sc-header__cart-wrap">
              <button
                type="button"
                className="sc-header__cart"
                aria-label={copy.cart}
                aria-expanded={cartOpen}
                onClick={() => setCartOpen((v) => !v)}
              >
                <span className="sc-header__icon-pill sc-header__icon-pill--cart">
                  <IconBag size={20} />
                  <b className="sc-header__cart-count">{count.toLocaleString("fa-IR")}</b>
                </span>
                <span className="sc-header__cart-text">{copy.cart}</span>
              </button>
              {cartOpen ? (
                <div className="sc-mini-cart">
                  {cartShown.length ? (
                    <>
                      <div className="sc-mini-cart__lines">
                        {cartShown.map((line) => (
                          <Link
                            key={line.id}
                            href={line.product.slug ? `/product/${line.product.slug}` : "/cart"}
                            className="sc-mini-cart__line"
                            onClick={() => setCartOpen(false)}
                          >
                            <span className="sc-mini-cart__img">
                              {line.product.cover_image_url || line.product.image_url ? (
                                // eslint-disable-next-line @next/next/no-img-element
                                <img src={line.product.cover_image_url || line.product.image_url || ""} alt="" />
                              ) : null}
                            </span>
                            <span className="sc-mini-cart__body">
                              <strong>{line.product.name}</strong>
                              <span>
                                {line.quantity.toLocaleString("fa-IR")} ×{" "}
                                {line.product.price_minor.toLocaleString("fa-IR")} تومان
                              </span>
                            </span>
                          </Link>
                        ))}
                      </div>
                      <div className="sc-mini-cart__foot">
                        <span>{copy.minicartSubtotal}</span>
                        <b>{cartTotal.toLocaleString("fa-IR")} تومان</b>
                      </div>
                      <div className="sc-mini-cart__btns">
                        <Link href="/cart" className="sc-btn sc-btn--ghost" onClick={() => setCartOpen(false)}>
                          {copy.minicartView}
                        </Link>
                        <Link href="/checkout" className="sc-btn" onClick={() => setCartOpen(false)}>
                          {copy.minicartCheckout}
                        </Link>
                      </div>
                    </>
                  ) : (
                    <p className="sc-mini-cart__empty">{copy.minicartEmpty}</p>
                  )}
                </div>
              ) : null}
            </div>
          </div>
        </div>

        {/* 3 — category mega menu + main nav */}
        <div className="sc-header__nav">
          <div className="sc-container sc-header__nav-inner">
            {settings.megaMenuEnabled ? (
              <div
                ref={megaRef}
                className={`sc-mega ${mega ? "is-open" : ""}`}
                onMouseEnter={() => {
                  cancelMegaClose()
                  setMega(true)
                }}
                onMouseLeave={scheduleMegaClose}
              >
                <button
                  type="button"
                  className="sc-mega__trigger"
                  aria-expanded={mega}
                  aria-haspopup="true"
                  onClick={() => setMega((v) => !v)}
                  onKeyDown={onMegaKey}
                >
                  <IconMenu size={18} />
                  <span>{settings.megaMenuTitle}</span>
                  <IconChevronDown size={16} />
                </button>
                {mega ? (
                  <MegaPanel
                    categories={categories}
                    menuTree={megaTree}
                    title={settings.megaMenuTitle}
                    categoryLimit={settings.megaCategoryLimit}
                    childLimit={settings.megaChildLimit}
                    onClose={() => setMega(false)}
                  />
                ) : null}
              </div>
            ) : null}
            <nav className="sc-header__links" aria-label="منوی اصلی">
              {navLinks.map((link) => (
                <Link
                  key={`${link.href}-${link.label}`}
                  href={safeHref(link.href)}
                  className={pathname === link.href ? "is-active" : ""}
                >
                  <span className="sc-header__link-icon">{navIcon(link.href, link.label)}</span>
                  {link.label}
                </Link>
              ))}
            </nav>
            {settings.dealsEnabled ? (
              <Link href={safeHref(settings.dealsLink)} className="sc-header__deals">
                <span>{settings.dealsTitle}</span>
                {settings.dealsTimerEnd ? <TimerBadge end={settings.dealsTimerEnd} /> : null}
              </Link>
            ) : null}
          </div>
        </div>
      </header>

      {cartOpen ? (
        <button type="button" className="sc-overlay-scrim" aria-label="بستن سبد" onClick={() => setCartOpen(false)} />
      ) : null}

      {/* mobile drawer */}
      {drawer ? (
        <div className="sc-drawer" role="dialog" aria-modal="true" aria-label="منوی موبایل">
          <button type="button" className="sc-drawer__scrim" aria-label="بستن" onClick={() => setDrawer(false)} />
          <div className="sc-drawer__sheet">
            <div className="sc-drawer__head">
              <strong>{siteName}</strong>
              <button type="button" onClick={() => setDrawer(false)} aria-label="بستن">
                <IconClose size={20} />
              </button>
            </div>
            <LiveSearch settings={settings} compact copy={copy} onNavigate={() => setDrawer(false)} />
            <nav className="sc-drawer__links">
              {navLinks.map((link) => (
                <Link key={`${link.href}-${link.label}`} href={safeHref(link.href)} onClick={() => setDrawer(false)}>
                  {navIcon(link.href, link.label)}
                  <span>{link.label}</span>
                  <IconChevronLeft size={16} />
                </Link>
              ))}
            </nav>
            <p className="sc-drawer__label">
              <IconGrid size={14} /> {settings.megaMenuTitle}
            </p>
            <div className="sc-drawer__cats">
              {categories.map((cat) => (
                <Link
                  key={cat.slug}
                  href={`/shop?category=${encodeURIComponent(cat.slug)}`}
                  onClick={() => setDrawer(false)}
                  className="sc-drawer__cat"
                >
                  <span>{cat.name}</span>
                  <small>
                    {(cat.children ?? []).length
                      ? `${(cat.children ?? []).length.toLocaleString("fa-IR")} زیردسته`
                      : ""}
                  </small>
                  <IconChevronLeft size={15} />
                </Link>
              ))}
            </div>
            <div className="sc-drawer__foot">
              <Link href="/account" onClick={() => setDrawer(false)}>
                <IconUser size={18} /> حساب کاربری
              </Link>
              <Link href="/cart" onClick={() => setDrawer(false)}>
                <IconBag size={18} /> {copy.cart}
              </Link>
            </div>
          </div>
        </div>
      ) : null}
    </div>
  )
}

function IconHeartIcon() {
  return (
    <svg
      width={20}
      height={20}
      viewBox="0 0 24 24"
      fill="none"
      stroke="currentColor"
      strokeWidth={1.7}
      strokeLinecap="round"
      strokeLinejoin="round"
      aria-hidden="true"
    >
      <path d="M12 20.3s-7.8-4.6-7.8-10.3A4.4 4.4 0 0 1 12 7.4a4.4 4.4 0 0 1 7.8 2.6c0 5.7-7.8 10.3-7.8 10.3Z" />
    </svg>
  )
}
