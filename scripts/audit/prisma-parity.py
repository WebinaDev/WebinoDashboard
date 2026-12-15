#!/usr/bin/env python3
"""Compare the live store's snapshot with what this build serves.

Requirement: parisma.webinaagency.ir must match parisma.ir — same pages, content,
desktop/mobile banners, stories, menus and settings. Most of that needs the live
store's data, which cannot be reached from here. This script makes the comparison
*executable* so it is not prose: give it a snapshot of the source store and it
reports, item by item, what matches, what differs, and what is missing here.

Input is a JSON file (see --template for the exact shape):

    {
      "pages":     [{"slug": "about", "title": "…", "state": "publish"}, …],
      "products":  [{"slug": "…", "type": "simple", "price": 1200000, "state": "simple"}, …],
      "banners":   [{"key": "header", "desktop": "https://…", "mobile": "https://…"}, …],
      "stories":   [{"title": "…", "image": "https://…", "href": "…"}, …],
      "menus":     [{"location": "header", "label": "…", "href": "…", "children": [...]}, …],
      "settings":  {"primary_color": "#f04055", "show_rating": true, …}
    }

Everything is optional: an absent section is reported as "not supplied", never as
a match. That is deliberate — the failure mode this script exists to prevent is a
comparison that reports success because it had nothing to compare.

Usage:
    python3 scripts/audit/prisma-parity.py --source snapshot.json \
        --target target.json [--json]

Exit codes:
    0 = every supplied item is present on the target
    1 = at least one supplied item is missing or differs
    2 = no comparable input (missing file, empty snapshot, unknown shape)
"""

from __future__ import annotations

import argparse
import json
import sys
from pathlib import Path

SECTIONS = ("pages", "products", "banners", "stories", "menus", "settings")

TEMPLATE = {
    "pages": [{"slug": "about", "title": "درباره ما", "state": "publish"}],
    "products": [{"slug": "sample", "type": "simple", "price": 1200000, "state": "simple"}],
    "banners": [{"key": "header", "desktop": "https://example.test/d.jpg", "mobile": "https://example.test/m.jpg"}],
    "stories": [{"title": "داستان نمونه", "image": "https://example.test/s.jpg", "href": "/shop"}],
    "menus": [{"location": "header", "label": "فروشگاه", "href": "/shop", "children": []}],
    "settings": {"primary_color": "#f04055", "show_rating": True},
}


def load(path: str) -> dict:
    data = json.loads(Path(path).read_text(encoding="utf8"))
    if not isinstance(data, dict):
        raise ValueError("snapshot root must be an object")
    return data


def index(rows: list, key: str) -> dict:
    out = {}
    for row in rows:
        if isinstance(row, dict) and row.get(key) is not None:
            out[str(row[key])] = row
    return out


def compare_list(name: str, key: str, source: list, target: list) -> dict:
    """Presence + field-level differences for one list section."""
    src = index(source, key)
    tgt = index(target, key)
    missing = sorted(set(src) - set(tgt))
    extra = sorted(set(tgt) - set(src))
    differing = {}
    for ident in sorted(set(src) & set(tgt)):
        left, right = src[ident], tgt[ident]
        fields = {
            f: {"source": left.get(f), "target": right.get(f)}
            for f in set(left) | set(right)
            if f != key and left.get(f) != right.get(f)
        }
        if fields:
            differing[ident] = fields
    return {
        "section": name,
        "source_count": len(src),
        "target_count": len(tgt),
        "missing": missing,
        "extra": extra,
        "differing": differing,
        "ok": not missing and not differing,
    }


def compare_settings(source: dict, target: dict) -> dict:
    """Only source keys matter: the target may hold values the source never had."""
    missing = sorted(k for k in source if k not in target)
    differing = {
        k: {"source": source[k], "target": target[k]}
        for k in source
        if k in target and target[k] != source[k]
    }
    return {
        "section": "settings",
        "source_count": len(source),
        "target_count": len(target),
        "missing": missing,
        "extra": [],
        "differing": differing,
        "ok": not missing and not differing,
    }


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--source", help="snapshot of the live store (parisma.ir)")
    parser.add_argument("--target", help="snapshot of this build (parisma.webinaagency.ir)")
    parser.add_argument("--json", action="store_true")
    parser.add_argument("--template", action="store_true", help="print the input shape and exit")
    args = parser.parse_args()

    if args.template:
        print(json.dumps(TEMPLATE, ensure_ascii=False, indent=2))
        return 0

    if not args.source or not args.target:
        print("--source and --target are both required (or use --template)", file=sys.stderr)
        return 2
    try:
        source = load(args.source)
        target = load(args.target)
    except (OSError, ValueError) as exc:
        print(f"cannot read a snapshot: {exc}", file=sys.stderr)
        return 2

    supplied = [s for s in SECTIONS if s in source]
    if not supplied:
        print("the source snapshot has none of the comparable sections — nothing to compare", file=sys.stderr)
        return 2

    results = []
    for name in supplied:
        if name == "settings":
            results.append(compare_settings(source["settings"] or {}, target.get("settings") or {}))
            continue
        key = {"pages": "slug", "products": "slug", "banners": "key", "stories": "title", "menus": "label"}[name]
        results.append(compare_list(name, key, source[name] or [], target.get(name) or []))

    unsupplied = [s for s in SECTIONS if s not in source]
    verdict = all(r["ok"] for r in results)

    if args.json:
        print(json.dumps({"verdict": verdict, "sections": results, "not_supplied": unsupplied}, ensure_ascii=False, indent=2))
    else:
        for r in results:
            mark = "OK  " if r["ok"] else "FAIL"
            print(f"{mark} {r['section']}: source {r['source_count']} / target {r['target_count']}")
            for ident in r["missing"]:
                print(f"       missing on target: {ident}")
            for ident in r["extra"]:
                print(f"       only on target: {ident}")
            for ident, fields in r["differing"].items():
                if r["section"] == "settings":
                    # Settings differ per key, not per row: `ident` is the key itself.
                    print(f"       differs: {ident}: {fields['source']!r} != {fields['target']!r}")
                    continue
                print(f"       differs: {ident}")
                for field, pair in fields.items():
                    print(f"         {field}: {pair['source']!r} != {pair['target']!r}")
        if unsupplied:
            print(f"\nnot supplied by the source snapshot (cannot be compared): {', '.join(unsupplied)}")
        print("\nverdict:", "every supplied item matches" if verdict else "differences above")

    return 0 if verdict else 1


if __name__ == "__main__":
    sys.exit(main())
