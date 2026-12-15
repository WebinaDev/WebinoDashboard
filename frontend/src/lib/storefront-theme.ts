/** Theme slugs that share the classic storefront page documents. */
export const CLASSIC_STOREFRONT_THEMES = ["ecommerce-classic", "shop-classic"] as const

export type ClassicStorefrontTheme = (typeof CLASSIC_STOREFRONT_THEMES)[number]

/**
 * True for the classic storefront family — the legacy «فروشگاه - کلاسیک»
 * (`ecommerce-classic`) and the rebuilt «کلاسیک» (`shop-classic`).
 *
 * Both render the classic page documents (header/footer/archive/product/cart…),
 * so every theme dispatch keeps working when a tenant switches between them.
 * Pure helper — safe in Server Components.
 */
export function isClassicStorefront(themeSlug?: string | null): boolean {
  return themeSlug === "ecommerce-classic" || themeSlug === "shop-classic"
}
