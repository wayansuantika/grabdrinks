<?php

namespace App\Http\Controllers;

use App\Models\Spirit;
use App\Support\Seo\JsonLd;
use App\View\Presenters\ProductPresenter;
use App\View\Presenters\RecipePresenter;
use Illuminate\View\View;

class SpiritController extends Controller
{
    public function __invoke(Spirit $spirit): View
    {
        $recipes = $spirit->recipes()->published()->cocktails()->forCards()->orderBy('title')->paginate(24)
            ->through(fn ($r) => RecipePresenter::card($r));
        $crumbs = [['name' => 'Home', 'url' => route('home')], ['name' => $spirit->name.' cocktails', 'url' => route('spirits.show', $spirit->slug)]];

        return view('spirits.show', [
            'seo' => [
                'title' => $spirit->seo_title ?: $spirit->name.' Cocktails - Easy Recipes | GrabDrinks',
                'description' => $spirit->seo_description ?: 'Easy '.strtolower($spirit->name).' cocktail recipes for Bali, with the bottles you need one tap away.',
                'canonical' => route('spirits.show', $spirit->slug),
            ],
            'breadcrumbs' => $crumbs,
            'spirit' => ['name' => $spirit->name, 'slug' => $spirit->slug, 'intro' => $spirit->intro],
            'recipes' => $recipes,
            'featured' => $spirit->featuredProduct ? ProductPresenter::card($spirit->featuredProduct, 'cocktails-'.$spirit->slug, 'hub_card', 'featured_bottle') : null,
            'otherSpirits' => Spirit::whereKeyNot($spirit->id)->orderBy('sort')->get()->map(fn ($s) => ['name' => $s->name, 'url' => route('spirits.show', $s->slug)])->all(),
            'jsonLd' => [JsonLd::breadcrumbs($crumbs), JsonLd::itemList(collect($recipes->items())->pluck('url')->all())],
        ]);
    }
}
