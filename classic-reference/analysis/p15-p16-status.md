# P15 / P16 — status and evidence

> Written honestly: **P15 and P16 are not complete.** Both require resources this
> sandbox does not have. Everything that *can* be verified without them is below,
> with the raw commands and their output.

## P15 — live activation on parisma: BLOCKED

| Requirement | Status | Why |
| --- | --- | --- |
| DB backup to `/root/backups` + 48h rollback doc | **NOT DONE** | no access to the parisma host or its database |
| `active_theme_slug=shop-classic` on the parisma tenant | **NOT DONE** | no DB/SSH/API credentials |
| Publish the 11 classic pages for that tenant | **NOT DONE** | same |
| Apply P12's real parisma values | **NOT DONE** | P12 step 1 (wp-admin crawl) also blocked on credentials |
| `/offers` → `/amazing-offers` redirect + WP permalink check | **NOT DONE** | needs the live app |
| Container deploy + health checks | **NOT DONE** | no deploy access |
| Live curl verification (`sf-skin-shop-classic` in HTML) | **NOT DONE** | no live site reachable from this sandbox |

**Prerequisite reported earlier and still true:** some product states (external /
call-for-price / free) and the story/package models have no backend fields yet —
`Product type + meta.*` is read on the frontend. Closing those gaps needs
idempotent migrations + endpoints + feature tests, which cannot run without PHP.

### What *is* ready for P15

- `ThemeCatalog` already returns `shop-classic` for `ecommerce`/`coffee`, and
  `TenantActivationService` will apply it to a tenant with no usable theme
  (`classic-reference/analysis/provisioning.md`).
- All page documents exist and are reachable (`SHOP_CLASSIC_PAGE_TEMPLATES`,
  FAQ/contact/about/logo CMS fallbacks, 404 branch).
- The classic skin signature is `sf-skin-shop-classic` on the shell +
  `wb-canvas sf-skin-shop-classic`, so the P15 curl check has a stable marker.

## P16 — pixel QA: PARTIALLY VERIFIED, visual diff BLOCKED

### Blocked

| Requirement | Status | Why |
| --- | --- | --- |
| 1440px + 390px Playwright screenshots of all 20 pages | **NOT DONE** | `npx playwright install chromium` fails in this sandbox (`Download failure, code=1`) and no system browser exists; there is also no running backend, so pages cannot be rendered with data |
| Pixel-level diff against `classic-reference/pages/*.html` | **NOT DONE** | depends on the screenshots above |
| Live functional clicking (search, mega menu, story viewer, …) | **NOT DONE** | needs a browser + seeded backend |

### Verified without a browser

**1. Every one of the 20 reference pages has an implementation.** Checked by
resolving each page to its component/document symbol in the tree:

```
home OK · shop OK · product-{simple,variable,external,callforprice,free,unavailable} OK
cart OK · compare OK · offers OK · blog OK · blog-single OK · faq OK · contact OK
about OK · logo OK · 404 OK · login OK · my-account OK
```

**2. Functional surface present in code** (15/15):

```
live search + history            PRESENT
mega menu 3 level                PRESENT
story viewer (like/comment/video) PRESENT
add to cart + stepper            PRESENT
variant swatch                   PRESENT
cart coupon                      PRESENT
free shipping bar                PRESENT
compare                          PRESENT
offers countdown timer           PRESENT
newsletter                       PRESENT
login + account panel            PRESENT
404                              PRESENT
brand identity                   PRESENT
wishlist                         PRESENT
order tracking                   PRESENT
```

**3. Zero visual regression on other themes** (structural proof):

- Every CSS rule added for this theme is scoped under `.sf-skin-shop-classic`
  (checked by scanning the appended block for unscoped top-level selectors →
  `NONE — every rule is scoped`).
- The only commits touching `ecommerce-classic` in this branch are file
  renames plus their import lines (`3733c38`, 14 insertions / 14 deletions, all
  path strings) — no visual change.
- Shared renderers branch on `runtime.themeSlug === "shop-classic"` and fall
  through to the old code path otherwise (`widgets.tsx`, `part-widgets.tsx`,
  `compare-page.tsx`, `amazing-offers-page.tsx`, `posts-page.tsx`,
  `pages-page.tsx`, `LoginPage.tsx`, `StorefrontAccountShell`).

**4. Build gates** (raw):

```
✓ Compiled successfully
# pass 124   # fail 0
✓ no duplicate widget definitions (181 local, 0 shared)
✖ 376 problems (252 errors, 124 warnings)   ← unchanged baseline
```

## What is needed to finish P15 + P16

1. parisma credentials: DB/SSH for the backup + tenant switch, or a dashboard
   login with theme/settings permission.
2. A staging instance with PHP + a seeded tenant so the app can render with data.
3. A Chromium-capable environment (or the repo's existing screenshot script run
   where the browser download is allowed) for the 1440/390 captures.
4. parisma wp-admin credentials for P12 step 1, if the real settings must be
   copied rather than re-authored.
