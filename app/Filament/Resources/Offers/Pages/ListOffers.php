<?php

namespace App\Filament\Resources\Offers\Pages;

use App\Filament\Resources\Offers\OfferResource;
use Filament\Actions\CreateAction;
use App\Filament\Imports\OfferImporter;
use Filament\Actions\ImportAction;
use Filament\Resources\Pages\ListRecords;

class ListOffers extends ListRecords
{
    protected static string $resource = OfferResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ImportAction::make()->importer(OfferImporter::class)->label('Import CSV'),
            CreateAction::make(),
        ];
    }
}
