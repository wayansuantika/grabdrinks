<?php

namespace App\Models;

use App\Enums\IngredientType;
use App\Observers\ContentCacheObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy(ContentCacheObserver::class)]
class Ingredient extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['type' => IngredientType::class, 'is_buyable' => 'boolean'];
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function defaultProduct(): BelongsTo
    {
        return $this->belongsTo(Product::class, 'default_product_id');
    }

    public function substitutes(): BelongsToMany
    {
        return $this->belongsToMany(Ingredient::class, 'ingredient_substitutes', 'ingredient_id', 'substitute_id');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(RecipeIngredient::class);
    }

    #[Scope]
    protected function buyable(Builder $q): void
    {
        $q->where('is_buyable', true);
    }
}
