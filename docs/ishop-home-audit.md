# Home page compatibility audit

The reference is the public HTML of `https://ishop.ivahid.com/` retrieved on 2026-12-09. This is an inventory of server-rendered widget markers and the current Dashboard builder implementation. It is not a visual or behavioral parity claim. Mobile behavior, interactive states, settings and site-specific documents require separate verification.

| Reference widget | Instances | Dashboard candidate | Status |
| --- | ---: | --- | --- |
| `ishop_story_slider_block` | 1 | `story-strip` | Incomplete: WordPress export omits video slides and story badges. Builder can now exclude the cover from playback when slides exist; migration and browser behavior remain unverified. |
| `ishop_slider_block` | 1 | `hero-slider` | Present; responsive image settings exist. Reference transitions, controls and live content remain unverified. |
| `ishop_special_product_block` | 1 | `amazing-offers` | Candidate exists; product selection, timing and appearance require comparison. |
| `ishop_category_block` | 1 | `category-grid` | Present; layout and interactive behavior require comparison. |
| `ishop_simple_product` | 4 | `product-grid` | Present; each source, filtering and card behavior require comparison. |
| `ishop_banner_block` | 4 | `promo-banner`, `promo-trio` | Candidates exist; responsive assets, positions and links require comparison. |
| `ishop_collection_product` | 2 | `collection-products` | Present; source and behavior require comparison. |
| `ishop_special_slider_product_block` | 1 | `amazing-offers` | Candidate exists; exact content and controls require comparison. |
| `ishop_special_banner_product_block` | 1 | `special-banners` | Candidate exists; live data and layout require comparison. |
| `ishop_taste_box_block` | 1 | `taste-box` | Present; selection logic and presentation require comparison. |
| `ishop_package_block` | 1 | `package-block` | Present; package data and interactions require comparison. |
| `ishop_best_seller_block` | 1 | `best-sellers` | Present; ranking source and presentation require comparison. |
| `ishop_brand_block` | 1 | `brand-row` | Present; source and carousel behavior require comparison. |
| `ishop_blog_block` | 1 | `blog-slider` | Present; source and carousel behavior require comparison. |

The inventory does not cover header, footer, elements outside the widget markers, or client-rendered interactions. A complete missing-element list requires independent inspection of those areas, the actual Parisma source and destination, both breakpoints, and all builder/dashboard controls.
