<?php

namespace App\View\Presenters;

use App\Models\Product;
use App\Services\Offers\OfferResolver;

class ProductPresenter
{
    public static function card(Product $p, string $campaign, string $medium, string $content, string $strategy = 'priority'): array
    {
        $p->loadMissing(['ingredient', 'offers.retailer']);
        $ranked = app(OfferResolver::class)->rankedFor($p, $strategy);
        $chips = $ranked->map(fn ($o) => BuyLinkPresenter::chip($o, $campaign, $content, $medium, $p->ingredient?->slug))->values()->all();
        $outOfStock = $p->offers->filter(fn ($o) => ! $ranked->contains('id', $o->id))->map(fn ($o) => $o->retailer?->name)->filter()->unique()->values()->all();

        return [
            'name' => $p->name,
            'slug' => $p->slug,
            'brand' => $p->brand,
            'size_ml' => $p->size_ml,
            'abv' => $p->abv !== null ? (float) $p->abv : null,
            'image' => $p->imageUrl(320) ? [
                'src' => $p->imageUrl(320), 'srcset' => $p->imageUrl(160) ? $p->imageUrl(160).' 160w, '.$p->imageUrl(320).' 320w' : null,
                'width' => 320, 'height' => 320, 'alt' => $p->name,
            ] : null,
            'url' => $p->ingredient ? route('ingredients.show', $p->ingredient->slug) : null,
            'best' => $chips[0] ?? null,
            'offers' => $chips,
            'out_of_stock_retailers' => $outOfStock,
        ];
    }
}
