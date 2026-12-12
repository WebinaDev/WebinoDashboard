import { test } from "node:test"
import assert from "node:assert/strict"

import { mapApiProduct, resolveProductState, type ShopProduct } from "./catalog.ts"

/**
 * Product-state contract: simple / variable / external / unavailable /
 * call-for-price / free must come from real backend data.
 *
 * The backend derives the state (`product_state`) and the storefront must never
 * invent one. The bug this locks down: the UI inferred "call for price" from
 * `price <= 0`, so a genuinely free product was displayed as «تماس بگیرید», and
 * a withheld price rendered as «رایگان!».
 */

function base(overrides: Partial<ShopProduct> = {}): ShopProduct {
  return {
    id: 1,
    slug: "p",
    name: "محصول",
    price: 1000,
    inStock: true,
    variants: [],
    ...overrides,
  } as ShopProduct
}

test("the state reported by the API is authoritative", () => {
  for (const state of ["simple", "variable", "external", "unavailable", "call", "free"] as const) {
    assert.equal(resolveProductState(base({ productType: state })), state)
  }
})

test("the API state wins over a contradictory price", () => {
  // Price withheld (0) but the merchant asked for calls — must stay «call».
  assert.equal(resolveProductState(base({ productType: "call", price: 0 })), "call")
  // A real zero price is free, not a call.
  assert.equal(resolveProductState(base({ productType: "free", price: 0 })), "free")
  // Free with a stray price still reads as the API said.
  assert.equal(resolveProductState(base({ productType: "free", price: 500 })), "free")
})

test("mapApiProduct reads `product_state` from the public catalog payload", () => {
  const cases: [string, string][] = [
    ["simple", "simple"],
    ["variable", "variable"],
    ["external", "external"],
    ["unavailable", "unavailable"],
    ["call", "call"],
    ["free", "free"],
  ]
  for (const [wire, expected] of cases) {
    const product = mapApiProduct(
      {
        id: 7,
        slug: "x",
        name: "X",
        price_minor: 100000,
        is_available: true,
        product_state: wire,
        variants: [],
      },
      0,
      "IRT",
    )
    assert.ok(product, `payload with product_state=${wire} must map`)
    assert.equal(product!.productType, expected)
    assert.equal(resolveProductState(product!), expected)
  }
})

test("a locked price is never resolved as free", () => {
  const mapped = mapApiProduct(
    {
      id: 8,
      slug: "locked",
      name: "Locked",
      price_minor: 0,
      is_available: true,
      product_state: "call",
      variants: [],
    },
    0,
    "IRT",
  )!
  assert.equal(resolveProductState(mapped), "call")
})

test("legacy payloads without a state fall back without inventing `free`", () => {
  // No state, no price: unknown → ask. The old code claimed «free» or «simple».
  const unknown = mapApiProduct({ id: 9, slug: "u", name: "U", price_minor: 0, is_available: true }, 0, "IRT")!
  assert.equal(resolveProductState(unknown), "call")

  // No state but a real price: a plain priced product.
  const priced = mapApiProduct({ id: 10, slug: "v", name: "V", price_minor: 250000, is_available: true }, 0, "IRT")!
  assert.equal(resolveProductState(priced), "simple")

  // No state and out of stock: unavailable, never purchasable.
  const gone = mapApiProduct({ id: 11, slug: "w", name: "W", price_minor: 250000, is_available: false }, 0, "IRT")!
  assert.equal(resolveProductState(gone), "unavailable")
})
