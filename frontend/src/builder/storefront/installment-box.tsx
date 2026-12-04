"use client"

import { useMemo } from "react"
import { useLocale } from "next-intl"

import { formatNumber, normalizeUiLocale } from "@/lib/locale"
import { useBuilderMoney } from "../money"
import "./installment-box.css"

export type InstallmentBoxOptions = {
  months: number
  title: string
  headline: string
  logos: Array<{ name: string; src: string }>
  button: string
  note: string
}

export function installmentOptions(props: Record<string, unknown> | undefined): InstallmentBoxOptions | null {
  if (!props || props.installment !== true) return null
  const str = (k: string) => (typeof props[k] === "string" ? (props[k] as string).trim() : "")
  const monthsRaw = Number(props.installmentMonths)
  const months = Number.isFinite(monthsRaw) && monthsRaw >= 2 ? Math.min(12, Math.round(monthsRaw)) : 4
  const logos = str("installmentLogos")
    .split("\n")
    .map((line) => line.split("|").map((s) => s.trim()))
    .filter(([name, src]) => name && src)
    .map(([name, src]) => ({ name, src }))
  return {
    months,
    title: str("installmentTitle") || "خرید اقساطی",
    headline: str("installmentHeadline") || "جیبت رو الان خالی نکن؛ قسطی بخر!",
    logos,
    button: str("installmentButton") || "افزودن اقساطی",
    note: str("installmentNote"),
  }
}

/** Installment box (timeline style): per-instalment amount, monthly due dates, gateway logos, add button. */
export function InstallmentBox({ options, amount, disabled, onAdd }: { options: InstallmentBoxOptions; amount: number; disabled?: boolean; onAdd: () => void }) {
  const money = useBuilderMoney()
  const locale = normalizeUiLocale(useLocale())
  const each = Math.ceil(amount / options.months)
  const dates = useMemo(() => {
    const fmt = new Intl.DateTimeFormat("fa-IR-u-ca-persian", { day: "numeric", month: "long" })
    const out: string[] = []
    for (let i = 0; i < options.months; i++) {
      if (i === 0) {
        out.push("امروز")
        continue
      }
      const d = new Date()
      d.setDate(d.getDate() + 30 * i)
      out.push(fmt.format(d))
    }
    return out
  }, [options.months])
  return (
    <div className="wib" role="group" aria-label={options.title}>
      <span className="wib__pill">{options.title}</span>
      <p className="wib__headline">{options.headline}</p>
      <p className="wib__each">
        هر قسط: <strong>{amount > 0 ? money(each) : "۰"}</strong>
        <small>({formatNumber(options.months, locale)} قسط)</small>
      </p>
      <ol className="wib__timeline" style={{ ["--wib-count" as string]: options.months }}>
        {dates.map((date, i) => (
          <li key={i} className={i === 0 ? "is-today" : ""}>
            <span className="wib__dot" aria-hidden />
            <span className="wib__date">{date}</span>
          </li>
        ))}
      </ol>
      {options.logos.length ? (
        <div className="wib__logos">
          {options.logos.map((logo) => (
            <span key={logo.name} className="wib__logo" title={logo.name}>
              {/* eslint-disable-next-line @next/next/no-img-element */}
              <img src={logo.src} alt={logo.name} loading="lazy" />
            </span>
          ))}
        </div>
      ) : null}
      <button type="button" className="wib__btn" disabled={disabled} onClick={onAdd}>
        {options.button}
      </button>
      {options.note ? <p className="wib__note">{options.note}</p> : null}
    </div>
  )
}
