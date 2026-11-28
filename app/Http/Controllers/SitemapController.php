<?php

namespace App\Http\Controllers;

use App\Enums\ArticleType;
use App\Models\Article;
use App\Models\Ingredient;
use App\Models\Occasion;
use App\Models\Recipe;
use App\Models\Spirit;
use App\Services\PageCache;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Cache;

class SitemapController extends Controller
{
    public function __invoke(): Response
    {
        $xml = Cache::remember('sitemap:'.PageCache::version(), 3600, function () {
            $urls = collect([route('home'), route('recipes.index'), route('mocktails'), route('bar.index'), route('guides.index')])
                ->map(fn ($u) => ['loc' => $u, 'lastmod' => null]);

            $recipes = Recipe::published()->get(['slug', 'updated_at', 'spirit_id']);
            $urls = $urls->merge($recipes->map(fn ($r) => ['loc' => route('recipes.show', $r->slug), 'lastmod' => $r->updated_at]));

            $urls = $urls->merge(Spirit::whereHas('recipes', fn ($q) => $q->published())->get()
                ->map(fn ($s) => ['loc' => route('spirits.show', $s->slug), 'lastmod' => null]));
            $urls = $urls->merge(Occasion::whereHas('recipes', fn ($q) => $q->published())->get()
                ->map(fn ($o) => ['loc' => route('occasions.show', $o->slug), 'lastmod' => null]));
            $urls = $urls->merge(Ingredient::whereHas('lines.recipe', fn ($q) => $q->published())
                ->orWhereHas('products.offers', fn ($q) => $q->eligible())->get()
                ->map(fn ($i) => ['loc' => route('ingredients.show', $i->slug), 'lastmod' => $i->updated_at]));
            $urls = $urls->merge(Article::published()->whereIn('type', [ArticleType::Guide->value, ArticleType::Bar->value])->get()
                ->map(fn ($a) => ['loc' => $a->url(), 'lastmod' => $a->updated_at]));
            foreach (['about', 'disclosure', 'privacy', 'responsible-drinking'] as $p) {
                $urls->push(['loc' => url('/'.$p), 'lastmod' => null]);
            }

            $out = '<?xml version="1.0" encoding="UTF-8"?>'."\n".'<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">'."\n";
            foreach ($urls->unique('loc') as $u) {
                $out .= '  <url><loc>'.e($u['loc']).'</loc>'.($u['lastmod'] ? '<lastmod>'.$u['lastmod']->toAtomString().'</lastmod>' : '')."</url>\n";
            }

            return $out.'</urlset>'."\n";
        });

        return response($xml, 200, ['Content-Type' => 'application/xml; charset=UTF-8']);
    }
}
