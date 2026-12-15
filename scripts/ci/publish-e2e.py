#!/usr/bin/env python3
"""Summarise a Playwright run and post it as a commit comment.

The browser job cannot hand its log back any other way: actions logs are not
retrievable from this self-hosted runner (the signed blob URL returns EOF). So the
run summarises itself and publishes the tail of its own output.

Counting is deliberately paranoid, because this gate once reported success with
every spec failing:
  * "N passed" comes from Playwright's own summary line;
  * failures come from the summary, falling back to counting "  1) " error headers;
  * a log with no "passed" line at all is reported as 0 passed, never as a pass.

Usage: publish-e2e.py <log> [--exit N]
Environment: GH_TOKEN, REPO, SHA.
"""
import json
import os
import re
import sys
import urllib.request

TAG = "<!-- e2e-run -->"
TAIL = 40000


def summarise(text: str) -> tuple[str, int, int, int, int]:
    passed = re.search(r"(\d+)\s+passed", text)
    failed = re.search(r"(\d+)\s+failed", text)
    skipped = re.search(r"(\d+)\s+skipped", text)
    # Playwright numbers failures as "  1) spec » test". Counting those catches a
    # crash before the summary is printed.
    errors = len(re.findall(r"^\s+[0-9]+\)\s", text, re.M))
    n_passed = int(passed.group(1)) if passed else 0
    n_failed = int(failed.group(1)) if failed else errors
    n_skipped = int(skipped.group(1)) if skipped else 0
    head = (
        f"**Browser (desktop + mobile):** {n_passed} passed, "
        f"{n_failed} failed, {n_skipped} skipped"
        if passed or failed
        else "**Browser (desktop + mobile):** the run produced no Playwright summary"
    )
    return head, n_passed, n_failed, n_skipped, errors


def main() -> int:
    if len(sys.argv) < 2:
        print("usage: publish-e2e.py <log> [--exit N]", file=sys.stderr)
        return 2
    path = sys.argv[1]
    rc = 0
    if "--exit" in sys.argv:
        rc = int(sys.argv[sys.argv.index("--exit") + 1])

    try:
        with open(path, encoding="utf-8", errors="replace") as fh:
            text = fh.read()
    except OSError as exc:
        text = f"(no browser log: {exc})"

    head, n_passed, n_failed, n_skipped, _ = summarise(text)
    body = f"{TAG}\n{head}\n\n```\n{text[-TAIL:]}\n```"

    token, repo, sha = (os.environ.get(k, "") for k in ("GH_TOKEN", "REPO", "SHA"))
    if not (token and repo and sha):
        print("publish-e2e: no token/repo/sha", file=sys.stderr)
    else:
        req = urllib.request.Request(
            f"https://api.github.com/repos/{repo}/commits/{sha}/comments",
            data=json.dumps({"body": body[:60000]}).encode(),
            method="POST",
            headers={
                "Authorization": f"Bearer {token}",
                "Accept": "application/vnd.github+json",
                "Content-Type": "application/json",
                "User-Agent": "webino-gate",
            },
        )
        try:
            with urllib.request.urlopen(req, timeout=30) as res:
                print(f"e2e_comment={res.status}")
        except Exception as exc:  # noqa: BLE001
            print(f"publish-e2e: post failed ({exc})", file=sys.stderr)

    # The verdict is decided here, not by the shell pipeline, because the pipeline's
    # exit status was the thing that lied. Any of these is a failure:
    #   * a non-zero exit from Playwright;
    #   * no passing specs at all (the original false green: 0 passed, 11 failed);
    #   * any failing spec, even if others passed (4 passed / 2 failed went green).
    if rc != 0 or n_passed == 0 or n_failed > 0:
        print(
            f"e2e verdict: FAIL (exit={rc}, passed={n_passed}, "
            f"failed={n_failed}, skipped={n_skipped})",
            file=sys.stderr,
        )
        return 1
    # A run where everything skipped is not coverage. "11 skipped" with exit 0 is
    # precisely how this gate looked green while asserting nothing.
    if n_skipped > 0:
        print(
            f"e2e verdict: FAIL ({n_skipped} specs skipped — a skipped spec proves nothing)",
            file=sys.stderr,
        )
        return 1
    print(f"e2e verdict: PASS ({n_passed} passed)", file=sys.stderr)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
