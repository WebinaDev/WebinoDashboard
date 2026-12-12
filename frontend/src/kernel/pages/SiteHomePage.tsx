import Link from "next/link"
import { getServerTranslations } from "@/lib/server-translations"

import { StorefrontBody, loadPublishedPage } from "@/builder/public-document"
import { classicHomeDocument } from "@/builder/templates/classic"
import { shopClassicHomeDocument } from "@/builder/templates/shop-classic"
import { Button } from "@/components/ui/button"

import CataloguePage from "@/kernel/pages/CataloguePage"
import { getPublicActivations, isSubmoduleEnabled } from "@/kernel/site-home"
import { getSiteTypeSlug } from "@/kernel/cafe-catalogue-data"

export const revalidate = 60

export default async function SiteHomePage() {
  const t = await getServerTranslations("site")
  const siteType = await getSiteTypeSlug()
  const activations = await getPublicActivations()

  let home: {
    tenant: { name: string; active_theme_slug?: string | null }
    blocks: { type: string; enabled?: boolean }[]
  } | null = null

  try {
    const { apiServer } = await import("@/lib/api-server")
    const res = await apiServer<{
      data: {
        tenant: { name: string; active_theme_slug?: string | null }
        blocks: { type: string; enabled?: boolean }[]
      }
    }>("/api/v1/public/home")
    home = res?.data ?? null
  } catch {
    home = null
  }

  // Cafe tenants used to always render CataloguePage and never the designed builder home.
  // Prefer a published builder document (resume-site quality) when present.
  const publishedHome = siteType === "cafe" ? await loadPublishedPage("home") : null
  if (publishedHome) {
    const built = await StorefrontBody({
      slug: "home",
      fallback: null,
      runtime: {
        siteName: home?.tenant?.name,
        themeSlug: home?.tenant?.active_theme_slug,
      },
    })
    if (built) return built
  }

  if (siteType === "cafe" && isSubmoduleEnabled(activations, "commerce", "catalog")) {
    return <CataloguePage />
  }

  // «کلاسیک» (shop-classic) ships its own reference home composition; the legacy
  // classic themes keep the original fallback untouched.
  const themeSlug = home?.tenant?.active_theme_slug
  const fallbackHome = themeSlug === "shop-classic" ? shopClassicHomeDocument() : classicHomeDocument()

  const built = await StorefrontBody({
    slug: "home",
    fallback: fallbackHome,
    runtime: {
      siteName: home?.tenant?.name,
      themeSlug: home?.tenant?.active_theme_slug,
    },
  })
  if (built) return built

  const name = home?.tenant?.name ?? t("default_site_name")

  return (
    <div className="container mx-auto px-4 py-16 text-center">
      <h1 className="text-3xl font-bold">{name}</h1>
      <p className="text-muted-foreground mx-auto mt-4 max-w-lg text-sm">
        {t("home_welcome")}
      </p>
      <Button asChild className="mt-8">
        <Link href="/consultation">{t("cta_consultation")}</Link>
      </Button>
    </div>
  )
}
