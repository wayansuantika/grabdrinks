<?php

namespace App\Models;

use App\Observers\ContentCacheObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[ObservedBy(ContentCacheObserver::class)]
class Occasion extends Model
{
    protected $guarded = ['id'];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function recipes(): BelongsToMany
    {
        return $this->belongsToMany(Recipe::class);
    }

    public function bundleRecipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class, 'bundle_recipe_id');
    }
}
