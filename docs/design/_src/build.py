#!/usr/bin/env python3
"""Assemble the static grabdrinks mockups in docs/design/ from partials + page sources.

Run:  python3 docs/design/_src/build.py
Macros inside pages/*.html:
  [[include:name]]                  partials/name.html
  [[ph:slug|extra classes|eager]]   photo slot + gradient placeholder for a drink
  [[card:slug]] / [[card:slug|lg]]  recipe card (Blade: <x-recipe-card :recipe="$r" />)
  [[spirit:slug]]                   spirit hub tile
  [[chip:offer|r|p|price|label]]    Buy chip linking to /go/{offer}?r=&p=
Page header comments: <!-- @title: ... -->, <!-- @description: ... -->, <!-- @nav: cocktails -->
"""
import re
from pathlib import Path

SRC = Path(__file__).parent
OUT = SRC.parent

# slug: name, kicker, blurb, minutes, difficulty, glass, (sky, sky2, sea, sea2, liquid, garnish), flags
DRINKS = {
    "negroni": ("Negroni", "Gin &middot; Classic", "Equal parts gin, Campari and vermouth. Bitter, bright, two minutes.", 2, "Easy", "rocks", ("#F4B26A", "#C2452D", "#4A1F1A", "#2A1210", "#B3261E", "#F2A93B"), "stirred sunset date-night"),
    "arak-sunset-spritz": ("Arak Sunset Spritz", "Arak &middot; Bali", "Licensed Bali arak, passionfruit and soda over plenty of ice.", 4, "Easy", "wine", ("#FFD58A", "#EE6A3C", "#6B2A3A", "#3A1620", "#F07B3F", "#F7C873"), "highball sunset villa-party"),
    "passionfruit-margarita": ("Passionfruit Margarita", "Tequila &middot; Tropical", "Fresh markisa pulp, lime and a salted rim.", 5, "Easy", "coupe", ("#FBE3A1", "#F2A93B", "#5C3A12", "#3A240A", "#F5C242", "#9CC46B"), "shaken sunset villa-party"),
    "espresso-martini": ("Espresso Martini", "Vodka &middot; After dinner", "Bali coffee shaken hard for a thick, glossy crema.", 5, "Medium", "martini", ("#EBD3B8", "#9A6644", "#2A1C17", "#1A110D", "#3B2418", "#E9CDB0"), "shaken date-night"),
    "gin-and-tonic": ("Gin &amp; Tonic", "Gin &middot; Highball", "The right ratio, a big glass and very cold tonic.", 2, "Easy", "highball", ("#E3F1EE", "#8FC3BE", "#0E4F55", "#0A3236", "#EAF6F2", "#9CC46B"), "highball sunset villa-party"),
    "aperol-spritz": ("Aperol Spritz", "Wine &middot; Spritz", "Three, two, one: prosecco, Aperol and soda.", 3, "Easy", "wine", ("#FFDDB0", "#F06B2B", "#6A2A12", "#3D1608", "#F2622A", "#F2A93B"), "highball sunset brunch"),
    "coconut-mojito": ("Coconut Mojito", "Rum &middot; Tropical", "White rum, fresh mint, lime and young coconut water.", 6, "Easy", "highball", ("#EAF3E2", "#8CC09E", "#1F4A3D", "#12302A", "#F3F7EE", "#7FB79A"), "highball villa-party"),
    "old-fashioned": ("Old Fashioned", "Whisky &middot; Classic", "Bourbon, a sugar cube and the oils of an orange peel.", 4, "Medium", "rocks", ("#F2C48D", "#B4652A", "#3E2412", "#24140A", "#C8741F", "#F2A93B"), "stirred date-night"),
    "boulevardier": ("Boulevardier", "Whisky &middot; Classic", "A Negroni with bourbon in place of gin. Rounder, richer.", 3, "Easy", "rocks", ("#EFB27E", "#A6402A", "#3E1A12", "#22100B", "#8F2A1C", "#F2A93B"), "stirred date-night"),
    "negroni-sbagliato": ("Negroni Sbagliato", "Wine &middot; Classic", "Prosecco instead of gin: lighter, fizzier, lower ABV.", 2, "Easy", "wine", ("#FFD3A6", "#D9502E", "#5A2016", "#33110A", "#D2412A", "#F2A93B"), "stirred brunch"),
    "arak-negroni": ("Arak Negroni", "Arak &middot; Bali twist", "Licensed Bali arak swaps in for gin, with a lemongrass note.", 3, "Easy", "rocks", ("#FFD08A", "#D8582F", "#4F2218", "#2E120C", "#C2361F", "#9CC46B"), "stirred sunset"),
    "white-negroni": ("White Negroni", "Gin &middot; Modern classic", "Gin, Suze and Lillet Blanc. Golden and herbal.", 3, "Medium", "rocks", ("#FBEBC0", "#E3B85A", "#4E3A16", "#2E220C", "#F2D27A", "#9CC46B"), "stirred date-night"),
    "americano": ("Americano", "Aperitivo &middot; Low ABV", "Campari, sweet vermouth and soda. Long and gentle.", 2, "Easy", "highball", ("#FFD5B0", "#E0623A", "#5A2216", "#33120B", "#D94A2A", "#F2A93B"), "highball brunch"),
    "tom-collins": ("Tom Collins", "Gin &middot; Highball", "Gin, lemon, sugar and soda over lots of ice.", 3, "Easy", "highball", ("#FFF1C4", "#E9C25E", "#4A3A12", "#2C220A", "#FBF0C8", "#F2C84B"), "highball brunch villa-party"),
    "bramble": ("Bramble", "Gin &middot; Modern classic", "Gin, lemon and blackberry liqueur over crushed ice.", 4, "Easy", "rocks", ("#E9C4D2", "#9B3A5E", "#3A1626", "#220C16", "#7A1F45", "#4A1D3A"), "shaken date-night"),
    "gimlet": ("Gimlet", "Gin &middot; Classic", "Gin and lime cordial, shaken and served straight up.", 3, "Easy", "coupe", ("#E8F3D6", "#A9C979", "#2F4416", "#1C2A0C", "#E6F0C2", "#9CC46B"), "shaken sunset"),
    "french-75": ("French 75", "Gin &middot; Sparkling", "Gin, lemon and sugar topped with cold bubbles.", 4, "Medium", "coupe", ("#FFF4D6", "#EBCB7A", "#4E3E18", "#2E240C", "#F8E7A8", "#F2C84B"), "shaken brunch date-night"),
    "hibiscus-gin-fizz": ("Hibiscus Gin Fizz", "Gin &middot; Bali", "Rosella tea syrup, gin, lime and soda.", 5, "Easy", "highball", ("#FAD3DC", "#D9486B", "#4A1424", "#2A0A14", "#C8325A", "#9CC46B"), "highball sunset brunch"),
    "pandan-gin-sour": ("Pandan Gin Sour", "Gin &middot; Bali", "Pandan syrup, gin, lemon and a silky egg-white foam.", 6, "Advanced", "coupe", ("#E8F3D0", "#8DBF63", "#26401A", "#15260E", "#DCEBB2", "#F2A93B"), "shaken date-night"),
    "gin-punch": ("Villa Gin Punch", "Gin &middot; Batch", "One jug serves ten: gin, pineapple, lime and ginger beer.", 10, "Easy", "highball", ("#FFE6A8", "#F2A93B", "#5C3A12", "#36220A", "#F7C85A", "#9CC46B"), "batch villa-party"),
    # Mocktails
    "virgin-mojito": ("Virgin Mojito", "Mocktail &middot; Zero proof", "Mint, lime and soda, muddled properly.", 4, "Easy", "highball", ("#E2F3EC", "#7FC2A6", "#0E4F55", "#0A3236", "#EEF8F2", "#7FB79A"), "mocktail"),
    "ginger-lime-fizz": ("Ginger-Lime Fizz", "Mocktail &middot; Zero proof", "Fresh jahe syrup, lime and a long pour of soda.", 5, "Easy", "highball", ("#FFF0C9", "#F2C24B", "#5C4410", "#36280A", "#F8E6A2", "#9CC46B"), "mocktail"),
    "passionfruit-iced-tea": ("Passionfruit Iced Tea", "Mocktail &middot; Zero proof", "Black tea, markisa and a little palm sugar.", 5, "Easy", "highball", ("#FFE0B0", "#E9963A", "#5C3010", "#361C08", "#D9822F", "#F7C873"), "mocktail"),
    "watermelon-cooler": ("Watermelon Cooler", "Mocktail &middot; Zero proof", "Blended watermelon, lime and mint. Pool-side essential.", 4, "Easy", "highball", ("#FFD6D6", "#E8566A", "#4A1420", "#2A0A12", "#E9445E", "#7FB79A"), "mocktail"),
    "lemongrass-tonic": ("Lemongrass Tonic", "Mocktail &middot; Zero proof", "Sereh syrup and tonic over a mountain of ice.", 3, "Easy", "highball", ("#EEF5D8", "#B9CF6E", "#2E4416", "#1C2A0C", "#F3F6DA", "#9CC46B"), "mocktail"),
}

SPIRITS = {
    # slug: name, count, background, glass, liquid, cap/garnish, tagline
    "gin": ("Gin", 38, "#DCEDEA", "bottle", "#BFE0DA", "#0E4F55", "Bright, botanical, made for heat"),
    "vodka": ("Vodka", 31, "#E7E8EF", "bottle", "#F4F6FA", "#3A3F6B", "Clean base for fruit and coffee"),
    "rum": ("Rum", 34, "#F6E1C7", "bottle", "#C27A35", "#7A3A12", "Mojitos, daiquiris, tiki"),
    "tequila": ("Tequila", 22, "#F4EBC4", "bottle", "#EBD27A", "#6B5A12", "Margaritas and palomas"),
    "whisky": ("Whisky", 19, "#F1D6BC", "bottle", "#B4652A", "#4A2410", "Stirred, smoky, after dark"),
    "arak": ("Arak", 14, "#FCE0D3", "bottle", "#F7F2E6", "#B8431F", "Bali's own spirit, licensed only"),
    "wine": ("Wine", 17, "#F3D7DD", "wine", "#8E2440", "#F2A93B", "Spritzes, sangria, sparkling"),
    "beer": ("Beer", 9, "#F7E7B8", "pint", "#E7A93A", "#F2A93B", "Shandies and beer cocktails"),
}


def ph(slug, cls="", eager=""):
    name, _k, _b, _t, _d, glass, pal, _f = DRINKS[slug]
    sky, sky2, sea, sea2, liq, gar = pal
    loading = 'fetchpriority="high"' if eager else 'loading="lazy"'
    return (
        f'<div class="ph {cls}" data-photo-slot style="--ph-sky:{sky};--ph-sky2:{sky2};--ph-sea:{sea};--ph-sea2:{sea2};--liquid:{liq};--garnish:{gar}">'
        f'<svg class="ph-glass" viewBox="0 0 120 160" aria-hidden="true"><use href="#g-{glass}"/></svg>'
        f'<!-- <img class="ph-img" src="/media/recipes/{slug}-800.webp" srcset="/media/recipes/{slug}-480.webp 480w, /media/recipes/{slug}-800.webp 800w, /media/recipes/{slug}-1200.webp 1200w" sizes="(min-width: 768px) 33vw, 50vw" width="800" height="1000" alt="{name}" {loading} decoding="async"> -->'
        f"</div>"
    )


def card(slug, variant=""):
    name, kicker, blurb, mins, diff, _g, _p, flags = DRINKS[slug]
    mock = "mocktail" in flags
    dark = variant == "dark"
    kcls = "text-mango-300" if dark else ("text-lagoon-700" if mock else "text-sunset-700")
    soft = "text-on-dark-soft" if dark else "text-ink-soft"
    lg = variant == "lg"
    aspect = "aspect-[4/3] sm:aspect-[5/6]" if lg else "aspect-[4/5]"
    title_cls = "text-display-sm md:text-[2rem] md:leading-tight" if lg else "text-title"
    badge = (
        '<span class="tag absolute left-3 top-3 z-[5] bg-lagoon-700 text-white"><svg class="size-3.5" aria-hidden="true"><use href="#i-leaf"/></svg>0% ABV</span>'
        if mock else ""
    )
    return f"""<article class="recipe-card group relative" data-diff="{diff.lower()}" data-time="{mins}" data-tags="{flags}">
  <div class="relative overflow-hidden rounded-photo">{badge}{ph(slug, aspect + ' transition duration-500 ease-out group-hover:scale-[1.03]')}</div>
  <div class="pt-4">
    <p class="eyebrow {kcls}">{kicker}</p>
    <h3 class="mt-1.5 {title_cls} font-semibold"><a href="/recipes/{slug}" class="card-link rounded-sm">{name}</a></h3>
    <p class="mt-1.5 line-clamp-2 text-[0.9375rem] {soft}">{blurb}</p>
    <p class="mt-3 flex items-center gap-4 text-xs font-semibold {soft}">
      <span class="inline-flex items-center gap-1.5"><svg class="size-4" aria-hidden="true"><use href="#i-clock"/></svg>{mins} min</span>
      <span class="inline-flex items-center gap-1.5"><svg class="size-4" aria-hidden="true"><use href="#i-gauge"/></svg>{diff}</span>
    </p>
  </div>
</article>"""


def spirit(slug):
    name, count, bg, glass, liq, gar, tagline = SPIRITS[slug]
    return f"""<a href="/cocktails/{slug}" class="spirit-tile group relative flex aspect-square flex-col overflow-hidden rounded-card p-4 transition hover:-translate-y-0.5 hover:shadow-lift md:aspect-[4/5] md:p-5" style="background:{bg};--liquid:{liq};--garnish:{gar}">
  <span class="relative z-[1] font-display text-2xl font-semibold md:text-[1.75rem]">{name}</span>
  <span class="relative z-[1] mt-0.5 text-xs font-bold text-ink-soft">{count} recipes</span>
  <span class="relative z-[1] mt-auto hidden max-w-[52%] text-sm leading-snug text-ink-soft md:block">{tagline}</span>
  <svg class="absolute -bottom-3 -right-3 h-[70%] w-auto transition duration-500 group-hover:-translate-y-1 group-hover:rotate-[-3deg]" viewBox="0 0 120 160" aria-hidden="true"><use href="#g-{glass}"/></svg>
</a>"""


def chip(offer, r, p, price, label, variant=""):
    cls = "buy-chip buy-chip--quiet" if variant == "quiet" else "buy-chip"
    icon = "" if variant == "quiet" else '<svg class="size-4" aria-hidden="true"><use href="#i-bag"/></svg>'
    price_html = f'<span class="buy-chip__price">{price}</span>' if variant != "quiet" else f'<span class="tabular-nums">{price}</span>'
    return (
        f'<a class="{cls}" href="/go/{offer}?r={r}&amp;p={p}" target="_blank" rel="sponsored nofollow noopener" data-offer="{offer}" data-placement="{p}">'
        f'{icon}<span>Buy</span>{price_html}<span class="sr-only"> {label} (opens retailer in a new tab)</span></a>'
    )


def render(path):
    src = path.read_text()
    meta = dict(re.findall(r"<!-- @(\w+): (.*?) -->\n?", src))
    src = re.sub(r"<!-- @\w+: .*? -->\n?", "", src)
    head = (SRC / "partials/head.html").read_text()
    head = head.replace("[[title]]", meta.get("title", "grabdrinks")).replace("[[description]]", meta.get("description", ""))
    head = head.replace("[[extra_head]]", meta.get("extra_head", ""))
    html = head + src

    def repl(m):
        kind, _, args = m.group(1).partition(":")
        a = args.split("|") if args else []
        if kind == "include":
            return (SRC / f"partials/{a[0]}.html").read_text().rstrip()
        if kind == "ph":
            return ph(*a)
        if kind == "card":
            return card(*a)
        if kind == "spirit":
            return spirit(*a)
        if kind == "chip":
            return chip(*a)
        raise ValueError(kind)

    for _ in range(3):  # partials may contain macros
        html = re.sub(r"\[\[([a-z]+(?::.*?)?)\]\](?!\])", repl, html)
    nav = meta.get("nav")
    if nav:
        html = html.replace(f'data-nav="{nav}" class="nav-link ', f'data-nav="{nav}" aria-current="page" class="nav-link bg-sand-100 ')
    assert "[[" not in html, f"unresolved macro in {path.name}"
    (OUT / path.name).write_text(html)
    print("built", OUT / path.name)


if __name__ == "__main__":
    for p in sorted((SRC / "pages").glob("*.html")):
        render(p)
