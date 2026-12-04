"use client"

import { CalendarDays, ChevronLeft, ChevronRight, Clock, MessageCircle, UserRound } from "lucide-react"
import Link from "next/link"
import { useEffect, useRef, useState } from "react"

import { propBool, propNum, propStr } from "../props"
import type { WidgetNode } from "../types"
import { Img } from "./img"
import { useBuilderRuntime } from "./runtime"
import "./blog-carousel.css"

export type BlogPostLite = {
  slug: string
  title: string
  excerpt?: string | null
  cover_url?: string | null
  published_at?: string | null
  category?: { name?: string | null; slug?: string | null } | null
  author?: { name?: string | null } | string | null
  comments_count?: number | null
  read_minutes?: number | null
  body?: string | null
}

export const BLOG_PREFETCH_KEY = "/v1/public/blog"

function normalizePosts(raw: unknown): BlogPostLite[] {
  const list = Array.isArray(raw) ? raw : raw && typeof raw === "object" && Array.isArray((raw as { items?: unknown[] }).items) ? (raw as { items: unknown[] }).items : []
  return list.filter((p): p is BlogPostLite => !!p && typeof p === "object" && typeof (p as BlogPostLite).slug === "string" && typeof (p as BlogPostLite).title === "string")
}

/** Public blog posts: SSR seed from runtime.prefetch (server-prefetch.ts), else a client fetch. */
export function useBlogPosts(): BlogPostLite[] | null {
  const pre = (useBuilderRuntime() as { prefetch?: Record<string, unknown> }).prefetch
  const seed = pre && BLOG_PREFETCH_KEY in pre ? normalizePosts(pre[BLOG_PREFETCH_KEY]) : null
  const [posts, setPosts] = useState<BlogPostLite[] | null>(seed)
  useEffect(() => {
    if (seed) return
    let cancel = false
    const base = process.env.NEXT_PUBLIC_API_URL ?? ""
    fetch(`${base}/api/v1/public/blog`, { credentials: "include" })
      .then((res) => (res.ok ? res.json() : null))
      .then((json) => {
        if (!cancel) setPosts(normalizePosts(json?.data))
      })
      .catch(() => {
        if (!cancel) setPosts([])
      })
    return () => {
      cancel = true
    }
    // eslint-disable-next-line react-hooks/exhaustive-deps
  }, [])
  return posts
}

function faDate(iso?: string | null): string {
  if (!iso) return ""
  const d = new Date(iso)
  if (Number.isNaN(d.getTime())) return ""
  return new Intl.DateTimeFormat("fa-IR-u-ca-persian", { day: "numeric", month: "long", year: "numeric" }).format(d)
}

const faNum = (n: number) => n.toLocaleString("fa-IR")

function readMinutes(post: BlogPostLite): number {
  if (typeof post.read_minutes === "number" && post.read_minutes > 0) return post.read_minutes
  const words = (post.body ?? post.excerpt ?? "").replace(/<[^>]+>/g, " ").split(/\s+/).filter(Boolean).length
  return Math.max(1, Math.round(words / 200))
}

function authorName(post: BlogPostLite, fallback: string): string {
  if (typeof post.author === "string") return post.author
  return post.author?.name || fallback
}

/**
 * Blog carousel (Webina): rounded image cards in a horizontal, swipeable track.
 * layout=featured (default): on desktop the first post is a large card with its title over the
 * image next to smaller cards; layout=row: equal cards in one scrolling row. Phones always swipe.
 * Server-rendered from the prefetch seed so post titles are in the HTML.
 */
export function BlogCarouselWidget({ widget }: { widget: WidgetNode }) {
  const p = widget.props
  const title = propStr(p, "title", "وبلاگ")
  const subtitle = propStr(p, "subtitle", "")
  const limit = Math.max(1, Math.min(24, propNum(p, "limit", 8)))
  const category = propStr(p, "category", "").trim()
  const moreLabel = propStr(p, "moreLabel", "مشاهده همه")
  const moreHref = propStr(p, "moreHref", "/blog")
  const showExcerpt = propBool(p, "showExcerpt", true)
  const showDate = propBool(p, "showDate", true)
  const showMeta = propBool(p, "showMeta", true)
  const author = propStr(p, "author", "")
  const layout = propStr(p, "layout", "featured") === "row" ? "row" : "featured"
  const all = useBlogPosts()
  const posts = (all ?? []).filter((post) => !category || post.category?.slug === category).slice(0, limit)
  const track = useRef<HTMLDivElement>(null)
  const [edge, setEdge] = useState({ start: true, end: false })

  useEffect(() => {
    const el = track.current
    if (!el) return
    const sync = () => {
      const max = el.scrollWidth - el.clientWidth
      const pos = Math.abs(el.scrollLeft)
      setEdge({ start: pos < 4, end: max <= 4 || pos > max - 4 })
    }
    sync()
    el.addEventListener("scroll", sync, { passive: true })
    window.addEventListener("resize", sync)
    return () => {
      el.removeEventListener("scroll", sync)
      window.removeEventListener("resize", sync)
    }
  }, [posts.length])

  if (all && !posts.length) return null
  const scroll = (dir: 1 | -1) => {
    const el = track.current
    if (!el) return
    const rtl = getComputedStyle(el).direction === "rtl"
    el.scrollBy({ left: dir * (rtl ? -1 : 1) * el.clientWidth * 0.85, behavior: "smooth" })
  }

  const meta = (post: BlogPostLite) => {
    if (!showMeta && !showDate) return null
    const name = authorName(post, author)
    const date = showDate ? faDate(post.published_at) : ""
    return (
      <span className="wbc__meta">
        {showMeta && name ? <span><UserRound aria-hidden />{name}</span> : null}
        {date ? <span><CalendarDays aria-hidden />{date}</span> : null}
        {showMeta && typeof post.comments_count === "number" ? <span><MessageCircle aria-hidden />{faNum(post.comments_count)} دیدگاه</span> : null}
        {showMeta ? <span><Clock aria-hidden />{faNum(readMinutes(post))} دقیقه مطالعه</span> : null}
      </span>
    )
  }

  return (
    <section className={`wbc is-${layout}`} aria-label={title || "وبلاگ"}>
      <div className="wbc__head">
        <div className="wbc__heading">
          {title ? <h2 className="wbc__title">{title}</h2> : null}
          {subtitle ? <p className="wbc__sub">{subtitle}</p> : null}
        </div>
        <div className="wbc__nav">
          {moreHref ? (
            <Link href={moreHref} className="wbc__more">
              {moreLabel}
              <ChevronLeft aria-hidden />
            </Link>
          ) : null}
          <button type="button" className="wbc__arrow" aria-label="قبلی" disabled={edge.start} onClick={() => scroll(-1)}><ChevronRight aria-hidden /></button>
          <button type="button" className="wbc__arrow" aria-label="بعدی" disabled={edge.end} onClick={() => scroll(1)}><ChevronLeft aria-hidden /></button>
        </div>
      </div>
      <div ref={track} className="wbc__track">
        {(all ? posts : Array.from({ length: 3 }, () => null)).map((post, i) =>
          post ? (
            <Link key={post.slug} href={`/blog/${post.slug}`} className={`wbc__card wbx-blog-card${layout === "featured" && i === 0 ? " is-lead" : ""}`}>
              <span className="wbc__cover">
                {post.cover_url ? <Img src={post.cover_url} alt={post.title} loading={i < 2 ? "eager" : "lazy"} className="wbc__img" /> : null}
                {post.category?.name ? <span className="wbc__cat">{post.category.name}</span> : null}
              </span>
              <span className="wbc__body">
                <strong className="wbc__name">{post.title}</strong>
                {showExcerpt && post.excerpt ? <span className="wbc__excerpt">{post.excerpt}</span> : null}
                {meta(post)}
              </span>
            </Link>
          ) : (
            <span key={i} className="wbc__card wbc__card--ghost" aria-hidden />
          ),
        )}
      </div>
    </section>
  )
}
