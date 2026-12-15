#!/usr/bin/env bash
# Select a cached PHP CLI image with SQLite support, add unzip when necessary,
# and provide a pinned Composer PHAR. Runner images do not always bundle Composer
# or the tools Composer needs to unpack distribution archives.
set -euo pipefail

: "${RUNNER_TEMP:?RUNNER_TEMP is required}"
: "${GITHUB_ENV:?GITHUB_ENV is required}"

mapfile -t CANDIDATES < <(
  docker images --format '{{.Repository}}:{{.Tag}} {{.ID}}' \
    | awk 'tolower($0) ~ /php/ {print $2}' \
    | awk '!seen[$0]++'
)

has_php_sqlite() {
  docker run --rm --entrypoint sh "$1" -c \
    'command -v php >/dev/null 2>&1 && php -m | grep -qi "^pdo_sqlite$"' \
    >/dev/null 2>&1
}

has_zip_support() {
  docker run --rm --entrypoint sh "$1" -c \
    'php -m | grep -qi "^zip$" || command -v unzip >/dev/null 2>&1 || command -v 7z >/dev/null 2>&1' \
    >/dev/null 2>&1
}

PHP_IMAGE=""
PHP_IMAGE_NEEDS_UNZIP=""
for CANDIDATE in "${CANDIDATES[@]}"; do
  [ -n "$CANDIDATE" ] || continue
  has_php_sqlite "$CANDIDATE" || continue
  if has_zip_support "$CANDIDATE"; then
    PHP_IMAGE="$CANDIDATE"
    break
  fi
  [ -n "$PHP_IMAGE_NEEDS_UNZIP" ] || PHP_IMAGE_NEEDS_UNZIP="$CANDIDATE"
done

if [ -z "$PHP_IMAGE" ] && [ -n "$PHP_IMAGE_NEEDS_UNZIP" ]; then
  PHP_IMAGE="$PHP_IMAGE_NEEDS_UNZIP"
  echo "PHP image $PHP_IMAGE has SQLite but no zip/unzip support; adding unzip in a small local image layer"

  PHP_BASE_TAG="webino-ci/php-base:${GITHUB_RUN_ID:-local}-${GITHUB_JOB:-manual}"
  PHP_TOOLS_TAG="webino-ci/php-unzip:gate"
  BUILD_DIR="$RUNNER_TEMP/webino-php-unzip"
  mkdir -p "$BUILD_DIR"
  docker image tag "$PHP_IMAGE" "$PHP_BASE_TAG"
  cat > "$BUILD_DIR/Dockerfile" <<'DOCKERFILE'
ARG PHP_BASE
FROM ${PHP_BASE}
USER root
RUN set -eux; \
    if command -v apt-get >/dev/null 2>&1; then \
      apt-get update; \
      apt-get install -y --no-install-recommends unzip; \
      rm -rf /var/lib/apt/lists/*; \
    elif command -v apk >/dev/null 2>&1; then \
      apk add --no-cache unzip; \
    else \
      echo "cannot add unzip: the PHP image has neither apt-get nor apk" >&2; \
      exit 1; \
    fi
DOCKERFILE
  docker build --pull=false \
    --build-arg "PHP_BASE=$PHP_BASE_TAG" \
    --tag "$PHP_TOOLS_TAG" \
    "$BUILD_DIR"
  docker image rm "$PHP_BASE_TAG" >/dev/null 2>&1 || true
  PHP_IMAGE="$PHP_TOOLS_TAG"
fi

if [ -z "$PHP_IMAGE" ]; then
  echo "::error::no cached PHP CLI image with pdo_sqlite is available"
  docker images --format '{{.Repository}}:{{.Tag}} {{.ID}}' \
    | grep -Ei 'php' || true
  exit 1
fi

if ! has_zip_support "$PHP_IMAGE"; then
  echo "::error::resolved PHP image still lacks ZipArchive, unzip, and 7z"
  exit 1
fi

# Pin the official Composer release and verify the GitHub release-asset digest.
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
echo "resolved PHP test image with SQLite and archive support: $PHP_IMAGE"
echo "Composer $COMPOSER_VERSION ready (SHA-256 verified)"
