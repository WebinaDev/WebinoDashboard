import { cache } from "react"

import { apiServer } from "@/lib/api-server"
import type { ClassicThemeSettings } from "@/kernel/theme-types"
import type { ShopClassicAboutInfo, ShopClassicContactInfo } from "@/builder/templates/shop-classic"

/**
 * Server-side read of the tenant's «تنظیمات قالب» (shop/storefront-appearance).
 *
 * The public tenant payload already ships `appearance` (PublicSiteController@tenant →
 * StorefrontAppearanceService::publicPayload). We read it there so the storefront never
 * needs the authenticated admin endpoint, and memoise per request with React `cache`.
 */
export type ShopClassicSettings = ClassicThemeSettings & Record<string, unknown>

const EMPTY: ShopClassicSettings = {}

export const loadShopClassicSettings = cache(async (): Promise<ShopClassicSettings> => {
  try {
    const res = await apiServer<{ data?: { branding?: { appearance?: unknown } | null } }>(
      "/api/v1/public/tenant",
      { revalidate: 60, tags: ["tenant"] },
    )
    const appearance = res?.data?.branding?.appearance
    return appearance && typeof appearance === "object"
      ? (appearance as ShopClassicSettings)
      : EMPTY
  } catch {
    return EMPTY
  }
})

/** Section helper — `settings.header`, `settings.footer`, … always an object. */
export function section<T extends object>(settings: ShopClassicSettings, key: string): T {
  const v = (settings as Record<string, unknown>)[key]
  return (v && typeof v === "object" && !Array.isArray(v) ? v : {}) as T
}

/** Flat copy lookup for `appearance.texts[group][key]` with a Persian fallback. */
export function textOf(
  settings: ShopClassicSettings,
  group: string,
  key: string,
  fallback: string,
): string {
  const texts = (settings as { texts?: Record<string, Record<string, string>> }).texts
  const value = texts?.[group]?.[key]
  return typeof value === "string" && value.trim() ? value : fallback
}

/**
 * Tenant settings → «کلاسیک» static-page bindings.
 *
 * The P10 documents (`shopClassicContactDocument`, `shopClassicAboutDocument`)
 * take plain data and render nothing for an empty field. This adapter is the
 * only place that knows which appearance keys feed them, so a merchant who has
 * not filled in «تنظیمات قالب» gets an honest, empty page — never the previous
 * hardcoded shop address, phone list, e-mail, team or honours.
 */
export function contactInfoFromSettings(settings: ShopClassicSettings): ShopClassicContactInfo {
  const footer = section<NonNullable<ClassicThemeSettings["footer"]>>(settings, "footer")
  const socials: Record<string, string> = {}
  for (const key of ["instagram", "telegram", "twitter", "whatsapp", "facebook", "bale", "eitaa", "rubika", "soroush", "igap"] as const) {
    const href = String(footer[`social_${key}`] ?? "").trim()
    if (href) socials[key] = href
  }

  return {
    phones: footer.support_phone,
    email: footer.support_email,
    address: footer.address,
    hours: footer.support_hours,
    mapEmbed: footer.map_embed,
    socials,
  }
}

/**
 * About-page repeaters. There is no settings section for a team roster or an
 * awards list yet, so these resolve to empty arrays and the sections are
 * omitted — see `shopClassicAboutDocument`. `footer.about` supplies the lead
 * paragraph once the merchant writes one.
 */
export function aboutInfoFromSettings(settings: ShopClassicSettings): ShopClassicAboutInfo {
  const footer = section<NonNullable<ClassicThemeSettings["footer"]>>(settings, "footer")
  return { lead: footer.about }
}

/** Reference design tokens (navy / crimson / neutral scale / radii / shadow). */
export const CLASSIC_TOKENS = {
  navy: "#021959",
  blue: "#0650a3",
  red: "#f04055",
  redDark: "#d62f42",
  border: "#e8edf3",
  borderStrong: "#d1d6ee",
  borderHover: "#bbc1e1",
  surface: "#ffffff",
  surfaceSoft: "#f7f9fc",
  surfaceStrong: "#f3f5f8",
  bg: "#f8f9fb",
  muted: "#879cbb",
  mutedStrong: "#4d5e8a",
  muted2: "#516292",
  radiusLg: "19px",
  radiusMd: "10px",
  radiusSm: "6px",
  shadow: "0 6px 10px 0 rgba(178, 189, 206, 0.2)",
} as const
