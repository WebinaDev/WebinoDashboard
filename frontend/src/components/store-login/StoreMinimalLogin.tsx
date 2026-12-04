"use client"

import Link from "next/link"
import { useEffect, useRef, useState, type FormEvent } from "react"

import { api, ApiError } from "@/lib/api"
import { getApiErrorMessage } from "@/lib/api-helpers"
import { useAuth } from "@/providers/AppProviders"
import "./store-login.css"

type LoginResult = { password_must_change?: boolean; data?: LoginResult }

function safeNext(raw: string | null): string {
  if (!raw || !raw.startsWith("/") || raw.startsWith("//")) return "/account"
  return raw
}

function toLatin(value: string): string {
  return value.replace(/[۰-۹]/g, (d) => String("۰۱۲۳۴۵۶۷۸۹".indexOf(d))).replace(/[٠-٩]/g, (d) => String("٠١٢٣٤٥٦٧٨٩".indexOf(d)))
}

function isMobile(value: string): boolean {
  return /^(\+98|0098|98|0)?9\d{9}$/.test(toLatin(value).replace(/[\s-]/g, ""))
}

/**
 * Minimal storefront sign-in: one field (email or mobile), then a one-time code when the store has OTP
 * enabled, with a small «ورود با رمز عبور؟» switch; otherwise straight to the password step.
 */
export function StoreMinimalLogin({
  siteName,
  logo,
  next,
  otpEnabled,
  otpLength = 5,
}: {
  siteName: string
  logo: string
  next: string | null
  otpEnabled: boolean
  otpLength?: number
}) {
  const { setAuthenticated } = useAuth()
  const [step, setStep] = useState<"id" | "otp" | "password">("id")
  const [identifier, setIdentifier] = useState("")
  const [code, setCode] = useState("")
  const [password, setPassword] = useState("")
  const [error, setError] = useState<string | null>(null)
  const [pending, setPending] = useState(false)
  const [resendIn, setResendIn] = useState(0)
  const card = useRef<HTMLDivElement>(null)
  const target = safeNext(next)

  useEffect(() => {
    if (!resendIn) return
    const id = window.setTimeout(() => setResendIn((s) => Math.max(0, s - 1)), 1000)
    return () => window.clearTimeout(id)
  }, [resendIn])

  // Soft step transition (GSAP, skipped for reduced motion).
  useEffect(() => {
    if (!card.current || window.matchMedia("(prefers-reduced-motion: reduce)").matches) return
    const el = card.current
    void import("gsap").then(({ gsap }) => gsap.fromTo(el.querySelectorAll(".wsl-anim"), { opacity: 0, y: 10 }, { opacity: 1, y: 0, duration: 0.4, stagger: 0.05, ease: "power2.out", clearProps: "opacity,transform" }))
  }, [step])

  const id = toLatin(identifier.trim())

  function fail(err: unknown, fallback: string) {
    if (err instanceof ApiError && err.status === 429) setError("تعداد تلاش‌ها زیاد شد؛ کمی بعد دوباره امتحان کن.")
    else setError(getApiErrorMessage(err) || fallback)
  }

  async function sendCode() {
    setPending(true)
    setError(null)
    try {
      await api("/api/v1/auth/send-otp", { method: "POST", json: { identifier: id, purpose: "login" }, skipAuthRedirect: true })
      setStep("otp")
      setCode("")
      setResendIn(60)
    } catch (err) {
      fail(err, "ارسال کد ناموفق بود.")
    } finally {
      setPending(false)
    }
  }

  async function onIdentifier(e: FormEvent) {
    e.preventDefault()
    if (!id) return
    if (otpEnabled && isMobile(id)) await sendCode()
    else {
      setError(null)
      setStep("password")
    }
  }

  async function onOtp(e: FormEvent) {
    e.preventDefault()
    setPending(true)
    setError(null)
    try {
      const result = await api<LoginResult>("/api/v1/auth/verify-otp", { method: "POST", json: { identifier: id, code: toLatin(code), purpose: "login", remember: true }, skipAuthRedirect: true })
      setAuthenticated(true)
      const body = result?.data ?? result
      window.location.assign(body?.password_must_change ? "/account/change-password" : target)
    } catch (err) {
      fail(err, "کد واردشده درست نیست.")
    } finally {
      setPending(false)
    }
  }

  async function onPassword(e: FormEvent) {
    e.preventDefault()
    setPending(true)
    setError(null)
    try {
      const result = await api<LoginResult>("/api/v1/auth/login", { method: "POST", json: { email: id, password }, skipAuthRedirect: true })
      setAuthenticated(true)
      const body = result?.data ?? result
      window.location.assign(body?.password_must_change ? "/account/change-password" : target)
    } catch (err) {
      fail(err, "ایمیل، موبایل یا رمز عبور درست نیست.")
    } finally {
      setPending(false)
    }
  }

  return (
    <div className="wsl" dir="rtl">
      <div className="wsl__glow" aria-hidden />
      <div ref={card} className="wsl__card">
        <Link href="/" className="wsl__brand wsl-anim" aria-label={siteName}>
          {/* eslint-disable-next-line @next/next/no-img-element */}
          {logo ? <img src={logo} alt={siteName} /> : <span className="wsl__mark">{siteName.slice(0, 1)}</span>}
        </Link>
        {step === "id" ? (
          <form onSubmit={onIdentifier} className="wsl__form">
            <h1 className="wsl-anim">ورود یا ثبت‌نام</h1>
            <p className="wsl__hint wsl-anim">ایمیل یا شماره موبایلت را وارد کن.</p>
            <label className="wsl__field wsl-anim">
              <span className="sr-only">ایمیل یا شماره موبایل</span>
              <input
                value={identifier}
                onChange={(e) => setIdentifier(e.target.value)}
                placeholder="ایمیل یا شماره موبایل"
                autoComplete="username"
                inputMode="email"
                dir="ltr"
                autoFocus
                required
              />
            </label>
            {error ? <p className="wsl__error" role="alert">{error}</p> : null}
            <button type="submit" className="wsl__btn wsl-anim" disabled={pending || !id}>
              {pending ? "لحظه‌ای صبر کن..." : "ادامه"}
            </button>
          </form>
        ) : null}
        {step === "otp" ? (
          <form onSubmit={onOtp} className="wsl__form">
            <h1 className="wsl-anim">کد تأیید</h1>
            <p className="wsl__hint wsl-anim">
              کد {otpLength} رقمی ارسال‌شده به <bdi dir="ltr">{id}</bdi> را وارد کن.
              <button type="button" className="wsl__link" onClick={() => setStep("id")}>ویرایش</button>
            </p>
            <label className="wsl__field wsl__field--code wsl-anim">
              <span className="sr-only">کد تأیید</span>
              <input
                value={code}
                onChange={(e) => setCode(toLatin(e.target.value).replace(/\D/g, "").slice(0, otpLength))}
                inputMode="numeric"
                autoComplete="one-time-code"
                dir="ltr"
                maxLength={otpLength}
                placeholder={"•".repeat(otpLength)}
                autoFocus
                required
              />
            </label>
            {error ? <p className="wsl__error" role="alert">{error}</p> : null}
            <button type="submit" className="wsl__btn wsl-anim" disabled={pending || code.length < otpLength}>
              {pending ? "در حال بررسی..." : "ورود"}
            </button>
            <div className="wsl__row wsl-anim">
              <button type="button" className="wsl__link" disabled={resendIn > 0 || pending} onClick={() => void sendCode()}>
                {resendIn > 0 ? `ارسال دوباره تا ${resendIn} ثانیه` : "ارسال دوباره کد"}
              </button>
              <button type="button" className="wsl__link wsl__link--tiny" onClick={() => { setError(null); setStep("password") }}>
                ورود با رمز عبور؟
              </button>
            </div>
          </form>
        ) : null}
        {step === "password" ? (
          <form onSubmit={onPassword} className="wsl__form">
            <h1 className="wsl-anim">رمز عبور</h1>
            <p className="wsl__hint wsl-anim">
              رمز حساب <bdi dir="ltr">{id}</bdi>
              <button type="button" className="wsl__link" onClick={() => setStep("id")}>ویرایش</button>
            </p>
            <label className="wsl__field wsl-anim">
              <span className="sr-only">رمز عبور</span>
              <input value={password} onChange={(e) => setPassword(e.target.value)} type="password" autoComplete="current-password" placeholder="رمز عبور" dir="ltr" autoFocus required />
            </label>
            {error ? <p className="wsl__error" role="alert">{error}</p> : null}
            <button type="submit" className="wsl__btn wsl-anim" disabled={pending || !password}>
              {pending ? "در حال ورود..." : "ورود"}
            </button>
            {otpEnabled && isMobile(id) ? (
              <div className="wsl__row wsl-anim">
                <button type="button" className="wsl__link wsl__link--tiny" onClick={() => void sendCode()}>ورود با کد یک‌بارمصرف</button>
              </div>
            ) : null}
          </form>
        ) : null}
      </div>
      <Link href="/" className="wsl__back">بازگشت به {siteName || "فروشگاه"}</Link>
    </div>
  )
}
