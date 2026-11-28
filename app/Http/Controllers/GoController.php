<?php

namespace App\Http\Controllers;

use App\Enums\ClickOutcome;
use App\Models\Recipe;
use App\Models\Retailer;
use App\Services\Clicks\ClickLogger;
use App\Services\Links\BuyUrlBuilder;
use App\Services\Links\ClickContext;
use App\Services\Offers\OfferResolver;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class GoController extends Controller
{
    private const HEADERS = ['X-Robots-Tag' => 'noindex, nofollow', 'Cache-Control' => 'no-store, private'];

    public function __construct(
        private OfferResolver $resolver,
        private BuyUrlBuilder $builder,
        private ClickLogger $logger,
    ) {}

    public function offer(Request $request, string $key): RedirectResponse
    {
        $res = $this->resolver->resolveClick($key);
        $ctx = ClickContext::fromRequest($request, $res->offer?->product?->slug ?? $res->requested?->product?->slug);
        $dest = $res->offer ? $this->builder->forOffer($res->offer, $ctx) : $res->internalUrl;

        if (! $this->logger->shouldSkip($request)) {
            $this->logger->log($res->outcome, $ctx, $request, $res->offer, $res->requested, $dest);
        }

        return redirect()->away($dest, 302)->withHeaders(self::HEADERS);
    }

    public function cart(Request $request, string $recipe): RedirectResponse
    {
        $recipe = Recipe::published()->where('slug', $recipe)->firstOrFail();
        $retailer = Retailer::active()->where('slug', is_string($request->query('retailer')) ? $request->query('retailer') : config('grabdrinks.cart.primary_retailer'))->first();
        $ctx = ClickContext::fromRequest($request, config('grabdrinks.utm.cart_term'), 'buy_all', 'buy_all_button');
        $recipeUrl = route('recipes.show', $recipe->slug).'#ingredients';

        if (! $retailer || ! $retailer->supports_cart_permalink) {
            if (! $this->logger->shouldSkip($request)) {
                $this->logger->log(ClickOutcome::CartEmpty, $ctx, $request, destination: $recipeUrl, retailerId: $retailer?->id, itemCount: 0, recipeId: $recipe->id);
            }

            return redirect()->away($recipeUrl, 302)->withHeaders(self::HEADERS);
        }

        $cart = $this->resolver->cartItems($recipe, $retailer);
        $skip = $this->logger->shouldSkip($request);

        if (! $cart['items']) {
            if (! $skip) {
                $this->logger->log(ClickOutcome::CartEmpty, $ctx, $request, destination: $recipeUrl, retailerId: $retailer->id, itemCount: 0, recipeId: $recipe->id);
            }

            return redirect()->away($recipeUrl, 302)->withHeaders(self::HEADERS);
        }

        $dest = $this->builder->forCart($retailer, $cart['items'], $ctx);
        if (! $skip) {
            $this->logger->log(ClickOutcome::Cart, $ctx, $request, destination: $dest, retailerId: $retailer->id,
                itemCount: count($cart['items']), recipeId: $recipe->id);
        }

        return redirect()->away($dest, 302)->withHeaders(self::HEADERS);
    }
}
