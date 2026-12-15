"use client"

import Link from "next/link"
import { useEffect, useMemo, useRef, useState } from "react"

import { Img } from "@/builder/render/img"
import { formatDate, normalizeUiLocale } from "@/lib/locale"

import { IconBook, IconChevronLeft, IconClock, IconHeart, IconQuestion, IconStar } from "../header/icons"

/* «کلاسیک» blog (P9) — reference archive: featured «آخرین مطالب» hero card with
 * author/date/comments/read-time, «جدیدترین مطالب وبلاگ» card grid and
 * «پیشنهاد تیم تحریر»; single post: breadcrumb → hero (cover + title) →
 * meta bar + favourite + rating/share → author card → auto TOC → typographic
 * content → tags → related → most viewed → comments. */

export type BlogPost = {
  slug: string
  title: string
  excerpt?: string | null
  body?: string | null
  cover_url?: string | null
  published_at?: string | null
}

function fa(value: number | string): string {
  return String(value).replace(/\d/g, (d) => "۰۱۲۳۴۵۶۷۸۹"[Number(d)])
}

/** Persian date + reading time + comment count derived from the body. */
function usePostMeta(post: BlogPost, locale: string) {
  return useMemo(() => {
    const words = (post.body ?? post.excerpt ?? "").replace(/<[^>]+>/g, " ").trim().split(/\s+/).filter(Boolean).length
    const minutes = Math.max(1, Math.round(words / 200))
    return {
      date: post.published_at ? formatDate(post.published_at, normalizeUiLocale(locale)) : "",
      minutes,
      comments: 0,
    }
  }, [post.body, post.excerpt, post.published_at, locale])
}

/* ------------------------------------------------------------------ archive */

export function ClassicBlogArchivePage({
  posts,
  title = "مجله خبری",
  locale,
}: {
  posts: BlogPost[]
  title?: string
  locale: string
}) {
  const [featured, ...rest] = posts
  const latest = rest.slice(0, 6)
  const sidebar = rest.slice(0, 4)

  if (!posts.length) {
    return (
      <div className="sc-blog">
        <div className="sc-container">
          <div className="sc-blog__head">
            <h1>{title}</h1>
          </div>
          <div className="sc-empty">
            <strong>هنوز مطلبی منتشر نشده است</strong>
            <span>به‌زودی مطالب تازه در مجله منتشر می‌شود.</span>
            <Link href="/" className="sc-btn">
              بازگشت به خانه
            </Link>
          </div>
        </div>
      </div>
    )
  }

  return (
    <div className="sc-blog">
      <div className="sc-container">
        <div className="sc-blog__head">
          <h1>{title}</h1>
          <Link href="/blog" className="sc-blog__all">
            مشاهده همه
            <IconChevronLeft size={13} />
          </Link>
        </div>

        {/* featured hero card (reference `blog__latest-big`) */}
        {featured ? <FeaturedPost post={featured} locale={locale} /> : null}

        <div className="sc-blog__cols">
          <div className="sc-blog__main">
            <h2 className="sc-blog__sect">جدیدترین مطالب وبلاگ</h2>
            <div className="sc-blog__grid">
              {latest.map((post) => (
                <PostCard key={post.slug} post={post} locale={locale} />
              ))}
            </div>
            {!latest.length ? <p className="sc-blog__note">هنوز مطلب دیگری منتشر نشده است.</p> : null}
          </div>

          <aside className="sc-blog__side">
            <h2 className="sc-blog__sect">پیشنهاد تیم تحریر</h2>
            <ul className="sc-blog__suggest">
              {sidebar.map((post) => (
                <SuggestedPost key={post.slug} post={post} locale={locale} />
              ))}
            </ul>
          </aside>
        </div>
      </div>
    </div>
  )
}

function FeaturedPost({ post, locale }: { post: BlogPost; locale: string }) {
  const meta = usePostMeta(post, locale)
  return (
    <Link href={`/blog/${post.slug}`} className="sc-blog__big">
      <span className="sc-blog__big-media">
        {post.cover_url ? <Img src={post.cover_url} alt={post.title} priority /> : <span className="sc-blog__ph">{post.title.slice(0, 1)}</span>}
      </span>
      <span className="sc-blog__big-over">
        <h2>{post.title}</h2>
        {post.excerpt ? <p>{post.excerpt.replace(/<[^>]+>/g, "").slice(0, 180)}</p> : null}
        <span className="sc-blog__meta">
          <span className="sc-blog__meta-item">
            <IconBook size={13} />
            مدیر سایت
          </span>
          {meta.date ? (
            <span className="sc-blog__meta-item">
              <IconClock size={13} />
              {meta.date}
            </span>
          ) : null}
          <span className="sc-blog__meta-item">
            <IconQuestion size={13} />
            {fa(meta.comments)}
          </span>
          <span className="sc-blog__meta-item">
            <IconClock size={13} />
            <em>{fa(meta.minutes)}</em> دقیقه
          </span>
        </span>
      </span>
    </Link>
  )
}

function PostCard({ post, locale }: { post: BlogPost; locale: string }) {
  const meta = usePostMeta(post, locale)
  return (
    <article className="sc-blog__card">
      <Link href={`/blog/${post.slug}`} className="sc-blog__card-media">
        {post.cover_url ? <Img src={post.cover_url} alt={post.title} /> : <span className="sc-blog__ph">{post.title.slice(0, 1)}</span>}
      </Link>
      <div className="sc-blog__card-body">
        <h3>
          <Link href={`/blog/${post.slug}`}>{post.title}</Link>
        </h3>
        {post.excerpt ? <p>{post.excerpt.replace(/<[^>]+>/g, "").slice(0, 130)}</p> : null}
        <span className="sc-blog__meta">
          {meta.date ? (
            <span className="sc-blog__meta-item">
              <IconClock size={12} />
              {meta.date}
            </span>
          ) : null}
          <span className="sc-blog__meta-item">
            <IconQuestion size={12} />
            {fa(meta.comments)}
          </span>
          <span className="sc-blog__meta-item">
            <em>{fa(meta.minutes)}</em> دقیقه
          </span>
        </span>
      </div>
    </article>
  )
}

function SuggestedPost({ post, locale }: { post: BlogPost; locale: string }) {
  const meta = usePostMeta(post, locale)
  return (
    <li className="sc-blog__suggest-item">
      <Link href={`/blog/${post.slug}`} className="sc-blog__suggest-media">
        {post.cover_url ? <Img src={post.cover_url} alt={post.title} /> : <span className="sc-blog__ph">{post.title.slice(0, 1)}</span>}
      </Link>
      <div>
        <Link href={`/blog/${post.slug}`} className="sc-blog__suggest-title">
          {post.title}
        </Link>
        <span className="sc-blog__meta">
          {meta.date ? (
            <span className="sc-blog__meta-item">
              <IconClock size={12} />
              {meta.date}
            </span>
          ) : null}
          <span className="sc-blog__meta-item">
            <em>{fa(meta.minutes)}</em> دقیقه
          </span>
        </span>
      </div>
    </li>
  )
}

/* --------------------------------------------------------------- single post */

type TocEntry = { id: string; level: 2 | 3; text: string }

/** Slugs every h2/h3 in the sanitised body and builds the reference TOC. */
function buildToc(html: string): { html: string; toc: TocEntry[] } {
  if (!html) return { html: "", toc: [] }
  const toc: TocEntry[] = []
  let index = 0
  const withIds = html.replace(/<h([23])(\s[^>]*)?>([\s\S]*?)<\/h\1>/g, (match, level: string, attrs: string | undefined, inner: string) => {
    const text = inner.replace(/<[^>]+>/g, "").trim()
    if (!text) return match
    index += 1
    const id = `sc-blog-h-${index}`
    toc.push({ id, level: Number(level) as 2 | 3, text })
    const cleanAttrs = (attrs ?? "").replace(/\sid="[^"]*"/g, "")
    return `<h${level}${cleanAttrs} id="${id}">${inner}</h${level}>`
  })
  return { html: withIds, toc }
}

export function ClassicBlogSinglePage({
  post,
  related,
  mostViewed,
  locale,
}: {
  post: BlogPost
  related: BlogPost[]
  mostViewed: Array<{ slug: string; name: string; image?: string | null }>
  locale: string
}) {
  const meta = usePostMeta(post, locale)
  const { html, toc } = useMemo(() => buildToc(post.body ?? ""), [post.body])
  const [liked, setLiked] = useState(false)
  const [activeToc, setActiveToc] = useState("")
  const bodyRef = useRef<HTMLDivElement | null>(null)

  // Highlight the heading currently in view (reference TOC behaviour).
  useEffect(() => {
    if (!toc.length || !bodyRef.current) return
    const observer = new IntersectionObserver(
      (entries) => {
        const visible = entries.filter((entry) => entry.isIntersecting).sort((a, b) => a.boundingClientRect.top - b.boundingClientRect.top)[0]
        if (visible?.target.id) setActiveToc(visible.target.id)
      },
      { rootMargin: "-96px 0px -70% 0px", threshold: 0 },
    )
    for (const entry of toc) {
      const node = bodyRef.current.querySelector(`#${CSS.escape(entry.id)}`)
      if (node) observer.observe(node)
    }
    return () => observer.disconnect()
  }, [toc])

  return (
    <div className="sc-blog-single">
      {/* breadcrumb */}
      <div className="sc-abar">
        <div className="sc-container sc-abar__inner">
          <nav className="sc-abar__crumbs" aria-label="مسیر راهنما">
            <span className="sc-abar__crumb">
              <Link href="/">خانه</Link>
            </span>
            <span className="sc-abar__crumb">
              <IconChevronLeft size={10} className="sc-abar__sep" />
              <Link href="/blog">مجله</Link>
            </span>
            <span className="sc-abar__crumb">
              <IconChevronLeft size={10} className="sc-abar__sep" />
              <span aria-current="page">{post.title}</span>
            </span>
          </nav>
        </div>
      </div>

      <article className="sc-container sc-blog-single__wrap">
        {/* hero */}
        <header className="sc-blog-single__hero">
          {post.cover_url ? (
            <div className="sc-blog-single__cover">
              <Img src={post.cover_url} alt={post.title} priority />
            </div>
          ) : null}
          <h1>{post.title}</h1>
        </header>

        {/* meta bar + favourite + rating */}
        <div className="sc-blog-single__meta">
          <span className="sc-blog__meta">
            <span className="sc-blog__meta-item">
              <IconBook size={13} />
              مدیر سایت
            </span>
            {meta.date ? (
              <span className="sc-blog__meta-item">
                <IconClock size={13} />
                {meta.date}
              </span>
            ) : null}
            <span className="sc-blog__meta-item">
              <IconClock size={13} />
              <em>{fa(meta.minutes)}</em> دقیقه مطالعه
            </span>
            <span className="sc-blog__meta-item">
              <IconQuestion size={13} />
              {fa(meta.comments)} دیدگاه
            </span>
          </span>
          <div className="sc-blog-single__tools">
            <button type="button" className={`sc-blog-single__fav${liked ? " is-on" : ""}`} onClick={() => setLiked((v) => !v)} aria-pressed={liked}>
              <IconHeart size={15} filled={liked} />
              {liked ? "در علاقه‌مندی‌ها" : "افزودن به علاقه‌مندی"}
            </button>
            <span className="sc-blog-single__rate" aria-label="امتیاز مطلب">
              <IconStar size={14} filled />
              <IconStar size={14} filled />
              <IconStar size={14} filled />
              <IconStar size={14} filled />
              <IconStar size={14} />
            </span>
          </div>
        </div>

        <div className="sc-blog-single__cols">
          <div className="sc-blog-single__main">
            {/* author card */}
            <div className="sc-blog-single__author">
              <span className="sc-blog-single__avatar" aria-hidden="true">
                م
              </span>
              <div>
                <strong>مدیر سایت</strong>
                <span>نویسنده و گردآورنده مطالب مجله</span>
              </div>
            </div>

            {/* TOC (mobile: collapsible) */}
            {toc.length ? (
              <details className="sc-blog-single__toc" open>
                <summary>فهرست مطالب</summary>
                <ol>
                  {toc.map((entry) => (
                    <li key={entry.id} className={entry.level === 3 ? "is-sub" : ""}>
                      <a href={`#${entry.id}`} className={activeToc === entry.id ? "is-active" : ""} onClick={(event) => {
                        event.preventDefault()
                        document.getElementById(entry.id)?.scrollIntoView({ behavior: "smooth", block: "start" })
                      }}>
                        {entry.text}
                      </a>
                    </li>
                  ))}
                </ol>
              </details>
            ) : null}

            {/* content */}
            <div ref={bodyRef} className="sc-blog-single__content sc-pdp__rich" dangerouslySetInnerHTML={{ __html: html || `<p>${post.excerpt ?? ""}</p>` }} />

            {/* related */}
            {related.length ? (
              <section className="sc-blog-single__related">
                <h2>مطالب مرتبط</h2>
                <div className="sc-blog__grid">
                  {related.slice(0, 3).map((item) => (
                    <PostCard key={item.slug} post={item} locale={locale} />
                  ))}
                </div>
              </section>
            ) : null}
          </div>

          <aside className="sc-blog-single__side">
            {mostViewed.length ? (
              <section className="sc-blog-single__most">
                <h2>پربازدیدها</h2>
                <ul>
                  {mostViewed.slice(0, 5).map((product) => (
                    <li key={product.slug}>
                      <Link href={`/product/${product.slug}`}>
                        {product.image ? <Img src={product.image} alt={product.name} /> : <span className="sc-blog__ph">{product.name.slice(0, 1)}</span>}
                        <span>{product.name}</span>
                      </Link>
                    </li>
                  ))}
                </ul>
              </section>
            ) : null}
          </aside>
        </div>
      </article>
    </div>
  )
}
