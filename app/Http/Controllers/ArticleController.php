<?php

namespace App\Http\Controllers;

use App\Enums\ArticleType;
use App\Models\Article;
use App\Support\Seo\JsonLd;
use App\View\Presenters\ArticlePresenter;
use App\View\Presenters\ImagePresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $type = ArticleType::from($request->route()->defaults['type']);
        $label = $type === ArticleType::Bar ? 'Bar basics' : 'Guides';
        $url = $type === ArticleType::Bar ? route('bar.index') : route('guides.index');

        return view('articles.index', [
            'seo' => [
                'title' => $label.' | GrabDrinks',
                'description' => $type === ArticleType::Bar
                    ? 'Glassware, tools and techniques to make better drinks at home or in the villa.'
                    : 'Drink guides for Bali: sunset cocktails, party planning and more.',
                'canonical' => $url,
            ],
            'type' => $type->value,
            'label' => $label,
            'breadcrumbs' => [['name' => 'Home', 'url' => route('home')], ['name' => $label, 'url' => $url]],
            'articles' => Article::published()->where('type', $type->value)->latest('published_at')->paginate(24)
                ->through(fn ($a) => ['title' => $a->title, 'url' => $a->url(), 'excerpt' => $a->excerpt,
                    'image' => ImagePresenter::hero($a->hero_image, $a->hero_meta, $a->hero_alt ?: $a->title)]),
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        $type = ArticleType::from($request->route()->defaults['type']);
        $article = Article::published()->where('type', $type->value)->where('slug', $slug)->firstOrFail();
        $label = $type === ArticleType::Bar ? 'Bar basics' : 'Guides';
        $crumbs = [
            ['name' => 'Home', 'url' => route('home')],
            ['name' => $label, 'url' => $type === ArticleType::Bar ? route('bar.index') : route('guides.index')],
            ['name' => $article->title, 'url' => $article->url()],
        ];

        return view('articles.show', [
            'seo' => [
                'title' => $article->seo_title ?: $article->title.' | GrabDrinks',
                'description' => $article->seo_description ?: $article->excerpt,
                'canonical' => $article->url(),
                'og_type' => 'article',
            ],
            'breadcrumbs' => $crumbs,
            'article' => ['title' => $article->title, 'excerpt' => $article->excerpt, 'published_at' => $article->published_at],
            'hero' => ImagePresenter::hero($article->hero_image, $article->hero_meta, $article->hero_alt ?: $article->title),
            'blocks' => ArticlePresenter::blocks($article),
            'related' => Article::published()->where('type', $type->value)->whereKeyNot($article->id)->latest('published_at')->take(3)->get()
                ->map(fn ($a) => ['title' => $a->title, 'url' => $a->url()])->all(),
            'jsonLd' => [JsonLd::article($article->title, $article->excerpt, $article->url(), $article->published_at, $article->updated_at), JsonLd::breadcrumbs($crumbs)],
        ]);
    }
}
