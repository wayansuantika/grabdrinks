<?php

namespace App\Models;

use App\Enums\Difficulty;
use App\Enums\RecipeStatus;
use App\Observers\ContentCacheObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

#[ObservedBy(ContentCacheObserver::class)]
class Recipe extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'steps' => 'array',
            'tips' => 'array',
            'variations' => 'array',
            'faq' => 'array',
            'hero_meta' => 'array',
            'is_mocktail' => 'boolean',
            'published_at' => 'datetime',
            'difficulty' => Difficulty::class,
            'status' => RecipeStatus::class,
        ];
    }

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function resolveRouteBinding($value, $field = null)
    {
        $query = $this->where($field ?? 'slug', $value);
        if (! auth()->user()?->is_admin) {
            $query->published();
        }

        return $query->firstOrFail();
    }

    public function spirit(): BelongsTo
    {
        return $this->belongsTo(Spirit::class);
    }

    public function lines(): HasMany
    {
        return $this->hasMany(RecipeIngredient::class)->orderBy('sort')->orderBy('id');
    }

    public function occasions(): BelongsToMany
    {
        return $this->belongsToMany(Occasion::class);
    }

    public function related(): BelongsToMany
    {
        return $this->belongsToMany(Recipe::class, 'recipe_related', 'recipe_id', 'related_recipe_id')
            ->withPivot('sort')->orderByPivot('sort');
    }

    public function clicks(): HasMany
    {
        return $this->hasMany(Click::class);
    }

    #[Scope]
    protected function published(Builder $q): void
    {
        $q->where('status', RecipeStatus::Published->value)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    #[Scope]
    protected function mocktails(Builder $q): void
    {
        $q->where('is_mocktail', true);
    }

    #[Scope]
    protected function cocktails(Builder $q): void
    {
        $q->where('is_mocktail', false);
    }

    #[Scope]
    protected function forCards(Builder $q): void
    {
        $q->with('spirit:id,name,slug')->withCount('lines');
    }

    #[Scope]
    protected function search(Builder $q, string $term): void
    {
        $term = trim($term);
        if ($term === '') {
            return;
        }
        $tokens = array_values(array_filter(preg_split('/\s+/', preg_replace('/[+\-><()~*"@]+/', ' ', $term))));

        if (DB::connection()->getDriverName() === 'mysql' && $tokens && collect($tokens)->every(fn ($t) => mb_strlen($t) >= 3)) {
            $q->whereFullText(['title', 'description', 'ingredients_text'],
                implode(' ', array_map(fn ($t) => '+'.$t.'*', $tokens)), ['mode' => 'boolean']);

            return;
        }

        foreach ($tokens ?: [$term] as $token) {
            $like = '%'.str_replace(['\\', '%', '_'], ['\\\\', '\%', '\_'], $token).'%';
            $q->where(fn (Builder $w) => $w->where('title', 'like', $like)
                ->orWhere('description', 'like', $like)
                ->orWhere('ingredients_text', 'like', $like));
        }
    }

    public function refreshIngredientsText(): void
    {
        $this->ingredients_text = $this->lines()->with('ingredient:id,name')->get()
            ->map(fn ($l) => $l->ingredient?->name)->filter()->implode(', ');
        $this->saveQuietly();
    }

    public function displayTitle(): string
    {
        return $this->seo_title ?: trim($this->title.' Recipe'.($this->seo_hook ? ' - '.$this->seo_hook : '')).' | GrabDrinks';
    }
}
