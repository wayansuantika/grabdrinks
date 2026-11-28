<?php

namespace App\Filament\Resources\Ingredients\Tables;

use App\Enums\IngredientType;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class IngredientsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('defaultProduct')->withCount(['products', 'lines']))
            ->columns([
                TextColumn::make('name')->searchable()->sortable(),
                TextColumn::make('type')->badge()->sortable(),
                IconColumn::make('is_buyable')->label('Buyable')->boolean(),
                TextColumn::make('defaultProduct.name')->label('Default bottle')->placeholder('-')->wrap(),
                TextColumn::make('products_count')->label('Bottles')->sortable(),
                TextColumn::make('lines_count')->label('Used in')->sortable()->suffix(' recipes'),
            ])
            ->defaultSort('name')
            ->filters([
                SelectFilter::make('type')->options(IngredientType::class),
                TernaryFilter::make('is_buyable')->label('Buyable'),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
