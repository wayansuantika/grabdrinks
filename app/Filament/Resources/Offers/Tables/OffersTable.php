<?php

namespace App\Filament\Resources\Offers\Tables;

use App\Models\Offer;
use App\Services\Links\BuyUrlBuilder;
use App\Services\Links\ClickContext;
use App\Services\Offers\OfferChecker;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\RestoreBulkAction;
use Filament\Notifications\Notification;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Columns\ToggleColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Filters\TrashedFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class OffersTable
{
    public static function columns(bool $withProduct = true): array
    {
        return array_values(array_filter([
            $withProduct ? TextColumn::make('product.name')->searchable()->sortable()->wrap() : null,
            TextColumn::make('retailer.name')->sortable(),
            TextColumn::make('price_idr')->label('Price')->sortable()
                ->formatStateUsing(fn ($state) => $state ? 'Rp'.number_format($state, 0, ',', '.') : null),
            ToggleColumn::make('in_stock'),
            ToggleColumn::make('is_active')->label('Active'),
            IconColumn::make('is_broken')->label('Broken')->boolean()->trueColor('danger')->falseIcon(null),
            TextColumn::make('last_status_code')->label('HTTP')->toggleable(isToggledHiddenByDefault: true),
            TextColumn::make('last_checked_at')->label('Checked')->since()->sortable()->toggleable(),
        ]));
    }

    public static function recordActions(): array
    {
        return [
            EditAction::make(),
            Action::make('open')->label('Open link')->icon('heroicon-o-arrow-top-right-on-square')
                ->url(fn (Offer $r) => $r->retailer ? app(BuyUrlBuilder::class)->forOffer($r, ClickContext::make('test', 'recipe_cta', 'ingredient_list', $r->product?->slug)) : null)
                ->openUrlInNewTab(),
            Action::make('check')->label('Check now')->icon('heroicon-o-signal')
                ->action(function (Offer $r) {
                    app(OfferChecker::class)->check($r);
                    Notification::make()->title('Checked: HTTP '.($r->last_status_code ?? 'error'))->success()->send();
                }),
        ];
    }

    public static function bulkActions(): array
    {
        return [
            BulkActionGroup::make([
                BulkAction::make('markInStock')->label('Mark in stock')->icon('heroicon-o-check')
                    ->action(fn (Collection $records) => $records->each->update(['in_stock' => true]))->deselectRecordsAfterCompletion(),
                BulkAction::make('markOutOfStock')->label('Mark out of stock')->icon('heroicon-o-x-mark')
                    ->action(fn (Collection $records) => $records->each->update(['in_stock' => false]))->deselectRecordsAfterCompletion(),
                BulkAction::make('checkLinks')->label('Check links')->icon('heroicon-o-signal')
                    ->action(fn (Collection $records) => $records->each(fn ($r) => app(OfferChecker::class)->check($r))),
                DeleteBulkAction::make(),
                RestoreBulkAction::make(),
            ]),
        ];
    }

    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['product', 'retailer']))
            ->columns(self::columns())
            ->defaultSort('updated_at', 'desc')
            ->filters([
                Filter::make('needs_attention')->label('Broken / out of stock')->query(fn ($query) => $query->needsAttention()),
                Filter::make('stale')->label('Not checked in 30 days')->query(fn ($query) => $query->stale(30)),
                SelectFilter::make('retailer')->relationship('retailer', 'name'),
                TernaryFilter::make('in_stock'),
                TrashedFilter::make(),
            ])
            ->recordActions(self::recordActions())
            ->toolbarActions(self::bulkActions());
    }
}
