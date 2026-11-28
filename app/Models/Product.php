<?php

namespace App\Models;

use App\Observers\ContentCacheObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy(ContentCacheObserver::class)]
class Product extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return ['is_alcoholic' => 'boolean', 'is_active' => 'boolean', 'image_meta' => 'array', 'abv' => 'decimal:1'];
    }

    public function ingredient(): BelongsTo
    {
        return $this->belongsTo(Ingredient::class);
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    public function eligibleOffers(): HasMany
    {
        return $this->hasMany(Offer::class)->eligible();
    }

    #[Scope]
    protected function active(Builder $q): void
    {
        $q->where('is_active', true);
    }

    public function imageUrl(?int $width = null): ?string
    {
        if (! $this->image) {
            return null;
        }
        if (str_starts_with($this->image, 'http')) {
            if ($width && str_contains($this->image, 'cdn.shopify.com')) {
                return $this->image.(str_contains($this->image, '?') ? '&' : '?').'width='.$width;
            }

            return $this->image;
        }

        return asset('storage/'.$this->image);
    }
}
