"use client"

import Link from "next/link"
import { useEffect, useState } from "react"

import { useCatalog } from "@/builder/storefront/use-catalog"
import { useBuilderMoney } from "@/builder/money"
import { useFooterMenuColumns } from "@/lib/nav-menus"

import { LinkOrAnchor, safeHref } from "../../lib/chrome"
import { IconChevronLeft, IconChevronRight, IconArrowUp, IconMail, IconPhone } from "../header/icons"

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
  installmentBadges: { title: string; image: string; href: string }[]
  showLatestProducts: boolean
  latestProductsTitle: string
  showBackToTop: boolean
  backToTopLabel: string
  showDeveloperCredit: boolean
  developerTitle: string
  developerName: string
  developerLogo: string
  developerLink: string
  copyrightYears: string
  copyrightText: string
  copyrightSub: string
}

function ServiceIcon({ icon }: { icon: string }) {
  return <span className={`sc-footer__svc-icon sc-footer__svc-icon--${icon || "badge"}`} aria-hidden="true" />
}

/**
 * Footer (reference `site-footer`): menus · latest/best products · call center ·
 * service strip · about + logo · back to top · trust symbols + socials ·
 * installment badges + copyright + developer credit.
 */
export function ClassicFooterClient(props: ClassicFooterClientProps) {
  const menuColumns = useFooterMenuColumns()
  const columns: FooterLinkColumn[] = menuColumns?.length
    ? menuColumns.map((col) => ({ title: col.title, links: col.items.map((it) => ({ label: it.label, href: it.url ?? "/" })) }))
    : props.linkColumns ?? DEFAULT_COLUMNS
  const catalog = useCatalog(6)
  const money = useBuilderMoney()
  const [showTop, setShowTop] = useState(false)

  useEffect(() => {
    const onScroll = () => setShowTop(window.scrollY > 420)
    onScroll()
    window.addEventListener("scroll", onScroll, { passive: true })
    return () => window.removeEventListener("scroll", onScroll)
  }, [])

  return (
    <footer className="sc-footer">
      <div className="sc-container">
        {/* 1 — link columns */}
        <div className="sc-footer__menus">
          {columns.map((col, i) => (
            <nav key={`${col.title}-${i}`} className="sc-footer__col" aria-label={col.title}>
              <h3 className="sc-footer__title">{col.title}</h3>
              <div className="sc-footer__links">
                {col.links.map((link) => (
                  <Link key={`${link.href}-${link.label}`} href={safeHref(link.href)}>
                    {link.label}
                  </Link>
                ))}
              </div>
            </nav>
          ))}
        </div>

        {/* 2 — best sellers / recently viewed. The heading is a Theme Setting; the
            literal below is only a fallback for a site that never opened it. */}
        {props.showLatestProducts && catalog.products.length ? (
          <section className="sc-footer__latest" aria-label={props.latestProductsTitle || "پرفروش ترین محصولات"}>
            <h3 className="sc-footer__title">{props.latestProductsTitle || "پرفروش ترین محصولات"}</h3>
            <ul>
              {catalog.products.slice(0, 5).map((product) => (
                <li key={product.slug}>
                  <Link href={`/product/${product.slug}`}>{product.name}</Link>
                  <span>{money(product.price)}</span>
                </li>
              ))}
            </ul>
          </section>
        ) : null}

        {/* 3 — call center + services */}
        <div className="sc-footer__center">
          <div className="sc-footer__call">
            <h3>{props.contactTitle}</h3>
            {props.contactTagline1 ? <p>{props.contactTagline1}</p> : null}
            {props.contactTagline2 ? <p>{props.contactTagline2}</p> : null}
            {props.supportPhone ? (
              <a href={`tel:${props.supportPhone.replace(/\s/g, "")}`} className="sc-footer__phone">
                <IconPhone size={17} />
                {props.supportPhone}
              </a>
            ) : null}
            {props.supportEmail ? (
              <a href={`mailto:${props.supportEmail}`} className="sc-footer__contact-row">
                <IconMail size={16} />
                {props.supportEmail}
              </a>
            ) : null}
            {props.address ? (
              <p className="sc-footer__address">{props.address}</p>
            ) : null}
            {props.supportHours ? <p className="sc-footer__tagline">{props.supportHours}</p> : null}
          </div>

          {props.services.length ? (
            <div className="sc-footer__services" aria-label="خدمات">
              {props.services.map((svc, i) => (
                <div key={`${svc.title}-${i}`} className="sc-footer__svc">
                  <ServiceIcon icon={svc.icon} />
                  <span>{svc.title}</span>
                </div>
              ))}
            </div>
          ) : null}
        </div>

        {/* 4 — about + logo */}
        <div className="sc-footer__about-row">
          <div className="sc-footer__about-brand">
            <Link href="/" aria-label={props.siteName}>
              {props.footerLogo || props.logoUrl ? (
                // eslint-disable-next-line @next/next/no-img-element
                <img src={props.footerLogo || props.logoUrl || ""} alt={props.siteName} loading="lazy" />
              ) : (
                <strong className="sc-footer__mark">{props.siteName}</strong>
              )}
            </Link>
          </div>
          {props.about ? (
            <p className="sc-footer__about">{props.about}</p>
          ) : null}
        </div>

        {/* 5 — trust symbols + socials */}
        <div className="sc-footer__trust">
          <div className="sc-footer__trust-col">
            <h3 className="sc-footer__title">{props.trustTitle}</h3>
            {props.trustText ? <p className="sc-footer__trust-text">{props.trustText}</p> : null}
            <div className="sc-footer__namad">
              {[props.namad.enamad, props.namad.samandehi, props.namad.ecommerce]
                .filter(Boolean)
                .map((html, i) => (
                  <span key={i} className="sc-footer__namad-item" dangerouslySetInnerHTML={{ __html: html }} />
                ))}
            </div>
          </div>
          {props.socials.length ? (
            <div className="sc-footer__social">
              <h3 className="sc-footer__title">{props.socialTitle}</h3>
              <ul>
                {props.socials.map((s) => (
                  <li key={s.key}>
                    <LinkOrAnchor href={s.href} className={`sc-footer__social-link sc-footer__social-link--${s.key}`} ariaLabel={s.label}>
                      <span className="sc-footer__social-letter">{s.label.slice(0, 1)}</span>
                      <span>{s.label}</span>
                    </LinkOrAnchor>
                  </li>
                ))}
              </ul>
            </div>
          ) : null}
        </div>

        {/* 6 — payment / installment badges */}
        {props.payments.length || props.installmentBadges.length ? (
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
            {props.installmentBadges.length ? (
              <div className="sc-footer__installments" aria-label="خرید اقساطی">
                {props.installmentBadges.map((b, i) => (
                  <LinkOrAnchor key={`${b.title}-${i}`} href={b.href} className="sc-footer__installment">
                    <span>
                      امکان خرید به صورت
                      <b>{b.title}</b>
                    </span>
                    {b.image ? (
                      // eslint-disable-next-line @next/next/no-img-element
                      <img src={b.image} alt={b.title} loading="lazy" />
                    ) : null}
                  </LinkOrAnchor>
                ))}
              </div>
            ) : null}
          </div>
        ) : null}

        {/* 7 — copyright + developer */}
        <div className="sc-footer__copy">
          <p>
            {props.copyrightText ||
              `تمامی حقوق مادی و معنوی این وب‌سایت متعلق به ${props.siteName} است.`}
            {props.copyrightYears ? <span className="sc-footer__years"> {props.copyrightYears}</span> : null}
          </p>
          {props.copyrightSub ? <p className="sc-footer__copy-sub">{props.copyrightSub}</p> : null}
          {props.showDeveloperCredit ? (
            <p className="sc-footer__dev">
              {/* `developer_logo` was editable and reached the footer config but was
                  never drawn, so an uploaded credit mark silently vanished. The image
                  is the logo; the name stays as its alt text for screen readers and for
                  the case where the URL is broken. */}
              {props.developerLogo ? (
                <a href={props.developerLink} aria-label={props.developerName}>
                  {/* eslint-disable-next-line @next/next/no-img-element -- merchant-supplied, any host */}
                  <img className="sc-footer__dev-logo" src={props.developerLogo} alt={props.developerName} loading="lazy" />
                </a>
              ) : (
                <a href={props.developerLink}>{props.developerName}</a>
              )}
            </p>
          ) : null}
        </div>
      </div>

      {props.showBackToTop ? (
        <button
          type="button"
          className={`sc-footer__top ${showTop ? "is-on" : ""}`}
          aria-label={props.backToTopLabel}
          onClick={() => window.scrollTo({ top: 0, behavior: "smooth" })}
        >
          <IconArrowUp size={18} />
          <span>{props.backToTopLabel}</span>
        </button>
      ) : null}
    </footer>
  )
}
