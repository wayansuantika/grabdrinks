<?php

namespace App\Filament\Resources\Retailers\Tables;

use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Table;

class RetailersTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->withCount('offers'))
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('base_domain'),
                TextColumn::make('link_type')->badge(),
                IconColumn::make('supports_cart_permalink')->label('Cart')->boolean(),
                TextColumn::make('priority')->sortable(),
                ToggleColumn::make('is_active')->label('Active'),
                TextColumn::make('offers_count')->label('Offers'),
                TextColumn::make('clicks')->label('Clicks 30d')
                    ->state(fn ($record) => \App\Models\Click::where('retailer_id', $record->id)->where('clicked_at', '>=', now()->subDays(30))->count()),
            ])
            ->defaultSort('priority')
            ->recordActions([EditAction::make()]);
    }
}
