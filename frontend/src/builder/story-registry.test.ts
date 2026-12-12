import { describe, it } from "node:test"
import assert from "node:assert/strict"
import { COMMERCE_WIDGETS } from "./registry-commerce"
import { POETRY_WIDGETS } from "./registry-poetry"
import { importPayload } from "./ops"
import { storyFrames } from "../themes/ecommerce-classic/lib/story-frames"

describe("story-strip compatibility", () => {
  it("registers one definition and keeps the existing Dashboard defaults", () => {
    const matches = [...COMMERCE_WIDGETS, ...POETRY_WIDGETS].filter((item) => item.type === "story-strip")
    assert.equal(matches.length, 1)
    const props = matches[0].create().props
    assert.equal(props.title, "هایلایت‌ها")
    assert.equal(props.variant, "")
    assert.equal(props.layout, "rings")
    assert.equal(props.showCoverFrame, true)
    const fields = matches[0].fields.map((field) => field.key)
    for (const key of ["title", "limit", "variant", "layout", "tone", "showCoverFrame"]) assert.ok(fields.includes(key))
    assert.equal(matches[0].fields.find((field) => field.key === "tone")?.panel, "design")
    assert.equal(matches[0].fields.find((field) => field.key === "layout")?.panel, "design")
    assert.equal(matches[0].fields.find((field) => field.key === "limit")?.panel, "settings")
  })
  it("keeps the cover thumbnail while allowing video slides to play without it", () => {
    const story = { image: "/cover.webp", slides: [{ url: "/video.mp4", type: "video" as const }] }
    assert.deepEqual(storyFrames(story).map((frame) => frame.url), ["/cover.webp", "/video.mp4"])
    assert.deepEqual(storyFrames(story, false).map((frame) => frame.url), ["/video.mp4"])
    assert.deepEqual(storyFrames({ image: "/cover.webp" }, false).map((frame) => frame.url), ["/cover.webp"])
  })
  it("preserves existing story settings while importing legacy documents", () => {
    const props = { title: "Example", limit: 3, variant: "poetry", layout: "carousel", tone: "glass", showCoverFrame: false }
    const imported = importPayload(JSON.stringify({ version: 1, sections: [{ id: "s", columns: [{ id: "c", span: 12, widgets: [{ id: "w", type: "story-strip", props }] }] }] }))
    assert.deepEqual(imported?.sections[0].columns[0].widgets[0].props, props)
  })
})
