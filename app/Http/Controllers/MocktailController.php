<?php

namespace App\Http\Controllers;

use App\Enums\IngredientType;
use App\Models\Product;
use App\Models\Recipe;
use App\Support\Seo\JsonLd;
use App\View\Presenters\ProductPresenter;
use App\View\Presenters\RecipePresenter;
use Illuminate\View\View;

class MocktailController extends Controller
{
    public function __invoke(): View
    {
        $recipes = Recipe::published()->mocktails()->forCards()->orderBy('title')->paginate(24)
            ->through(fn ($r) => RecipePresenter::card($r));

        $essentials = Product::active()->where('is_alcoholic', false)
            ->whereHas('ingredient', fn ($q) => $q->whereIn('type', [IngredientType::Mixer->value, IngredientType::Syrup->value, IngredientType::Tool->value]))
            ->whereHas('offers', fn ($q) => $q->eligible())
            ->take(6)->get()
            ->map(fn ($p) => ProductPresenter::card($p, 'mocktails', 'hub_card', 'product_card'))->all();

        $crumbs = [['name' => 'Home', 'url' => route('home')], ['name' => 'Mocktails', 'url' => route('mocktails')]];

        return view('mocktails.index', [
            'seo' => [
                'title' => 'Mocktail Recipes - Alcohol-Free Drinks for Bali | GrabDrinks',
                'description' => 'Fresh, alcohol-free drinks for hot Bali days: virgin mojitos, ginger fizzes and more.',
                'canonical' => route('mocktails'),
            ],
            'breadcrumbs' => $crumbs,
            'intro' => 'Zero-proof, full flavour. Fresh lime, ginger and good mixers do the heavy lifting in these alcohol-free drinks built for long, hot afternoons.',
            'recipes' => $recipes,
            'essentials' => $essentials,
            'jsonLd' => [JsonLd::breadcrumbs($crumbs)],
        ]);
    }
}
