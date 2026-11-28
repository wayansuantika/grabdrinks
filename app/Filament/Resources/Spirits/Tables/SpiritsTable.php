<?php

namespace App\Filament\Resources\Spirits\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SpiritsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->withCount('recipes')->with('featuredProduct'))
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('slug'),
                TextColumn::make('recipes_count')->label('Recipes'),
                TextColumn::make('featuredProduct.name')->label('Featured bottle')->placeholder('-'),
            ])
            ->reorderable('sort')->defaultSort('sort')
            ->recordActions([EditAction::make()]);
    }
}
