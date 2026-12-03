"use client"

import { useEffect } from "react"

export function VividMotion() {
  useEffect(() => {
    if (window.matchMedia("(prefers-reduced-motion: reduce)").matches) return
    if (!("IntersectionObserver" in window)) return

    let active = true
    const observer = new IntersectionObserver((entries) => {
      for (const entry of entries) {
        if (!entry.isIntersecting) continue
        observer.unobserve(entry.target)
        void import("gsap").then(({ gsap }) => {
          if (!active || !entry.target.isConnected) return
          gsap.fromTo(entry.target, { opacity: 0, y: 20 }, {
            opacity: 1,
            y: 0,
            duration: 0.65,
            ease: "power2.out",
            clearProps: "opacity,transform",
          })
        })
      }
    }, { threshold: 0.08 })

    document.querySelectorAll(".sf-skin-vivid .sf-main .wb-section-stack > section").forEach((section) => observer.observe(section))
    return () => {
      active = false
      observer.disconnect()
    }
  }, [])

  return null
}
