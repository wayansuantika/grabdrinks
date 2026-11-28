<?php

namespace App\Filament\Widgets;

use App\Enums\ClickOutcome;
use App\Filament\Resources\Offers\OfferResource;
use App\Models\Click;
use App\Models\Offer;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ClickStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $last7 = collect(range(6, 0))->map(fn ($d) => Click::whereDate('clicked_at', now()->subDays($d)->toDateString())->count())->all();
        $total30 = Click::where('clicked_at', '>=', now()->subDays(30))->count();
        $fallback30 = Click::where('clicked_at', '>=', now()->subDays(30))
            ->whereIn('outcome', [ClickOutcome::FallbackOffer->value, ClickOutcome::FallbackPage->value])->count();
        $attention = Offer::needsAttention()->count();

        return [
            Stat::make('Buy clicks today', Click::whereDate('clicked_at', today())->count()),
            Stat::make('Last 7 days', array_sum($last7))->chart($last7)->color('primary'),
            Stat::make('Last 30 days', $total30),
            Stat::make('Fallback rate (30d)', $total30 ? round($fallback30 / $total30 * 100, 1).'%' : '0%')
                ->description('Clicks on out-of-stock or broken offers'),
            Stat::make('Offers needing attention', $attention)
                ->color($attention ? 'danger' : 'success')
                ->url(OfferResource::getUrl('index', ['filters' => ['needs_attention' => ['isActive' => true]]])),
        ];
    }
}
