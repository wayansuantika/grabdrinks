# Deploying grabdrinks.com on Hostinger

grabdrinks.com runs as a normal PHP website (Business Web Hosting). It is NOT a Node.js Web App.

Deploys are automatic: every push to `main` runs `.github/workflows/deploy.yml`, which tests the code,
builds it, uploads it over SSH and runs `deploy.sh` on the server. Never edit files on the server:
the next deploy overwrites them. Change the repo instead.

To see what is live: open https://grabdrinks.com/release.txt (commit hash and time), or the
Actions tab on GitHub.

## One-time setup

1. hPanel → grabdrinks.com → **Advanced → PHP Configuration**: PHP 8.3, extensions intl, zip, fileinfo, mbstring, pdo_mysql on.
2. hPanel → **Databases → Management**: create a MySQL database and user. Note the name, user and password.
3. hPanel → **Advanced → SSH Access**: enable SSH. Note host, port (usually 65002) and username.
4. Back up and empty `public_html` (the first deploy replaces its contents).
5. Create a deploy key on your computer: `ssh-keygen -t ed25519 -f grabdrinks_deploy -N ""`.
   Add `grabdrinks_deploy.pub` in hPanel → SSH Access → SSH keys.
6. GitHub → repo → Settings → Environments → New environment `production`, add secrets:
   - `HOSTINGER_SSH_HOST`, `HOSTINGER_SSH_PORT`, `HOSTINGER_SSH_USER`
   - `HOSTINGER_SSH_KEY` (contents of the private key file `grabdrinks_deploy`)
   - `HOSTINGER_PATH` (e.g. `/home/u123456789/domains/grabdrinks.com/public_html`)
7. Over SSH, create the server config once (never committed):
   ```
   cd ~/domains/grabdrinks.com/public_html
   ```
   Create `.env` from `.env.production.example` with the database details from step 2.
8. GitHub → Actions → **Deploy to Hostinger** → Run workflow.
9. After the first deploy, over SSH: `php artisan db:seed --force` and `php artisan make:filament-user`.
10. hPanel → **Advanced → Cron Jobs**, every minute:
    `cd ~/domains/grabdrinks.com/public_html && php artisan schedule:run >> /dev/null 2>&1`

If `php -v` over SSH shows an old version, use `/opt/alt/php83/usr/bin/php` in the cron job.

## Every update

Push (or merge a PR) to `main`. That's it.

## Checks after go-live

- `php artisan grabdrinks:audit-chips` lists recipe lines with no Buy button.
- `php artisan grabdrinks:check-utm` confirms Go Drinks keeps all 5 UTM tags (AC-2).
- Open a recipe in a private window: age gate, then cookie banner; no Google requests before Accept.
