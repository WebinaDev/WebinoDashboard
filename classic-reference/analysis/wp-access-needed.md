# WordPress access — what is still missing, and how to get it safely

Status as of this commit: **no live WordPress access has been granted.** Everything
built so far comes from the rendered pages and readable theme source in
`classic-reference/` (see `README.md` and `analysis/`). Nothing below has been
guessed: wherever a value is unknown, the product renders an empty setting
instead of inventing one.

This file is the exact shopping list. It is intentionally written so that no
credential ever needs to appear in chat, a log, or this repository.

---

## 1. What is known (no access needed)

| Source | Covers |
|---|---|
| `classic-reference/pages/*.html` (20 pages) | Every page's structure, order of blocks, Persian copy, CSS class names |
| `classic-reference/theme/` (readable PHP) | 64 Elementor widgets + their field definitions, `header.php`, `footer.php`, page templates, WooCommerce overrides, `theme.js` interactions |
| `classic-reference/WIDGET-CATALOG.fa.md` | Per-widget settings: key, Persian label, type, default |
| `classic-reference/css/theme.css` | Design tokens: colours, radii, shadows, breakpoints, font weights |
| theme source `get_theme_option('…')` calls | The *names* of ~159 theme settings keys |

## 2. What is missing, and cannot be derived from the above

The encrypted core files were removed from the reference copy, so the Redux
settings panel and the CPT registrations are opaque — their **key names** appear in
the surrounding source, but not their **values**. Likewise, the live site's
content is data, not code.

| # | Needed | Why it cannot be inferred | Feeds |
|---|---|---|---|
| 1 | `wp_options` rows for the theme settings panel (Redux) | Encrypted panel source removed; the 159 known keys have no stored values in the reference | Theme Settings defaults, every section's copy and toggles |
| 2 | `wp_posts` + `wp_postmeta` for pages/posts/products | Demo HTML is rendered output; it has no post IDs, no ACF/meta, no publish state | CMS pages, blog, product meta (SEO title/description) |
| 3 | `wp_terms`, `wp_term_taxonomy`, `wp_term_relationships` | Category/brand/tag **trees** (parent/child order) and product↔term links | Mega menu, category tiles, archive filters, breadcrumbs |
| 4 | WooCommerce product export (CSV) | Product **type** (simple/variable/external), regular + sale price, stock status, external URL, attributes, variations | The 6 product states (simple, variable, external, free, unavailable, price-on-call) |
| 5 | Menu structure (`wp_terms` of `nav_menu` + `wp_postmeta` `_menu_item_*`) | Menus are rows, not template code; the demo HTML only shows the rendered result | Header nav + mega menu content |
| 6 | Media library inventory | Images/videos are referenced by demo URLs; the real assets and their alt text are on the live site | Banners (desktop + mobile), stories, product galleries |
| 7 | Theme customizer / logo / favicon files | Binary assets | Branding, favicon, invoice header |

## 3. Safe acquisition — pick ONE, in order of preference

Each option keeps credentials out of chat. Do not paste passwords or application
passwords into this conversation; use the mechanism described.

### Option A — read-only database export (preferred)

Run on the WordPress host, then hand over **the files**, not credentials:

```bash
# Structure + data, no user passwords. Adjust the prefix if not wp_.
mysqldump --single-transaction --no-tablespaces --skip-add-locks \
  --where="1=1" wordpressdb \
  wp_options wp_posts wp_postmeta wp_terms wp_term_taxonomy wp_term_relationships \
  > wp-core.sql
```

Then **before handing it over**, strip anything secret from `wp_options`:

```bash
# Removes session tokens, salts, API keys, SMTP credentials and plugin licences.
mysql -e "SELECT option_name FROM wp_options WHERE option_name REGEXP 'token|secret|key|salt|password|licen|api'"
# delete those rows from the dump, or drop the option_value for them
```

What arrives: `wp-core.sql` (or the same tables as CSV). What never arrives: any
admin password, any API key.

### Option B — WordPress REST API with an application password

Create a **temporary, read-only** user (role `Subscriber` is enough for published
content, `Editor` if drafts are also needed), generate an Application Password for
it, and place it in a file the agent can read — **not** in the chat:

```
# on the machine the agent runs on, outside the repository:
~/.secrets/wp-parisma.env       # chmod 600
WP_BASE=https://parisma.ir
WP_USER=export-bot
WP_APP_PASSWORD="xxxx xxxx xxxx xxxx xxxx xxxx"
```

Then the extraction reads it from the environment / that file:

```bash
source ~/.secrets/wp-parisma.env
curl -s -u "$WP_USER:$WP_APP_PASSWORD" "$WP_BASE/wp-json/wp/v2/pages?per_page=100"
```

Revoke the application password when the extraction is done.

### Option C — WooCommerce CSV, hand-exported from wp-admin

`Products → Export` with **all columns**, including Type, Regular price, Sale
price, Stock status, External URL, Categories, Tags, Images. Save as
`classic-reference/import/products.csv` (that path is git-ignored).

## 4. Rules that stay in force until the data arrives

- **Do not guess** content, settings, fonts, colours or prices. Empty is correct;
  invented is not.
- No credential may land in chat, a workflow log, a commit, or this repository.
  The three options above are structured to make that impossible.
- No migration, seed or reset against a real database. Imports are parsed into the
  builder's own documents in the isolated test database first.
- Once real data arrives, it is imported as **this site's content only** — it must
  never become another tenant's default (see `no-fake-business-data.test.ts`).

## 5. What is already implemented without it

The storefront renders and is editable today; it simply starts from neutral
defaults rather than the reference store's values:

- 20 pages wired to `shop-classic` components (`home`, `shop`, 6 product states,
  `cart`, `compare`, `offers`, `login`, `my-account`, `about`, `contact`, `faq`,
  `blog`, `blog-single`, `404`, `logo`).
- Header/footer as real builder documents (`/dashboard/builder/chrome/:kind`).
- Mega menu driven by the catalog API, with **editable** category/sub-link limits.
- Fonts (5 stacks) and the full palette editable in
  Dashboard → Settings → Site → Style.
- Banners and sliders carry separate desktop and mobile images.
- Product states derived from the catalog, never from the price alone.
