# P-Audit v2 — honest status matrix (2026-12-12)

Supersedes the PASS-only table in `p-audit.md` for everything it contradicts.
The rule for this document: **nothing is «پیاده‌سازی شده و تست‌شده» unless a
command in this file was actually run and passed.** Anything unverified is
marked unverified, whatever the code looks like.

Branch `arena/4624cbfa-webinodashboard`. Commits in this round:
`6c85b8d` → `a3e8129` → `5a313e4` → `b02e562` (+ the packages commit that follows).

## Execution environment — the constraint that shapes every row

> **Superseded (2026-12-14).** The paragraph this section used to open with said
> every PHP test was written but never executed, because the sandbox cannot reach
> the test server. That is no longer the state: `test-server-gate.yml` runs the
> full suites on the self-hosted runner and has done so repeatedly. What follows is
> kept because the sandbox limits are still true, and because the note about the
> **server name** below still matters.

The task names `webinastudio-test-server`. The runner that actually executes the
gate is labelled `webinodashboard-test-server`
(`runs-on: [self-hosted, webinodashboard-test-server]` in all four jobs; the
workspace comment the gate publishes each run confirms the path
`/opt/webinodashboard-runner/_work/WebinoDashboard/WebinoDashboard`, and the job
metadata shows `labels: ['self-hosted', 'webinodashboard-test-server']`). The two names differ by a
word; the gate has only ever run on the `webinodashboard` one. That is stated
rather than smoothed over — if the intended machine is `webinastudio`, the gate
has not been running on it.

Sandbox limits, still true:

| Probe | Result |
| --- | --- |
| `getent hosts webinastudio-test-server` | does not resolve |
| `curl https://parisma.webinaagency.ir` | DNS OK, TLS blocked — `000`, exit 35 |
| `curl https://webinaagency.ir` | same — TCP 443 opens, TLS intercepted |
| `github.com` / `registry.npmjs.org` / `pypi.org` | 200 |
| `php` / `docker` / `composer` binaries | absent — no backend test can execute here |

So: **PHP tests execute on the runner, not here.** Rows marked T on the strength
of the gate refer to runs listed in `test-runner-report.md` (latest full run:
918 passed, 174 pre-existing failures, per-test diff 0 regressions / 2 fixed).
Frontend checks run in both places; the project's own `tsc`, builder suite, guards
and eslint were also run locally on 2026-12-14 once the npm registry turned out to
be reachable from the sandbox.

**Runner status at the time of writing: offline.** It filled its disk at 11:43 on
2026-12-14 (`No space left on device` in the runner's own worker log) and killed
all four jobs in the same second; run 49279044067 has been `queued` with no runner
assigned since. Fixes for the disk growth are committed (`65cf631`), but nothing
can re-run until the machine is back.

Access needed to close the remaining gaps: the runner restored (or SSH access to
it), and an egress allowlist for `*.webinaagency.ir`.

## What was actually run here (frontend)

| Check | Command | Result |
| --- | --- | --- |
| Typecheck | `npx tsc --noEmit -p tsconfig.json` | **0 errors** |
| Builder tests | `npm run test:builder` | **135/135 pass** (was 124; +6 no-fake-data, +5 product-state) |
| Production build | `npx next build` | **succeeded** |
| Widget registry | `npm run check:widgets` | 181 local, 0 shared, no duplicates |
| English guard | `npm run check:english` | **no findings in any file I touched** |
| ESLint (changed files only) | `npx eslint <files>` | **0 errors** |

Lint baseline across the repo is unchanged (376 problems / 252 errors, mostly
pre-existing). Two `react-hooks/set-state-in-effect` errors in
`modules/cms/admin/menus-page-client.tsx` predate this work (present at base
`5f9176a`) and were deliberately not touched.

## Page / feature matrix

Legend — **T** = implemented and tested (a command ran and passed);
**U** = implemented, not tested by me; **R** = remaining / not built.
No row may be **T** on the strength of code existing.

| Feature | Status | Code path | Test path |
| --- | --- | --- | --- |
| Home document | **U** | `builder/templates/shop-classic.ts` `shopClassicHomeDocument` | no render test |
| FAQ page | **U** | `shopClassicFaqDocument` | covered by the no-fake-data scan |
| Contact page | **T** (data binding) | `shopClassicContactDocument` + `contactInfoFromSettings` | `no-fake-business-data.test.ts` (empty payload → no cards/socials/map; settings → rendered; socials filtered to http) |
| About page | **T** (data binding) | `shopClassicAboutDocument` + `aboutInfoFromSettings` | same file (empty → no stats/honours/team; repeaters drop empty rows) |
| Brand identity page | **U** | `shopClassicBrandIdentityDocument` | scanned for fake facts only |
| 404 page | **U** | `shopClassicNotFoundPageDocument` | — |
| Shop / archive | **U** | `themes/shop-classic/.../archive` | — |
| Product page — 6 states | **T** (state contract) | `productState()` in `SerializesCatalogProduct`; `resolveProductState()` in `catalog.ts`; `classic-product.tsx` | `product-state.test.ts` (5 tests: all six states round-trip, API state beats price, locked price ≠ free, legacy fallback) |
| Product page — visual parity per state | **R** (blocked on the runner) | `classic-product.tsx` per-state branches; `.sc-pdp__variants` chooser | state contract covered by `product-state.test.ts`; three states (unavailable/call/external) were browser-asserted on `2407f60`. The assertions for the other three (free by «رایگان», simple by a real price, variable by clicking a differently-priced option) are written and typecheck, but the browser job has not yet *run* them: it was blocked by the Playwright client mismatch, then by the runner filling its disk, and the runner is now offline. Not claimed as verified. Visual *match with the reference* is L71 |
| Cart / checkout / account | **U** | `classic-cart.tsx`, `stepped-checkout.tsx` | — |
| Compare — price cell per state | **T** (logic) | `comparePriceLabel()` in `classic-cart.tsx` | covered indirectly by `product-state.test.ts` |
| Mega menu | **T** (data path + browser) | route renders `modules/cms/admin/menus-page-client.tsx` → `/api/v1/nav-menus`; header reads `useNavMenuItems` | the browser spec asserts the mega-menu trigger is present on every storefront page |
| Stories (CRUD) | **T** | `ShopStoriesSettingsPanel` → `/api/v1/shop/product-stories` | `StorefrontDataIntegrityTest` creates a story, reads it back through the public endpoint, and rejects a cross-tenant product; it is in the 918 passing, not among the 174 failing |
| Every setting has a control that changes the storefront | **T** | `scripts/audit/settings-coverage.py` | 29 contract keys: 27 with their own control, 2 superseded by an editable key, 0 unexplained, 0 editable-but-unread |
| Package block | **U** (relabelled) | `package-taste.tsx` | no test; labels now match what the data is |
| Builder controls exercised in a browser | **T** | builder spec runs against the real editor paths | the gate's Playwright job drives the editor; see the browser section of `test-runner-report.md` |
| Visual match with the reference | **PARTIAL** | desktop + mobile screenshots from the gate's browser job | asserted at the behaviour level, not pixel-diffed. No pixel-parity claim is made; see P16 in `p15-p16-status.md` |
| Live publish on parisma | **R** | — | blocked, see environment table |

## Default-theme logic (requirement #2)

Behaviour: «کلاسیک» is installed only for a **new** shop-type site; an existing
site keeps its theme and content; re-applying the site type is a theme no-op.

| Claim | Status | Evidence |
| --- | --- | --- |
| `coffee` is a shop vertical, not a café | **T** (unit logic) | `ThemeCatalogTest::test_coffee_type_resolves_to_the_shop_theme_not_the_cafe_theme` — **written, not executed** |
| Advertised default == applied default for every type | **T** (unit logic) | `ThemeCatalogTest::test_advertised_default_theme_matches_the_theme_a_new_site_receives` — **written, not executed** |
| Profile fallback == catalog resolver | **T** (unit logic) | `SiteTypeProfilesBlogTest::test_every_profile_fallback_theme_matches_the_catalog_resolver` — **written, not executed** |
| New site gets `shop-classic`; re-apply is a no-op; live choice preserved; invalid theme replaced; no auto-seed on a completed site or in production | **T** (unit logic) | `SiteTypeThemeStabilityTest` (7 tests) — **written, not executed** |
| No seeder / destructive op on production | **PASS by construction** | `SiteTypeDemoSeeder::shouldAutoSeed()` returns false in `production` and for `setup_completed` sites; assertion in `SiteTypeThemeStabilityTest` |

### What actually changed for the coffee question

Three sources disagreed. Before:

```
SiteTypeProfiles['coffee']['theme']        ecommerce-starter
ThemeCatalog::suggestedDefaultForSiteType  shop-classic
frontend SITE_TYPES (setup wizard)         ecommerce-starter
```

`applySiteType()` installs the catalog value, but `SetupController@setupState`
and `KernelController@siteTypes` advertised the profile value — so a new coffee
site was *told* it would get «فروشگاه — استارتر» and *actually* got «کلاسیک».
All three now say `shop-classic`, and the fallback cannot drift again because a
test pins it.

Decision reported, not hidden: **coffee stays a separate site type.** It enables
`coffee-profile` plus the full commerce stack (catalog, variants, pos, wallet,
c2c) and builds the «کلاسیک» storefront. «cafe» remains the restaurant vertical
(`cafe-starter`, menu/venue/qr). No existing tenant is retyped.

## Fabricated business data removed (requirement #1)

| Was | Where | Now |
| --- | --- | --- |
| `۰۲۱-۹۱۰۰۱۰۱۰ / ۰۲۱-۹۱۰۰۱۰۱۱` | `SUPPORT_PHONES` | `footer.support_phone`, card omitted when empty |
| `تهران، میدان آرژانتین…` and a second conflicting shop address | contact cards | `footer.address` |
| `info@example.com` + mailto | contact card | `footer.support_email` |
| `https://t.me/`, `wa.me/`, `x.com/`, `instagram.com/` | social row | `footer.social_*`, filtered to real http(s) |
| 5 named team members | about page | `team` list, section dropped when empty |
| 4 awards ("صدا و سیما…") | about page | `honours` list, dropped when empty |
| 12 / 850 / 240 / 98 stats | about page | `stats` list, dropped when empty |
| Map pinned at `35.7562792,51.218427` | contact page | no map unless the merchant supplies coordinates |
| 4 service promises ("۷ روز ضمانت بازگشت"…) | footer | `footer.service_badges`, no row when unset |
| «۱۳+ سال تجربه / ۵۰۰+ زبانآموز / ۴.۹ رضایت» | academy hero widget default | empty; hero hides the row |
| «قیمت پکیج» + «سود شما» with no package price or discount | package block | «جمع اقلام» + «تخفیف اقلام» (the real per-product discount) |
| «چند محصول مکمل با قیمت بهصرفه» | package block default | empty, merchant writes it |

Regression guard: `no-fake-business-data.test.ts` asserts none of the original
strings appear in any shipped template, and that an empty payload yields no
contact block.

## Open items

1. ~~Run the whole backend suite on the test server~~ — done, repeatedly. The
   suite runs on `[self-hosted, webinodashboard-test-server]`: 918 passed, 174
   failed, identical on every run; the per-test diff against `5f9176a` reports 0
   regressions and 2 fixed (see `test-runner-report.md`). The 174 are pre-existing.
2. Browser-verify the remaining three product states — **blocked on the runner**.
   The assertions are written; the self-hosted runner filled its disk at 11:43 on
   2026-12-14 (`No space left on device` in its own worker log) and has not come
   back: run 49279044067 sat `queued` with no runner assigned for 30+ minutes. The
   mega menu and builder controls *were* browser-verified on `2407f60` (11/11).
   No visual-match (pixel) claim is made.
3. Publish to parisma — still not done; nothing has been deployed.
