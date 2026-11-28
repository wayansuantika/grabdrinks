<?php

namespace App\View\Presenters;

use App\Models\Recipe;

class RecipePresenter
{
    public static function card(Recipe $r): array
    {
        return [
            'title' => $r->title,
            'url' => route('recipes.show', $r->slug),
            'description' => $r->description,
            'image' => ImagePresenter::hero($r->hero_image, $r->hero_meta, $r->hero_alt ?: $r->title),
            'color' => $r->color ?: '#C2410C',
            'glass' => $r->glass,
            'prep_minutes' => $r->prep_minutes,
            'difficulty_label' => $r->difficulty?->getLabel(),
            'spirit_name' => $r->is_mocktail ? null : $r->spirit?->name,
            'is_mocktail' => (bool) $r->is_mocktail,
            'ingredient_count' => $r->lines_count ?? ($r->relationLoaded('lines') ? $r->lines->count() : null),
        ];
    }

    public static function cards($recipes): array
    {
        return collect($recipes)->map(fn ($r) => self::card($r))->all();
    }
}
