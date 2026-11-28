# grabdrinks.com — Website Build Plan

Nov 28, 2026 · @GoDrinks Bali Indonesia

## Summary

Build grabdrinks.com as a recipe-first drinks site where every ingredient has a Buy button that sends the visitor to a retailer with UTM tags. Recommended build: Laravel + Filament admin + MySQL on Hostinger, with one `/go/` redirect route that adds the UTM tags, logs the click and forwards to the retailer. Target: MVP live in about 8 weeks with 50 recipes.

The core rule: buy links live in one place (an Offer record per product per retailer), never typed into recipes. Change a retailer URL or UTM rule once and every recipe updates.

**Working assumptions (confirm in Open questions):**

- Audience: Bali/Indonesia residents and tourists, English first, Bahasa Indonesia later.
- Content: cocktails plus mocktails; alcohol is the main buy driver.
- Retailers: Go Drinks as the primary store (Shopify), plus 2–4 other shops or marketplaces.
- Revenue: sales sent to your own store, plus affiliate commission where a retailer offers it.

## Sitemap and page types

Nine page types cover launch; recipe and ingredient pages carry the Buy buttons.

| Page type | URL pattern | Purpose | Buy CTAs |
| --- | --- | --- | --- |
| Recipe | `/recipes/{slug}` | Ingredients, steps, photo, tips, variations | Per ingredient + "Buy all ingredients" + sticky mobile bar |
| Spirit hub | `/cocktails/{spirit}` (gin, vodka, rum, tequila, whisky, arak, wine, beer) | Recipe list by base spirit, SEO hub | Featured bottle card |
| Occasion hub | `/occasions/{slug}` (sunset, villa party, brunch, date night) | Recipe list by moment | Party bundle card |
| Ingredient / product | `/ingredients/{slug}` | "What can I make with Gordon's Gin?" + where to buy | All retailers for that product, price-ranked |
| Mocktails | `/mocktails` | Non-alcoholic recipes | Mixers, syrups, tools |
| Bar basics | `/bar/{slug}` | Glassware, tools, techniques | Tools and glassware |
| Guides / blog | `/guides/{slug}` | Long-form SEO content ("10 easy Bali sunset cocktails") | Inline product cards |
| Search | `/search` | Filter by spirit, ingredient I have, time, difficulty | — |
| Trust pages | `/about`, `/disclosure`, `/privacy`, `/responsible-drinking` | Legal + E-E-A-T | — |

Site-wide: age gate on first visit, header search, footer affiliate disclosure.

**Recipe page layout (top to bottom):** hero photo, title, 1-line description, time/difficulty/servings, ingredient list with a Buy chip beside each buyable item, "Buy all ingredients" button, steps, garnish and tips, variations, related recipes, FAQ. On mobile a sticky bottom bar shows "Get the ingredients" once the ingredient list scrolls out of view.

## Recipe content model

Five linked content types keep recipes and buy links separate: a recipe points to ingredients, an ingredient to products, and each product has one Offer per retailer.

`Recipe → Ingredient (generic) → Product (specific bottle) → Offer (product × retailer URL) ← Retailer (UTM rules)`

| Type | Example | Key fields |
| --- | --- | --- |
| Recipe | Negroni | title, slug, hero image, description, base spirit, occasions, difficulty, prep time (min), servings, glass, ingredient lines (ingredient ref, amount, unit, optional?, preferred product ref), steps, garnish, tips, variations, related recipes, FAQ, SEO title/description, status |
| Ingredient | London dry gin, fresh lime, simple syrup | name, slug, type (spirit / liqueur / mixer / fresh / syrup / tool / glass), buyable? (fresh lime = no), default product ref, substitutes |
| Product | Gordon's London Dry Gin 750ml | name, brand, size (ml), image, ingredient ref, ABV %, alcohol? (for compliance filtering) |
| Retailer | Go Drinks, a marketplace store | name, logo, base domain, link type (direct / affiliate), UTM defaults + overrides, affiliate param, cart permalink supported?, priority, country, active? |
| Offer | Gordon's 750ml @ Go Drinks | product ref, retailer ref, clean URL (no UTM), Shopify variant ID (for cart links), price (IDR), in stock?, last checked date, priority |

**Rules**

- Store retailer URLs clean. UTM tags are added at click time, never saved in content.
- A recipe line shows the preferred product's top-priority in-stock Offer; other retailers appear under "More stores".
- No Offer for a product = no Buy chip (never a dead button).
- Editors manage Offers in one CMS list with a "broken / out of stock" filter.

## Buy CTA and UTM system

Every Buy button points to `grabdrinks.com/go/{offer-id}`, never straight to the retailer. The `/go/` route builds the tagged URL, logs the click and sends a 302 redirect.

&#91;embedded content: Buy click flow · 6 steps, 1 fallback\]

A missing or out-of-stock Offer never shows a dead link: the route falls back to the next retailer, then the ingredient page.

**Button link (on the page):**

`/go/gordons-750-godrinks?r=negroni&p=ingredient_list`

- `r` = recipe or page slug, `p` = placement on the page.

**Final URL (what the retailer receives):**

`https://{retailer-domain}/products/gordons-gin-750ml?utm_source=grabdrinks&utm_medium=recipe_cta&utm_campaign=negroni&utm_content=ingredient_list&utm_term=gordons-gin-750ml`

### UTM naming convention

| Parameter | Value | Example |
| --- | --- | --- |
| utm\_source | Always `grabdrinks` (per-retailer override allowed if a partner asks for its own name) | grabdrinks |
| utm\_medium | Type of link | recipe\_cta, buy\_all, guide\_card, ingredient\_page, newsletter |
| utm\_campaign | Recipe, hub or guide slug the click came from | negroni, cocktails-gin, bali-sunset-cocktails |
| utm\_content | Placement on the page | ingredient\_list, sticky\_bar, buy\_all\_button, more\_stores, product\_card |
| utm\_term | Product slug | gordons-gin-750ml |

Format rules: lowercase, hyphens inside values, underscores only in the fixed medium/content lists, no spaces or brand capitals. Keep the allowed values in one config file so nobody invents new ones.

### Retailer link types

| Link type | How the URL is built | Use for |
| --- | --- | --- |
| Direct | Clean URL + UTM tags | Go Drinks and any store you control or partner with directly |
| Affiliate | Retailer's affiliate link + its sub-ID set to `{recipe}-{placement}`; UTM added only if the network keeps them | Marketplaces and networks that pay commission |
| Cart permalink | Shopify `/cart/{variantId}:{qty},{variantId}:{qty}` + UTM tags | "Buy all ingredients" to Go Drinks in one click |

### Redirect route rules

1. Look up the Offer; if missing or out of stock, send to the product's next Offer, else to the ingredient page.
2. Merge UTM: retailer defaults, then click values; never duplicate a parameter already on the URL.
3. Log the click (offer, retailer, recipe, placement, country, device, timestamp); skip known bots.
4. Return 302 (not 301) so links can change later.
5. Mark Buy links `rel="sponsored nofollow noopener"`, open in a new tab, and block `/go/` in robots.txt.

Test before launch: confirm each retailer keeps UTM tags after its own redirects (some marketplaces and app deep links strip them), and that Go Drinks' Shopify cart permalink keeps them through to checkout.

## Tech stack

Recommended: Laravel + Filament admin + MySQL on Hostinger Cloud Startup (or Business to start). PHP and MySQL are Hostinger's native stack, Filament gives editors a CMS for the five content types, and `/go/` is a normal Laravel route that writes clicks to MySQL. Business and Cloud plans also run Node.js apps, so Next.js stays possible ([Hostinger Node.js plans](https://www.hostinger.com/support/how-to-deploy-a-nodejs-website-in-hostinger/)).

| Layer | Recommended | Why |
| --- | --- | --- |
| Hosting | Hostinger Cloud Startup; Business plan is enough for launch | SSH, Git, Composer, cron, free SSL; Cloud adds CDN and more CPU |
| Backend | Laravel (latest), PHP 8.3+ | Routing, cache, queues; same skills as the WYN site |
| Admin / CMS | Filament | One panel for Recipes, Ingredients, Products, Retailers, Offers; CSV import for Offers |
| Database | MySQL 8 on Hostinger | Tables: `recipes`, `recipe_ingredients`, `ingredients`, `products`, `retailers`, `offers`, `clicks` |
| Frontend | Blade + Tailwind + Alpine.js, server-rendered | Fast HTML for SEO; no separate JS app to host |
| Caching | Full-page cache on recipe and hub pages, cleared when an editor saves | Low CPU on shared hosting; `/go/` is never cached |
| Click log | `clicks` table in MySQL, indexed on date, retailer and recipe; monthly rollup table | Own data for per-recipe and per-retailer reports |
| Search | MySQL FULLTEXT + ingredient filters; Meilisearch later if needed | No extra service at launch |
| Images | Upload in Filament, auto-convert to WebP in 3 sizes | Fast pages on mobile |
| Deploy | GitHub Actions → Hostinger over SSH | Repeatable deploys, no FTP |
| Analytics | GA4 + Google Search Console | Events, key events, SEO data |
| Email | Klaviyo signup form ("weekly cocktail") | Reuse the Go Drinks Klaviyo account if you have one |

**Alternatives**

| Option | Best if | Trade-off |
| --- | --- | --- |
| Next.js on Hostinger Node.js web apps + MySQL (Prisma) | Your developer prefers React / JavaScript | Runs on Business and Cloud plans; you build the admin panel yourself or add a headless CMS |
| WordPress + WP Recipe Maker + ThirstyAffiliates (MySQL) | No developer; you want to launch in 2–3 weeks | Plugins handle schema and `/go/` links, but per-placement UTM and "Buy all" cart links need custom work; slower pages |
| Hostinger VPS | Traffic outgrows the Cloud plan | Full control, but you manage the server and updates |

## Analytics and attribution

Track the full chain: recipe view → Buy click on grabdrinks → session with `utm_source=grabdrinks` at the retailer → order. The first two live in grabdrinks' GA4 and click log; the last two in each retailer's analytics.

**GA4 events on grabdrinks.com**

| Event | Fires when | Parameters |
| --- | --- | --- |
| `buy_click` (key event) | Any Buy chip or card is clicked | retailer, product, ingredient, recipe, placement, price\_idr, link\_type |
| `buy_all_click` (key event) | "Buy all ingredients" is clicked | retailer, recipe, item\_count |
| `recipe_view` | Recipe page loads | recipe, base\_spirit, occasion |
| `recipe_engage` | Copy, print, share or servings change | recipe, action |
| `search` | Search or ingredient filter used | query, filters |
| `newsletter_signup` | Email form submitted | placement |

**Retailer side**

- Go Drinks (Shopify + GA4): filter Sessions and Orders by `utm_source = grabdrinks`; break down by `utm_campaign` to see revenue per recipe.
- Use a separate GA4 property for grabdrinks.com, not cross-domain tracking, so the UTM tags stay the source of truth at the retailer.
- Partner retailers: ask for a monthly export of sessions and orders by `utm_source = grabdrinks`, or use the affiliate network dashboard.

**Monthly report (one sheet):** recipe views, Buy clicks, click-through rate (clicks ÷ views), clicks by retailer, retailer orders and revenue by recipe, top 10 recipes by revenue, broken or out-of-stock Offers.

## SEO and content plan

Launch with 50 recipes in clusters, each with original photos and Recipe schema, then add 8–10 a month. Recipe rich results and ingredient "where to buy" pages are the two main traffic sources.

**Launch content (50 recipes)**

| Cluster | Count | Examples |
| --- | --- | --- |
| Classics | 15 | Negroni, Mojito, Margarita, Old Fashioned, Espresso Martini, Aperol Spritz |
| Gin / vodka / rum highballs | 10 | Gin & tonic variations, Moscow Mule, Dark 'n' Stormy |
| Bali and tropical | 10 | Arak-based cocktails (licensed arak only), passionfruit and coconut drinks, sunset spritzes |
| Party batches | 5 | Sangria, punch bowls, box-wine spritz for villa groups |
| Mocktails | 10 | Virgin mojito, ginger-lime fizz, iced tea coolers |

**On-page standards for every recipe**

- JSON-LD `Recipe` schema (name, image, prep time, ingredients, steps, yield) + `BreadcrumbList` + `FAQPage` where an FAQ exists.
- Unique hero photo at 1200 px or wider; alt text with the drink name.
- Title pattern: `{Drink} Recipe – {hook} | GrabDrinks` (e.g. "Negroni Recipe – 3 Ingredients, 2 Minutes").
- Intro answers the search in 2 sentences, then the recipe card (no long story before the recipe).
- Links: up to its spirit hub, across to 3 related recipes, out to the ingredient page.

**Growth content (month 3+):** "what can I make with" ingredient pages, occasion guides that tie into Go Drinks' Bali area pages, seasonal posts (Christmas, New Year, Nyepi-eve parties), Bahasa Indonesia versions with hreflang once English pages rank.

## Compliance

Plan growth on SEO, organic social and email, not paid alcohol ads: Google allows only 0% ABV alcohol ads in Indonesia and Microsoft bans ads for online alcohol sales there. Get a local legal check before launch; this section is not legal advice.

| Area | Rule / risk | What the site does |
| --- | --- | --- |
| Legal age | Indonesia's minimum age for buying alcohol is 21 ([WHO country profile](https://cdn.who.int/media/docs/default-source/country-profiles/substances-abuse/idn.pdf)) | Age gate (21+) on first visit, remembered for 30 days; footer "Drink responsibly, 21+" |
| Online alcohol sales | Rules are unclear: a BPOM regulation (No. 8/2020, Art. 29) and a 2016 ministry circular conflict on online sales ([CIPS policy paper](https://www.cips-indonesia.org/publications/policy-reforms-for-safe-online-access-to-alcoholic-beverages-in-indonesia)) | grabdrinks sells nothing itself; it links only to licensed retailers, who handle age checks at checkout and delivery |
| Google Ads | Indonesia: 0% ABV only ([Alcohol sale policy](https://support.google.com/adspolicy/answer/16428720)); policy revised 30 Sep 2026 ([update](https://support.google.com/adspolicy/answer/17452318)), recheck before any campaign | Paid search only for mocktail / 0% pages; alcohol recipes rely on SEO |
| Microsoft Ads | Ads promoting online alcohol sale not allowed in Indonesia, branding included ([policy](https://about.ads.microsoft.com/en-ca/policies/restricted-categories/alcohol)) | No Bing ads for alcohol pages |
| Meta Ads | Alcohol ads are restricted by country and age ([Meta alcohol policy](https://transparency.meta.com/id-id/policies/ad-standards/restricted-goods-services/alcohol/)) | Check Indonesia's status before boosting; use mocktail creative if in doubt |
| Affiliate disclosure | Readers and Google expect paid links to be labelled | One-line note above each ingredient list ("We may earn from links") + `/disclosure` page + `rel="sponsored"` |
| Privacy | Indonesia's Personal Data Protection Law applies to analytics and email data | Cookie consent banner before GA4/Meta pixel fire; privacy page; email double opt-in |
| Content tone | Responsible-drinking standards | No content aimed at under-21s, no "drink more" messaging; licensed arak brands only |

## Roadmap and launch checklist

MVP goes live at the end of week 8 if both gates pass; recipe writing runs in parallel with the build so content is ready on launch day.

&#91;embedded content: grabdrinks.com roadmap · 4 phases, 2 gates (not to scale)\]

Each gate is a stop: no build before Gate 1, no public launch before Gate 2.

### Acceptance criteria (Gate 2)

- [ ] AC-1: Every buyable ingredient on all 50 recipes shows a Buy chip that opens the retailer in a new tab — verified by a crawl of all recipe pages listing chips with no Offer.
- [ ] AC-2: Each retailer's landing URL keeps all 5 UTM tags after its own redirects — verified by one test click per retailer, checked in the browser address bar and the retailer's GA4 Realtime.
- [ ] AC-3: "Buy all ingredients" opens a Go Drinks cart with the right items and quantities — verified on 5 recipes, desktop and mobile.
- [ ] AC-4: Every click writes one row to `clicks` and fires one GA4 `buy_click` — verified by 20 test clicks matched in MySQL and GA4 DebugView.
- [ ] AC-5: An out-of-stock Offer falls back to the next retailer, then the ingredient page — verified by switching one Offer off in Filament.
- [ ] AC-6: Recipe pages pass Google's Rich Results Test for Recipe schema — verified on 10 recipes.
- [ ] AC-7: Mobile recipe pages score 90+ for Performance in PageSpeed Insights — verified on 5 recipes.
- [ ] AC-8: Age gate, affiliate note, `/disclosure`, `/privacy` and cookie consent are live; GA4 does not fire before consent — verified by a fresh-browser check.
- [ ] AC-9: `/go/` is blocked in robots.txt and Buy links carry `rel="sponsored nofollow noopener"` — verified by viewing robots.txt and page source.
- [ ] AC-10: Editors can add a recipe with ingredients, products and Offers in Filament without a developer — verified by a non-developer adding one recipe end to end.

## Open questions

- [ ] Which retailers at launch besides Go Drinks? Do any pay affiliate commission, and do they keep UTM tags?
- [ ] Is Go Drinks the default store on every recipe, or should the cheapest in-stock retailer win?
- [ ] Should utm\_source be `grabdrinks` for every retailer, or does any retailer want its own value?
- [ ] English only at launch, or English + Bahasa Indonesia?
- [ ] Who writes recipes and shoots photos (in-house, bartender partner, freelancer)? Photo budget per recipe?
- [ ] Build team: in-house developer, agency, or no developer (pushes toward the WordPress option)?
- [ ] Brand: logo, colours and tone ready, or part of the design phase?
- [ ] Legal check on alcohol content and links in Indonesia: who does it, and by when?
