"use client"

import Link from "next/link"
import { LoginForm } from "@/components/login-04/login-form"
import { Img } from "@/builder/render/img"

import { IconBag, IconClock, IconShield, IconStar, IconTruck } from "../header/icons"

/* «کلاسیک» sign-in (P11) — the reference splits the screen in two: a branded
 * panel carrying the logo, a welcome line and the trust points, and a card with
 * the password/OTP form («ورود با رمز عبور» / «ورود با کد یکبار مصرف»). The
 * authentication itself stays on the shared LoginForm — only the shell changes. */

export function ClassicLoginPage({
  siteName,
  logo,
  next,
  loginImage,
  iconImage,
  title = "ورود | ثبت‌نام",
  intro = "برای ثبت سفارش و پیگیری آن‌ها وارد حساب کاربری خود شوید.",
}: {
  siteName: string
  logo: string
  next: string | null
  loginImage?: string
  iconImage?: string
  title?: string
  intro?: string
}) {
  return (
    <div className="sc-login">
      <div className="sc-container sc-login__grid">
        <aside className="sc-login__brand">
          {loginImage ? <Img src={loginImage} alt="" aria-hidden className="sc-login__brand-art" /> : null}
          <div className="sc-login__brand-inner">
            {iconImage ? <Img src={iconImage} alt="" aria-hidden className="sc-login__icon" /> : null}
            <Link href="/" className="sc-login__logo">
              {logo ? <Img src={logo} alt={siteName} className="sc-login__logo-img" /> : <span>{siteName}</span>}
            </Link>
            <h2>به {siteName || "فروشگاه ما"} خوش آمدید</h2>
            <p>{intro}</p>
            <ul className="sc-login__points">
              <li>
                <IconTruck size={16} />
                ارسال سریع به سراسر کشور
              </li>
              <li>
                <IconShield size={16} />
                ضمانت اصالت و سلامت کالا
              </li>
              <li>
                <IconClock size={16} />
                پشتیبانی هر روز هفته
              </li>
              <li>
                <IconStar size={16} filled />
                امتیاز و تخفیف باشگاه مشتریان
              </li>
            </ul>
          </div>
        </aside>

        <main className="sc-login__card">
          <div className="sc-login__head">
            <h1>{title}</h1>
            <p>{intro}</p>
          </div>
          <LoginForm preferOtp nextPath={next ?? undefined} className="w-full" />
          <div className="sc-login__foot">
            <Link href="/">بازگشت به فروشگاه</Link>
            <span className="sc-login__sep" aria-hidden="true" />
            <Link href="/pages/contact">نیاز به کمک دارید؟</Link>
          </div>
        </main>
      </div>
    </div>
  )
}

/** Section the builder uses when it renders the login page as a document. */
export function ClassicLoginWidget({ siteName = "", logo = "", next = null }: { siteName?: string; logo?: string; next?: string | null }) {
  return (
    <div className="sc-login-wrap">
      <ClassicLoginPage siteName={siteName} logo={logo} next={next} />
      <div className="sc-login__badge">
        <IconBag size={14} />
        ورود امن با شماره موبایل یا ایمیل
      </div>
    </div>
  )
}
