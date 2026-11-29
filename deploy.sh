#!/usr/bin/env bash
# Release steps. Run on the server after uploading a release zip.
# Manual run on the server:  cd ~/domains/grabdrinks.com/public_html && bash deploy.sh
set -euo pipefail
cd "$(dirname "$0")"

# Hostinger's shell "php" can be older than the website's PHP. Use PHP 8.3+ if it is installed.
if ! php -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' 2>/dev/null; then
  for v in 85 84 83; do
    if [ -x "/opt/alt/php$v/usr/bin/php" ]; then export PATH="/opt/alt/php$v/usr/bin:$PATH"; break; fi
  done
fi
php -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' || { echo "PHP 8.3+ is required, found $(php -r 'echo PHP_VERSION;')" >&2; exit 1; }

if [ ! -f .env ]; then
  echo "Missing .env. Copy .env.production.example to .env and fill it in first." >&2
  exit 1
fi

mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache

# The release zip ships vendor/; install only if it is missing.
if [ ! -f vendor/autoload.php ] && [ "${SKIP_COMPOSER:-0}" != "1" ]; then
  composer install --no-dev --optimize-autoloader --no-interaction
fi
grep -q '^APP_KEY=base64' .env || php artisan key:generate --force
php artisan migrate --force
php artisan storage:link 2>/dev/null || true
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan filament:optimize 2>/dev/null || true
php artisan page-cache:clear
echo "Deploy finished."
