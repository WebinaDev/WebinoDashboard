#!/usr/bin/env python3
"""Check that every key in the classic settings type contract has an editor control.

The claim audited here is "all N live theme keys have a control in the dashboard".
Counting keys in the type file proves nothing on its own — what matters is that
each one is also *referenced* by the editor panel, so a merchant can actually
change it. This script pairs the two files and reports any key the panel never
mentions.

It is a static check, not a substitute for using the panel: a key can be
referenced without being wired to a visible input (e.g. only read to compute a
label). So a "covered" result means "not obviously missing", and an uncovered
key is a definite gap worth fixing.

Usage:
    python3 scripts/audit/settings-coverage.py [--json]

Exit codes: 0 = every key referenced, 1 = uncovered keys found, 2 = input files
missing or the contract could not be parsed.
"""

from __future__ import annotations

import argparse
import json
import re
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parents[2]
TYPES = ROOT / "frontend/src/kernel/theme-types.ts"
PANEL = ROOT / "frontend/src/views/settings/panels/StorefrontAppearancePanel.tsx"

# The contract root is a type alias that intersects another type, so its own body
# is not the whole story: `ClassicThemeSettings` starts from
# `StorefrontAppearanceColors & { ... }`. Both are parsed.
CONTRACT_TYPES = ("StorefrontAppearanceColors", "ClassicThemeSettings")

# Keys that exist in the contract but are deliberately not given their own control,
# each with the editable key that does the same job. Anything not listed here and not
# referenced by the panel is a real gap, which is the point of the check.
SUPERSEDED = {
    # The reference stored one flat `gallery` option; Webino has both a legacy root
    # key (`pdp_gallery_style`) and the per-page commerce key the panel edits
    # (`gallery_thumbs`). classic-product.tsx reads `commerce.gallery_thumbs ||
    # theme.pdp_gallery_style`, so the commerce control is what a merchant uses and
    # the root key survives only as a fallback for older saved settings.
    "pdp_gallery_style": "commerce.gallery_thumbs",
    # ANDed with the editable `sticky_cart_mobile`, so turning that off already hides
    # the sticky bar. A second switch would let the two disagree.
    "sticky_add_to_cart": "commerce.sticky_cart_mobile",
    # Never read anywhere: the card reads `commerce.card_installment_enabled`, which
    # has a control. Leaving an unread key in the contract invites someone to "fix" a
    # setting that has no effect.
    "show_installment_badge": "commerce.card_installment_enabled",
}


def type_body(source: str, name: str) -> str | None:
    """Return the text between the braces of `type <name> = ... {` and its match."""
    match = re.search(rf"\bexport type {re.escape(name)}\s*=\s*[^{{]*\{{", source)
    if not match:
        return None
    start = match.end() - 1  # the opening brace
    depth = 0
    for i in range(start, len(source)):
        ch = source[i]
        if ch == "{":
            depth += 1
        elif ch == "}":
            depth -= 1
            if depth == 0:
                return source[start : i + 1]
    return None


def strip_comments(text: str) -> str:
    text = re.sub(r"/\*.*?\*/", "", text, flags=re.S)
    return re.sub(r"//[^\n]*", "", text)


def keys_of(body: str) -> list[str]:
    """Top-level property names of an object type body (nested blocks are separate).

    Nested groups are returned as `group.sub` pairs as well, because a panel can
    cover `typography` as a whole or per field and both are legitimate.
    """
    text = strip_comments(body)[1:-1]  # drop outer braces
    found: list[str] = []
    depth = 0
    buffer = ""
    for ch in text:
        if ch == "{":
            # the buffered property so far opens a nested group
            nested = re.search(r"([A-Za-z_$][\w$]*)\??\s*:\s*$", buffer)
            if nested:
                found.append(nested.group(1))
            depth += 1
            buffer = ""
            continue
        if ch == "}":
            depth -= 1
            buffer = ""
            continue
        if depth == 0:
            buffer += ch
            if ch == "\n":
                m = re.match(r"\s*([A-Za-z_$][\w$]*)\??\s*:", buffer)
                if m:
                    found.append(m.group(1))
                buffer = ""
    return found


def nested_keys(source: str) -> dict[str, list[str]]:
    """Map each inline object-typed property to its own property names."""
    result: dict[str, list[str]] = {}
    text = strip_comments(source)
    for m in re.finditer(r"([A-Za-z_$][\w$]*)\??\s*:\s*\{", text):
        start = m.end() - 1
        depth = 0
        for i in range(start, len(text)):
            if text[i] == "{":
                depth += 1
            elif text[i] == "}":
                depth -= 1
                if depth == 0:
                    result[m.group(1)] = keys_of(text[start : i + 1])
                    break
    return result


def main() -> int:
    parser = argparse.ArgumentParser()
    parser.add_argument("--json", action="store_true", help="machine-readable output")
    args = parser.parse_args()

    for path in (TYPES, PANEL):
        if not path.exists():
            print(f"missing input: {path}", file=sys.stderr)
            return 2

    types_src = TYPES.read_text(encoding="utf8")
    panel_src = PANEL.read_text(encoding="utf8")

    bodies = []
    for name in CONTRACT_TYPES:
        body = type_body(types_src, name)
        if body is None:
            print(f"could not parse type {name}", file=sys.stderr)
            return 2
        bodies.append(body)

    top: list[str] = []
    for body in bodies:
        for key in keys_of(body):
            if key not in top:
                top.append(key)

    if not top:
        print("parsed zero keys from the contract — the parser is wrong, not the code", file=sys.stderr)
        return 2

    # A key counts as covered when the panel names it anywhere as a whole word. The
    # panel reaches settings three ways — `setSection("footer", { support_phone: v })`,
    # `t("support_phone")`, and `footer.brand_links` — so matching only quoted strings
    # reported dozens of fields as missing that are in fact editable.
    def covered(key: str) -> bool:
        return re.search(rf"(?<![\w$]){re.escape(key)}(?![\w$])", panel_src) is not None

    # Match on the raw source: strip_comments() removes the very tag being looked for.
    # The comment must be immediately followed by the property it documents, otherwise
    # a deprecation note on a group would mark its first child as deprecated.
    # Collected over *every* property, not only the top-level ones: `copyright` lives
    # in the nested footer group, so restricting this to `top` silently dropped it and
    # the nested report kept demanding a control for a field the code calls removed.
    deprecated = sorted(
        {
            m.group(1)
            for m in re.finditer(r"@deprecated[^*]*\*/\s*([A-Za-z_$][\w$]*)\??\s*:", types_src)
        }
    )

    uncovered = [k for k in top if not covered(k) and k not in SUPERSEDED and k not in deprecated]
    superseded = {k: SUPERSEDED[k] for k in top if not covered(k) and k in SUPERSEDED}

    # A `@deprecated` key is not a control gap: the code says it is not meant to be
    # edited. Detect the tag rather than listing keys here, or the list goes stale the
    # next time something is deprecated.
    # A second, separate failure mode: a key that *is* editable but that no storefront
    # component reads. `offers_banner_mobile` had a media picker in the panel and was
    # read by nothing, so a merchant uploaded a mobile banner and saw no banner at all.
    # "Consumed" means referenced outside the panel and outside the type file itself.
    renderers = [
        p
        for p in (ROOT / "frontend/src").rglob("*.tsx")
        if p.is_file() and PANEL not in p.parents and p != PANEL
    ]
    renderers += [
        p
        for p in (ROOT / "frontend/src").rglob("*.ts")
        if p.is_file() and p != TYPES and "views/settings" not in str(p)
    ]
    render_src = "\n".join(p.read_text(encoding="utf8", errors="ignore") for p in renderers)

    def consumed(key: str) -> bool:
        return re.search(rf"(?<![\w$]){re.escape(key)}(?![\w$])", render_src) is not None

    # Only keys the panel edits can be "edited but ignored" — a key with no control is
    # already reported above.
    edited_but_unread = sorted(k for k in top if covered(k) and not consumed(k) and k not in deprecated)

    nested = nested_keys(bodies[1])
    nested_after = nested
    nested_report = {}
    for group, children in nested.items():
        if not children:
            continue
        # The panel addresses a child directly (`label={t("support_phone")}`), not as
        # `group.child`, so testing the dotted form reported every field as missing.
        missing = [c for c in children if not covered(c) and c not in deprecated]
        nested_report[group] = missing

    # Nested keys are checked the same way: the leaf is what a component reads.
    edited_but_unread += sorted(
        {
            child
            for children in nested_after.values()
            for child in children
            if covered(child) and not consumed(child) and child not in deprecated
        }
    )

    deprecated_top = [k for k in deprecated if k in top]
    owned = [k for k in top if covered(k)]
    result = {
        "contract_keys": len(top),
        "with_own_control": len(owned),
        "superseded": superseded,
        "deprecated": deprecated_top,
        "uncovered": uncovered,
        "edited_but_unread": edited_but_unread,
        "nested_groups": nested_report,
    }

    if args.json:
        print(json.dumps(result, ensure_ascii=False, indent=2))
    else:
        print(f"contract keys: {len(top)}")
        # Three disjoint buckets, so the numbers add up to the total and a reader can
        # see at a glance that nothing was quietly dropped.
        print(f"  with their own control: {len(owned)}")
        print(f"  superseded by an editable key: {len(superseded)}")
        for key, replacement in superseded.items():
            print(f"    - {key} -> {replacement}")
        print(f"  marked @deprecated: {len(deprecated_top)}")
        if deprecated_top:
            print(f"    {', '.join(deprecated_top)}")
        print(f"  unexplained: {len(uncovered)}")
        if edited_but_unread:
            print(f"  editable but read by no component: {len(edited_but_unread)}")
            for key in edited_but_unread:
                print(f"    - {key}")
        if uncovered:
            print("\nkeys the panel never mentions:")
            for key in uncovered:
                print(f"  - {key}")
        else:
            print("\nevery contract key is referenced by the editor panel")
        for group, missing in nested_report.items():
            if missing:
                print(f"\n{group}: no control for {', '.join(missing)}")

    # Both are real defects: a key nobody can edit, and a control that changes nothing.
    return 1 if (uncovered or edited_but_unread) else 0


if __name__ == "__main__":
    sys.exit(main())
