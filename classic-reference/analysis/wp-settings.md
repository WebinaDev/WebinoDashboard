# P12 — «تنظیمات قالب» : wp-admin ↔ dashboard mapping

> **Gate note.** The live wp-admin extraction (four `ishop*` pages on parisma)
> needs parisma wp-admin credentials, which this session does not have. Everything
> below is therefore derived from the reference **readable source** —
> `classic-reference/theme/**` option reads and the documented schema in
> `CLASSIC_THEME_PROMPTS.fa.md` P12 — not from a live crawl. Once credentials are
> supplied, run step 1 of P12 and append the observed tab/field/label/current-value
> tables to this file.

## Where the settings live in Webino

| Layer | Path |
| --- | --- |
| Type contract (171 keys) | `frontend/src/kernel/theme-types.ts` → `ClassicThemeSettings` |
| Editor UI | `frontend/src/views/settings/panels/StorefrontAppearancePanel.tsx` |
| Persistence | `GET/PUT /api/v1/shop/storefront-appearance` → `branding.appearance` |
| Server read | `themes/shop-classic/lib/settings.ts` → `loadShopClassicSettings()` |
| Client read | `themes/shop-classic/lib/settings-client.ts` → `useShopClassicSettings()` |
| Copy strings | `appearance.texts[group][key]`, defaults in `themes/ecommerce-classic/lib/texts.ts` |

Prefix: Webino stores these under `branding.appearance` (the reference stored flat
`ishop*` options). No `classic_` prefix is needed because the whole object is
already theme-scoped; the mapping table below keeps the reference key name.

## Tabs implemented

| Tab | Reference wp section | Covered keys |
| --- | --- | --- |
| رنگ‌بندی و تایپوگرافی | `*_color`, typography | 11 colours + `typography.font_family/font_size/font_weight/line_height/rating_color` |
| عمومی | general / login / 404 | `logo_height_*`, `logo_404_url`, `bg_404`, `login_image_url`, `login_icon_image`, `loading_icon_url`, `mobile_bottom_menu*` |
| سربرگ | header + ajax search + mega menu | `ajax_search*`, `search_placeholder`, `popular_search_keywords`, `voice_search*`, `deals_*`, `mega_menu*`, `sticky_desktop`, `banner_*` |
| پابرگ | footer + trust + socials | `about`, `trust_*`, `enamad_html`, `samandehi_html`, `footer_links`, `brand_*`, `bestsellers_*`, `show_latest_products`, `show_back_to_top`, `back_to_top_label`, `show_developer_credit`, `developer_*`, `copyright_years`, `contact_*`, `support_*`, `map_embed`, `address*`, `social_*` (10 networks), `payment_methods`, `installment_badges`, `show_recently_viewed`, `service_badges` |
| فروشگاه | shop + single product + cart/checkout | `ajax_add_to_cart`, `product_share`, `gallery_*`, `sticky_cart_*`, `card_*`, `compare_enabled`, `show_rating`, `fake_stats_*`, `cart_*`, `free_shipping_*`, `checkout_*` (15 keys), `wishlist_enabled`, `order_tracking_enabled`, **`pdp_*` (13 keys)**, **`offers_*` (4 keys)** |
| آرشیو | archive | `sidebar_enabled`, `category_slider`, `product_columns`, `products_per_page`, `default_sort`, `filters_open_default` |
| صفحه اصلی | home blocks | `stories_*`, `amazing_*`, `promo_limit`, `icon_categories_limit`, `brands_limit`, `blog_limit`, `taste_groups` |
| متن‌ها | `ishop_texts` | every storefront copy string, grouped |

## Reference keys → Webino keys (P12 schema highlights)

| Reference option | Webino key | Effect site |
| --- | --- | --- |
| `website_logo` | `branding.logo_url` | header/footer/invoice |
| `website_mobile_logo` | `branding.logo_url` + `general.logo_height_mobile` | mobile header |
| `first_color` | `primary_color` (default `#f04055`) | buttons, active states |
| `header_offers_activation/date/text` | `header.deals_enabled/deals_timer_end/deals_title` | amazing strip above header |
| `header_search_placeholder` | `header.search_placeholder` | search box |
| `ajax_search_banner(_link)` | `header.search_banner_image/_link` | search dropdown banner |
| `megamenu_activation/title` | `header.mega_menu/title` | desktop nav |
| `footer_about_us` / `footer_address` | `footer.about` / `footer.address` | footer column |
| `footer_copyright_year` | `footer.copyright_years` | copyright line |
| `footer_how_to_trust` | `footer.trust_title/trust_text` | trust box |
| `footer_pay_ways` | `footer.payment_methods[]` | payment badges |
| `footer_services` | `footer.service_badges[]` | service row |
| `footer_mostsale_activation` | `footer.show_latest_products` | best-sellers list |
| `trust_symbol_1/2/3` | `footer.enamad_html`, `samandehi_html`, `ecommerce_badge_html` | trust symbols |
| `social_media_*` | `footer.social_{instagram,telegram,whatsapp,twitter,facebook,bale,eita,rubika,sorosh,igap}` | footer socials |
| `single_product_gallery_thumbnails_layout` | `commerce.pdp_gallery_thumbs_layout` | PDP gallery |
| `single_product_display_rating_activity` | `commerce.show_rating` | cards + PDP |
| `single_product_price_chart_activity` | `commerce.pdp_price_chart` | PDP chart |
| `single_product_partpay_*` | `commerce.pdp_partpay_{title,text,link,image}` | PDP installment box |
| `single_product_shipping_*` | `commerce.pdp_shipping_{min,max}_days` | PDP delivery line |
| `single_product_warranty_text` | `commerce.pdp_warranty_text` | PDP warranty chip |
| `single_product_notice_content` | `commerce.pdp_notice_content` | PDP notice bar |
| `single_product_description_limit_*` | `commerce.pdp_description_limit` | short description |
| `single_product_marketing_*` | `commerce.pdp_marketing_busy` | “in N carts” line |
| `shop_sidebar_activity` | `archive.sidebar_enabled` | /shop filters |
| `shop_filters_defualt_opened` | `archive.filters_open_default` | filter groups open |
| `archive_category_slider_activity` | `archive.category_slider` | category strip |
| `purchase_free_shipping_*` | `commerce.free_shipping_bar_enabled/threshold` | cart bar |
| `checkout_map_*` | `commerce.checkout_shipping_quote` + map widget | checkout |
| `ajax_add_to_cart_activity` | `commerce.ajax_add_to_cart` | cards |
| `float_add_to_cart_activity` | `commerce.sticky_cart_mobile/desktop` | PDP/cart |
| `register_complete_*` / `register_require_complete_activity` | login copy + `texts.auth.*` | /login banner |
| `login_icon_image` | `general.login_icon_image` | /login |
| `login_password_activation` | shared `LoginForm` (OTP + password) | /login |
| `popup_login_activity` | n/a — no popup login in Webino | — |
| `club_activation` | commerce membership module activation | /account club |
| `invoice_*` | `OrderDocumentsSettingsPanel` | invoice/receipt |
| `label_*` | `OrderDocumentsSettingsPanel` (shipping label) | label |
| `thankyou_*` | `commerce` thank-you copy in `texts.checkout.*` | order received |
| `product_compare_activity` | `commerce.compare_enabled` | /compare |
| `product_review_image_activity` | `ShopExtrasSettingsPanels` | PDP reviews |
| `support_call_number*` / `support_email*` | `footer.support_phone/email(_title)` | footer/contact |
| `main_404_background` | `general.bg_404` | 404 |

## Keys with no control by design

| Key | Why |
| --- | --- |
| `footer.copyright`, `footer.copyright_sub` | `@deprecated`, legacy merge only; replaced by `copyright_years` |
| `commerce.checkout_payment_placeholders` | `@deprecated`, placeholder gateways were removed |

## Still open (needs credentials / backend)

1. Live crawl of the four `ishop*` admin pages + current parisma values (step 1 of P12).
2. Panels «منوی اصلی/مگامنو», «استوری‌ها», «پکیج‌ها» — these extend existing
   `MenusSettingsPanel` / `ShopStoriesSettingsPanel` and need new backend models
   (idempotent migration + endpoint + feature tests); not doable in this sandbox
   (no PHP runtime).
3. Applying parisma's real values (step 3 of P12) is deferred to P15, which already
   requires the live environment.
