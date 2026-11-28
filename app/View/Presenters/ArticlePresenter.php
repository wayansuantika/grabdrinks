<?php

namespace App\View\Presenters;

use App\Models\Article;
use App\Models\Product;
use App\Models\Recipe;
use Illuminate\Support\Str;

class ArticlePresenter
{
    public static function blocks(Article $a, bool $withProducts = true): array
    {
        return collect($a->body ?? [])->map(function ($block) use ($a, $withProducts) {
            $d = $block['data'] ?? [];

            return match ($block['type'] ?? null) {
                'markdown' => ['type' => 'markdown', 'html' => Str::markdown((string) ($d['content'] ?? ''), ['html_input' => 'strip', 'allow_unsafe_links' => false])],
                'callout' => ['type' => 'callout', 'text' => (string) ($d['text'] ?? '')],
                'recipe_card' => ($r = Recipe::published()->forCards()->find($d['recipe_id'] ?? 0))
                    ? ['type' => 'recipe_card', 'recipe' => RecipePresenter::card($r)] : null,
                'product_card' => $withProducts && ($p = Product::active()->find($d['product_id'] ?? 0))
                    ? ['type' => 'product_card', 'headline' => $d['headline'] ?? null, 'product' => ProductPresenter::card($p, $a->slug, 'guide_card', 'product_card')] : null,
                default => null,
            };
        })->filter()->values()->all();
    }
}
