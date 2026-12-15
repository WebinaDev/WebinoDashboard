import { describe, it } from "node:test"
import assert from "node:assert/strict"

import { COMMERCE_WIDGETS } from "./registry-commerce"

describe("storefront package widgets", () => {
  it("uses merchant package records rather than product grouping or local discount fields", () => {
    const block = COMMERCE_WIDGETS.find((widget) => widget.type === "package-block")
    const side = COMMERCE_WIDGETS.find((widget) => widget.type === "package-side")
    assert.ok(block)
    assert.ok(side)
    assert.deepEqual(block.fields.map((field) => field.key), ["title", "text", "href", "limit"])
    assert.deepEqual(side.fields.map((field) => field.key), ["title", "packageSlug", "limit"])
    assert.equal(block.create().props.limit, 3)
    assert.equal(side.create().props.packageSlug, "")
    assert.equal(side.create().props.discount, undefined)
  })
})
