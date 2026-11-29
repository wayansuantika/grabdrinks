#!/usr/bin/env bash
# Hostinger cron, every minute:  bash ~/domains/grabdrinks.com/public_html/cron.sh >> /dev/null 2>&1
# 1. If Hostinger Git pulled a new commit, run deploy.sh once (log: storage/logs/deploy.log).
# 2. Run the Laravel scheduler (click rollups, offer checks, queue).
set -uo pipefail
cd "$(dirname "$0")"

if ! php -r 'exit(PHP_VERSION_ID >= 80300 ? 0 : 1);' 2>/dev/null; then
  for v in 85 84 83; do
    if [ -x "/opt/alt/php$v/usr/bin/php" ]; then export PATH="/opt/alt/php$v/usr/bin:$PATH"; break; fi
  done
fi

mkdir -p storage/logs
exec 9>storage/deploy.lock
flock -n 9 || exit 0

if [ -d .git ] && [ -f .env ]; then
  current=$(git rev-parse HEAD 2>/dev/null || echo none)
  deployed=$(cat storage/deployed_commit 2>/dev/null || echo none)
  if [ "$current" != "$deployed" ]; then
    echo "=== $(date -u +%FT%TZ) deploying $current" >> storage/logs/deploy.log
    if bash deploy.sh >> storage/logs/deploy.log 2>&1; then
      echo "$current" > storage/deployed_commit
    else
      echo "=== deploy FAILED, will retry next minute" >> storage/logs/deploy.log
      exit 1
    fi
  fi
fi

[ -f vendor/autoload.php ] && php artisan schedule:run --no-interaction
