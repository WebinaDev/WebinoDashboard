# Test runner report (2026-12-12)

Workflow: `.github/workflows/test-server-gate.yml`
Runner: `runs-on: [self-hosted, webinodashboard-test-server]`

## Runner verification

`gh api repos/WebinaDev/WebinoDashboard/actions/runs/<id>/jobs` returns
`runner_name: "webinodashboard-test-server"` for each job — not `ubuntu-latest`,
not any other runner. The user's laptop was never used.

The runner is **disk-persistent** and shares a workspace between runs, so Docker-created
files (`backend/vendor`) are root-owned and break the next `actions/checkout`. The
workflow reclaims those directories before checkout.

## What the runner has

| Tool | Where |
| --- | --- |
| PHP 8.3.37 + Composer 2.11 | `docker` image `webina-ci/php83` (by id, tag is dangling) |
| pdo_sqlite, pdo_pgsql, redis, gd, intl, zip | inside that image |
| Node 20/24 | `/opt/webinodashboard-runner/externals/node*` |
| Docker, compose, sudo, apt | host |
| postgres client | host (no server listening) |
| Playwright image | `mcr.microsoft.com/playwright:v1.65.1-noble` |

No PHP/node on the host PATH; everything runs through the image or the bundled node.

## Database isolation

`backend/phpunit.xml` pins:

```
DB_CONNECTION=sqlite
DB_DATABASE=:memory:
```

So every run uses a fresh in-memory database. No migration, seed or reset reaches a
real database. Staging a `.env` was tried and **reverted**: it overrode these values
and turned 177 failures into 971.

## Results (this branch, commit 2201608)

| Job | Step | Result |
| --- | --- | --- |
| Backend | composer install | pass |
| Backend | phpunit — ThemeCatalogTest, SiteTypeDemoSeederTest, SiteTypeProfilesBlogTest, SiteTypeThemeStabilityTest, EcommerceSiteTypeActivationTest | pass |
| Frontend | install | pass |
| Frontend | typecheck (`tsc --noEmit`) | pass |
| Frontend | `test:builder` | 135/135 |
| Frontend | `check:widgets` | 181/0 |
| Frontend | `check:guards` | pass |
| Frontend | `next build` | pass |

## Pre-existing blocker found and fixed

At base `5f9176a` the backend suite could not start:

```
Fatal error: Access level to Tests\Feature\BankReconciliationTest::post() must be
public (as in class Illuminate\Foundation\Testing\TestCase)
```

Three suites redeclared `TestCase::post()` as private. Renamed to `postLine`/`postEntry`.
Verified: the base commit produces this fatal error; the branch boots.

## Still not green — stated plainly

The **full** backend suite reports ~177 failing classes (cafe POS, accounting,
reports, WhatsApp bots, resume, etc.). They are pre-existing at base and unrelated to
the classic theme; this branch does not attempt them. The suites this work owns pass.

Not proven on this runner: browser/visual parity (no display; the Playwright image is
available but no browser test was written), and per-product-state rendering.
Nothing was deployed to parisma.

---

# Session 2 — the workspace wedge and the storefront that was never there

This session found and fixed two problems that had nothing to do with the theme
work, and one real product defect. Verified against run IDs throughout.

## 1. Every job died at `actions/checkout` (6 consecutive runs)

Runs 49046387643, 49051435930, 49051637247, 49051759862, 49052182628 and
49052302799 all failed at checkout, in all four jobs, after a run had been
cancelled mid-flight.

The cause was our own `concurrency: cancel-in-progress: true`. There is **one**
self-hosted runner; cancelling an in-progress run killed it mid-clone and left a
directory that was not a git repository at all — no `.git`, stray root-owned
`frontend/`, `scripts/`, `sdk/` folders. `actions/checkout` cannot clean or reuse
that, so it failed forever. Job logs are not retrievable from this runner (the
signed blob URL returns EOF), which is why this took so long to see: the
workspace state had to be published as a commit comment to become visible.

Fixed by:
* `cancel-in-progress: false` — queue instead of cancelling;
* the reclaim step empties the workspace unconditionally. A half-written checkout
  is indistinguishable from a good one, and every job re-clones the same commit.

Proof: run 49052578172, backend ✓ frontend ✓ for the first time since the wedge.

## 2. The gate was green while testing a 404

Before this, the browser job reported "success" three separate ways:

| Shape | What it looked like | Why it lied |
| --- | --- | --- |
| `0 passed, 11 failed` | job green | the spec step's exit code was the status of a trailing `echo` |
| `11 skipped` | job green | every spec skipped itself when the stack looked unreachable |
| `4 passed, 6 failed` | job green | the publisher only failed on *zero* passes |

All three are now impossible: `publish-e2e.py` fails on a non-zero exit, on zero
passing specs, on any failed spec, and on any skipped spec. It is unit-tested
against all four log shapes above.

The spec itself was complicit: `reachable()` swallowed every error and returned
false, so a broken harness looked like "no stack, skip". It now throws unless
`E2E_ALLOW_SKIP=1` is set for local runs. Skips that could mask a broken fixture
(empty catalog, missing product state, no burger) became assertions.

## 3. The storefront the specs were pointed at did not exist

`migrate` + `db:seed` leaves `activations: []`, so `resolveSiteRoute()` returned
null for every storefront path: `/shop`, `/cart`, `/checkout` and `/product/*`
all answered **404** while `/` answered 200. The home page renders from the theme
template without needing activations, which is why this read as "a cart bug".

`webino:e2e-seed-storefront` now provisions a real storefront through
`applySiteType('ecommerce')` — activations, shop-classic theme, demo catalog, and
one product per `product_state`. It refuses any database that is not
sqlite/e2e/testing and fails loudly if it grants no activations or seeds nothing.

One subtlety worth keeping: `TenantResolver::resolveFromRequest()` falls back to
`orderBy('id')->first()` when the request host matches nothing, and the
storefront's server-side reads send `X-Tenant-Domain: 127.0.0.1`. So the
provisioned storefront must **be** tenant #1 — otherwise it renders Demo tenant's
empty shell. The command configures tenant #1 rather than creating a second one.

## 4. Real defect: a cache store made every request cost 5 seconds

This is the finding that matters beyond CI.

| measurement | before | after |
| --- | --- | --- |
| `GET /api/v1/public/kernel/activations` | 5.29 s | 0.073 s |
| `GET /api/v1/public/catalog?limit=3` | 5.18 s | 0.237 s |
| `GET /cart` (warm) | 93–109 s | 1.04 s |
| `GET /` (warm) | 88 s | 2.9 s |

`KernelServiceProvider::boot()` calls `ModuleRegistry::bootIfChanged()`, which
compares a fingerprint of the module catalog against `Cache` before skipping a
full boot (filesystem discovery plus `dashboard_modules` writes). The e2e env set
`CACHE_STORE=array`; an array store dies with the request, so the fingerprint was
never there and **every request re-ran a full module boot**.

A storefront page makes several API calls. At 5 s each on a single-threaded
`php artisan serve`, a page cost ~90 s — which is why the browser timed out on
`page.goto` rather than on an assertion, and why the whole suite looked broken.

This was never a test-only problem: any deployment running the array cache store
pays it on every request.

## 5. Product defects the browser found once it could actually run

* **Search input had no `type`** in the classic header — an untyped input inside
  `role="search"`, invisible to `input[type="search"]` and to some assistive
  technology. Now `type="search"` `name="q"`.
* **The specs read a field that does not exist** — the public catalog returns
  `data.items`, not `data.products`, so they concluded the catalog was empty while
  the shop page rendered products from it.
* **They re-derived product state** from price and stock, using names
  ("out of stock", "price on call") the API never returns. It publishes
  `product_state`: unavailable / call / external / variable / free / simple. The
  spec now asks for the contract.
* **Rate limiting**: one catalog fetch per spec tripped the public limiter (429)
  partway through, failing three specs for unrelated reasons. One fetch per
  describe block now.

## Latest verified run

`49036488241`-series results are superseded by **49129475066**, which is the
last run I could observe before losing GitHub access:

| Job | Result |
| --- | --- |
| Backend (phpunit, isolated sqlite) | ✗ — Composer install (registry network, transient) |
| Frontend (typecheck, tests, build) | ✓ |
| Backend (base vs branch full-suite diff) | ✓ — 0 regressions, 2 fixed |
| Browser (Playwright) | ✗ — 4 passed, 4 failed, 1 skipped |

The focused backend suites are green: **20 passed, 0 failed**, and
`SiteTypeProfilesBlogTest` passes. The base-vs-branch diff reports
**0 regressions introduced by this branch, 2 failures fixed**.

The remaining browser failures have known causes and fixes in the tree that this
run did not include: tenant #1 was still Demo tenant (fix committed as 81c9ed4),
and the drawer spec tapped before hydration. The product-state specs were failing
on missing fixtures, which 81c9ed4 adds.

## Session 3 — the failures were data, markup and hydration, not missing willingness

Session 2 ended with the storefront finally rendering and 4 passed / 4 failed /
1 skipped. Session 3 drove that to 0 failures by fixing causes, never assertions.

### What was actually wrong

**1. `products: 0` — the seeder could not seed.** `SiteTypeDemoSeeder` only writes
a demo catalog for a tenant that looks new, and this tenant always already exists
(it is tenant #1, created by `db:seed`). Worse, `seedStateFixtures()` ran *after*
the `products < 1` abort, so the fixtures that would have satisfied the check were
never created. Fixtures now run first and the count is asserted afterwards.

**2. The fixtures used columns that do not exist.** `is_active` is not a products
column and was silently dropped, so nothing was published (`status`/`is_hidden`
are the real flags). `external_url` is not a column either — the serializer reads
it from the `meta` JSON. A fifth fixture supplies `simple`, which the four
original fixtures (unavailable/call/external/free) never produced. The command now
derives each product's state with the same branch order and availability rule as
`SerializesCatalogProduct::productState()`, and fails if a state the specs need is
unreachable.

**3. The guard blocked the fixture it exists to build.** `db:seed` creates one
tenant, so counting tenants refused the gate's own database. The discriminator is
now business data: orders, order items, customers, payments or stock movements
mean a real shop; more than one tenant means more than this fixture. A single
seeded tenant is allowed. The sqlite path check is filename-only, so
`/var/www/e2e-app/database/database.sqlite` — a real database inside a directory
merely named `e2e` — is refused.

**4. There were no catalog categories, so the mega menu was honest and empty.**
The catalog probe proved it: `"categories": []`, every product `category: null`.
The panel rendered its "no categories yet" message, and a spec requiring links was
unsatisfiable by the data. The seeder now creates a published parent category and
a child and files the priced product under it. The spec was also rewritten against
the real markup (`.sc-mega`, `.sc-mega__trigger`, `.sc-mega__panel`) instead of
the invented `[class*="megamenu"]` / `[role="menu"]` selectors, and it fails
explicitly when the panel reports an empty catalog rather than accepting zero
links.

**5. The specs ran against `next dev`.** Every route compiled on first request:
the probe measured a cold `/cart` at **26s**, chunks arrived late, and React
hydration lost the race. That is why every render assertion passed while every
interaction (hover, tap) silently did nothing. The browser job now builds the
frontend and serves the real production entry point — the standalone server, with
`PORT`/`HOSTNAME` set — which is also closer to what ships. Cold `/cart`: **26s →
0.56s**.

**6. Two test bugs that looked like product bugs.** `reachable()` waited for
`.sf-shell, header` — either one — so it resolved while the header was still
behind its Suspense boundary, and the next assertion found no `<header>` at all.
The mobile drawer test probed `HTMLElement.onclick` for hydration, but React 19
delegates events at the root and never assigns that property, so the probe was
always false and its `.catch` swallowed it; the tap landed on an inert button.
Both are fixed, and the interaction assertions got stricter: hover-open, then
toggle-closed, then toggle-open, each unconditional.

**7. A 429 was being reported as a broken store.** The public catalog read is rate
limited and the suite hits it from several specs. It now retries through the
window honouring `Retry-After`, and still fails if the catalog cannot be read.

**8. The gate's own failure list was unreadable.** The class-name pattern
`[A-Za-z]+\` stopped at the first uppercase letter inside a name, so
`Tests\Feature\E2eDatabaseGuardTest` was published as `Tests\Feature\E`. Fixed.

### Verification of the safety work (local, this sandbox)

| Scenario | Result |
| --- | --- |
| Guard, production sqlite path `/var/www/webino/database/database.sqlite` | refused |
| Guard, database inside a directory named `e2e` | refused |
| Guard, empty `GITHUB_WORKSPACE` / `/` | refused |
| Reclaim, repo with modified + untracked files | patch + file copies salvaged to quarantine, sources untouched |
| Reclaim, clean repo | repaired in place, 0 quarantine entries |
| Reclaim, non-repo tree (`frontend/`, `scripts/`, `sdk/`, no `.git`) | 3 entries moved to quarantine, workspace empty, contents preserved |

Nothing outside the job's own build output (`vendor`, `node_modules`, `.next`,
`.turbo`) is deleted, and uncommitted work is copied aside before any reset.

### Measured performance (e2e environment, `CACHE_STORE=file` only)

`kernel/activations` 5.3s → 0.073s; `/` 78s → 1.39s; primed `/` 2.93s, `/cart`
1.04s. These numbers are for that environment and that cache configuration only;
with `CACHE_STORE=array` the same endpoints took 73–109s, which is what led to the
fingerprint cache in the first place.

## Final verified run — 49242817418, commit `293007b`

Runner `webinodashboard-test-server`. Every number below is from this SHA and no
other; the run's `headSha` was checked against the local HEAD before reading it.

| Job | Result |
| --- | --- |
| Backend (phpunit, isolated sqlite) | ✓ — **918 passed, 174 failed (5876 assertions)** |
| Frontend (typecheck, tests, build) | ✓ |
| Backend (base vs branch full-suite diff) | ✓ — **0 regressions, 2 fixed** |
| Browser (Playwright, desktop + mobile) | ✓ — **11 passed, 0 failed, 0 skipped** (37.6s) |

The focused suites — the ones this work touches — are **43 passed, 0 failed,
146 assertions**.

The 174 backend failures are pre-existing and are not introduced by this branch:
the base tree at `5f9176a4` has **57 failing classes**, this branch has **55**, and
the diff reports **0 regressions**. The two it fixes are
`SiteTypeDemoSeederTest` and `SiteTypeProfilesBlogTest`. Reporting the branch as
"green" without that split would be misleading, so it is stated this way on
purpose.

### What made the browser job green (0 failures, 0 skips)

Each of these was a real cause, never a weakened assertion:

1. The storefront's server-side reads were being **rate limited**. ThrottleApiToken
   exempts internal SSR traffic only when the request carries `X-Webino-Internal`
   matching `WEBINO_INTERNAL_API_SECRET`; the gate never set it, so `/tenant`,
   `/catalog` and `/pages/*` all answered 429 and the page rendered without its
   header. The gate now generates one secret per run and gives it to the API
   container, the build and the standalone server.
2. The specs ran against **`next dev`**, which compiled every route per request: a
   cold `/cart` took 26s and hydration lost the race. The job now builds and serves
   the standalone production server: cold `/cart` **0.56s**.
3. **Hydration mismatch** in the header: `history` was initialised from
   `localStorage` during the first client render. It now starts empty and fills in
   an effect.
4. **No catalog categories existed** (`"categories": []`), so the mega menu honestly
   rendered "no categories yet" and a spec requiring links could not pass. The
   seeder creates a published parent and child category.
5. Test bugs, fixed as bugs: `reachable()` waited for `.sf-shell, header` (either)
   so it resolved before the header streamed; the driver probe used
   `HTMLElement.onclick`, which React 19 never assigns, and its `.catch` swallowed
   the result.
6. The builder spec needed the product's real paths: a forced password change
   (`password_must_change`), the origin allowlist for cookie-auth writes
   (`CORS_ALLOWED_ORIGINS`), and one session per run instead of one per attempt
   against `throttle:5,1`.

**No `test.skip` remains** in `classic-storefront.spec.ts`. The previous skip only
existed because the credentials never reached the browser container.

### Gate integrity

The gate was also verified to fail honestly while getting here: it reported the
missing `simple` product state, the duplicated Composer step, the Playwright
client/image mismatch (1.62.1 against a 1.65.1 image), and the missing browser-job
`vendor/` — each as a distinct published comment rather than a silent pass. The
workspace repair is non-destructive: uncommitted work is copied to quarantine, and
only `vendor`, `node_modules`, `.next` and `.turbo` are removed, all of them the
job's own build output. Its process cleanup matches on `/proc/<pid>/cwd`, so it
stops only servers inside this workspace — verified with a decoy outside it.

## Confirmation run on the final SHA

The results above were reproduced on the final commit by dispatching the workflow
directly (the docs-only commit that followed did not touch the trigger paths), so
the numbers belong to the final SHA and not to the one before it:

`gh workflow run test-server-gate.yml --ref arena/4624cbfa-webinodashboard` →
run **49247235395** on **`2407f60`**, `workflow_dispatch`, matching the local HEAD.

| Job | Result |
| --- | --- |
| Backend (phpunit, isolated sqlite) | ✓ — 918 passed, 174 failed (5876 assertions) |
| Frontend (typecheck, tests, build) | ✓ |
| Backend (base vs branch full-suite diff) | ✓ — 0 regressions, 2 fixed (57 base → 55 branch) |
| Browser (Playwright, desktop + mobile) | ✓ — **11 passed, 0 failed, 0 skipped** (36.7s) |

Focused suites: 43 passed, 146 assertions. Identical counts to the run above, on
the final commit.

## The 174 backend failures, test by test

Earlier runs compared failing **class names**. That is not enough: two runs can report
the same 55 classes while a *different* test inside one of them fails, and the counts
would still match. The gate now compares JUnit test identity (`class::name`) and
publishes the four buckets; run **49252661305** on **`d25691b`** is the first run with
that data.

| Bucket | Count |
| --- | --- |
| Tests executed — base / branch | 1063 / 1092 |
| Failing tests — base / branch | 176 / 174 |
| **Regressed** (fail on branch, not on base) | **0** |
| **Fixed** (fail on base, not on branch) | **2** |
| Still failing with a **different** message | **0** |
| Still failing, identical message on both sides | **174** |

The two fixed tests are this branch's own work:
`SiteTypeDemoSeederTest::test_set_default_theme_endpoint` and
`SiteTypeProfilesBlogTest::test_blog_default_theme_is_in_catalog_for_blog` — the
default-theme fix (requirement #4) is what turned them green.

So no failure on this branch is caused by this branch, and none of the 174 changed
behaviour. Their exception types, from the same comment:

| Type | Count |
| --- | --- |
| `PHPUnit\Framework\ExpectationFailedException` | 107 |
| `Illuminate\Database\QueryException` | 41 |
| `Illuminate\Validation\ValidationException` | 15 |
| `Illuminate\Contracts\Container\BindingResolutionException` | 4 |
| `Error` | 4 |
| `ErrorException` | 2 |
| `PHPUnit\Framework\AssertionFailedError` | 1 |

The clusters are café/POS (menu import, phone reservations, reports, offline shifts),
accounting journals, and payment integrations — none of them touched by the classic
theme work. `AnalysisPipeline`-style assertions are not involved: every entry carries
a concrete exception type, so these are genuine failures and not missing fixtures.

**This is not "backend fully green".** 174 tests fail on this branch. They also fail,
with the same messages, on `5f9176a`; that is what makes them pre-existing, and this
branch makes no claim about their causes beyond that evidence.

### What the earlier class-name comparison could not see

It produced a class name that does not exist: `Tests\Feature\FinancialReportExportTe`,
a truncated `FinancialReportExportTest`. That is how the previous comment was built —
by scraping `FAILED Tests\…` out of PHPUnit's console output — and it is why the
numbers in it cannot be trusted. The JUnit report is now the only source.

### Per-test diff repeated, and what the gate now shows

The per-test comparison was reproduced on `90143e3` and `28e4486`: 0 regressions,
2 fixed, 174 identical each time. Three further runs in a row then exposed two
infrastructure defects and one genuine code defect — each reported as its own
failure rather than hidden in a count:

| Run | Commit | Result |
| --- | --- | --- |
| 49259135049 | `90143e3` | Backend ✓, diff ✓ (0 regressions), **Frontend ✗** — a real TS error in the price chart (`QuietResult` read without narrowing), fixed in `28dfe7c` and verified locally with the project's `tsc` (0 errors), builder suite 137/137, guards at baseline, eslint 0 on all touched files |
| 49265429343 | `28e4486` | Backend ✓, Frontend ✓, diff ✓, **Browser ✗** — client mismatch again, root cause: the spec step runs with `working-directory: frontend`, so `$PWD:/src` mounts `frontend/`, and the resolver at the repo root was not inside the mount; also the mismatch branch `tee`d the same log the outer pipe was writing, which is why the published log was 60 KB of NUL bytes instead of the alignment output. Both fixed in `80e889d` |
| 49274485178 | `80e889d` | Backend ✓, Frontend ✓, diff ✓ (1 reported regression, see below), **all four jobs killed at 11:43:39 by `No space left on device`** — the runner's own worker process died writing its log. Disk readings across runs: 92% → 97% → 95% (2.6 GB free). Cause: the base tree (a second full `backend/` with `vendor/`) was never removed after the diff job. Cleanup added in `65cf631` (base tree + JUnit files at job end, plus a bounded reclaim in the workspace script when free space < 5 GiB) |

The 1 regression reported in the last run was
`Tests\Feature\MarketplaceDigikalaTest::test_keys_generation_and_token_issue_from_encrypted_code`:
the Backend job ran the same suite on the same commit and it **passed** there
(174 failed vs 175 in the diff job's branch run), and the branch touches neither
digikala nor openssl. It is a flake, most probably from RSA key generation under
disk pressure. It is not declared harmless: the comparator now prints the failure
message for every regression (`failure_text()` reads the JUnit element text, not
just the `message` attribute, which is why all reasons used to be blank), so if it
repeats the next comment will say how it failed.

### Browser job, run 49252661305

That job did **not** fail a spec. It refused to run:

```
skipping the spec run: the Playwright client does not match the image
```

`npm i` had installed the image's version inside the checkout's own `node_modules`,
where `npx` still resolved the lock's stale client; the guard then failed the job on
the mismatch it had just failed to repair. Fixed in `782e830` by installing into a
scratch prefix the spec run actually invokes. The storefront itself was healthy in
that same job — the route probe answered 200 for `/`, `/shop`, `/cart`, `/checkout`,
`/account` and a product page, and the catalog carried all six product states.

## Outstanding

- The 174 pre-existing backend failures above: real, old, and out of scope here.
- `L64`/`L70`/`L71` in `p-audit-v2-status-matrix.md` were blocked only by "no browser";
  they are re-openable now and the desktop+mobile comparison is the remaining step.
- Live publish on parisma (`L72`): still blocked, see `p15-p16-status.md`.
