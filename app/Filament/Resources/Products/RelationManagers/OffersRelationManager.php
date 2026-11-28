<?php

namespace App\Filament\Resources\Products\RelationManagers;

use App\Filament\Resources\Offers\Schemas\OfferForm;
use App\Filament\Resources\Offers\Tables\OffersTable;
use Filament\Actions\CreateAction;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Table;

class OffersRelationManager extends RelationManager
{
    protected static string $relationship = 'offers';

    protected static ?string $title = 'Where to buy (offers)';

    public function form(Schema $schema): Schema
    {
        return $schema->components(OfferForm::fields(withProduct: false))->columns(1);
    }

    public function table(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('retailer'))
            ->columns(OffersTable::columns(withProduct: false))
            ->headerActions([CreateAction::make()->label('Add offer')])
            ->recordActions(OffersTable::recordActions())
            ->toolbarActions(OffersTable::bulkActions());
    }
}
