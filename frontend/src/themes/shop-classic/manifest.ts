import type { SiteThemeManifest } from "@/kernel/theme-types"

/**
 * «کلاسیک» — the rebuilt professional Persian shop theme.
 *
 * Clean-room React/Next.js implementation of the reference storefront demo
 * (analysis: classic-reference/analysis/). Never add the source template's
 * product name, prefix, or file names to this codebase — product name is
 * «کلاسیک», slug `shop-classic`, code prefix `classic-` / `wb-`.
 */
export const themeManifest: SiteThemeManifest = {
  slug: "shop-classic",
  nameFa: "کلاسیک",
  nameEn: "Classic",
  siteTypes: ["ecommerce", "coffee"],
  isDemo: false,
  preview: "/themes/shop-classic/preview.svg",
  sortOrder: 1,
}
