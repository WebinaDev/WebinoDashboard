export type StorySlide = { url: string; type: "image" | "video"; duration?: number; href?: string }

export function storyFrames(
  story: { image: string | null; mediaType?: "image" | "video"; slides?: StorySlide[] },
  showCoverFrame = true,
): StorySlide[] {
  const slides = story.slides ?? []
  const showCover = showCoverFrame || slides.length === 0
  const cover: StorySlide[] = showCover && story.image
    ? [{ url: story.image, type: story.mediaType === "video" ? "video" : "image" }]
    : []
  return [...cover, ...slides]
}
