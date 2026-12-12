import type { SiteBranding } from "@/kernel/theme-types"

import { loadShopClassicSettings, section } from "../../lib/settings"
import type { ClassicHeaderSettings } from "../../lib/chrome"
import { ClassicHeaderClient } from "./classic-header-client"

/**
 * «کلاسیک» header (desktop + mobile). Server wrapper — reads Theme Settings
 * (public tenant `branding.appearance.header`) and hands Persian defaults to the
 * client chrome (search panel, mega menu, drawer, cart badge).
 */
export async function ClassicHeader({
  siteName,
  branding,
}: {
  siteName: string
  branding?: Partial<SiteBranding> | null
}) {
  const settings = await loadShopClassicSettings()
  const header = section<ClassicHeaderSettings>(settings, "header")
  const general = section<{ logo_height_desktop?: number; logo_height_mobile?: number; mobile_logo_url?: string }>(
    settings,
    "general",
  )
  return (
    <ClassicHeaderClient
      siteName={siteName}
      logoUrl={branding?.logo_url ?? null}
      mobileLogoUrl={general.mobile_logo_url || null}
      settings={{
        searchPlaceholder: header.search_placeholder ?? "جستجوی محصولات",
        ajaxSearch: header.ajax_search !== false,
        ajaxSearchMobile: header.ajax_search_mobile !== false,
        voiceSearch: Boolean(header.voice_search),
        popularKeywords: (header.popular_search_keywords ?? [])
          .map((row) => (typeof row === "string" ? row : String(row?.label ?? row?.title ?? "")))
          .filter(Boolean)
          .slice(0, 12),
        searchBannerImage: header.search_banner_image || "",
        searchBannerLink: header.search_banner_link || "",
        megaMenuEnabled: header.mega_menu !== false,
        megaMenuTitle: header.mega_menu_title || "دسته‌بندی محصولات",
        dealsEnabled: header.deals_enabled !== false,
        dealsTitle: header.deals_title || "شگفت انگیز",
        dealsSubtitle: header.deals_subtitle || "",
        dealsLink: header.deals_link || "/amazing-offers",
        dealsTimerEnd: header.deals_timer_end || "",
      }}
    />
  )
}
