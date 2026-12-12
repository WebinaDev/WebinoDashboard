import type { FieldDef, WidgetDef } from "./types"

/* P13 — design contract for the «کلاسیک» (shop-classic) widget family.
 *
 * Every classic widget gets the same editable surface in the builder's design
 * panel: display toggles → typography → colours → geometry. Values land on
 * `--sc-*` custom properties that the classic components read with the theme
 * token as the fallback, so an empty field always renders the reference look
 * and nothing is hard-coded. */

export type ClassicDesignFieldKey =
  | "hideTitle"
  | "buttonLabel"
  | "titleSize"
  | "bodySize"
  | "fontWeight"
  | "titleColor"
  | "textColor"
  | "sectionBg"
  | "accentColor"
  | "badgeColor"
  | "cardRadius"
  | "gap"
  | "height"
  | "padY"
  | "columns"

export const CLASSIC_DESIGN_FIELDS: FieldDef[] = [
  // — نمایش / محتوا
  { kind: "switch", key: "hideTitle", label: "مخفی کردن عنوان بخش", panel: "settings" },
  { kind: "text", key: "buttonLabel", label: "متن دکمه", panel: "settings" },
  // — تایپوگرافی
  { kind: "slider", key: "titleSize", label: "اندازه فونت عنوان (px)", min: 10, max: 48, panel: "design" },
  { kind: "slider", key: "bodySize", label: "اندازه فونت متن (px)", min: 9, max: 24, panel: "design" },
  {
    kind: "select",
    key: "fontWeight",
    label: "وزن فونت عنوان",
    options: [
      { value: "", label: "پیش‌فرض تم" },
      { value: "500", label: "نیمه‌نازک (500)" },
      { value: "600", label: "نیمه‌ضخیم (600)" },
      { value: "700", label: "ضخیم (700)" },
      { value: "800", label: "خیلی ضخیم (800)" },
      { value: "900", label: "بسیار ضخیم (900)" },
    ],
    panel: "design",
  },
  // — رنگ
  { kind: "color", key: "titleColor", label: "رنگ عنوان", panel: "design" },
  { kind: "color", key: "textColor", label: "رنگ متن", panel: "design" },
  { kind: "color", key: "sectionBg", label: "پس‌زمینه بخش", panel: "design" },
  { kind: "color", key: "accentColor", label: "رنگ تاکیدی (دکمه/نشان)", panel: "design" },
  { kind: "color", key: "badgeColor", label: "رنگ بج تخفیف", panel: "design" },
  // — ابعاد و فاصله
  { kind: "slider", key: "cardRadius", label: "شعاع کارت/دکمه (px)", min: 0, max: 32, panel: "design" },
  { kind: "slider", key: "gap", label: "فاصله بین آیتم‌ها (px)", min: 0, max: 40, panel: "design" },
  { kind: "slider", key: "height", label: "ارتفاع اسلایدر/بنر (px)", min: 120, max: 720, panel: "design" },
  { kind: "slider", key: "padY", label: "فاصله عمودی بخش (px)", min: 0, max: 120, panel: "design" },
]

/** Widgets that carry the classic design surface (every classic-family entry). */
export const CLASSIC_DESIGN_EXCLUDED = new Set([
  // chrome: header/footer own their spacing through the theme settings
  "store-header",
  "store-footer",
  // non-visual or fully data-driven blocks
  "cart-lines",
  "checkout",
  "product-detail",
  "account-dashboard",
  "classic-not-found",
  "filter-panel",
  "breadcrumbs",
])

const WITH_COLUMNS = new Set(["product-grid", "collection-products", "category-grid", "banner-grid", "brand-row", "blog-slider"])

const COLUMNS_FIELD: FieldDef = {
  kind: "select",
  key: "columns",
  label: "تعداد ستون",
  options: [
    { value: "", label: "پیش‌فرض" },
    { value: "2", label: "۲ ستون" },
    { value: "3", label: "۳ ستون" },
    { value: "4", label: "۴ ستون" },
    { value: "5", label: "۵ ستون" },
    { value: "6", label: "۶ ستون" },
  ],
  panel: "design",
}

/** Mutates the registry list in place (same hook as `applyChromeExtras`). */
export function applyClassicDesignFields(defs: WidgetDef[]): WidgetDef[] {
  for (const def of defs) {
    if (CLASSIC_DESIGN_EXCLUDED.has(def.type)) continue
    const fields = WITH_COLUMNS.has(def.type) ? [...CLASSIC_DESIGN_FIELDS, COLUMNS_FIELD] : CLASSIC_DESIGN_FIELDS
    const add = fields.filter((field) => !def.fields.some((existing) => "key" in existing && "key" in field && existing.key === field.key))
    if (add.length) def.fields = [...def.fields, ...add]
  }
  return defs
}

/** `px` for sliders that store a bare number, `''` when unset so the token wins. */
export function classicPx(value: unknown): string {
  const n = typeof value === "number" ? value : Number.parseInt(String(value ?? ""), 10)
  return Number.isFinite(n) && n > 0 ? `${n}px` : ""
}

/** The `--sc-*` variable bundle a classic widget should spread onto its root. */
export function classicStyleVars(props: Record<string, unknown>): Record<string, string> {
  const text = (key: string) => {
    const v = props[key]
    return typeof v === "string" ? v.trim() : ""
  }
  const vars: Record<string, string> = {}
  const set = (name: string, value: string) => {
    if (value) vars[name] = value
  }
  set("--sc-title-size", classicPx(props.titleSize))
  set("--sc-body-size", classicPx(props.bodySize))
  set("--sc-title-weight", text("fontWeight"))
  set("--sc-title-color", text("titleColor"))
  set("--sc-text-color", text("textColor"))
  set("--sc-section-bg", text("sectionBg"))
  set("--sc-accent", text("accentColor"))
  set("--sc-badge", text("badgeColor"))
  set("--sc-card-radius", classicPx(props.cardRadius))
  set("--sc-gap", classicPx(props.gap))
  set("--sc-media-height", classicPx(props.height))
  set("--sc-pad-y", classicPx(props.padY))
  set("--sc-cols", text("columns"))
  return vars
}
