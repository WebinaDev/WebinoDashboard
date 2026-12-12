import { cache } from "react"

import { apiServer } from "@/lib/api-server"
import type { ClassicThemeSettings } from "@/kernel/theme-types"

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
