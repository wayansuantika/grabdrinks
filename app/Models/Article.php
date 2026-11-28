<?php

namespace App\Models;

use App\Enums\ArticleType;
use App\Enums\RecipeStatus;
use App\Observers\ContentCacheObserver;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Attributes\Scope;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

#[ObservedBy(ContentCacheObserver::class)]
class Article extends Model
{
    protected $guarded = ['id'];

    protected function casts(): array
    {
        return [
            'type' => ArticleType::class,
            'status' => RecipeStatus::class,
            'body' => 'array',
            'hero_meta' => 'array',
            'published_at' => 'datetime',
        ];
    }

    #[Scope]
    protected function published(Builder $q): void
    {
        $q->where('status', RecipeStatus::Published->value)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function url(): string
    {
        return match ($this->type) {
            ArticleType::Guide => route('guides.show', $this->slug),
            ArticleType::Bar => route('bar.show', $this->slug),
            ArticleType::Page => url('/'.$this->slug),
        };
    }
}
