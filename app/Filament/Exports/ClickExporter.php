<?php

namespace App\Filament\Exports;

use App\Models\Click;
use Filament\Actions\Exports\ExportColumn;
use Filament\Actions\Exports\Exporter;
use Filament\Actions\Exports\Models\Export;

class ClickExporter extends Exporter
{
    protected static ?string $model = Click::class;

    public static function getColumns(): array
    {
        return [
            ExportColumn::make('clicked_at'),
            ExportColumn::make('outcome')->formatStateUsing(fn ($state) => $state?->value),
            ExportColumn::make('retailer.name')->label('Retailer'),
            ExportColumn::make('product.name')->label('Product'),
            ExportColumn::make('campaign'),
            ExportColumn::make('placement'),
            ExportColumn::make('medium'),
            ExportColumn::make('device'),
            ExportColumn::make('country'),
        ];
    }

    public static function getCompletedNotificationBody(Export $export): string
    {
        return 'Click export finished: '.number_format($export->successful_rows).' rows.';
    }
}
