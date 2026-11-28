<?php

namespace App\Filament\Widgets;

use App\Models\Recipe;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class TopRecipesTable extends TableWidget
{
    protected static ?int $sort = 3;

    protected static ?string $heading = 'Top recipes by Buy clicks (30 days)';

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        $since = now()->subDays(30);

        return $table
            ->query(Recipe::query()
                ->whereHas('clicks', fn ($q) => $q->where('clicked_at', '>=', $since))
                ->withCount([
                    'clicks as clicks_30d' => fn ($q) => $q->where('clicked_at', '>=', $since),
                    'clicks as cart_30d' => fn ($q) => $q->where('clicked_at', '>=', $since)->where('outcome', 'cart'),
                ])
                ->orderByDesc('clicks_30d'))
            ->paginated([10])
            ->columns([
                TextColumn::make('title'),
                TextColumn::make('clicks_30d')->label('Buy clicks'),
                TextColumn::make('cart_30d')->label('Buy all clicks'),
            ]);
    }
}
