<?php

namespace App\Filament\Resources\ClickMonthlies\Pages;

use App\Filament\Resources\ClickMonthlies\ClickMonthlyResource;
use App\Filament\Exports\ClickMonthlyExporter;
use Filament\Actions\ExportAction;
use Filament\Resources\Pages\ListRecords;

class ListClickMonthlies extends ListRecords
{
    protected static string $resource = ClickMonthlyResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()->exporter(ClickMonthlyExporter::class)->label('Export CSV'),
        ];
    }
}
