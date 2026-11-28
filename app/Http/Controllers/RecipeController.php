<?php

namespace App\Http\Controllers;

use App\Models\Recipe;
use App\Models\Retailer;
use App\Services\Offers\OfferResolver;
use App\Support\Money;
use App\Support\Seo\JsonLd;
use App\View\Presenters\BuyLinkPresenter;
use App\View\Presenters\ImagePresenter;
use App\View\Presenters\RecipePresenter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(): View
    {
        $recipes = Recipe::published()->forCards()->orderBy('title')->paginate(24)
            ->through(fn ($r) => RecipePresenter::card($r));

        return view('recipes.index', [
            'seo' => [
                'title' => 'All Cocktail and Mocktail Recipes | GrabDrinks',
                'description' => 'Every GrabDrinks recipe in one place: classics, highballs, Bali arak drinks, party batches and mocktails.',
                'canonical' => route('recipes.index'),
            ],
            'recipes' => $recipes,
            'breadcrumbs' => [['name' => 'Home', 'url' => route('home')], ['name' => 'Recipes', 'url' => route('recipes.index')]],
        ]);
    }

    public function show(Recipe $recipe, OfferResolver $resolver): View
    {
        $recipe->load(['spirit', 'occasions', 'lines.ingredient.defaultProduct', 'lines.product', 'related' => fn ($q) => $q->published()->with('spirit')]);
        $campaign = $recipe->slug;
        $resolved = $resolver->forRecipe($recipe);

        $lines = $recipe->lines->map(function ($line) use ($resolved, $campaign) {
            $res = $resolved[$line->id] ?? null;

            return [
                'id' => $line->id,
                'name' => $line->ingredient->name,
                'amount' => $line->amount !== null ? (float) $line->amount : null,
                'unit' => $line->unit,
                'display_amount' => $line->displayAmount(),
                'note' => $line->note,
                'is_optional' => (bool) $line->is_optional,
                'scalable' => $line->isScalable(),
                'ingredient_url' => $line->ingredient->is_buyable ? route('ingredients.show', $line->ingredient->slug) : null,
                'product_name' => $res?->product->name,
                'buy' => $res ? BuyLinkPresenter::chip($res->best, $campaign, 'ingredient_list', 'recipe_cta', $line->ingredient->slug) : null,
                'more_stores' => $res ? $res->more->map(fn ($o) => BuyLinkPresenter::chip($o, $campaign, 'more_stores', 'recipe_cta', $line->ingredient->slug))->all() : [],
            ];
        })->all();

        $buyAll = null;
        $cartRetailer = Retailer::active()->where('slug', config('grabdrinks.cart.primary_retailer'))->where('supports_cart_permalink', true)->first();
        if ($cartRetailer) {
            $cart = $resolver->cartItems($recipe, $cartRetailer);
            if ($cart['matched'] > 0) {
                $buyAll = [
                    'href' => route('go.cart', ['recipe' => $recipe->slug, 'r' => $campaign, 'p' => 'buy_all_button']),
                    'retailer_name' => $cartRetailer->name,
                    'matched' => $cart['matched'],
                    'lines' => $cart['lines'],
                    'total_label' => Money::idr($cart['total_idr']),
                    'ga' => ['retailer' => $cartRetailer->slug, 'recipe' => $campaign, 'item_count' => count($cart['items'])],
                ];
            }
        }

        $hero = ImagePresenter::hero($recipe->hero_image, $recipe->hero_meta, $recipe->hero_alt ?: $recipe->title);

        $crumbs = [['name' => 'Home', 'url' => route('home')]];
        if ($recipe->is_mocktail) {
            $crumbs[] = ['name' => 'Mocktails', 'url' => route('mocktails')];
        } elseif ($recipe->spirit) {
            $crumbs[] = ['name' => $recipe->spirit->name.' cocktails', 'url' => route('spirits.show', $recipe->spirit->slug)];
        } else {
            $crumbs[] = ['name' => 'Recipes', 'url' => route('recipes.index')];
        }
        $crumbs[] = ['name' => $recipe->title, 'url' => route('recipes.show', $recipe->slug)];

        $related = $recipe->related->take(3);
        if ($related->count() < 6) {
            $fill = Recipe::published()->forCards()->whereKeyNot($recipe->id)->whereNotIn('id', $related->pluck('id'))
                ->where(fn ($q) => $q->when($recipe->spirit_id, fn ($w) => $w->where('spirit_id', $recipe->spirit_id))
                    ->orWhereHas('occasions', fn ($o) => $o->whereIn('occasions.id', $recipe->occasions->pluck('id')))
                    ->orWhere('is_mocktail', $recipe->is_mocktail))
                ->orderByRaw('CASE WHEN spirit_id = ? THEN 0 ELSE 1 END', [$recipe->spirit_id ?? 0])
                ->take(6 - $related->count())->get();
            $related = $related->concat($fill);
        }
        $related->loadCount('lines');

        $faq = $recipe->faq ?? [];
        $jsonLd = array_values(array_filter([
            JsonLd::recipe($recipe, $lines, $hero ? [$hero['src']] : [asset('images/og-default.png')]),
            JsonLd::breadcrumbs($crumbs),
            JsonLd::faq($faq),
        ]));

        return view('recipes.show', [
            'seo' => [
                'title' => $recipe->displayTitle(),
                'description' => $recipe->seo_description ?: Str::limit($recipe->description, 155),
                'canonical' => route('recipes.show', $recipe->slug),
                'og_image' => $hero['src'] ?? null,
                'og_type' => 'article',
            ],
            'breadcrumbs' => $crumbs,
            'jsonLd' => $jsonLd,
            'recipe' => $recipe,
            'hero' => $hero,
            'color' => $recipe->color ?: '#C2410C',
            'meta' => [
                'prep' => $recipe->prep_minutes.' min',
                'difficulty' => $recipe->difficulty?->getLabel(),
                'servings' => $recipe->servings,
                'glass' => $recipe->glass,
                'method' => match ($recipe->method) { 'shake' => 'Shaken', 'stir' => 'Stirred', 'build' => 'Built in the glass', 'muddle' => 'Muddled', 'blend' => 'Blended', 'batch' => 'Big batch', default => null },
            ],
            'lines' => $lines,
            'hasBuyable' => collect($lines)->contains(fn ($l) => $l['buy'] !== null),
            'buyAll' => $buyAll,
            'stickyBar' => $buyAll
                ? ['label' => 'Get the ingredients', 'href' => route('go.cart', ['recipe' => $recipe->slug, 'r' => $campaign, 'p' => 'sticky_bar']), 'is_buy' => true,
                    'ga' => array_merge($buyAll['ga'], ['placement' => 'sticky_bar'])]
                : ['label' => 'Get the ingredients', 'href' => '#ingredients', 'is_buy' => false, 'ga' => null],
            'steps' => $recipe->steps ?? [],
            'tips' => $recipe->tips ?? [],
            'variations' => collect($recipe->variations ?? [])->map(fn ($v) => [
                'name' => $v['name'] ?? '', 'text' => $v['text'] ?? '',
                'url' => ! empty($v['recipe_id']) && ($slug = Recipe::published()->whereKey($v['recipe_id'])->value('slug')) ? route('recipes.show', $slug) : null,
            ])->all(),
            'faq' => $faq,
            'related' => RecipePresenter::cards($related),
            'spirit' => $recipe->spirit && ! $recipe->is_mocktail ? ['name' => $recipe->spirit->name, 'url' => route('spirits.show', $recipe->spirit->slug)] : null,
            'occasions' => $recipe->occasions->map(fn ($o) => ['name' => $o->name, 'url' => route('occasions.show', $o->slug)])->all(),
            'ga' => ['recipe' => $recipe->slug, 'base_spirit' => $recipe->is_mocktail ? 'none' : $recipe->spirit?->slug, 'occasion' => $recipe->occasions->first()?->slug],
        ]);
    }
}
