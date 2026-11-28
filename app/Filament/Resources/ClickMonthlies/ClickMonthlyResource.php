<?php

namespace App\Filament\Resources\ClickMonthlies;

use App\Filament\Resources\ClickMonthlies\Pages\ListClickMonthlies;
use App\Filament\Resources\ClickMonthlies\Tables\ClickMonthliesTable;
use App\Models\ClickMonthly;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

class ClickMonthlyResource extends Resource
{
    protected static ?string $model = ClickMonthly::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|\UnitEnum|null $navigationGroup = 'Reports';

    protected static ?int $navigationSort = 2;

    protected static ?string $navigationLabel = 'Monthly report';

    public static function table(Table $table): Table
    {
        return ClickMonthliesTable::configure($table);
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit(Model $record): bool
    {
        return false;
    }

    public static function canDelete(Model $record): bool
    {
        return false;
    }

    public static function getPages(): array
    {
        return ['index' => ListClickMonthlies::route('/')];
    }
}
