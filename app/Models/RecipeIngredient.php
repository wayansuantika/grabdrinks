<?php

namespace App\Models;

use App\Observers\ContentCacheObserver;
use App\Observers\RecipeIngredientObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[ObservedBy([RecipeIngredientObserver::class, ContentCacheObserver::class])]
class RecipeIngredient extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['amount' => 'decimal:2', 'is_optional' => 'boolean'];
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function isScalable(): bool
    {
        return $this->amount !== null && $this->amount_text === null;
    }

    public function displayAmount(float $factor = 1): string
    {
        if ($this->amount_text) {
            return $this->amount_text;
        }
        if ($this->amount === null) {
            return '';
        }
        $n = (float) $this->amount * $factor;
        $num = rtrim(rtrim(number_format($n, 2, '.', ''), '0'), '.');
        $unit = $this->unit;
        if ($unit && $unit !== 'ml' && $n != 1 && ! in_array($unit, ['ml'], true)) {
            $unit = match ($unit) {
                'dash' => 'dashes', 'leaf' => 'leaves', 'pinch' => 'pinches', 'barspoon' => 'barspoons',
                'piece' => '', default => $unit.'s',
            };
        } elseif ($unit === 'piece') {
            $unit = '';
        }

        return trim($num.' '.$unit);
    }
}
