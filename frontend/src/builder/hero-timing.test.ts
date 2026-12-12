import { describe, it } from "node:test"
import assert from "node:assert/strict"
import { heroAutoplayDelay } from "../themes/ecommerce-classic/lib/hero-timing"

describe("hero autoplay", () => {
  it("respects user and accessibility settings", () => {
    assert.equal(heroAutoplayDelay(1, false, true, false, 6), null)
    assert.equal(heroAutoplayDelay(2, true, true, false, 6), null)
    assert.equal(heroAutoplayDelay(2, false, false, false, 6), null)
    assert.equal(heroAutoplayDelay(2, false, true, true, 6), null)
  })
  it("bounds the interval and handles invalid numbers", () => {
    assert.equal(heroAutoplayDelay(2, false, true, false, 1), 2000)
    assert.equal(heroAutoplayDelay(2, false, true, false, 40), 30000)
    assert.equal(heroAutoplayDelay(2, false, true, false, Number.NaN), 6000)
  })
})
