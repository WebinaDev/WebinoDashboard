import type { Metadata, Viewport } from "next"
import { headers } from "next/headers"
import { NextIntlClientProvider, type AbstractIntlMessages } from "next-intl"

import enMessages from "../../messages/en.json"
import faMessages from "../../messages/fa.json"

import { readRequestLocale } from "@/lib/request-locale"
import { yekanBakh } from "@/lib/fonts/yekan-bakh"
import { htmlDir } from "@/lib/locale"
import { requestPageLang } from "@/builder/page-lang"
import { getApiOrigin } from "@/lib/api-origin"
import { AppProviders } from "@/providers/AppProviders"
import { QueryProvider } from "@/providers/QueryProvider"

import "./globals.css"

export const metadata: Metadata = {
  title: "Webino Dashboard",
  description: "Modular business dashboard",
  icons: {
    icon: [{ url: "/brand/favicon.png", type: "image/png" }],
    apple: "/brand/apple-touch-icon.png",
  },
}

export const viewport: Viewport = {
  width: "device-width",
  initialScale: 1,
  themeColor: [
    { media: "(prefers-color-scheme: light)", color: "#fdfbf5" },
    { media: "(prefers-color-scheme: dark)", color: "#171717" },
  ],
}

const messageCatalog = {
  fa: faMessages,
  en: enMessages,
} as const

/**
 * Named date/number formats for `useFormatter`. The app formats through its own
 * helpers (Intl.NumberFormat / Intl.DateTimeFormat wrappers), so the catalogue is
 * empty — it is passed to NextIntlClientProvider purely so the provider does not
 * ask next-intl for a config file it will never find in the standalone build.
 */
const UI_FORMATS = {}

/** Dashboard-only namespaces never read by storefront/theme code; left out of public pages' HTML. */
const ADMIN_ONLY_NAMESPACES = ["cafe_admin", "reports", "orders_admin", "users_admin", "content_admin", "pos_admin"] as const

function isAdminPath(path: string): boolean {
  return /^\/(dashboard|admin|setup|login|account)(\/|$|\?)/.test(path)
}

export default async function RootLayout({
  children,
}: Readonly<{
  children: React.ReactNode
}>) {
  // A builder page with its own language (e.g. an English page on a Persian site) sets <html lang/dir> and the UI catalogue.
  const pageLang = await requestPageLang()
  const locale = pageLang?.uiLocale ?? (await readRequestLocale())
  const path = (await headers()).get("x-webino-path") ?? ""
  const fullMessages = messageCatalog[locale] as AbstractIntlMessages
  const messages = isAdminPath(path)
    ? fullMessages
    : Object.fromEntries(Object.entries(fullMessages).filter(([k]) => !(ADMIN_ONLY_NAMESPACES as readonly string[]).includes(k)))
  const dir = pageLang?.dir ?? htmlDir(locale)
  const apiOrigin = getApiOrigin()
  // Pass locale/messages/formats/now/timeZone explicitly so
  // NextIntlClientProviderServer never falls back to a next-intl config lookup
  // (getLocale/getMessages/getFormats/getNow/getTimeZone all go through
  // `next-intl/config`, which requires the next-intl plugin + i18n/request.ts,
  // and those break Docker standalone). next-intl 4 added `formats` to that
  // fallback list: without the prop the provider awaited getFormats() and threw
  // "Couldn't find next-intl config file" on every server render — a 500 on
  // every page that was not already in the ISR cache. Nothing here uses named
  // formats, so an empty catalogue is the whole requirement.
  const now = new Date()
  const timeZone =
    process.env.NEXT_PUBLIC_DEFAULT_TIMEZONE?.trim() || "Asia/Tehran"

  return (
    <html lang={pageLang?.lang ?? locale} dir={dir} className={yekanBakh.variable} suppressHydrationWarning>
      <head>
        <meta name="generator" content="Webina Dashboard" />
        {/* Only the two weights used above the fold; the rest load on demand via @font-face (display: swap). */}
        <link rel="preload" href="/fonts/yekan-bakh/woff2/YekanBakh-Regular.woff2" as="font" type="font/woff2" crossOrigin="anonymous" />
        <link rel="preload" href="/fonts/yekan-bakh/woff2/YekanBakh-Bold.woff2" as="font" type="font/woff2" crossOrigin="anonymous" />
        <script
          id="webina-fingerprint"
          dangerouslySetInnerHTML={{
            __html: 'window.__WEBINA__=Object.assign(window.__WEBINA__||window.Webina||{},{product:"dashboard"});window.Webina=window.__WEBINA__',
          }}
        />
        {apiOrigin ? (
          <>
            <link rel="preconnect" href={apiOrigin} />
            <link rel="dns-prefetch" href={apiOrigin} />
          </>
        ) : null}
        {/* A page cached by a CDN before a deploy can reference chunks that no longer exist:
            reload once with a cache-busting query instead of showing the client error boundary. */}
        <script
          dangerouslySetInnerHTML={{
            __html: `(function(){function h(m){if(!/ChunkLoadError|Loading chunk|Failed to load chunk|Loading CSS chunk/i.test(m||""))return;try{var k="wb_chunk_reload",t=+sessionStorage.getItem(k)||0;if(Date.now()-t<60000)return;sessionStorage.setItem(k,String(Date.now()));var u=new URL(location.href);u.searchParams.set("_v",String(Date.now()));location.replace(u.toString())}catch(e){}}addEventListener("error",function(e){h((e&&e.message)||(e&&e.error&&e.error.name))},true);addEventListener("unhandledrejection",function(e){var r=e&&e.reason;h(r&&((r.name||"")+" "+(r.message||"")))})})()`,
          }}
        />
      </head>
      <body className="min-h-svh font-sans antialiased">
        <NextIntlClientProvider
          locale={locale}
          messages={messages}
          formats={UI_FORMATS}
          now={now}
          timeZone={timeZone}
        >
          <QueryProvider>
            <AppProviders>{children}</AppProviders>
          </QueryProvider>
        </NextIntlClientProvider>
      </body>
    </html>
  )
}
