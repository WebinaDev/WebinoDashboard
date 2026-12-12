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
