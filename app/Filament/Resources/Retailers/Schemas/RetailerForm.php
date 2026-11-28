<?php

namespace App\Filament\Resources\Retailers\Schemas;

use App\Enums\LinkType;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Forms\Components\ToggleButtons;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Get;
use Filament\Schemas\Schema;

class RetailerForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema->components([
            Section::make('Store')->columns(2)->columnSpanFull()->schema([
                TextInput::make('name')->required()->maxLength(80),
                TextInput::make('slug')->required()->maxLength(40)->alphaDash()->unique(ignoreRecord: true),
                TextInput::make('base_domain')->required()->placeholder('godrinks.com')->helperText('Host only, no https://'),
                Select::make('platform')->options(['shopify' => 'Shopify', 'generic' => 'Other'])->default('generic')->required(),
                TextInput::make('country')->default('ID')->maxLength(2),
                TextInput::make('priority')->numeric()->default(100)->helperText('Lower shows first.'),
                Toggle::make('is_active')->label('Active')->default(true),
            ]),
            Section::make('Links and UTM')->columns(2)->columnSpanFull()->schema([
                ToggleButtons::make('link_type')->options(LinkType::class)->default('direct')->inline()->live()->required(),
                TextInput::make('utm_source_override')->label('utm_source override')->regex('/^[a-z0-9-]+$/')
                    ->helperText('Leave empty to use "grabdrinks".'),
                KeyValue::make('extra_params')->label('Extra URL parameters')->columnSpanFull()
                    ->rules([fn () => function ($attr, $value, $fail) {
                        foreach (array_keys((array) $value) as $k) {
                            if (str_starts_with(strtolower($k), 'utm_')) {
                                $fail('Do not add utm_ parameters here; they are added automatically.');
                            }
                        }
                    }]),
                TextInput::make('affiliate_url_template')->columnSpanFull()->helperText('Use {url} and {subid}, e.g. https://network.example/r?u={url}&sub={subid}')
                    ->visible(fn (Get $get) => $get('link_type') === LinkType::Affiliate || $get('link_type') === 'affiliate'),
                TextInput::make('affiliate_subid_param')->visible(fn (Get $get) => in_array($get('link_type'), [LinkType::Affiliate, 'affiliate'], true)),
                Toggle::make('affiliate_keeps_utm')->label('Network keeps UTM tags')->visible(fn (Get $get) => in_array($get('link_type'), [LinkType::Affiliate, 'affiliate'], true)),
            ]),
            Section::make('Buy all cart')->columns(2)->columnSpanFull()->schema([
                Toggle::make('supports_cart_permalink')->label('Supports Shopify cart links'),
                TextInput::make('cart_base_url')->url()->placeholder('https://godrinks.com'),
            ]),
            Textarea::make('notes')->columnSpanFull(),
        ]);
    }
}
