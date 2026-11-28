<?php

namespace App\Http\Controllers;

use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;
use App\Support\Seo\JsonLd;
use App\View\Presenters\ProductPresenter;
use App\View\Presenters\RecipePresenter;
use Illuminate\View\View;

class IngredientController extends Controller
{
    public function __invoke(string $slug): View
    {
        $focus = null;
        $ingredient = Ingredient::where('slug', $slug)->first();
        if (! $ingredient) {
            $focus = Product::active()->where('slug', $slug)->with('ingredient')->firstOrFail();
            $ingredient = $focus->ingredient;
        }

        $campaign = 'ingredients-'.$ingredient->slug;
        $products = $ingredient->products()->active()->get()
            ->sortBy(fn ($p) => $focus && $p->id === $focus->id ? 0 : ($p->id === $ingredient->default_product_id ? 1 : 2))
            ->map(fn ($p) => ProductPresenter::card($p, $campaign, 'ingredient_page', 'product_card', 'cheapest'))->values()->all();

        $recipes = Recipe::published()->forCards()
            ->whereHas('lines', fn ($q) => $q->where('ingredient_id', $ingredient->id))
            ->orderBy('title')->get();

        $title = $focus ? $focus->name : $ingredient->name;
        $crumbs = [['name' => 'Home', 'url' => route('home')], ['name' => $ingredient->name, 'url' => route('ingredients.show', $ingredient->slug)]];

        return view('ingredients.show', [
            'seo' => [
                'title' => $ingredient->seo_title ?: 'What Can I Make With '.$title.'? Recipes and Where to Buy | GrabDrinks',
                'description' => $ingredient->seo_description ?: 'Cocktails you can make with '.$title.', plus where to buy it in Bali.',
                'canonical' => route('ingredients.show', $focus ? $focus->slug : $ingredient->slug),
            ],
            'breadcrumbs' => $crumbs,
            'ingredient' => [
                'name' => $ingredient->name, 'slug' => $ingredient->slug,
                'type_label' => $ingredient->type->getLabel(), 'description' => $ingredient->description,
                'is_buyable' => $ingredient->is_buyable,
            ],
            'heading' => $title,
            'focusProduct' => $focus ? ($products[0] ?? null) : null,
            'products' => $products,
            'recipes' => RecipePresenter::cards($recipes),
            'substitutes' => $ingredient->substitutes->map(fn ($s) => ['name' => $s->name, 'url' => route('ingredients.show', $s->slug)])->all(),
            'jsonLd' => [JsonLd::breadcrumbs($crumbs)],
        ]);
    }
}
