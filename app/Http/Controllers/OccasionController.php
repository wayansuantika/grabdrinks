<?php

namespace App\Http\Controllers;

use App\Models\Occasion;
use App\Models\Retailer;
use App\Services\Offers\OfferResolver;
use App\Support\Money;
use App\Support\Seo\JsonLd;
use App\View\Presenters\RecipePresenter;
use Illuminate\View\View;

class OccasionController extends Controller
{
    public function __invoke(Occasion $occasion, OfferResolver $resolver): View
    {
        $recipes = $occasion->recipes()->published()->forCards()->orderBy('title')->paginate(24)
            ->through(fn ($r) => RecipePresenter::card($r));
        $crumbs = [['name' => 'Home', 'url' => route('home')], ['name' => $occasion->name, 'url' => route('occasions.show', $occasion->slug)]];

        $bundle = null;
        $bundleRecipe = $occasion->bundleRecipe()->published()->first();
        if ($bundleRecipe) {
            $buyAll = null;
            $retailer = Retailer::active()->where('slug', config('grabdrinks.cart.primary_retailer'))->where('supports_cart_permalink', true)->first();
            if ($retailer && ($cart = $resolver->cartItems($bundleRecipe, $retailer))['matched'] > 0) {
                $campaign = 'occasions-'.$occasion->slug;
                $buyAll = [
                    'href' => route('go.cart', ['recipe' => $bundleRecipe->slug, 'r' => $campaign, 'p' => 'bundle_card']),
                    'retailer_name' => $retailer->name, 'matched' => $cart['matched'], 'lines' => $cart['lines'],
                    'total_label' => Money::idr($cart['total_idr']),
                    'ga' => ['retailer' => $retailer->slug, 'recipe' => $campaign, 'item_count' => count($cart['items'])],
                ];
            }
            $bundle = [
                'title' => $occasion->bundle_title ?: $occasion->name.' bundle',
                'blurb' => $occasion->bundle_blurb,
                'recipe' => RecipePresenter::card($bundleRecipe),
                'buy_all' => $buyAll,
            ];
        }

        return view('occasions.show', [
            'seo' => [
                'title' => $occasion->seo_title ?: $occasion->name.' Cocktails and Drinks | GrabDrinks',
                'description' => $occasion->seo_description ?: 'Drinks for '.strtolower($occasion->name).' in Bali, with everything you need to buy in one tap.',
                'canonical' => route('occasions.show', $occasion->slug),
            ],
            'breadcrumbs' => $crumbs,
            'occasion' => ['name' => $occasion->name, 'slug' => $occasion->slug, 'intro' => $occasion->intro],
            'recipes' => $recipes,
            'bundle' => $bundle,
            'jsonLd' => [JsonLd::breadcrumbs($crumbs)],
        ]);
    }
}
