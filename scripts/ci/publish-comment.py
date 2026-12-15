#!/usr/bin/env python3
"""Post a workspace file as a commit comment, for diagnosing a self-hosted runner.

Job logs are not retrievable from this runner through the API (the signed blob URL
returns EOF), so anything a workflow needs to tell us has to arrive some other way.
Commit comments are that channel. Keeping the logic here — instead of an inline
`python3 - <<'PYJSON'` block in the workflow — keeps the YAML readable and avoids
the heredoc-inside-YAML corruption that repeatedly broke the gate file itself.

Usage: publish-comment.py <tag> <file> [max-chars]

Environment: GH_TOKEN, REPO (owner/name), SHA.
"""
import json
import os
import sys
import urllib.request

MAX_COMMENT = 60000


def main() -> int:
    if len(sys.argv) < 3:
        print("usage: publish-comment.py <tag> <file> [max-chars]", file=sys.stderr)
        return 2

    tag, path = sys.argv[1], sys.argv[2]
    limit = int(sys.argv[3]) if len(sys.argv) > 3 else 40000

    try:
        with open(path, encoding="utf-8", errors="replace") as fh:
            text = fh.read()
    except OSError as exc:
        text = f"(could not read {path}: {exc})"

    token = os.environ.get("GH_TOKEN", "")
    repo = os.environ.get("REPO", "")
    sha = os.environ.get("SHA", "")
    if not (token and repo and sha):
        # Never fail the job over a missing comment channel.
        print(f"publish-comment: no token/repo/sha, skipping ({tag})", file=sys.stderr)
        return 0

    body = f"<!-- {tag} -->\n```\n{text[-limit:]}\n```"
    payload = json.dumps({"body": body[:MAX_COMMENT]}).encode("utf-8")
    url = f"https://api.github.com/repos/{repo}/commits/{sha}/comments"
    req = urllib.request.Request(
        url,
        data=payload,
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
            print(f"publish-comment {tag}: HTTP {res.status}")
    except Exception as exc:  # noqa: BLE001 - diagnostics must never break the job
        print(f"publish-comment {tag}: failed ({exc})", file=sys.stderr)
    return 0


if __name__ == "__main__":
    raise SystemExit(main())
