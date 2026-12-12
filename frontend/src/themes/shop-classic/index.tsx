import type { SiteChromeProps } from "@/themes/shared/types"

import { ClassicFooter } from "./components/footer/classic-footer"
import { ClassicHeader } from "./components/header/classic-header"

/**
 * «کلاسیک» theme entry: storefront chrome (header/footer) rendered for the
 * `shop-classic` slug. Server Components — the settings read is request-memoised
 * and every interactive part lives in the client sub-components.
 */
export async function SiteHeader({ siteName, branding }: SiteChromeProps) {
  return <ClassicHeader siteName={siteName} branding={branding} />
}

export async function SiteFooter({ siteName, branding }: SiteChromeProps) {
  return <ClassicFooter siteName={siteName} branding={branding} />
}

export const themeSlug = "shop-classic"
