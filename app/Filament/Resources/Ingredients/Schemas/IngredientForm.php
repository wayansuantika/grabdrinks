<?php

namespace App\Filament\Resources\Ingredients\Schemas;

use App\Enums\IngredientType;
use App\Models\Ingredient;
use App\Models\Product;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class IngredientForm
{
    public static function fields(bool $withDefaultProduct = true): array
    {
        return array_values(array_filter([
            Grid::make(2)->schema([
                TextInput::make('name')->required()->maxLength(120)->live(onBlur: true)
                    ->afterStateUpdated(fn (Set $set, ?string $state, ?string $operation) => $operation !== 'edit' ? $set('slug', Str::slug((string) $state)) : null),
                TextInput::make('slug')->required()->maxLength(120)->unique('ingredients', 'slug', ignoreRecord: true)->alphaDash(),
            ]),
            Grid::make(2)->schema([
                Select::make('type')->options(IngredientType::class)->required()->default('spirit'),
                Toggle::make('is_buyable')->label('Buyable')->default(true)->inline(false)
                    ->helperText('Off for fresh lime, mint and pantry items: never shows a Buy chip.'),
            ]),
            $withDefaultProduct ? Select::make('default_product_id')->label('Default bottle')
                ->options(fn (?Ingredient $record) => $record ? Product::where('ingredient_id', $record->id)->pluck('name', 'id') : [])
                ->helperText('Used on recipe lines that have no preferred bottle.') : null,
            $withDefaultProduct ? Select::make('substitutes')->multiple()->relationship('substitutes', 'name',
                modifyQueryUsing: fn ($query, ?Ingredient $record) => $record ? $query->whereKeyNot($record->id) : $query)->preload() : null,
            Textarea::make('description')->rows(3),
            $withDefaultProduct ? Grid::make(2)->schema([
                TextInput::make('seo_title')->maxLength(70),
                TextInput::make('seo_description')->maxLength(160),
            ]) : null,
        ]));
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema->components([Section::make()->schema(self::fields())->columnSpanFull()]);
    }
}
