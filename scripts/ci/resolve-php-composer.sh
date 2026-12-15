#!/usr/bin/env bash
# Select a cached PHP CLI image and provide a pinned Composer PHAR for it.
# The self-hosted runner's PHP images are not guaranteed to include Composer.
set -euo pipefail

: "${RUNNER_TEMP:?RUNNER_TEMP is required}"
: "${GITHUB_ENV:?GITHUB_ENV is required}"

PHP_IMAGE=""
while IFS= read -r CANDIDATE; do
  [ -n "$CANDIDATE" ] || continue
  if docker run --rm --entrypoint sh "$CANDIDATE" -c \
      'command -v php >/dev/null 2>&1' >/dev/null 2>&1; then
    PHP_IMAGE="$CANDIDATE"
    break
  fi
done < <(docker images --format '{{.Repository}}:{{.Tag}} {{.ID}}' \
  | grep -i php | awk '{print $2}' | awk '!seen[$0]++')

if [ -z "$PHP_IMAGE" ]; then
  echo "::error::no cached PHP CLI image is available"
  docker images --format '{{.Repository}}:{{.Tag}} {{.ID}}' | grep -i php || true
  exit 1
fi

# Pin the official Composer release and verify the GitHub release-asset digest.
# This keeps the workflow independent of whether the cached PHP image bundles Composer.
COMPOSER_VERSION="2.11.4"
COMPOSER_SHA256="564e8ef1c09f08d3e3244b652e61379ee5153a8ea014debce0490ac9f81ec8de"
COMPOSER_DIR="$RUNNER_TEMP/webino-composer"
COMPOSER_PHAR="$COMPOSER_DIR/composer.phar"
mkdir -p "$COMPOSER_DIR"

if ! printf '%s  %s\n' "$COMPOSER_SHA256" "$COMPOSER_PHAR" | sha256sum -c - >/dev/null 2>&1; then
  TEMP_PHAR="$COMPOSER_PHAR.download"
  rm -f "$TEMP_PHAR"
  curl -fsSL --retry 3 --retry-delay 2 --retry-connrefused \
    "https://github.com/composer/composer/releases/download/$COMPOSER_VERSION/composer.phar" \
    -o "$TEMP_PHAR"
  printf '%s  %s\n' "$COMPOSER_SHA256" "$TEMP_PHAR" | sha256sum -c -
  mv "$TEMP_PHAR" "$COMPOSER_PHAR"
fi

printf 'PHP_IMAGE=%s\n' "$PHP_IMAGE" >> "$GITHUB_ENV"
printf 'COMPOSER_PHAR=%s\n' "$COMPOSER_PHAR" >> "$GITHUB_ENV"
echo "resolved PHP CLI image: $PHP_IMAGE"
echo "Composer $COMPOSER_VERSION ready (SHA-256 verified)"
