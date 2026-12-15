import type { ReactNode } from "react"

import type { SiteBranding } from "@/kernel/theme-types"
import { cn } from "@/lib/utils"
import { siteFontClass, storefrontStyleCss } from "./branding"
import { SiteBrandingProvider } from "./site-branding-context"
import { storefrontShellClass } from "./storefront-skin"
import { ClassicMobileBottomMenu } from "@/themes/ecommerce-classic/components/classic-mobile-bottom-menu"
import { ClassicMobileBottomMenu as ShopClassicMobileBottomMenu } from "@/themes/shop-classic/components/header/classic-mobile-bottom-menu"
import { VividMotion } from "@/themes/ecommerce-vivid/motion"

type Props = {
  branding: SiteBranding
  children: ReactNode
  themeSlug?: string | null
}

/**
 * Storefront color scheme comes from the shop's own Theme Settings
 * (appearance.dark_mode_default), never from the dashboard / OS `html.dark`
 * class that next-themes manages for the admin UI. Default: light.
 */
export function storefrontColorScheme(branding: SiteBranding): "light" | "dark" {
  return branding.appearance?.dark_mode_default === true ? "dark" : "light"
}

export function SiteBrandingShell({ branding, children, themeSlug }: Props) {
  const styleCss = storefrontStyleCss(branding, themeSlug)
  const isClassic = themeSlug === "ecommerce-classic"
  const isShopClassic = themeSlug === "shop-classic"
  const scheme = storefrontColorScheme(branding)
  return (
    <SiteBrandingProvider branding={branding}>
      <div
        data-accent={branding.accent}
        data-font={branding.font}
        data-theme-slug={themeSlug || undefined}
        data-sf-scheme={scheme}
        className={cn(
          // sf-shell isolates storefront tokens from dashboard html.dark / accent leakage
          "sf-shell flex min-h-svh flex-col bg-background text-foreground",
          siteFontClass(branding.font),
          storefrontShellClass(themeSlug),
        )}
      >
        {styleCss ? <style dangerouslySetInnerHTML={{ __html: styleCss }} /> : null}
        {children}
        {themeSlug === "ecommerce-vivid" ? <VividMotion /> : null}
        {isClassic ? <ClassicMobileBottomMenu /> : null}
        {isShopClassic ? <ShopClassicMobileBottomMenu /> : null}
      </div>
    </SiteBrandingProvider>
  )
}
