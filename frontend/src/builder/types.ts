import type { DisplayConditions } from "./conditions"
/** v2: sections may use flex/grid layout and per-breakpoint spans; v1 sections are kept as `legacy`. */
export const BUILDER_VERSION = 2 as const

export type DeviceMode = "desktop" | "tablet" | "mobile"

export type BoxEdges = {
  top?: string
  right?: string
  bottom?: string
  left?: string
}

export type StyleProps = {
  margin?: BoxEdges
  padding?: BoxEdges
  color?: string
  fontSize?: string
  fontWeight?: string
  lineHeight?: string
  textAlign?: "start" | "center" | "end"
  background?: string
  backgroundImage?: string
  borderWidth?: string
  borderStyle?: "none" | "solid" | "dashed"
  borderColor?: string
  radius?: string
  height?: string
  minHeight?: string
  maxHeight?: string
  minWidth?: string
  maxWidth?: string
  gap?: string
  hidden?: boolean
  letterSpacing?: string
  textTransform?: "none" | "uppercase" | "lowercase" | "capitalize"
  boxShadow?: string
  opacity?: string
  width?: string
  /* Layout of the node's children (section → its columns, column → its widgets). Per breakpoint. */
  display?: "grid" | "flex" | "block"
  flexDirection?: "row" | "row-reverse" | "column" | "column-reverse"
  flexWrap?: "nowrap" | "wrap" | "wrap-reverse"
  justifyContent?: "start" | "center" | "end" | "space-between" | "space-around" | "space-evenly" | "stretch"
  alignItems?: "start" | "center" | "end" | "stretch" | "baseline"
  /** Grid columns: a count ("3") or a template ("2fr 1fr"). */
  gridColumns?: string
  /** Base only: collapse a custom grid to one column on phones (default: on for 4+ columns; false = keep). */
  stackOnMobile?: boolean
  gridRows?: string
  rowGap?: string
  columnGap?: string
  /** Order of this node inside its parent (e.g. reorder columns on mobile). */
  order?: string
  /** Hover state (desktop/base only). */
  hover?: HoverStyle
  /* Position & effects (phase 6). Inset start/end are logical (start = right in RTL). */
  position?: "static" | "relative" | "absolute" | "fixed" | "sticky"
  insetTop?: string
  insetBottom?: string
  insetStart?: string
  insetEnd?: string
  zIndex?: string
  transform?: string
  filter?: string
  backdropFilter?: string
  mixBlendMode?: "normal" | "multiply" | "screen" | "overlay" | "darken" | "lighten" | "difference" | "luminosity"
  clipPath?: string
  aspectRatio?: string
  objectFit?: "cover" | "contain" | "fill" | "none" | "scale-down"
  objectPosition?: string
  overflow?: "visible" | "hidden" | "auto" | "clip"
  /** Gradient layered over the background colour/image, e.g. linear-gradient(135deg,#E16BA6,#0C2D63). */
  gradient?: string
  textShadow?: string
  fontFamily?: string
  /** Fluid font size: clamp(min, preferred vw, max). */
  fluidFont?: { min?: string; max?: string }
  /** Placement inside a parent grid: "2" = span 2, or a raw line value like "1 / 3". */
  gridColumnSpan?: string
  gridRowSpan?: string
}

export type HoverStyle = { color?: string; background?: string; borderColor?: string; boxShadow?: string; transform?: string; opacity?: string; transition?: string }

export type ShapeName = "none" | "wave" | "curve" | "tilt" | "triangle" | "zigzag"

/** Elementor-style "Advanced" settings that are not per-device styles. */
export type AdvancedProps = {
  /** Extra CSS classes (sanitised to [a-zA-Z0-9_- ]). */
  cssClass?: string
  /** HTML id for anchors (sanitised). */
  cssId?: string
  /** Hide on specific devices (independent of the device being edited). */
  hideOn?: { desktop?: boolean; tablet?: boolean; mobile?: boolean }
  /** Entrance animation (runs when scrolled into view). */
  animation?: "none" | "fade" | "slide-up" | "slide-down" | "slide-start" | "slide-end" | "zoom" | "flip" | "bounce"
  animationDuration?: number
  animationDelay?: number
  animationEasing?: "ease" | "ease-out" | "ease-in-out" | "linear" | "spring"
  /** Hover animation preset. */
  hoverAnim?: "none" | "grow" | "shrink" | "float" | "pulse" | "rotate"
  /** Sticky positioning per device. */
  sticky?: { position?: "top" | "bottom"; offset?: string; devices?: { desktop?: boolean; tablet?: boolean; mobile?: boolean } }
  /** Scroll / pointer motion effects. */
  motion?: { parallax?: number; tilt?: boolean }
  /** Section/column background extras. */
  background?: { video?: string; poster?: string; overlay?: string; overlayOpacity?: number; shapeTop?: ShapeName; shapeBottom?: ShapeName; shapeColor?: string; shapeHeight?: number }
  /** Display conditions (login, cart, date range, weekdays, hours, URL parameter). */
  conditions?: DisplayConditions
  /** Global class ids (globals.classes) applied to this node. */
  classes?: string[]
  /** Linked style preset id (globals.presets) for this widget type. */
  preset?: string
  /** Element CSS; `selector` is replaced by this node's class. */
  customCss?: string
  /** Custom attributes (data-*, aria-*, role, title, rel, tabindex). */
  attributes?: { name: string; value: string }[]
  /** Interactions: trigger (click/hover/in view) → action (show/hide/toggle/class/scroll/open popup). */
  interactions?: import("./interactions").Interaction[]
}

export type ResponsiveStyle = {
  base?: StyleProps
  tablet?: StyleProps
  mobile?: StyleProps
}

export type WidgetNode = {
  id: string
  /** Editor metadata (Navigator): custom name, lock (no canvas select/drag/delete), hidden (not rendered on site). */
  label?: string
  locked?: boolean
  hidden?: boolean
  type: string
  props: Record<string, unknown>
  style?: ResponsiveStyle
  advanced?: AdvancedProps
  /** Nested sections for the container widget. */
  children?: SectionNode[]
}

export type ColumnNode = {
  id: string
  /** Editor metadata (Navigator): custom name, lock (no canvas select/drag/delete), hidden (not rendered on site). */
  label?: string
  locked?: boolean
  hidden?: boolean
  span: number
  tabletSpan?: number
  mobileSpan?: number
  style?: ResponsiveStyle
  advanced?: AdvancedProps
  widgets: WidgetNode[]
}

export type SectionNode = {
  id: string
  /** Editor metadata (Navigator): custom name, lock (no canvas select/drag/delete), hidden (not rendered on site). */
  label?: string
  locked?: boolean
  hidden?: boolean
  /** Set by the v1→v2 migration: keep the old fixed 12-column rendering exactly. */
  legacy?: boolean
  fullWidth?: boolean
  /** Break out of the boxed theme wrapper to the full viewport width (desktopWidth=full only). Default false. */
  fullBleed?: boolean
  /** Subtle repeating eslimi pattern over the section colour/gradient. Default off. */
  pattern?: SectionPattern
  style?: ResponsiveStyle
  advanced?: AdvancedProps
  columns: ColumnNode[]
}

/** opacity 0–100 (%, default 12), color (default #c9a45c), scale = tile px 24–400 (default 96). */
export type SectionPattern = { enabled?: boolean; opacity?: number; color?: string; scale?: number }

export type BuilderDocument = {
  version: 1 | typeof BUILDER_VERSION
  sections: SectionNode[]
  /** Extra CSS from an imported Elementor document. Node styles stay in `style`. */
  css?: string
  source?: string
  page_settings?: Record<string, unknown>
  /** Node CSS compiled at save/publish (see compile.ts). */
  compiled?: { v: number; bp: string; hash: string; css: string }
}

export type RuntimeContext = {
  /** Page language (multilingual pages); RTL unless an LTR language is set. */
  lang?: string | null
  siteName?: string
  logoUrl?: string | null
  productSlug?: string
  /** Blog post slug on single-post theme templates. */
  postSlug?: string
  categorySlug?: string
  /** Active storefront theme slug — drives DocumentView skin class. */
  themeSlug?: string | null
  /** Page/post title for the `page.title` dynamic tag (falls back to document.title). */
  pageTitle?: string
  /** Values for the `custom.field` dynamic tag (merged over product meta). */
  customFields?: Record<string, string>
  /** Published loop-item template rendered inside product grids. */
  loopDocument?: BuilderDocument
  /** CMS collection item on /c/<collection>/<item> (collection_item templates) — `item.*` dynamic tags. */
  collectionItem?: import("./dynamic").DynamicItem | null
  /** Server-fetched widget data (see server-prefetch.ts), keyed like the client hooks. */
  prefetch?: Record<string, unknown>
  /** Whitelisted URL query of the current request (e.g. `poem`, `occasion`) so widgets that read ?x= render on the server too. */
  query?: Record<string, string>
}

export type EditorApi = {
  selectedId: string | null
  onSelect: (id: string) => void
  onInline: (id: string, key: string, value: string) => void
  onDropNew: (columnId: string, index: number, type: string) => void
  onDropMove: (columnId: string, index: number, nodeId: string) => void
  onResize: (columnId: string, span: number) => void
  /** Right-click on a node in the canvas. */
  onContextMenu?: (id: string, x: number, y: number) => void
}

export const DND_WIDGET = "application/x-webino-widget"
export const DND_NODE = "application/x-webino-node"

export type FieldDef = (
  | { kind: "text" | "textarea" | "color" | "url"; key: string; label: string }
  | { kind: "number"; key: string; label: string; min?: number; max?: number }
  | { kind: "select"; key: string; label: string; options: { value: string; label: string; labelKey?: string }[] }
  | { kind: "switch"; key: string; label: string }
  /** Media library picker; stores the URL string. */
  | { kind: "media"; key: string; label: string; accept?: "image" | "video" | "all" }
  /** Icon picker; stores the icon key. */
  | { kind: "icon"; key: string; label: string; options: { value: string; label: string }[] }
  /** Link: URL string in `key`, plus `${key}NewTab` / `${key}Nofollow` booleans (backward compatible). */
  | { kind: "link"; key: string; label: string }
  | { kind: "slider"; key: string; label: string; min: number; max: number; step?: number; unit?: string; defaultValue?: number }
  | { kind: "date" | "time" | "datetime"; key: string; label: string }
  /** Array of objects; legacy `label|href` line strings are read through `parseRows`. */
  | { kind: "repeater"; key: string; label: string; fields: RepeaterSubField[] }
  /** «منوها» picker: stores a nav-menu slug; inspector edits the menu's items inline (same data as admin Menus). */
  | { kind: "nav-menu"; key: string; label: string }
) & { panel?: "content" | "design" | "settings"; labelKey?: string }

export type RepeaterSubField = { key: string; label: string; kind: "text" | "url" | "media" | "icon" | "textarea" | "select"; options?: { value: string; label: string }[] }

export type WidgetCategory = "layout" | "basic" | "content" | "media" | "commerce" | "chrome" | "parts"

export type WidgetDef = {
  type: string
  label: string
  category: WidgetCategory
  fields: FieldDef[]
  create: () => WidgetNode
}
