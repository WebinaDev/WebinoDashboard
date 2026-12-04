"use client"

import { useEffect } from "react"

/**
 * Vivid skin motion (GSAP, lazy-loaded; skipped entirely for prefers-reduced-motion):
 * section reveals, staggered product/blog cards, first-section hero intro and a header that tightens on scroll.
 */
export function VividMotion() {
  useEffect(() => {
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return
    if (!("IntersectionObserver" in window)) return

    let active = true
    const cleanups: Array<() => void> = []
    void import("gsap").then(({ gsap }) => {
      if (!active) return
      const seen = new WeakSet<Element>()

      const sectionObserver = new IntersectionObserver((entries) => {
        for (const entry of entries) {
          if (!entry.isIntersecting) continue
          sectionObserver.unobserve(entry.target)
          gsap.fromTo(entry.target, { opacity: 0, y: 28 }, { opacity: 1, y: 0, duration: 0.7, ease: "power3.out", clearProps: "opacity,transform" })
        }
      }, { threshold: 0.06 })

      // Cards: batch the ones entering together into one stagger.
      let pending: Element[] = []
      let raf = 0
      const flush = () => {
        raf = 0
        const batch = pending
        pending = []
        if (batch.length) gsap.fromTo(batch, { opacity: 0, y: 24, scale: 0.98 }, { opacity: 1, y: 0, scale: 1, duration: 0.55, ease: "power2.out", stagger: 0.07, clearProps: "opacity,transform" })
      }
      const cardObserver = new IntersectionObserver((entries) => {
        for (const entry of entries) {
          if (!entry.isIntersecting) continue
          cardObserver.unobserve(entry.target)
          pending.push(entry.target)
        }
        if (pending.length && !raf) raf = requestAnimationFrame(flush)
      }, { threshold: 0.1 })

      const scan = () => {
        const sections = document.querySelectorAll(".sf-skin-vivid .wb-section-stack > section")
        sections.forEach((section, index) => {
          if (seen.has(section)) return
          seen.add(section)
          const inMain = section.closest(".sf-main")
          if (!inMain) return
          if (index === 0) {
            // Hero intro: headline, copy and buttons rise in sequence.
            const parts = section.querySelectorAll("h1, h2, p, a, img, video")
            if (parts.length) gsap.fromTo(parts, { opacity: 0, y: 22 }, { opacity: 1, y: 0, duration: 0.8, ease: "power3.out", stagger: 0.06, clearProps: "opacity,transform" })
            return
          }
          sectionObserver.observe(section)
        })
        document.querySelectorAll(".sf-skin-vivid .sf-product-card, .sf-skin-vivid .sf-blog-slide, .sf-skin-vivid .wbx-blog-card").forEach((card) => {
          if (seen.has(card)) return
          seen.add(card)
          cardObserver.observe(card)
        })
      }
      scan()
      // Client-fetched widgets (carousels, grids) mount later: rescan on DOM changes, throttled.
      let timer = 0
      const mo = new MutationObserver(() => {
        if (timer) return
        timer = window.setTimeout(() => {
          timer = 0
          scan()
        }, 200)
      })
      mo.observe(document.body, { childList: true, subtree: true })

      // Header tightens after the first screen of scrolling.
      const header = document.querySelector<HTMLElement>(".sf-skin-vivid .sf-store-header")
      let tight = false
      const onScroll = () => {
        if (!header) return
        const next = window.scrollY > 80
        if (next === tight) return
        tight = next
        header.classList.toggle("is-scrolled", next)
      }
      window.addEventListener("scroll", onScroll, { passive: true })

      cleanups.push(() => {
        sectionObserver.disconnect()
        cardObserver.disconnect()
        mo.disconnect()
        window.removeEventListener("scroll", onScroll)
        if (raf) cancelAnimationFrame(raf)
        if (timer) window.clearTimeout(timer)
      })
    })
    return () => {
      active = false
      cleanups.forEach((fn) => fn())
    }
  }, [])

  return null
}
