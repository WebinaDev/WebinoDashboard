import type { SiteBranding } from "@/kernel/theme-types"

import { loadShopClassicSettings, section, textOf } from "../../lib/settings"
import type { ClassicHeaderSettings } from "../../lib/chrome"
import { ClassicHeaderClient, DEFAULT_HEADER_COPY, type HeaderCopy } from "./classic-header-client"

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

  // Editable chrome copy. `StorefrontAppearanceService` already ships these keys
  // under `appearance.texts.header`; nothing consumed them before, so every label
  // below was hardcoded in the client component.
  const copy: HeaderCopy = {
    cart: textOf(settings, "header", "cart_label", DEFAULT_HEADER_COPY.cart),
    minicartEmpty: textOf(settings, "header", "minicart_empty", DEFAULT_HEADER_COPY.minicartEmpty),
    minicartSubtotal: textOf(settings, "header", "minicart_subtotal", DEFAULT_HEADER_COPY.minicartSubtotal),
    minicartView: textOf(settings, "header", "minicart_view", DEFAULT_HEADER_COPY.minicartView),
    minicartCheckout: textOf(settings, "header", "minicart_checkout", DEFAULT_HEADER_COPY.minicartCheckout),
    minicartRemove: textOf(settings, "header", "minicart_remove", DEFAULT_HEADER_COPY.minicartRemove),
    searchPopular: textOf(settings, "header", "search_popular_title", DEFAULT_HEADER_COPY.searchPopular),
    searchRecent: textOf(settings, "header", "search_recent_title", DEFAULT_HEADER_COPY.searchRecent),
    searchLoading: textOf(settings, "header", "loading", DEFAULT_HEADER_COPY.searchLoading),
  }
  const general = section<{ logo_height_desktop?: number; logo_height_mobile?: number; mobile_logo_url?: string }>(
    settings,
    "general",
  )
  return (
    <ClassicHeaderClient
      siteName={siteName}
      copy={copy}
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
        // Panel sizes come from Theme Settings, so a shop decides how many categories
        // the panel lists. The renderer used to hardcode 12/24.
        megaCategoryLimit: Number(header.mega_category_limit) > 0 ? Number(header.mega_category_limit) : 12,
        megaChildLimit: Number(header.mega_child_limit) > 0 ? Number(header.mega_child_limit) : 24,
        dealsEnabled: header.deals_enabled !== false,
        dealsTitle: header.deals_title || "شگفت انگیز",
        dealsSubtitle: header.deals_subtitle || "",
        dealsLink: header.deals_link || "/amazing-offers",
        dealsTimerEnd: header.deals_timer_end || "",
      }}
    />
  )
}
