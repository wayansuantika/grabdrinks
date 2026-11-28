<?php

namespace App\Http\Controllers;

use App\Enums\Difficulty;
use App\Models\Ingredient;
use App\Models\Recipe;
use App\Models\Spirit;
use App\View\Presenters\RecipePresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class SearchController extends Controller
{
    public function __invoke(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $filters = [
            'spirit' => is_string($request->query('spirit')) && $request->query('spirit') !== '' ? $request->query('spirit') : null,
            'have' => array_values(array_filter((array) $request->query('have', []), 'is_string')),
            'match' => $request->query('match') === 'only' ? 'only' : 'all',
            'max_time' => $request->integer('max_time') ?: null,
            'difficulty' => Difficulty::tryFrom((string) $request->query('difficulty'))?->value,
            'type' => in_array($request->query('type'), ['cocktail', 'mocktail'], true) ? $request->query('type') : null,
        ];

        $query = Recipe::published()->forCards()->search($q)
            ->when($filters['spirit'], fn ($w, $s) => $w->whereHas('spirit', fn ($sp) => $sp->where('slug', $s)))
            ->when($filters['max_time'], fn ($w, $t) => $w->where('prep_minutes', '<=', $t))
            ->when($filters['difficulty'], fn ($w, $d) => $w->where('difficulty', $d))
            ->when($filters['type'] === 'mocktail', fn ($w) => $w->where('is_mocktail', true))
            ->when($filters['type'] === 'cocktail', fn ($w) => $w->where('is_mocktail', false));

        if ($filters['have']) {
            if ($filters['match'] === 'only') {
                $pantry = config('grabdrinks.search.assumed_pantry_types');
                $query->whereDoesntHave('lines', fn ($l) => $l->where('is_optional', false)
                    ->whereHas('ingredient', fn ($i) => $i->whereNotIn('slug', $filters['have'])->whereNotIn('type', $pantry)));
            } else {
                foreach ($filters['have'] as $slug) {
                    $query->whereHas('lines.ingredient', fn ($i) => $i->where('slug', $slug));
                }
            }
        }

        $results = $query->orderBy('title')->paginate(config('grabdrinks.search.per_page'))->withQueryString();
        $total = $results->total();
        $results->through(fn ($r) => RecipePresenter::card($r));

        return view('search.index', [
            'seo' => ['title' => ($q !== '' ? 'Search: '.$q : 'Find a drink').' | GrabDrinks', 'description' => 'Search GrabDrinks recipes by name, spirit or what you already have.', 'canonical' => route('search'), 'robots' => 'noindex,follow'],
            'q' => $q,
            'filters' => $filters,
            'options' => [
                'spirits' => Spirit::orderBy('sort')->get(['slug', 'name'])->toArray(),
                'ingredients' => Ingredient::whereHas('lines.recipe', fn ($r) => $r->published())->orderBy('name')->get()
                    ->map(fn ($i) => ['slug' => $i->slug, 'name' => $i->name, 'type_label' => $i->type->getLabel()])->all(),
                'difficulties' => collect(Difficulty::cases())->map(fn ($d) => ['value' => $d->value, 'label' => $d->getLabel()])->all(),
                'times' => [2, 5, 10, 15, 30],
            ],
            'results' => $results,
            'total' => $total,
            'hasQuery' => $q !== '' || $filters['spirit'] || $filters['have'] || $filters['max_time'] || $filters['difficulty'] || $filters['type'],
        ]);
    }
}
