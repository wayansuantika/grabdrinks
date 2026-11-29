#!/usr/bin/env bash
# Builds a ready-to-upload zip for manual deploys: grabdrinks-release-<commit>.zip
# Includes vendor/ and public/build. Excludes .env and server data, so uploading it never overwrites them.
set -euo pipefail
cd "$(dirname "$0")"

SHA=$(git rev-parse --short HEAD)
OUT="grabdrinks-release-$SHA.zip"
TMP=$(mktemp -d)

git archive HEAD | tar -x -C "$TMP"
cp -r public/build "$TMP/public/" 2>/dev/null || true
(cd "$TMP" && composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction --no-progress --quiet)
find "$TMP/vendor" -type d \( -name .git -o -name tests -o -name test_files -o -name Tests \) -prune -exec rm -rf {} +
(cd "$TMP" && npm ci --silent && npm run build --silent && rm -rf node_modules)
echo "$SHA $(date -u +%FT%TZ)" > "$TMP/public/release.txt"
rm -rf "$TMP/tests" "$TMP/.github" "$TMP/storage" "$TMP/database/database.sqlite"

rm -f "$OUT"
(cd "$TMP" && zip -qr - .) > "$OUT"
rm -rf "$TMP"
echo "Built $OUT ($(du -h "$OUT" | cut -f1)). Upload it to public_html, extract, then run: bash deploy.sh"
