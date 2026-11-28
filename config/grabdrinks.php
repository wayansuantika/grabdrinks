<?php

return [
    'site_name' => 'GrabDrinks',

    'utm' => [
        'source' => 'grabdrinks',
        'mediums' => ['recipe_cta', 'buy_all', 'guide_card', 'ingredient_page', 'hub_card', 'newsletter'],
        'contents' => ['ingredient_list', 'sticky_bar', 'buy_all_button', 'more_stores', 'product_card', 'featured_bottle', 'bundle_card'],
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
    'klaviyo_list_id' => env('KLAVIYO_LIST_ID'),
    'instagram_url' => env('GD_INSTAGRAM_URL'),

    'page_cache' => ['enabled' => env('GD_PAGE_CACHE', true), 'ttl' => 21600],

    'geo' => ['country_headers' => ['CF-IPCountry', 'X-Country-Code', 'X-Geo-Country']],

    'bots' => '/bot|crawl|spider|slurp|mediapartners|facebookexternalhit|facebot|whatsapp|telegrambot|twitterbot|linkedinbot|slackbot|discordbot|embedly|preview|headless|lighthouse|pagespeed|gtmetrix|pingdom|uptime|curl|wget|python-requests|httpclient|okhttp|go-http-client|axios|node-fetch|ahrefs|semrush|mj12|dotbot|petalbot|bytespider|gptbot|ccbot|claudebot|amazonbot|applebot/i',

    'units' => ['ml', 'dash', 'barspoon', 'tsp', 'tbsp', 'leaf', 'slice', 'wedge', 'wheel', 'piece', 'sprig', 'pinch'],

    'search' => ['assumed_pantry_types' => ['other'], 'per_page' => 24],

    'admin_emails' => array_values(array_filter(array_map('trim', explode(',', (string) env('GD_ADMIN_EMAILS', ''))))),
];
