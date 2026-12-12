"use client"

import Link from "next/link"

import { useFooterMenuColumns } from "@/lib/nav-menus"

import { LinkOrAnchor, safeHref } from "../../lib/chrome"
import { IconCard, IconChevronLeft, IconMail, IconShield, IconTruck } from "../header/icons"

type FooterLinkColumn = { title: string; links: { label: string; href: string }[] }

const DEFAULT_COLUMNS: FooterLinkColumn[] = [
  {
    title: "دسترسی های سریع",
    links: [
      { label: "حساب کاربری من", href: "/account" },
      { label: "سبد خرید", href: "/cart" },
      { label: "پیگیری سفارش", href: "/order-tracking" },
      { label: "سوالات متداول", href: "/pages/faq" },
      { label: "تماس با ما", href: "/pages/contact" },
      { label: "درباره ما", href: "/pages/about" },
      { label: "شرایط و قوانین", href: "/pages/terms" },
    ],
  },
  {
    title: "راهنمای مشتریان",
    links: [
      { label: "روش‌های پرداخت", href: "/pages/payment" },
      { label: "روش‌های ارسال", href: "/pages/shipping" },
      { label: "ضمانت و بازگشت کالا", href: "/pages/returns" },
      { label: "حریم خصوصی", href: "/pages/privacy" },
      { label: "مجله", href: "/blog" },
    ],
  },
]

function serviceIcon(kind: string) {
  switch (kind) {
    case "truck":
      return <IconTruck size={26} />
    case "card":
      return <IconCard size={26} />
    case "shield":
      return <IconShield size={26} />
    default:
      return <IconShield size={26} />
  }
}

export type ClassicFooterClientProps = {
  siteName: string
  logoUrl: string | null
  footerLogo: string | null
  about: string
  contactTitle: string
  contactTagline1: string
  contactTagline2: string
  supportPhone: string
  supportEmail: string
  supportEmailTitle: string
  supportHours: string
  address: string
  addressTitle: string
  socialTitle: string
  socials: { key: string; label: string; href: string }[]
  services: { title: string; text: string; icon: string }[]
  linkColumns?: FooterLinkColumn[]
  trustTitle: string
  trustText: string
  namad: { enamad: string; samandehi: string; ecommerce: string }
  payments: { title: string; image: string; href: string }[]
  showDeveloperCredit: boolean
  developerTitle: string
  developerName: string
  developerLink: string
  copyrightYears: string
  copyrightText: string
  copyrightSub: string
}

export function ClassicFooterClient(props: ClassicFooterClientProps) {
  const menuColumns = useFooterMenuColumns()
  const columns: FooterLinkColumn[] = menuColumns?.length
    ? menuColumns.map((col) => ({
        title: col.title,
        links: col.items.map((it) => ({ label: it.label, href: it.url ?? "/" })),
      }))
    : props.linkColumns ?? DEFAULT_COLUMNS

  return (
    <footer className="sc-footer">
      <div className="sc-container">
        {props.services.length ? (
          <div className="sc-footer__services">
            {props.services.map((s, i) => (
              <div key={`${s.title}-${i}`} className="sc-footer__service">
                <span className="sc-footer__service-icon">{serviceIcon(s.icon)}</span>
                <div>
                  <strong>{s.title}</strong>
                  {s.text ? <span>{s.text}</span> : null}
                </div>
              </div>
            ))}
          </div>
        ) : null}

        <div className="sc-footer__board">
          <div className="sc-footer__brand-col">
            <Link href="/" className="sc-footer__logo" aria-label={props.siteName}>
              {props.footerLogo || props.logoUrl ? (
                // eslint-disable-next-line @next/next/no-img-element
                <img src={props.footerLogo || props.logoUrl || ""} alt={props.siteName} loading="lazy" />
              ) : (
                <strong className="sc-footer__mark">{props.siteName}</strong>
              )}
            </Link>
            {props.about ? <p className="sc-footer__about">{props.about}</p> : null}
            {props.socials.length ? (
              <div className="sc-footer__social">
                <span>{props.socialTitle}</span>
                <div>
                  {props.socials.map((s) => (
                    <LinkOrAnchor key={s.key} href={s.href} className="sc-footer__social-link" ariaLabel={s.label}>
                      <span className="sc-footer__social-letter" title={s.label}>
                        {s.label.slice(0, 1)}
                      </span>
                    </LinkOrAnchor>
                  ))}
                </div>
              </div>
            ) : null}
          </div>

          {columns.map((col, i) => (
            <nav key={`${col.title}-${i}`} className="sc-footer__col" aria-label={col.title}>
              <h3 className="sc-footer__title">{col.title}</h3>
              <div className="sc-footer__links">
                {col.links.map((link) => (
                  <Link key={`${link.href}-${link.label}`} href={safeHref(link.href)}>
                    <IconChevronLeft size={13} />
                    {link.label}
                  </Link>
                ))}
              </div>
            </nav>
          ))}

          <div className="sc-footer__col sc-footer__col--contact">
            <h3 className="sc-footer__title">{props.contactTitle}</h3>
            {props.contactTagline1 ? <p className="sc-footer__tagline">{props.contactTagline1}</p> : null}
            {props.contactTagline2 ? <p className="sc-footer__tagline">{props.contactTagline2}</p> : null}
            {props.supportPhone ? (
              <a href={`tel:${props.supportPhone.replace(/\s/g, "")}`} className="sc-footer__phone">
                {props.supportPhone}
              </a>
            ) : null}
            {props.supportEmail ? (
              <a href={`mailto:${props.supportEmail}`} className="sc-footer__contact-row">
                <IconMail size={16} />
                <span>
                  {props.supportEmailTitle}: {props.supportEmail}
                </span>
              </a>
            ) : null}
            {props.supportHours ? <p className="sc-footer__tagline">{props.supportHours}</p> : null}
            {props.address ? (
              <p className="sc-footer__address">
                <b>{props.addressTitle}:</b> {props.address}
              </p>
            ) : null}
          </div>
        </div>

        {props.payments.length || props.namad.enamad || props.namad.samandehi || props.namad.ecommerce ? (
          <div className="sc-footer__badges">
            {props.payments.length ? (
              <div className="sc-footer__payments" aria-label="روش‌های پرداخت">
                {props.payments.map((p, i) => (
                  <LinkOrAnchor key={`${p.title}-${i}`} href={p.href} className="sc-footer__payment">
                    {p.image ? (
                      // eslint-disable-next-line @next/next/no-img-element
                      <img src={p.image} alt={p.title} loading="lazy" />
                    ) : (
                      <span>{p.title}</span>
                    )}
                  </LinkOrAnchor>
                ))}
              </div>
            ) : null}
            <div className="sc-footer__namad" aria-label={props.trustTitle}>
              {[props.namad.enamad, props.namad.samandehi, props.namad.ecommerce]
                .filter(Boolean)
                .map((html, i) => (
                  <span key={i} className="sc-footer__namad-item" dangerouslySetInnerHTML={{ __html: html }} />
                ))}
            </div>
          </div>
        ) : null}

        <div className="sc-footer__copy">
          <p>
            {props.copyrightText
              ? props.copyrightText
              : `© ${props.copyrightYears} — تمامی حقوق مادی و معنوی این وب‌سایت متعلق به ${props.siteName} است.`}
          </p>
          {props.copyrightSub ? <p className="sc-footer__copy-sub">{props.copyrightSub}</p> : null}
          {props.showDeveloperCredit ? (
            <p className="sc-footer__dev">
              {props.developerTitle} <a href={props.developerLink}>{props.developerName}</a>
            </p>
          ) : null}
        </div>
      </div>
    </footer>
  )
}
