# grabdrinks.com Design System

Version 1.0 · 28 Nov 2026 · Owner: UI design · Applies to: Blade + Tailwind 4 + Alpine.js front end

Mockups in this folder (open them in a browser; they are fully static):

| File | What it shows |
| --- | --- |
| `home.html` | Hero with ingredient search, featured recipes, 8 spirit hub tiles, 4 occasion tiles, mocktail strip, "What can I make with" bottles, newsletter, footer |
| `recipe.html` | Negroni, built in the plan's exact order: hero photo, title, description, time / level / servings, ingredient list with Buy chips and More stores, Buy all, steps, garnish and tips, variations, related, FAQ, sticky mobile bar, age gate, cookie banner |
| `hub.html` | Gin spirit hub: intro, featured bottle card, quick filters, sidebar or bottom-sheet filters, recipe grid, Gin 101, other spirits |
| `ingredient.html` | "What can I make with Gordon's London Dry Gin?": product block, size switch, where-to-buy table ranked by price, recipes using it, goes-well-with products, swaps, FAQ |
| `_src/` | Source for the mockups: `partials/` (header, footer, overlays, newsletter, SVG sprite, `<head>` with tokens), `pages/`, and `build.py` which assembles them. Edit `_src`, then run `python3 docs/design/_src/build.py`. |

The partials map one to one to Blade components (see section 7).

---

## 1. Brand direction: "Golden hour, printed"

grabdrinks should feel like a well-printed drinks magazine left open on a villa table at 6 pm. Warm rice-paper backgrounds, a big expressive serif, sunset colour used with restraint, and real editorial devices: issue numbers ("No. 014"), small-caps kickers, italic accents in headlines, roman-numeral sections, hairline rules. It must never look like a SaaS landing page, so:

- **No** blue primary buttons, grey-on-white cards, gradient blobs behind feature grids, emoji, stock icon packs or "Get started" language.
- **Yes** to serif display type with italic emphasis (`Mix something *golden* tonight.`), warm brown-black ink instead of pure black, cream paper instead of white, generous whitespace, and photography (placeholders for now) as the star.
- **One motif:** the sun setting on the sea. It is in the logo mark, the photo placeholders (sun disc half-sunk behind a horizon), and the newsletter band. Use it, do not overuse it.
- **Voice:** short, confident, local. "Three bottles, two minutes." "Never drink and ride." Mention Bali specifics (heat, ice, jeruk, markisa, villas, Canggu) where they help. No "drink more" messaging, nothing aimed at under-21s.
- **No emoji anywhere**, in UI or copy. Icons are the inline SVG set in `_src/partials/sprite.html` (24 px grid, 1.75 stroke, round caps). Typography does the rest.

---

## 2. Colour tokens

All colours are tokens in the `@theme` block (section 9) and are used as Tailwind utilities, e.g. `bg-paper`, `text-ink-soft`, `bg-sunset-600`. Contrast ratios are WCAG 2.x against the background named.

### Neutrals

| Token | Hex | Use | Contrast notes |
| --- | --- | --- | --- |
| `paper` | `#FBF6EE` | Page background (body) | Ink on paper 16.6:1 |
| `sand-50` | `#FDFAF5` | Cards on paper, inputs, ingredient card | |
| `sand-100` | `#F5EBDD` | Section bands, hover fills | `ink-soft` on it 6.8:1 |
| `sand-200` | `#EADBC4` | Neutral tags ("Garnish", "Partner store") | `ink-soft` on it 5.9:1 |
| `sand-300` | `#D9C4A5` | Breadcrumb chevrons, dashed borders (decorative only) | Not for text |
| `line` | `#E2D3BE` | Hairlines, card borders, dividers | Decorative (non-text) |
| `ink` | `#1E1612` | Body text, headings, dark buttons | 16.6:1 on paper |
| `ink-soft` | `#5E4D44` | Secondary text, meta, captions | 7.5:1 on paper (AA small text) |
| `lava-800` | `#3A2820` | Hover for dark buttons | |
| `lava-900` | `#2A1C17` | Footer, dark cards, overlays (`/80`) | Paper on it 15.3:1 |
| `on-dark-soft` | `#C9B8AA` | Secondary text on lava / lagoon-900 | 8.6:1 on lava-900, 7.2:1 on lagoon-900 |

### Brand

| Token | Hex | Use | Contrast notes |
| --- | --- | --- | --- |
| `sunset-50` | `#FCEDE4` | Garnish card, quiet chip hover; eyebrow text on sunset-600 | 4.9:1 as text on sunset-600 |
| `sunset-500` | `#DD5B2E` | Decorative only (illustration, gradients) | Not for text |
| `sunset-600` | `#B8431F` | **Primary CTA**: Buy chips, Buy all, primary buttons, italic headline accents | White on it 5.4:1; as text on paper 5.1:1 |
| `sunset-700` | `#9A3415` | CTA hover, eyebrows and inline links on paper | White on it 7.3:1; on paper 7.0:1 |
| `mango-300` | `#F7C873` | Eyebrows and links on dark (lava, lagoon-900) | 10.5:1 on lava-900; **3.5:1 on sunset-600, never use there** |
| `mango-400` | `#F2A93B` | Accents on dark, focus ring on dark, badges with ink text | Ink on it 8.9:1 |
| `hibiscus-400` | `#E35D7E` | Decorative only | |
| `hibiscus-600` | `#B42A55` | Optional accent text (seasonal / guides) | 5.7:1 on paper |
| `lagoon-100` | `#DCEDEA` | Gin hub band, mocktail tints | `lagoon-700` on it 7.7:1 |
| `lagoon-500` | `#2A8A86` | Decorative only | |
| `lagoon-700` | `#0E4F55` | Mocktail / 0% ABV accent, gin hub accent, **focus ring on light** | 8.6:1 on paper; white on it 9.3:1 |
| `lagoon-900` | `#0A3236` | Mocktail strip background | |

### Status

| Token | Hex | Use |
| --- | --- | --- |
| `success-700` / `success-100` | `#2F6B3A` / `#E1EEDD` | "In stock", "Lowest price", "Best price" (5.9:1 on paper), clicked Buy chip |
| `warning-700` / `warning-100` | `#8A5A00` / `#F8EACB` | "Low stock" (5.5:1 on paper) |
| `focus` | `#0E4F55` | Global `:focus-visible` outline (3 px, 2 px offset). Inside `.on-dark` it switches to `mango-400` |

**Rules:** sunset-600 is reserved for actions that make money or move the user forward (Buy, Buy all, Find drinks). Never put sunset-600 text on sand-100 for body copy (4.6:1, fine for 18 px+ only). White text on photos always sits on the `from-lava-900/85` bottom gradient.

### Spirit accent map (hub bands and tiles)

| Spirit | Tile background | Bottle liquid / cap |
| --- | --- | --- |
| Gin | `#DCEDEA` (lagoon-100) | `#BFE0DA` / `#0E4F55` |
| Vodka | `#E7E8EF` | `#F4F6FA` / `#3A3F6B` |
| Rum | `#F6E1C7` | `#C27A35` / `#7A3A12` |
| Tequila | `#F4EBC4` | `#EBD27A` / `#6B5A12` |
| Whisky | `#F1D6BC` | `#B4652A` / `#4A2410` |
| Arak | `#FCE0D3` | `#F7F2E6` / `#B8431F` |
| Wine | `#F3D7DD` | wine glass, `#8E2440` |
| Beer | `#F7E7B8` | pint glass, `#E7A93A` |

Store these on the spirit record (`accent_bg`, `accent_liquid`, `accent_cap`) and output them as inline CSS custom properties; text on tiles is always `ink` / `ink-soft` (all pass AA on these light backgrounds).

---

## 3. Typography

Google Fonts, two variable families, one request, `display=swap`:

```html
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,400..700;1,9..144,400..600&family=Manrope:wght@400..700&display=swap">
```

- **Display: Fraunces** (variable serif, optical size axis 9 to 144, weights 400 to 700, italic 400 to 600). Headings use 500 to 600; italics (`<em class="font-normal">`) carry the editorial accent. `font-optical-sizing: auto` is on, so big headlines get the high-contrast cut automatically.
- **Text / UI: Manrope** (variable sans, 400 to 700). Body 400, UI labels 600, buttons and chips 700.
- Production: self-host both as WOFF2 subsets (Latin) and `<link rel="preload">` the Fraunces upright file only. Fallbacks are in the tokens.

| Token / utility | Size | Line height | Tracking | Family / weight | Use |
| --- | --- | --- | --- | --- | --- |
| `text-display-xl` | clamp(2.75rem → 5.25rem) | 1.0 | -0.025em | Fraunces 500 | Home hero only |
| `text-display-lg` | clamp(2.375rem → 4rem) | 1.04 | -0.02em | Fraunces 500 | Page H1 (recipe, hub, ingredient) |
| `text-display-md` | clamp(1.75rem → 2.5rem) | 1.1 | -0.015em | Fraunces 500 | Section H2 |
| `text-display-sm` | 1.5rem | 1.2 | -0.01em | Fraunces 500 to 600 | Card H2, modal titles |
| `text-title` | 1.25rem | 1.25 | 0 | Fraunces 600 | Recipe card titles, step titles |
| `text-body-lg` | 1.125rem | 1.6 | 0 | Manrope 400 | Lead paragraph under H1 |
| base (`text-base`) | 1rem | 1.6 | 0 | Manrope 400 | Body |
| `text-sm` | 0.875rem | 1.43 | 0 | Manrope 400 to 600 | Meta, product sub-lines |
| `text-xs` | 0.75rem | 1.33 | 0 | Manrope 400 to 700 | Legal, affiliate note, timestamps |
| `.eyebrow` | 0.75rem | 1.2 | 0.14em, uppercase | Manrope 700 | Kickers above headings |

Headings use `text-wrap: balance`, paragraphs `text-wrap: pretty`. Amounts and prices use `tabular-nums`. Step numbers are Fraunces italic 2.75rem in sunset-600.

---

## 4. Spacing, layout, radii, shadows

- **Spacing:** Tailwind 4 default scale (`--spacing: 0.25rem`). Rhythm: 16 px mobile gutter (`px-4`), 24 px from `md` (`px-6`). Section spacing `py-12 md:py-20` (bands) or `mt-16 md:mt-24` (stacked sections). Card padding 16 to 28 px.
- **Containers:** `max-w-page` (76rem / 1216 px) for everything; `max-w-prose` (42rem) for long-form guide text.
- **Breakpoints:** Tailwind defaults. Mobile-first; two-column recipe and hub layouts start at `lg` (1024 px); grids go 2 → 3 cols at `md`.
- **Radii:** `rounded-sm` 0.5rem (thumbnails, inner panels) · `rounded-card` 1.25rem (cards, tables, banners) · `rounded-photo` 1.5rem (photos, big bands) · `rounded-chip` 999px (buttons, chips, inputs).
- **Shadows (warm brown, never grey):** `shadow-card` resting cards and hover, `shadow-lift` modals, cover image, featured bottle, `shadow-bar` sticky bottom bar.
- **Tap targets:** every link and control is at least 44 × 44 px (`min-h-11`, `.icon-btn`, `.btn`, `.buy-chip`, `.filter-chip`). The Playwright check in the build pass found no exceptions.
- **Motion:** 150 to 300 ms with `--ease-soft`; card image scale 1.03 on hover; drawer and sticky bar slide in. Everything is disabled under `prefers-reduced-motion`.

---

## 5. Photography and the photo slot

Every image lives in a fixed-ratio slot so swapping placeholder for photo causes zero layout shift.

```html
<div class="ph aspect-[4/5] rounded-photo" data-photo-slot
     style="--ph-sky:#F4B26A;--ph-sky2:#C2452D;--ph-sea:#4A1F1A;--ph-sea2:#2A1210;--liquid:#B3261E;--garnish:#F2A93B">
  <svg class="ph-glass" viewBox="0 0 120 160" aria-hidden="true"><use href="#g-rocks"/></svg>
  <img class="ph-img" src="/media/recipes/negroni-800.webp"
       srcset="/media/recipes/negroni-480.webp 480w, /media/recipes/negroni-800.webp 800w, /media/recipes/negroni-1200.webp 1200w"
       sizes="(min-width: 768px) 33vw, 50vw" width="800" height="1000" alt="Negroni" loading="lazy" decoding="async">
</div>
```

- The `.ph` placeholder is pure CSS: a sky gradient, a sun disc half-sunk at the 64% horizon, a striped "sea / bar top" band, and a glass silhouette (`g-rocks`, `g-coupe`, `g-highball`, `g-martini`, `g-wine`, `g-pint`, `g-bottle`) filled with the drink's colour. When `<img class="ph-img">` is present it covers everything (`z-index: 3`, `object-fit: cover`). Keep the placeholder underneath as the loading state.
- Store per recipe: `photo_palette` (6 hex values: sky, sky2, sea, sea2, liquid, garnish) and `glass` (enum). These already exist conceptually as "glass" in the content model.
- Ratios: recipe cards 4:5 · recipe hero 4:3 mobile, 5:4 desktop · occasion tiles 16:11 / 4:5 · product shots 4:5 (transparent bottle on a tinted panel) · variation thumbnails 1:1.
- Recipe hero image: `fetchpriority="high"`, no `loading="lazy"`; everything else lazy. Images come from Filament as WebP in 480 / 800 / 1200 widths, matching the plan.
- Glass position can be tuned per slot with `--glass-x`, `--glass-y`, `--glass-w` (used where text overlays the image).

---

## 6. Iconography

Inline SVG sprite (`_src/partials/sprite.html`), referenced with `<svg class="size-5" aria-hidden="true"><use href="#i-clock"/></svg>`. Icons: search, menu, close, clock, gauge (difficulty), users (servings), glass, minus, plus, bag (buy), external, arrow-right, chevron-down, chevron-right, check, info, mail, leaf (0% ABV), sun (sunset), sliders (filters), print, share, store, truck (delivery), instagram, shield, spoon, plus the `logo-mark`. In Blade, render the sprite once in the layout and expose `<x-icon name="clock" class="size-5" />`. Decorative icons get `aria-hidden="true"`; icon-only buttons get an `aria-label`.

---

## 7. Components

Names are the suggested Blade components. Class names in the mockups match.

### 7.1 Site header `<x-site-header />`
- Sticky, `bg-paper`, hairline bottom border, 64 px mobile / 72 px desktop.
- Logo: `logo-mark` + wordmark "grab*drinks*" (Fraunces 600, "drinks" italic sunset-600).
- Desktop: six nav links (Cocktails, Mocktails, Occasions, Ingredients, Bar basics, Guides), current page gets `aria-current="page"` + sand-100 pill. Inline search field (GET `/search?q=`), 44 px tall pill.
- Mobile: menu button (left) opens a left drawer (`role="dialog"`, Esc closes, overlay click closes); search icon (right) reveals a full-width search field and focuses it.
- Includes the skip link "Skip to content" → `#main`.
- **Never** add `backdrop-filter`, `transform` or `filter` to the header: it would become the containing block for the fixed mobile drawer (this bug was caught in the mockup pass).

### 7.2 Footer `<x-site-footer />`
- `bg-lava-900`, `.on-dark`. Logo + one-line mission + Instagram; three link columns (Explore, By spirit, grabdrinks: About, Affiliate disclosure, Privacy and cookies, Responsible drinking).
- **Affiliate disclosure paragraph** (always present): "How we make money. grabdrinks is reader-supported. Buy buttons send you to licensed retailers such as our partner store Go Drinks, and we may earn a commission or share in the sale. It never changes the price you pay. Prices are checked daily but can change at the store. Read our disclosure."
- **Responsible line**: 21+ roundel + "Drink responsibly, 21+. Never drink and ride." and "We sell nothing ourselves; all purchases are with licensed retailers."

### 7.3 Age gate `<x-age-gate />`
- Full-screen modal over a `lava-900/80` scrim (no blur, for mobile performance). Bottom sheet on mobile, centred card from `sm`.
- Sunset placeholder band, eyebrow "Welcome to grabdrinks", title "Are you 21 or older?", one sentence of why, two equal-size buttons: primary "Yes, I am 21 or older", outline "No, I am under 21".
- "No" swaps to "Come back when you are 21." with a link to `/responsible-drinking` (not to mocktails, so nothing is aimed at under-21s).
- Remembered 30 days in `localStorage` (`gd_age`, `{ok, exp}`). For full-page caching, render the gate in the cached HTML and let Alpine hide it; it never blocks crawlers because content stays in the DOM. Locks page scroll while open, autofocuses "Yes". Production: add `@alpinejs/focus` and `x-trap.noscroll` for a full focus trap.

### 7.4 Cookie consent `<x-cookie-consent />`
- Appears only after the age gate is passed and no choice is stored. Floating card bottom-left (desktop) / bottom full-width with 12 px inset (mobile).
- "A quick word on cookies" + one sentence + "Cookie settings" link; **Reject** and **Accept** are the same size side by side (no dark patterns).
- Stores `gd_consent` = `granted` / `denied`. GA4 and Meta pixel load only after `granted` (Consent Mode `analytics_storage`), as AC-8 requires.
- While the banner is open the recipe sticky bar stays hidden so they never stack.

### 7.5 Recipe card `<x-recipe-card :recipe="$r" variant="default|lg|dark" />`
- 4:5 photo slot (`rounded-photo`, 1.03 scale on hover), eyebrow kicker ("Gin · Classic", sunset-700; mocktails lagoon-700), Fraunces title, two-line clamped description, meta row (clock + minutes, gauge + difficulty).
- Whole card is clickable via a stretched link on the title (`.card-link::after`), so there is one link per card for screen readers.
- Mocktails get a "0% ABV" leaf tag top-left on the photo.
- `lg` variant: larger title, 4:3 → 5:6 photo (featured slot). `dark` variant: for lagoon / lava bands (mango-300 kicker, on-dark-soft text).
- Carries `data-diff`, `data-time`, `data-tags` for filters.

### 7.6 Buy chip `<x-buy-chip :offer="$offer" r="negroni" p="ingredient_list" variant="primary|quiet" />`
The money component. Markup contract:

```html
<a class="buy-chip" href="/go/gordons-750-godrinks?r=negroni&amp;p=ingredient_list"
   target="_blank" rel="sponsored nofollow noopener"
   data-offer="gordons-750-godrinks" data-placement="ingredient_list">
  <svg class="size-4" aria-hidden="true"><use href="#i-bag"/></svg><span>Buy</span>
  <span class="buy-chip__price">Rp 289k</span>
  <span class="sr-only"> Gordon's London Dry Gin 750 ml at Go Drinks, Rp 289.000 (opens retailer in a new tab)</span>
</a>
```

| State | Look |
| --- | --- |
| Default (primary) | sunset-600 pill, white 700 text, bag icon, price in a translucent inner pill, 44 px tall |
| Hover | sunset-700 + `shadow-card` |
| Focus-visible | 3 px lagoon-700 outline, 2 px offset |
| Active | scale 0.97 |
| Clicked (`.is-opened`) | success-700 for 2.5 s so the user sees the tap registered while the store opens in a new tab |
| Quiet (`.buy-chip--quiet`) | outline in sunset-700, no icon, used in More stores rows and secondary rows of the offer table |
| No Offer / out of stock | **No chip at all** (never a dead or disabled button). Fresh items show a neutral sub-line instead, e.g. "Fresh, from any market or Pepito" |

Price format: compact `Rp 289k` in chips, full `Rp 289.000` in tables, lead copy and screen-reader labels (Indonesian thousands separator is a dot).

### 7.7 "More stores" disclosure (inside `<x-ingredient-line>`)
- Text button next to the chip: "+2 stores" with chevron, `aria-expanded` + `aria-controls`.
- Expands an inline list (`rounded-sm`, bordered) of the product's other in-stock Offers: store name, a sub-line (cheapest gets a green "Lowest price ·" prefix, then delivery promise), and a quiet Buy chip with `p=more_stores`.
- Order: the line shows the preferred product's top-priority in-stock Offer (plan rule); More stores lists the rest by price.

### 7.8 Affiliate note `<x-affiliate-note />`
Directly above every ingredient list and every price table, `text-xs ink-soft` with info icon: "We may earn from links on this page. It never changes your price. How it works" (→ `/disclosure`). On price tables: "Ranking is by price only." On hub featured-bottle cards it sits under the card.

### 7.9 Ingredient card, servings stepper, units `<x-ingredient-list>`
- `sand-50` card, `rounded-card`, `shadow-card`. Header: H2 "Ingredients" + ml / oz segmented toggle (`aria-pressed`).
- Servings stepper: minus / output / plus, 44 px round buttons, `aria-label` "Fewer servings" / "More servings", `<output aria-live="polite">`, range 1 to 24, minus disabled at 1. The hero "Serves" stat and amounts in the method steps update too.
- Each line: amount column (Fraunces 600, `tabular-nums`, 3.75rem mobile / 4.75rem desktop) | ingredient name (600) + product and store sub-line + action row (Buy chip, More stores). Amounts are computed client-side from base ml (`data` in Blade): ml × servings, or oz rounded to quarters (¼ ½ ¾).
- Optional / garnish items get a neutral "Garnish" tag.
- Card ends with "You will need: mixing glass, bar spoon..." linking to `/bar/*` pages.

### 7.10 Buy all button `<x-buy-all :recipe="$recipe" retailer="go-drinks" />`
- Full-width, 56 px+, `rounded-card` (not a pill, so it reads as the big action), sunset-600: bag icon · "Buy all ingredients" / sub-line "3 bottles, one cart" · total pill "Rp 999k".
- Link: `/go/cart/negroni-godrinks?r=negroni&p=buy_all_button` (Shopify cart permalink built by the `/go/` route), `data-event="buy_all_click"`, `data-item-count`, same `rel` / `target`.
- Under it, `text-xs`: yield ("Enough for about 25 Negronis"), delivery promise, "Prices checked today, 09:00 WITA".
- Only render when the default retailer has every buyable line in stock; otherwise hide it (per-line chips still work).

### 7.11 Sticky mobile bar `<x-sticky-buy-bar />`
- Below `lg` only. Fixed bottom, `bg-paper`, `shadow-bar`, top hairline, safe-area padding.
- Left: "3 bottles · Go Drinks" + total in Fraunces (the left side is a link back to `#ingredients`). Right: primary button "Get the ingredients" → `/go/cart/negroni-godrinks?r=negroni&p=sticky_bar`.
- Appears once the **whole ingredient card is above the viewport** (bottom < 0), hides again when scrolling back up. Implemented with a rAF-throttled passive scroll listener; an IntersectionObserver alone misses jumps such as anchor links and restored scroll positions (found in testing).
- Hidden while the age gate or cookie banner is open. Add `pb-24` space at page end if any content would be covered (the footer has enough bottom padding as built).

### 7.12 Spirit hub tile `<x-spirit-tile :spirit="$s" />` and occasion tile `<x-occasion-tile />`
- Spirit: square (mobile) / 4:5 (desktop) tile in the spirit's accent colour, name in Fraunces 2xl, "38 recipes", tagline (desktop), bottle or glass silhouette rising from the bottom-right; hover lifts the tile and tilts the bottle −3°. Grid: 2 cols mobile, 4 cols from `sm`.
- Occasion: photo slot with bottom `lava-900/85` gradient, eyebrow count in mango-300, name in Fraunces, optional one-liner. Home uses an asymmetric 12-column grid on desktop (Sunset 7 cols × 2 rows; Villa party; Brunch + Date night).

### 7.13 Featured bottle card (hubs) `<x-featured-bottle :product="$p" r="cocktails-gin" />`
Paper card with `shadow-lift` in the hub hero: bottle image panel (4:5, accent tint), eyebrow "Our house gin", product name, "750 ml · 37.5% ABV · Makes 32 of these recipes", primary Buy chip (`p=featured_bottle`), link "Compare 4 stores, from Rp 279k" → ingredient page. Affiliate note under the card. The same shell with a bundle list becomes the occasion hub "Party bundle card".

### 7.14 Offer table, ranked by price `<x-offer-table :offers="$offers" r="..." p="price_table" />`
- Real `<table>` with `<caption>` (sr-only), `scope` headers: # · Store · Delivery · Stock · Price · Buy.
- Sort: in-stock offers by price ascending; out-of-stock last, with "–" rank, muted text and **no link**.
- Row 1: sunset rank roundel, "Best price" success tag, white row background, primary chip. Others: outline roundel, quiet chip. Partner store (Go Drinks) gets a neutral "Partner store" tag so the relationship is transparent.
- Stock: "In stock" (success-700 + check), "Low stock" (warning-700 + info).
- Below `md` each row becomes a 3-column grid card (rank | store, delivery, stock | price) with the chip full-width underneath; header row becomes sr-only. All done with `max-md:` utilities, no duplicate markup.
- Size switch (750 ml / 1 litre segmented control) swaps `<tbody>` sets.
- Footnote: tax-inclusive prices, out-of-stock never linked, fallback behaviour.

### 7.15 Breadcrumbs `<x-breadcrumbs :items="$items" />`
`<nav aria-label="Breadcrumb"><ol>`; links are 44 px tall, chevron separators are decorative SVGs, last item is `<span aria-current="page">`. Pair with `BreadcrumbList` JSON-LD (example in `recipe.html`).

### 7.16 FAQ accordion `<x-faq :items="$faq" />`
Native `<details>/<summary>` (accessible, works without JS, cache-friendly). Question in Fraunces xl, plus icon in a 36 px ring rotates 45° when open, 56 px minimum row height. First item open on recipe pages. Pair with `FAQPage` JSON-LD.

### 7.17 Search filters `<x-search-filters :facets="$facets" />`
- One markup block that is a left sidebar from `lg` (15rem) and a bottom sheet below `lg` (`role="dialog"`, Esc / overlay close, sticky footer with "Clear" and "Show N recipes").
- Groups as `<fieldset>/<legend>`: Difficulty (checkboxes with counts), Time (radio: Any, Under 5, Under 10), Occasion, Style. Inputs 20 px with `accent-sunset-600`, rows 44 px.
- Mobile quick chips row (horizontal scroll): Filters button with active count badge + Easy, Under 5 min, Sunset, Highball, Villa party (`aria-pressed`).
- Active filters show as removable ink pills + "Clear all"; live result count (`aria-live`). Sort select on desktop.
- The mockup filters client-side; production should submit as query strings (`/cocktails/gin?diff=easy&time=5`) so filtered pages are cacheable, and use `rel="nofollow"` / canonical to the unfiltered hub.

### 7.18 Newsletter `<x-newsletter placement="footer_band" />`
sunset-600 band in a `rounded-photo` container with a soft mango sun disc (15% opacity, keeps white text at 4.85:1). Eyebrow "The Friday Pour" (sunset-50), Fraunces headline with italic accent, one-line promise, email field + ink "Subscribe" button, legal line: 21+ confirmation, double opt-in, privacy link. Success state replaces the form with a `role="status"` message. Fires `newsletter_signup` with the placement.

### 7.19 Buttons
`.btn` + `.btn-primary` (sunset-600), `.btn-ink` (ink), `.btn-outline` (1.5 px ink border, fills ink on hover), `.btn-lg` (56 px). `.icon-btn` 44 × 44 round. `.filter-chip` 44 px pill, `aria-pressed="true"` turns ink.

---

## 8. Links, placements and analytics hooks

- Every Buy link: `href="/go/{offer-id}?r={page-slug}&p={placement}"`, `target="_blank"`, `rel="sponsored nofollow noopener"`. `/go/` is disallowed in robots.txt (plan rule).
- Buy all and the sticky bar: `/go/cart/{recipe}-{retailer}?r=...&p=...` (assumed route for the Shopify cart permalink; rename freely, keep the `/go/` prefix).
- Placements used in the mockups (map to `utm_content`): `ingredient_list`, `more_stores`, `buy_all_button`, `sticky_bar`, `product_card` from the plan, **plus two new values to add to the allowed-values config: `featured_bottle` (hub featured bottle card) and `price_table` (ingredient page table rows).** If you would rather not extend the list, map both to `product_card`.
- `r` values: recipe slug (`negroni`), hub slug (`cocktails-gin`), ingredient slug (`gordons-london-dry-gin`).
- Every chip carries `data-offer` and `data-placement`; Buy all carries `data-event="buy_all_click"` and `data-item-count`. One delegated click listener (in the mockup `<head>`) is the hook for GA4 `buy_click` / `buy_all_click`, fired only when consent is `granted`.

---

## 9. Tailwind 4 `@theme` block

This is the exact block used by every mockup. Put it in `resources/css/app.css` after `@import "tailwindcss";`.

```css
@theme {
  /* Typography */
  --font-display: "Fraunces", ui-serif, Georgia, "Times New Roman", serif;
  --font-sans: "Manrope", ui-sans-serif, system-ui, -apple-system, "Segoe UI", sans-serif;

  --text-display-xl: clamp(2.75rem, 1.9rem + 4.2vw, 5.25rem);
  --text-display-xl--line-height: 1;
  --text-display-xl--letter-spacing: -0.025em;
  --text-display-lg: clamp(2.375rem, 1.8rem + 2.6vw, 4rem);
  --text-display-lg--line-height: 1.04;
  --text-display-lg--letter-spacing: -0.02em;
  --text-display-md: clamp(1.75rem, 1.45rem + 1.4vw, 2.5rem);
  --text-display-md--line-height: 1.1;
  --text-display-md--letter-spacing: -0.015em;
  --text-display-sm: 1.5rem;
  --text-display-sm--line-height: 1.2;
  --text-display-sm--letter-spacing: -0.01em;
  --text-title: 1.25rem;
  --text-title--line-height: 1.25;
  --text-body-lg: 1.125rem;
  --text-body-lg--line-height: 1.6;
  --text-eyebrow: 0.75rem;
  --text-eyebrow--line-height: 1.2;
  --text-eyebrow--letter-spacing: 0.14em;

  /* Colour: neutrals */
  --color-paper: #FBF6EE;
  --color-sand-50: #FDFAF5;
  --color-sand-100: #F5EBDD;
  --color-sand-200: #EADBC4;
  --color-sand-300: #D9C4A5;
  --color-line: #E2D3BE;
  --color-ink: #1E1612;
  --color-ink-soft: #5E4D44;
  --color-lava-800: #3A2820;
  --color-lava-900: #2A1C17;
  --color-on-dark-soft: #C9B8AA;

  /* Colour: brand */
  --color-sunset-50: #FCEDE4;
  --color-sunset-500: #DD5B2E;
  --color-sunset-600: #B8431F;
  --color-sunset-700: #9A3415;
  --color-mango-300: #F7C873;
  --color-mango-400: #F2A93B;
  --color-hibiscus-400: #E35D7E;
  --color-hibiscus-600: #B42A55;
  --color-lagoon-100: #DCEDEA;
  --color-lagoon-500: #2A8A86;
  --color-lagoon-700: #0E4F55;
  --color-lagoon-900: #0A3236;

  /* Colour: status */
  --color-success-700: #2F6B3A;
  --color-success-100: #E1EEDD;
  --color-warning-700: #8A5A00;
  --color-warning-100: #F8EACB;
  --color-focus: #0E4F55;

  /* Layout */
  --container-page: 76rem;
  --container-prose: 42rem;

  /* Radii */
  --radius-sm: 0.5rem;
  --radius-card: 1.25rem;
  --radius-photo: 1.5rem;
  --radius-chip: 999px;

  /* Shadows (warm, never grey) */
  --shadow-card: 0 1px 2px rgb(42 28 23 / 0.06), 0 8px 24px -12px rgb(42 28 23 / 0.18);
  --shadow-lift: 0 2px 4px rgb(42 28 23 / 0.06), 0 18px 40px -16px rgb(42 28 23 / 0.30);
  --shadow-bar: 0 -10px 30px -12px rgb(42 28 23 / 0.35);

  /* Motion */
  --ease-soft: cubic-bezier(0.22, 1, 0.36, 1);
}
```

Base and component layers used by the mockups (copy alongside; component classes are deliberately few, everything else is utilities):

```css
@layer base {
  html { -webkit-text-size-adjust: 100%; scroll-padding-top: 5.5rem; }
  body { background: var(--color-paper); color: var(--color-ink); font-family: var(--font-sans); -webkit-font-smoothing: antialiased; }
  h1, h2, h3 { font-family: var(--font-display); font-optical-sizing: auto; font-weight: 500; text-wrap: balance; }
  p { text-wrap: pretty; }
  :focus-visible { outline: 3px solid var(--color-focus); outline-offset: 2px; }
  .on-dark :focus-visible { outline-color: var(--color-mango-400); }
  [x-cloak] { display: none !important; }
  @media (prefers-reduced-motion: reduce) { *, *::before, *::after { animation: none !important; transition: none !important; scroll-behavior: auto !important; } }
}

@layer components {
  .eyebrow { font-size: var(--text-eyebrow); line-height: 1.2; letter-spacing: 0.14em; text-transform: uppercase; font-weight: 700; }
  .skip-link { position: absolute; left: 1rem; top: -4rem; z-index: 70; background: var(--color-ink); color: var(--color-paper); padding: .75rem 1rem; border-radius: var(--radius-sm); }
  .skip-link:focus { top: .75rem; }

  /* Buttons: every interactive control is at least 44px tall */
  .btn { display: inline-flex; align-items: center; justify-content: center; gap: .5rem; min-height: 44px; padding: .625rem 1.25rem; border-radius: var(--radius-chip); font-weight: 700; font-size: .9375rem; line-height: 1.2; transition: background-color .15s, color .15s, border-color .15s, transform .15s var(--ease-soft); }
  .btn:active { transform: scale(.98); }
  .btn-primary { background: var(--color-sunset-600); color: #fff; }
  .btn-primary:hover { background: var(--color-sunset-700); }
  .btn-ink { background: var(--color-ink); color: var(--color-paper); }
  .btn-ink:hover { background: var(--color-lava-800); }
  .btn-outline { border: 1.5px solid var(--color-ink); color: var(--color-ink); background: transparent; }
  .btn-outline:hover { background: var(--color-ink); color: var(--color-paper); }
  .btn-lg { min-height: 56px; padding: .875rem 1.5rem; font-size: 1.0625rem; }
  .icon-btn { display: inline-grid; place-items: center; width: 44px; height: 44px; border-radius: var(--radius-chip); }
  .icon-btn:hover { background: var(--color-sand-100); }

  /* Buy chip: the money component */
  .buy-chip { display: inline-flex; align-items: center; gap: .3rem; min-height: 44px; padding: .25rem .3rem .25rem .75rem; border-radius: var(--radius-chip); background: var(--color-sunset-600); color: #fff; font-weight: 700; font-size: .875rem; white-space: nowrap; transition: background-color .15s, transform .15s var(--ease-soft), box-shadow .15s; box-shadow: 0 1px 0 rgb(0 0 0 / .08); }
  .buy-chip:hover { background: var(--color-sunset-700); box-shadow: var(--shadow-card); }
  .buy-chip:active { transform: scale(.97); }
  .buy-chip__price { background: rgb(255 255 255 / .18); border-radius: var(--radius-chip); padding: .3rem .55rem; font-variant-numeric: tabular-nums; }
  .buy-chip.is-opened { background: var(--color-success-700); }
  .buy-chip--quiet { background: transparent; color: var(--color-sunset-700); border: 1.5px solid currentColor; padding: .25rem 1rem; }
  .buy-chip--quiet:hover { background: var(--color-sunset-50); box-shadow: none; }

  .tag { display: inline-flex; align-items: center; gap: .3rem; border-radius: var(--radius-chip); padding: .25rem .625rem; font-size: .75rem; font-weight: 700; }
  .filter-chip { display: inline-flex; align-items: center; gap: .375rem; min-height: 44px; padding: .5rem 1rem; border-radius: var(--radius-chip); border: 1.5px solid var(--color-line); background: var(--color-sand-50); font-weight: 600; font-size: .875rem; white-space: nowrap; }
  .filter-chip:hover { border-color: var(--color-ink-soft); }
  .filter-chip[aria-pressed="true"] { background: var(--color-ink); border-color: var(--color-ink); color: var(--color-paper); }

  /* Photo slot + placeholder. The real <img class="ph-img"> sits on top and covers everything. */
  .ph { position: relative; overflow: hidden; isolation: isolate; background: linear-gradient(180deg, var(--ph-sky, #F7C873) 0%, var(--ph-sky2, #DD5B2E) 64%); }
  .ph::before { content: ""; position: absolute; left: 50%; top: 64%; width: 52%; aspect-ratio: 1; translate: -50% -50%; border-radius: 50%; background: radial-gradient(circle, var(--ph-sun, #FFF1DA) 0 55%, transparent 72%); opacity: .9; }
  .ph::after { content: ""; position: absolute; inset: 64% 0 0 0; background: repeating-linear-gradient(180deg, transparent 0 9px, rgb(255 255 255 / .06) 9px 10px), linear-gradient(180deg, var(--ph-sea, #3A2820), var(--ph-sea2, #2A1C17)); z-index: 1; }
  .ph-glass { position: absolute; z-index: 2; left: var(--glass-x, 50%); bottom: var(--glass-y, 9%); width: var(--glass-w, 42%); height: auto; translate: -50% 0; filter: drop-shadow(0 10px 14px rgb(0 0 0 / .25)); }
  .ph-img { position: absolute; inset: 0; z-index: 3; width: 100%; height: 100%; object-fit: cover; }

  .card-link::after { content: ""; position: absolute; inset: 0; z-index: 4; border-radius: inherit; }
  .scroll-x { scrollbar-width: none; } .scroll-x::-webkit-scrollbar { display: none; }

  .prose-gd p + p { margin-top: 1rem; }
  .prose-gd a, .link { color: var(--color-sunset-700); text-decoration: underline; text-underline-offset: 3px; text-decoration-thickness: 1px; }
  .prose-gd a:hover, .link:hover { text-decoration-thickness: 2px; }

  .faq summary { list-style: none; cursor: pointer; }
  .faq summary::-webkit-details-marker { display: none; }
  .faq[open] .faq-icon { rotate: 45deg; }
}
```

---

## 10. Performance and accessibility notes for the build (AC-7 target: mobile 90+)

- The mockups use the Tailwind **browser CDN** for convenience only. In Laravel compile with `@tailwindcss/vite`; the CSS will be roughly 25 to 35 KB gzipped.
- Alpine: load deferred from the Vite bundle (or keep `defer` on the CDN script); only add `@alpinejs/focus` for the age gate trap. No other JS.
- **No `backdrop-filter` anywhere** (removed from the header, sticky bar, filters and age-gate scrim after testing): it is expensive on mid-range Android and breaks fixed positioning inside the header.
- Fonts: two variable families, self-hosted WOFF2 Latin subsets, preload Fraunces upright only, `font-display: swap`.
- LCP is the recipe hero photo: `fetchpriority="high"`, explicit `width` / `height`, responsive `srcset`. All other images `loading="lazy" decoding="async"`. Fixed aspect-ratio slots mean CLS stays at 0 when photos replace placeholders.
- The SVG sprite is inline (about 12 KB uncompressed, no requests). Render it once in the layout, not per component.
- Focus: global 3 px `:focus-visible` outline (lagoon-700, mango-400 inside `.on-dark`). Skip link first in the body. Live regions on servings and filter counts. Icon-only buttons have `aria-label`s. Every Buy chip has an sr-only label naming product, store, price and "opens in a new tab".
- Verified in the mockup pass (Playwright, Chromium, 1280 px and 390 px): no horizontal scroll on any page, no console errors, no interactive element under 44 px on mobile, servings scaling, ml / oz, More stores, filters, age gate (focus lands on "Yes", stored 30 days), cookie Reject / Accept stored, mobile drawer, sticky bar showing after the ingredient list.
