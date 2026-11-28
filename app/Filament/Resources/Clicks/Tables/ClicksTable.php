<?php

namespace App\Filament\Resources\Clicks\Tables;

use App\Enums\ClickOutcome;
use Filament\Forms\Components\DatePicker;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\Filter;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ClicksTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with(['retailer', 'recipe', 'product']))
            ->columns([
                TextColumn::make('clicked_at')->dateTime()->sortable(),
                TextColumn::make('outcome')->badge(),
                TextColumn::make('retailer.name')->placeholder('-'),
                TextColumn::make('product.name')->placeholder('-')->wrap()->toggleable(),
                TextColumn::make('campaign')->searchable(),
                TextColumn::make('placement'),
                TextColumn::make('medium')->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('device'),
                TextColumn::make('country'),
            ])
            ->defaultSort('clicked_at', 'desc')
            ->filters([
                Filter::make('date')->schema([DatePicker::make('from'), DatePicker::make('until')])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'] ?? null, fn ($w, $d) => $w->where('clicked_at', '>=', $d))
                        ->when($data['until'] ?? null, fn ($w, $d) => $w->where('clicked_at', '<', \Illuminate\Support\Carbon::parse($d)->addDay()))),
                SelectFilter::make('retailer')->relationship('retailer', 'name'),
                SelectFilter::make('outcome')->options(ClickOutcome::class),
                SelectFilter::make('device')->options(['mobile' => 'Mobile', 'tablet' => 'Tablet', 'desktop' => 'Desktop']),
            ]);
    }
}
