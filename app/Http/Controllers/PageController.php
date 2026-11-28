<?php

namespace App\Http\Controllers;

use App\Enums\ArticleType;
use App\Models\Article;
use App\View\Presenters\ArticlePresenter;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PageController extends Controller
{
    public function __invoke(Request $request): View
    {
        $slug = $request->route()->defaults['slug'];
        $article = Article::published()->where('type', ArticleType::Page->value)->where('slug', $slug)->firstOrFail();

        return view('pages.show', [
            'seo' => [
                'title' => $article->seo_title ?: $article->title.' | GrabDrinks',
                'description' => $article->seo_description ?: $article->excerpt,
                'canonical' => url('/'.$slug),
            ],
            'breadcrumbs' => [['name' => 'Home', 'url' => route('home')], ['name' => $article->title, 'url' => url('/'.$slug)]],
            'article' => ['title' => $article->title, 'excerpt' => $article->excerpt, 'published_at' => $article->published_at, 'updated_at' => $article->updated_at],
            'blocks' => ArticlePresenter::blocks($article, withProducts: false),
        ]);
    }
}
