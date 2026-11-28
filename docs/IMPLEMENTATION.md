# grabdrinks.com MVP: implementation spec

Source of truth: `/home/user/grabdrinks/docs/BUILD_PLAN.md`. Everything below is checked against the repo as it stands.

## 0. Repo facts that change the plan

- **Versions.** Laravel 13.44.1, PHP 8.3.6, Filament v5.12.0. PHP has `gd` with `imagewebp`, `intl` and `pdo_mysql`.
- **Model style.** `User` uses the attribute style `#[Fillable([...])]`. Use the same in all models. `Illuminate\Database\Eloquent\Attributes` also provides `ObservedBy`, `Scope` and `RouteKey`.
- **Full-text search breaks SQLite.** The base Schema and Query grammars throw `RuntimeException` for `fullText()` and `whereFullText()`. Only the MySQL and Postgres grammars implement them. Every full-text call must be wrapped in `if (DB::connection()->getDriverName() === 'mysql')`.
- **Filament 5 APIs, confirmed in vendor:**
  - Resource methods: `form(Schema $schema): Schema` and `table(Table $table): Table`.
  - Layout classes are in `Filament\Schemas\Components\{Section,Tabs,Tabs\Tab,Grid,Group,Text,Utilities\Get,Utilities\Set}`.
  - Fields are in `Filament\Forms\Components\{TextInput,Textarea,Select,Toggle,ToggleButtons,Repeater,FileUpload,DateTimePicker,KeyValue,Builder,Builder\Block,MarkdownEditor,Hidden}`.
  - All actions are in `Filament\Actions\*`, including `ImportAction`, `ExportAction`, `EditAction` and `Imports\Importer`.
  - Tables use `->recordActions()`, `->toolbarActions()`, `->headerActions()` and `->filters()`.
  - `$navigationIcon` is typed `string|BackedEnum|null`; use `Heroicon::Outlined...`. `$navigationGroup` is `string|UnitEnum|null`.
  - `make:filament-resource` writes `app/Filament/Resources/Recipes/RecipeResource.php` plus `Pages/`, `Schemas/RecipeForm.php` and `Tables/RecipesTable.php`.
  - The list-page filter URL parameter is `filters`, e.g. `?filters[needs_attention][isActive]=1`.
  - `Repeater` supports `relationship()`, `orderColumn()`, `simple()` and `table()`. `ImportColumn::relationship(resolveUsing:)` exists, as does `Importer::test()`.
- **Offer CSV import has prerequisites.** You need `php artisan vendor:publish --tag=filament-actions-migrations` (imports, exports and failed_import_rows tables), `php artisan make:notifications-table`, and `->databaseNotifications()` on the panel. Import runs as job batches; the `job_batches` table already exists. Tests run on the sync queue. On Hostinger, add the cron `queue:work --stop-when-empty`.
- **Static `public/robots.txt` must go.** It contains `Disallow:` and would shadow the route. Delete it.
- **Old static site files are staged for deletion.** `index.html`, `app.js` and `products.js` show as `D` in git status. Leave that as it is.
- **The CSRF middleware has a new name.** Laravel 13 calls it `PreventRequestForgery`. Public layouts contain no POST forms, so cached pages are safe.
- **Alpine is not installed.** Run `npm i alpinejs`.

---

## 1. Database schema

**Conventions:**
- Use string columns plus PHP backed enums, not DB enums, so migrations stay portable.
- Money is `price_idr unsignedInteger`.
- Lower `priority` means shown first.

**Migration files, in this order:**
1. `2026_11_28_000100_add_is_admin_to_users`
2. `000200_create_catalog_tables`: ingredients, ingredient_substitutes, products, then the circular FK on ingredients.
3. `000300_create_commerce_tables`: retailers, offers.
4. `000400_create_content_tables`: spirits, recipes, recipe_ingredients, recipe_related, occasions, occasion_recipe, articles.
5. `000500_create_click_tables`: clicks, click_monthly.
6. The published filament-actions migrations and the notifications table.

### users (alter)
| column | type |
|---|---|
| is_admin | boolean default false |

### ingredients
| column | type / notes |
|---|---|
| id | bigIncrements |
| name | string(120) |
| slug | string(120) unique |
| type | string(16) index. `IngredientType`: spirit, liqueur, wine, beer, bitters, mixer, syrup, fresh, garnish, tool, glass, other |
| is_buyable | boolean default true |
| default_product_id | unsignedBigInteger nullable index |
| description | text nullable |
| seo_title | string(70) nullable |
| seo_description | string(160) nullable |
| timestamps | |

After `products` is created in the same migration, add `$t->foreign('default_product_id')->references('id')->on('products')->nullOnDelete()`. Laravel 13 rebuilds the table on SQLite for this. If it fails on SQLite, skip the constraint there by checking the driver.

### ingredient_substitutes
- `ingredient_id` FK to ingredients, cascadeOnDelete.
- `substitute_id` FK to ingredients, cascadeOnDelete.
- Primary key (ingredient_id, substitute_id).

### products
| column | type |
|---|---|
| id | bigIncrements |
| ingredient_id | FK ingredients, restrictOnDelete, index |
| name | string(160) |
| slug | string(160) unique |
| brand | string(80) nullable |
| size_ml | unsignedSmallInteger nullable |
| abv | decimal(4,1) nullable |
| is_alcoholic | boolean default true, index |
| image | string nullable (public disk path) |
| image_meta | json nullable: {w, h, variants: [w...]} |
| description | text nullable |
| is_active | boolean default true |
| timestamps | |

### retailers
| column | type |
|---|---|
| id | |
| name | string(80) |
| slug | string(40) unique |
| logo | string nullable |
| base_domain | string(120): host only, e.g. `godrinks.example` |
| platform | string(16) default `generic` (`shopify` or `generic`) |
| link_type | string(16) default `direct` (`direct` or `affiliate`) |
| utm_source_override | string(40) nullable |
| extra_params | json nullable: static key to value pairs, e.g. `{"ref":"grabdrinks"}`. Keys starting `utm_` are rejected. |
| affiliate_url_template | string(500) nullable. Placeholders `{url}` and `{subid}`. |
| affiliate_subid_param | string(40) nullable |
| affiliate_keeps_utm | boolean default false |
| supports_cart_permalink | boolean default false |
| cart_base_url | string(200) nullable. Defaults to `https://{base_domain}`. |
| priority | unsignedSmallInteger default 100 |
| country | char(2) default `ID` |
| is_active | boolean default true, index |
| notes | text nullable |
| timestamps | |

### offers
| column | type |
|---|---|
| id | |
| product_id | FK products, cascadeOnDelete |
| retailer_id | FK retailers, cascadeOnDelete, index |
| slug | string(200) unique. Auto `{product.slug}-{retailer.slug}`; the `/go/` key. |
| url | string(1000): clean URL; `utm_*` stripped by a mutator |
| affiliate_url | string(1000) nullable: network deep link, overrides the template |
| shopify_variant_id | string(32) nullable (digits) |
| price_idr | unsignedInteger nullable |
| in_stock | boolean default true |
| is_active | boolean default true |
| is_broken | boolean default false |
| last_status_code | unsignedSmallInteger nullable |
| last_checked_at | timestamp nullable |
| priority | unsignedSmallInteger default 100 |
| softDeletes | so deleted offer links still fall back via their product |
| timestamps | |

Indexes: (product_id, is_active, in_stock), (in_stock), (is_broken).

There is deliberately no DB unique on (product_id, retailer_id), because soft deletes plus NULLs make it unreliable on MySQL. Enforce uniqueness instead in the form rule (non-trashed rows only) and in the importer's `resolveRecord`.

### spirits
| column | type |
|---|---|
| id, name | name string(60) |
| slug | string(60) unique |
| intro | text nullable |
| featured_product_id | FK products, nullOnDelete, nullable |
| seo_title, seo_description | |
| sort | smallint default 0 |
| timestamps | |

Seeded rows: gin, vodka, rum, tequila, whisky, arak, wine, beer.

### recipes
| column | type |
|---|---|
| id | |
| title | string(120) |
| slug | string(120) unique |
| seo_hook | string(80) nullable. Used in the title pattern `{title} Recipe – {hook} \| GrabDrinks`. |
| description | string(300): the one-liner |
| intro | text nullable: two-sentence answer |
| hero_image | string nullable |
| hero_alt | string(160) nullable |
| hero_meta | json nullable: {w, h, variants} |
| spirit_id | FK spirits, nullOnDelete, nullable, index |
| is_mocktail | boolean default false, index |
| difficulty | string(8) default `easy` (`Difficulty`: easy, medium, hard) |
| method | string(16) nullable (shake, stir, build, muddle, blend, batch) |
| prep_minutes | unsignedSmallInteger |
| servings | unsignedTinyInteger default 1 |
| glass | string(60) nullable |
| garnish | string(200) nullable |
| steps | json: `string[]` |
| tips | json nullable: `string[]` |
| variations | json nullable: `[{name, text, recipe_id?}]` |
| faq | json nullable: `[{question, answer}]` |
| ingredients_text | text nullable. Denormalized ingredient names, refreshed by an observer. |
| seo_title | string(70) nullable |
| seo_description | string(160) nullable |
| status | string(10) default `draft` (`draft` or `published`) |
| published_at | timestamp nullable |
| timestamps | |

Indexes: (status, published_at). On MySQL only: `$t->fullText(['title','description','ingredients_text'], 'recipes_search_ft')`.

### recipe_ingredients (the recipe lines)
| column | type |
|---|---|
| id | |
| recipe_id | FK recipes, cascadeOnDelete |
| ingredient_id | FK ingredients, restrictOnDelete, index |
| product_id | FK products, nullOnDelete, nullable, index: the preferred product |
| amount | decimal(8,2) nullable |
| unit | string(16) nullable: ml, dash, barspoon, tsp, tbsp, leaf, slice, wedge, wheel, piece, sprig, pinch (from config) |
| amount_text | string(40) nullable: display override, e.g. "Top up", "For the rim" |
| note | string(120) nullable |
| is_optional | boolean default false |
| cart_qty | unsignedTinyInteger default 1: bottles to add to the Buy-all cart |
| sort | unsignedSmallInteger default 0 |
| timestamps | |

Index: (recipe_id, sort).

### recipe_related
- `recipe_id` FK cascade, `related_recipe_id` FK to recipes cascade, `sort` smallint.
- Primary key (recipe_id, related_recipe_id).

### occasions
| column | type |
|---|---|
| id, name | |
| slug | unique |
| intro | text nullable |
| bundle_recipe_id | FK recipes, nullOnDelete, nullable: the party bundle card uses this recipe's Buy-all cart |
| bundle_title | string(80) nullable |
| bundle_blurb | string(200) nullable |
| seo_title, seo_description, sort, timestamps | |

### occasion_recipe
- `occasion_id` FK cascade, `recipe_id` FK cascade.
- Primary key (occasion_id, recipe_id), plus an index on recipe_id.

### articles (guides, bar basics, trust pages)
| column | type |
|---|---|
| id | |
| type | string(8) index (`ArticleType`: guide, bar, page) |
| title | string(140) |
| slug | string(120) |
| excerpt | string(300) nullable |
| hero_image, hero_alt, hero_meta | |
| body | json: Filament Builder blocks |
| seo_title, seo_description | |
| status | |
| published_at | |
| timestamps | |

Unique (type, slug).

Builder block types:
- `markdown` {content}
- `product_card` {product_id, headline?}
- `recipe_card` {recipe_id}
- `callout` {text}

### clicks
| column | type |
|---|---|
| id | bigIncrements |
| clicked_at | timestamp useCurrent, index |
| outcome | string(16) (`ClickOutcome`: direct, fallback_offer, fallback_page, not_found, cart, cart_empty) |
| offer_id | FK offers, nullOnDelete, nullable: the offer actually used |
| requested_offer_id | unsignedBigInteger nullable, no FK |
| retailer_id | FK nullOnDelete nullable |
| product_id | FK nullOnDelete nullable |
| recipe_id | FK nullOnDelete nullable: resolved from `r` if it matches a recipe slug |
| campaign | string(120) nullable |
| placement | string(40) nullable |
| medium | string(40) nullable |
| link_type | string(16) nullable |
| item_count | unsignedTinyInteger default 1 |
| country | char(2) nullable |
| device | string(8) nullable |
| referer_path | string(255) nullable |
| ip_hash | char(64) nullable |
| destination_url | text nullable |

No timestamps: use `#[WithoutTimestamps]` and set `clicked_at` explicitly.

Indexes: (retailer_id, clicked_at), (recipe_id, clicked_at), (offer_id, clicked_at).

### click_monthly (rollup, rebuilt idempotently per month)
| column | type |
|---|---|
| id | |
| month | date: first day of the month, index |
| retailer_id | unsignedBigInteger nullable |
| recipe_id | unsignedBigInteger nullable |
| campaign | string(120) nullable |
| placement | string(40) nullable |
| medium | string(40) nullable |
| clicks | unsignedInteger |
| cart_clicks | unsignedInteger |
| fallbacks | unsignedInteger |
| timestamps | |

No FKs: these are historic rows. Indexes: (month, retailer_id), (month, recipe_id).

The rollup deletes the month's rows and then inserts the GROUP BY result. That avoids the problem of a unique constraint over nullable columns.

---

## 2. Models, relationships, scopes

All models live in `app/Models` and use `#[Fillable]`. Enums live in `app/Enums` and implement Filament's `HasLabel`: `IngredientType`, `Difficulty`, `RecipeStatus`, `LinkType`, `ArticleType`, `ClickOutcome`, `Device`.

| Model | Relationships | Casts / notes |
|---|---|---|
| Recipe | `spirit()` BelongsTo; `lines()` HasMany RecipeIngredient ordered by sort; `occasions()` BelongsToMany; `related()` BelongsToMany(Recipe, 'recipe_related', 'recipe_id', 'related_recipe_id') withPivot sort, orderBy sort; `clicks()` HasMany | steps, tips, variations, faq and hero_meta as array; published_at datetime; difficulty and status as enums. `getRouteKeyName()` returns `slug`. |
| RecipeIngredient | `recipe()`, `ingredient()`, `product()` (the preferred product) | amount decimal:2. `resolvedProduct()` returns `product ?? ingredient->defaultProduct`. |
| Ingredient | `products()` HasMany; `defaultProduct()` BelongsTo Product; `substitutes()` BelongsToMany(self, ingredient_substitutes, ingredient_id, substitute_id); `lines()` HasMany | type as enum |
| Product | `ingredient()`; `offers()` HasMany; `eligibleOffers()` HasMany scoped eligible | |
| Retailer | `offers()` HasMany | extra_params array; link_type enum |
| Offer | `product()`, `retailer()`; uses SoftDeletes | `setUrlAttribute` trims and strips `utm_*` via `QueryString::without`. `creating` sets a unique slug. |
| Spirit | `recipes()` HasMany; `featuredProduct()` | |
| Occasion | `recipes()` BelongsToMany; `bundleRecipe()` BelongsTo Recipe | |
| Article | | body array; type enum |
| Click, ClickMonthly | `offer()`, `retailer()`, `recipe()`, `product()` | |

**Scopes** (`#[Scope] protected function x(Builder $q)`):
- **`Recipe::published()`**: `status = published AND published_at <= now()`.
- **`Recipe::mocktails()` / `cocktails()`**: filter on `is_mocktail`.
- **`Recipe::search(string $term)`**:
  - On MySQL, when every token is at least 3 characters: `whereFullText([...], '+tok* +tok*', ['mode' => 'boolean'])`, with operators stripped from tokens.
  - Otherwise: `LIKE %term%` OR-ed across title, description and ingredients_text, with `%` and `_` escaped.
- **`Recipe::forCards()`**: `with('spirit:id,name,slug')` and `select` of only the card columns.
- **`Offer::eligible()`**: `is_active AND in_stock AND NOT is_broken`, plus `whereHas('retailer', active)` and `whereHas('product', is_active)`.
- **`Offer::needsAttention()`**: `in_stock = false OR is_broken = true OR is_active = false`.
- **`Offer::stale(int $days = 30)`**: `last_checked_at IS NULL OR last_checked_at < now - days`.
- **`Retailer::active()`**, **`Product::active()`**, **`Ingredient::buyable()`**.

**Offer ranking.** One comparator in `App\Services\Offers\OfferRanking::sort(Collection): Collection` is used everywhere. `config('grabdrinks.offers.strategy')` selects it:
- `priority` (default): `offer.priority ASC, retailer.priority ASC, price_idr ASC (nulls last), id ASC`.
- `cheapest`: `price_idr ASC (nulls last)`, then the priority chain.

This answers the plan's open question "Go Drinks default vs cheapest" with a config switch.

**Observers** (`#[ObservedBy]`):
- **`RecipeIngredientObserver`** (saved, deleted): `$line->recipe->refreshIngredientsText()`, which calls `saveQuietly`.
- **`ContentCacheObserver`** on Recipe, RecipeIngredient, Ingredient, Product, Offer, Retailer, Spirit, Occasion and Article (saved, deleted, restored): calls `PageCache::flush()`.
- **`HeroImageObserver`** (Recipe, Article, Product): when the image is dirty, calls `ImageVariants::generate()`.

---

## 3. Services

All services are in `app/Services`. Register them as singletons only where they are stateless; the default container resolution is fine.

### 3.1 `config/grabdrinks.php`
```php
return [
  'site_name' => 'GrabDrinks',
  'utm' => [
    'source' => 'grabdrinks',
    'mediums' => ['recipe_cta','buy_all','guide_card','ingredient_page','hub_card','newsletter'],
    'contents' => ['ingredient_list','sticky_bar','buy_all_button','more_stores','product_card','featured_bottle','bundle_card'],
    'defaults' => ['medium' => 'recipe_cta', 'content' => 'ingredient_list', 'campaign' => 'site'],
    'cart_term' => 'buy-all',
    'max_length' => 100,
  ],
  'offers' => [
    'strategy' => env('GD_OFFER_STRATEGY', 'priority'), // priority|cheapest
    'more_stores_limit' => 3,
    'shopify_sync' => env('GD_SHOPIFY_SYNC', false),
  ],
  'cart' => ['primary_retailer' => env('GD_CART_RETAILER', 'godrinks')],
  'age_gate' => ['cookie' => 'gd_age', 'days' => 30, 'min_age' => 21],
  'consent' => ['cookie' => 'gd_consent', 'days' => 180],
  'ga4_id' => env('GA4_MEASUREMENT_ID'),
  'klaviyo_company_id' => env('KLAVIYO_COMPANY_ID'),
  'page_cache' => ['enabled' => env('GD_PAGE_CACHE', true), 'ttl' => 21600],
  'geo' => ['country_headers' => ['CF-IPCountry','X-Country-Code','X-Geo-Country']],
  'bots' => '/bot|crawl|spider|slurp|mediapartners|facebookexternalhit|facebot|whatsapp|telegrambot|twitterbot|linkedinbot|slackbot|discordbot|embedly|preview|headless|lighthouse|pagespeed|gtmetrix|pingdom|uptime|curl|wget|python-requests|httpclient|okhttp|go-http-client|axios|node-fetch|ahrefs|semrush|mj12|dotbot|petalbot|bytespider|gptbot|ccbot|claudebot|amazonbot|applebot/i',
  'units' => ['ml','dash','barspoon','tsp','tbsp','leaf','slice','wedge','wheel','piece','sprig','pinch'],
  'search' => ['assumed_pantry_types' => ['other'], 'per_page' => 24],
  'admin_emails' => array_filter(explode(',', env('GD_ADMIN_EMAILS', ''))),
];
```
`hub_card`, `featured_bottle` and `bundle_card` are additions the plan's hub cards need. Confirm them with the business; they live only here.

### 3.2 `ClickContext` (readonly DTO) and `UtmSanitizer`
- **`ClickContext`** fields: `campaign`, `medium`, `content`, `term`.
- **`ClickContext::fromRequest(Request $r, ?string $term)`** reads query parameters `r` (campaign), `p` (content) and `m` (medium).
- **`UtmSanitizer::value($v)`**: `Str::slug(Str::lower($v))`, then truncated to `max_length`.
- **`medium` and `content`** must be in the config lists, otherwise the default is used. The check is exact after lowercasing; underscores are allowed only because they appear in the lists.
- **`campaign`** is slugged, falling back to the default.
- **`term`** is the product slug, or `cart_term` for carts.

On-page link shape:
```
/go/{offer.slug}?r={campaign}&p={content}&m={medium}
```

### 3.3 `BuyUrlBuilder`
- `forOffer(Offer $o, ClickContext $c): string`
- `forCart(Retailer $r, array $items /* [variantId => qty] */, ClickContext $c): string`
- `utmFor(Retailer $r, ClickContext $c): array`, in this order:
  - `utm_source` = `retailer.utm_source_override ?? config source`
  - `utm_medium` = `$c->medium`
  - `utm_campaign` = `$c->campaign`
  - `utm_content` = `$c->content`
  - `utm_term` = `$c->term`

Merge precedence is: global defaults, then the retailer override (source only), then click values. All five keys are always present, which AC-2 relies on.

**Direct:**
```
QueryString::merge(offer.url, retailer.extra_params + utm)
```

**Affiliate:**
1. `subid` = slug of `"{campaign}-{content}"`, truncated to 64 characters.
2. `inner` = `offer.url`. If `affiliate_keeps_utm`, then `inner = merge(inner, utm)`.
3. Pick `base`:
   - if `offer.affiliate_url` is set: `base = offer.affiliate_url`, and if keeps_utm, merge utm into it;
   - else if a template is set: `strtr(template, ['{url}' => rawurlencode(inner), '{subid}' => rawurlencode(subid)])`;
   - else: `base = inner`.
4. If `affiliate_subid_param` is set and the template had no `{subid}`: `base = merge(base, [param => subid])`.
5. Finally merge `extra_params`.

**Cart:**
```
rtrim(cart_base_url ?: "https://{base_domain}", '/') . '/cart/' . implode(',', "{$variant}:{$qty}")
```
Then merge `extra_params + utm`, with medium forced to `buy_all`, content as sanitized (default `buy_all_button`) and term `buy-all`.

**`App\Support\QueryString`:**
- `merge(string $url, array $params): string`. Parse with `parse_url`. Split the existing query on `&` manually; do not use `parse_str`, which mangles `.` and `[]` keys. Drop existing pairs whose decoded key matches an incoming key, case-insensitively. Append the incoming pairs with `rawurlencode`. Rebuild scheme, host, port, path, query and fragment. Every key appears once.
- `without(string $url, string $prefix = 'utm_'): string`.

### 3.4 `OfferResolver`
- `rankedFor(Product $p): Collection<Offer>`: eligible offers, ranked.
- `bestFor(Product $p, array $excludeIds = []): ?Offer`
- `atRetailer(Product $p, Retailer $r): ?Offer`: eligible only.
- `forRecipe(Recipe $r): array<int lineId, ?ResolvedLine>`. This is batched:
  1. Collect the candidate product IDs for every line: preferred and default.
  2. Run one query: `Offer::eligible()->whereIn('product_id', ids)->with('retailer')->get()->groupBy('product_id')`.
  3. Rank each group in PHP.
- **Per-line chain:** if `!ingredient.is_buyable`, return null. Otherwise use the preferred product if it has eligible offers, else the ingredient's default product if it has any, else null. Null means no chip.
- **`ResolvedLine`** (readonly): `product`, `best: Offer`, `more: Collection<Offer>` (the next N, at other retailers only).
- **`resolveClick(string $key): ClickResolution`**:
  1. Find the offer with `Offer::withTrashed()->where('slug', $key)`, or by ID if `$key` is numeric.
  2. Found and eligible: outcome `direct`.
  3. Otherwise `bestFor(product, [requested id])`. If found: outcome `fallback_offer`.
  4. Otherwise redirect to `route('ingredients.show', product->ingredient->slug)`: outcome `fallback_page`.
  5. If the key is unknown or the product is gone: redirect to `route('home')`, outcome `not_found`.
- **`ClickResolution`** (readonly): `outcome`, `offer`, `requested`, `internalUrl`.
- **`cartItems(Recipe $r, Retailer $ret): array{items: array<variantId, qty>, lines: int, matched: int, total_idr: ?int}`**:
  - Consider buyable, non-optional lines.
  - Resolve the product (preferred, then default) and take its `atRetailer` offer, which must have a `shopify_variant_id`.
  - Sum `cart_qty` per variant. Skip lines with no match.

### 3.5 `ClickLogger`
- **`shouldSkip(Request $r): bool`** returns true if any of these hold:
  - the method is not GET (HEAD is skipped);
  - the User-Agent is empty or matches `grabdrinks.bots`;
  - the `Purpose` or `Sec-Purpose` header contains `prefetch`, or `X-Moz: prefetch` is present.
- **`log(ClickResolution|CartResult, ClickContext, Request, ?string $destination): void`** writes `Click::create([...])` synchronously, inside `try/catch` with `report()` so the redirect never fails.
  - `recipe_id` is `Recipe::where('slug', $ctx->campaign)->value('id')`.
  - `referer_path` is the path of the Referer header, only if its host matches the app host.
  - `ip_hash` is `hash('sha256', $r->ip().'|'.config('app.key').'|'.now()->toDateString())`. The salt rotates daily and no raw IP is stored (Indonesia's PDP law).
- **`RequestGeo::country(Request): ?string`**:
  1. The first config header matching `^[A-Z]{2}$`, excluding `XX` and `T1`.
  2. Otherwise the `Accept-Language` region of the first tag that has one (`en-ID` gives `ID`). A bare `id` language also gives `ID`.
  3. Otherwise null.

  This is free; MaxMind GeoLite2 can come later.
- **`DeviceDetector::detect(Request): string`**:
  - `Sec-CH-UA-Mobile: ?1` means mobile.
  - `/ipad|tablet|kindle|silk|playbook|android(?!.*mobile)/i` means tablet.
  - `/mobi|iphone|ipod|android|blackberry|opera mini|iemobile/i` means mobile.
  - Anything else is desktop.
- In `bootstrap/app.php`:
  - `$middleware->trustProxies(at: '*')`, so the real client IP is used behind Hostinger's CDN.
  - `$middleware->encryptCookies(except: ['gd_age', 'gd_consent'])`.
  - `$middleware->alias(['page.cache' => CachePublicPage::class])`.

### 3.6 `PageCache` and the `CachePublicPage` middleware
- **Caching conditions:** GET, guest, no query string except `page`, status 200, `text/html`.
- **Key:** `pc:{version}:{sha1(url)}`, with TTL from config.
- On a hit, return the cached body with header `X-Page-Cache: HIT`.
- **`PageCache::flush()`** runs `Cache::forever('pc:version', (int) Cache::get('pc:version', 1) + 1)`.
- **Pages must not depend on cookies.** The age gate and GA consent are client-side only.
- Never applied to `/go/*`, `/search` or `/admin`.

### 3.7 `ImageVariants`
- Widths are `[480, 960, 1440]` for heroes and `[160, 320]` for products.
- Uses GD: `imagecreatefromstring`, `imagescale`, `imagewebp($img, $path, 80)`.
- Output goes beside the original as `{name}-{w}.webp`.
- Writes `*_meta` = `{w, h, variants}`.
- `ImageVariants::sources(?string $path, ?array $meta, string $alt): ?array` returns `['src','srcset','width','height','alt']`.
- Runs synchronously in the observer.

### 3.8 Presenters (`app/View/Presenters`)
They build the arrays in section 5:
- `BuyLinkPresenter::chip(Offer, string $campaign, string $content, string $medium, ?string $ingredient = null): array`
- `RecipePresenter::card(Recipe)`
- `RecipePresenter::show(Recipe)`
- `ProductPresenter::card(Product, campaign, medium, content)`
- `ArticlePresenter::blocks(Article)`

Money formatting: `App\Support\Money::idr(int)` gives `Rp245.000`, via `number_format($v, 0, ',', '.')`.

---

## 4. Routes and controllers

`routes/web.php`:
```php
Route::middleware('page.cache')->group(function () {
    Route::get('/', HomeController::class)->name('home');
    Route::get('/recipes', [RecipeController::class, 'index'])->name('recipes.index');
    Route::get('/recipes/{recipe:slug}', [RecipeController::class, 'show'])->name('recipes.show');
    Route::get('/cocktails/{spirit:slug}', SpiritController::class)->name('spirits.show');
    Route::get('/occasions/{occasion:slug}', OccasionController::class)->name('occasions.show');
    Route::get('/ingredients/{slug}', IngredientController::class)->name('ingredients.show');
    Route::get('/mocktails', MocktailController::class)->name('mocktails');
    Route::get('/bar', [ArticleController::class, 'index'])->defaults('type', 'bar')->name('bar.index');
    Route::get('/bar/{slug}', [ArticleController::class, 'show'])->defaults('type', 'bar')->name('bar.show');
    Route::get('/guides', [ArticleController::class, 'index'])->defaults('type', 'guide')->name('guides.index');
    Route::get('/guides/{slug}', [ArticleController::class, 'show'])->defaults('type', 'guide')->name('guides.show');
    foreach (['about', 'disclosure', 'privacy', 'responsible-drinking'] as $p) {
        Route::get("/{$p}", PageController::class)->defaults('slug', $p)->name("page.{$p}");
    }
});
Route::get('/search', SearchController::class)->name('search');
Route::middleware('throttle:go')->group(function () {
    Route::get('/go/cart/{recipe:slug}', [GoController::class, 'cart'])->name('go.cart');
    Route::get('/go/{key}', [GoController::class, 'offer'])->where('key', '[A-Za-z0-9\-]+')->name('go.offer');
});
Route::get('/robots.txt', RobotsController::class);
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');
```
In `AppServiceProvider`, define `RateLimiter::for('go', fn ($r) => Limit::perMinute(60)->by($r->ip()))`.

**Recipe binding.** Override `Recipe::resolveRouteBinding` to return only published recipes, unless `auth()->user()?->is_admin`. That gives admins a preview, and the page cache is skipped for authenticated users.

**`GoController@offer`:**
1. `$res = resolver->resolveClick($key)`.
2. `$ctx = ClickContext::fromRequest($r, $res->offer?->product->slug)`.
3. `$dest = $res->offer ? builder->forOffer($res->offer, $ctx) : $res->internalUrl`.
4. Unless `logger->shouldSkip($r)`, call `logger->log(...)`.
5. `return redirect()->away($dest, 302)->withHeaders(['X-Robots-Tag' => 'noindex, nofollow', 'Cache-Control' => 'no-store, private'])`.

**`GoController@cart`:**
1. Retailer is `?retailer=` or `config cart.primary_retailer`. It must be active and `supports_cart_permalink`; otherwise redirect to the recipe page.
2. Call `cartItems`. If empty, redirect to `route('recipes.show', $recipe).'#ingredients'` and log `cart_empty`.
3. Otherwise redirect to `forCart(...)` and log `cart` with `item_count = count(items)`.
4. Same headers as above.

**`RobotsController`** returns text/plain:
```
User-agent: *
Disallow: /go/
Disallow: /admin
Disallow: /search
Sitemap: {url('/sitemap.xml')}
```

**`SitemapController`** returns XML, cached under a version-keyed entry for 1 hour. It lists:
- home, `/recipes`, `/mocktails`, `/bar`, `/guides`;
- published recipes, with `lastmod` = updated_at;
- spirits and occasions with at least one published recipe;
- ingredients used by published recipes or having eligible offers;
- published articles of types bar and guide;
- the 4 trust pages.

**Age gate** (client-side, so cache-safe and crawlable):
- An inline head script runs `if(!/(?:^|; )gd_age=1/.test(document.cookie))document.documentElement.classList.add('age-pending')`.
- CSS: `#age-gate{display:none}` and `.age-pending #age-gate{display:flex}`, plus a body scroll lock.
- The modal has two buttons:
  - "I am 21 or older" sets `gd_age=1; Max-Age=2592000; Path=/; SameSite=Lax; Secure` and removes the class.
  - "I am under 21" swaps in a message and a link to `/responsible-drinking`.
- Content stays in the DOM, which keeps it fine for SEO and avoids layout shift.

**Cookie consent:**
- `partials/consent.blade.php` is a bottom banner with Accept and Decline buttons. They set `gd_consent=granted|denied` for 180 days.
- `partials/analytics.blade.php` contains an inline loader. It defines `window.gdLoadGa()`, which injects `https://www.googletagmanager.com/gtag/js?id=...` by building the src string in JS, then runs `gtag('config', ID, {anonymize_ip: true})` and sets `window.gdGaLoaded = true`.
- The loader auto-runs only if the cookie is `granted`. The server HTML never contains a `<script src="...googletagmanager...">` tag.
- `resources/js/analytics.js` defines `track(name, params)`. It is a no-op unless `window.gdGaLoaded`, so nothing is queued before consent. It sends with `transport_type: 'beacon'`.
- A delegated click listener on `[data-ga-event]` sends `track(el.dataset.gaEvent, JSON.parse(el.dataset.ga))`.

**Other GA4 events:**
- `recipe_view` fires on load, from `data-ga-pageview` on `<main>`.
- `recipe_engage` fires from the copy, print, share and servings Alpine handlers.
- `search` fires on the results page when there is a query or filters.
- `newsletter_signup` fires on Klaviyo form submit, if configured.

---

## 5. View data contracts

### Layout (`layouts/app.blade.php`), set by every controller
- `$seo` = `['title', 'description', 'canonical', 'robots' => 'index,follow', 'og_image' => ?url, 'og_type' => 'website'|'article']`
- `$breadcrumbs` = `[['name', 'url'], ...]`
- `$jsonLd` = `array[]`, rendered with `json_encode(..., JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE|JSON_HEX_TAG)`

A view composer on the layout provides:
- `$nav` = `['spirits' => [['name', 'url']], 'occasions' => [['name', 'url']]]`
- `$site` = `['ga4_id', 'age_cookie', 'age_days', 'consent_cookie', 'klaviyo_company_id']`

The footer always contains:
- the affiliate disclosure line, linking `/disclosure`;
- "Drink responsibly. 21+ only.";
- links to the trust pages.

### Shared shapes

**BuyChip**, rendered by `<x-buy-chip :buy="$buy" />`. The component hard-codes `target="_blank" rel="sponsored nofollow noopener"` and `data-ga-event="buy_click"`.
```php
['href' => route('go.offer', [$slug, 'r' => ..., 'p' => ..., 'm' => ...]),
 'retailer' => ['name', 'slug', 'logo_url' => ?string],
 'product'  => ['name', 'slug', 'size_ml' => ?int],
 'price_idr' => ?int, 'price_label' => ?string /* "Rp425.000" */,
 'link_type' => 'direct'|'affiliate',
 'ga' => ['retailer', 'product', 'ingredient', 'recipe', 'placement', 'price_idr', 'link_type']]
```

**BuyAll**, rendered by `<x-buy-all>`. It hard-codes the same rel and target, with `data-ga-event="buy_all_click"`.
```php
['href' => route('go.cart', [$recipe->slug, 'p' => 'buy_all_button']),
 'retailer_name' => 'Go Drinks', 'matched' => 2, 'lines' => 3, 'total_label' => ?string,
 'ga' => ['retailer', 'recipe', 'item_count']]
```
The view shows "Buy all ingredients" and, when `matched < lines`, "2 of 3 items available at Go Drinks".

**RecipeCard:**
```php
['title', 'url', 'description', 'image' => ?ImageSources, 'prep_minutes', 'difficulty_label', 'spirit_name' => ?string, 'is_mocktail' => bool]
```

**ImageSources:** `['src', 'srcset', 'width', 'height', 'alt']`. It is null when there is no image; the view then renders a neutral SVG placeholder.

**ProductCard:**
```php
['name', 'brand', 'size_ml', 'abv', 'image' => ?ImageSources, 'url' => ingredient page url,
 'best' => ?BuyChip, 'offers' => BuyChip[] /* in-stock, ranked by price ASC for ingredient page, ranking comparator elsewhere */,
 'out_of_stock_retailers' => string[]]
```

### `/` (`home`)
- `$featured`: RecipeCard[6]
- `$spirits`: [['name', 'url', 'count']]
- `$occasions`: [['name', 'url']]
- `$mocktails`: RecipeCard[3]
- `$guides`: [['title', 'url', 'excerpt', 'image']]
- JSON-LD: Organization and WebSite (SearchAction to `/search?q={search_term_string}`).

### `/recipes/{slug}` (`recipes.show`)
- `$recipe`: the model, read-only in the view: title, slug, description, intro, glass, garnish, is_mocktail.
- `$hero`: ?ImageSources. Rendered with `fetchpriority="high"`, no lazy loading.
- `$meta` = `['prep' => '2 min', 'difficulty' => 'Easy', 'servings' => 1, 'glass' => 'Rocks glass', 'method' => 'Stirred']`
- `$lines` is a list of:
  ```php
  ['id', 'name', 'amount' => ?float, 'unit' => ?string, 'display_amount' => '30 ml',
   'note' => ?string, 'is_optional' => bool, 'scalable' => bool /* amount != null && amount_text == null */,
   'ingredient_url' => ?string, 'product_name' => ?string,
   'buy' => ?BuyChip /* p=ingredient_list m=recipe_cta r=recipe slug */,
   'more_stores' => BuyChip[] /* p=more_stores */]
  ```
- `$hasBuyable`: bool. When true, the "We may earn from links." note renders above the list.
- `$buyAll`: ?BuyAll
- `$stickyBar` = `['label' => 'Get the ingredients', 'href', 'is_buy' => bool, 'ga' => ?array]`. If `$buyAll` exists, the href is the cart link with `p=sticky_bar`. Otherwise it is `#ingredients` and nothing is tracked.
- `$steps`: string[]
- `$tips`: string[]
- `$variations`: [['name', 'text', 'url' => ?string]]
- `$faq`: [['question', 'answer']]
- `$related`: RecipeCard[] (max 3). Manual relations first, then auto-filled from the same spirit, then a shared occasion.
- `$spirit`: ?['name', 'url']
- `$occasions`: [['name', 'url']]
- `$ga` = `['recipe', 'base_spirit', 'occasion']`, used for `recipe_view`.
- JSON-LD: Recipe, BreadcrumbList, and FAQPage when the FAQ is not empty.

Servings scaling is Alpine: `x-data="recipe({{ servings }})"` multiplies `data-amount` on scalable lines. It does not change the cart.

### `/cocktails/{spirit}`
- `$spirit` = `['name', 'slug', 'intro']`
- `$recipes`: LengthAwarePaginator of RecipeCard, 24 per page, using `->through()`
- `$featured`: ?ProductCard, with campaign `cocktails-{slug}`, medium `hub_card`, content `featured_bottle`
- JSON-LD: BreadcrumbList and ItemList of recipe URLs

### `/occasions/{slug}`
- `$occasion` = `['name', 'slug', 'intro']`
- `$recipes`: paginator of RecipeCard
- `$bundle`: `?['title', 'blurb', 'recipe' => RecipeCard, 'buy_all' => ?BuyAll]`. The BuyAll href uses `p=bundle_card&r=occasions-{slug}`.
- JSON-LD: BreadcrumbList

### `/ingredients/{slug}`
Resolution: first by `Ingredient` slug. If none, by `Product` slug, which sets `$focusProduct` and uses `product->ingredient`. Otherwise 404.
- `$ingredient` = `['name', 'slug', 'type_label', 'description', 'is_buyable']`
- `$focusProduct`: ?ProductCard
- `$products`: ProductCard[], all active products of the ingredient. The focus product comes first. Offers are price-ranked, with campaign `ingredients-{slug}`, medium `ingredient_page`, content `product_card`.
- `$recipes`: RecipeCard[], the "What can I make with ..." list (published, uses the ingredient)
- `$substitutes`: [['name', 'url']]
- JSON-LD: BreadcrumbList. Product schema is not used, because there are no reviews and the offers are third-party.

### `/mocktails`
- `$intro`: string
- `$recipes`: paginator of RecipeCard
- `$essentials`: ProductCard[] (max 6). Non-alcoholic products of type mixer, syrup or tool, used in mocktails or flagged by an editor. Campaign `mocktails`, medium `hub_card`, content `product_card`.

### `/bar`, `/guides` (index)
- `$type`: 'bar' or 'guide'
- `$articles`: paginator of `['title', 'url', 'excerpt', 'image']`

### `/bar/{slug}`, `/guides/{slug}` (show)
- `$article` = `['title', 'excerpt', 'published_at']`
- `$hero`: ?ImageSources
- `$blocks` is a list of:
  - `['type' => 'markdown', 'html']`, rendered with `Str::markdown($c, ['html_input' => 'strip'])`
  - `['type' => 'product_card', 'headline', 'product' => ProductCard]`, with campaign = article slug, medium `guide_card`, content `product_card`
  - `['type' => 'recipe_card', 'recipe' => RecipeCard]`
  - `['type' => 'callout', 'text']`
- `$related`: [['title', 'url']]
- JSON-LD: Article and BreadcrumbList

### Trust pages (`PageController`)
- `$article` with `$blocks` as above, product cards excluded.
- Robots stay `index,follow`.

### `/search`
- `$q`: string
- `$filters` = `['spirit' => ?slug, 'have' => slug[], 'match' => 'all'|'only', 'max_time' => ?int, 'difficulty' => ?string, 'type' => ?'cocktail'|'mocktail']`
- `$options` = `['spirits' => [['slug', 'name']], 'ingredients' => [['slug', 'name', 'type_label']] /* used in published recipes */, 'difficulties' => [['value', 'label']], 'times' => [2, 5, 10, 15, 30]]`
- `$results`: paginator of RecipeCard (withQueryString)
- `$total`: int
- `$seo.robots` = `noindex,follow`

Filter semantics:
- `have` with `match=all`: one `whereHas('lines.ingredient', slug)` per selected ingredient.
- `match=only`: `whereDoesntHave('lines', non-optional AND ingredient.slug NOT IN have AND ingredient.type NOT IN assumed_pantry_types)`.

---

## 6. Filament

### Panel changes (`AdminPanelProvider`)
- Add `->databaseNotifications()`.
- Remove `FilamentInfoWidget`.
- Keep `AccountWidget`; widgets are discovered.
- Set `->navigationGroups(['Content', 'Catalog', 'Commerce', 'Reports'])`.
- `User implements FilamentUser`:
  ```php
  canAccessPanel() => $this->is_admin || in_array($this->email, config('grabdrinks.admin_emails')) || app()->isLocal()
  ```

### Resources (`app/Filament/Resources/{Plural}/...`)

**RecipeResource (Content).** The form is Tabs:
- **Basics:**
  - `title`: live onBlur, fills `slug` on create.
  - `slug`: unique.
  - `description`: max 300.
  - `intro`: Textarea.
  - `seo_hook`.
  - `spirit_id`: `Select::relationship('spirit', 'name')`.
  - `is_mocktail`: Toggle, live. Hides spirit when on.
  - `occasions`: `Select::multiple()->relationship('occasions', 'name')->preload()`.
  - `difficulty`, `method`, `prep_minutes`, `servings`, `glass`.
  - `status`, `published_at`.
- **Photo:** `hero_image` (`FileUpload::image()->disk('public')->directory('recipes')->maxSize(8192)`) and `hero_alt`, required when there is an image.
- **Ingredients:** `Repeater::make('lines')->relationship()->orderColumn('sort')->reorderableWithDragAndDrop()->itemLabel(ingredient name + display amount)`, with a 6-column Grid containing:
  - `ingredient_id`: `Select::relationship('ingredient', 'name')->searchable()->preload()->live()->createOptionForm(IngredientForm::fields())`
  - `amount`, `unit` (options from config), `amount_text`
  - `product_id`: `Select` whose options are `Product::where('ingredient_id', $get('ingredient_id'))`, `->createOptionForm(ProductForm::fields())` with the ingredient preset, and a helper "Leave empty to use the ingredient's default bottle"
  - `note`, `is_optional`, `cart_qty`
  - a `Text` component showing the **buy status** from `OfferResolver`: "Buy chip: Go Drinks, Rp425.000", or "No in-stock offer, no Buy chip shown", or "Not buyable". Editors can see coverage without a developer (AC-10).
- **Method:**
  - `steps`: `Repeater::simple(Textarea::make('text')->required())`
  - `garnish`
  - `tips`: `Repeater::simple(TextInput)`
  - `variations`: Repeater of name, text and an optional `recipe_id` Select
  - `faq`: Repeater of question and answer
- **Related and SEO:**
  - `related`: `Select::multiple()->relationship('related', 'title')`, excluding the current record
  - `seo_title`: max 70, placeholder shows the generated title
  - `seo_description`: max 160

Table:
- Columns: hero thumbnail, title (searchable, sortable), spirit, mocktail icon, status badge, `lines_count`, "Buy coverage" (`x/y` buyable lines with a chip, computed through the resolver), updated_at.
- Filters: status, spirit, mocktail, occasion.
- Record actions: Edit, "View on site" (`Action::url(...)->openUrlInNewTab()`), Replicate (copies the lines too).
- Toolbar actions: Publish, Unpublish, Delete bulk.

**ArticleResource (Content).**
- Form: type, title, slug, excerpt, hero, `Builder::make('body')` with blocks markdown, product_card (Select product, headline), recipe_card and callout; seo fields, status, published_at.
- Table: type badge, title, status. Filter by type.

**SpiritResource, OccasionResource (Content).**
- Spirit: name, slug, intro, `featured_product_id`, seo, sort.
- Occasion: also `recipes` (multi-select relationship), `bundle_recipe_id`, bundle_title and bundle_blurb. Reorderable by sort.

**IngredientResource (Catalog).**
- Form: name, slug, type, is_buyable, `default_product_id` (options limited to this ingredient's products), `substitutes` (multi-select relationship, excluding self), description, seo.
- Table: name, type badge, buyable icon, `products_count`, default product, number of recipes using it.
- Filters: type, buyable.
- Relation manager: `ProductsRelationManager`.

**ProductResource (Catalog).**
- Form: ingredient (with createOption), name, slug, brand, size_ml, abv (live: when abv is 0, `is_alcoholic` turns off), is_alcoholic, image, description, is_active.
- Table: image, name, brand, ingredient, size, `offers_count`, eligible offers count (`withCount` with an eligible constraint), min price.
- Filters: ingredient type; "No in-stock offer" (`whereDoesntHave('offers', eligible)`), which feeds AC-1.
- Relation manager: `OffersRelationManager`, with the same fields and columns as OfferResource and inline create and edit. This is the main editor path for AC-10.

**RetailerResource (Commerce).** Form sections:
- **Store:** name, slug, logo, base_domain, platform, country, priority, is_active.
- **Links:** `link_type` (ToggleButtons), `utm_source_override` (regex `^[a-z0-9-]+$`), `extra_params` (KeyValue, with a rule rejecting `utm_*` keys), `affiliate_url_template` (visible when affiliate; helper "Use {url} and {subid}"), `affiliate_subid_param`, `affiliate_keeps_utm`.
- **Cart:** `supports_cart_permalink`, `cart_base_url`.
- notes.

Table: logo, name, link type badge, cart icon, priority, `ToggleColumn is_active`, offers_count, 30-day click count.

Header action on the edit page: "Preview tagged link". It shows a modal with the final URL from `BuyUrlBuilder` for the first eligible offer, using context `r=test, p=ingredient_list, m=recipe_cta`. Use it for the AC-2 manual checks.

**OfferResource (Commerce).**
- **Form:**
  - `product_id`: searchable.
  - `retailer_id`: live.
  - `url`: url rule. A hint warns when the host does not match `retailer.base_domain`. The helper says "Paste the clean product URL. UTM tags are added automatically."
  - `affiliate_url`: visible for affiliate retailers.
  - `shopify_variant_id`: visible when the retailer supports carts; `regex:/^\d+$/`.
  - `price_idr`: numeric, prefix `Rp`.
  - `in_stock`, `is_active`, `priority`.
  - `slug`: disabled and dehydrated, auto-generated.
  - a `Text` component previewing the final URL.
- **Table columns:** product.name (searchable), retailer.name, price (sortable, formatted IDR), `ToggleColumn in_stock` (the one-click switch for the AC-5 demo), `ToggleColumn is_active`, `IconColumn is_broken`, last_status_code, `last_checked_at` (since).
- **Filters:**
  - `Filter::make('needs_attention')->label('Broken / out of stock')->query(fn ($q) => $q->needsAttention())`
  - `Filter::make('stale')`
  - `SelectFilter retailer`
  - `TernaryFilter in_stock`
  - `TrashedFilter`
- **Record actions:** Edit, "Open final URL" (new tab), "Check now" (runs `OfferChecker` on one row).
- **Bulk actions:** Mark in stock, Mark out of stock, Check links, Delete, Restore.
- **Header actions:** `ImportAction::make()->importer(OfferImporter::class)` and `ExportAction` (optional).

**`App\Filament\Imports\OfferImporter`:**
- Columns:
  - `product`: `relationship(resolveUsing: ['slug', 'name'])`, requiredMapping
  - `retailer`: `relationship(resolveUsing: 'slug')`, requiredMapping
  - `url`: required, url
  - `affiliate_url`
  - `shopify_variant_id`
  - `price_idr`: integer
  - `in_stock`: boolean
  - `is_active`: boolean
  - `priority`: integer
- `resolveRecord()`: look up the product and retailer IDs from the raw slugs, then `Offer::withTrashed()->firstOrNew([...])`. Restore the row if it was trashed.
- `getCompletedNotificationBody()`: reports counts.
- Example CSV header: `product,retailer,url,shopify_variant_id,price_idr,in_stock,priority`.

**ClickResource (Reports).**
- Read-only: `canCreate`, `canEdit` and `canDelete` all return false.
- Columns: clicked_at, outcome badge, retailer, recipe, campaign, placement, medium, device, country.
- Filters: date range (from and until), retailer, outcome, device.
- `ExportAction` as CSV.

**ClickMonthlyResource (Reports).**
- Read-only list grouped by month, with filters for month and retailer.
- CSV export: this is the monthly report sheet.

### Widgets (`app/Filament/Widgets`)
- **`ClickStatsOverview`** (`StatsOverviewWidget`, sort 1). Stats:
  - Clicks today.
  - Clicks in the last 7 days, with a 7-point `->chart()`.
  - Clicks in the last 30 days.
  - Fallback rate over 30 days, as `fallback_*` outcomes divided by the total.
  - "Offers needing attention" (`Offer::needsAttention()->count()`), with `->url(OfferResource::getUrl('index', ['filters' => ['needs_attention' => ['isActive' => true]]]))`.
- **`ClicksChart`** (`ChartWidget`, type `line`, sort 2). Daily clicks for 30 days: one total series plus the top 3 retailers. `selectRaw('DATE(clicked_at) d, retailer_id, COUNT(*) c')` works on both MySQL and SQLite. Missing days are zero-filled in PHP.
- **`TopRecipesTable`** (`TableWidget`, sort 3).
  - Query: `Recipe::query()->withCount(['clicks as clicks_30d' => fn ($q) => $q->where('clicked_at', '>=', now()->subDays(30)), 'clicks as cart_30d' => ... ->where('outcome', 'cart')])->having('clicks_30d', '>', 0)->orderByDesc('clicks_30d')->limit(10)`.
  - `having` on a `withCount` alias does not work on SQLite. Use `whereHas` with the date condition instead.

### Console commands (`app/Console/Commands`) and schedule (`routes/console.php`)
- **`clicks:rollup {--month=}`**: delete and re-insert the grouped rows for the month. Scheduled daily at 02:10 for the current and previous month.
- **`offers:check {--retailer=} {--stale=7}`**:
  - Uses `Http::timeout(10)->withUserAgent('GrabDrinksLinkCheck/1.0')` and follows redirects.
  - Sets `last_status_code` and `last_checked_at`.
  - Sets `is_broken` when the status is 400 or higher, or the final path is `/` while the original path was not.
  - For Shopify retailers with `shopify_sync` on: GET `{url}.js`, find the variant, set `in_stock = available` and `price_idr = price/100`.
  - Scheduled weekly on Mondays at 03:00.
- **`grabdrinks:audit-chips`**: lists every published recipe's buyable lines with no resolvable offer. Exit code 1 if there are any. This is the AC-1 crawl in DB form.
- **`grabdrinks:check-utm {retailer?}`**: for one eligible offer per retailer, builds the URL, follows server-side redirects and reports whether all 5 `utm_*` survive. This covers part of AC-2; JavaScript and app redirects remain manual.
- **`page-cache:clear`**.

Hostinger cron:
```
* * * * * cd ~/domains/grabdrinks.com/public_html && php artisan schedule:run >> /dev/null 2>&1
```
Plus `queue:work --stop-when-empty --max-time=50` scheduled every minute for imports.

---

## 7. JSON-LD (`App\Support\Seo\JsonLd`)

- **`recipe(Recipe $r, array $lines, ?array $heroUrls): array`**:
  - `@context` https://schema.org, `@type` Recipe, `name`, `description`.
  - `image`: the variant URLs (1440, 960, 480). Required for rich results; seed images are placeholders.
  - `author`: `{"@type":"Organization","name":"GrabDrinks","url":home}`.
  - `datePublished`: published_at in ISO 8601. `dateModified`.
  - `prepTime` and `totalTime`: `"PT{$n}M"`.
  - `recipeYield`: `"{$n} serving(s)"`.
  - `recipeCategory`: `Cocktail` or `Mocktail`.
  - `keywords`: "{title}, {spirit} cocktail, {occasions}".
  - `recipeIngredient`: one string per line, `"{display_amount} {generic ingredient name}"`, with " (optional)" appended when optional. Generic names only, no brands.
  - `recipeInstructions`: `[{"@type":"HowToStep","position":i,"text":step}]`.
  - No ratings, because there is no fake data.
- **`breadcrumbs(array $crumbs)`**: `BreadcrumbList` with `ListItem` position, name and item. Recipe trail:
  - Home, Cocktails, {Spirit} (url `/cocktails/{spirit}`), {Title}.
  - For mocktails: Home, Mocktails, {Title}.
- **`faq(array $faq)`**: `FAQPage` with `mainEntity` as `[{"@type":"Question","name","acceptedAnswer":{"@type":"Answer","text"}}]`. Emitted only when the FAQ is not empty. Google now shows FAQ rich results only for limited site types, but the markup stays valid.
- **`organization()`, `website()`, `article()`, `itemList(urls)`**.
- Rendering is in `partials/jsonld.blade.php`, one `<script type="application/ld+json">` per object.

---

## 8. Seed data

**Files:**
- `database/seeders/DatabaseSeeder.php` calls `GrabDrinksSeeder`.
- `GrabDrinksSeeder` runs, in order: Spirit, Retailer, Catalog, Offer, Occasion, Recipe, Article, AdminUser (local only: `admin@grabdrinks.test` / `password`, `is_admin`).
- Data arrays go in `database/seeders/data/{catalog,offers,recipes,articles}.php`.
- Placeholder hero images: GD writes a solid 1600x1200 WebP (a muted colour per recipe, no text) to `storage/app/public/seed/{slug}.webp`, then `ImageVariants` runs.
- Run `php artisan storage:link` first.
- **Prices are placeholders.** Mark each with `// TODO real price`.

### Retailers (all domains are `// TODO` placeholders)
| slug | name | base_domain | platform | link | cart | priority | notes |
|---|---|---|---|---|---|---|---|
| godrinks | Go Drinks | `godrinks.example` (TODO real Go Drinks domain) | shopify | direct | yes | 1 | variant IDs `41000000000001`+ (TODO real) |
| bottleshop | Bali Bottle Shop (placeholder) | `bottleshop.example` (TODO) | generic | direct | no | 20 | |
| marketplace | Island Marketplace (placeholder) | `marketplace.example` (TODO) | generic | affiliate | no | 30 | template `https://aff.marketplace.example/r?url={url}&sub={subid}` (TODO); keeps_utm false |
| winecellar | Island Wine Cellar (placeholder) | `winecellar.example` (TODO) | generic | direct | no | 40 | `extra_params {"ref":"grabdrinks"}` |

Offer URL pattern: `https://{domain}/products/{product-slug}`.

### Ingredients and default products
Buyable rows give `slug`, type, and the default product with its placeholder Go Drinks price:

| ingredient slug | type | default product | Go Drinks price |
|---|---|---|---|
| london-dry-gin | spirit | gordons-london-dry-gin-750ml | 425000 |
| (same) | | second product: bombay-sapphire-gin-750ml | 650000 |
| campari | liqueur | campari-750ml | 690000 |
| sweet-vermouth | liqueur | martini-rosso-750ml | 365000 |
| white-rum | spirit | bacardi-carta-blanca-750ml | 450000 |
| dark-rum | spirit | goslings-black-seal-rum-750ml | 720000 |
| blanco-tequila | spirit | jose-cuervo-especial-silver-750ml | 610000 |
| orange-liqueur | liqueur | cointreau-700ml | 780000 |
| bourbon | spirit | jim-beam-white-label-750ml | 520000 |
| angostura-bitters | bitters | angostura-aromatic-bitters-200ml | 285000 |
| vodka | spirit | absolut-vodka-750ml | 480000 |
| coffee-liqueur | liqueur | kahlua-700ml | 560000 |
| aperol | liqueur | aperol-700ml | 545000 |
| prosecco | wine | martini-prosecco-750ml | 395000 |
| red-wine | wine | hatten-wines-aga-red-750ml (TODO confirm) | 260000 |
| arak | spirit | licensed-balinese-arak-620ml (TODO: licensed brand) | 150000 |
| tonic-water | mixer | schweppes-tonic-water-330ml | 12000 |
| soda-water | mixer | schweppes-soda-water-330ml | 10000 |
| ginger-beer | mixer | bundaberg-ginger-beer-375ml (non-alcoholic, abv 0) | 35000 |
| lemon-lime-soda | mixer | sprite-330ml | 9000 |
| simple-syrup | syrup | monin-pure-cane-syrup-700ml | 210000 |
| cocktail-shaker | tool | boston-shaker-set | 250000 |
| jigger | tool | japanese-double-jigger-30-60ml | 120000 |

Not buyable (`is_buyable=false`):
- `fresh-lime-juice` (fresh), `lime` (fresh), `fresh-mint` (fresh), `orange` (fresh), `apple` (fresh), `orange-juice` (fresh), `fresh-ginger` (fresh)
- `espresso` (fresh), `honey` (syrup, pantry)
- `coarse-salt` (other), `coffee-beans` (garnish)

Substitutes: `london-dry-gin` and `vodka` substitute for each other; `simple-syrup` and `honey` likewise.

### Offers
- **Go Drinks:** every buyable product except the tools, each with a variant ID.
- **Bottle Shop:** Gordon's, Bombay, Campari, Martini Rosso, Bacardi, Cuervo, Absolut, Jim Beam, tonic, soda, shaker, jigger. Prices are Go Drinks plus or minus 5%.
- **Marketplace:** Angostura, Monin, Bundaberg, tonic, shaker, jigger, and Gordon's with `is_broken=true` (the filter demo).
- **Wine Cellar:** prosecco, red wine, Aperol, Martini Rosso.

Demo states:
- **`campari-750ml-godrinks` has `in_stock=false`.** The Negroni Campari chip then shows Bali Bottle Shop, and Negroni Buy-all shows "2 of 3 items available at Go Drinks" (AC-5 and AC-3).
- **Arak is sold only at Go Drinks.** Toggling it off removes the chip, and `/go/` falls back to `/ingredients/arak`.

### Occasions
- sunset
- villa-party, with bundle recipe = Villa Party Sangria and bundle_title "Villa party bundle"
- brunch
- date-night

### Recipes
All are published. Amounts use `ml` unless stated.

1. **Negroni**
   - gin; classic. Occasions: sunset, date-night. Easy, 2 min, serves 1. Rocks glass, stirred. seo_hook "3 Ingredients, 2 Minutes".
   - Lines: London dry gin 30; Campari 30; sweet vermouth 30. Garnish: orange peel.
   - Steps: Add gin, Campari and vermouth to a mixing glass with ice. Stir 20 to 30 seconds until well chilled. Strain into a rocks glass over one large ice cube. Express an orange peel over the drink and drop it in.
   - Tips: One large cube melts slower and keeps it from going watery. Refrigerate vermouth after opening; it keeps about a month.
   - Variations: Boulevardier (swap gin for bourbon); Negroni Sbagliato (swap gin for prosecco, build in the glass).
   - FAQ: "Shaken or stirred?" Stirred: no juice, so stirring keeps it clear and silky. "How strong is it?" Roughly 24 to 28 percent ABV after dilution.
2. **Mojito**
   - rum. Occasions: sunset, brunch. Easy, 5 min. Highball, muddled.
   - Lines: white rum 50; fresh lime juice 25; simple syrup 20; fresh mint 8 leaf; soda water 60 (amount_text "Top up").
   - Garnish: mint sprig and lime wheel.
   - Steps: Gently press mint with syrup and lime in the glass. Fill with crushed ice, add rum and stir. Top with soda and stir once more.
3. **Margarita**
   - tequila. Occasions: sunset. Easy, 4 min. Coupe or rocks, shaken.
   - Lines: blanco tequila 50; orange liqueur 25; fresh lime juice 25; coarse salt (optional, amount_text "For the rim").
   - Garnish: lime wheel.
4. **Old Fashioned**
   - whisky. Occasions: date-night. Easy, 3 min. Rocks, stirred.
   - Lines: bourbon 60; simple syrup 7.5; Angostura bitters 2 dash.
   - Garnish: orange peel.
5. **Espresso Martini**
   - vodka. Occasions: date-night. Medium, 5 min. Coupe, shaken hard.
   - Lines: vodka 50; coffee liqueur 25; espresso 30 (note "freshly brewed, cooled"); simple syrup 10.
   - Garnish: 3 coffee beans.
6. **Aperol Spritz**
   - wine. Occasions: sunset, brunch. Easy, 2 min. Wine glass, built.
   - Lines: prosecco 90; Aperol 60; soda water 30.
   - Garnish: orange slice. Tip: 3-2-1 ratio.
7. **Gin and Tonic**
   - gin; highball. Occasions: sunset. Easy, 2 min. Highball or copa.
   - Lines: London dry gin 50 (preferred product Bombay Sapphire, to demo the preferred-product path); tonic water 150; lime 1 wedge.
8. **Moscow Mule**
   - vodka; highball. Easy, 2 min. Copper mug.
   - Lines: vodka 50; fresh lime juice 15; ginger beer 120.
   - Garnish: lime wedge.
9. **Dark 'n' Stormy**
   - rum; highball. Easy, 2 min. Highball.
   - Lines: ginger beer 100; dark rum 60 (note "float on top"); fresh lime juice 10 (optional).
10. **Arak Madu**
    - arak; Bali. Occasions: sunset, villa-party. Easy, 3 min. Rocks, stirred.
    - Lines: licensed arak 45; honey 20 (amount_text "20 ml, about 1 tbsp"); fresh lime juice 20; soda water 30 (optional).
    - Tip: "Only use bottled, licensed arak."
11. **Arak Attack**
    - arak; Bali. Occasions: villa-party. Easy, 2 min. Highball, built.
    - Lines: licensed arak 45; orange juice 120; lemon-lime soda 30.
12. **Villa Party Sangria**
    - wine; party batch. Occasions: villa-party. Easy, 15 min. Serves 8. Pitcher, batch.
    - Lines: red wine 1500 (cart_qty 2); orange liqueur 120; simple syrup 60; orange juice 240; orange 1 piece (note "sliced"); apple 1 piece (note "diced"); soda water 500 (cart_qty 2, amount_text "Top up, about 500 ml").
    - Tip: chill 2 hours before serving.
13. **Virgin Mojito**
    - mocktail. Occasions: brunch. Easy, 4 min. Highball.
    - Lines: fresh lime juice 25; simple syrup 20; fresh mint 8 leaf; soda water 120.
14. **Ginger-Lime Fizz**
    - mocktail. Occasions: brunch, sunset. Easy, 4 min. Highball.
    - Lines: fresh ginger 3 slice; fresh lime juice 25; simple syrup 15; ginger beer 120.

Relations and FAQs:
- Related: Negroni goes to Old Fashioned, Aperol Spritz and Gin and Tonic. Others use the auto fallback.
- FAQs on at least Negroni, Mojito, Margarita, Espresso Martini, Arak Madu and Virgin Mojito.

### Articles
- **Pages:** `about`, `disclosure` (must state that GrabDrinks is operated alongside Go Drinks and may earn from sales or commissions), `privacy`, `responsible-drinking`. Mark each body "TODO legal review".
- **Guide:** `bali-sunset-cocktails` ("Easy Bali sunset cocktails"). Blocks: markdown, recipe cards (Aperol Spritz, Arak Madu, Mojito), product card (Aperol).
- **Bar:** `cocktail-shaker-basics`. Blocks: markdown, product cards (shaker, jigger).

No emoji anywhere in seed strings or views. A test enforces this (section 9).

---

## 9. Feature tests mapped to acceptance criteria

All tests use `RefreshDatabase` on SQLite in-memory, with `$this->seed(GrabDrinksSeeder::class)` unless noted. They live in `tests/Feature` and `tests/Unit`.

| AC | Test (file :: cases) | Automatable part |
|---|---|---|
| AC-1 | `RecipeBuyChipsTest`: every published recipe page returns 200. Each buyable line with an eligible offer renders a `/go/` anchor with `target="_blank"`. Non-buyable lines (lime, mint) render no anchor. A product with zero offers renders no chip. `artisan grabdrinks:audit-chips` exits 0 on seed data and 1 after deleting all offers of one product. | Full |
| AC-2 | `BuyUrlBuilderTest` (unit): all 5 `utm_*` present and lowercase; existing non-UTM params kept (`?variant=1`); stale `utm_source` on a stored URL replaced, never duplicated (assert `substr_count('utm_source=') === 1`); fragment kept; `utm_source_override` applied; invalid `p` and `m` fall back to defaults; affiliate template URL-encodes `{url}` and sets subid `negroni-ingredient_list`; `keeps_utm=false` means no UTM on the outer or inner URL; `extra_params` merged. `OfferUrlMutatorTest`: UTM stripped on save. | Builder logic. Retailer-side redirect survival stays manual, helped by `grabdrinks:check-utm` and the Filament "Preview tagged link" action. |
| AC-3 | `CartPermalinkTest`: `/go/cart/villa-party-sangria` returns 302 to `https://godrinks.example/cart/{wine}:2,{orangeLiqueur}:1,{syrup}:1,{soda}:2?utm_source=grabdrinks&utm_medium=buy_all&...`; duplicate products are merged; OOS lines skipped (Negroni gives 2 items); no matches redirects to the recipe `#ingredients` and logs `cart_empty`; a retailer without cart support falls back to the recipe page; the recipe page shows "2 of 3 items". | Full except opening a real Shopify cart. |
| AC-4 | `ClickLoggingTest`: 20 GETs to `/go/{slug}` give 20 rows with correct offer, retailer, recipe (from `r`), placement, medium, country (`CF-IPCountry: ID`), device (iPhone UA gives mobile), and a 64-character `ip_hash` with no raw IP. Googlebot UA, `curl` UA, empty UA, HEAD and `Sec-Purpose: prefetch` each still return 302 but write 0 rows. `GaAttributesTest`: every buy anchor has `data-ga-event="buy_click"` and `data-ga` JSON with keys retailer, product, ingredient, recipe, placement, price_idr, link_type; Buy-all has `buy_all_click` with item_count. | Server rows and markup. GA4 DebugView stays manual. |
| AC-5 | `OfferFallbackTest`: set Gordon's@godrinks `in_stock=false`, so `/go/` goes to the next retailer and the row has outcome `fallback_offer` and `requested_offer_id`. All of the product's offers OOS sends you to `/ingredients/london-dry-gin` (`fallback_page`). A soft-deleted offer also falls back. An unknown key goes home (`not_found`). A broken offer is excluded. The recipe page after the toggle shows the next retailer, which proves the page cache was flushed. A Livewire `ToggleColumn` test on the Offers list toggles `in_stock`. | Full |
| AC-6 | `RecipeJsonLdTest`: extract the `ld+json` blocks from the Negroni page. Recipe has name, image (at least one), `prepTime=PT2M`, `recipeYield`, `recipeIngredient` count equal to the line count, HowToStep instructions and datePublished. BreadcrumbList has 4 items. FAQPage exists for Negroni and is absent for a recipe with no FAQ. JSON is valid. | Structure. Google's Rich Results Test stays manual. |
| AC-7 | `PerformanceBudgetTest`: the recipe HTML is under 120 KB; no `<script src>` to a third party in the server HTML; the hero `<img>` has width, height and `fetchpriority="high"`; other images have `loading="lazy"` with width and height; only the one Vite CSS and JS bundle is included. | Proxies only. PageSpeed Insights stays manual. |
| AC-8 | `ComplianceTest`: every public route contains `id="age-gate"`; the `gd_age` and `Max-Age=2592000` constants appear in the layout script; the four trust pages return 200; the recipe page contains "We may earn from links" above `id="ingredients"`; the footer contains "21+"; no server HTML matches `<script[^>]+googletagmanager`; the consent banner is present. | Markup. The fresh-browser check stays manual. |
| AC-9 | `RobotsAndRelTest`: `/robots.txt` returns 200 text/plain containing `Disallow: /go/` and a `Sitemap:` line. On recipe, ingredient, spirit, occasion, guide and mocktails pages, every `href` containing `/go/` carries `rel="sponsored nofollow noopener"` and `target="_blank"`, checked by DOM-parsing all anchors. `/go/*` responses are 302, never 301, with `X-Robots-Tag: noindex`. | Full |
| AC-10 | `Filament/RecipeEditorTest` (Livewire, acting as an admin): `CreateRecipe` fills the form with 2 repeater lines and creates the recipe plus lines in sort order. `CreateIngredient` uses an inline product. `ProductResource` `OffersRelationManager` creates an offer, and its slug is auto-generated. `OfferImporterTest` uses `OfferImporter::test()` (or the Import model directly) on a 3-row CSV and asserts upsert and restore. The non-admin `canAccessPanel` check returns 403 in production env. | Editor flows. The non-developer walkthrough stays manual. |

Extra tests:
- `SearchTest`: SQLite LIKE path; `have` with all and only; mocktail type; time filter.
- `SitemapTest`: published recipes only; drafts excluded.
- `PageCacheTest`: second request gives `X-Page-Cache: HIT`; an offer save flushes it.
- `IngredientPageTest`: offers price-ranked; product-slug URL focuses that product.
- `ClickRollupTest`: idempotent rebuild.
- `NoEmojiTest`: scans `resources/views/**`, `database/seeders/data/*.php` and `lang/` for `/[\x{1F000}-\x{1FAFF}\x{2600}-\x{27BF}\x{FE0F}]/u` and fails on any match.

---

## 10. Build sequence and file list

1. **Housekeeping.**
   - Delete `public/robots.txt`. Run `npm i alpinejs`.
   - Publish the filament-actions migrations and run `make:notifications-table`.
   - In `bootstrap/app.php`: trustProxies, encryptCookies except, the `page.cache` alias.
   - Add `config/grabdrinks.php`.
2. **Enums, migrations, models, observers, factories.** Factories for Recipe, Ingredient, Product, Retailer and Offer, used by the tests.
3. **Support classes:**
   - `app/Support/QueryString.php`
   - `app/Support/Money.php`
   - `app/Support/Seo/JsonLd.php`
   - `app/Support/Seo/SeoData.php`
4. **Services:**
   - `app/Services/Offers/{OfferRanking,OfferResolver,ResolvedLine,ClickResolution}.php`
   - `app/Services/Links/{ClickContext,UtmSanitizer,BuyUrlBuilder}.php`
   - `app/Services/Clicks/{ClickLogger,RequestGeo,DeviceDetector}.php`
   - `app/Services/{PageCache,ImageVariants}.php`

   Write the unit tests for BuyUrlBuilder, QueryString and the resolver now.
5. **`/go/` routes, robots and sitemap:**
   - `app/Http/Controllers/{GoController,RobotsController,SitemapController}.php`
   - `app/Http/Middleware/CachePublicPage.php`
   - Then the AC-2, 3, 4, 5 and 9 server tests.
6. **Seeders and data files.** After this, the console commands can run on real data.
7. **Presenters:** `app/View/Presenters/{BuyLinkPresenter,RecipePresenter,ProductPresenter,ArticlePresenter}.php`. Add a view composer in `AppServiceProvider` for `$nav` and `$site`.
8. **Public controllers:** `HomeController`, `RecipeController`, `SpiritController`, `OccasionController`, `IngredientController`, `MocktailController`, `ArticleController`, `PageController`, `SearchController`.
9. **Views:**
   - `layouts/app`
   - `partials/{seo,jsonld,analytics,age-gate,consent,header,footer,affiliate-note}`
   - `components/{buy-chip,buy-all,sticky-buy-bar,recipe-card,product-card,breadcrumbs}`
   - `home`, `recipes/{index,show}`, `spirits/show`, `occasions/show`, `ingredients/show`, `mocktails/index`, `articles/{index,show}`, `pages/show`, `search/index`, `errors/404`
   - JS in `resources/js/{app,analytics,consent,age-gate,recipe}.js`
   - Replace `welcome.blade.php`.

   Then the AC-1, 6, 7 and 8 tests and `NoEmojiTest`.
10. **Filament.**
    - `User` implements FilamentUser; panel changes.
    - Resources: Recipes, Ingredients (plus ProductsRelationManager), Products (plus OffersRelationManager), Retailers, Offers, Spirits, Occasions, Articles, Clicks, ClickMonthly.
    - `app/Filament/Imports/OfferImporter.php`.
    - Widgets: ClickStatsOverview, ClicksChart, TopRecipesTable.
    - Share forms: `IngredientForm::fields()` and `ProductForm::fields()` are static arrays reused in `createOptionForm`.
    - Then the AC-10 tests.
11. **Console commands and schedule:** `clicks:rollup`, `offers:check`, `grabdrinks:audit-chips`, `grabdrinks:check-utm`, `page-cache:clear`.
12. **Deploy prep.**
    - A GitHub Actions workflow that runs tests, then deploys over SSH: `composer install --no-dev`, `migrate --force`, `npm ci && npm run build` (or build in CI and rsync `public/build`), `storage:link`, `config:cache`, `route:cache`, `view:cache`, `page-cache:clear`.
    - Set `.env` for MySQL 8 and `CACHE_STORE=file`.
    - Hostinger cron as in section 6.

**Manual-only Gate 2 items:**
- AC-2: retailer redirect survival, and the retailer's GA4 Realtime.
- AC-3: a real Shopify cart on desktop and mobile.
- AC-4: GA4 DebugView.
- AC-6: Rich Results Test.
- AC-7: PageSpeed Insights.
- AC-8: fresh-browser check.
- AC-10: a non-developer walkthrough.

Real hero photos, at least 1200 px, are required before running AC-6 and AC-7 for real.

### Critical Files for Implementation
- /home/user/grabdrinks/docs/BUILD_PLAN.md
- /home/user/grabdrinks/app/Providers/Filament/AdminPanelProvider.php
- /home/user/grabdrinks/bootstrap/app.php
- /home/user/grabdrinks/routes/web.php
- /home/user/grabdrinks/app/Models/User.php
