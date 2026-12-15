"use client"

import MenusPageClient from "../../../../modules/cms/admin/menus-page-client"

/**
 * «منوها» under settings.
 *
 * This route used to render a second, simpler editor (`useDraftSettings("site",
 * "menus")`) whose payload no storefront component ever read: header and footer
 * resolve navigation from `/api/v1/nav-menus` (`src/lib/nav-menus.ts`), so
 * anything saved here was silently discarded. It also could not express a mega
 * menu — items were flat `{label, href}` and the location list was
 * `header|footer|mobile`, while the real model supports `header_main`,
 * `top_bar`, `mobile`, `mega_menu`, `footer_1..4`, `footer_bottom` and nested
 * children.
 *
 * Rather than maintain two editors, this route now renders the real one, so
 * `/dashboard/settings/site/menus` (linked from the settings nav, the theme
 * builder and `builderMenusSettingsHref()`) edits the menus the storefront
 * actually shows.
 */
export function MenusSettingsPanel() {
  return <MenusPageClient />
}
