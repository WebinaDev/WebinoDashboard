# P13 — designer surface for every «کلاسیک» element

Mechanism: `src/builder/classic-design.ts` appends one shared field-set to every
registry widget except chrome/non-visual blocks, and `DocumentView` spreads the
resulting `--sc-*` variables onto each widget wrapper. `storefront-skins.css`
consumes them, always with the reference token as the `var()` fallback, so an
untouched widget renders exactly the reference look.

## Field-set (14 controls)

| Group | Field | Key | Renders as |
| --- | --- | --- | --- |
| نمایش | مخفی کردن عنوان | `hideTitle` (settings) | `data-hide-title` → title hidden |
| نمایش | متن دکمه | `buttonLabel` (settings) | CTA text override |
| تایپوگرافی | اندازه فونت عنوان | `titleSize` (10–48 px) | `--sc-title-size` |
| تایپوگرافی | اندازه فونت متن | `bodySize` (9–24 px) | `--sc-body-size` |
| تایپوگرافی | وزن فونت عنوان | `fontWeight` (theme/500–900) | `--sc-title-weight` |
| رنگ | رنگ عنوان | `titleColor` | `--sc-title-color` |
| رنگ | رنگ متن | `textColor` | `--sc-text-color` |
| رنگ | پس‌زمینه بخش | `sectionBg` | `--sc-section-bg` |
| رنگ | رنگ تاکیدی | `accentColor` | `--sc-accent` |
| رنگ | رنگ بج تخفیف | `badgeColor` | `--sc-badge` |
| ابعاد | شعاع کارت/دکمه | `cardRadius` (0–32 px) | `--sc-card-radius` |
| ابعاد | فاصله بین آیتم‌ها | `gap` (0–40 px) | `--sc-gap` |
| ابعاد | ارتفاع اسلایدر/بنر | `height` (120–720 px) | `--sc-media-height` |
| ابعاد | فاصله عمودی بخش | `padY` (0–120 px) | `--sc-pad-y` |

Grid widgets also get **تعداد ستون** (`columns` → `--sc-cols`).

## Widget → design fields (verified by rendering the registry)

`amazing-offers 13 · story-strip 16 · taste-box 12 · package-block 12 ·
product-grid 18 · hero-slider 12 · trust-badges 12 · blog-slider 13 ·
brand-row 13 · customer-guide 12 · banner-grid 13 · collection-products 13 ·
best-sellers 12 · testimonials 13 · counter 12 · accordion 12`

Plus the rest of the family (archive-title, archive-description,
recently-viewed, category-grid, product-questions, product-reviews, map, form,
image-gallery, social-icons, heading, text, image, button, banner, etc.) —
every registered widget that is not explicitly excluded.

Deliberately excluded (documented, not forgotten):

| Widget | Why |
| --- | --- |
| `store-header`, `store-footer` | spacing/colour come from «تنظیمات قالب» (P12), which is the reference control surface for chrome |
| `cart-lines`, `checkout`, `product-detail`, `account-dashboard`, `classic-not-found` | functional flows; their styling is driven by the cart/PDP/account settings rather than per-element design |
| `filter-panel`, `breadcrumbs` | layout is fixed by the archive grid contract |

## Site-wide globals

`BuilderGlobalsPanel` already exposes every site colour/font. The classic skin now
maps them onto its own tokens instead of overriding them:

```css
--sf-navy: var(--wb-color-secondary, #021959);
--sf-blue: var(--wb-color-accent, #0650a3);
--sf-red:  var(--wb-color-primary, #f04055);
```

so changing one global recolours the entire skin, while the reference palette
stays the default when the globals are unset. `--sf-red-dark` is derived with
`color-mix`, so hovers follow automatically.

## Verification

- `fieldDef(...)` + `fieldsForPanel(fields, "design")` → counts above (12–18 per widget).
- Rendered a home document with `titleSize/titleColor/sectionBg/accentColor/cardRadius/gap/padY/hideTitle`
  stamped on nodes: 42 inline `--sc-*` declarations appeared, `data-hide-title` emitted once.
- `npm run build` ✓ · `test:builder` 124 · `check:widgets` 181 · `tsc` 0 ·
  `lint` 376/252 (unchanged baseline; `widgets.tsx` errors are the same 3 as before).
