#!/usr/bin/env python3
"""Compare two PHPUnit JUnit reports test by test, not class by class.

The gate used to compare failing *class names*, which cannot see the difference
between "this class was already broken" and "this class was broken and a different
test in it broke too". Two runs can report the same 55 classes while a new
assertion fails inside one of them, and a class-level diff calls that "no
regressions".

This compares the identity of each failing test — testcase `class` plus `name` —
and refuses to claim anything it cannot prove:

  * a test failing only on the branch is a regression;
  * a test failing only on base is fixed;
  * the same test failing on both, with a different failure message, is reported
    as CHANGED rather than quietly counted as "pre-existing";
  * if either report is missing or contains no test cases at all, the comparison
    is impossible and the exit code says so instead of reporting zero regressions.

Usage:
    compare-failures.py <base.xml> <branch.xml> [--format json|markdown]

Exit codes:
    0  comparison possible, no regressions
    1  comparison possible, at least one regression
    2  comparison impossible (missing/empty report) — never a pass
"""

from __future__ import annotations

import json
import sys
import xml.etree.ElementTree as ET

# PHPUnit writes <failure>/<error> children on failing testcases. Skipped and
# incomplete tests are not failures and must not be counted as such.
FAILURE_TAGS = {"failure", "error"}


def failure_text(child) -> str:
    """The failure message, wherever the reporter put it.

    PHPUnit writes the message as the element's *text* and repeats a short form in
    the `message` attribute; some reporters do the opposite. Reading only the
    attribute is why every published reason read `[Type] ` with nothing after it —
    the data was in the file the whole time. Prefer the text because it carries the
    assertion detail, fall back to the attribute.
    """
    text = " ".join(" ".join(child.itertext()).split())
    attr = " ".join((child.get("message") or "").split())
    return (text or attr)[:300]


def load(path: str) -> dict[str, dict[str, str]]:
    """Return {test-id: {"message": ..., "type": ...}} for every failing test."""
    root = ET.parse(path).getroot()
    failed: dict[str, dict[str, str]] = {}

    for case in root.iter("testcase"):
        children = [c for c in case if c.tag in FAILURE_TAGS]
        if not children:
            continue

        cls = case.get("class") or case.get("classname") or ""
        name = case.get("name") or ""
        # A data-provider test carries the data set in `name`; `file`/`line` are
        # not part of identity because they move when unrelated code is inserted.
        failed[f"{cls}::{name}"] = {
            "type": (children[0].get("type") or "").strip(),
            "message": failure_text(children[0]),
        }

    return failed


def count_cases(path: str) -> int:
    return sum(1 for _ in ET.parse(path).getroot().iter("testcase"))


def diff(base: dict[str, dict[str, str]], branch: dict[str, dict[str, str]]) -> dict:
    base_ids, branch_ids = set(base), set(branch)
    regressed = sorted(branch_ids - base_ids)
    fixed = sorted(base_ids - branch_ids)
    common = sorted(base_ids & branch_ids)

    changed = [
        {
            "test": t,
            "base": base[t]["message"],
            "branch": branch[t]["message"],
        }
        for t in common
        if base[t]["message"] != branch[t]["message"]
    ]

    return {
        "base_failing": len(base),
        "branch_failing": len(branch),
        "regressed": regressed,
        # The failure messages of the regressed tests. Without them the comment says
        # "this test regressed" and nothing about *how* — which is the first thing
        # anyone needs to diagnose it. A flaky test is indistinguishable from a real
        # break if all you are told is the test name.
        "regressed_detail": {t: branch[t]["message"] for t in regressed},
        "fixed": fixed,
        "changed": changed,
        "unchanged": len(common) - len(changed),
    }


def markdown(result: dict, base_total: int, branch_total: int) -> str:
    lines = [
        "<!-- base-vs-branch -->",
        f"**Tests executed — base:** {base_total}  **branch:** {branch_total}",
        f"**Failing tests — base:** {result['base_failing']}  **branch:** {result['branch_failing']}",
        f"**Regressions introduced by this branch:** {len(result['regressed'])}",
        f"**Failures fixed by this branch:** {len(result['fixed'])}",
        f"**Still failing, same message:** {result['unchanged']}",
        "",
        "### Regressed (fails on branch, not on base)",
        "```",
    ]
    if result["regressed"]:
        for test in result["regressed"]:
            lines.append(test)
            message = (result.get("regressed_detail") or {}).get(test, "")
            if message:
                lines.append(f"    {message}")
    else:
        lines.append("(none)")
    lines += [
        "```",
        "",
        "### Fixed (fails on base, not on branch)",
        "```",
        *(result["fixed"] or ["(none)"]),
        "```",
        "",
        "### Still failing but with a different message",
        "```",
    ]
    if result["changed"]:
        for item in result["changed"][:40]:
            lines.append(item["test"])
            lines.append(f"    base  : {item['base']}")
            lines.append(f"    branch: {item['branch']}")
    else:
        lines.append("(none)")
    lines += [
        "```",
        "",
        "> Per-test identity: class + test name. A class that fails on both sides "
        "counts as pre-existing only if the same tests fail with the same message.",
    ]
    return "\n".join(lines)


def main(argv: list[str]) -> int:
    args = [a for a in argv[1:] if not a.startswith("--format")]
    fmt = "json"
    if "--format" in argv:
        idx = argv.index("--format")
        if idx + 1 < len(argv):
            fmt = argv[idx + 1]

    if len(args) < 2:
        print("usage: compare-failures.py <base.xml> <branch.xml> [--format json|markdown]",
              file=sys.stderr)
        return 2

    base_path, branch_path = args[0], args[1]

    try:
        base_total, branch_total = count_cases(base_path), count_cases(branch_path)
        base, branch = load(base_path), load(branch_path)
    except (OSError, ET.ParseError) as exc:
        print(f"cannot compare: {exc}", file=sys.stderr)
        return 2

    # A report with no testcases means the suite aborted before running: an empty
    # base report would make every branch failure look regressed, and an empty
    # branch report would make every base failure look fixed. Neither is a result.
    if base_total == 0 or branch_total == 0:
        print(
            f"cannot compare: base executed {base_total} tests, branch executed "
            f"{branch_total}; one of them did not run",
            file=sys.stderr,
        )
        return 2

    result = diff(base, branch)

    if fmt == "markdown":
        print(markdown(result, base_total, branch_total))
    else:
        print(json.dumps({**result, "base_total": base_total,
                          "branch_total": branch_total}, indent=2))

    return 1 if result["regressed"] else 0


if __name__ == "__main__":
    raise SystemExit(main(sys.argv))
