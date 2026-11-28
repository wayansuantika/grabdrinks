<?php

namespace App\View\Presenters;

use App\Models\Offer;
use App\Support\Money;

class BuyLinkPresenter
{
    public static function chip(Offer $o, string $campaign, string $content, string $medium, ?string $ingredient = null): array
    {
        $o->loadMissing(['retailer', 'product']);

        return [
            'href' => route('go.offer', ['key' => $o->slug, 'r' => $campaign, 'p' => $content, 'm' => $medium]),
            'retailer' => ['name' => $o->retailer->name, 'slug' => $o->retailer->slug, 'logo_url' => $o->retailer->logo ? asset('storage/'.$o->retailer->logo) : null],
            'product' => ['name' => $o->product->name, 'slug' => $o->product->slug, 'size_ml' => $o->product->size_ml],
            'price_idr' => $o->price_idr,
            'price_label' => Money::idr($o->price_idr),
            'link_type' => $o->retailer->link_type->value,
            'ga' => [
                'retailer' => $o->retailer->slug,
                'product' => $o->product->slug,
                'ingredient' => $ingredient,
                'recipe' => $campaign,
                'placement' => $content,
                'price_idr' => $o->price_idr,
                'link_type' => $o->retailer->link_type->value,
            ],
        ];
    }
}
