import Link from "next/link"

import { PublishedDocument, activeThemeSlug } from "@/builder/public-document"
import { ThemeSlot } from "@/builder/theme/ThemeSlot"
import { classicNotFoundDocument } from "@/builder/templates/classic"
import { shopClassicNotFoundPageDocument } from "@/builder/templates/shop-classic"
import { isClassicStorefront } from "@/lib/storefront-theme"
import { getServerTranslations } from "@/lib/server-translations"

export default async function SiteNotFound() {
  const theme = await activeThemeSlug()
  // DocumentView provides its own runtime context with `value={runtime ?? {}}`,
  // which shadows the layout's BuilderRuntimeProvider. A document rendered here
  // without `runtime.themeSlug` makes widgets see an unthemed site: the
  // `classic-not-found` widget then falls to the legacy 404 (`sfc-404`) instead
  // of the «کلاسیک» reference document (`sc-notfound`) on a shop-classic site.
  const runtime = { themeSlug: theme }
  if (theme === "shop-classic") {
    return (
      <ThemeSlot kind="not_found" context={{ notFound: true }} runtime={runtime}>
        <PublishedDocument document={shopClassicNotFoundPageDocument()} runtime={runtime} />
      </ThemeSlot>
    )
  }
  if (isClassicStorefront(theme)) {
    return (
      <ThemeSlot kind="not_found" context={{ notFound: true }} runtime={runtime}>
        <PublishedDocument document={classicNotFoundDocument()} runtime={runtime} />
      </ThemeSlot>
    )
  }
  return (
    <ThemeSlot kind="not_found" context={{ notFound: true }} runtime={runtime}>
      {await fallbackNotFound()}
    </ThemeSlot>
  )
}

async function fallbackNotFound() {
  const t = await getServerTranslations("common")
  return (
    <div className="flex min-h-[50vh] flex-col items-center justify-center gap-4 p-6">
      <h1 className="text-2xl font-semibold">{t("not_found_title")}</h1>
      <p className="text-muted-foreground">{t("page_not_found")}</p>
      <Link href="/" className="text-primary underline-offset-4 hover:underline">
        {t("back_to_home")}
      </Link>
    </div>
  )
}
