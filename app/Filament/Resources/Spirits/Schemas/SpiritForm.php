<?php

namespace App\Filament\Resources\Spirits\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class SpiritForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->columnSpanFull()->schema([
                TextInput::make('name')->required()->maxLength(60),
                TextInput::make('slug')->required()->maxLength(60)->alphaDash()->unique(ignoreRecord: true)->helperText('URL: /cocktails/{slug}'),
                Textarea::make('intro')->columnSpanFull()->rows(3),
                Select::make('featured_product_id')->label('Featured bottle')->relationship('featuredProduct', 'name')->searchable()->preload(),
                TextInput::make('sort')->numeric()->default(0),
                TextInput::make('seo_title')->maxLength(70),
                TextInput::make('seo_description')->maxLength(160),
            ]),
        ]);
    }
}
