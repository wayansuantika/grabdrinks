<?php

namespace App\Services\Offers;

use Illuminate\Support\Collection;

class OfferRanking
{
    public static function sort(Collection $offers, ?string $strategy = null): Collection
    {
        $strategy ??= config('grabdrinks.offers.strategy', 'priority');
        $price = fn ($o) => $o->price_idr ?? PHP_INT_MAX;
        $chain = fn ($a, $b) => [$a->priority, $a->retailer?->priority ?? 999, $price($a), $a->id]
            <=> [$b->priority, $b->retailer?->priority ?? 999, $price($b), $b->id];

        return $offers->sort(function ($a, $b) use ($strategy, $price, $chain) {
            if ($strategy === 'cheapest' || $strategy === 'price') {
                return ($price($a) <=> $price($b)) ?: $chain($a, $b);
            }

            return $chain($a, $b);
        })->values();
    }
}
