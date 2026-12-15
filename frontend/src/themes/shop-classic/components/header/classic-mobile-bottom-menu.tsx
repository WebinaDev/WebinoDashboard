"use client"

import Link from "next/link"
import { usePathname } from "next/navigation"
import { useSyncExternalStore } from "react"

import { cartCount, subscribeCart } from "@/builder/cart"
import { useServerCart } from "@/builder/storefront/actions"

import { IconBag, IconGrid, IconHeart, IconHome, IconUser } from "./icons"

type BottomItem = { label: string; href: string; icon?: string }

const DEFAULT_ITEMS: BottomItem[] = [
  { label: "خانه", href: "/", icon: "home" },
  { label: "دسته‌ها", href: "/shop", icon: "grid" },
  { label: "علاقه‌مندی", href: "/wishlist", icon: "heart" },
  { label: "سبد", href: "/cart", icon: "cart" },
  { label: "حساب", href: "/account", icon: "user" },
]

function iconFor(key: string | undefined) {
  switch (key) {
    case "home":
      return <IconHome size={21} />
    case "grid":
      return <IconGrid size={21} />
    case "heart":
      return <IconHeart size={21} />
    case "cart":
      return <IconBag size={21} />
    case "user":
      return <IconUser size={21} />
    default:
      return <IconGrid size={21} />
  }
}

/** Mobile bottom navigation (reference: خانه / دسته‌ها / سبد / حساب). */
export function ClassicMobileBottomMenu({
  items,
  enabled = true,
}: {
  items?: BottomItem[]
  enabled?: boolean
}) {
  const pathname = usePathname() || "/"
  const localCount = useSyncExternalStore(subscribeCart, cartCount, () => 0)
  const { cart, auth } = useServerCart()
  const count = auth === "auth" ? (cart?.items ?? []).reduce((s, l) => s + l.quantity, 0) : localCount
  if (!enabled) return null
  const list = items?.length ? items : DEFAULT_ITEMS
  return (
    <nav className="sc-bottom-menu" aria-label="منوی پایین موبایل">
      {list.map((item, index) => {
        const href = item.href || "/"
        const active = pathname === href || (href !== "/" && pathname.startsWith(href))
        return (
          <Link
            key={`${href}-${index}`}
            href={href}
            className={active ? "is-active" : undefined}
            aria-current={active ? "page" : undefined}
          >
            <span className="sc-bottom-menu__icon">
              {iconFor(item.icon)}
              {item.icon === "cart" && count > 0 ? <b>{count.toLocaleString("fa-IR")}</b> : null}
            </span>
            <span>{item.label}</span>
          </Link>
        )
      })}
    </nav>
  )
}
