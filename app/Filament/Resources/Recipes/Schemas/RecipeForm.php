<?php

namespace App\Filament\Resources\Recipes\Schemas;

use App\Enums\Difficulty;
use App\Enums\RecipeStatus;
use App\Models\Ingredient;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\RecipeIngredient;
use App\Services\Offers\OfferResolver;
use App\Support\Money;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Tabs;
use Filament\Schemas\Components\Tabs\Tab;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class RecipeForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Tabs::make('Recipe')->columnSpanFull()->persistTabInQueryString()->tabs([
                Tab::make('Basics')->schema([
                    Grid::make(2)->schema([
                        TextInput::make('title')->required()->maxLength(120)->live(onBlur: true)
                            ->afterStateUpdated(fn (Set $set, ?string $state, string $operation) => $operation === 'create' ? $set('slug', Str::slug((string) $state)) : null),
                        TextInput::make('slug')->required()->maxLength(120)->unique(ignoreRecord: true)->alphaDash(),
                    ]),
                    Textarea::make('description')->label('One-line description')->required()->maxLength(300)->rows(2),
                    Textarea::make('intro')->label('Intro (answer the search in 2 sentences)')->rows(3),
                    Grid::make(3)->schema([
                        Toggle::make('is_mocktail')->label('Mocktail')->live(),
                        Select::make('spirit_id')->label('Base spirit')->relationship('spirit', 'name')->preload()
                            ->hidden(fn (Get $get) => (bool) $get('is_mocktail')),
                        Select::make('occasions')->multiple()->relationship('occasions', 'name')->preload(),
                    ]),
                    Grid::make(4)->schema([
                        Select::make('difficulty')->options(Difficulty::class)->default('easy')->required(),
                        Select::make('method')->options(collect(['shake', 'stir', 'build', 'muddle', 'blend', 'batch'])->mapWithKeys(fn ($m) => [$m => ucfirst($m)])),
                        TextInput::make('prep_minutes')->label('Prep (min)')->numeric()->required()->minValue(1)->default(3),
                        TextInput::make('servings')->numeric()->required()->minValue(1)->default(1),
                    ]),
                    Grid::make(3)->schema([
                        TextInput::make('glass')->maxLength(60),
                        Select::make('status')->options(RecipeStatus::class)->default('draft')->required(),
                        DateTimePicker::make('published_at')->default(now()),
                    ]),
                ]),
                Tab::make('Photo')->schema([
                    FileUpload::make('hero_image')->image()->disk('public')->directory('recipes')->maxSize(8192)
                        ->helperText('At least 1200 px wide. WebP versions are generated automatically.'),
                    TextInput::make('hero_alt')->label('Alt text')->maxLength(160)->requiredWith('hero_image'),
                    TextInput::make('color')->label('Placeholder colour')->type('color')
                        ->helperText('Used as the background until a photo is uploaded.'),
                ]),
                Tab::make('Ingredients')->schema([
                    Repeater::make('lines')->relationship()->orderColumn('sort')->reorderableWithDragAndDrop()
                        ->collapsible()->cloneable()->defaultItems(0)->addActionLabel('Add ingredient')
                        ->itemLabel(fn (array $state) => trim(($state['amount_text'] ?? '') ?: (isset($state['amount']) && $state['amount'] !== '' ? rtrim(rtrim(number_format((float) $state['amount'], 2, '.', ''), '0'), '.').' '.($state['unit'] ?? '') : ''))
                            .' '.(Ingredient::find($state['ingredient_id'] ?? 0)?->name ?? 'New ingredient'))
                        ->schema([
                            Grid::make(6)->schema([
                                Select::make('ingredient_id')->label('Ingredient')->relationship('ingredient', 'name')
                                    ->searchable()->preload()->required()->live()->columnSpan(2)
                                    ->createOptionForm(\App\Filament\Resources\Ingredients\Schemas\IngredientForm::fields(withDefaultProduct: false)),
                                TextInput::make('amount')->numeric()->step(0.25),
                                Select::make('unit')->options(collect(config('grabdrinks.units'))->mapWithKeys(fn ($u) => [$u => $u])),
                                TextInput::make('amount_text')->label('Text instead')->placeholder('Top up')->maxLength(40)->columnSpan(2),
                            ]),
                            Grid::make(6)->schema([
                                Select::make('product_id')->label('Preferred bottle')->columnSpan(2)
                                    ->options(fn (Get $get) => Product::where('ingredient_id', $get('ingredient_id'))->pluck('name', 'id'))
                                    ->helperText("Leave empty to use the ingredient's default bottle.")->live(),
                                TextInput::make('note')->maxLength(120)->columnSpan(2),
                                Toggle::make('is_optional')->label('Optional')->inline(false),
                                TextInput::make('cart_qty')->label('Cart qty')->numeric()->default(1)->minValue(1)
                                    ->helperText('Bottles in Buy all'),
                            ]),
                            Text::make(fn (Get $get) => self::buyStatus($get('ingredient_id'), $get('product_id'))),
                        ]),
                ]),
                Tab::make('Method')->schema([
                    Repeater::make('steps')->simple(Textarea::make('text')->required()->rows(2))->required()->reorderable()->addActionLabel('Add step'),
                    TextInput::make('garnish')->maxLength(200),
                    Repeater::make('tips')->simple(TextInput::make('text')->required())->defaultItems(0)->addActionLabel('Add tip'),
                    Repeater::make('variations')->schema([
                        Grid::make(3)->schema([
                            TextInput::make('name')->required(),
                            TextInput::make('text')->required()->columnSpan(1),
                            Select::make('recipe_id')->label('Links to recipe')->options(fn () => Recipe::orderBy('title')->pluck('title', 'id')),
                        ]),
                    ])->addActionLabel('Add variation')->defaultItems(0),
                    Repeater::make('faq')->label('FAQ')->schema([
                        TextInput::make('question')->required(),
                        Textarea::make('answer')->required()->rows(2),
                    ])->addActionLabel('Add question')->defaultItems(0),
                ]),
                Tab::make('Related and SEO')->schema([
                    Select::make('related')->multiple()->relationship('related', 'title',
                        modifyQueryUsing: fn ($query, ?Recipe $record) => $record ? $query->whereKeyNot($record->id) : $query)
                        ->preload()->maxItems(3)->helperText('Up to 3. Empty slots are filled automatically by spirit and occasion.'),
                    TextInput::make('seo_hook')->label('Title hook')->maxLength(80)->placeholder('3 Ingredients, 2 Minutes')
                        ->helperText('Builds the title: {Drink} Recipe - {hook} | GrabDrinks'),
                    TextInput::make('seo_title')->maxLength(70)->placeholder(fn (?Recipe $record) => $record?->displayTitle()),
                    Textarea::make('seo_description')->maxLength(160)->rows(2),
                ]),
            ]),
        ]);
    }

    public static function buyStatus($ingredientId, $productId): string
    {
        $ingredient = Ingredient::with('defaultProduct')->find($ingredientId);
        if (! $ingredient) {
            return '';
        }
        if (! $ingredient->is_buyable) {
            return 'Not buyable (fresh or pantry item): no Buy chip.';
        }
        $line = new RecipeIngredient(['ingredient_id' => $ingredient->id, 'product_id' => $productId ?: null]);
        $line->setRelation('ingredient', $ingredient);
        $line->setRelation('product', $productId ? Product::find($productId) : null);
        $res = app(OfferResolver::class)->resolveLine($line);

        return $res
            ? 'Buy chip: '.$res->best->retailer->name.' - '.$res->product->name.($res->best->price_idr ? ', '.Money::idr($res->best->price_idr) : '')
            : 'No in-stock offer: no Buy chip shown. Add an offer to the bottle in Products.';
    }
}
