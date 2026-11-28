# grabdrinks.com

Recipe-first drinks site for Bali: every buyable ingredient links to a retailer (Go Drinks first) through `/go/`, which adds UTM tags, logs the click and redirects.

- Product plan: `docs/BUILD_PLAN.md`
- Implementation spec: `docs/IMPLEMENTATION.md`
- Deploying to Hostinger: `DEPLOY.md`
- Visual design: GRAB DRINKS design system (tokens in `resources/css/app.css`)

## Local development

```bash
composer install && npm install
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
npm run build && php artisan serve
```

Admin: http://localhost:8000/admin (local seed user `admin@grabdrinks.test` / `password`).

Tests: `php artisan test`.
