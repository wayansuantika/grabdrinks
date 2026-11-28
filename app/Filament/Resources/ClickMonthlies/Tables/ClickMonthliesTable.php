<?php

namespace App\Filament\Resources\ClickMonthlies\Tables;

use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ClickMonthliesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['retailer', 'recipe']))
            ->columns([
                TextColumn::make('month')->date('M Y')->sortable(),
                TextColumn::make('retailer.name')->placeholder('-'),
                TextColumn::make('recipe.title')->placeholder('-')->label('Recipe'),
                TextColumn::make('campaign')->searchable(),
                TextColumn::make('placement'),
                TextColumn::make('medium'),
                TextColumn::make('clicks')->sortable(),
                TextColumn::make('cart_clicks')->label('Buy all')->sortable(),
                TextColumn::make('fallbacks')->sortable(),
            ])
            ->defaultSort('month', 'desc')
            ->filters([
                SelectFilter::make('retailer')->relationship('retailer', 'name'),
            ]);
    }
}
