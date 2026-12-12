"use client"

import { useClassicThemeSettings } from "@/themes/shared/site-branding-context"

import type { ShopClassicSettings } from "./settings"

/**
 * Client-side read of the same «تنظیمات قالب» payload the server loader reads.
 * The branding provider already carries `branding.appearance`, so theme-owned
 * client components (cards, story, offers) need no extra request.
 */
export function useShopClassicSettings(): ShopClassicSettings {
  return useClassicThemeSettings() as ShopClassicSettings
}
