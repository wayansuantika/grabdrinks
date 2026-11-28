<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function fields(): array
    {
        return [
            Select::make('ingredient_id')->label('Ingredient')->relationship('ingredient', 'name')->searchable()->preload()->required(),
            Grid::make(2)->schema([
                TextInput::make('name')->required()->maxLength(160)->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state, ?string $operation) => $operation !== 'edit' ? $set('slug', Str::slug((string) $state)) : null),
                TextInput::make('slug')->required()->maxLength(160)->unique('products', 'slug', ignoreRecord: true)->alphaDash(),
            ]),
            Grid::make(4)->schema([
                TextInput::make('brand')->maxLength(80),
                TextInput::make('size_ml')->label('Size (ml)')->numeric(),
                TextInput::make('abv')->label('ABV %')->numeric()->step(0.1)->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, $state) => $set('is_alcoholic', (float) $state > 0)),
                Toggle::make('is_alcoholic')->label('Alcoholic')->default(true)->inline(false),
            ]),
            TextInput::make('image')->label('Image URL')->url()->helperText('Shopify CDN image URL, or upload below.')
                ->visible(fn ($state) => blank($state) || str_starts_with((string) $state, 'http')),
            Textarea::make('description')->rows(2),
            Toggle::make('is_active')->label('Active')->default(true),
        ];
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema->components([Section::make()->schema(self::fields())->columnSpanFull()]);
    }
}
