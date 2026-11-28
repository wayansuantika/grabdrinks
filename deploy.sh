#!/usr/bin/env bash
# Run on the server after each Hostinger Git deploy:  cd ~/domains/grabdrinks.com/public_html && bash deploy.sh
set -euo pipefail
cd "$(dirname "$0")"

if [ ! -f .env ]; then
  echo "Missing .env. Copy .env.production.example to .env and fill it in first." >&2
  exit 1
fi

composer install --no-dev --optimize-autoloader --no-interaction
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
