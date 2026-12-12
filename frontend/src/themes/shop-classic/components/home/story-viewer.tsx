"use client"

import Link from "next/link"
import { useCallback, useEffect, useMemo, useRef, useState } from "react"

import { BuilderPrice } from "@/builder/money"
import { Img } from "@/builder/render/img"
import { useCatalog } from "@/builder/storefront/use-catalog"

import { IconChevronLeft, IconChevronRight, IconClose, IconHeart, IconSend } from "../header/icons"

/* ------------------------------------------------------------------ types */

export type StorySlide = {
  url: string
  type: "image" | "video"
  duration?: number
  href?: string
}

export type StoryItem = {
  id: string
  title: string
  image: string | null
  mediaType: "image" | "video"
  slides: StorySlide[]
  href: string
  badge?: string
  productSlug?: string
  productName?: string
  productPrice?: number
  likes?: number
  commentsCount?: number
  liked?: boolean
}

const SEEN_KEY = "classic_story_seen"
const VISITOR_KEY = "classic_visitor_key"
const DEFAULT_SLIDE_MS = 5000
const SEEN_EVENT = "classic:seen"

/* ---------------------------------------------------------- seen storage */

function readSeen(): Set<string> {
  try {
    const raw = window.localStorage.getItem(SEEN_KEY)
    const parsed = raw ? (JSON.parse(raw) as unknown) : []
    return new Set(Array.isArray(parsed) ? parsed.filter((s): s is string => typeof s === "string") : [])
  } catch {
    return new Set()
  }
}

function writeSeen(seen: Set<string>) {
  try {
    window.localStorage.setItem(SEEN_KEY, JSON.stringify([...seen].slice(-200)))
    window.dispatchEvent(new Event(SEEN_EVENT))
  } catch {
    /* storage unavailable */
  }
}

/** `useSyncExternalStore` triple for the seen ring state (no setState in effects). */
export function seenSnapshot(): string {
  try {
    return window.localStorage.getItem(SEEN_KEY) ?? "[]"
  } catch {
    return "[]"
  }
}

export function subscribeSeen(onChange: () => void): () => void {
  window.addEventListener(SEEN_EVENT, onChange)
  window.addEventListener("storage", onChange)
  return () => {
    window.removeEventListener(SEEN_EVENT, onChange)
    window.removeEventListener("storage", onChange)
  }
}

export function parseSeen(raw: string): Set<string> {
  try {
    const parsed = JSON.parse(raw) as unknown
    return new Set(Array.isArray(parsed) ? parsed.filter((s): s is string => typeof s === "string") : [])
  } catch {
    return new Set()
  }
}

/** Stable anonymous identity so guest likes stick to one browser. */
export function visitorKey(): string {
  try {
    const existing = window.localStorage.getItem(VISITOR_KEY)
    if (existing && /^[A-Za-z0-9_-]{8,64}$/.test(existing)) return existing
    const bytes = new Uint8Array(12)
    crypto.getRandomValues(bytes)
    const key = Array.from(bytes, (b) => b.toString(36).padStart(2, "0")).join("").slice(0, 24)
    window.localStorage.setItem(VISITOR_KEY, key)
    return key
  } catch {
    return "anonymous"
  }
}

function apiBase() {
  return process.env.NEXT_PUBLIC_API_URL ?? ""
}

export function storyFrames(story: StoryItem): StorySlide[] {
  if (story.slides.length) return story.slides
  return [{ url: story.image ?? "", type: story.mediaType, duration: undefined, href: story.href }]
}

export function digitsFa(value: number | string): string {
  return String(value).replace(/\d/g, (d) => "۰۱۲۳۴۵۶۷۸۹"[Number(d)])
}

function useBodyScrollLock(active: boolean) {
  useEffect(() => {
    if (!active) return
    const previous = document.body.style.overflow
    document.body.style.overflow = "hidden"
    return () => {
      document.body.style.overflow = previous
    }
  }, [active])
}

/* ---------------------------------------------------------------- viewer */

type CommentRow = { id: number; author_name: string; body: string; created_at?: string }

/**
 * Full-screen story viewer (reference `story-slide-item` + `story-bottom-bar`).
 *
 * Mount it with `key={story.id}`: frame, progress, likes and comments are plain
 * state seeded from props, so switching stories remounts instead of resetting
 * through effects.
 */
export function StoryViewer({
  story,
  position,
  total,
  onNext,
  onPrevious,
  onClose,
  showCoverFrame = true,
  autoplay = true,
  delay = DEFAULT_SLIDE_MS,
  pauseOnInteraction = true,
}: {
  story: StoryItem
  position: number
  total: number
  onNext: () => void
  onPrevious: () => void
  onClose: () => void
  showCoverFrame?: boolean
  autoplay?: boolean
  delay?: number
  pauseOnInteraction?: boolean
}) {
  const frames = useMemo(() => storyFrames(story), [story])
  const [frame, setFrame] = useState(0)
  const [progress, setProgress] = useState(0)
  const progressRef = useRef(0)
  const [paused, setPaused] = useState(false)
  const [liked, setLiked] = useState(Boolean(story.liked))
  const [likes, setLikes] = useState(Number(story.likes ?? 0))
  const [commentsOpen, setCommentsOpen] = useState(false)
  const [comments, setComments] = useState<CommentRow[]>([])
  const [commentsCount, setCommentsCount] = useState(Number(story.commentsCount ?? 0))
  const [draft, setDraft] = useState("")
  const [error, setError] = useState("")
  const [sending, setSending] = useState(false)
  const catalog = useCatalog(8)

  const current = frames[frame] ?? null
  const currentHref = current?.href || story.href

  const related = useMemo(() => {
    return (
      catalog.products.find((p) => p.slug === story.productSlug) ??
      catalog.products.find((p) => story.href.includes(`/product/${p.slug}`)) ??
      null
    )
  }, [catalog.products, story])

  const step = useCallback(
    (dir: 1 | -1) => {
      const nextFrame = frame + dir
      if (nextFrame >= 0 && nextFrame < frames.length) {
        progressRef.current = 0
        setProgress(0)
        setFrame(nextFrame)
        return
      }
      if (dir === 1) onNext()
      else onPrevious()
    },
    [frame, frames.length, onNext, onPrevious],
  )

  useEffect(() => {
    const seen = readSeen()
    seen.add(story.id)
    writeSeen(seen)
  }, [story.id])

  // Autoplay progress for images; videos drive their own progress via onTimeUpdate.
  useEffect(() => {
    if (!autoplay || paused || current?.type === "video") return
    const duration = current?.duration ? current.duration * 1000 : delay
    const started = performance.now() - progressRef.current * duration
    let raf = 0
    const tick = (now: number) => {
      const ratio = Math.min(1, (now - started) / duration)
      progressRef.current = ratio
      setProgress(ratio)
      if (ratio >= 1) step(1)
      else raf = requestAnimationFrame(tick)
    }
    raf = requestAnimationFrame(tick)
    return () => cancelAnimationFrame(raf)
  }, [autoplay, current?.duration, current?.type, delay, paused, step])

  useBodyScrollLock(true)

  useEffect(() => {
    const onKey = (event: KeyboardEvent) => {
      if (event.key === "Escape") onClose()
      if (event.key === "ArrowLeft") step(1) // RTL: left = next
      if (event.key === "ArrowRight") step(-1)
    }
    document.addEventListener("keydown", onKey)
    return () => document.removeEventListener("keydown", onKey)
  }, [onClose, step])

  const toggleLike = useCallback(async () => {
    const optimistic = !liked
    setLiked(optimistic)
    setLikes((n) => Math.max(0, n + (optimistic ? 1 : -1)))
    try {
      const res = await fetch(`${apiBase()}/api/v1/public/product-stories/${encodeURIComponent(story.id)}/like`, {
        method: "POST",
        credentials: "include",
        headers: { "Content-Type": "application/json", "X-Visitor-Key": visitorKey() },
        body: JSON.stringify({ visitor_key: visitorKey() }),
      })
      if (!res.ok) throw new Error("failed")
      const json = (await res.json()) as { data?: { liked?: boolean; likes?: number } }
      if (json?.data) {
        setLiked(Boolean(json.data.liked))
        setLikes(Number(json.data.likes ?? 0))
      }
    } catch {
      setLiked(!optimistic)
      setLikes((n) => Math.max(0, n + (optimistic ? -1 : 1)))
    }
  }, [liked, story.id])

  const openComments = useCallback(() => {
    setCommentsOpen(true)
    setPaused(true)
    void fetch(`${apiBase()}/api/v1/public/product-stories/${encodeURIComponent(story.id)}/comments`, {
      credentials: "include",
    })
      .then((res) => (res.ok ? res.json() : null))
      .then((json: { data?: { items?: CommentRow[]; count?: number } } | null) => {
        setComments(json?.data?.items ?? [])
        setCommentsCount(Number(json?.data?.count ?? 0))
      })
      .catch(() => setComments([]))
  }, [story.id])

  const submitComment = useCallback(async () => {
    const body = draft.trim()
    if (body.length < 2) {
      setError("متن دیدگاه خیلی کوتاه است.")
      return
    }
    setSending(true)
    setError("")
    try {
      const res = await fetch(`${apiBase()}/api/v1/public/product-stories/${encodeURIComponent(story.id)}/comments`, {
        method: "POST",
        credentials: "include",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ body }),
      })
      if (!res.ok) throw new Error("failed")
      const json = (await res.json()) as { data?: CommentRow & { count?: number } }
      if (json?.data) {
        const row = json.data
        setComments((rows) => [{ id: row.id, author_name: row.author_name, body: row.body }, ...rows])
        setCommentsCount(Number(row.count ?? commentsCount + 1))
        setDraft("")
      }
    } catch {
      setError("ارسال دیدگاه انجام نشد؛ دوباره تلاش کنید.")
    } finally {
      setSending(false)
    }
  }, [commentsCount, draft, story.id])

  return (
    <div className="sc-story" role="dialog" aria-modal="true" aria-label={story.title}>
      <button type="button" className="sc-story__scrim" aria-label="بستن استوری" onClick={onClose} />
      <div
        className={`sc-story__frame ${showCoverFrame ? "has-cover" : ""}`}
        onPointerDown={() => pauseOnInteraction && setPaused(true)}
        onPointerUp={() => setPaused(false)}
        onPointerLeave={() => setPaused(false)}
      >
        <div className="sc-story__bars" aria-hidden="true">
          {frames.map((_slide, i) => (
            <span key={`${story.id}-${i}`} className={i === frame ? "is-active" : i < frame ? "is-done" : ""}>
              <i style={i === frame ? { transform: `scaleX(${progress})` } : undefined} />
            </span>
          ))}
        </div>

        {showCoverFrame && story.image ? (
          <div className="sc-story__cover" aria-hidden="true">
            <Img src={story.image} alt="" />
          </div>
        ) : null}

        <div className="sc-story__top">
          <span className="sc-story__avatar">
            {story.image ? <Img src={story.image} alt="" loading="lazy" /> : <span>{story.title.slice(0, 1)}</span>}
          </span>
          <strong>{story.title}</strong>
          {current?.type === "video" ? <span className="sc-story__badge-time">ویدیو</span> : null}
          <button type="button" className="sc-story__close" aria-label="بستن" onClick={onClose}>
            <IconClose size={20} />
          </button>
        </div>

        <div className="sc-story__media">
          {current?.type === "video" ? (
            <video
              key={current.url}
              src={current.url}
              autoPlay
              playsInline
              ref={(el) => {
                if (!el) return
                if (paused) el.pause()
                else void el.play().catch(() => undefined)
              }}
              onTimeUpdate={(event) => {
                const v = event.currentTarget
                if (v.duration > 0) setProgress(Math.min(1, v.currentTime / v.duration))
              }}
              onEnded={() => step(1)}
            />
          ) : current?.url ? (
            <Img src={current.url} alt={story.title} loading="lazy" />
          ) : (
            <div className="sc-story__ph">{story.title}</div>
          )}
        </div>

        <button type="button" className="sc-story__hit is-prev" aria-label="قبلی" onClick={() => step(-1)} />
        <button type="button" className="sc-story__hit is-next" aria-label="بعدی" onClick={() => step(1)} />

        {currentHref ? (
          <div className="sc-story__cta">
            {related && !current?.href ? (
              <span className="sc-story__price">
                <BuilderPrice amount={related.price} original={related.compare} />
              </span>
            ) : null}
            <Link href={currentHref} className="sc-btn" onClick={onClose}>
              {related ? "مشاهده محصول" : "مشاهده"}
            </Link>
          </div>
        ) : null}

        <div className="sc-story__bottom">
          <button
            type="button"
            className={`sc-story__act ${liked ? "is-liked" : ""}`}
            aria-pressed={liked}
            aria-label="پسندیدن"
            onClick={() => void toggleLike()}
          >
            <IconHeart size={20} filled={liked} />
            <span>{digitsFa(likes)}</span>
          </button>
          <button type="button" className="sc-story__act" aria-label="دیدگاه‌ها" onClick={openComments}>
            <IconSend size={19} />
            <span>{digitsFa(commentsCount)}</span>
          </button>
          <div className="sc-story__nav">
            <button type="button" aria-label="استوری قبلی" onClick={() => step(-1)}>
              <IconChevronRight size={18} />
            </button>
            <span>
              {digitsFa(position + 1)} / {digitsFa(total)}
            </span>
            <button type="button" aria-label="استوری بعدی" onClick={() => step(1)}>
              <IconChevronLeft size={18} />
            </button>
          </div>
        </div>

        {related ? (
          <Link href={`/product/${related.slug}`} className="sc-story__related" onClick={onClose}>
            <span className="sc-story__related-img">
              {related.image ? <Img src={related.image} alt="" loading="lazy" /> : null}
            </span>
            <span>
              <strong>{related.name}</strong>
              <BuilderPrice amount={related.price} original={related.compare} />
            </span>
          </Link>
        ) : null}

        {commentsOpen ? (
          <div className="sc-story__comments">
            <div className="sc-story__comments-head">
              <strong>دیدگاه‌ها</strong>
              <button type="button" aria-label="بستن دیدگاه‌ها" onClick={() => setCommentsOpen(false)}>
                <IconClose size={16} />
              </button>
            </div>
            <div className="sc-story__comments-list">
              {comments.length ? (
                comments.map((row) => (
                  <div key={row.id} className="sc-story__comment">
                    <b>{row.author_name}</b>
                    <p>{row.body}</p>
                  </div>
                ))
              ) : (
                <p className="sc-story__note">هنوز دیدگاهی ثبت نشده است.</p>
              )}
            </div>
            <form
              className="sc-story__comment-form"
              onSubmit={(event) => {
                event.preventDefault()
                void submitComment()
              }}
            >
              <input
                value={draft}
                onChange={(event) => setDraft(event.target.value)}
                placeholder="دیدگاه خود را بنویسید…"
                maxLength={600}
                aria-label="دیدگاه"
              />
              <button type="submit" className="sc-btn" disabled={sending}>
                {sending ? "در حال ارسال…" : "ارسال"}
              </button>
            </form>
            {error ? <p className="sc-story__error">{error}</p> : null}
          </div>
        ) : null}
      </div>
    </div>
  )
}
