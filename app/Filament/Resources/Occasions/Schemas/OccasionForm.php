<?php

namespace App\Filament\Resources\Occasions\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OccasionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->columnSpanFull()->schema([
                TextInput::make('name')->required()->maxLength(60),
                TextInput::make('slug')->required()->maxLength(60)->alphaDash()->unique(ignoreRecord: true),
                Textarea::make('intro')->columnSpanFull()->rows(2),
                Select::make('recipes')->multiple()->relationship('recipes', 'title')->preload()->columnSpanFull(),
            ]),
            Section::make('Party bundle card')->columns(2)->columnSpanFull()->schema([
                Select::make('bundle_recipe_id')->label('Bundle recipe')->relationship('bundleRecipe', 'title')->preload()
                    ->helperText('Uses this recipe\'s Buy all cart.'),
                TextInput::make('bundle_title')->maxLength(80),
                TextInput::make('bundle_blurb')->maxLength(200)->columnSpanFull(),
            ]),
            Section::make('SEO')->columns(2)->columnSpanFull()->collapsed()->schema([
                TextInput::make('seo_title')->maxLength(70),
                TextInput::make('seo_description')->maxLength(160),
            ]),
        ]);
    }
}
