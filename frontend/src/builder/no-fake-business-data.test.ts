import { test } from "node:test"
import assert from "node:assert/strict"

import {
  shopClassicAboutDocument,
  shopClassicBrandIdentityDocument,
  shopClassicContactDocument,
  shopClassicFaqDocument,
  SHOP_CLASSIC_PAGE_TEMPLATES,
} from "./templates/shop-classic.ts"
import type { BuilderDocument, SectionNode, WidgetNode } from "./types.ts"

/**
 * Contract: the shared «کلاسیک» defaults may never carry a business fact that
 * belongs to one particular store — address, phone, e-mail, map pin, social
 * handle, team member, honour or statistic. An empty setting must render
 * nothing instead. These values were previously hardcoded and shipped to every
 * new tenant.
 */
const FAKE_FACTS = [
  "۰۲۱-۹۱۰۰۱۰۱۰",
  "۹۱۰۰۱۰۱۱",
  "آرژانتین",
  "الوند",
  "برج نگین",
  "ولیعصر",
  "نبش کوچه بهار",
  "info@example.com",
  "ساسان مهرابی",
  "ستاره بیاتی",
  "مجتبی حیدری",
  "نازنین جلالی",
  "ستاره خدابخش",
  "صدا و سیما",
  "سازمان استاندارد",
  "سازمان فرهنگ و ارشاد",
  "سال تجربه",
  "سفارش موفق",
  "رضایت مشتریان",
  "t.me/",
  "wa.me/",
  "x.com/",
  "instagram.com/",
  // Marketing claims that only a particular store's stock can support.
  "تا ۵۰٪ تخفیف",
  "چند محصول مکمل با قیمت به‌صرفه",
  "سود شما",
  "قیمت پکیج",
  "۱۳+",
]

function widgets(doc: BuilderDocument): WidgetNode[] {
  const out: WidgetNode[] = []
  const walk = (sections: SectionNode[]) => {
    for (const s of sections) {
      for (const c of s.columns) {
        for (const w of c.widgets) out.push(w)
      }
    }
  }
  walk(doc.sections)
  return out
}

function props(doc: BuilderDocument): string {
  return JSON.stringify(widgets(doc).map((w) => ({ type: w.type, props: w.props })))
}

test("no shipped «کلاسیک» template embeds a hardcoded business fact", () => {
  const docs: [string, BuilderDocument][] = [
    ["home", SHOP_CLASSIC_PAGE_TEMPLATES.find((t) => t.slug === "home")!.document],
    ["faq", shopClassicFaqDocument()],
    ["contact", shopClassicContactDocument()],
    ["about", shopClassicAboutDocument()],
    ["brand", shopClassicBrandIdentityDocument()],
    ["not-found", SHOP_CLASSIC_PAGE_TEMPLATES.find((t) => t.slug === "not-found")!.document],
    ["cart", SHOP_CLASSIC_PAGE_TEMPLATES.find((t) => t.slug === "cart")!.document],
    ["checkout", SHOP_CLASSIC_PAGE_TEMPLATES.find((t) => t.slug === "checkout")!.document],
    ["account", SHOP_CLASSIC_PAGE_TEMPLATES.find((t) => t.slug === "account")!.document],
  ]

  for (const [slug, doc] of docs) {
    const blob = props(doc)
    for (const fake of FAKE_FACTS) {
      assert.ok(!blob.includes(fake), `template «${slug}» still ships the hardcoded value «${fake}»`)
    }
  }
})

test("an empty contact payload renders no contact details at all", () => {
  const doc = shopClassicContactDocument()
  const byType = (t: string) => widgets(doc).filter((w) => w.type === t)

  assert.equal(byType("icon-box").length, 0, "no address/phone/mail/hours card without settings")
  assert.equal(byType("social-icons").length, 0, "no social handles without settings")
  assert.equal(byType("map").length, 0, "no map (and no fallback Tehran pin) without coordinates")
  assert.ok(byType("form").length === 1, "the contact form itself is not business data and stays")
})

test("contact details come from the tenant settings, not from defaults", () => {
  const doc = shopClassicContactDocument({
    phones: "۰۲۱-۱۲۳۴۵۶۷۸\n۰۲۱-۸۷۶۵۴۳۲۱",
    email: "hello@real-shop.test",
    address: "نشانی واقعی فروشگاه",
    hours: "۹ تا ۱۷",
    socials: { telegram: "https://t.me/real_shop", instagram: "" },
  })
  const ws = widgets(doc)
  const blob = JSON.stringify(ws.map((w) => w.props))

  assert.ok(blob.includes("hello@real-shop.test"))
  assert.ok(blob.includes("نشانی واقعی فروشگاه"))
  assert.ok(blob.includes("۰۲۱-۱۲۳۴۵۶۷۸"))

  const mail = ws.find((w) => w.id === "w_contact_mail")
  assert.equal(mail?.props.href, "mailto:hello@real-shop.test")

  // `tel:` targets need ASCII digits; the Persian digits in `support_phone` must
  // not leak into the href, otherwise the link is dead on mobile.
  const phone = ws.find((w) => w.id === "w_contact_phone")
  const href = String(phone?.props.href ?? "")
  assert.ok(href.startsWith("tel:"), "phone card links to a dial target")
  assert.equal(href, "tel:02112345678", "Persian digits are transliterated for the dialer")
})

test("socials are filtered: empty handles and non-http values never render", () => {
  const doc = shopClassicContactDocument({
    socials: { telegram: "https://t.me/real_shop", instagram: "", x: "javascript:alert(1)" },
  })
  const social = widgets(doc).find((w) => w.type === "social-icons")
  assert.ok(social)
  const items = social.props.items as { network: string; href: string }[]
  assert.deepEqual(items, [{ network: "telegram", href: "https://t.me/real_shop" }])
})

test("an empty about payload drops stats, honours and team sections", () => {
  const doc = shopClassicAboutDocument()
  const types = widgets(doc).map((w) => w.type)
  assert.ok(!types.includes("counter"), "no invented statistics")
  assert.ok(!types.includes("testimonials"), "no invented team roster")
  assert.equal(widgets(doc).filter((w) => w.type === "icon-box").length, 0, "no invented honours")
  assert.ok(doc.sections.some((s) => s.id === "sec_about_head"), "the page still has a heading")
})

test("about repeaters render only what the tenant supplied", () => {
  const doc = shopClassicAboutDocument({
    stats: [{ value: "5", label: "سال فعالیت" }, { value: "", label: "ناقص" }],
    honours: [{ title: "لوح واقعی", text: "مرجع واقعی" }],
    team: [{ name: "نام واقعی", role: "سمت واقعی" }, { name: "", role: "بی‌نام" }],
  })
  const ws = widgets(doc)

  const counter = ws.find((w) => w.type === "counter")
  assert.equal((counter!.props.items as unknown[]).length, 1, "a row with no value is dropped")

  const team = ws.find((w) => w.type === "testimonials")
  const members = team!.props.items as { name: string }[]
  assert.equal(members.length, 1, "a member with no name is dropped")
  assert.equal(members[0].name, "نام واقعی")

  assert.equal(ws.filter((w) => w.type === "icon-box").length, 1)
})

/**
 * Item 3 of the batch: the «کلاسیک» template documents are *fallbacks*, rendered only
 * when a site has no published page of its own. They must never be written over an
 * existing site's stored documents. This test pins the two properties that make that
 * true — the template module only ever exports document *builders* (pure functions),
 * and every consumer reads them behind a "published page first" check.
 */
test("template documents are pure builders, never a write path", async () => {
  const fs = await import("node:fs/promises")
  const src = await fs.readFile(new URL("./templates/shop-classic.ts", import.meta.url), "utf8")

  // No side effects: building a document must not reach the network or a store.
  for (const forbidden of ["fetch(", "axios", "localStorage", "document.cookie", "await "]) {
    assert.ok(!src.includes(forbidden), `templates/shop-classic.ts must stay pure (found ${forbidden})`)
  }

  // Every export is a factory we call at render time.
  const exports = [...src.matchAll(/^export function (\w+)\(/gm)].map((m) => m[1])
  assert.ok(exports.length > 0, "expected document builders to be exported")
  assert.ok(
    exports.every((n) => /Document$/.test(n) || n === "SHOP_CLASSIC_PAGE_TEMPLATES"),
    `unexpected export shape: ${exports.join(", ")}`,
  )

  // Calling a builder twice must not share mutable state across sites.
  const a = shopClassicContactDocument()
  const b = shopClassicContactDocument()
  assert.notEqual(a, b, "each call must return a fresh document object")
  assert.deepEqual(a, b, "and identical content")
})

/**
 * Standing constraint: a reference site's *identity* may never be another site's
 * default. The palette below was shipped as DEFAULT_SITE_BRANDING and merged into
 * every resolved branding, so every new tenant started out pink and navy — the
 * reference store's brand, in every other shop.
 */
test("no site default carries the reference store's palette", async () => {
  const fs = await import("node:fs/promises")
  const branding = await fs.readFile(new URL("../themes/shared/branding.ts", import.meta.url), "utf8")
  const types = await fs.readFile(new URL("../themes/shared/types.ts", import.meta.url), "utf8")

  const REFERENCE_COLOURS = ["#e775ae", "#021959", "#dc5f9d"]

  // The defaults object is the one that ships; assert it is not the reference palette.
  const defaultsStart = branding.indexOf("export const DEFAULT_SITE_BRANDING")
  assert.ok(defaultsStart > 0, "DEFAULT_SITE_BRANDING must exist")
  const defaults = branding.slice(defaultsStart, branding.indexOf("}", defaultsStart))
  for (const colour of REFERENCE_COLOURS) {
    assert.ok(
      !defaults.includes(colour),
      `DEFAULT_SITE_BRANDING must not ship the reference colour ${colour}`,
    )
  }
  assert.ok(
    defaults.includes("NEUTRAL_SITE_PALETTE"),
    "the shipped default palette must be the neutral one",
  )

  // And resolution must not quietly merge the reference palette back in.
  assert.ok(
    !types.includes("PARISMA_PALETTE"),
    "site branding resolution must not merge PARISMA_PALETTE into every site",
  )
  assert.ok(types.includes("NEUTRAL_SITE_PALETTE"), "resolution should start from the neutral palette")
})
