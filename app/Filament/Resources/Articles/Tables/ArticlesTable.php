<?php

namespace App\Filament\Resources\Articles\Tables;

use App\Enums\ArticleType;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class ArticlesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('type')->badge(),
                TextColumn::make('title')->searchable(),
                TextColumn::make('status')->badge(),
                TextColumn::make('updated_at')->since(),
            ])
            ->filters([SelectFilter::make('type')->options(ArticleType::class)])
            ->recordActions([EditAction::make()]);
    }
}
