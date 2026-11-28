# Deploying grabdrinks.com on Hostinger

Hostinger's Git deployment copies this repository into `~/domains/grabdrinks.com/public_html`.
The root `.htaccess` routes every request into `public/`, so nothing else is web-visible.
Built CSS/JS (`public/build`) is committed, so the server needs no Node.

## One-time setup

1. **hPanel**
   - PHP version: 8.3 or newer (Advanced > PHP Configuration).
   - Create the MySQL database and user (Databases > MySQL Databases).
   - Enable SSH (Advanced > SSH Access).
   - Git: repository `wayansuantika/grabdrinks`, branch `main`, directory `public_html`. Deploy once.
2. **SSH into the server**, then:

   ```bash
   cd ~/domains/grabdrinks.com/public_html
   cp .env.production.example .env
   nano .env            # fill DB_DATABASE, DB_USERNAME, DB_PASSWORD, GD_ADMIN_EMAILS
   bash deploy.sh       # composer install, app key, migrations, caches
   php artisan db:seed --force          # recipes, Go Drinks products and offers (first time only)
   php artisan make:filament-user       # your admin login; use an email listed in GD_ADMIN_EMAILS
   ```

3. **Cron** (hPanel > Advanced > Cron Jobs), every minute:

   ```
   cd ~/domains/grabdrinks.com/public_html && php artisan schedule:run >> /dev/null 2>&1
   ```

   This runs the monthly click rollup, the weekly offer link check and queued CSV imports.

Admin panel: https://grabdrinks.com/admin

## Every update

Push to `main`, let Hostinger deploy (or click Redeploy), then over SSH:

```bash
cd ~/domains/grabdrinks.com/public_html && bash deploy.sh
```

Changed the CSS or Blade classes? Run `npm run build` locally and commit `public/build` before pushing.

## Checks after go-live

- `php artisan grabdrinks:audit-chips` lists recipe lines with no Buy button.
- `php artisan grabdrinks:check-utm` confirms Go Drinks keeps all 5 UTM tags (AC-2).
- Open a recipe in a private window: age gate, then cookie banner; no Google requests before Accept.
