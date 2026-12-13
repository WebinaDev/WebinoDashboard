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

## Outstanding

* Commit `81c9ed4` is **committed locally but not pushed** — GitHub access was
  lost mid-session (`gh` returns 403 rate limit, git push cannot resolve a
  credential). It needs one `git push` from a machine with working credentials.
* One full green browser run is still owed, on a commit that includes 81c9ed4.
