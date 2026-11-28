<?php

namespace App\Filament\Resources\Products\Tables;

use App\Enums\IngredientType;
use App\Models\Product;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ProductsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('ingredient')
                ->withCount(['offers', 'offers as eligible_offers_count' => fn ($o) => $o->eligible()])
                ->withMin('offers', 'price_idr'))
            ->columns([
                ImageColumn::make('image')->label('')->state(fn (Product $p) => $p->imageUrl(80))->square()->size(40),
                TextColumn::make('name')->searchable()->sortable()->wrap(),
                TextColumn::make('ingredient.name')->sortable(),
                TextColumn::make('size_ml')->label('Size')->suffix(' ml')->sortable(),
                TextColumn::make('eligible_offers_count')->label('In stock offers')->badge()
                    ->color(fn ($state) => $state > 0 ? 'success' : 'danger'),
                TextColumn::make('offers_min_price_idr')->label('From')
                    ->formatStateUsing(fn ($state) => $state ? 'Rp'.number_format($state, 0, ',', '.') : null),
            ])
            ->defaultSort('name')
            ->filters([
                SelectFilter::make('ingredient_type')->label('Ingredient type')->options(IngredientType::class)
                    ->query(fn ($query, array $data) => $data['value'] ? $query->whereHas('ingredient', fn ($i) => $i->where('type', $data['value'])) : $query),
                Filter::make('no_offer')->label('No in-stock offer')
                    ->query(fn ($query) => $query->whereDoesntHave('offers', fn ($o) => $o->eligible())),
            ])
            ->recordActions([EditAction::make()])
            ->toolbarActions([BulkActionGroup::make([DeleteBulkAction::make()])]);
    }
}
