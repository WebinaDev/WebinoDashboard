import Link from "next/link"
import type { ReactNode } from "react"

import type { ClassicThemeSettings } from "@/kernel/theme-types"

export type ClassicNavLink = { label: string; href: string }

export const CLASSIC_NAV: ClassicNavLink[] = [
  { label: "خانه", href: "/" },
  { label: "فروشگاه", href: "/shop" },
  { label: "مجله", href: "/blog" },
  { label: "سوالات متداول", href: "/pages/faq" },
  { label: "تماس با ما", href: "/pages/contact" },
  { label: "درباره ما", href: "/pages/about" },
]

/** `«label|/href» per line` → links (builder widgets store menus as text). */
export function parseLinks(raw: unknown, fallback: ClassicNavLink[] = CLASSIC_NAV): ClassicNavLink[] {
  if (typeof raw !== "string" || !raw.trim()) return fallback
  const links = raw
    .split("\n")
    .map((line) => line.trim())
    .filter(Boolean)
    .map((line) => {
      const [label, href] = line.split("|").map((s) => s.trim())
      return { label: label || href || "", href: href || "/" }
    })
    .filter((l) => l.label)
  return links.length ? links : fallback
}

export function safeHref(href: string | null | undefined): string {
  const value = (href ?? "").trim()
  if (!value) return "#"
  if (value.startsWith("/") || value.startsWith("#")) return value
  return "#"
}

export function isExternal(href: string | null | undefined): boolean {
  return Boolean(href && /^(https?:)?\/\//i.test(href.trim()))
}

export function LinkOrAnchor({
  href,
  className,
  children,
  ariaLabel,
}: {
  href: string | null | undefined
  className?: string
  children: ReactNode
  ariaLabel?: string
}) {
  if (isExternal(href)) {
    return (
      <a href={href ?? "#"} className={className} aria-label={ariaLabel} target="_blank" rel="noreferrer">
        {children}
      </a>
    )
  }
  return (
    <Link href={safeHref(href)} className={className} aria-label={ariaLabel}>
      {children}
    </Link>
  )
}

export type ClassicFooterSettings = NonNullable<ClassicThemeSettings["footer"]>
export type ClassicHeaderSettings = NonNullable<ClassicThemeSettings["header"]>

/** Generic — any object section that might not exist on older tenants. */
export function objectSection<T extends object>(raw: unknown): Partial<T> {
  return (raw && typeof raw === "object" && !Array.isArray(raw) ? raw : {}) as Partial<T>
}
