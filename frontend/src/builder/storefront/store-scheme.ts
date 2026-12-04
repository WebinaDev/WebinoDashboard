"use client"

import { useCallback, useSyncExternalStore } from "react"

/**
 * Storefront light/dark scheme (independent of the dashboard's next-themes `html.dark`).
 * Stored per browser in localStorage and applied as data-sf-scheme on every .sf-shell;
 * STORE_SCHEME_BOOT applies it before first paint so there is no flash.
 */
export const STORE_SCHEME_KEY = "wb_sf_scheme"

export const STORE_SCHEME_BOOT = `(function(){try{var v=localStorage.getItem("${STORE_SCHEME_KEY}");if(v!=="dark"&&v!=="light")return;var s=document.currentScript&&document.currentScript.parentElement;if(s)s.setAttribute("data-sf-scheme",v);document.documentElement.setAttribute("data-sf-scheme",v)}catch(e){}})()`

const EVT = "wb-sf-scheme"

function current(): "light" | "dark" {
  if (typeof document === "undefined") return "light"
  const shell = document.querySelector(".sf-shell[data-sf-scheme]")
  return shell?.getAttribute("data-sf-scheme") === "dark" ? "dark" : "light"
}

function subscribe(cb: () => void) {
  window.addEventListener(EVT, cb)
  window.addEventListener("storage", cb)
  return () => {
    window.removeEventListener(EVT, cb)
    window.removeEventListener("storage", cb)
  }
}

export function setStoreScheme(next: "light" | "dark") {
  document.querySelectorAll(".sf-shell").forEach((el) => el.setAttribute("data-sf-scheme", next))
  document.documentElement.setAttribute("data-sf-scheme", next)
  try {
    localStorage.setItem(STORE_SCHEME_KEY, next)
  } catch {
    /* private mode */
  }
  window.dispatchEvent(new Event(EVT))
}

export function useStoreScheme(): { dark: boolean; toggle: () => void } {
  const scheme = useSyncExternalStore(subscribe, current, () => "light" as const)
  const toggle = useCallback(() => setStoreScheme(current() === "dark" ? "light" : "dark"), [])
  return { dark: scheme === "dark", toggle }
}
