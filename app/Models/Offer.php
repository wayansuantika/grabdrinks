<?php

namespace App\Models;

use App\Observers\ContentCacheObserver;
use App\Support\QueryString;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

#[ObservedBy(ContentCacheObserver::class)]
class Offer extends Model
{
    use HasFactory, SoftDeletes;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'in_stock' => 'boolean',
            'is_active' => 'boolean',
            'is_broken' => 'boolean',
            'last_checked_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Offer $o) {
            if (! $o->slug) {
                $base = Str::slug(($o->product?->slug ?? 'offer').'-'.($o->retailer?->slug ?? 'store'));
                $slug = $base;
                $i = 2;
                while (static::withTrashed()->where('slug', $slug)->exists()) {
                    $slug = $base.'-'.$i++;
                }
                $o->slug = $slug;
            }
        });
    }

    public function setUrlAttribute(?string $value): void
    {
        $this->attributes['url'] = $value === null ? null : QueryString::without(trim($value), 'utm_');
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function retailer(): BelongsTo
    {
        return $this->belongsTo(Retailer::class);
    }

    #[Scope]
    protected function eligible(Builder $q): void
    {
        $q->where('offers.is_active', true)
            ->where('offers.in_stock', true)
            ->where('offers.is_broken', false)
            ->whereHas('retailer', fn ($r) => $r->where('is_active', true))
            ->whereHas('product', fn ($p) => $p->where('is_active', true));
    }

    #[Scope]
    protected function needsAttention(Builder $q): void
    {
        $q->where(fn ($w) => $w->where('in_stock', false)->orWhere('is_broken', true)->orWhere('is_active', false));
    }

    #[Scope]
    protected function stale(Builder $q, int $days = 30): void
    {
        $q->where(fn ($w) => $w->whereNull('last_checked_at')->orWhere('last_checked_at', '<', now()->subDays($days)));
    }

    public function isEligible(): bool
    {
        return ! $this->trashed() && $this->is_active && $this->in_stock && ! $this->is_broken
            && $this->retailer?->is_active && $this->product?->is_active;
    }
}
