#!/usr/bin/env bash
# Build an installable release zip of the plugin. The browser extension has its own zip.
# Usage: bin/build-zip.sh [output-dir]   (default: dist/)
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
SLUG="bignall-offer-links-add-ons"
OUT="${1:-$ROOT/dist}"; mkdir -p "$OUT"; OUT="$(cd "$OUT" && pwd)"
VERSION="$(sed -n 's/^ \* Version: *//p' "$ROOT/$SLUG.php" | tr -d '[:space:]')"
WORK="$(mktemp -d)"; trap 'rm -rf "${WORK:?}"' EXIT

mkdir "$WORK/$SLUG"
cp -r "$ROOT"/{$SLUG.php,uninstall.php,readme.txt,src} "$WORK/$SLUG/"
rm -f "${OUT:?}/${SLUG:?}-${VERSION:?}.zip"
(cd "$WORK" && zip -qr "$OUT/$SLUG-$VERSION.zip" "$SLUG" -x '*.DS_Store')
echo "$OUT/$SLUG-$VERSION.zip"
