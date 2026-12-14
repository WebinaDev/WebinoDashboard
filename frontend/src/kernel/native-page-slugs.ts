/**
 * CMS slugs that render a native template even without a stored page.
 *
 * Shared by the route gate (`render-pages.tsx`, which must not 404 them before the
 * page component gets a chance to render the template) and the page component
 * (`modules/cms/site/pages-page.tsx`, which supplies the template). Keeping one list
 * here is what stops the two from drifting: `/pages/about` was linked from the classic
 * footer, had a designed classic document, yet 404ed because the gate only knew about
 * the contact/FAQ slugs.
 */
export const FAQ_SLUGS = new Set(["faq", "faqs", "سوالات-متداول", "پرسش-های-متداول"])
export const CONTACT_SLUGS = new Set(["contact", "contact-us", "تماس-با-ما", "ارتباط-با-ما"])
export const ABOUT_SLUGS = new Set(["about", "about-us", "درباره-ما", "درباره"])
export const BRAND_SLUGS = new Set(["logo", "logos", "brand", "brand-identity", "هویت-بصری", "لوگو", "لوگوها"])

/** Every slug the route gate must let through without a stored CMS page. */
export const NATIVE_PAGE_SLUGS = new Set([
  ...FAQ_SLUGS,
  ...CONTACT_SLUGS,
  ...ABOUT_SLUGS,
  ...BRAND_SLUGS,
])
