<?php

namespace App\Filament\Resources\Recipes\Tables;

use App\Enums\RecipeStatus;
use App\Models\Recipe;
use App\Services\Offers\OfferResolver;
use Filament\Actions\Action;
use Filament\Actions\BulkAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ReplicateAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;
use Illuminate\Support\Collection;

class RecipesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->modifyQueryUsing(fn ($query) => $query->with('spirit')->withCount('lines'))
            ->columns([
                ImageColumn::make('hero_image')->label('')->disk('public')->square()->size(40),
                TextColumn::make('title')->searchable()->sortable(),
                TextColumn::make('spirit.name')->sortable()->placeholder('-'),
                IconColumn::make('is_mocktail')->label('Mocktail')->boolean()->falseIcon(null),
                TextColumn::make('status')->badge(),
                TextColumn::make('lines_count')->label('Lines')->sortable(),
                TextColumn::make('coverage')->label('Buy coverage')->state(function (Recipe $r) {
                    $resolved = app(OfferResolver::class)->forRecipe($r);
                    $buyable = $r->lines->filter(fn ($l) => $l->ingredient?->is_buyable)->count();

                    return collect($resolved)->filter()->count().' / '.$buyable;
                })->tooltip('Buyable lines with a Buy chip'),
                TextColumn::make('updated_at')->since()->sortable(),
            ])
            ->defaultSort('updated_at', 'desc')
            ->filters([
                SelectFilter::make('status')->options(RecipeStatus::class),
                SelectFilter::make('spirit')->relationship('spirit', 'name'),
                TernaryFilter::make('is_mocktail')->label('Mocktail'),
                SelectFilter::make('occasions')->relationship('occasions', 'name'),
            ])
            ->recordActions([
                EditAction::make(),
                Action::make('view')->label('View')->icon('heroicon-o-eye')
                    ->url(fn (Recipe $r) => route('recipes.show', $r->slug))->openUrlInNewTab(),
                ReplicateAction::make()->excludeAttributes(['slug', 'lines_count'])
                    ->mutateRecordDataUsing(fn (array $data) => [...$data, 'title' => $data['title'].' (copy)', 'status' => RecipeStatus::Draft])
                    ->beforeReplicaSaved(fn (Recipe $replica) => $replica->slug = $replica->slug ?: \Illuminate\Support\Str::slug($replica->title).'-'.now()->timestamp)
                    ->after(function (Recipe $replica, Recipe $record) {
                        foreach ($record->lines as $line) {
                            $replica->lines()->create($line->only(['ingredient_id', 'product_id', 'amount', 'unit', 'amount_text', 'note', 'is_optional', 'cart_qty', 'sort']));
                        }
                    }),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    BulkAction::make('publish')->icon('heroicon-o-eye')
                        ->action(fn (Collection $records) => $records->each->update(['status' => RecipeStatus::Published, 'published_at' => now()]))->deselectRecordsAfterCompletion(),
                    BulkAction::make('unpublish')->icon('heroicon-o-eye-slash')
                        ->action(fn (Collection $records) => $records->each->update(['status' => RecipeStatus::Draft]))->deselectRecordsAfterCompletion(),
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
