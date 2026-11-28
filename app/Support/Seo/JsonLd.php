<?php

namespace App\Support\Seo;

use App\Models\Recipe;

class JsonLd
{
    public static function organization(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'Organization',
            'name' => config('grabdrinks.site_name'),
            'url' => route('home'),
            'logo' => asset('favicon.svg'),
        ];
    }

    public static function website(): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'WebSite',
            'name' => config('grabdrinks.site_name'),
            'url' => route('home'),
            'potentialAction' => [
                '@type' => 'SearchAction',
                'target' => ['@type' => 'EntryPoint', 'urlTemplate' => route('search').'?q={search_term_string}'],
                'query-input' => 'required name=search_term_string',
            ],
        ];
    }

    /** @param list<array{display_amount:string,name:string,is_optional:bool}> $lines */
    public static function recipe(Recipe $r, array $lines, array $images): array
    {
        $occasions = $r->relationLoaded('occasions') ? $r->occasions->pluck('name')->all() : [];

        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Recipe',
            'name' => $r->title,
            'description' => $r->description,
            'image' => $images ?: null,
            'author' => ['@type' => 'Organization', 'name' => config('grabdrinks.site_name'), 'url' => route('home')],
            'datePublished' => $r->published_at?->toIso8601String(),
            'dateModified' => $r->updated_at?->toIso8601String(),
            'prepTime' => 'PT'.$r->prep_minutes.'M',
            'totalTime' => 'PT'.$r->prep_minutes.'M',
            'recipeYield' => $r->servings.' '.($r->servings === 1 ? 'serving' : 'servings'),
            'recipeCategory' => $r->is_mocktail ? 'Mocktail' : 'Cocktail',
            'recipeCuisine' => 'Cocktail',
            'keywords' => implode(', ', array_filter([
                $r->title, $r->spirit ? $r->spirit->name.' cocktail' : null, ...$occasions,
            ])),
            'recipeIngredient' => array_map(
                fn ($l) => trim($l['display_amount'].' '.$l['name']).($l['is_optional'] ? ' (optional)' : ''), $lines),
            'recipeInstructions' => array_values(array_map(
                fn ($text, $i) => ['@type' => 'HowToStep', 'position' => $i + 1, 'text' => $text],
                $r->steps ?? [], array_keys($r->steps ?? []))),
        ], fn ($v) => $v !== null && $v !== '');
    }

    /** @param list<array{name:string,url:string}> $crumbs */
    public static function breadcrumbs(array $crumbs): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'BreadcrumbList',
            'itemListElement' => array_values(array_map(fn ($c, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'name' => $c['name'], 'item' => $c['url'],
            ], $crumbs, array_keys($crumbs))),
        ];
    }

    /** @param list<array{question:string,answer:string}> $faq */
    public static function faq(array $faq): ?array
    {
        if (! $faq) {
            return null;
        }

        return [
            '@context' => 'https://schema.org',
            '@type' => 'FAQPage',
            'mainEntity' => array_map(fn ($f) => [
                '@type' => 'Question', 'name' => $f['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
            ], $faq),
        ];
    }

    public static function article(string $title, ?string $description, string $url, $published, $modified): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'Article',
            'headline' => $title,
            'description' => $description,
            'mainEntityOfPage' => $url,
            'datePublished' => $published?->toIso8601String(),
            'dateModified' => $modified?->toIso8601String(),
            'author' => ['@type' => 'Organization', 'name' => config('grabdrinks.site_name')],
            'publisher' => ['@type' => 'Organization', 'name' => config('grabdrinks.site_name')],
        ]);
    }

    /** @param list<string> $urls */
    public static function itemList(array $urls): array
    {
        return [
            '@context' => 'https://schema.org',
            '@type' => 'ItemList',
            'itemListElement' => array_values(array_map(fn ($u, $i) => [
                '@type' => 'ListItem', 'position' => $i + 1, 'url' => $u,
            ], $urls, array_keys($urls))),
        ];
    }
}
