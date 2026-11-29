# Deploying grabdrinks.com on Hostinger (manual upload)

grabdrinks.com runs as a normal PHP website (Business Web Hosting), not a Node.js Web App.

Each release is one zip built from a commit. `public/release.txt` inside it records that commit,
so https://grabdrinks.com/release.txt always tells you exactly which code is live.
Rule: never edit files on the server. Change the repo, build a new zip, upload it.

## One-time setup

1. hPanel → grabdrinks.com → **Advanced → PHP Configuration**: PHP 8.3; extensions intl, zip, fileinfo, mbstring, pdo_mysql on.
2. **Databases → Management**: create a MySQL database and user.
3. Back up, then empty `public_html`.
4. Upload and extract the first release zip (see below).
5. In `public_html`, copy `.env.production.example` to `.env` (File Manager) and fill in the database details.
6. Open a terminal (hPanel → Advanced → SSH Access; the browser terminal is fine):
   ```
   cd ~/domains/grabdrinks.com/public_html
   bash deploy.sh
   php artisan db:seed --force
   php artisan make:filament-user
   ```
7. **Advanced → Cron Jobs**, every minute:
   `cd ~/domains/grabdrinks.com/public_html && php artisan schedule:run >> /dev/null 2>&1`

If `php -v` shows an old version, use `/opt/alt/php83/usr/bin/php` instead of `php`.

## Every release

1. Build the zip: `./make-release.sh` (makes `grabdrinks-release-<commit>.zip`; it includes `vendor/` and built assets, never `.env` or `storage/`).
2. File Manager → `public_html` → upload the zip → Extract → overwrite → delete the zip.
3. Terminal: `cd ~/domains/grabdrinks.com/public_html && bash deploy.sh`
4. Check https://grabdrinks.com/release.txt shows the new commit.

`deploy.sh` runs migrations and rebuilds caches. Skip it and the site may show old pages or errors.

## Checks after go-live

- `php artisan grabdrinks:audit-chips` lists recipe lines with no Buy button.
- `php artisan grabdrinks:check-utm` confirms Go Drinks keeps all 5 UTM tags (AC-2).
- Open a recipe in a private window: age gate, then cookie banner; no Google requests before Accept.
