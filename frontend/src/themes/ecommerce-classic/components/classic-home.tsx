"use client"
import { OptImg } from "@/components/perf/OptImg"

import Link from "next/link"
import { useCallback, useEffect, useMemo, useRef, useState } from "react"

import { toneClass, type ShopProduct } from "@/builder/catalog"
import { repeaterCells } from "@/builder/props"
import { useCatalog, useProductQuery, type CatalogState } from "@/builder/storefront/use-catalog"
import { useClassicThemeSettings } from "@/themes/shared/site-branding-context"
import { useBodyScrollLock } from "@/hooks/use-body-scroll-lock"

import {
  IconBag,
  IconChevronDown,
  IconChevronLeft,
  IconChevronRight,
  IconClock,
  IconFire,
  IconPercent,
  IconShield,
  IconTruck,
} from "./icons"
import { ClassicProductCard } from "./classic-product-card"
import { ClassicCarousel } from "./classic-carousel"
import { ClassicAmount, ClassicSectionHead, readCategoryVisits, useDigits } from "./parts"
import { useClassicText } from "../lib/texts"
import { storyFrames, type StorySlide } from "../lib/story-frames"
import { heroAutoplayDelay } from "../lib/hero-timing"
import { imageSrcSet, imageUrl, optImg, originalUrl } from "@/lib/image-url"

function imageForCategory(
  catalog: CatalogState,
  slug: string,
  _name: string,
  catImage?: string | null,
): string | null {
  if (catImage) return catImage
  const fromTree = catalog.categories.find((c) => c.slug === slug)?.image
    ?? catalog.categories.flatMap((c) => c.children ?? []).find((c) => c.slug === slug)?.image
  if (fromTree) return fromTree
  // No product-photo fallback: category strip/mega menu use a uniform icon when unset.
  return null
}

function CategoryIconFallback({ label }: { label: string }) {
  return (
    <span className="sfc-cat-fallback" aria-hidden="true" title={label}>
      <svg viewBox="0 0 24 24" width="28" height="28" fill="none" stroke="currentColor" strokeWidth="1.6">
        <path d="M4 8.5h16v11a1.5 1.5 0 0 1-1.5 1.5h-13A1.5 1.5 0 0 1 4 19.5v-11Z" />
        <path d="M8 8.5V7a4 4 0 0 1 8 0v1.5" />
      </svg>
    </span>
  )
}

function lines(raw: string): string[][] {
  return raw
    .split("\n")
    .map((line) => line.trim())
    .filter(Boolean)
    .map((line) => line.split("|").map((part) => part.trim()))
}

function builderRows(value: unknown, keys: string[]): string[][] {
  return typeof value === "string" ? lines(value) : repeaterCells(value, keys)
}

/* ------------------------------------------------------------------ stories */

type Story = {
  id: string
  title: string
  image: string | null
  href: string
  badge?: string
  mediaType?: "image" | "video"
  productSlug?: string
  productName?: string
  productPrice?: number
  /** Extra frames after the cover (image or video), from the admin story editor. */
  slides?: StorySlide[]
}

const STORY_DURATION_MS = 5500
const STORY_SEEN_KEY = "wb_story_seen"

function readSeen(): Set<string> {
  if (typeof window === "undefined") return new Set()
  try {
    const raw = window.localStorage.getItem(STORY_SEEN_KEY)
    const parsed = raw ? (JSON.parse(raw) as unknown) : []
    return new Set(Array.isArray(parsed) ? parsed.filter((s): s is string => typeof s === "string") : [])
  } catch {
    return new Set()
  }
}

function writeSeen(ids: Set<string>) {
  try {
    window.localStorage.setItem(STORY_SEEN_KEY, JSON.stringify([...ids].slice(-40)) )
  } catch {
    /* storage unavailable */
  }
}

function ClassicStoryViewer({
  stories,
  index,
  onClose,
  onIndex,
  showCoverFrame,
}: {
  stories: Story[]
  index: number
  onClose: () => void
  onIndex: (i: number) => void
  showCoverFrame: boolean
}) {
  const tx = useClassicText()
  const story = stories[index]
  const [progress, setProgress] = useState(0)
  const progressRef = useRef(0)
  const [paused, setPaused] = useState(false)
  const [frame, setFrame] = useState(0)
  const digits = useDigits()
  const frames = story ? storyFrames(story, showCoverFrame) : []
  const current = frames[frame] ?? null
  const currentHref = current?.href || story?.href

  const go = useCallback(
    (dir: 1 | -1) => {
      const frameCount = story ? storyFrames(story, showCoverFrame).length : 0
      const nextFrame = frame + dir
      if (nextFrame >= 0 && nextFrame < frameCount) {
        setFrame(nextFrame)
        return
      }
      const next = index + dir
      if (next < 0 || next >= stories.length) {
        onClose()
        return
      }
      onIndex(next)
    },
    [frame, index, onClose, onIndex, showCoverFrame, stories.length, story],
  )

  useEffect(() => {
    setFrame(0)
  }, [story?.id])

  useEffect(() => {
    progressRef.current = 0
    setProgress(0)
  }, [frame, story?.id])

  useEffect(() => {
    const seen = readSeen()
    if (story) {
      seen.add(story.id)
      writeSeen(seen)
    }
  }, [story?.id])

  useEffect(() => {
    if (!story || paused || current?.type === "video") return
    const duration = current?.duration ? current.duration * 1000 : STORY_DURATION_MS
    const started = performance.now() - progressRef.current * duration
    let raf = 0
    const tick = (now: number) => {
      const ratio = Math.min(1, (now - started) / duration)
      progressRef.current = ratio
      setProgress(ratio)
      if (ratio >= 1) go(1)
      else raf = requestAnimationFrame(tick)
    }
    raf = requestAnimationFrame(tick)
    return () => cancelAnimationFrame(raf)
  }, [current?.duration, current?.type, frame, go, paused, story])

  useBodyScrollLock(Boolean(story))

  useEffect(() => {
    const onKey = (event: KeyboardEvent) => {
      if (event.key === "Escape") onClose()
      if (event.key === "ArrowLeft") go(1) // RTL: left = next
      if (event.key === "ArrowRight") go(-1)
    }
    document.addEventListener("keydown", onKey)
    return () => document.removeEventListener("keydown", onKey)
  }, [go, onClose])

  if (!story) return null

  return (
    <div className="sfc-story-viewer" role="dialog" aria-modal="true" aria-label={story.title}>
      <button type="button" className="sfc-story-viewer__scrim" aria-label={tx("home.story_close")} onClick={onClose} />
      <div
        className="sfc-story-viewer__frame"
        onPointerDown={() => setPaused(true)}
        onPointerUp={() => setPaused(false)}
        onPointerLeave={() => setPaused(false)}
      >
        <div className="sfc-story-viewer__bars" aria-hidden="true">
          {(frames.length > 1 ? frames.map((f, i) => `${story.id}-${i}`) : stories.map((s) => s.id)).map((key, i) => {
            const active = frames.length > 1 ? frame : index
            return (
              <span key={key} className={i === active ? "is-active" : i < active ? "is-done" : ""}>
                <i style={i === active ? { transform: `scaleX(${progress})` } : undefined} />
              </span>
            )
          })}
        </div>
        <div className="sfc-story-viewer__top">
          <div className="sfc-story-viewer__profile">
            <span className="sfc-story-viewer__avatar">
              {story.image ? <OptImg loading="lazy" decoding="async" {...optImg(story.image)} alt="" /> : <span>{story.title.slice(0, 1)}</span>}
            </span>
            <strong>{story.title}</strong>
          </div>
          <button type="button" className="sfc-story-viewer__close" aria-label={tx("home.story_close")} onClick={onClose}>
            ×
          </button>
        </div>
        <div className="sfc-story-viewer__media">
          {current?.type === "video" ? (
            <video
              key={current.url}
              src={current.url}
              autoPlay
              muted
              playsInline
              ref={(el) => {
                if (el) {
                  if (paused) el.pause()
                  else void el.play().catch(() => undefined)
                }
              }}
              onTimeUpdate={(event) => {
                const v = event.currentTarget
                if (v.duration > 0) setProgress(Math.min(1, v.currentTime / v.duration))
              }}
              onEnded={() => go(1)}
            />
          ) : current ? (
            <OptImg loading="lazy" decoding="async" {...optImg(current.url)} alt={story.title} />
          ) : (
            <div className="sfc-story-viewer__ph">{story.title}</div>
          )}
        </div>
        <button type="button" className="sfc-story-viewer__hit sfc-story-viewer__hit--prev" aria-label={tx("home.story_previous")} onClick={() => go(-1)} />
        <button type="button" className="sfc-story-viewer__hit sfc-story-viewer__hit--next" aria-label={tx("home.story_next")} onClick={() => go(1)} />
        {currentHref ? (
          <div className="sfc-story-viewer__cta">
            {!current?.href && typeof story.productPrice === "number" ? (
              <span className="sfc-story-viewer__price">
                <ClassicAmount value={story.productPrice} />
              </span>
            ) : null}
            <Link href={currentHref} className="sfc-story-viewer__btn" onClick={onClose}>
              {current?.href
                ? tx("home.story_view")
                : story.productName
                ? `${tx("home.story_view_product").split(" ")[0]} ${story.productName}`
                : story.productSlug
                  ? tx("home.story_view_product")
                  : tx("home.story_view")}
            </Link>
          </div>
        ) : null}
        <div className="sfc-story-viewer__nav">
          <button type="button" aria-label="قبلی" onClick={() => go(-1)}>
            <IconChevronRight size={18} />
          </button>
          <span>
            {digits(index + 1)} / {digits(stories.length)}
          </span>
          <button type="button" aria-label="بعدی" onClick={() => go(1)}>
            <IconChevronLeft size={18} />
          </button>
        </div>
      </div>
    </div>
  )
}

export function ClassicStoryStrip({
  title,
  limit,
  variant,
  layout,
  showCoverFrame = true,
}: {
  title?: string
  limit?: number
  /** Poetry / content sites: crimson–gold rings and generic (non-product) CTA. */
  variant?: "poetry"
  /** rings = Instagram circles (shop default); carousel = rectangular cards like products (magazine/poetry default). */
  layout?: "rings" | "carousel"
  showCoverFrame?: boolean
}) {
  const tx = useClassicText()
  const theme = useClassicThemeSettings()
  const catalog = useCatalog(16)
  const [remote, setRemote] = useState<Story[] | null>(null)
  const [viewer, setViewer] = useState<number | null>(null)
  const [seen, setSeen] = useState<Set<string>>(() => new Set())
  const poetry = variant === "poetry"
  const asCarousel = layout === "carousel" || (layout !== "rings" && poetry)

  useEffect(() => {
    setSeen(readSeen())
    const base = process.env.NEXT_PUBLIC_API_URL ?? ""
    let cancel = false
    fetch(`${base}/api/v1/public/product-stories`, { credentials: "include" })
      .then((res) => (res.ok ? res.json() : null))
      .then((json) => {
        if (cancel) return
        const items = Array.isArray(json?.data?.items) ? json.data.items : []
        setRemote(
          items.map(
            (item: {
              id: number
              title: string
              media_url: string
              media_type?: string
              link_url?: string | null
              product_id?: number | null
              product_slug?: string | null
              slides?: Array<{ media_url?: string; media_type?: string; duration?: number | null; link_url?: string | null }> | null
            }) => ({
              id: String(item.id),
              title: item.title,
              image: item.media_url,
              mediaType: (item.media_type === "video" ? "video" : "image") as "image" | "video",
              slides: (Array.isArray(item.slides) ? item.slides : [])
                .filter((slide) => typeof slide?.media_url === "string" && slide.media_url)
                .map((slide) => ({
                  url: String(slide.media_url),
                  type: (slide.media_type === "video" ? "video" : "image") as "image" | "video",
                  duration: typeof slide.duration === "number" ? slide.duration : undefined,
                  href: typeof slide.link_url === "string" ? slide.link_url : undefined,
                })),
              href:
                item.link_url ||
                (item.product_slug
                  ? `/product/${item.product_slug}`
                  : item.product_id
                    ? `/product/${item.product_id}`
                    : poetry
                      ? ""
                      : "/"),
              productSlug: item.product_slug || (item.product_id ? String(item.product_id) : undefined),
            }),
          ),
        )
      })
      .catch(() => {
        if (!cancel) setRemote([])
      })
    return () => {
      cancel = true
    }
  }, [poetry])

  const storiesEnriched = useMemo(() => {
    const base = remote && remote.length ? remote : null
    if (!base) return null
    return base.map((story) => {
      const product =
        catalog.products.find((p) => p.slug === story.productSlug || String(p.id ?? "") === story.productSlug) ??
        catalog.products.find((p) => story.href.includes(`/product/${p.slug}`))
      if (!product) return story
      return {
        ...story,
        href: story.href.startsWith("/product/") && product.slug ? `/product/${product.slug}` : story.href,
        productSlug: product.slug,
        productName: product.name,
        productPrice: product.price,
      }
    })
  }, [catalog.products, remote])

  // Product-derived stories are opt-in (Theme Settings → خانه → «ساخت استوری از محصولات»), never silent demo data.
  const productStoriesFallback = theme.home?.stories_from_products === true
  const fallback: Story[] = productStoriesFallback
    ? catalog.products.slice(0, Math.max(1, Number(theme.home?.stories_count) || 14)).map((p) => ({
        id: p.slug,
        title: p.name,
        image: p.image ?? null,
        href: `/product/${p.slug}`,
        badge: p.compare ? tx("home.badge_sale") : p.isNew ? tx("home.badge_new") : undefined,
        productSlug: p.slug,
        productName: p.name,
        productPrice: p.price,
      }))
    : []
  const allStories = storiesEnriched && storiesEnriched.length ? storiesEnriched : fallback
  const stories = limit && limit > 0 ? allStories.slice(0, limit) : allStories
  if (!stories.length) return null

  const sectionLabel = title || (poetry ? "هایلایت‌ها" : "استوری")
  const sectionClass = [
    "sfc-stories",
    poetry ? "sfc-stories--poetry" : "",
    asCarousel ? "sfc-stories--carousel" : "",
  ]
    .filter(Boolean)
    .join(" ")

  const thumb = (story: Story) =>
    story.image && story.mediaType === "video" ? (
      // Video stories (parisma ishop_story_slider): first frame as the ring/card thumbnail.
      <video src={`${story.image}#t=0.1`} muted playsInline preload="metadata" aria-hidden="true" />
    ) : story.image ? (
      <OptImg src={story.image} alt="" loading="lazy" />
    ) : (
      <span>{story.title.slice(0, 1)}</span>
    )

  return (
    <>
      <section className={sectionClass} aria-label={sectionLabel}>
        {asCarousel && title ? <h2 className="sfc-stories__heading">{title}</h2> : null}
        {asCarousel ? (
          <ClassicCarousel
            className="sfc-stories__carousel"
            trackClassName="sfc-stories__track sfc-stories__track--carousel"
            label={sectionLabel}
          >
            {stories.map((story, index) => (
              <button
                key={story.id}
                type="button"
                className={`sfc-story sfc-story--card ${seen.has(story.id) ? "is-seen" : ""}`}
                onClick={() => setViewer(index)}
              >
                <span className="sfc-story__media">{thumb(story)}</span>
                {story.badge ? <span className="sfc-story__badge">{story.badge}</span> : null}
                <span className="sfc-story__caption">
                  <span className="sfc-story__label">{story.title}</span>
                </span>
              </button>
            ))}
          </ClassicCarousel>
        ) : (
          <div className="sfc-stories__track">
            {stories.map((story, index) => (
              <button
                key={story.id}
                type="button"
                className={`sfc-story ${seen.has(story.id) ? "is-seen" : ""}`}
                onClick={() => setViewer(index)}
              >
                <span className="sfc-story__ring">
                  <span className="sfc-story__img">{thumb(story)}</span>
                  {story.badge ? <span className="sfc-story__badge">{story.badge}</span> : null}
                </span>
                <span className="sfc-story__label">{story.title}</span>
              </button>
            ))}
          </div>
        )}
      </section>
      {viewer != null ? (
        <ClassicStoryViewer
          stories={stories}
          index={viewer}
          showCoverFrame={showCoverFrame}
          onClose={() => {
            setSeen(readSeen())
            setViewer(null)
          }}
          onIndex={setViewer}
        />
      ) : null}
    </>
  )
}

/* -------------------------------------------------------------------- hero */

const HERO_DEFAULTS = [
  { kicker: "کرم ترمیم‌کننده و اسپری آبرسان", title: "ترمیم پوست حساس فقط این...", sub: "Relief Cream & Hydrating Spray", href: "/shop" },
  { kicker: "خرید اقساطی بدون چک و ضامن", title: "همین الان بخر، بعداً پرداخت کن...", sub: "Installment Payment", href: "/shop" },
  { kicker: "مراقبت حرفه‌ای مو", title: "موهای رویایی فقط با این...", sub: "Hair Styler Pro", href: "/shop?category=hair" },
]

function HeroSlidePicture({
  image,
  mobileImage,
  alt,
  priority,
}: {
  image: string
  mobileImage?: string
  alt: string
  priority?: boolean
}) {
  const heroSizes = "(max-width: 767px) 100vw, (max-width: 1200px) 100vw, 1600px"
  // Build a real srcSet even for priority slides (LCP still uses the original src).
  const desktopSrcSet = imageSrcSet(image, false)
  const desktopSrc = priority ? originalUrl(image) : imageUrl(image, 1600, false)
  const mobile = mobileImage
    ? {
        src: priority ? originalUrl(mobileImage) : imageUrl(mobileImage, 800, false),
        srcSet: imageSrcSet(mobileImage, false) || undefined,
        sizes: "100vw",
      }
    : null
  return (
    <picture>
      {mobile ? (
        <source media="(max-width: 767px)" srcSet={mobile.srcSet || mobile.src} sizes={mobile.sizes} />
      ) : null}
      <OptImg
        src={desktopSrc}
        srcSet={desktopSrcSet}
        sizes={heroSizes}
        alt={alt}
        className="sfc-hero__img"
        priority={!!priority}
      />
    </picture>
  )
}

type HeroSlide = {
  title: string
  kicker: string
  href: string
  image: string
  sub: string
  cta: string
  mobileImage: string
}

/**
 * Cinematic hero: a navy instrument panel with a signal-amber rail, a copy column
 * and a masked product photo. Opt-in through the `hero-slider` widget variant so
 * other classic storefronts keep the original overlay banner.
 */
export function ClassicCinematicHero({
  slidesText,
  eyebrow,
  height,
  autoplay = true,
  sliderInterval = 7,
}: {
  slidesText?: unknown
  eyebrow?: string
  height?: number
  autoplay?: boolean
  sliderInterval?: number
}) {
  const tx = useClassicText()
  const digits = useDigits()
  const parsed = builderRows(slidesText, ["title", "kicker", "href", "image", "sub", "cta", "mobileImage"]).map(([title, kicker, href, image, sub, cta, mobileImage]) => ({
    title: title || "",
    kicker: kicker || "",
    href: href || "/shop",
    image: image || "",
    sub: sub || "",
    cta: cta || "",
    mobileImage: mobileImage || "",
  }))
  const slides: HeroSlide[] = parsed.length
    ? parsed
    : HERO_DEFAULTS.map((s) => ({ ...s, image: "", cta: "", mobileImage: "" }))
  const count = slides.length
  const [index, setIndex] = useState(0)
  const [paused, setPaused] = useState(false)
  const go = useCallback((next: number) => setIndex(((next % count) + count) % count), [count])

  useEffect(() => {
    const delay = heroAutoplayDelay(count, paused, autoplay, Boolean(window.matchMedia?.("(prefers-reduced-motion: reduce)").matches), sliderInterval)
    if (delay === null) return
    const timer = window.setInterval(() => { if (!document.hidden) setIndex((i) => (i + 1) % count) }, delay)
    return () => window.clearInterval(timer)
  }, [autoplay, count, paused, sliderInterval])

  return (
    <section
      className="sfc-hero sfc-hero--cine"
      style={height ? { minHeight: height } : undefined}
      onMouseEnter={() => setPaused(true)}
      onMouseLeave={() => setPaused(false)}
      onFocusCapture={() => setPaused(true)}
      onBlurCapture={() => setPaused(false)}
    >
      <div className="sfc-hero__panel">
        <span className="sfc-hero__grid" aria-hidden="true" />
        <span className="sfc-hero__halo" aria-hidden="true" />
        <span className="sfc-hero__rail" aria-hidden="true" />
        {slides.map((s, i) => {
          const active = i === index
          return (
            <Link
              key={(s.title || s.image || "slide") + i}
              href={s.href}
              className={`sfc-hero__slide sfc-hero__slide--cine${active ? " is-active" : ""}`}
              aria-hidden={!active}
              tabIndex={active ? 0 : -1}
            >
              <span className="sfc-hero__copy sfc-hero__copy--cine">
                <span className="sfc-hero__kicker">
                  <i aria-hidden="true" />
                  {s.kicker || eyebrow || "JAHAN PARTO"}
                </span>
                <strong className="sfc-hero__title">{s.title}</strong>
                {s.sub ? <span className="sfc-hero__sub">{s.sub}</span> : null}
                <span className="sfc-hero__cta">
                  {s.cta || tx("home.cta_view_products")}
                  <IconChevronLeft size={14} />
                </span>
              </span>
              <span className="sfc-hero__media" aria-hidden={!s.image}>
                {s.image ? (
                  <HeroSlidePicture
                    image={s.image}
                    mobileImage={s.mobileImage || undefined}
                    alt={s.title || s.kicker || ""}
                    priority={i === 0}
                  />
                ) : (
                  <span className="sfc-hero__fallback" />
                )}
              </span>
            </Link>
          )
        })}
        <div className="sfc-hero__controls">
          <button type="button" className="sfc-hero__arrow" aria-label="اسلاید قبلی" onClick={() => go(index - 1)}>
            <IconChevronRight size={16} />
          </button>
          <div className="sfc-hero__dots" role="tablist">
            {slides.map((s, i) => (
              <button
                key={(s.title || s.image || "dot") + i}
                type="button"
                role="tab"
                aria-selected={i === index}
                aria-label={s.title || `اسلاید ${i + 1}`}
                className={i === index ? "is-active" : ""}
                onClick={() => setIndex(i)}
              />
            ))}
          </div>
          <button type="button" className="sfc-hero__arrow" aria-label="اسلاید بعدی" onClick={() => go(index + 1)}>
            <IconChevronLeft size={16} />
          </button>
          <span className="sfc-hero__count">
            {digits(index + 1)}
            <i aria-hidden="true">/</i>
            {digits(count)}
          </span>
        </div>
      </div>
    </section>
  )
}

export function ClassicHero({
  slidesText,
  height,
  imageOnly = false,
  variant,
  eyebrow,
  autoplay = true,
  sliderInterval = 6,
}: {
  slidesText?: unknown
  height?: number
  imageOnly?: boolean
  variant?: string
  eyebrow?: string
  autoplay?: boolean
  sliderInterval?: number
}) {
  // Hooks must run before any early return (rules-of-hooks), so slides are derived first.
  const tx = useClassicText()
  const parsed = builderRows(slidesText, ["title", "kicker", "href", "image", "sub", "cta", "mobileImage"]).map(([title, kicker, href, image, sub, cta, mobileImage]) => ({
    title: title || "",
    kicker: kicker || "",
    href: href || "/shop",
    image: image || "",
    sub: sub || "",
    cta: cta || "",
    mobileImage: mobileImage || "",
  }))
  const slides = parsed.length
    ? parsed
    : HERO_DEFAULTS.map((s) => ({ ...s, image: "", cta: "", mobileImage: "" }))
  const [index, setIndex] = useState(0)
  const [paused, setPaused] = useState(false)
  const count = slides.length
  useEffect(() => {
    const delay = heroAutoplayDelay(count, paused, autoplay, Boolean(window.matchMedia?.("(prefers-reduced-motion: reduce)").matches), sliderInterval)
    if (delay === null) return
    const timer = window.setInterval(() => { if (!document.hidden) setIndex((i) => (i + 1) % count) }, delay)
    return () => window.clearInterval(timer)
  }, [autoplay, count, paused, sliderInterval])
  if (variant === "cinematic" && !imageOnly) {
    return <ClassicCinematicHero slidesText={slidesText} eyebrow={eyebrow} height={height} autoplay={autoplay} sliderInterval={sliderInterval} />
  }
  const slide = slides[index] ?? slides[0]
  return (
    <section className={`sfc-hero${imageOnly ? " sfc-hero--image-only" : ""}`} style={height ? { minHeight: height } : undefined} onMouseEnter={() => setPaused(true)} onMouseLeave={() => setPaused(false)} onFocusCapture={() => setPaused(true)} onBlurCapture={(event) => { if (!event.currentTarget.contains(event.relatedTarget)) setPaused(false) }}>
      <div className="sfc-hero__frame">
        {slides.map((s, i) => {
          const autoImageOnly = !s.title.trim() && !s.sub.trim() && !s.cta.trim()
          const onlyImage = imageOnly || autoImageOnly
          return (
            <Link
              key={(s.title || s.image || "slide") + i}
              href={s.href}
              className={`sfc-hero__slide${i === index ? " is-active" : ""}${onlyImage ? " sfc-hero__slide--image-only" : ""}`}
              aria-hidden={i !== index}
              tabIndex={i === index ? 0 : -1}
              aria-label={onlyImage ? s.title || s.kicker || undefined : undefined}
            >
              {s.image ? (
                <HeroSlidePicture image={s.image} mobileImage={s.mobileImage || undefined} alt={s.title || s.kicker || ""} priority={i === 0} />
              ) : (
                <span className="sfc-hero__fallback" aria-hidden="true" />
              )}
              {!onlyImage ? (
                <span className={`sfc-hero__copy ${s.image ? "sfc-hero__copy--over" : ""}`}>
                  <span className="sfc-hero__corner sfc-hero__corner--top" aria-hidden="true" />
                  {s.kicker ? <span className="sfc-hero__kicker">{s.kicker}</span> : null}
                  {s.title ? <strong className="sfc-hero__title">{s.title}</strong> : null}
                  {s.sub ? <span className="sfc-hero__sub">{s.sub}</span> : null}
                  <span className="sfc-hero__cta">{s.cta || tx("home.cta_view_products")}</span>
                  <span className="sfc-hero__corner sfc-hero__corner--bottom" aria-hidden="true" />
                </span>
              ) : null}
            </Link>
          )
        })}
        <div className="sfc-hero__dots" role="tablist">
          {slides.map((s, i) => (
            <button
              key={(s.title || s.image || "dot") + i}
              type="button"
              role="tab"
              aria-selected={i === index}
              aria-label={s.title || `اسلاید ${i + 1}`}
              className={i === index ? "is-active" : ""}
              onClick={() => setIndex(i)}
            />
          ))}
        </div>
      </div>
      <button type="button" className="sfc-hero__nav sfc-hero__nav--next" aria-label="بعدی" onClick={() => setIndex((i) => (i + 1) % count)}>
        <IconChevronRight size={16} />
      </button>
      <button type="button" className="sfc-hero__nav sfc-hero__nav--prev" aria-label="قبلی" onClick={() => setIndex((i) => (i + count - 1) % count)}>
        <IconChevronLeft size={16} />
      </button>
      <span className="sr-only">{slide?.title}</span>
    </section>
  )
}

/* --------------------------------------------- pink category tiles + offer */

export function ClassicCategoryTiles({ tilesText }: { tilesText?: string }) {
  const tx = useClassicText()
  const catalog = useCatalog(16)
  const digits = useDigits()
  const [now, setNow] = useState<number | null>(null)
  useEffect(() => {
    setNow(Date.now())
    const timer = window.setInterval(() => setNow(Date.now()), 1000)
    return () => window.clearInterval(timer)
  }, [])
  const custom = lines(tilesText ?? "").map(([name, href, image]) => ({ name: name || "", href: href || "/shop", image: image || null }))
  const tiles = custom.length
    ? custom.slice(0, 3)
    : catalog.categories.slice(0, 3).map((c) => ({
        name: c.name,
        href: `/shop?category=${c.slug}`,
        // Category image/icon only — never a product photo as a banner/tile stand-in.
        image: imageForCategory(catalog, c.slug, c.name, c.image),
      }))
  const offer = catalog.products.find((p) => p.compare && p.compare > p.price)
  const off = offer?.compare && offer.compare > offer.price ? Math.round((1 - offer.price / offer.compare) * 100) : 0
  // Real stock only; without stock data the progress block is hidden (no invented "sold" counts).
  const left = typeof offer?.stock === "number" ? Math.max(0, offer.stock) : null
  const end = new Date()
  end.setHours(23, 59, 59, 0)
  const diff = now == null ? 0 : Math.max(0, end.getTime() - now)
  const hms = [Math.floor(diff / 3600000), Math.floor((diff % 3600000) / 60000), Math.floor((diff % 60000) / 1000)]
  return (
    <section className="sfc-tiles">
      {tiles.map((tile) => (
        <Link key={tile.name + tile.href} href={tile.href} className="sfc-tile">
          <span className="sfc-tile__img">{tile.image ? <OptImg src={tile.image} alt="" loading="lazy" /> : null}</span>
          <strong className="sfc-tile__title">{tile.name}</strong>
          <span className="sfc-tile__notch" aria-hidden="true">
            <IconChevronDown size={12} />
          </span>
        </Link>
      ))}
      {offer ? (
        <Link href={`/product/${offer.slug}`} className="sfc-offer">
          <div className="sfc-offer__body">
            <div className="sfc-offer__image">
              {offer.image ? <OptImg src={offer.image} alt="" loading="lazy" /> : <span className={`bg-gradient-to-br ${toneClass(offer.tone)}`} />}
            </div>
            <div className="sfc-offer__detail">
              <span className="sfc-offer__badge">
                <IconPercent size={16} />
              </span>
              <strong className="sfc-offer__title">{offer.name}</strong>
              <div className="sfc-offer__countdown" dir="ltr" aria-label="شمارش معکوس">
                {hms.map((v, i) => (
                  <span key={i}>
                    {i > 0 ? <i>:</i> : null}
                    <b>{digits(Math.floor(v / 10))}</b>
                    <b>{digits(v % 10)}</b>
                  </span>
                ))}
              </div>
            </div>
          </div>
          <div className="sfc-offer__foot">
            <div className="sfc-offer__stock">
              <span className="sfc-offer__left">{digits(left ?? 0)}</span>
              <div className="sfc-offer__progress">
                <div className="sfc-offer__progress-title">
                  <span>{tx("home.remaining_label")}</span>
                </div>
                <div className="sfc-offer__bars">
                  <span style={{ width: `${Math.min(100, ((left ?? 0) / Math.max(left ?? 0, 10)) * 100)}%` }} />
                </div>
              </div>
            </div>
            <div className="sfc-offer__price">
              {off > 0 ? <span className="sfc-offer__off">{digits(off)}٪</span> : null}
              <ClassicAmount value={offer.price} />
            </div>
          </div>
        </Link>
      ) : null}
    </section>
  )
}

/* ------------------------------------------------------ icon category grid */

export function ClassicIconCategories({ title, variant = "home", limit }: { title?: string; variant?: "home" | "archive"; limit?: number }) {
  const homeCfg = useClassicThemeSettings().home ?? {}
  const catalog = useCatalog(16)
  const items = catalog.categories.slice(0, limit && limit > 0 ? limit : variant === "archive" ? 8 : Math.max(1, Number(homeCfg.icon_categories_limit) || 6))
  return (
    <section className={`sfc-catgrid sfc-catgrid--${variant}`}>
      {title ? <ClassicSectionHead title={title} href="/shop" /> : null}
      <div className="sfc-catgrid__items">
        {items.map((cat) => {
          const img = imageForCategory(catalog, cat.slug, cat.name, cat.image)
          return (
            <Link key={cat.slug} href={`/shop?category=${cat.slug}`} className="sfc-catgrid__item">
              <span className="sfc-catgrid__icon">
                {img ? <OptImg src={img} alt="" loading="lazy" /> : <CategoryIconFallback label={cat.name} />}
              </span>
              <span className="sfc-catgrid__name">{cat.name}</span>
            </Link>
          )
        })}
      </div>
    </section>
  )
}

/* ------------------------------------------------------------ product row */

export function ClassicProductRow({
  title,
  products,
  href = "/shop",
  more,
  tone = "light",
}: {
  title: string
  products: ShopProduct[]
  href?: string
  more?: string
  tone?: "light" | "pink"
}) {
  const tx = useClassicText()
  const track = useRef<HTMLDivElement>(null)
  const scroll = (dir: 1 | -1) => {
    const el = track.current
    if (!el) return
    el.scrollBy({ left: dir * el.clientWidth * 0.8, behavior: "smooth" })
  }
  if (!products.length) return null
  return (
    <section className={`sfc-row sfc-row--${tone}`}>
      <ClassicSectionHead title={title} href={href} more={more ?? tx("home.view_all_products")} />
      <div className="sfc-row__viewport">
        <div className="sfc-row__track" ref={track}>
          {products.map((p) => (
            <div key={p.slug} className="sfc-row__cell">
              <ClassicProductCard product={p} />
            </div>
          ))}
        </div>
        <button type="button" className="sfc-row__nav sfc-row__nav--next" aria-label="بعدی" onClick={() => scroll(-1)}>
          <IconChevronLeft size={16} />
        </button>
        <button type="button" className="sfc-row__nav sfc-row__nav--prev" aria-label="قبلی" onClick={() => scroll(1)}>
          <IconChevronRight size={16} />
        </button>
      </div>
    </section>
  )
}

/* --------------------------------------------------------- dark promo trio */

const PROMO_DEFAULTS = [
  { kicker: "پرفروش‌ترین‌های", title: "مراقبت از مو", href: "/shop?category=hair", tone: "wine", image: "" },
  { kicker: "پرفروش‌ترین‌های", title: "مراقبت از پوست", href: "/shop?category=skin", tone: "olive", image: "" },
  { kicker: "پرفروش‌ترین‌های", title: "لوازم شخصی برقی", href: "/shop", tone: "charcoal", image: "" },
]

export function ClassicPromoTrio({ itemsText }: { itemsText?: unknown }) {
  const homeCfg = useClassicThemeSettings().home ?? {}
  const tx = useClassicText()
  const parsed = builderRows(itemsText, ["title", "badge", "href", "image", "tone"]).map(([title, kicker, href, image, tone]) => ({
    title: title || "",
    kicker: kicker || "",
    href: href || "/shop",
    image: image || "",
    tone: tone || "charcoal",
  }))
  const items = parsed.length ? parsed : PROMO_DEFAULTS
  return (
    <section className="sfc-promos">
      {items.slice(0, Math.max(1, Number(homeCfg.promo_limit) || 3)).map((item) => (
        <Link key={item.title + item.href} href={item.href} className={`sfc-promo sfc-promo--${item.tone}`}>
          {item.image ? <OptImg src={item.image} alt="" className="sfc-promo__img" loading="lazy" /> : null}
          <span className="sfc-promo__corner sfc-promo__corner--a" aria-hidden="true" />
          <span className="sfc-promo__corner sfc-promo__corner--b" aria-hidden="true" />
          <span className="sfc-promo__copy">
            <span className="sfc-promo__kicker">{item.kicker}</span>
            <strong className="sfc-promo__title">{item.title}</strong>
            <span className="sfc-promo__cta">{tx("home.cta_view_products")}</span>
          </span>
        </Link>
      ))}
    </section>
  )
}

/* ----------------------------------------------------- numbered bestsellers */

export function ClassicBestSellers({ title, limit = 9 }: { title?: string; limit?: number }) {
  const tx = useClassicText()
  const { products: rows } = useProductQuery({ sort: "best_selling", limit })
  const digits = useDigits()
  if (!rows.length) return null
  return (
    <section className="sfc-best">
      <ClassicSectionHead title={title || tx("home.best_sellers_title")} href="/shop?sort=best" />
      <div className="sfc-best__grid">
        {rows.map((p, i) => (
          <Link key={p.slug} href={`/product/${p.slug}`} className="sfc-best__item">
            <span className="sfc-best__detail">
              <span className="sfc-best__num">{digits(i + 1)}</span>
              <span className="sfc-best__sep" aria-hidden="true" />
              <span className="sfc-best__title">{p.name}</span>
            </span>
            <span className="sfc-best__img">{p.image ? <OptImg src={p.image} alt="" loading="lazy" /> : null}</span>
            {i < 3 ? (
              <span className="sfc-best__fire" aria-hidden="true">
                <IconFire size={14} />
              </span>
            ) : null}
          </Link>
        ))}
      </div>
    </section>
  )
}

/* ---------------------------------------------------------------- brands */

export function ClassicBrandGrid({ title, limit }: { title?: string; limit?: number }) {
  const tx = useClassicText()
  const homeCfg = useClassicThemeSettings().home ?? {}
  const catalog = useCatalog(24)
  const digits = useDigits()
  const brands = catalog.brands
  const counts = useMemo(() => {
    const map = new Map<string, number>()
    for (const p of catalog.products) map.set(p.brandSlug || p.brand, (map.get(p.brandSlug || p.brand) ?? 0) + 1)
    return map
  }, [catalog.products])
  if (!brands.length) return null
  return (
    <section className="sfc-brands">
      <ClassicSectionHead title={title || tx("home.brands_title")} href="/shop" />
      <div className="sfc-brands__grid">
        {brands.slice(0, limit && limit > 0 ? limit : Math.max(1, Number(homeCfg.brands_limit) || 12)).map((brand) => {
          const logo = catalog.products.find((p) => (p.brandSlug === brand.slug || p.brand === brand.name) && p.image)?.image
          return (
            <Link key={brand.slug} href={`/shop?brand=${encodeURIComponent(brand.slug)}`} className="sfc-brand">
              <span className="sfc-brand__logo">{logo ? <OptImg src={logo} alt="" loading="lazy" /> : <span>{brand.name}</span>}</span>
              <span className="sfc-brand__name">{brand.name}</span>
              <span className="sfc-brand__count">{digits(counts.get(brand.slug) ?? counts.get(brand.name) ?? 0)} {tx("home.items_suffix")}</span>
            </Link>
          )
        })}
      </div>
    </section>
  )
}

/* ------------------------------------------------------------------ blog */

type Post = { slug: string; title: string; excerpt?: string; cover_url?: string; published_at?: string }

export function ClassicBlogBlock({ title }: { title?: string }) {
  const homeCfg = useClassicThemeSettings().home ?? {}
  const blogLimit = Math.max(1, Number(homeCfg.blog_limit) || 5)
  const tx = useClassicText()
  const [posts, setPosts] = useState<Post[]>([])
  useEffect(() => {
    const base = process.env.NEXT_PUBLIC_API_URL ?? ""
    fetch(`${base}/api/v1/public/blog`, { credentials: "include" })
      .then((res) => (res.ok ? res.json() : null))
      .then((json) => {
        const items = Array.isArray(json?.data) ? json.data : Array.isArray(json?.data?.items) ? json.data.items : []
        setPosts(items.slice(0, blogLimit))
      })
      .catch(() => setPosts([]))
  }, [blogLimit])
  const list = posts
  const [lead, ...rest] = list
  if (!lead) return null
  return (
    <section className="sfc-blog">
      <ClassicSectionHead title={title || tx("home.blog_title")} href="/blog" more={tx("home.blog_view_all")} />
      <div className="sfc-blog__grid">
        <Link href={`/blog/${lead.slug}`} className="sfc-blog__lead">
          {lead.cover_url ? <OptImg src={lead.cover_url} alt="" loading="lazy" /> : <span className="sfc-blog__ph" />}
          <span className="sfc-blog__over">
            <strong>{lead.title}</strong>
            {lead.excerpt ? <span>{lead.excerpt}</span> : null}
          </span>
        </Link>
        <div className="sfc-blog__list">
          {rest.slice(0, 4).map((post) => (
            <Link key={post.slug} href={`/blog/${post.slug}`} className="sfc-blog__item">
              <span className="sfc-blog__thumb">{post.cover_url ? <OptImg src={post.cover_url} alt="" loading="lazy" /> : null}</span>
              <span className="sfc-blog__body">
                <strong>{post.title}</strong>
                {post.excerpt ? <span>{post.excerpt}</span> : null}
                <span className="sfc-blog__more">
                  {tx("blog.read_more")} <IconChevronLeft size={12} />
                </span>
              </span>
            </Link>
          ))}
        </div>
      </div>
    </section>
  )
}

/* ------------------------------------------------------- recently viewed */

export function ClassicRecentlyViewed({ title, limit }: { title?: string; limit?: number }) {
  const tx = useClassicText()
  const catalog = useCatalog(48)
  const [slugs, setSlugs] = useState<string[]>([])
  useEffect(() => {
    try {
      const raw = window.localStorage.getItem("wb_recently_viewed")
      const parsed = raw ? (JSON.parse(raw) as unknown) : []
      setSlugs(Array.isArray(parsed) ? parsed.filter((s): s is string => typeof s === "string") : [])
    } catch {
      setSlugs([])
    }
  }, [])
  const products = slugs
    .map((slug) => catalog.products.find((p) => p.slug === slug))
    .filter((p): p is ShopProduct => Boolean(p))
    .slice(0, limit && limit > 0 ? limit : 24)
  if (!products.length) return null
  return <ClassicProductRow title={title || tx("home.recent_title")} products={products} href="/shop" more={tx("home.view_all")} />
}

/* ------------------------------------------------- amazing offers pink band */

export function ClassicAmazingBand({ title, limit }: { title?: string; limit?: number }) {
  const tx = useClassicText()
  const theme = useClassicThemeSettings()
  const catalog = useCatalog(24)
  const digits = useDigits()
  const [now, setNow] = useState<number | null>(null)
  useEffect(() => {
    setNow(Date.now())
    const timer = window.setInterval(() => setNow(Date.now()), 1000)
    return () => window.clearInterval(timer)
  }, [])
  const offers = catalog.products.filter((p) => p.compare && p.compare > p.price)
  // Only real discounts are shown as «شگفت‌انگیز»; no discounted products → section hides.
  const list = offers.slice(0, limit && limit > 0 ? limit : Math.max(1, Number(theme.home?.amazing_limit) || 10))
  if (!list.length) return null
  const end = new Date()
  end.setHours(23, 59, 59, 0)
  const diff = now == null ? 0 : Math.max(0, end.getTime() - now)
  const hms = [Math.floor(diff / 3600000), Math.floor((diff % 3600000) / 60000), Math.floor((diff % 60000) / 1000)]
  return (
    <section className="sfc-amazing">
      <div className="sfc-amazing__intro">
        <strong className="sfc-amazing__title">{title || tx("home.amazing_title")}</strong>
        <div className="sfc-amazing__timer" dir="ltr">
          {hms.map((v, i) => (
            <span key={i}>
              {i > 0 ? <i>:</i> : null}
              <b>{digits(Math.floor(v / 10))}</b>
              <b>{digits(v % 10)}</b>
            </span>
          ))}
        </div>
        <Link href="/amazing-offers" className="sfc-amazing__all">
          {tx("home.view_all")} <IconChevronLeft size={14} />
        </Link>
      </div>
      <ClassicCarousel
        className="sfc-amazing__carousel"
        trackClassName="sfc-amazing__track"
        autoplay={theme.home?.amazing_autoplay !== false}
        interval={Number(theme.home?.amazing_autoplay_seconds) || 5}
        label={title || tx("home.amazing_title")}
      >
        {list.map((p) => (
          <div key={p.slug} className="sfc-amazing__cell">
            <ClassicProductCard product={p} />
          </div>
        ))}
      </ClassicCarousel>
    </section>
  )
}


/* -------------------------------------------------------------- taste box */

export function ClassicTasteBox({ title, limit }: { title?: string; limit?: number }) {
  const homeCfg = useClassicThemeSettings().home ?? {}
  const tx = useClassicText()
  const catalog = useCatalog(24)
  const [visits, setVisits] = useState<Record<string, number>>({})
  useEffect(() => setVisits(readCategoryVisits()), [])
  const score = (cat: (typeof catalog.categories)[number]) =>
    (visits[cat.slug] ?? 0) + (cat.children ?? []).reduce((s, k) => s + (visits[k.slug] ?? 0), 0)
  const ranked = Object.keys(visits).length
    ? [...catalog.categories].sort((a, b) => score(b) - score(a))
    : catalog.categories
  const groups = ranked.slice(0, limit && limit > 0 ? limit : Math.max(1, Number(homeCfg.taste_groups) || 3)).map((cat) => {
    const kids = cat.children?.length ? cat.children : [{ slug: cat.slug, name: cat.name, tone: cat.tone }]
    const products = catalog.products
      .filter((p) => p.categorySlug === cat.slug || p.category === cat.name || kids.some((k) => k.slug === p.categorySlug))
      .slice(0, 4)
    return { cat, kids: kids.slice(0, 4), products }
  })
  if (!groups.some((g) => g.products.length || g.kids.length)) return null
  return (
    <section className="sfc-taste">
      <div className="sfc-taste__head">
        <div className="sfc-taste__title">
          <IconBag size={22} />
          <div>
            <strong>{title || tx("home.taste_title")}</strong>
            {tx("home.taste_subtitle") ? <span>{tx("home.taste_subtitle")}</span> : null}
          </div>
        </div>
        <Link href="/shop" className="sfc-taste__more">
          {tx("home.view_all")} <IconChevronLeft size={14} />
        </Link>
      </div>
      <div className="sfc-taste__body">
        {groups.map(({ cat, kids, products }) => (
          <div key={cat.slug} className="sfc-taste__col">
            <div className="sfc-taste__cats">
              {kids.map((k) => (
                <Link key={k.slug} href={`/shop?category=${k.slug}`} className="sfc-taste__cat">
                  <span className="sfc-taste__cat-img">
                    {imageForCategory(catalog, k.slug, k.name, (k as { image?: string | null }).image) ? (
                      <OptImg src={imageForCategory(catalog, k.slug, k.name, (k as { image?: string | null }).image)!} alt="" loading="lazy" />
                    ) : (
                      <CategoryIconFallback label={k.name} />
                    )}
                  </span>
                  <span className="sfc-taste__cat-label">
                    <span>{k.name}</span>
                    <span>{cat.name}</span>
                  </span>
                </Link>
              ))}
            </div>
            <div className="sfc-taste__products">
              {products.map((p) => (
                <Link key={p.slug} href={`/product/${p.slug}`} className="sfc-taste__product">
                  {p.image ? (
                    <OptImg src={p.image} alt="" loading="lazy" className="sfc-taste__product-img" />
                  ) : (
                    <span>{p.name.slice(0, 1)}</span>
                  )}
                </Link>
              ))}
              <Link href={`/shop?category=${cat.slug}`} className="sfc-taste__showmore">
                <span>{tx("home.more_label")}</span>
                <IconChevronLeft size={14} />
              </Link>
            </div>
          </div>
        ))}
      </div>
    </section>
  )
}

/* ----------------------------------------------------- special banners */

export function ClassicSpecialBanners({ title, limit }: { title?: string; limit?: number }) {
  const tx = useClassicText()
  const theme = useClassicThemeSettings()
  const catalog = useCatalog(16)
  const digits = useDigits()
  const [now, setNow] = useState<number | null>(null)
  useEffect(() => {
    setNow(Date.now())
    const timer = window.setInterval(() => setNow(Date.now()), 1000)
    return () => window.clearInterval(timer)
  }, [])
  const offers = catalog.products.filter((p) => p.compare && p.compare > p.price)
  const list = offers.slice(0, limit && limit > 0 ? limit : Math.max(4, Number(theme.home?.amazing_limit) || 10))
  if (!list.length) return null
  const end = new Date()
  end.setHours(23, 59, 59, 0)
  const diff = now == null ? 0 : Math.max(0, end.getTime() - now)
  const hms = [Math.floor(diff / 3600000), Math.floor((diff % 3600000) / 60000), Math.floor((diff % 60000) / 1000)]
  const vertical = list.slice(0, 2)
  const strip = list
  return (
    <section className="sfc-special">
      {title ? <ClassicSectionHead title={title} href="/amazing-offers" /> : null}
      <div className="sfc-special__grid">
        <div className="sfc-special__banner">
          <div className="sfc-special__banner-head">
            <span className="sfc-special__badge">٪</span>
            <strong>{tx("home.special_title")}</strong>
            <div className="sfc-special__timer" dir="ltr">
              {hms.map((v, i) => (
                <span key={i}>
                  {i > 0 ? <i>:</i> : null}
                  <b>{digits(Math.floor(v / 10))}</b>
                  <b>{digits(v % 10)}</b>
                </span>
              ))}
            </div>
          </div>
          <ClassicCarousel
            className="sfc-special__carousel"
            trackClassName="sfc-special__strip"
            autoplay={theme.home?.amazing_autoplay !== false}
            interval={Number(theme.home?.amazing_autoplay_seconds) || 5}
            label={tx("home.special_title")}
          >
            {strip.map((p) => {
              const off = p.compare && p.compare > p.price ? Math.round((1 - p.price / p.compare) * 100) : 0
              return (
                <Link key={p.slug} href={`/product/${p.slug}`} className="sfc-special__item">
                  <span className="sfc-special__img">
                    {p.image ? <OptImg src={p.image} alt="" loading="lazy" /> : null}
                    {off > 0 ? <em>{digits(off)}٪</em> : null}
                  </span>
                  <span className="sfc-special__name">{p.name}</span>
                  <span className="sfc-special__prices">
                    {p.compare && p.compare > p.price ? <del><ClassicAmount value={p.compare} /></del> : null}
                    <ClassicAmount value={p.price} />
                  </span>
                </Link>
              )
            })}
          </ClassicCarousel>
        </div>
        <div className="sfc-special__verticals">
          {vertical.map((p, i) => {
            const off = p.compare && p.compare > p.price ? Math.round((1 - p.price / p.compare) * 100) : 0
            return (
              <Link key={p.slug} href={`/product/${p.slug}`} className={`sfc-special__vert sfc-special__vert--${i % 2 ? "b" : "a"}`}>
                <div className="sfc-special__vert-timer" dir="ltr">
                  {hms.map((v, j) => (
                    <span key={j}>
                      {j > 0 ? <i>:</i> : null}
                      <b>{digits(Math.floor(v / 10))}</b>
                      <b>{digits(v % 10)}</b>
                    </span>
                  ))}
                </div>
                <span className="sfc-special__vert-img">
                  {p.image ? <OptImg src={p.image} alt="" loading="lazy" /> : <span className={`bg-gradient-to-br ${toneClass(p.tone)}`} />}
                </span>
                <strong>{p.name}</strong>
                <div className="sfc-special__vert-price">
                  {off > 0 ? <em>{digits(off)}٪</em> : null}
                  <ClassicAmount value={p.price} />
                </div>
              </Link>
            )
          })}
        </div>
      </div>
    </section>
  )
}

/* ------------------------------------------------------- customer guide */

const GUIDE_DEFAULTS = [
  { title: "ارسال سریع", text: "تحویل اکسپرس در شهر شما", icon: "truck" as const, href: "/shipping" },
  { title: "پرداخت امن", text: "درگاه امن و خرید اقساطی", icon: "bag" as const, href: "/payment" },
  { title: "ضمانت بازگشت", text: "۷ روز ضمانت بازگشت کالا", icon: "shield" as const, href: "/returns" },
  { title: "اصالت کالا", text: "تضمین اصالت و اورجینال بودن", icon: "clock" as const, href: "/about" },
]

export function ClassicCustomerGuide({ title, itemsText }: { title?: string; itemsText?: string }) {
  const custom = lines(itemsText ?? "").map(([t, text, href]) => ({
    title: t || "",
    text: text || "",
    href: href || "/shop",
    icon: "bag" as const,
  }))
  const items = custom.length >= 4 ? custom.slice(0, 4) : GUIDE_DEFAULTS
  const iconFor = (key: string) => {
    if (key === "truck") return <IconTruck size={28} />
    if (key === "shield") return <IconShield size={28} />
    if (key === "clock") return <IconClock size={28} />
    return <IconBag size={28} />
  }
  return (
    <section className="sfc-guide" aria-label={title || "راهنمای مشتریان"}>
      {title ? <ClassicSectionHead title={title} /> : null}
      <div className="sfc-guide__grid">
        {items.map((item) => (
          <Link key={item.title} href={item.href} className="sfc-guide__tile">
            <span className="sfc-guide__icon">{iconFor(item.icon)}</span>
            <strong>{item.title}</strong>
            <span>{item.text}</span>
          </Link>
        ))}
      </div>
    </section>
  )
}

