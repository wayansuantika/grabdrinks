<?php

// Trust pages need a legal review before launch.
return [
    ['type' => 'page', 'slug' => 'about', 'title' => 'About GrabDrinks', 'excerpt' => 'Cocktail and mocktail recipes made for Bali, with the bottles one tap away.',
        'body' => [['markdown', "GrabDrinks is a recipe site for people who live in or visit Bali. Every recipe is written to be made in a villa kitchen with simple tools, and every bottle you need links to a licensed store that delivers on the island.\n\nWe are operated alongside **Go Drinks**, a licensed Bali drinks retailer. We do not sell alcohol ourselves."]]],
    ['type' => 'page', 'slug' => 'disclosure', 'title' => 'Affiliate disclosure', 'excerpt' => 'How GrabDrinks earns money from links.',
        'body' => [['markdown', "GrabDrinks is operated alongside **Go Drinks**, a licensed drinks retailer in Bali. When you click a Buy button on this site we send you to a retailer's website. If you buy something, GrabDrinks or its partners may earn money from that sale or receive a commission.\n\nThese links are marked as sponsored. They never change the price you pay, and we write our recipes before deciding which products to link.\n\nGrabDrinks does not sell alcohol. Age checks happen at the retailer's checkout and on delivery."],
            ['callout', 'Questions about this policy? Contact us through Go Drinks customer service.']]],
    ['type' => 'page', 'slug' => 'privacy', 'title' => 'Privacy policy', 'excerpt' => 'What we collect and why.',
        'body' => [['markdown', "We respect your privacy and follow Indonesia's Personal Data Protection Law.\n\n**What we collect.** When you click a Buy button we record which link you clicked, the page it was on, an approximate country, the type of device, and a one-way hashed identifier that changes every day. We do not store your IP address.\n\n**Analytics.** We only load Google Analytics if you accept analytics cookies in the banner. You can change your choice at any time by clearing cookies for this site.\n\n**Cookies.** We use a cookie to remember that you confirmed you are 21 or older (30 days) and one to remember your cookie choice (180 days).\n\n**Email.** If you subscribe to our newsletter we use double opt-in and you can unsubscribe from any email."]]],
    ['type' => 'page', 'slug' => 'responsible-drinking', 'title' => 'Drink responsibly', 'excerpt' => 'Enjoy Bali safely.',
        'body' => [['markdown', "GrabDrinks is for adults aged 21 and over, the legal drinking age in Indonesia.\n\n- Alternate alcoholic drinks with water, especially in the heat.\n- Never drink and ride or drive. Book a driver.\n- Only buy bottled, licensed arak and spirits from trusted stores. Unlabelled arak can be dangerous.\n- Try our [mocktails](/mocktails) for great drinks with no alcohol at all."]]],
    ['type' => 'guide', 'slug' => 'bali-sunset-cocktails', 'title' => 'Easy Bali sunset cocktails', 'excerpt' => 'Five low-effort drinks for golden hour, from spritzes to arak.',
        'body' => [['markdown', "Bali sunsets are short, so the drink should be fast. These recipes take two or three minutes, need no special tools, and use bottles you can get delivered to your villa."],
            ['recipe_card', 'aperol-spritz'], ['recipe_card', 'arak-madu'], ['recipe_card', 'bali-pomelo-gin-tonic'],
            ['markdown', "**Batch tip.** For a group, mix the spirit and liqueur parts in a jug ahead of time and keep it in the fridge. Add ice and the fizzy top-up glass by glass."],
            ['product_card', 'aperol-aperitivo', 'The one bottle to bring'], ['recipe_card', 'mojito']]],
    ['type' => 'bar', 'slug' => 'stir-or-shake', 'title' => 'Stir or shake? The one rule you need', 'excerpt' => 'When to stir, when to shake, and why it matters.',
        'body' => [['markdown', "**Shake drinks that contain juice, cream or egg.** Shaking mixes, chills and adds tiny air bubbles that make citrus drinks lively. Shake hard for 10 to 15 seconds.\n\n**Stir drinks made only of spirits.** Stirring chills and dilutes without clouding the drink, so a Negroni or Old Fashioned stays clear and silky. Stir for 20 to 30 seconds.\n\nNo shaker in the villa? A clean jam jar with a tight lid works perfectly."],
            ['recipe_card', 'negroni'], ['recipe_card', 'margarita']]],
];
