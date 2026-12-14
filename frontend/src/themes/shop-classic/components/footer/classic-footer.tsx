import type { SiteBranding } from "@/kernel/theme-types"

import { loadShopClassicSettings, section } from "../../lib/settings"
import { type ClassicFooterSettings } from "../../lib/chrome"
import { ClassicFooterClient } from "./classic-footer-client"

/**
 * «کلاسیک» footer — server wrapper. All copy/badges/socials come from Theme
 * Settings (`appearance.footer`) with the reference Persian copy as defaults, so a
 * new site already looks complete before anyone touches the settings panel.
 */
export async function ClassicFooter({
  siteName,
  branding,
}: {
  siteName: string
  branding?: Partial<SiteBranding> | null
}) {
  const settings = await loadShopClassicSettings()
  const footer = section<ClassicFooterSettings>(settings, "footer")
  const year = String(new Date().getFullYear())
  const years = String(footer.copyright_years ?? "").trim() || year

  const socials = [
    { key: "instagram", label: "اینستاگرام", href: footer.social_instagram },
    { key: "telegram", label: "تلگرام", href: footer.social_telegram },
    { key: "whatsapp", label: "واتساپ", href: footer.social_whatsapp },
    { key: "twitter", label: "توییتر", href: footer.social_twitter },
    { key: "facebook", label: "فیسبوک", href: footer.social_facebook },
    { key: "bale", label: "بله", href: footer.social_bale },
    { key: "eitaa", label: "ایتا", href: footer.social_eitaa },
    { key: "rubika", label: "روبیکا", href: footer.social_rubika },
    { key: "soroush", label: "سروش", href: footer.social_soroush },
    { key: "igap", label: "آی‌گپ", href: footer.social_igap },
  ].filter((s) => String(s.href ?? "").trim())

  // Service badges are promises about *this* store (delivery speed, return
  // window, authenticity). There is no honest default, so an unset list renders
  // no badge row; the client already guards with `services.length`. The merchant
  // adds their own from «تنظیمات قالب» → فوتر → نشان‌های خدمات.
  const services = (Array.isArray(footer.service_badges) ? footer.service_badges : [])
    .map((s) => ({
      title: String(s.title ?? ""),
      text: String(s.text ?? ""),
      icon: String(s.icon ?? "badge"),
    }))
    .filter((s) => s.title || s.text)

  const linkColumns = (footer.footer_links ?? [])
    .map((col) => ({
      title: String(col.title ?? ""),
      links: (col.links ?? []).map((l) => ({ label: String(l.label ?? ""), href: String(l.href ?? "/") })),
    }))
    .filter((col) => col.links.length)

  return (
    <ClassicFooterClient
      siteName={siteName}
      logoUrl={branding?.logo_url ?? null}
      footerLogo={String(footer.footer_logo ?? "").trim() || null}
      about={String(footer.about ?? "").trim()}
      contactTitle={String(footer.contact_title ?? "").trim() || "مرکز تماس مشتریان"}
      contactTagline1={String(footer.contact_tagline_1 ?? "").trim()}
      contactTagline2={String(footer.contact_tagline_2 ?? "").trim()}
      supportPhone={String(footer.support_phone ?? "").trim()}
      supportEmail={String(footer.support_email ?? "").trim()}
      supportEmailTitle={String(footer.support_email_title ?? "").trim() || "ایمیل پشتیبانی"}
      supportHours={String(footer.support_hours ?? "").trim()}
      address={String(footer.address ?? "").trim()}
      addressTitle={String(footer.address_title ?? "").trim() || "آدرس"}
      socialTitle={String(footer.social_title ?? "").trim() || "ما در شبکه‌های اجتماعی"}
      socials={socials.map((s) => ({ key: s.key, label: s.label, href: String(s.href) }))}
      services={services}
      linkColumns={linkColumns.length ? linkColumns : undefined}
      trustTitle={String(footer.trust_title ?? "").trim() || "چگونه به ما اعتماد کنید"}
      trustText={String(footer.trust_text ?? "").trim()}
      namad={{
        enamad: String(footer.enamad_html ?? "").trim(),
        samandehi: String(footer.samandehi_html ?? "").trim(),
        ecommerce: String(footer.ecommerce_badge_html ?? "").trim(),
      }}
      payments={(footer.payment_methods ?? []).map((p) => ({
        title: String(p.title ?? p.label ?? ""),
        image: String(p.image ?? ""),
        href: String(p.href ?? ""),
      }))}
      installmentBadges={(footer.installment_badges ?? []).map((b) => ({
        title: String(b.title ?? b.label ?? ""),
        image: String(b.image ?? ""),
        href: String(b.href ?? ""),
      }))}
      showLatestProducts={footer.show_latest_products !== false}
      latestProductsTitle={footer.latest_products_title || ""}
      showBackToTop={footer.show_back_to_top !== false}
      backToTopLabel={String(footer.back_to_top_label ?? "").trim() || "برگشت به بالا"}
      showDeveloperCredit={footer.show_developer_credit !== false}
      developerTitle={String(footer.developer_title ?? "").trim() || "طراحی و توسعه توسط"}
      developerName={String(footer.developer_name ?? "").trim() || "توسعه کسب و کار وبینا"}
      developerLink={String(footer.developer_link ?? "").trim() || "https://webina.dev"}
      developerLogo={String(footer.developer_logo ?? "").trim()}
      copyrightYears={years}
      copyrightText={String(footer.copyright ?? "").trim()}
      copyrightSub={String(footer.copyright_sub ?? "").trim()}
    />
  )
}
