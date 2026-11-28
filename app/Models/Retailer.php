<?php

namespace App\Models;

use App\Enums\LinkType;
use App\Observers\ContentCacheObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[ObservedBy(ContentCacheObserver::class)]
class Retailer extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'extra_params' => 'array',
            'link_type' => LinkType::class,
            'affiliate_keeps_utm' => 'boolean',
            'supports_cart_permalink' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function offers(): HasMany
    {
        return $this->hasMany(Offer::class);
    }

    #[Scope]
    protected function active(Builder $q): void
    {
        $q->where('is_active', true);
    }
}
