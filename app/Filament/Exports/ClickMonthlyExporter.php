<?php

namespace App\Filament\Exports;

use App\Models\ClickMonthly;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class ClickMonthlyExporter extends Exporter
{
    protected static ?string $model = ClickMonthly::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('month')->formatStateUsing(fn ($state) => $state?->format('Y-m')),
            ExportColumn::make('retailer.name')->label('Retailer'),
            ExportColumn::make('recipe.title')->label('Recipe'),
            ExportColumn::make('campaign'),
            ExportColumn::make('placement'),
            ExportColumn::make('medium'),
            ExportColumn::make('clicks'),
            ExportColumn::make('cart_clicks'),
            ExportColumn::make('fallbacks'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Monthly report export finished: '.number_format($export->successful_rows).' rows.';
    }
}
