<?php

namespace App\Filament\Resources\Offers\Schemas;

use App\Enums\LinkType;
use App\Models\Offer;
use App\Models\Retailer;
use App\Services\Links\BuyUrlBuilder;
use App\Services\Links\ClickContext;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Text;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;
use Illuminate\Validation\Rules\Unique;

class OfferForm
{
    public static function fields(bool $withProduct = true): array
    {
        return [
            Grid::make(2)->schema(array_values(array_filter([
                $withProduct ? Select::make('product_id')->relationship('product', 'name')->searchable()->preload()->required() : null,
                Select::make('retailer_id')->relationship('retailer', 'name')->required()->live()->preload()
                    ->default(fn () => Retailer::where('slug', config('grabdrinks.cart.primary_retailer'))->value('id'))
                    ->unique(table: 'offers', column: 'retailer_id', ignoreRecord: true,
                        modifyRuleUsing: fn (Unique $rule, Get $get, $livewire) => $rule
                            ->where('product_id', $get('product_id') ?? $livewire->getOwnerRecord()?->id ?? 0)->whereNull('deleted_at'))
                    ->validationMessages(['unique' => 'This product already has an offer at this store.']),
            ]))),
            TextInput::make('url')->label('Product URL')->url()->required()->maxLength(1000)->columnSpanFull()
                ->helperText('Paste the clean product URL. UTM tags are added automatically at click time.')
                ->hint(function (Get $get) {
                    $host = parse_url((string) $get('url'), PHP_URL_HOST);
                    $domain = Retailer::find($get('retailer_id'))?->base_domain;

                    return $host && $domain && ! str_ends_with($host, $domain) ? 'Host does not match '.$domain : null;
                })->hintColor('warning')->live(onBlur: true),
            TextInput::make('affiliate_url')->label('Affiliate deep link')->url()->maxLength(1000)->columnSpanFull()
                ->visible(fn (Get $get) => Retailer::find($get('retailer_id'))?->link_type === LinkType::Affiliate),
            Grid::make(3)->schema([
                TextInput::make('price_idr')->label('Price')->numeric()->prefix('Rp')->minValue(0),
                TextInput::make('shopify_variant_id')->label('Shopify variant ID')->regex('/^\d+$/')
                    ->helperText('Needed for the Buy all cart link.')
                    ->visible(fn (Get $get) => (bool) Retailer::find($get('retailer_id'))?->supports_cart_permalink),
                TextInput::make('priority')->numeric()->default(100)->helperText('Lower shows first.'),
            ]),
            Grid::make(3)->schema([
                Toggle::make('in_stock')->default(true),
                Toggle::make('is_active')->label('Active')->default(true),
                Toggle::make('is_broken')->label('Broken link'),
            ]),
            Text::make(function (?Offer $record) {
                if (! $record?->exists || ! $record->retailer) {
                    return 'Save to preview the tagged link.';
                }

                return 'Tagged link preview: '.app(BuyUrlBuilder::class)->forOffer($record, ClickContext::make('test', 'recipe_cta', 'ingredient_list', $record->product?->slug));
            })->columnSpanFull(),
        ];
    }

    public static function configure(Schema $schema): Schema
    {
        return $schema->components([Section::make()->schema(self::fields())->columnSpanFull()]);
    }
}
