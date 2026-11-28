<?php

namespace App\Http\Controllers;

use App\Enums\ArticleType;
use App\Models\Article;
use App\Models\Occasion;
use App\Models\Recipe;
use App\Models\Spirit;
use App\Support\Seo\JsonLd;
use App\View\Presenters\ImagePresenter;
use App\View\Presenters\RecipePresenter;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        return view('home', [
            'seo' => [
                'title' => 'GrabDrinks - Cocktail and Mocktail Recipes for Bali, With the Bottles to Buy',
                'description' => 'Easy cocktail and mocktail recipes made for Bali sunsets and villa parties. Every recipe links straight to the bottles you need.',
                'canonical' => route('home'),
            ],
            'featured' => RecipePresenter::cards(Recipe::published()->cocktails()->forCards()->latest('published_at')->take(12)->get()),
            'spirits' => Spirit::withCount(['recipes' => fn ($q) => $q->published()])->orderBy('sort')->get()
                ->map(fn ($s) => ['name' => $s->name, 'slug' => $s->slug, 'url' => route('spirits.show', $s->slug), 'count' => $s->recipes_count])->all(),
            'occasions' => Occasion::orderBy('sort')->get()
                ->map(fn ($o) => ['name' => $o->name, 'slug' => $o->slug, 'intro' => $o->intro, 'url' => route('occasions.show', $o->slug)])->all(),
            'mocktails' => RecipePresenter::cards(Recipe::published()->mocktails()->forCards()->latest('published_at')->take(6)->get()),
            'guides' => Article::published()->where('type', ArticleType::Guide->value)->latest('published_at')->take(3)->get()
                ->map(fn ($a) => ['title' => $a->title, 'url' => $a->url(), 'excerpt' => $a->excerpt,
                    'image' => ImagePresenter::hero($a->hero_image, $a->hero_meta, $a->hero_alt ?: $a->title)])->all(),
            'jsonLd' => [JsonLd::organization(), JsonLd::website()],
        ]);
    }
}
