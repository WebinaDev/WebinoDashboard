/** Map active theme slug → shell classes for storefront visual differentiation. */
export function storefrontShellClass(themeSlug?: string | null): string {
  switch (themeSlug) {
    case "ecommerce-vivid":
      return "sf-shell sf-skin-vivid"
    case "ecommerce-classic":
      return "sf-shell sf-classic sf-skin-classic"
    case "shop-classic":
      return "sf-shell sf-shop sf-skin-shop-classic"
    case "ecommerce-default":
      return "sf-shell sf-skin-default"
    case "ecommerce-starter":
      return "sf-shell sf-skin-starter"
    case "ecommerce-demo-v1":
      return "sf-shell sf-skin-demo"
    default:
      return ""
  }
}

export function storefrontThemeClass(themeSlug?: string | null): string {
  switch (themeSlug) {
    case "ecommerce-vivid":
      return "sf-skin-vivid"
    case "ecommerce-classic":
      return "sf-classic sf-skin-classic"
    case "shop-classic":
      return "sf-shop sf-skin-shop-classic"
    case "ecommerce-default":
      return "sf-skin-default"
    case "ecommerce-starter":
      return "sf-skin-starter"
    case "ecommerce-demo-v1":
      return "sf-skin-demo"
    default:
      return ""
  }
}

/** Published builder chrome (store-header) is shaped for classic; other ecommerce themes use their own SiteHeader.
 * Pure helper (not a React hook) — safe to call from async Server Components. */
export function preferPublishedStorefrontChrome(themeSlug?: string | null): boolean {
  return themeSlug === "ecommerce-classic" || themeSlug === "shop-classic"
}
