#!/usr/bin/env python3
"""List every builder widget and how many editable fields it really has.

"Exists" is not "editable": a widget in the registry with no fields is a component
a merchant cannot configure. This walks the registry (including the fields added at
runtime by `applyClassicDesignFields`) and prints the count per widget, so a
one-field widget stands out instead of hiding behind a long list.

It parses TypeScript with regexes rather than a compiler, so it is a *review* aid,
not a gate: it can miscount, but it never claims a field exists that does not.

Usage: python3 scripts/audit/widget-fields.py [--min N] [--json]
Exit:  0 = every widget has at least --min fields (default 1), 2 = registry not found
"""

from __future__ import annotations

import argparse
import json
import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
REGISTRY = ROOT / "frontend/src/builder/registry.ts"
DESIGN = ROOT / "frontend/src/builder/classic-design.ts"


def split_objects(text: str) -> list[str]:
    """Split a `[...]` body into top-level `{...}` chunks, brace-counting strings."""
    out, depth, buf, i = [], 0, "", 0
    quote = None
    while i < len(text):
        c = text[i]
        if quote:
            buf += c
            if c == "\\":
                buf += text[i + 1 : i + 2]
                i += 2
                continue
            if c == quote:
                quote = None
        elif c in "\"'`":
            quote = c
            buf += c
        elif c == "{":
            depth += 1
            buf += c
        elif c == "}":
            depth -= 1
            buf += c
            if depth == 0:
                out.append(buf)
                buf = ""
        elif depth > 0:
            buf += c
        i += 1
    return out


def count_fields(obj: str) -> list[str]:
    """Every `key: "x"` inside a widget definition, including nested repeater fields."""
    return re.findall(r'\bkey:\s*"([A-Za-z0-9_]+)"', obj)


def main() -> int:
    ap = argparse.ArgumentParser()
    ap.add_argument("--min", type=int, default=1, help="minimum fields for a widget to count as configurable")
    ap.add_argument("--json", action="store_true")
    args = ap.parse_args()

    if not REGISTRY.exists():
        print(f"registry not found: {REGISTRY}", file=sys.stderr)
        return 2

    src = REGISTRY.read_text(encoding="utf8")
    start = src.find("REGISTRY")
    body = src[start:] if start >= 0 else src
    widgets = []
    for obj in split_objects(body):
        m = re.search(r'\btype:\s*"([a-z0-9-]+)"', obj)
        if not m:
            continue
        label = re.search(r'\blabel:\s*"([^"]*)"', obj)
        widgets.append({"type": m.group(1), "label": label.group(1) if label else "", "keys": count_fields(obj)})

    if not widgets:
        print("parsed zero widgets — the parser is wrong, not the registry", file=sys.stderr)
        return 2

    # `applyClassicDesignFields` appends a shared block to most widgets at runtime.
    if DESIGN.exists():
        design = DESIGN.read_text(encoding="utf8")
        shared = count_fields(design.split("applyClassicDesignFields")[0])
        excluded = set(re.findall(r'"([a-z0-9-]+)"', (re.search(r"CLASSIC_DESIGN_EXCLUDED\s*=\s*new Set\(\[([^\]]*)\]", design) or re.match("", "")).group(1) if re.search(r"CLASSIC_DESIGN_EXCLUDED\s*=\s*new Set\(\[([^\]]*)\]", design) else ""))
        for w in widgets:
            if w["type"] not in excluded:
                w["keys"].extend(k for k in shared if k not in w["keys"])
            w["shared_design_fields"] = w["type"] not in excluded

    thin = [w for w in widgets if len(w["keys"]) < args.min]
    if args.json:
        print(json.dumps({"widgets": widgets, "below_min": [w["type"] for w in thin]}, ensure_ascii=False, indent=2))
    else:
        print(f"{len(widgets)} widgets\n")
        for w in sorted(widgets, key=lambda x: len(x["keys"])):
            mark = "  " if len(w["keys"]) >= args.min else "!!"
            print(f"{mark} {w['type']:26} {len(w['keys']):3d} fields  {w['label']}")
        if thin:
            print(f"\nbelow {args.min} fields: {', '.join(w['type'] for w in thin)}")
    return 0 if not thin else 1


if __name__ == "__main__":
    sys.exit(main())
