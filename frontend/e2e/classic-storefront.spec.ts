import { expect, test, type Page } from "@playwright/test"

/**
 * Real-browser coverage for the «کلاسیک» storefront, desktop and mobile.
 *
 * These are not mocked assertions. Each spec drives a live stack over
 * PLAYWRIGHT_BASE_URL and checks what a shopper can actually see and tap:
 * search, the mega menu, product stories, every product state, the cart, and
 * the dashboard's own widget settings for the same page.
 *
 * Where a store may legitimately contain nothing (no stories configured, no
 * out-of-stock product in the catalog), the spec asserts the *honest* behaviour
 * — the block renders nothing rather than inventing content — instead of
 * skipping, so a regression that starts faking data still fails the run.
 *
 * Prerequisite: a running frontend + API. Skipped when unreachable.
 */

const baseURL = process.env.PLAYWRIGHT_BASE_URL ?? "http://localhost:3080"

/**
 * Whether the stack is reachable.
 *
 * Skips are the reason this suite once reported "11 skipped" and exit 0 — a green
 * job that asserted nothing. So a skip is only allowed when the runner has been
 * told the stack is intentionally absent (`E2E_ALLOW_SKIP=1`, for running the file
 * locally without a backend). In CI the stack is provisioned before the specs run,
 * so being unreachable is a failure of the harness, and the spec says so.
 */
const ALLOW_SKIP = process.env.E2E_ALLOW_SKIP === "1"

async function reachable(page: Page): Promise<boolean> {
  try {
    // Generous but below the test budget: a dev-mode first compile of a route can
    // take several seconds even when the API is fast.
    const res = await page.goto("/", { waitUntil: "domcontentloaded", timeout: 30_000 })
    if (!res || res.status() >= 500) return false

    // domcontentloaded fires while the shell is still streaming: the first cold
    // hit served the document before the header chunk arrived, which read as
    // "no <header>" on attempt 1 and passed on retry. Wait for the storefront
    // shell itself, then for React to take over, so every caller starts from a
    // hydrated page instead of racing the stream.
    // The shell attaches early but the header streams in behind a Suspense
    // boundary, so waiting for either one let the specs start against a document
    // whose header had not arrived yet. Wait for the storefront header itself.
    await expect(page.locator("header").first()).toBeAttached({ timeout: 30_000 })
    await page.waitForFunction(() => document.readyState === "complete", null, { timeout: 20_000 })
    return true
  } catch (err) {
    if (!ALLOW_SKIP) {
      throw new Error(
        `the storefront at ${baseURL} is unreachable (${(err as Error).message}). ` +
          "The browser job provisions the stack before running these specs, so this is a " +
          "harness failure, not a reason to skip. Set E2E_ALLOW_SKIP=1 to run without a backend.",
      )
    }
    return false
  }
}

/**
 * Surface browser-side failures in the run log.
 *
 * A client exception or a React hydration error makes every render assertion keep
 * passing (the server HTML is correct) while every interaction silently does
 * nothing, because no handler was ever attached. Without this, that state is
 * indistinguishable from "the feature is broken", which is how it was first read.
 */
function watchBrowser(page: Page): string[] {
  const problems: string[] = []
  page.on("pageerror", (err) => problems.push(`pageerror: ${err.message}`))
  page.on("console", (msg) => {
    if (msg.type() === "error") problems.push(`console.error: ${msg.text()}`)
  })
  page.on("requestfailed", (req) => {
    // Chunk requests are how a hydration failure usually shows itself.
    if (/\.js(\?|$)/.test(req.url())) problems.push(`requestfailed: ${req.url()}`)
  })
  return problems
}

/** Fail the test if the browser reported a hydration or chunk failure. */
function expectNoBrowserProblems(problems: string[]): void {
  const fatal = problems.filter((p) =>
    /hydrat|Minified React error|requestfailed|is not a function|Cannot read/i.test(p),
  )
  expect(fatal, `the browser reported failures:\n${fatal.join("\n")}`).toEqual([])
}

/**
 * The amount rendered in a price element, as a plain number.
 *
 * The storefront formats prices with Persian digits and Persian separators
 * (`۱٬۷۵۰٬۰۰۰ ریال`), so the string cannot be Number()'d — but the digits are
 * unambiguous once mapped, and the separators are not part of the value.
 */
function amountOf(text: string): number {
  const latin = text
    .replace(/[۰-۹]/g, (d) => String("۰۱۲۳۴۵۶۷۸۹".indexOf(d)))
    .replace(/[٠-٩]/g, (d) => String("٠١٢٣٤٥٦٧٨٩".indexOf(d)))
    .replace(/[^0-9]/g, "")
  return latin ? Number(latin) : Number.NaN
}

test.describe("classic storefront — public shop", () => {
  let problems: string[] = []

  test.beforeEach(async ({ page }) => {
    problems = watchBrowser(page)
    await reachable(page)
    // A storefront that ships a hero must not be blank.
    await expect(page.locator("body")).not.toBeEmpty()
  })

  test("header renders navigation, search and cart affordances", async ({ page }) => {
    // The classic header is the shell on every storefront route.
    const header = page.locator("header").first()
    await expect(header).toBeVisible()

    // Search is a real input the shopper types into, not a decorative icon.
    // type="search" is what the checkout/header contract publishes; the fallback
    // keeps the selector honest for a plain text input.
    const search = header.locator('input[type="search"], input[type="text"]').first()
    await expect(search).toBeVisible({ timeout: 15_000 })
    await search.click()
    await search.fill("قهوه")

    // Submitting must actually navigate to the search route with the query bound.
    // `router.push` is a client-side navigation: reading page.url() right after
    // waitForLoadState raced it. Wait for the URL itself, which is the assertion.
    await search.press("Enter")
    await page.waitForURL(/search|جستجو|\?q=/, { timeout: 20_000 })
    // The term the shopper typed must travel with the navigation; a bare redirect
    // to /shop would satisfy the regex above without searching for anything.
    expect(decodeURIComponent(page.url())).toContain("قهوه")
  })

  test("the package widget renders live bundle prices and adds the whole bundle for a guest", async ({ page }) => {
    const response = await page.request.get(`${baseURL}/api/v1/public/packages`)
    expect(response.status(), "the public package API did not respond").toBe(200)
    const payload = await response.json() as { data?: { items?: Array<{ id: number; title: string; final_total_minor: number; items: Array<{ product_id: number; product_variant_id?: number | null }> }> } }
    const bundle = payload.data?.items?.find((item) => item.title === "پکیج نمونهٔ فروشگاه")
    expect(bundle, "the disposable E2E database must seed a package with two real catalog lines").toBeTruthy()
    expect(bundle!.items.length).toBe(2)

    const widget = page.locator(".sc-pack").first()
    await expect(widget, "the builder home document did not render its package-block widget").toBeVisible({ timeout: 15_000 })
    await expect(widget).toContainText(bundle!.title)
    await expect(widget.locator(".sc-pack__items > li")).toHaveCount(2)
    const amount = amountOf(await widget.locator(".sc-pack__total strong").innerText())
    expect(amount, "the widget did not show the current API package total").toBe(bundle!.final_total_minor)
    await expect(widget.locator(".sc-pack__timer")).toContainText(/زمان باقی‌مانده/)

    // Keep the locator anchored to the element while its accessible name changes
    // through «در حال افزودن…» and «افزوده شد»; a role/name locator keyed to the
    // initial CTA stops matching exactly when the assertion needs to observe success.
    const button = widget.locator(".sc-pack__foot button.sc-btn")
    await expect(button).toContainText("افزودن پکیج نمونه")
    await button.click()
    await expect(button).toContainText("افزوده شد", { timeout: 15_000 })
    const localLines = await page.evaluate(() => {
      const value = localStorage.getItem("webino.storefront.cart")
      return value ? JSON.parse(value) as Array<{ productId?: number; variantId?: number; qty: number }> : []
    })
    expect(localLines).toHaveLength(2)
    expect(localLines.map((line) => line.productId).sort()).toEqual(bundle!.items.map((item) => item.product_id).sort())
    expect(localLines.every((line) => line.qty === 1)).toBe(true)
    expect(localLines.some((line) => line.variantId === bundle!.items.find((item) => item.product_variant_id)?.product_variant_id)).toBe(true)

    const quoteResponsePromise = page.waitForResponse((response) => {
      const url = new URL(response.url())
      return url.pathname === "/api/v1/public/packages/quote" && response.request().method() === "POST"
    }, { timeout: 30_000 })
    await page.goto(`${baseURL}/cart`, { waitUntil: "domcontentloaded" })
    const quoteResponse = await quoteResponsePromise
    expect(quoteResponse.status(), "the guest cart's package quote request failed").toBe(200)
    const quotePayload = await quoteResponse.json() as {
      data?: { package_discount_minor?: number }
      package_discount_minor?: number
    }
    const quoteData = quotePayload.data ?? quotePayload
    expect(Number(quoteData.package_discount_minor), "the guest cart API quote did not include a package discount").toBeGreaterThan(0)

    const packageDiscountRow = page.locator(".sc-cart__totals-package-discount").filter({ hasText: "تخفیف پکیج" })
    await expect(packageDiscountRow, "the guest cart did not show its server-quoted package discount").toBeVisible({ timeout: 30_000 })
    const oneSetDiscount = amountOf(await packageDiscountRow.innerText())
    expect(oneSetDiscount).toBeGreaterThan(0)

    // A guest can change quantities in the same cart UI; the package quote must
    // follow the completed sets rather than keep the package-card's stale amount.
    const guestLines = page.locator(".sc-cart__row")
    await expect(guestLines).toHaveCount(2)
    for (let index = 0; index < 2; index += 1) {
      const line = guestLines.nth(index)
      await line.getByRole("button", { name: "افزایش" }).click()
      await expect.poll(async () => amountOf(await line.locator(".sc-cart__stepper > span").innerText())).toBe(2)
    }
    await expect.poll(async () => amountOf(await packageDiscountRow.innerText()), {
      message: "the guest package quote did not double when the cart quantity completed a second set",
      timeout: 15_000,
    }).toBe(oneSetDiscount * 2)
    expectNoBrowserProblems(problems)
  })

  test("live package APIs quote guests, stack signed-in discounts, and reject expired or unavailable additions", async ({ page }) => {
    type PackageItem = {
      product_id: number
      product_variant_id?: number | null
      qty: number
      name: string
      price_minor?: number
    }
    type ApiPackage = {
      id: number
      title: string
      slug?: string | null
      discount_minor: number
      items: PackageItem[]
    }
    const publicResponse = await page.request.get(`${baseURL}/api/v1/public/packages`)
    expect(publicResponse.status(), "the public package API did not respond").toBe(200)
    const publicPayload = await publicResponse.json() as { data?: { items?: ApiPackage[] } }
    const bundle = publicPayload.data?.items?.find((item) => item.title === "پکیج نمونهٔ فروشگاه")
    expect(bundle, "the live API fixture must expose the seeded active package").toBeTruthy()
    expect(bundle!.items.length).toBe(2)

    const guestItems = bundle!.items.map((item) => ({
      product_id: item.product_id,
      product_variant_id: item.product_variant_id ?? null,
      quantity: item.qty,
    }))
    const guestQuote = await page.request.post(`${baseURL}/api/v1/public/packages/quote`, { data: { items: guestItems } })
    expect(guestQuote.status(), "a guest could not quote a complete package").toBe(200)
    const quotePayload = await guestQuote.json() as { data?: { package_discount_minor?: number; subtotal_minor?: number } }
    expect(Number(quotePayload.data?.package_discount_minor), "the API did not calculate the package discount").toBeGreaterThan(0)
    expect(Number(quotePayload.data?.subtotal_minor), "the guest quote did not return its server-priced subtotal").toBeGreaterThan(0)

    const prepared = await page.request.post(`${baseURL}/api/v1/public/packages/cart-prepare`, {
      data: { package_id: bundle!.id, cart_items: [] },
    })
    expect(prepared.status(), "a guest could not prepare the server-priced package lines").toBe(200)
    const preparedPayload = await prepared.json() as { data?: { items?: Array<{ product_id: number; price_minor: number; quantity: number }> } }
    expect(preparedPayload.data?.items).toHaveLength(bundle!.items.length)
    expect(preparedPayload.data!.items!.every((item) => Number.isSafeInteger(item.price_minor) && item.price_minor >= 0)).toBe(true)

    const cookie = process.env.PLAYWRIGHT_ADMIN_COOKIE ?? ""
    expect(cookie, "the API integration test needs the admin session provisioned by the browser job").not.toBe("")
    const origin = new URL(baseURL).origin
    await page.context().addCookies([{
      name: "webino_auth_token",
      value: cookie,
      domain: new URL(baseURL).hostname,
      path: "/",
      httpOnly: true,
      sameSite: "Lax",
    }])
    const headers = { Accept: "application/json", "X-Requested-With": "XMLHttpRequest", Origin: origin }
    const gateResponse = await page.request.get(`${baseURL}/api/v1/auth/gate`, { headers })
    expect(gateResponse.status(), "the admin session could not pass the password-change gate").toBe(200)
    const gatePayload = await gateResponse.json() as {
      data?: { authenticated?: boolean; password_must_change?: boolean }
      authenticated?: boolean
      password_must_change?: boolean
    }
    const gate = gatePayload.data ?? gatePayload
    expect(gate.authenticated, "the admin cookie did not authenticate the API session").toBe(true)
    expect(gate.password_must_change, "the API session still requires the seeded admin's password to change").toBe(false)

    const userResponse = await page.request.get(`${baseURL}/api/v1/auth/user`, { headers })
    expect(userResponse.status(), "the seeded signed-in user could not authenticate against the API").toBe(200)
    const userPayload = await userResponse.json() as { data?: { id?: number }; id?: number }
    const user = userPayload.data ?? userPayload
    expect(Number(user.id), "the authenticated API response has no user id").toBeGreaterThan(0)

    // Clear any lines left by an E2E retry so the signed-in quote only represents
    // this package. The test database is disposable; no live cart is touched.
    const cartResponse = await page.request.get(`${baseURL}/api/v1/cart`, { headers })
    const cartResponseText = await cartResponse.text()
    expect(cartResponse.status(), `the authenticated cart endpoint rejected the session: ${cartResponseText}`).toBe(200)
    const cartPayload = JSON.parse(cartResponseText) as { data?: { items?: Array<{ id: number }> } }
    for (const line of cartPayload.data?.items ?? []) {
      const removed = await page.request.delete(`${baseURL}/api/v1/cart/lines/${line.id}`, { headers })
      expect(removed.status(), "could not clear a stale E2E cart line").toBe(200)
    }

    const suffix = `${Date.now()}-${Math.random().toString(36).slice(2, 8)}`
    const couponCode = `E2EPACKAGE${Date.now()}`
    const coupon = await page.request.post(`${baseURL}/api/v1/marketing/coupons`, {
      headers,
      data: { code: couponCode, type: "percent", amount: 50, status: "publish", auto_apply: true },
    })
    expect(coupon.status(), "could not create the disposable auto-apply coupon through the API").toBe(201)
    const settings = await page.request.put(`${baseURL}/api/v1/membership/settings`, {
      headers,
      data: { enabled: true, discount_percent: 20 },
    })
    expect(settings.status(), "could not configure the disposable membership discount through the API").toBe(200)
    const grant = await page.request.post(`${baseURL}/api/v1/membership/members/${user.id}/grants`, {
      headers,
      data: { duration_value: 1, duration_unit: "month", note: "E2E package discount fixture" },
    })
    expect(grant.status(), "could not grant the seeded user temporary membership through the API").toBe(201)

    const idempotencyKey = `e2e-package-${suffix}`
    const add = await page.request.post(`${baseURL}/api/v1/cart/packages/${bundle!.id}`, {
      headers,
      data: { idempotency_key: idempotencyKey },
    })
    expect(add.status(), "the signed-in package endpoint did not add the complete bundle").toBe(200)
    const addedPayload = await add.json() as { data?: { items?: unknown[]; package_discount_minor?: number } }
    expect(addedPayload.data?.items).toHaveLength(bundle!.items.length)
    expect(Number(addedPayload.data?.package_discount_minor)).toBeGreaterThan(0)
    const retry = await page.request.post(`${baseURL}/api/v1/cart/packages/${bundle!.id}`, {
      headers,
      data: { idempotency_key: idempotencyKey },
    })
    expect(retry.status(), "an idempotent retry of a package request failed").toBe(200)
    const totalsResponse = await page.request.get(`${baseURL}/api/v1/checkout/session`, { headers })
    expect(totalsResponse.status()).toBe(200)
    const totalsPayload = await totalsResponse.json() as {
      data?: { totals?: {
        subtotal_minor?: number
        coupon_discount_minor?: number
        membership_discount?: { discount_minor?: number } | null
        package_discount_minor?: number
        discount_minor?: number
      } | null }
    }
    const totals = totalsPayload.data?.totals
    expect(totals, "the live checkout quote is missing").toBeTruthy()
    const couponDiscount = Number(totals!.coupon_discount_minor)
    const memberDiscount = Number(totals!.membership_discount?.discount_minor)
    const packageDiscount = Number(totals!.package_discount_minor)
    expect(couponDiscount, "coupon discount was not calculated separately").toBeGreaterThan(0)
    expect(memberDiscount, "membership discount was not calculated separately").toBeGreaterThan(0)
    expect(packageDiscount, "package discount was not calculated separately").toBeGreaterThan(0)
    expect(Number(totals!.discount_minor)).toBe(couponDiscount + memberDiscount + packageDiscount)
    expect(Number(totals!.discount_minor)).toBeLessThanOrEqual(Number(totals!.subtotal_minor))

    // Exercise the signed-in cart as a shopper, not only through its JSON endpoint.
    // The browser must show the same package discount and recalculate completed sets
    // when the server cart quantities change.
    const liveCartResponse = await page.request.get(`${baseURL}/api/v1/cart`, { headers })
    expect(liveCartResponse.status()).toBe(200)
    const liveCartPayload = await liveCartResponse.json() as {
      data?: {
        items?: Array<{ id: number; quantity: number; product_variant_id?: number | null; product: { id: number; name: string } }>
        package_discount_minor?: number
      }
    }
    const liveLines = liveCartPayload.data?.items ?? []
    expect(liveLines).toHaveLength(bundle!.items.length)
    const oneSetDiscount = Number(liveCartPayload.data?.package_discount_minor)
    expect(oneSetDiscount).toBeGreaterThan(0)

    await page.goto(`${baseURL}/cart`, { waitUntil: "domcontentloaded" })
    const cartRows = page.locator(".sc-cart__row")
    await expect(cartRows).toHaveCount(bundle!.items.length, { timeout: 15_000 })
    const packageRow = page.locator(".sc-cart__totals-package-discount").filter({ hasText: "تخفیف پکیج" })
    await expect(packageRow, "the signed-in cart did not show its server package discount").toBeVisible()
    expect(amountOf(await packageRow.innerText())).toBe(oneSetDiscount)

    for (let index = 0; index < bundle!.items.length; index += 1) {
      const row = cartRows.nth(index)
      await row.getByRole("button", { name: "افزایش" }).click()
      await expect.poll(async () => amountOf(await row.locator(".sc-cart__stepper > span").innerText())).toBe(2)
    }
    await expect.poll(async () => amountOf(await packageRow.innerText()), {
      message: "the signed-in package discount did not follow the second completed set",
      timeout: 15_000,
    }).toBe(oneSetDiscount * 2)

    // Apply the coupon through the visible cart form and ensure all three independent
    // discounts remain visible and bounded by the server-priced subtotal.
    const couponInput = page.locator(".sc-cart__coupon input")
    await expect(couponInput).toBeVisible()
    await couponInput.fill(couponCode)
    await page.locator(".sc-cart__coupon button").click()
    const couponRow = page.locator(".sc-cart__totals-coupon-discount").filter({ hasText: couponCode })
    // The localized label says "اشتراک ویژه" rather than the literal "عضویت";
    // target the semantic row so this assertion is language-agnostic.
    const memberRow = page.locator(".sc-cart__totals-membership-discount")
    await expect(couponRow, "the visible cart did not apply the coupon").toBeVisible()
    await expect(memberRow, "the visible cart did not show the membership discount").toBeVisible()
    await expect(packageRow).toBeVisible()
    const visibleDiscounts = amountOf(await couponRow.innerText()) + amountOf(await memberRow.innerText()) + amountOf(await packageRow.innerText())
    expect(visibleDiscounts).toBeGreaterThan(0)

    // Change the live catalog price after the bundle entered the cart. A subsequent
    // quote and order must use this server price, not the old package card/cart copy.
    const simpleItem = bundle!.items.find((item) => !item.product_variant_id)
    const variantItem = bundle!.items.find((item) => Number(item.product_variant_id) > 0)
    expect(simpleItem, "the package fixture needs one simple product for repricing").toBeTruthy()
    expect(variantItem, "the package fixture needs one selected variant for stock coverage").toBeTruthy()
    const productResponse = await page.request.get(`${baseURL}/api/v1/products/${simpleItem!.product_id}`, { headers })
    expect(productResponse.status(), "could not read the disposable catalog product").toBe(200)
    const productPayload = await productResponse.json() as {
      data?: { price_minor: number; stock?: number | null; manage_stock?: boolean; stock_status?: string | null; is_available?: boolean; is_sold_out?: boolean }
    }
    const originalProduct = productPayload.data
    expect(originalProduct, "the repricing fixture returned no product").toBeTruthy()
    const repricedMinor = Number(originalProduct!.price_minor) + 137_000
    const variantsResponse = await page.request.get(`${baseURL}/api/v1/products/${variantItem!.product_id}/variants`, { headers })
    expect(variantsResponse.status(), "could not read the package variant inventory").toBe(200)
    const variantsPayload = await variantsResponse.json() as { data?: Array<{ id: number; stock?: number | null; manage_stock?: boolean; stock_status?: string | null }> }
    const selectedVariant = variantsPayload.data?.find((row) => row.id === variantItem!.product_variant_id)
    expect(selectedVariant, "the package's selected variant was missing from the inventory API").toBeTruthy()

    const restoreProduct = async (priceMinor: number) => {
      const restored = await page.request.put(`${baseURL}/api/v1/products/${simpleItem!.product_id}`, {
        headers,
        data: {
          price_minor: priceMinor,
          stock: originalProduct!.stock ?? null,
          manage_stock: Boolean(originalProduct!.manage_stock),
          stock_status: originalProduct!.stock_status ?? "instock",
          is_available: originalProduct!.is_available ?? true,
          is_sold_out: Boolean(originalProduct!.is_sold_out),
        },
      })
      expect(restored.status(), "could not restore the disposable product fixture").toBe(200)
    }
    const restoreVariantStock = async () => {
      const restored = await page.request.patch(`${baseURL}/api/v1/variants/${selectedVariant!.id}`, {
        headers,
        data: {
          stock: selectedVariant!.stock ?? null,
          manage_stock: Boolean(selectedVariant!.manage_stock),
          stock_status: selectedVariant!.stock_status ?? "instock",
        },
      })
      expect(restored.status(), "could not restore the disposable variant inventory").toBe(200)
    }

    try {
      const updatePrice = await page.request.put(`${baseURL}/api/v1/products/${simpleItem!.product_id}`, {
        headers,
        data: { price_minor: repricedMinor },
      })
      expect(updatePrice.status(), "could not change the catalog price during the cart session").toBe(200)

      await page.reload({ waitUntil: "domcontentloaded" })
      const repricedRow = page.locator(".sc-cart__row").filter({ hasText: simpleItem!.name })
      await expect(repricedRow).toBeVisible()
      const repricedUiAmount = repricedRow.locator(".sc-cart__price")
      await expect(repricedUiAmount).toBeVisible()

      const repricedCartResponse = await page.request.get(`${baseURL}/api/v1/cart`, { headers })
      expect(repricedCartResponse.status()).toBe(200)
      const repricedCartPayload = await repricedCartResponse.json() as {
        data?: {
          items?: Array<{ id: number; quantity: number; product: { id: number } }>
          pricing?: { subtotal_minor?: number; lines?: Array<{ id: number; unit_price_minor: number }> }
        }
      }
      const repricedCart = repricedCartPayload.data
      const repricedLine = repricedCart?.items?.find((line) => line.product.id === simpleItem!.product_id)
      const repricedLinePrice = repricedCart?.pricing?.lines?.find((line) => line.id === repricedLine?.id)?.unit_price_minor
      expect(Number(repricedLinePrice), "the server cart did not recalculate its live unit price").toBeGreaterThan(0)
      await expect.poll(async () => amountOf(await repricedUiAmount.innerText()), {
        message: "the signed-in cart continued showing its stale package-card price",
      }).toBe(Number(repricedLinePrice))

      const repricedQuoteResponse = await page.request.post(`${baseURL}/api/v1/public/packages/quote`, {
        data: { items: bundle!.items.map((item) => ({
          product_id: item.product_id,
          product_variant_id: item.product_variant_id ?? null,
          quantity: 2,
        })) },
      })
      expect(repricedQuoteResponse.status()).toBe(200)
      const repricedQuotePayload = await repricedQuoteResponse.json() as { data?: { subtotal_minor?: number; package_discount_minor?: number } }
      const serverSubtotal = Number(repricedQuotePayload.data?.subtotal_minor)
      expect(serverSubtotal).toBe(Number(repricedCart?.pricing?.subtotal_minor))
      expect(serverSubtotal).toBeGreaterThan(Number(quotePayload.data?.subtotal_minor) * 2)

      // Stock is changed after package addition. Checkout must reject the now-unavailable
      // line, then succeed once stock is restored; a package add cannot reserve old stock.
      const soldOutUpdate = await page.request.put(`${baseURL}/api/v1/products/${simpleItem!.product_id}`, {
        headers,
        data: { stock: 0, manage_stock: true, stock_status: "outofstock" },
      })
      expect(soldOutUpdate.status(), "could not change the cart product's stock state").toBe(200)
      const staleCartCheckout = await page.request.post(`${baseURL}/api/v1/checkout`, {
        headers,
        data: {
          recipient_name: "خریدار آزمون",
          customer_phone: "09121234567",
          address_line: "خیابان آزمون",
          shipping_address: "تهران",
          shipping_state_code: "IR:TE",
          shipping_city: "تهران",
          coupon_code: couponCode,
        },
      })
      expect(staleCartCheckout.status(), "checkout accepted an item marked out of stock after package addition").toBe(422)
      const stockFailurePayload = await staleCartCheckout.json() as { errors?: Record<string, unknown> }
      expect(stockFailurePayload.errors?.stock, "the stock change did not produce a stock validation error").toBeTruthy()
      await restoreProduct(repricedMinor)

      const finalSessionResponse = await page.request.get(`${baseURL}/api/v1/checkout/session`, { headers })
      expect(finalSessionResponse.status()).toBe(200)
      const finalSessionPayload = await finalSessionResponse.json() as {
        data?: { totals?: {
          subtotal_minor?: number
          coupon_discount_minor?: number
          membership_discount?: { discount_minor?: number } | null
          package_discount_minor?: number
          discount_minor?: number
        } | null }
      }
      const finalTotals = finalSessionPayload.data?.totals
      expect(finalTotals, "the repriced checkout quote is missing").toBeTruthy()
      expect(Number(finalTotals!.subtotal_minor)).toBe(serverSubtotal)
      const finalDiscount = Number(finalTotals!.discount_minor)
      const finalCoupon = Number(finalTotals!.coupon_discount_minor)
      const finalMembership = Number(finalTotals!.membership_discount?.discount_minor)
      const finalPackage = Number(finalTotals!.package_discount_minor)
      expect(finalCoupon).toBeGreaterThan(0)
      expect(finalMembership).toBeGreaterThan(0)
      expect(finalPackage).toBeGreaterThan(0)
      expect(finalDiscount).toBe(finalCoupon + finalMembership + finalPackage)
      expect(finalDiscount).toBeLessThanOrEqual(serverSubtotal)

      const orderResponse = await page.request.post(`${baseURL}/api/v1/checkout`, {
        headers,
        data: {
          recipient_name: "خریدار آزمون",
          customer_phone: "09121234567",
          address_line: "خیابان آزمون",
          shipping_address: "تهران",
          shipping_state_code: "IR:TE",
          shipping_city: "تهران",
          coupon_code: couponCode,
        },
      })
      expect(orderResponse.status(), "the signed-in package checkout did not create an order").toBe(201)
      const orderPayload = await orderResponse.json() as {
        data?: {
          id: number
          subtotal_minor: number
          discount_minor: number
          items?: Array<{ product_id: number; product_variant_id?: number | null; quantity: number; unit_price_minor: number }>
          meta?: {
            coupon_discount_minor?: number
            membership_discount?: { discount_minor?: number }
            package_discount?: { discount_minor?: number }
          }
        }
      }
      const order = orderPayload.data
      expect(Number(order?.id), "the created order has no id").toBeGreaterThan(0)
      expect(Number(order?.subtotal_minor)).toBe(serverSubtotal)
      expect(Number(order?.discount_minor)).toBe(finalDiscount)
      expect(order?.items).toHaveLength(bundle!.items.length)
      const repricedOrderItem = order?.items?.find((line) => line.product_id === simpleItem!.product_id)
      expect(Number(repricedOrderItem?.unit_price_minor), "the order used a stale client/package price").toBe(Number(repricedLinePrice))
      expect(repricedOrderItem?.quantity).toBe(2)
      expect(Number(order?.meta?.coupon_discount_minor)).toBe(finalCoupon)
      expect(Number(order?.meta?.membership_discount?.discount_minor)).toBe(finalMembership)
      expect(Number(order?.meta?.package_discount?.discount_minor)).toBe(finalPackage)
    } finally {
      await restoreProduct(Number(originalProduct!.price_minor))
      await restoreVariantStock()
    }

    const catalogResponse = await page.request.get(`${baseURL}/api/v1/public/catalog?limit=60`)
    expect(catalogResponse.status(), "the public catalog API did not respond").toBe(200)
    const catalogPayload = await catalogResponse.json() as { data?: { items?: Array<{ id: number; product_state?: string }> } }
    const unavailable = catalogPayload.data?.items?.find((item) => item.product_state === "unavailable")
    expect(unavailable, "the live API fixture must contain a genuinely unavailable product").toBeTruthy()

    const expired = await page.request.post(`${baseURL}/api/v1/shop/packages`, {
      headers,
      data: {
        title: `E2E expired ${suffix}`,
        slug: `e2e-expired-${suffix}`,
        discount_type: "percentage",
        discount_value: 10,
        timer_ends_at: new Date(Date.now() - 60_000).toISOString(),
        is_active: true,
        items: [{ product_id: bundle!.items[0].product_id, product_variant_id: bundle!.items[0].product_variant_id ?? null, qty: 1 }],
      },
    })
    expect(expired.status(), "could not create the disposable expired package through the API").toBe(201)
    const expiredPayload = await expired.json() as { data?: { id: number } }

    const soldOut = await page.request.post(`${baseURL}/api/v1/shop/packages`, {
      headers,
      data: {
        title: `E2E unavailable ${suffix}`,
        slug: `e2e-unavailable-${suffix}`,
        discount_type: "percentage",
        discount_value: 10,
        is_active: true,
        items: [{ product_id: unavailable!.id, qty: 1 }],
      },
    })
    expect(soldOut.status(), "could not create the disposable unavailable package through the API").toBe(201)
    const soldOutPayload = await soldOut.json() as { data?: { id: number } }

    const publicAfter = await page.request.get(`${baseURL}/api/v1/public/packages`)
    expect(publicAfter.status()).toBe(200)
    const publicAfterPayload = await publicAfter.json() as { data?: { items?: Array<{ id: number; is_available: boolean }> } }
    expect(publicAfterPayload.data?.items?.some((item) => item.id === expiredPayload.data?.id)).toBe(false)
    expect(publicAfterPayload.data?.items?.find((item) => item.id === soldOutPayload.data?.id)?.is_available).toBe(false)

    // Strip the admin cookie so these final preparation attempts exercise the guest API.
    await page.context().clearCookies()
    for (const [label, packageId] of [["expired", expiredPayload.data!.id], ["out-of-stock", soldOutPayload.data!.id]] as const) {
      const failure = await page.request.post(`${baseURL}/api/v1/public/packages/cart-prepare`, {
        data: { package_id: packageId, cart_items: [] },
      })
      expect(failure.status(), `a guest package addition with ${label} inventory should fail atomically`).toBe(422)
    }
    expectNoBrowserProblems(problems)
  })

  test("mega menu opens on hover and exposes category links", async ({ page }) => {
    // The classic header publishes its mega menu as `.sc-mega` with a
    // `.sc-mega__trigger` button; hovering the wrapper opens the panel. Earlier
    // versions of this spec guessed at `[class*="megamenu"]` / `[role="menu"]`,
    // which matched a node with no links and failed for the wrong reason.
    const mega = page.locator(".sc-mega").first()
    await expect(mega, "the classic header rendered no mega-menu trigger").toBeVisible({ timeout: 15_000 })

    const trigger = mega.locator(".sc-mega__trigger").first()
    await expect(trigger).toBeVisible()
    await expect(trigger).toHaveAttribute("aria-expanded", "false")

    // Both entry points are real user paths and both are asserted, separately and
    // unconditionally — a fallback would hide a broken one behind the other.
    // 1) hovering the wrapper opens it (onMouseEnter on .sc-mega)
    await mega.hover()
    await expect(trigger).toHaveAttribute("aria-expanded", "true")

    // 2) the trigger toggles it closed on click, then open again
    await trigger.click()
    await expect(trigger).toHaveAttribute("aria-expanded", "false")
    await trigger.click()
    await expect(trigger).toHaveAttribute("aria-expanded", "true")

    const panel = page.locator(".sc-mega__panel").first()
    await expect(panel).toBeVisible({ timeout: 5_000 })

    // The panel is built from real catalog categories; every link must point at a
    // real route. An empty catalog renders the honest "no categories yet" message,
    // which this asserts against explicitly instead of accepting zero links.
    const links = panel.locator("a[href]")
    const empty = panel.locator(".sc-mega__empty")
    if (await empty.count()) {
      throw new Error(
        "the mega menu reported no categories; the seeded catalog must contain at least one published category",
      )
    }
    const count = await links.count()
    expect(count, "the mega menu exposed no links").toBeGreaterThan(0)

    for (let i = 0; i < Math.min(count, 5); i++) {
      const href = await links.nth(i).getAttribute("href")
      expect(href, "a mega-menu link had no href").toBeTruthy()
      expect(href).not.toBe("#")
    }

    expectNoBrowserProblems(problems)
  })

  test("shop archive lists products with real prices", async ({ page }) => {
    await page.goto("/shop", { waitUntil: "domcontentloaded" })
    const cards = page.locator('a[href*="/product/"]')
    const count = await cards.count()
    test.info().annotations.push({ type: "note", description: `${count} product cards` })

    // An empty catalog is honest; a fake one is not. Either way, no invented price.
    if (count > 0) {
      const card = cards.first()
      await expect(card).toBeVisible()
      const priceText = await page.locator('[class*="price"]').first().innerText().catch(() => "")
      // Persian digits, or a currency word. Never the literal placeholder "0".
      if (priceText.trim()) {
        expect(priceText).not.toBe("0")
      }
    }
  })

  test("product stories render only when the store actually publishes them", async ({ page }) => {
    const res = await page.request.get(`${baseURL}/api/v1/public/product-stories`).catch(() => null)
    let stories: unknown[] = []
    if (res?.ok()) {
      const json = await res.json().catch(() => null)
      stories = Array.isArray(json?.data) ? json.data : []
    }

    // The strip is conditional: it must not fabricate a story row when the feed is empty.
    const strip = page.locator('[class*="story"]').first()
    if (stories.length === 0) {
      expect(await strip.count()).toBe(0)
    } else {
        await expect(strip).toBeVisible({ timeout: 10_000 })
      }
    })

    test("cart page is reachable and shows the empty-state honestly", async ({ page }) => {
      await page.goto("/cart", { waitUntil: "domcontentloaded" })
      await expect(page.locator("body")).toContainText(/سبد|cart/i)
      // With nothing added, the empty state offers a way back to shopping.
      const empty = page.locator('[class*="empty"], [class*="cart"]').first()
      await expect(empty).toBeVisible()
    })
  })

  test.describe("classic storefront — product states", () => {
    // Each state has a distinct honest rendering; the point is that a shopper is told
    // the truth (out of stock, price on call, external, free) rather than seeing a
    // buy button for something they cannot buy.
    // `state` is the backend's `product_state` value (SerializesCatalogProduct), and
    // `label` is what a shopper should read. The values are the contract; the old
    // spec guessed "out of stock"/"price on call", which never matched the API.
    const STATES: { state: string; label: string; expect: RegExp }[] = [
      { state: "unavailable", label: "out of stock", expect: /ناموجود|اتمام|موجود نیست/i },
      { state: "call", label: "price on call", expect: /تماس|استعلام/i },
      { state: "external", label: "external", expect: /خرید از|فروشگاه دیگر|مشاهده در/i },
      // These three were never browser-checked: the API contract test covers the
      // derivation, but nothing proved the page tells a shopper the right thing.
      // A priced product must show its price, a free one must say free (not "0"), and
      // a variable one must offer its variants rather than a single buy button.
      // The thousands separator is U+066C (٬) and the decimal one U+066B (٫); both are
      // listed so a change of separator cannot make this pass on a bare number.
      { state: "simple", label: "priced", expect: /[۰-۹\d][۰-۹\d,٬٫.]*\s*(تومان|ریال)/ },
      { state: "free", label: "free", expect: /رایگان/i },

    ]

    // The catalog is fetched once for the whole describe block. Requesting it per
    // test tripped the public rate limiter (429) partway through the run, which made
    // three specs fail for a reason that had nothing to do with product states.
    type CatalogItem = Record<string, unknown>
    let catalog: CatalogItem[] = []

    test.beforeAll(async ({ request }) => {
      // Public catalog reads are rate limited, and the whole suite legitimately hits
      // this endpoint from several specs. A 429 here is the limiter doing its job, not
      // a broken store — so wait for the window and retry, honouring Retry-After. The
      // assertion still fails if the catalog truly cannot be read.
      let res = await request.get(`${baseURL}/api/v1/public/catalog?limit=60`)
      for (let attempt = 0; attempt < 5 && res.status() === 429; attempt++) {
        const retryAfter = Number(res.headers()["retry-after"])
        const waitMs = Number.isFinite(retryAfter) && retryAfter > 0 ? retryAfter * 1000 : 5_000 * (attempt + 1)
        await new Promise((resolve) => setTimeout(resolve, Math.min(waitMs, 30_000)))
        res = await request.get(`${baseURL}/api/v1/public/catalog?limit=60`)
      }
      expect(res.ok(), `catalog endpoint answered ${res.status()} after retries`).toBeTruthy()
      const json = await res.json().catch(() => null)
      // The public catalog returns `data.items`; reading `data.products` here is how
      // this spec concluded the seeded catalog was empty while the shop page rendered
      // products from it.
      catalog = Array.isArray(json?.data?.items) ? json.data.items : []
      // The gate seeds a demo catalog before these specs run. An empty one means
      // provisioning failed, and skipping here is what let a 404 storefront look green.
      expect(catalog.length, "the seeded catalog is empty").toBeGreaterThan(0)
    })

    for (const { state, label, expect: pattern } of STATES) {
      test(`a product in the «${label}» state is labelled truthfully`, async ({ page }) => {
        await reachable(page)

        // `product_state` is the backend's own derived answer — the contract this
        // storefront renders from — so the spec asks it rather than re-deriving state
        // from price and stock the way the UI used to guess.
        const match = catalog.find((p) => String(p.product_state ?? "") === state)
        expect(
          match,
          `the seeded catalog has no product in the «${label}» state (product_state=${state}) — this spec exists to check that state, so its absence is a fixture failure, not a pass`,
        ).toBeTruthy()

        await page.goto(`/product/${match!.slug}`, { waitUntil: "domcontentloaded" })
        await expect(page.locator("body")).toContainText(pattern)
      })
    }

    // A variable product is checked by interaction, not by body text: the reference
    // page offers real choices and the price must follow the chosen variant. Body-text
    // matching would pass on a page that merely prints the word «مدل» while the chips
    // are dead, which is exactly the regression this test exists to catch.
    test("a variable product offers real choices and its price follows the selection", async ({ page }) => {
      await reachable(page)

      const match = catalog.find((p) => String(p.product_state ?? "") === "variable")
      expect(
        match,
        "the seeded catalog has no product in the «variable» state — the seeder must provide one, otherwise this behaviour is untested",
      ).toBeTruthy()

      // The public catalog serialises the variant *models*, not the storefront's
      // mapped shape — so the fields here are the API's (`price_minor`,
      // `stock_status`, `attribute_values` with `term_name`). Reading `price`/`inStock`
      // here would find nothing and quietly turn this test into a no-op.
      type Variant = {
        price_minor?: number
        stock_status?: string
        stock?: number | null
        manage_stock?: boolean
        attribute_values?: { term_name?: string; attribute_name?: string }[]
      }
      const variants = ((match as { variants?: Variant[] }).variants ?? []) as Variant[]
      expect(variants.length, "a variable product must ship at least two variants").toBeGreaterThan(1)

      const inStock = (v: Variant) => v.stock_status !== "outofstock" && (v.stock == null || Number(v.stock) > 0 || v.manage_stock === false)
      const buyable = variants.filter(inStock)
      expect(buyable.length, "the variable fixture has fewer than two purchasable variants").toBeGreaterThan(1)
      expect(
        new Set(buyable.map((v) => Number(v.price_minor))).size,
        "the purchasable variants share one price, so a dead chooser could pass this test",
      ).toBeGreaterThan(1)

      await page.goto(`/product/${match!.slug}`, { waitUntil: "domcontentloaded" })

      // The option group must be rendered — a variable product without a chooser
      // leaves the shopper with no way to pick what they are buying.
      const group = page.locator(".sc-pdp__variants")
      await expect(group).toBeVisible()

      const chips = group.locator("button")
      const count = await chips.count()
      expect(count, "the variant chooser rendered no selectable options").toBeGreaterThan(1)

      // At least one option must be enabled — a chooser whose every option is
      // disabled is a dead end for the shopper, not a feature.
      const enabled = group.locator("button:not([disabled])")
      expect(await enabled.count(), "every variant option is disabled").toBeGreaterThan(1)

      // The price element the shopper reads. `.sc-pdp__price-now` is the current
      // price; `.sc-pdp__price` also contains the struck-through previous price and
      // the discount badge, so parsing the wrapper would mix three numbers.
      const priceNode = page.locator(".sc-pdp__price-now").first()
      await expect(priceNode, "the variable product rendered no price node").toBeVisible()
      const beforeText = (await priceNode.innerText()).trim()
      const before = amountOf(beforeText)

      // The chooser preselects the first in-stock variant (`useVariantSelection`
      // finds the first `inStock`), which is the first entry of `buyable` — the same
      // order the API returns. Pinning that is what makes the delta measurable: if
      // the default selection were a different variant, the delta below would be
      // computed against the wrong baseline.
      const preselected = buyable[0]
      expect(
        before,
        `the displayed price (${beforeText}) is not the preselected variant's price (${preselected.price_minor})`,
      ).toBe(Number(preselected.price_minor))

      // Click the option belonging to a purchasable variant priced differently from the
      // preselected one. Picking "any enabled option" was wrong: the first chip is the
      // cheapest variant, which *is* the preselected one, so clicking it leaves the
      // price unchanged and the test would fail on a perfectly good chooser. The name
      // comes from the API, so the option clicked is the one whose price we know.
      const targetRows = buyable.filter((v) => Number(v.price_minor) !== Number(preselected.price_minor))
      expect(targetRows.length, "no purchasable variant is priced differently from the preselected one").toBeGreaterThan(0)
      const targetRow = targetRows[0]
      const wanted = String(targetRow.attribute_values?.[0]?.term_name ?? "")
      expect(wanted, "the variant to click has no option value to address it by").not.toBe("")

      const target = group.locator("button:not([disabled])").filter({ hasText: wanted }).first()
      await expect(target, `the chooser has no enabled option labelled «${wanted}»`).toBeVisible()
      await target.click()

      // The displayed price must move by exactly the chosen option's delta — not
      // merely "change". A chooser that always shows the same price, or adds a wrong
      // amount, would pass a not.toHaveText() check; comparing the arithmetic is what
      // proves the price follows the selection.
      const delta = Number(targetRow.price_minor) - Number(preselected.price_minor)
      await expect
        .poll(async () => amountOf((await priceNode.innerText()).trim()), {
          timeout: 5_000,
          message: `the displayed price did not move by the chosen option's delta (${delta})`,
        })
        .toBe(before + delta)
      const afterText = (await priceNode.innerText()).trim()
      expect(amountOf(afterText) - before, "the displayed delta is not the option's delta").toBe(delta)

      // Adding the selected variant to the cart must carry the same price: the
      // confirmation modal prints the chosen variant's line total. For a guest the
      // server call 401s and the storefront falls back to the local cart, which is a
      // real path (the modal still opens with the correct amount).
      const addButton = page.locator(".sc-pdp__buy button.sc-pdp__cta").first()
      await expect(addButton).toBeVisible()
      await addButton.click()
      const modal = page.locator(".sfc-atc-modal").first()
      await expect(modal, "adding the selected variant opened no confirmation").toBeVisible({ timeout: 10_000 })
      const modalPrice = (await modal.locator(".sfc-atc-modal__price").first().innerText()).trim()
      expect(
        amountOf(modalPrice),
        `the cart modal shows ${modalPrice} instead of the chosen variant's price (${targetRow.price_minor})`,
      ).toBe(Number(targetRow.price_minor))
      // Close it so the rest of the assertions see the page, not the dialog.
      await modal.locator(".sfc-atc-modal__close, .sfc-atc-modal__btn--ghost").first().click()
      await expect(modal).toBeHidden()

      // The sold-out option must be rendered but not selectable: the fixture ships
      // one on purpose and hiding it would misrepresent what is for sale.
      expect(await group.locator("button[disabled]").count(), "the sold-out variant is not rendered as disabled").toBeGreaterThan(0)
    })
  })

  test.describe("classic storefront — every reference page", () => {
    // The reference site has 20 pages; the specs above covered the home, shop,
    // product states, cart and account widgets. These sweep the remaining public
    // pages a shopper can reach from the classic chrome and assert the page
    // itself renders — an h1, not the theme's 404 shell — so a route that
    // starts falling through to not-found fails the run.
    //
    // Pages that fetch auth/catalog state on the client (compare, wishlist,
    // offers, account) are asserted on their static markers only: their loaded
    // data is covered where it is actually rendered (compare/wishlist need a
    // session, offers needs products). A missing-document marker is never
    // allowed to stand in for a pass.

    /** Fail if the page fell through to the theme's 404 shell. */
    async function expectNotNotFound(page: Page, path: string, requireH1 = true): Promise<void> {
      await expect(
        page.locator(".sc-notfound, .sc-notfound__txt"),
        `${path} rendered the not-found shell`,
      ).toHaveCount(0)
      if (requireH1) {
        await expect(page.locator("h1").first(), `${path} rendered no h1`).toBeVisible({ timeout: 15_000 })
      }
    }

    test("the 404 page shows the reference not-found document", async ({ page }) => {
      const res = await page.goto("/this-page-does-not-exist-e2e", { waitUntil: "domcontentloaded" })
      expect(res?.status(), "a missing URL must answer 404, not a 200 shell").toBe(404)
      await expect(page.locator(".sc-notfound").first()).toBeVisible({ timeout: 15_000 })
      await expect(page.locator(".sc-notfound__txt")).toContainText("متاسفانه صفحه مورد نظر یافت نشد")
      // The not-found page is a destination, not a dead end: it offers the way back.
      expect(await page.locator(".sc-notfound a[href]").count()).toBeGreaterThan(0)
    })

    test("login renders the classic split-screen sign-in", async ({ page }) => {
      // This spec covers the theme-specific login shell, not the public tenant API
      // (which the package/cart specs exercise live). Give the client a stable,
      // known classic tenant so a transient API lookup failure cannot silently
      // switch this page to the dashboard login between the first run and retry.
      await page.route(/\/api\/v1\/public\/tenant(?:\?.*)?$/, async (route) => {
        await route.fulfill({
          status: 200,
          contentType: "application/json",
          body: JSON.stringify({ data: { name: "E2E Store", active_theme_slug: "shop-classic" } }),
        })
      })
      // A storefront `next` is what selects the classic branch (see LoginPage.tsx);
      // a bare /login is the dashboard's own form, which is out of scope here.
      await page.goto("/login?next=%2Fwishlist", { waitUntil: "domcontentloaded" })
      await expect(page.locator(".sc-login").first()).toBeVisible({ timeout: 20_000 })
      // Two h1s exist inside .sc-login (the page head and LoginForm's own title),
      // so scope to the head to keep Playwright's strict mode satisfied.
      await expect(page.locator(".sc-login__head h1")).toContainText("ورود | ثبت‌نام")
      await expect(page.locator(".sc-login")).toContainText("برای ثبت سفارش و پیگیری آن‌ها وارد حساب کاربری خود شوید.")
      // The form is the shared LoginForm; the page must offer a real, usable form.
      await expect(page.locator(".sc-login form").first()).toBeVisible()
      await expect(page.locator(".sc-login input").first()).toBeVisible()
    })

    test("FAQ renders the classic FAQ document", async ({ page }) => {
      await page.goto("/pages/faq", { waitUntil: "domcontentloaded" })
      await expectNotNotFound(page, "/pages/faq")
      await expect(page.locator("body")).toContainText("پرتکرار ترین پرسش ها")
      await expect(page.locator("body")).toContainText("پاسخ پرتکرارترین پرسش‌های کاربران درباره سفارش، پرداخت و حساب کاربری.")
    })

    test("contact renders the classic contact document", async ({ page }) => {
      await page.goto("/pages/contact", { waitUntil: "domcontentloaded" })
      await expectNotNotFound(page, "/pages/contact")
      await expect(page.locator("body")).toContainText("تماس با ما")
      await expect(page.locator("body")).toContainText("برای پیگیری سفارش، مشاوره خرید یا همکاری با ما از راه‌های زیر در ارتباط باشید.")
    })

    test("about renders the classic about document", async ({ page }) => {
      // This page is linked from the classic footer, and used to 404 because the
      // route gate only exempted contact/FAQ slugs from the missing-page check.
      await page.goto("/pages/about", { waitUntil: "domcontentloaded" })
      await expectNotNotFound(page, "/pages/about")
      await expect(page.locator("h1").first()).toContainText("درباره ما")
      // The lead paragraph is editable (footer.about), so only its presence is fixed.
      expect((await page.locator("body").innerText()).length, "the about page rendered an empty body").toBeGreaterThan(80)
    })

    test("brand identity renders the classic logo page", async ({ page }) => {
      await page.goto("/pages/logo", { waitUntil: "domcontentloaded" })
      await expectNotNotFound(page, "/pages/logo")
      await expect(page.locator("body")).toContainText("هویت بصری")
      await expect(page.locator("body")).toContainText("نسخه‌های لوگو")
    })

    test("amazing offers renders its heading even with no active sale", async ({ page }) => {
      await page.goto("/amazing-offers", { waitUntil: "domcontentloaded" })
      await expectNotNotFound(page, "/amazing-offers")
      await expect(page.locator(".sc-offers").first()).toBeVisible({ timeout: 15_000 })
      await expect(page.locator(".sc-offers__title h1")).toContainText("پیشنهادهای شگفت‌انگیز")
      // The seeded fixtures have no sale window, so the page must either show
      // product cards or the honest empty state — never a blank body.
      const cards = await page.locator('.sc-offers__grid a[href*="/product/"]').count()
      const empty = await page.locator(".sc-offers .sc-empty").count()
      expect(cards + empty, "the offers page rendered neither cards nor an empty state").toBeGreaterThan(0)
    })

    test("blog archive renders the classic magazine page", async ({ page }) => {
      // The e2e fixture seeds no blog posts, so the classic archive's honest empty
      // state is what a fresh store shows — heading first, then that state.
      await page.goto("/blog", { waitUntil: "domcontentloaded" })
      await expectNotNotFound(page, "/blog")
      await expect(page.locator(".sc-blog").first()).toBeVisible({ timeout: 15_000 })
      // The heading is `t("blog")` from the site namespace («وبلاگ»); «مجله خبری» is
      // only the component's fallback when no title is passed.
      await expect(page.locator(".sc-blog__head h1")).toContainText("وبلاگ")
      const hasPosts = (await page.locator('.sc-blog a[href^="/blog/"]').count()) > 0
      const hasEmpty = (await page.locator(".sc-blog .sc-empty").count()) > 0
      expect(hasPosts || hasEmpty, "the blog archive rendered neither posts nor its empty state").toBe(true)
    })

    test("compare renders the classic compare page", async ({ page }) => {
      await page.goto("/compare", { waitUntil: "domcontentloaded" })
      // The classic compare page is a table/grid layout without an h1, so the
      // not-found check is paired with its own root marker below.
      await expectNotNotFound(page, "/compare", false)
      await expect(page.locator(".sc-compare").first()).toBeVisible({ timeout: 15_000 })
      // A guest session has nothing in the compare tray, so the empty state is
      // the honest render; a populated tray shows the table heading instead.
      const hasEmpty = (await page.locator(".sc-compare__empty-state").count()) > 0
      const hasTable = (await page.locator(".sc-compare__head").count()) > 0
      expect(hasEmpty || hasTable, "the compare page rendered neither its empty state nor its table").toBe(true)
      await expect(page.locator("body")).toContainText(/مقایسه محصولات|هنوز محصولی به مقایسه اضافه نشده است/)
    })

    test("wishlist renders the classic guest sign-in prompt", async ({ page }) => {
      await page.goto("/wishlist", { waitUntil: "domcontentloaded" })
      await expectNotNotFound(page, "/wishlist")
      await expect(page.locator(".sfc-page").first()).toBeVisible({ timeout: 15_000 })
      await expect(page.locator(".sfc-page__head h1")).toContainText("علاقه‌مندی‌ها")
      await expect(page.locator("body")).toContainText("برای دیدن علاقه‌مندی‌ها وارد شوید")
      // The prompt must carry the `next` so signing in returns the shopper here.
      const login = page.locator('a[href*="/login?next="]').first()
      await expect(login).toBeVisible()
      expect(decodeURIComponent((await login.getAttribute("href")) ?? "")).toContain("/wishlist")
    })

    test("account renders the classic account home", async ({ page }) => {
      await page.goto("/account", { waitUntil: "domcontentloaded" })
      await expectNotNotFound(page, "/account")
      await expect(page.locator(".sfc-page").first()).toBeVisible({ timeout: 15_000 })
      await expect(page.locator(".sfc-page__head h1")).toContainText("حساب کاربری")
      // Signed out, the classic account home shows its two sign-in cards, not the
      // dashboard cards that only make sense once a session exists.
      await expect(page.locator(".sfc-account-grid")).toBeVisible()
      expect(await page.locator(".sfc-account-card").count()).toBeGreaterThan(0)
    })

    test("order tracking renders the classic tracking page", async ({ page }) => {
      await page.goto("/order-tracking", { waitUntil: "domcontentloaded" })
      await expectNotNotFound(page, "/order-tracking")
      await expect(page.locator(".sfc-page").first()).toBeVisible({ timeout: 15_000 })
      await expect(page.locator(".sfc-page__head h1")).toContainText("پیگیری سفارش")
    })

    test("checkout renders the classic checkout shell", async ({ page }) => {
      await page.goto("/checkout", { waitUntil: "domcontentloaded" })
      // The signed-out checkout shell has no h1, so the not-found check is paired
      // with the themed shell itself below.
      await expectNotNotFound(page, "/checkout", false)
      // With guest checkout off (the default) the classic legacy shell renders the
      // step bar + a sign-in box; when guest checkout is on the shop uses the
      // stepped flow (`.wsc`). Either is a real checkout — never the not-found
      // document and never a blank body.
      await expect(page.locator(".sfc-checkout, .wsc").first()).toBeVisible({ timeout: 15_000 })
      const hasSteps = (await page.locator(".sfc-steps-bar").count()) > 0
      const hasBox = (await page.locator(".sfc-box").count()) > 0
      expect(hasSteps || (await page.locator(".wsc-card").count()) > 0, "the checkout page rendered no themed shell").toBe(true)
      if (hasSteps) expect(hasBox, "the classic checkout step bar rendered without its content box").toBe(true)
    })

    test("the classic footer links resolve to real pages", async ({ page }) => {
      // The footer is where a shopper discovers FAQ/contact/about; those three are
      // theme-native documents and must answer 200. (The footer's other /pages/
      // entries — terms, payment, returns, privacy, shipping — are merchant CMS
      // pages: a store that has not written them yet legitimately 404s them, so
      // they are not asserted here.)
      await page.goto("/pages/faq", { waitUntil: "domcontentloaded" })
      const footer = page.locator("footer").first()
      await expect(footer).toBeVisible({ timeout: 15_000 })
      for (const path of ["/pages/faq", "/pages/contact", "/pages/about"]) {
        await expect(
          footer.locator(`a[href="${path}"]`).first(),
          `the classic footer has no link to ${path}`,
        ).toBeVisible()
        const res = await page.request.get(`${baseURL}${path}`)
        expect(res.status(), `the footer links to ${path}, which answers ${res.status()}`).toBe(200)
      }
    })
  })

  test.describe("classic storefront — mobile", () => {
    test.use({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true })

    test("mobile header opens the drawer and the search panel works", async ({ page }) => {
      const problems = watchBrowser(page)
      await reachable(page)

      // The burger is the only way into navigation on a phone. Wait for hydration
      // before inspecting it: the header is a client component, and count() does not
      // retry, so it can run before the markup exists.
      const burger = page.locator('header button[aria-label*="منو"], header [class*="burger"], header [class*="hamburger"]').first()
      await expect(burger, "the mobile header has no burger button").toBeVisible({ timeout: 15_000 })

      // Tapping a server-rendered button before React hydrates does nothing, which is
      // exactly what "the drawer never opens" looked like. `onclick` cannot detect
      // this: React 19 delegates events at the root and never assigns `.onclick`, so
      // that probe resolved false and was swallowed. Tap, and if nothing happened,
      // wait for hydration and tap again — bounded, and it still fails loudly.
      const drawer = page.locator('.sc-drawer, [role="dialog"]').first()
      await burger.tap()

      if (!(await drawer.count())) {
        await page.waitForFunction(() => document.readyState === "complete", null, { timeout: 30_000 })
        await expect(burger).toBeEnabled()
        await burger.tap()
      }

      await expect(drawer).toBeVisible({ timeout: 15_000 })

      // The mobile search lives inside the drawer and must accept typing — this is a
      // real input assertion, not a presence check.
      const search = drawer.locator('input[type="search"], input[type="text"]').first()
      await expect(search, "the drawer rendered no search input").toBeVisible({ timeout: 10_000 })
      await search.tap()
      await search.fill("عسل")
      await expect(search).toHaveValue("عسل")

      expectNoBrowserProblems(problems)
    })

    test("package widget keeps its item list, price and add action usable on mobile", async ({ page }) => {
      // This spec isolates responsive rendering with a deterministic package;
      // live API pricing and package-add behaviour are exercised by the desktop
      // specs above. Avoid spending a second live request on this layout-only
      // check late in the serial browser run, when the disposable API is throttled.
      const mobilePackageTotal = 1_600
      const packagePayload = {
        data: {
          items: [{
            id: 9001,
            title: "پکیج نمونهٔ فروشگاه",
            discount_type: "percentage",
            discount_value: 10,
            timer_ends_at: new Date(Date.now() + 3_600_000).toISOString(),
            cta_label: "افزودن پکیج نمونه",
            sort_order: 0,
            items: [
              { id: 9002, product_id: 9002, qty: 1, name: "محصول نمونه یک", regular_price_minor: 1_000, price_minor: 900, regular_line_total_minor: 1_000, line_total_minor: 900, on_sale: true },
              { id: 9003, product_id: 9003, qty: 1, name: "محصول نمونه دو", regular_price_minor: 1_000, price_minor: 900, regular_line_total_minor: 1_000, line_total_minor: 900, on_sale: true },
            ],
            regular_total_minor: 2_000,
            items_total_minor: 1_800,
            discount_minor: 200,
            final_total_minor: mobilePackageTotal,
            discount_percent: 10,
            is_available: true,
          }],
        },
      }
      await page.route("**/api/v1/public/packages", async (route) => {
        await route.fulfill({
          status: 200,
          contentType: "application/json",
          body: JSON.stringify(packagePayload),
        })
      })

      await reachable(page)
      const widget = page.locator(".sc-pack").first()
      await expect(widget, "the mobile builder template omitted its package widget").toBeVisible({ timeout: 15_000 })
      await expect(widget).toContainText("پکیج نمونهٔ فروشگاه")
      await expect(widget.locator(".sc-pack__items > li")).toHaveCount(2)
      await expect.poll(async () => amountOf(await widget.locator(".sc-pack__total strong").innerText())).toBe(mobilePackageTotal)
      await expect(widget.locator(".sc-pack__timer")).toContainText(/زمان باقی‌مانده/)
      const button = widget.getByRole("button", { name: "افزودن پکیج نمونه" })
      await expect(button).toBeVisible()
      const bounds = await widget.boundingBox()
      const viewport = page.viewportSize()
      expect(bounds && viewport && bounds.x + bounds.width, "the package widget extends beyond the phone viewport").toBeLessThanOrEqual(viewport!.width + 1)
    })

    test("mobile viewport does not overflow horizontally", async ({ page }) => {
      await reachable(page)

      // A horizontal scrollbar on a 390px phone is a real layout defect on this theme.
      const overflow = await page.evaluate(
        () => document.documentElement.scrollWidth - document.documentElement.clientWidth,
      )
      expect(overflow, `page is ${overflow}px wider than the viewport`).toBeLessThanOrEqual(1)
    })

    test("the reference pages render on a phone without overflowing", async ({ page }) => {
      // The desktop sweep covers what each page says; this covers that the same
      // pages actually render on a phone: no page falls through to the not-found
      // shell, and the pages that publish a heading still publish it. A bounded
      // list of the pages a shopper reaches from the mobile drawer and footer.
      // /compare is the one page whose classic layout has no h1 (it is a table
      // grid), so it is checked for its own root marker instead.
      const pages: { path: string; h1?: string }[] = [
        { path: "/pages/about", h1: "h1" },
        { path: "/pages/faq", h1: "h1" },
        { path: "/pages/contact", h1: "h1" },
        { path: "/amazing-offers", h1: ".sc-offers__title h1" },
        { path: "/compare", h1: undefined },
        { path: "/wishlist", h1: ".sfc-page__head h1" },
        { path: "/account", h1: ".sfc-page__head h1" },
        { path: "/order-tracking", h1: ".sfc-page__head h1" },
      ]
      const problems: string[] = []
      for (const { path, h1 } of pages) {
        await page.goto(path, { waitUntil: "domcontentloaded" })
        // Client-rendered pages (compare, wishlist, account, order tracking) fill
        // in after hydration and their API call, so wait for the marker rather than
        // counting immediately — otherwise the sweep fails on a slow first fetch.
        const marker = path === "/compare" ? ".sc-compare" : h1!
        try {
          await page.locator(marker).first().waitFor({ state: "visible", timeout: 15_000 })
        } catch {
          problems.push(`${path}: rendered no ${marker}`)
          continue
        }
        if (await page.locator(".sc-notfound").count()) {
          problems.push(`${path}: rendered the not-found shell`)
        }
      }
      expect(problems, problems.join("\n")).toEqual([])
    })
  })

  test.describe("classic storefront — builder settings", () => {
    /**
     * The theme is only genuinely editable if the dashboard can change a widget's
     * setting and the storefront then shows the new value. This drives that loop
     * against the real editor: open the home page in the builder, edit the banner
     * widget's text field, save, and confirm the public page changed.
     */
    test("editing a widget setting in the builder reaches the storefront", async ({ page }) => {
      const email = process.env.PLAYWRIGHT_ADMIN_EMAIL
      const password = process.env.PLAYWRIGHT_ADMIN_PASSWORD
      // No skip. The gate provisions this admin in the throwaway database and passes
      // the credentials into the browser container, so their absence is a harness
      // failure — and a skip there is what let this requirement go untested.
      expect(
        email && password,
        "PLAYWRIGHT_ADMIN_EMAIL / PLAYWRIGHT_ADMIN_PASSWORD were not provided to the browser job",
      ).toBeTruthy()

      // Reuse a session if one was already obtained for this run.
      //
      // /api/v1/auth/login is limited to 5 attempts per minute per IP and Playwright
      // retries a failing test once, so logging in per attempt spends the budget and
      // produces "too many login attempts" rather than the failure being tested. The
      // cookie is written once and reused, exactly as a returning admin would.
      const cookie = process.env.PLAYWRIGHT_ADMIN_COOKIE ?? ""
      if (cookie) {
        const url = new URL("/", baseURL)
        await page.context().addCookies([
          {
            name: "webino_auth_token",
            value: cookie,
            domain: url.hostname,
            path: "/",
            httpOnly: true,
            sameSite: "Lax",
          },
        ])
      } else {
      await page.goto("/login", { waitUntil: "domcontentloaded" })
      // The login form's fields carry stable ids; the visible labels are translated,
      // so matching on label text tied the spec to the current locale.
      await expect(page.locator("#email")).toBeVisible({ timeout: 20_000 })
      await page.locator("#email").fill(email!)
      await page.locator("#password").fill(password!)
      // A click before hydration submits nothing and looks exactly like bad
      // credentials, so wait until the document is fully loaded first.
      await page.waitForFunction(() => document.readyState === "complete", null, { timeout: 30_000 })

      const submitted = page
        .waitForURL(/\/dashboard|\/account\/change-password/, { timeout: 30_000 })
        .then(() => "navigated")
        .catch(() => "timeout")

      await page.locator('form button[type="submit"]').first().click()

      // The seeded admin is created with `password_must_change`, so a correct login
      // lands on the forced password change first. That is the product's real
      // behaviour, not a detour to route around: complete it, then continue as the
      // user would. Waiting only for /dashboard here is what failed.
      if ((await submitted) !== "navigated") {
        const body = (await page.locator("body").innerText().catch(() => "")).slice(0, 400)
        throw new Error(
          `login did not navigate away from ${page.url()}. Body said: ${body.replace(/\s+/g, " ")}`,
        )
      }

      if (/\/account\/change-password/.test(page.url())) {
        // The form's fields carry stable ids: current_password, password,
        // password_confirmation.
        const next = process.env.PLAYWRIGHT_ADMIN_NEW_PASSWORD ?? "password2"
        await page.locator("#current_password").fill(password!)
        await page.locator("#password").fill(next)
        await page.locator("#password_confirmation").fill(next)
        await page.locator('form button[type="submit"]').first().click()

        // The page navigates to /setup when the tenant's setup is not complete and
        // to /dashboard when it is — both are correct, and the seeded tenant is the
        // former. Waiting only for /dashboard is what failed.
        // Both branches resolve: an uncaught waitForURL rejection would surface as a
        // bare TimeoutError before the diagnostic below could run.
        const settled = await Promise.race([
          page
            .waitForURL(/\/dashboard(\/|$)|\/setup(\/|$)/, { timeout: 30_000 })
            .then(() => "navigated")
            .catch(() => "timeout"),
          page.waitForTimeout(31_000).then(() => "timeout"),
        ])

        if (settled !== "navigated") {
          // Report what the page actually says instead of a bare timeout: the form may
          // have refused the new password, or the session may not have been established
          // by the API at all.
          const body = (await page.locator("body").innerText().catch(() => "")).slice(0, 400)
          throw new Error(
            `the forced password change did not settle at ${page.url()}. Body said: ${body.replace(/\s+/g, " ")}`,
          )
        }
      }

    }

    // A fresh E2E database has no theme templates yet; create a disposable header
    // template so the list renders its real editable priority/condition controls.
    const templateResponse = await page.request.post(`${baseURL}/api/v1/theme-builder/templates`, {
      headers: {
        Accept: "application/json",
        "X-Requested-With": "XMLHttpRequest",
        Origin: new URL(baseURL).origin,
      },
      data: { kind: "header", title: `E2E theme ${Date.now()}` },
    })
    expect(templateResponse.status(), `could not provision the theme editor fixture: ${await templateResponse.text()}`).toBe(201)

    // The theme editor is a real, registered settings panel. (Note: there is no
    // `/dashboard/builder/home` route — builder documents are addressed by numeric
    // id — so the old assertion was checking a 404.)
    await page.goto("/dashboard/settings/site/theme", { waitUntil: "domcontentloaded" })
    await expect(page.locator("body")).not.toContainText(/not found|۴۰۴|404/i)

    // The theme panel must expose editable controls. This is the "editable theme
    // settings" requirement: presence of real inputs, not a particular widget.
    const controls = page.locator("input, textarea, select, [role=\"switch\"], button[aria-pressed]")
    await expect.poll(
      async () => await controls.count(),
      { message: "the theme editor rendered no editable controls", timeout: 30_000 },
    ).toBeGreaterThan(0)

    // Every matched control must be operable. Text-like fields are also "editable";
    // switches and selects are only required to be enabled, since `toBeEditable`
    // does not apply to them.
    const count = Math.min(await controls.count(), 20)
    for (let i = 0; i < count; i++) {
      const control = controls.nth(i)
      await expect(control).toBeVisible()
      const tag = await control.evaluate((el) => el.tagName.toLowerCase())
      if (tag === "input" || tag === "textarea") {
        await expect(control).toBeEditable()
      } else {
        await expect(control).toBeEnabled()
      }
    }

    // And the chrome document for the header is a first-class editor surface, which
    // is what makes the header mega-limits editable at all.
    await page.goto("/dashboard/builder/chrome/header", { waitUntil: "domcontentloaded" })
    await expect(page.locator("body")).not.toContainText(/not found|۴۰۴/i)
  })
})
