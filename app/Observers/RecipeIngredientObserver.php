<?php

namespace App\Observers;

use App\Models\RecipeIngredient;

class RecipeIngredientObserver
{
    public function saved(RecipeIngredient $line): void
    {
        $line->recipe?->refreshIngredientsText();
    }

    public function deleted(RecipeIngredient $line): void
    {
        $line->recipe?->refreshIngredientsText();
    }
}
