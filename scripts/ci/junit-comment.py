#!/usr/bin/env python3
"""Turn a PHPUnit JUnit report into the backend job's commit comment body.

The old comment listed failing *class names* only, which hides the thing that
matters: whether a specific assertion started failing. This lists every failing
test case with its failure type and message, then the class roll-up with counts so
the totals stay comparable with older runs.

Usage:
    junit-comment.py <junit.xml> <summary.txt> <out.json> [--tag backend-run]

`summary.txt` is the `Tests:` line from the console output; when it is missing the
JUnit numbers are used instead, and the comment says so.
"""

from __future__ import annotations

import json
import sys
import xml.etree.ElementTree as ET

MAX_BODY = 60000
MAX_TESTS = 300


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


def read_summary(path: str) -> str:
    try:
        with open(path, encoding="utf-8", errors="replace") as fh:
            return fh.read().strip()
    except OSError:
        return ""


def collect(path: str) -> tuple[int, list[dict[str, str]]]:
    root = ET.parse(path).getroot()
    total = 0
    failures: list[dict[str, str]] = []

    for case in root.iter("testcase"):
        total += 1
        bad = [c for c in case if c.tag in ("failure", "error")]
        if not bad:
            continue
        cls = case.get("class") or case.get("classname") or "?"
        failures.append(
            {
                "class": cls,
                "name": case.get("name") or "?",
                "kind": bad[0].get("type") or bad[0].tag,
                "message": failure_text(bad[0])[:220],
            }
        )

    return total, failures


def build(tag: str, summary: str, total: int, failures: list[dict[str, str]]) -> str:
    by_class: dict[str, int] = {}
    for f in failures:
        by_class[f["class"]] = by_class.get(f["class"], 0) + 1

    lines = [f"<!-- {tag} -->"]

    if summary:
        lines.append(f"**Summary:** {summary}")
    if total:
        lines.append(
            f"**Test cases executed:** {total}  "
            f"**Failing test cases:** {len(failures)}  "
            f"**Failing classes:** {len(by_class)}"
        )

    lines += ["", "### Failing tests with reasons", "```"]
    if failures:
        for f in failures[:MAX_TESTS]:
            lines.append(f"{f['class']}::{f['name']}")
            lines.append(f"    [{f['kind']}] {f['message']}")
        if len(failures) > MAX_TESTS:
            lines.append(f"... and {len(failures) - MAX_TESTS} more")
    else:
        lines.append("(none)")
    lines += ["```", "", "### Failing classes (count of failing tests)", "```"]
    if by_class:
        lines += [f"{k}  ({v})" for k, v in sorted(by_class.items())]
    else:
        lines.append("(none)")
    lines.append("```")

    return "\n".join(lines)


def main(argv: list[str]) -> int:
    args = [a for a in argv[1:] if not a.startswith("--")]
    tag = "backend-run"
    if "--tag" in argv:
        idx = argv.index("--tag")
        if idx + 1 < len(argv):
            tag = argv[idx + 1]

    if len(args) < 3:
        print("usage: junit-comment.py <junit.xml> <summary.txt> <out.json> [--tag name]",
              file=sys.stderr)
        return 2

    junit_path, summary_path, out_path = args[0], args[1], args[2]
    summary = read_summary(summary_path)

    try:
        total, failures = collect(junit_path)
    except (OSError, ET.ParseError) as exc:
        body = (
            f"<!-- {tag} -->\n**Summary:** {summary or 'n/a'}\n\n"
            f"No JUnit report could be read: {exc}\n"
            "The suite may have aborted before running; the console log is authoritative."
        )
    else:
        body = build(tag, summary, total, failures)

    with open(out_path, "w", encoding="utf-8") as fh:
        json.dump({"body": body[:MAX_BODY]}, fh)

    print(f"wrote {out_path}: {len(body)} chars")
    return 0


if __name__ == "__main__":
    raise SystemExit(main(sys.argv))
