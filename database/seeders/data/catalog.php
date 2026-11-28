<?php

// Generic ingredients. 'products' lists Go Drinks Shopify handles from database/data/godrinks_products.json;
// the first one becomes the ingredient's default bottle. Buyable ingredients with no products show no Buy chip
// until a retailer offer is added in the admin.
return [
    // Spirits
    ['slug' => 'london-dry-gin', 'name' => 'London dry gin', 'type' => 'spirit', 'products' => ['gordon-premium-dry-gin', 'east-indies-london-dry-gin', 'east-indies-archipelago-dry-gin', 'three-peaks-gin', 'h-gin'],
        'description' => 'Juniper-forward, dry and clean. The backbone of the Negroni and the gin and tonic.'],
    ['slug' => 'pink-gin', 'name' => 'Pink gin', 'type' => 'spirit', 'products' => ['east-indies-bali-pomelo-pink-gin', 'gordon-pink-premium-gin'],
        'description' => 'Softer, fruit-led gin. East Indies Bali Pomelo is distilled in Bali with local pomelo.'],
    ['slug' => 'vodka', 'name' => 'Vodka', 'type' => 'spirit', 'products' => ['smirnoff-vodka-red', 'skyy-vodka'],
        'description' => 'Neutral and clean, so the mixer and the citrus do the talking.'],
    ['slug' => 'white-rum', 'name' => 'White rum', 'type' => 'spirit', 'products' => ['bacardi-carta-blanca', 'captain-morgan-original-spiced-white-rum'],
        'description' => 'Light, crisp rum for mojitos, daiquiris and highballs.'],
    ['slug' => 'spiced-rum', 'name' => 'Dark or spiced rum', 'type' => 'spirit', 'products' => ['captain-morgan-original-spiced-gold-rum'],
        'description' => 'Rich, vanilla and spice notes. Great with ginger.'],
    ['slug' => 'blanco-tequila', 'name' => 'Blanco tequila', 'type' => 'spirit', 'products' => ['la-pina-bianco'],
        'description' => 'Unaged agave spirit, bright and peppery. The Margarita base.'],
    ['slug' => 'reposado-tequila', 'name' => 'Reposado tequila', 'type' => 'spirit', 'products' => ['la-pina-reposado-1'],
        'description' => 'Rested in oak for a rounder, slightly sweeter tequila.'],
    ['slug' => 'whisky', 'name' => 'Whisky', 'type' => 'spirit', 'products' => ['red-royal-whiskey'],
        'description' => 'Bourbon or blended whisky both work in a stirred Old Fashioned or a long highball.'],
    ['slug' => 'arak', 'name' => 'Balinese arak (licensed)', 'type' => 'spirit', 'products' => ['arak-nahabali-ganesha', 'arak-nahabali-kala-350ml', 'arak-subali-350ml'],
        'description' => 'Bali\'s traditional palm or rice spirit. Only ever buy bottled, licensed arak from a trusted store.'],
    // Liqueurs and bitters
    ['slug' => 'campari', 'name' => 'Campari', 'type' => 'liqueur', 'products' => ['campari'], 'description' => 'Bitter Italian aperitivo, bright red. One third of a Negroni.'],
    ['slug' => 'sweet-vermouth', 'name' => 'Sweet vermouth', 'type' => 'liqueur', 'products' => ['martini-rosso-vermount-1l'], 'description' => 'Aromatised red wine. Keep it in the fridge once opened.'],
    ['slug' => 'aperol', 'name' => 'Aperol', 'type' => 'liqueur', 'products' => ['aperol-aperitivo'], 'description' => 'Orange-bitter aperitivo, lighter than Campari. The spritz essential.'],
    ['slug' => 'orange-liqueur', 'name' => 'Orange liqueur (triple sec)', 'type' => 'liqueur', 'products' => ['tropica-triple-sec'], 'description' => 'Sweet orange liqueur for Margaritas and sangria.'],
    ['slug' => 'coffee-liqueur', 'name' => 'Coffee liqueur', 'type' => 'liqueur', 'products' => []],
    ['slug' => 'angostura-bitters', 'name' => 'Angostura bitters', 'type' => 'bitters', 'products' => []],
    // Wine and beer
    ['slug' => 'prosecco', 'name' => 'Prosecco', 'type' => 'wine', 'products' => ['la-gioiosa-prosecco', 'bacio-della-luna-prosecco-brut-extra-dry'], 'description' => 'Dry Italian sparkling wine for spritzes.'],
    ['slug' => 'red-wine', 'name' => 'Red wine', 'type' => 'wine', 'products' => ['selection-comptoirs-merlot-box', 'intis-malbec'], 'description' => 'A soft, fruity red. Box wine is ideal for party batches.'],
    ['slug' => 'rose-wine', 'name' => 'Rose wine', 'type' => 'wine', 'products' => ['selections-comptoirs-rose-grenache-box']],
    ['slug' => 'lager', 'name' => 'Lager', 'type' => 'beer', 'products' => ['bintang-beer-320ml-6-pack', 'kura-kura-lager', 'corona-extra-35-5cl'], 'description' => 'Crisp, cold lager. Bintang is the Bali classic.'],
    // Mixers
    ['slug' => 'tonic-water', 'name' => 'Tonic water', 'type' => 'mixer', 'products' => ['tonic-water', 'fever-tree-tonic', 'malabar-bitter-lime']],
    ['slug' => 'ginger-ale', 'name' => 'Ginger ale', 'type' => 'mixer', 'products' => ['malabar-ginger-ale']],
    ['slug' => 'cola', 'name' => 'Cola', 'type' => 'mixer', 'products' => ['cocacola']],
    ['slug' => 'ginger-beer', 'name' => 'Ginger beer', 'type' => 'mixer', 'products' => []],
    ['slug' => 'soda-water', 'name' => 'Soda water', 'type' => 'mixer', 'products' => []],
    ['slug' => 'lemon-lime-soda', 'name' => 'Lemon-lime soda', 'type' => 'mixer', 'products' => []],
    ['slug' => 'simple-syrup', 'name' => 'Simple syrup', 'type' => 'syrup', 'products' => [],
        'description' => 'Equal parts sugar and hot water, stirred until clear. Keeps two weeks in the fridge.'],
    // Not buyable: fresh, pantry, garnish
    ['slug' => 'honey', 'name' => 'Honey', 'type' => 'syrup', 'buyable' => false],
    ['slug' => 'fresh-lime-juice', 'name' => 'Fresh lime juice', 'type' => 'fresh', 'buyable' => false],
    ['slug' => 'lime', 'name' => 'Lime', 'type' => 'fresh', 'buyable' => false],
    ['slug' => 'fresh-mint', 'name' => 'Fresh mint', 'type' => 'fresh', 'buyable' => false],
    ['slug' => 'orange', 'name' => 'Orange', 'type' => 'fresh', 'buyable' => false],
    ['slug' => 'apple', 'name' => 'Apple', 'type' => 'fresh', 'buyable' => false],
    ['slug' => 'orange-juice', 'name' => 'Orange juice', 'type' => 'fresh', 'buyable' => false],
    ['slug' => 'fresh-ginger', 'name' => 'Fresh ginger', 'type' => 'fresh', 'buyable' => false],
    ['slug' => 'pomelo', 'name' => 'Pomelo or pink grapefruit', 'type' => 'fresh', 'buyable' => false],
    ['slug' => 'espresso', 'name' => 'Espresso', 'type' => 'fresh', 'buyable' => false],
    ['slug' => 'coarse-salt', 'name' => 'Coarse salt', 'type' => 'other', 'buyable' => false],
    ['slug' => 'ice', 'name' => 'Ice', 'type' => 'other', 'buyable' => false],
];
