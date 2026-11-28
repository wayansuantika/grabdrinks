<?php

namespace App\Services\Offers;

use App\Enums\ClickOutcome;
use App\Models\Offer;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Models\Retailer;
use Illuminate\Support\Collection;

class OfferResolver
{
    public function rankedFor(Product $p, ?string $strategy = null): Collection
    {
        return OfferRanking::sort(Offer::eligible()->where('product_id', $p->id)->with('retailer')->get(), $strategy);
    }

    public function bestFor(Product $p, array $excludeIds = []): ?Offer
    {
        return $this->rankedFor($p)->reject(fn ($o) => in_array($o->id, $excludeIds, true))->first();
    }

    public function atRetailer(Product $p, Retailer $r): ?Offer
    {
        return $this->rankedFor($p)->firstWhere('retailer_id', $r->id);
    }

    /** @return array<int, ?ResolvedLine> keyed by line id */
    public function forRecipe(Recipe $recipe): array
    {
        $lines = $recipe->relationLoaded('lines') ? $recipe->lines : $recipe->lines()->get();
        $lines->loadMissing(['ingredient.defaultProduct', 'product']);

        $ids = $lines->flatMap(fn ($l) => [$l->product_id, $l->ingredient?->default_product_id])->filter()->unique()->values();
        $offers = Offer::eligible()->whereIn('product_id', $ids)->with('retailer')->get()->groupBy('product_id');

        $out = [];
        foreach ($lines as $line) {
            $out[$line->id] = $this->resolveLine($line, $offers);
        }

        return $out;
    }

    public function resolveLine(RecipeIngredient $line, ?Collection $offersByProduct = null): ?ResolvedLine
    {
        if (! $line->ingredient?->is_buyable) {
            return null;
        }
        $offersByProduct ??= Offer::eligible()
            ->whereIn('product_id', array_filter([$line->product_id, $line->ingredient->default_product_id]))
            ->with('retailer')->get()->groupBy('product_id');

        foreach ([$line->product, $line->ingredient->defaultProduct] as $product) {
            if (! $product || ! $product->is_active) {
                continue;
            }
            $ranked = OfferRanking::sort($offersByProduct->get($product->id, collect()));
            if ($ranked->isNotEmpty()) {
                $best = $ranked->first();
                $more = $ranked->slice(1)->reject(fn ($o) => $o->retailer_id === $best->retailer_id)
                    ->unique('retailer_id')->take((int) config('grabdrinks.offers.more_stores_limit', 3))->values();

                return new ResolvedLine($product, $best, $more);
            }
        }

        return null;
    }

    public function resolveClick(string $key): ClickResolution
    {
        $offer = Offer::withTrashed()->with(['product.ingredient', 'retailer'])
            ->where('slug', $key)
            ->when(ctype_digit($key), fn ($q) => $q->orWhere('id', (int) $key))
            ->first();

        if (! $offer || ! $offer->product) {
            return new ClickResolution(ClickOutcome::NotFound, null, $offer, route('home'));
        }
        if ($offer->isEligible()) {
            return new ClickResolution(ClickOutcome::Direct, $offer, $offer, null);
        }
        if ($next = $this->bestFor($offer->product, [$offer->id])) {
            return new ClickResolution(ClickOutcome::FallbackOffer, $next, $offer, null);
        }

        return new ClickResolution(ClickOutcome::FallbackPage, null, $offer,
            route('ingredients.show', $offer->product->ingredient->slug));
    }

    /** @return array{items: array<string,int>, lines: int, matched: int, total_idr: ?int} */
    public function cartItems(Recipe $recipe, Retailer $retailer): array
    {
        $lines = $recipe->lines()->with(['ingredient.defaultProduct', 'product'])->get()
            ->filter(fn ($l) => $l->ingredient?->is_buyable && ! $l->is_optional);

        $items = [];
        $matched = 0;
        $total = 0;
        foreach ($lines as $line) {
            foreach ([$line->product, $line->ingredient->defaultProduct] as $product) {
                if (! $product) {
                    continue;
                }
                $offer = $this->atRetailer($product, $retailer);
                if ($offer && $offer->shopify_variant_id) {
                    $items[$offer->shopify_variant_id] = ($items[$offer->shopify_variant_id] ?? 0) + max(1, (int) $line->cart_qty);
                    $matched++;
                    $total += (int) $offer->price_idr * max(1, (int) $line->cart_qty);
                    break;
                }
            }
        }

        return ['items' => $items, 'lines' => $lines->count(), 'matched' => $matched, 'total_idr' => $matched ? $total : null];
    }
}
