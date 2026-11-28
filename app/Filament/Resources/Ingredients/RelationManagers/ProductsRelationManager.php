<?php

namespace App\Filament\Resources\Ingredients\RelationManagers;

use App\Filament\Resources\Products\ProductResource;
use App\Filament\Resources\Products\Schemas\ProductForm;
use Filament\Actions\CreateAction;
use Filament\Actions\EditAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProductsRelationManager extends RelationManager
{
    protected static string $relationship = 'products';

    protected static ?string $title = 'Bottles';

    public function form(Schema $schema): Schema
    {
        return $schema->components(array_slice(ProductForm::fields(), 1))->columns(1);
    }

    public function table(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')->searchable(),
                TextColumn::make('size_ml')->suffix(' ml'),
            ])
            ->headerActions([CreateAction::make()])
            ->recordActions([
                EditAction::make()->url(fn ($record) => ProductResource::getUrl('edit', ['record' => $record])),
            ]);
    }
}
