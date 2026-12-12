import type { ResolvedSiteRoute } from "@/kernel/types"
import { notFound } from "next/navigation"
import { fetchPublicItem } from "@/kernel/public-content"
import { getServerTranslations } from "@/lib/server-translations"
import { StorefrontDocument } from "@/builder/public-document"
import { AbSwitch } from "@/builder/render/ab-switch"
import { ThemeSlot } from "@/builder/theme/ThemeSlot"
import { isDocument } from "@/builder/tree"
import type { BuilderDocument } from "@/builder/types"
import { SiteContentDetail } from "@/themes/shared/content/SiteContentDetail"
import { SiteEmptyState } from "@/themes/shared/content/SiteEmptyState"
import { activeThemeSlug } from "@/builder/public-document"
import { ClassicContactPage, ClassicFaqPage } from "@/themes/ecommerce-classic/components/classic-info-pages"
import { extractFaq, faqJsonLd, htmlToText, isImportedBuilderHtml, parseContactText } from "@/themes/ecommerce-classic/lib/faq-extract"
import { isClassicStorefront } from "@/lib/storefront-theme"
import {
  shopClassicAboutDocument,
  shopClassicBrandIdentityDocument,
  shopClassicContactDocument,
  shopClassicFaqDocument,
} from "@/builder/templates/shop-classic"
import {
  aboutInfoFromSettings,
  contactInfoFromSettings,
  loadShopClassicSettings,
} from "@/themes/shop-classic/lib/settings"

export const revalidate = 60

type CmsPage = {
  slug: string
  title: string
  body?: string | null
  builder_published?: unknown
  lang?: string | null
  ab?: { id: number; split: number; variant?: { document?: unknown } } | null
}

const FAQ_SLUGS = new Set(["faq", "faqs", "سوالات-متداول", "پرسش-های-متداول"])
const CONTACT_SLUGS = new Set(["contact", "contact-us", "تماس-با-ما", "ارتباط-با-ما"])
const ABOUT_SLUGS = new Set(["about", "about-us", "درباره-ما", "درباره"])
const BRAND_SLUGS = new Set(["logo", "logos", "brand", "brand-identity", "هویت-بصری", "لوگو", "لوگوها"])

/** Collect raw HTML from imported (Elementor) builder documents so FAQ pairs can be parsed. */
function documentHtml(doc: unknown): string {
  const out: string[] = []
  const walk = (node: unknown) => {
    if (!node || typeof node !== "object") return
    if (Array.isArray(node)) return node.forEach(walk)
    const rec = node as Record<string, unknown>
    const props = rec.props as Record<string, unknown> | undefined
    if (props) for (const k of ["html", "content", "text", "items"]) if (typeof props[k] === "string") out.push(props[k] as string)
    for (const v of Object.values(rec)) if (v && typeof v === "object") walk(v)
  }
  walk(doc)
  return out.join("\n")
}

/** A builder document the merchant authored here (not a WordPress/Elementor import). */
function hasOwnDocument(doc: unknown): boolean {
  if (!isDocument(doc) || !doc.sections.length || (doc as { source?: string }).source === "elementor") return false
  // A seeded text-only page (heading + plain text) is not a designed layout: the native template presents it better.
  const types: string[] = []
  const walk = (node: unknown) => {
    if (!node || typeof node !== "object") return
    if (Array.isArray(node)) return node.forEach(walk)
    const rec = node as Record<string, unknown>
    if (typeof rec.type === "string" && rec.props) types.push(rec.type)
    for (const v of Object.values(rec)) if (v && typeof v === "object") walk(v)
  }
  walk(doc)
  return types.some((t) => !PLAIN_WIDGETS.has(t))
}

const PLAIN_WIDGETS = new Set(["heading", "text", "spacer", "divider", "paragraph", "rich-text", "richtext"])

/** Only short, plain query values reach widgets (e.g. ?poem=<slug>, ?occasion=<slug>) so SSR can render them. */
function widgetQuery(sp: Record<string, string | undefined> | undefined): Record<string, string> | undefined {
  if (!sp) return undefined
  const out: Record<string, string> = {}
  for (const k of ["poem", "occasion", "book", "q", "page"]) {
    const v = sp[k]
    if (typeof v === "string" && v.length <= 200) out[k] = v
  }
  return Object.keys(out).length ? out : undefined
}

export default async function Page({ route, searchParams }: { route: ResolvedSiteRoute; searchParams?: Record<string, string | undefined> }) {
  const t = await getServerTranslations("site")
  const slug = route.params?.slug
  if (!slug) {
    return (
      <SiteEmptyState
        title={t("pages_missing")}
        description={t("empty_default")}
        actionHref="/"
        actionLabel={t("back_home")}
      />
    )
  }

  const page = await fetchPublicItem<CmsPage>(`/api/v1/public/pages/${encodeURIComponent(slug)}`)
  // «کلاسیک» (shop-classic) ships designed FAQ/contact documents, so both pages have
  // the reference layout even before the merchant saves them from the builder.
  const wantedSlug = decodeURIComponent(slug).toLowerCase()
  let shopClassicDoc: BuilderDocument | null = null
  if (!page || !hasOwnDocument(page.builder_published)) {
    if (FAQ_SLUGS.has(wantedSlug)) {
      shopClassicDoc = shopClassicFaqDocument()
    } else if (BRAND_SLUGS.has(wantedSlug)) {
      shopClassicDoc = shopClassicBrandIdentityDocument()
    } else if (CONTACT_SLUGS.has(wantedSlug) || ABOUT_SLUGS.has(wantedSlug)) {
      // Bind to the tenant's own contact facts; an unfilled setting drops its
      // block rather than showing another store's address, phone or team.
      const settings = await loadShopClassicSettings()
      shopClassicDoc = CONTACT_SLUGS.has(wantedSlug)
        ? shopClassicContactDocument(contactInfoFromSettings(settings))
        : shopClassicAboutDocument(aboutInfoFromSettings(settings))
    }
  }
  if (shopClassicDoc && (await activeThemeSlug()) === "shop-classic") {
    return (
      <ThemeSlot kind="single_page" tokens={{ title: page?.title ?? "", body: "", excerpt: page?.title ?? "" }} runtime={{ siteName: page?.title }}>
        <StorefrontDocument document={shopClassicDoc} runtime={{ siteName: page?.title ?? "", query: widgetQuery(searchParams) }} />
      </ThemeSlot>
    )
  }
  // No contact page yet: every theme (shop, poet/magazine, blog…) gets the native contact template, never a soft 404.
  if (!page && CONTACT_SLUGS.has(wantedSlug)) {
    return <ClassicContactPage title="تماس با ما" fallback={{ phones: [], emails: [] }} />
  }
  if (!page) {
    // Real 404 instead of a 200 soft-404 shell so search engines drop the URL.
    notFound()
  }

  // Native FAQ / contact templates for the classic storefront (imported WP pages render as empty shells).
  const rawSlug = decodeURIComponent(slug).toLowerCase()
  const nativeKind = FAQ_SLUGS.has(rawSlug) ? "faq" : CONTACT_SLUGS.has(rawSlug) ? "contact" : null
  if (nativeKind && !hasOwnDocument(page.builder_published)) {
    const theme = await activeThemeSlug()
    if (isClassicStorefront(theme) || theme === "ecommerce-default") {
      const source = [page.body ?? "", documentHtml(page.builder_published)].join("\n")
      if (nativeKind === "faq") {
        const items = extractFaq(page.body).length ? extractFaq(page.body) : extractFaq(documentHtml(page.builder_published))
        return (
          <>
            {items.length ? (
              <script
                type="application/ld+json"
                dangerouslySetInnerHTML={{ __html: JSON.stringify(faqJsonLd(items)).replace(/</g, "\\u003c") }}
              />
            ) : null}
            <ClassicFaqPage title={page.title || "سوالات متداول"} items={items} />
          </>
        )
      }
      const text = isImportedBuilderHtml(source) ? htmlToText(source) : htmlToText(source.trim() || page.body || "")
      return <ClassicContactPage title={page.title || "تماس با ما"} fallback={parseContactText(text)} />
    }
  }

  if (isDocument(page.builder_published) && page.builder_published.sections.length) {
    const original = <StorefrontDocument document={page.builder_published} runtime={{ siteName: page.title, lang: page.lang, query: widgetQuery(searchParams) }} />
    const variant = page.ab?.variant?.document
    if (page.ab && isDocument(variant)) {
      return <AbSwitch testId={page.ab.id} split={page.ab.split} a={original} b={<StorefrontDocument document={variant} runtime={{ siteName: page.title, lang: page.lang, query: widgetQuery(searchParams) }} />} />
    }
    return original
  }

  return (
    <ThemeSlot
      kind="single_page"
      tokens={{ title: page.title, body: page.body, excerpt: page.title }}
      runtime={{ siteName: page.title }}
    >
      <SiteContentDetail
        title={page.title}
        body={page.body}
        backHref="/"
        backLabel={t("back_home")}
      />
    </ThemeSlot>
  )
}
