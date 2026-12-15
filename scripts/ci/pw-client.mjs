#!/usr/bin/env node
/**
 * Find a `@playwright/test` client whose version matches the browser image.
 *
 * Why this exists: the specs run inside `mcr.microsoft.com/playwright:vX.Y.Z-*`,
 * whose on-disk browser build (`chromium-1234`) only matches the client of the
 * same version. The checkout's `node_modules` is whatever the lock pinned, which
 * can be older, and `npx`/module resolution always prefers it — so an older client
 * launches a browser directory that does not exist and every spec dies in ~4 ms.
 *
 * The previous attempt ran `npm i` into the checkout on the runner, which either
 * did nothing (network blocked, protected directory) or was shadowed by the old
 * copy, and the failure was reported 100 lines later as a version mismatch.
 *
 * This searches, in order, for a client whose version equals the image tag:
 *
 *   1. `--scratch` (default `/pw-client`) — an install the workflow can prepare
 *   2. the image's own global npm root — present in some tags, needs no network
 *   3. the checkout — only if it already matches, which is the honest case
 *
 * `--link` then points `/src/node_modules` at the winner, because the spec files
 * import `@playwright/test` themselves: fixing the CLI alone leaves the spec
 * loading the stale runner and the mismatch simply moves.
 *
 * Usage:
 *   node scripts/ci/pw-client.mjs --want 1.65.1            # print the directory
 *   node scripts/ci/pw-client.mjs --want 1.65.1 --link     # make /src resolve to it
 *   node scripts/ci/pw-client.mjs --want 1.65.1 --json      # full report, exit 3 if none
 *
 * Exit: 0 = found, 3 = no matching client (with every candidate and its version
 * printed), 4 = bad arguments.
 */

import fs from "node:fs";
import path from "node:path";
import { execFileSync } from "node:child_process";

function arg(name, fallback = null) {
  const i = process.argv.indexOf(`--${name}`);
  return i >= 0 && process.argv[i + 1] ? process.argv[i + 1] : fallback;
}

const want = arg("want");
const wantsJson = process.argv.includes("--json");
const wantsLink = process.argv.includes("--link");
const src = arg("src", "/src");
const scratch = arg("scratch", "/pw-client");

if (!want) {
  console.error("pw-client: --want <version> is required");
  process.exit(4);
}

function versionOf(dir) {
  try {
    return JSON.parse(fs.readFileSync(path.join(dir, "package.json"), "utf8")).version ?? null;
  } catch {
    return null;
  }
}

function globalRoot() {
  // Inside the image this is where a preinstalled client lives; when it is not
  // installed it simply prints a path that holds no @playwright/test.
  for (const cmd of [["npm", ["root", "-g"]], ["npm", ["root"]]]) {
    try {
      const out = execFileSync(cmd[0], cmd[1], { encoding: "utf8", stdio: ["ignore", "pipe", "ignore"] }).trim();
      if (out) return out;
    } catch {
      /* npm may be absent; the other candidates still apply */
    }
  }
  return null;
}

const gRoot = globalRoot();
const candidates = [
  { source: "scratch", dir: path.join(scratch, "node_modules/@playwright/test") },
  ...(gRoot ? [{ source: "image-global", dir: path.join(gRoot, "@playwright/test") }] : []),
  { source: "checkout", dir: path.join(src, "node_modules/@playwright/test") },
].map((c) => ({ ...c, version: versionOf(c.dir) }));

const winner = candidates.find((c) => c.version === want) ?? null;

if (wantsJson) {
  console.log(JSON.stringify({ want, winner, candidates }, null, 2));
}

if (!winner) {
  if (!wantsJson) {
    console.error(`pw-client: no @playwright/test ${want} found`);
    for (const c of candidates) console.error(`  ${c.source.padEnd(13)} ${c.version ?? "(absent)".padEnd(9)} ${c.dir}`);
  }
  process.exit(3);
}

if (wantsLink) {
  // The spec files import the package by name, so the *resolved* copy has to be the
  // matching one. `node_modules` is disposable build output (the runner's reclaim
  // step deletes it), which is why replacing the directory is acceptable here.
  const modules = path.join(src, "node_modules");
  fs.mkdirSync(modules, { recursive: true });
  // The packages live in different places: `@playwright/test` is scoped (so its parent
  // is `node_modules/@playwright`, not `node_modules`), while `playwright` and
  // `playwright-core` are siblings of the scope. Deriving a common parent from
  // `winner.dir` put both into `@playwright/@playwright/...` and the copy silently
  // found nothing — the link reported success and changed no file.
  const roots = new Set([
    path.dirname(winner.dir), // …/node_modules/@playwright
    path.dirname(path.dirname(winner.dir)), // …/node_modules
  ]);
  for (const name of ["@playwright/test", "playwright", "playwright-core"]) {
    const target = path.join(modules, name);
    const from = [...roots].map((root) => path.join(root, name)).find((candidate) => fs.existsSync(candidate));
    if (!from) {
      console.error(`pw-client: ${name} is not next to the winning client — leaving the existing copy`);
      continue;
    }
    fs.rmSync(target, { recursive: true, force: true });
    fs.mkdirSync(path.dirname(target), { recursive: true });
    // Copy rather than symlink: some bundlers and Node's ESM resolver treat a symlinked
    // package's realpath as outside the project, which then re-resolves `playwright`.
    fs.cpSync(from, target, { recursive: true });
  }
  console.log(`pw-client: linked ${want} from ${winner.source} into ${modules}`);
}

if (!wantsJson) console.log(winner.dir);
