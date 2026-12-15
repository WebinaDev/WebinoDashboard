# Prisma parity — exactly what is still needed, and how to supply it

Requirement: match `parisma.ir` on `parisma.webinaagency.ir` — the same pages,
content, desktop/mobile banners, stories, menus and settings.

This file exists because that comparison needs the live store's **data**, and the
data is the one thing the work environment cannot reach. Everything reachable has
been compared; what follows is the exact list of what is not, why it cannot be
inferred, and the narrowest way to hand it over.

Nothing here is a placeholder for "we will guess later". Where a value is unknown
the product renders an empty setting. No invented copy, price, banner or menu has
been shipped, and none will be.

---

## 1. What is already matched

| Area | State | Evidence |
| --- | --- | --- |
| 20 pages (home, shop, 6 product states, cart, compare, offers, login, my-account, about, contact, faq, blog, blog-single, 404, logo) | implemented, reachable | route probe: `/`, `/shop`, `/cart`, `/checkout`, `/account`, `/product/…` all 200; browser specs pass |
| Page order and blocks | from the rendered reference HTML | `analysis/*.md`, one document per page |
| Widget settings (64 widgets) | implemented + editable | `WIDGET-CATALOG.fa.md`, builder panel |
| Theme settings (171 keys) | every key has a control that changes the storefront | `scripts/audit/settings-coverage.py`: 27 own control, 2 superseded, 0 unexplained, 0 editable-but-unread |
| Desktop + mobile banners | separate image per breakpoint, `<picture><source media="(max-width:767px)">` | `amazing-offers.tsx`, `classic-offers.tsx`, `classic-header.tsx` |
| Stories | API + viewer (like/comment/video) + settings panel | `StorefrontDataIntegrityTest` (passing) |
| Menus / mega menu | `/api/v1/nav-menus` → header, 3 levels, editable limits | browser spec asserts the trigger on every page |
| Six product states | derived from real fields, never from price alone | `product-state.test.ts` + browser assertions per state |
| WordPress import | products, variations, orders, customers, pages, posts, media, menus | `docs/wordpress-import.md`, `RunWordpressImportCommand` |
| Theme default for new shop sites | «کلاسیک»; live themes are never clobbered | `ThemeCatalog`, `TenantActivationService`, `SiteTypeThemeStabilityTest` |

What this does **not** establish: that the numbers, names, images and prices on the
screen are parisma's. The structure matches; the content is empty until real data
arrives. That distinction is the whole point of this file.

## 2. What is needed, exactly

Each row is a thing that exists only in the live store. None can be derived from
the reference copy: the encrypted panel source was removed, and rendered HTML has
no stored values, no post IDs and no media bytes.

| # | Data | Where it lives | Why it cannot be inferred | Consumed by |
| --- | --- | --- | --- | --- |
| 1 | Theme settings **values** for the ~171 keys | `wp_options` (Redux panel) | the reference ships the *key names* but no stored values | every section's copy, colours, toggles |
| 2 | Pages and posts with publish state | `wp_posts`, `wp_postmeta` | HTML is rendered output; no IDs, no meta | CMS pages, blog, SEO title/description |
| 3 | Category / brand / tag **trees** and product↔term links | `wp_terms`, `wp_term_taxonomy`, `wp_term_relationships` | parent/child order is data, not template code | mega menu, category tiles, archive filters, breadcrumbs |
| 4 | Products: type, regular and sale price, stock, external URL, attributes, variations | WooCommerce export (CSV) | the six product states depend on real fields | product pages, archive, compare, offers |
| 5 | Menu structure | `nav_menu` terms + `_menu_item_*` meta | menus are rows; the HTML only shows the result | header nav, mega menu |
| 6 | Media inventory + alt text | uploads / media library | demo URLs point at the live host; bytes and alt text are there | banners (desktop + mobile), stories, galleries |
| 7 | Logo, favicon, invoice header | theme customizer | binary assets | branding, favicon, invoice |

## 3. How to supply it — pick one, no credentials in chat

**A. Read-only database export (preferred).** Run on the WordPress host and hand
over the files, never the credentials:

```bash
mysqldump --single-transaction --no-tablespaces --skip-add-locks \
  wordpressdb wp_options wp_posts wp_postmeta wp_terms wp_term_taxonomy \
  wp_term_relationships > wp-core.sql
```

Strip secrets before handing it over — session tokens, salts, API keys, SMTP
passwords and plugin licences must not travel:

```bash
mysql -e "SELECT option_name FROM wp_options WHERE option_name REGEXP 'token|secret|key|salt|password|licen|api'"
```

**B. WordPress REST API with a temporary read-only application password.** Create
a `Subscriber` (or `Editor` for drafts) user, generate an application password, and
place it in a file the agent can read — `~/.secrets/wp-parisma.env`, mode 600, keys
`WP_BASE`, `WP_USER`, `WP_APP_PASSWORD`. Revoke it when the extraction ends.

**C. WooCommerce CSV from wp-admin.** Products → Export with all columns. Save as
`classic-reference/import/products.csv` (git-ignored).

### The one thing the import actually consumes

The importer reads an **export bundle**, not a raw mysqldump: `ExportBundleParser`
expects named sections — `products`, `categories`, `menus`, `posts`, `pages`,
`media`, `orders`, `customers`, `stats` (with `product_categories` accepted as an
alias for `categories`). A dump of the term tables is only useful once it is
shaped into that bundle; alternatively the companion WordPress plugin pushes the
same sections in batches. Either way the sections above are the deliverable — a
`wp-core.sql` that is never converted moves the work but not the data.

Media alt text is carried per image and stored (`ImportContext` truncates it to
255 chars), so supplying the media section is enough for banners, stories and
galleries to arrive with their alt text rather than a filename.

## 4. What happens when it arrives

1. Import runs against the **isolated test database** first, never production.
2. Products keep publish state **off** on the first pass; pages stay drafts.
3. Menus merge into the header/footer **draft**, never auto-published.
4. The values are applied to the parisma tenant only. They never become another
   tenant's default — `no-fake-business-data.test.ts` guards the templates against
   inheriting store-specific strings.

## 5. What is blocked on something else

| Item | Blocker | Not a code gap |
| --- | --- | --- |
| Live publish on parisma (`L72`) | no SSH / DB / deploy access, no backup possible | needs an explicit go-ahead and a backup first |
| Pixel diff against the reference | needs 1440 px and 390 px screenshots of the *populated* store | needs the data above; behaviour and layout are already asserted |
| Live wp-admin field-by-field crawl (P12) | needs wp-admin credentials | the control set is complete and audited without it |
