<?php

namespace App\Filament\Resources\Articles\Schemas;

use App\Enums\ArticleType;
use App\Enums\RecipeStatus;
use App\Models\Product;
use App\Models\Recipe;
use Filament\Forms\Components\Builder;
use Filament\Forms\Components\Builder\Block;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\MarkdownEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class ArticleForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make()->columns(2)->columnSpanFull()->schema([
                Select::make('type')->options(ArticleType::class)->required()->default('guide'),
                TextInput::make('title')->required()->maxLength(140),
                TextInput::make('slug')->required()->maxLength(120)->alphaDash(),
                Select::make('status')->options(RecipeStatus::class)->default('draft')->required(),
                Textarea::make('excerpt')->maxLength(300)->columnSpanFull()->rows(2),
                FileUpload::make('hero_image')->image()->disk('public')->directory('articles'),
                TextInput::make('hero_alt')->maxLength(160),
                DateTimePicker::make('published_at')->default(now()),
            ]),
            Builder::make('body')->columnSpanFull()->blocks([
                Block::make('markdown')->label('Text')->schema([MarkdownEditor::make('content')->required()]),
                Block::make('recipe_card')->label('Recipe card')->schema([
                    Select::make('recipe_id')->label('Recipe')->options(fn () => Recipe::orderBy('title')->pluck('title', 'id'))->searchable()->required(),
                ]),
                Block::make('product_card')->label('Product card (Buy button)')->schema([
                    Select::make('product_id')->label('Product')->options(fn () => Product::orderBy('name')->pluck('name', 'id'))->searchable()->required(),
                    TextInput::make('headline'),
                ]),
                Block::make('callout')->schema([Textarea::make('text')->required()]),
            ]),
            Section::make('SEO')->columns(2)->columnSpanFull()->collapsed()->schema([
                TextInput::make('seo_title')->maxLength(70),
                TextInput::make('seo_description')->maxLength(160),
            ]),
        ]);
    }
}
