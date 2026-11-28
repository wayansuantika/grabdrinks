<?php

namespace App\Filament\Resources\Clicks\Pages;

use App\Filament\Resources\Clicks\ClickResource;
use App\Filament\Exports\ClickExporter;
use Filament\Actions\ExportAction;
use Filament\Resources\Pages\ListRecords;

class ListClicks extends ListRecords
{
    protected static string $resource = ClickResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ExportAction::make()->exporter(ClickExporter::class)->label('Export CSV'),
        ];
    }
}
