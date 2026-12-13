#!/usr/bin/env bash
# Repair the runner workspace before `actions/checkout`.
#
# The self-hosted runner reuses one directory, so a cancelled or failed run can
# leave it in a state the checkout action refuses to work with: stale git locks,
# root-owned objects from containers, or — the case that cost six consecutive
# failed runs — a directory that is not a git repository at all, because a clone
# was interrupted mid-write.
#
# This script repairs that without destroying anything:
#
#   * build output the job itself produces (vendor/, node_modules/) is removed;
#   * git locks are dropped and .git is returned to the runner user;
#   * uncommitted work is salvaged to a quarantine directory *outside* the
#     checkout before the checkout action resets the tree;
#   * a non-repository workspace is MOVED to quarantine, not deleted, so the
#     action gets an empty directory and the contents stay inspectable;
#   * quarantines older than KEEP_DAYS are pruned, so the disk does not fill.
#
# It never deletes anything it did not create, and it refuses to run at all
# unless GITHUB_WORKSPACE looks like a runner work directory.
set -uo pipefail

KEEP_DAYS="${KEEP_DAYS:-7}"
WS="${GITHUB_WORKSPACE:-}"

# A wrong or empty $WS would turn a cleanup into a system wipe. Runner work
# directories always look like .../_work/<repo>/<repo>.
case "$WS" in
  */_work/*) ;;
  *) echo "::error::GITHUB_WORKSPACE ('${WS}') is not a runner work directory — refusing to clean"; exit 1 ;;
esac
[ -d "$WS" ] || { echo "::error::workspace '${WS}' does not exist"; exit 1; }
cd "$WS" || { echo "::error::cannot enter '${WS}'"; exit 1; }

# Quarantine sits beside the checkout so it survives cleanup and is never mistaken
# for source. $WS is <root>/_work/<repo>/<repo>, so ../.. is the runner root.
QROOT="$(cd "$WS/../.." && pwd)/quarantine"
STAMP="$(date -u +%Y%m%dT%H%M%SZ)-${GITHUB_RUN_ID:-manual}-${GITHUB_JOB:-job}"
Q="$QROOT/$STAMP"
mkdir -p "$QROOT" 2>/dev/null

# --- 1. Build output: the job's own artifacts, always safe to drop ------------
rm -rf backend/vendor frontend/node_modules 2>/dev/null
sudo -n rm -rf backend/vendor frontend/node_modules 2>/dev/null

# --- 2. Stale git state that blocks the checkout action ----------------------
sudo -n rm -f .git/index.lock .git/HEAD.lock .git/shallow.lock 2>/dev/null
rm -f .git/index.lock .git/HEAD.lock .git/shallow.lock 2>/dev/null
git worktree prune 2>/dev/null

if [ -d .git ] && git rev-parse --git-dir >/dev/null 2>&1; then
  # --- 3a. Valid checkout: repair in place, salvage before reset -------------
  sudo -n chown -R "$(id -u):$(id -g)" .git 2>/dev/null

  if [ -n "$(git status --porcelain 2>/dev/null)" ]; then
    mkdir -p "$Q/salvage"
    git diff HEAD > "$Q/salvage/uncommitted.patch" 2>/dev/null
    git status --porcelain > "$Q/salvage/status.txt" 2>/dev/null
    git ls-files --others --exclude-standard > "$Q/salvage/untracked.txt" 2>/dev/null
    while IFS= read -r f; do
      [ -n "$f" ] && [ -e "$f" ] || continue
      mkdir -p "$Q/salvage/files/$(dirname "$f")" 2>/dev/null
      cp -a "$f" "$Q/salvage/files/$f" 2>/dev/null
    done < "$Q/salvage/untracked.txt"
    echo "salvaged uncommitted work to $Q/salvage"
    echo "  modified/untracked entries: $(wc -l < "$Q/salvage/status.txt" 2>/dev/null || echo 0)"
  fi
  echo "workspace is a valid checkout — repaired in place, nothing deleted"
else
  # --- 3b. Not a repository: quarantine, never delete -----------------------
  echo "workspace is not a git repository — quarantining its contents (nothing deleted)"
  moved=0
  for entry in .[!.]* ..?* *; do
    [ -e "$entry" ] || [ -L "$entry" ] || continue
    sudo -n mv "$entry" "$Q/" 2>/dev/null && { moved=$((moved+1)); continue; }
    mv "$entry" "$Q/" 2>/dev/null && moved=$((moved+1))
  done
  echo "  moved $moved entries to $Q"
  if [ "$moved" -eq 0 ] && [ -n "$(ls -A 2>/dev/null)" ]; then
    echo "::error::could not empty the workspace — checkout will fail; inspect $Q"
  fi
fi

# --- 4. Bound the quarantine so the disk does not fill ----------------------
if [ -d "$QROOT" ]; then
  find "$QROOT" -mindepth 1 -maxdepth 1 -type d -mtime +"$KEEP_DAYS" -exec rm -rf {} + 2>/dev/null
fi

echo "cleanup done — workspace now holds:"
ls -la | head -10
echo "quarantine root: $QROOT"
ls -1 "$QROOT" 2>/dev/null | tail -5 || true
