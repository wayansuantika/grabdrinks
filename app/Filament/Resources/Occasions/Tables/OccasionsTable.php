<?php

namespace App\Filament\Resources\Occasions\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class OccasionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->withCount('recipes')->with('bundleRecipe'))
            ->columns([
                TextColumn::make('name'),
                TextColumn::make('recipes_count')->label('Recipes'),
                TextColumn::make('bundleRecipe.title')->label('Bundle')->placeholder('-'),
            ])
            ->reorderable('sort')->defaultSort('sort')
            ->recordActions([EditAction::make()]);
    }
}
