# Deploying grabdrinks.com on Hostinger

grabdrinks.com runs as a normal PHP website (Business Web Hosting), not a Node.js Web App.

How updates go live:
1. Code is pushed or merged to `main` on GitHub.
2. Hostinger Git (auto deployment webhook) pulls it into `public_html`.
3. Within a minute the cron job runs `cron.sh`, sees the new commit and runs `deploy.sh`
   (composer install, migrations, caches). Output goes to `storage/logs/deploy.log`.
4. https://grabdrinks.com/release.txt shows the live commit.

Never edit files on the server: Git deploys will conflict with or overwrite them.

## One-time setup

1. PHP Configuration: website on PHP 8.3; extensions intl, zip, fileinfo, mbstring, pdo_mysql.
2. Databases: MySQL database and user created.
3. Back up `.env` outside the web folder: `cp ~/domains/grabdrinks.com/public_html/.env ~/grabdrinks.env`
4. Empty `public_html` (Hostinger Git only clones into an empty folder).
5. hPanel → Advanced → **Git**:
   - Repository: `git@github.com:wayansuantika/grabdrinks.git` (private repo: copy the SSH key Hostinger shows into
     GitHub → repo → Settings → Deploy keys, read-only).
   - Branch `main`, directory empty (deploys into `public_html`). Click Create, then Deploy.
6. Restore the config: `cp ~/grabdrinks.env ~/domains/grabdrinks.com/public_html/.env`
7. Hostinger Git → **Auto Deployment** → copy the webhook URL → GitHub → repo → Settings → Webhooks → Add
   (payload URL = that URL, push events only).
8. hPanel → Advanced → **Cron Jobs**, every minute (replace any older schedule:run job):
   `bash /home/USER/domains/grabdrinks.com/public_html/cron.sh >> /dev/null 2>&1`
9. Wait a minute, then check `storage/logs/deploy.log` and https://grabdrinks.com/release.txt.

To deploy by hand (e.g. webhook down): Hostinger Git → Deploy, then
`export PATH=/opt/alt/php83/usr/bin:$PATH && cd ~/domains/grabdrinks.com/public_html && bash deploy.sh`.

Fallback without Git: `./make-release.sh` builds an upload-ready zip.

## Checks after go-live

- `php artisan grabdrinks:audit-chips` lists recipe lines with no Buy button.
- `php artisan grabdrinks:check-utm` confirms Go Drinks keeps all 5 UTM tags (AC-2).
- Open a recipe in a private window: age gate, then cookie banner; no Google requests before Accept.
