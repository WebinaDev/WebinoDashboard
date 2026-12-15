"use client"

import { useEffect, useMemo, useState, useSyncExternalStore } from "react"

import { Img } from "@/builder/render/img"
import { useCatalog } from "@/builder/storefront/use-catalog"
import { useIsClassicSkin } from "@/builder/render/runtime"

import { StoryViewer, parseSeen, seenSnapshot, subscribeSeen, type StoryItem } from "./story-viewer"

type ApiStory = {
  id: number
  title: string
  media_url: string
  media_type?: string
  link_url?: string | null
  product_id?: number | null
  product_slug?: string | null
  like_count?: number
  comment_count?: number
  liked?: boolean
  slides?: Array<{ media_url?: string; media_type?: string; duration?: number | null; link_url?: string | null }> | null
}

/**
 * Reference story bar: circular rings with a coloured ring, «دیده شده» state and a
 * full viewer (progress bars, video controls, likes, comments, related product).
 */
export function StoryStrip({
  title,
  limit = 0,
  layout = "rings",
  showCoverFrame = true,
  autoplay = true,
  delayMs = 5000,
  pauseOnInteraction = true,
  ringColor = "",
}: {
  title?: string
  limit?: number
  layout?: "rings" | "carousel"
  showCoverFrame?: boolean
  autoplay?: boolean
  delayMs?: number
  pauseOnInteraction?: boolean
  ringColor?: string
}) {
  const catalog = useCatalog(16)
  const classic = useIsClassicSkin()
  const [remote, setRemote] = useState<StoryItem[] | null>(null)
  const [viewer, setViewer] = useState<number | null>(null)
  // Seen rings come from a storage snapshot, so closing the viewer updates them
  // without a setState-in-effect.
  const seen = parseSeen(useSyncExternalStore(subscribeSeen, seenSnapshot, () => "[]"))

  useEffect(() => {
    const base = process.env.NEXT_PUBLIC_API_URL ?? ""
    let cancel = false
    fetch(`${base}/api/v1/public/product-stories`, { credentials: "include" })
      .then((res) => (res.ok ? res.json() : null))
      .then((json) => {
        if (cancel) return
        const items: ApiStory[] = Array.isArray(json?.data?.items) ? json.data.items : []
        setRemote(
          items.map((item) => ({
            id: String(item.id),
            title: item.title,
            image: item.media_url || null,
            mediaType: item.media_type === "video" ? ("video" as const) : ("image" as const),
            slides: (Array.isArray(item.slides) ? item.slides : [])
              .filter((slide) => typeof slide?.media_url === "string" && slide.media_url)
              .map((slide) => ({
                url: String(slide.media_url),
                type: (slide.media_type === "video" ? "video" : "image") as "video" | "image",
                duration: typeof slide.duration === "number" ? slide.duration : undefined,
                href: typeof slide.link_url === "string" ? slide.link_url : undefined,
              })),
            href: item.link_url || (item.product_slug ? `/product/${item.product_slug}` : "/shop"),
            productSlug: item.product_slug ?? undefined,
            likes: Number(item.like_count ?? 0),
            commentsCount: Number(item.comment_count ?? 0),
            liked: Boolean(item.liked),
          })),
        )
      })
      .catch(() => {
        if (!cancel) setRemote([])
      })
    return () => {
      cancel = true
    }
  }, [])

  const enrich = useMemo(() => {
    if (!remote?.length) return remote
    return remote.map((story) => {
      const product = catalog.products.find((p) => p.slug === story.productSlug)
      if (!product) return story
      return { ...story, productName: product.name, productPrice: product.price, image: story.image || product.image || null }
    })
  }, [catalog.products, remote])

  const stories = useMemo(() => {
    const rows = enrich ?? []
    return limit > 0 ? rows.slice(0, limit) : rows
  }, [enrich, limit])

  if (!stories.length) return null

  const ringStyle = ringColor ? ({ ["--sc-story-ring" as string]: ringColor } as React.CSSProperties) : undefined

  return (
    <>
      <section className={`sc-stories ${layout === "carousel" ? "sc-stories--carousel" : ""} ${classic ? "" : "sc-stories--plain"}`} aria-label={title || "استوری"} style={ringStyle}>
        {title && layout === "carousel" ? <h2 className="sc-stories__title">{title}</h2> : null}
        <div className="sc-stories__track">
          {stories.map((story, index) => (
            <button
              key={story.id}
              type="button"
              className={`sc-story-ring ${seen.has(story.id) ? "is-seen" : ""}`}
              onClick={() => setViewer(index)}
            >
              <span className="sc-story-ring__ring">
                <span className="sc-story-ring__img">
                  {story.image && story.mediaType === "video" ? (
                    <video src={`${story.image}#t=0.1`} muted playsInline preload="metadata" aria-hidden />
                  ) : story.image ? (
                    <Img src={story.image} alt="" loading="lazy" />
                  ) : (
                    <span>{story.title.slice(0, 1)}</span>
                  )}
                </span>
              </span>
              <span className="sc-story-ring__label">{story.title}</span>
            </button>
          ))}
        </div>
      </section>
      {viewer != null && stories[viewer] ? (
        <StoryViewer
          key={stories[viewer].id}
          story={stories[viewer]}
          position={viewer}
          total={stories.length}
          showCoverFrame={showCoverFrame}
          autoplay={autoplay}
          delay={delayMs}
          pauseOnInteraction={pauseOnInteraction}
          onNext={() => setViewer((i) => (i == null || i + 1 >= stories.length ? i : i + 1))}
          onPrevious={() => setViewer((i) => (i == null || i - 1 < 0 ? i : i - 1))}
          onClose={() => setViewer(null)}
        />
      ) : null}
    </>
  )
}
