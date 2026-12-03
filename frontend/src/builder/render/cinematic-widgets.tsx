"use client"

import "./cinematic-widgets.css"

/* Cinematic storefront widgets: text/link marquee ticker and a size-guide modal (image + measurement table). */

import { useEffect, useRef, useState } from "react"

import { optImg } from "@/lib/image-url"

import { parseRows, propBool, propNum, propStr } from "../props"
import type { WidgetNode } from "../types"
import { Img } from "./img"

function safeHref(href: string): string {
  const h = href.trim()
  if (!h) return ""
  if (h.startsWith("/") || h.startsWith("#") || /^https?:\/\//i.test(h) || /^(mailto|tel):/i.test(h)) return h
  return ""
}

function safeMedia(src: string): string {
  const s = src.trim()
  return /^(https?:\/\/|\/)/.test(s) && !s.startsWith("//") ? s : ""
}

const SEPARATORS: Record<string, string> = { dot: "●", star: "✦", slash: "/", heart: "♥", none: "" }

export function MarqueeWidget({ widget }: { widget: WidgetNode }) {
  const p = widget.props
  const items = parseRows(p.items, ["text", "href"]).filter((r) => r.text)
  const sepKey = propStr(p, "separator", "star")
  const sep = SEPARATORS[sepKey] ?? SEPARATORS.star
  const tone = propStr(p, "tone", "dark")
  const size = ["s", "m", "l"].includes(propStr(p, "size", "m")) ? propStr(p, "size", "m") : "m"
  const duration = Math.min(120, Math.max(8, propNum(p, "duration", 30)))
  const cls = [
    "wb-marquee",
    `wb-marquee--${size}`,
    `wb-marquee--tone-${["dark", "accent", "blush", "clear"].includes(tone) ? tone : "dark"}`,
    propStr(p, "direction", "start") === "end" ? "wb-marquee--end" : "",
    propBool(p, "pauseOnHover", true) ? "wb-marquee--pause" : "",
    propBool(p, "outline", false) ? "wb-marquee--outline" : "",
  ].filter(Boolean).join(" ")
  if (!items.length) return null
  const group = (hidden: boolean) => (
    <div className="wb-marquee__group" aria-hidden={hidden || undefined}>
      {items.map((it, i) => {
        const href = safeHref(it.href)
        return (
          <span key={i} className="flex items-center" style={{ gap: "var(--wb-mq-gap)" }}>
            {href ? <a className="wb-marquee__item" href={href}>{it.text}</a> : <span className="wb-marquee__item">{it.text}</span>}
            {sep ? <span className="wb-marquee__sep" aria-hidden>{sep}</span> : null}
          </span>
        )
      })}
    </div>
  )
  return (
    <div className={cls} style={{ ["--wb-mq-dur" as string]: `${duration}s` }} role="marquee">
      <div className="wb-marquee__track">
        {group(false)}
        {group(true)}
      </div>
    </div>
  )
}

export function SizeGuideWidget({ widget }: { widget: WidgetNode }) {
  const p = widget.props
  const [open, setOpen] = useState(false)
  const closeRef = useRef<HTMLButtonElement | null>(null)
  const cols = propStr(p, "columns", "اندازه|دور سینه|قد لباس|سرشانه + آستین").split("|").map((c) => c.trim()).filter(Boolean)
  const rows = parseRows(p.rows, ["c1", "c2", "c3", "c4"]).filter((r) => r.c1)
  const image = safeMedia(propStr(p, "image"))
  const title = propStr(p, "title", "راهنمای انتخاب اندازه")
  useEffect(() => {
    if (!open) return
    const prev = document.body.style.overflow
    document.body.style.overflow = "hidden"
    const onKey = (e: KeyboardEvent) => { if (e.key === "Escape") setOpen(false) }
    window.addEventListener("keydown", onKey)
    closeRef.current?.focus()
    return () => { window.removeEventListener("keydown", onKey); document.body.style.overflow = prev }
  }, [open])
  return (
    <>
      <button type="button" className="wb-sg__btn" onClick={() => setOpen(true)} aria-haspopup="dialog">
        <span aria-hidden>📏</span>
        {propStr(p, "triggerLabel", "راهنمای سایز")}
      </button>
      {open ? (
        <div className="wb-sg__overlay" onClick={() => setOpen(false)}>
          <div className="wb-sg__dialog" role="dialog" aria-modal="true" aria-label={title} onClick={(e) => e.stopPropagation()}>
            <button ref={closeRef} type="button" className="wb-sg__close" onClick={() => setOpen(false)} aria-label="بستن">✕</button>
            <h3 className="wb-sg__title">{title}</h3>
            {propStr(p, "intro") ? <p className="wb-sg__intro">{propStr(p, "intro")}</p> : null}
            {image ? <Img {...optImg(image)} alt={propStr(p, "imageAlt", title)} className="wb-sg__img" /> : null}
            {rows.length ? (
              <table className="wb-sg__table">
                <thead><tr>{cols.map((c, i) => <th key={i}>{c}</th>)}</tr></thead>
                <tbody>
                  {rows.map((r, i) => (
                    <tr key={i}>
                      {cols.map((_, j) => <td key={j}>{r[`c${j + 1}`] ?? ""}</td>)}
                    </tr>
                  ))}
                </tbody>
              </table>
            ) : null}
            {propStr(p, "note") ? <p className="wb-sg__note">{propStr(p, "note")}</p> : null}
          </div>
        </div>
      ) : null}
    </>
  )
}
