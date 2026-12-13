import { defineConfig, devices } from "@playwright/test"

/**
 * Config for the self-hosted runner's e2e job.
 *
 * Playwright's CDN is geo-blocked from that runner, so Chromium cannot be
 * downloaded onto the host. The job therefore runs this config *inside* the
 * `mcr.microsoft.com/playwright` image, which already ships the browser. That
 * image mounts the repo at /src, so testDir is absolute here rather than the
 * usual "./e2e" relative to this file.
 */
export default defineConfig({
  testDir: "/src/e2e",
  fullyParallel: true,
  retries: 1,
  workers: 1,
  reporter: "list",
  use: {
    baseURL: process.env.PLAYWRIGHT_BASE_URL ?? "http://127.0.0.1:3080",
    trace: "on-first-retry",
  },
  projects: [{ name: "chromium", use: { ...devices["Desktop Chrome"] } }],
})
