<?php

namespace App\Filament\Widgets;

use App\Models\Click;
use App\Models\Retailer;
use Filament\Widgets\ChartWidget;

class ClicksChart extends ChartWidget
{
    protected static ?int $sort = 2;

    protected ?string $heading = 'Buy clicks, last 30 days';

    protected int|string|array $columnSpan = 'full';

    protected function getData(): array
    {
        $days = collect(range(29, 0))->map(fn ($d) => now()->subDays($d)->toDateString());
        $rows = Click::where('clicked_at', '>=', now()->subDays(30)->startOfDay())
            ->selectRaw('DATE(clicked_at) as d, retailer_id, COUNT(*) as c')
            ->groupBy('d', 'retailer_id')->get();

        $datasets = [[
            'label' => 'All clicks',
            'data' => $days->map(fn ($d) => (int) $rows->where('d', $d)->sum('c'))->all(),
        ]];
        $top = $rows->groupBy('retailer_id')->map->sum('c')->sortDesc()->keys()->filter()->take(3);
        foreach ($top as $rid) {
            $datasets[] = [
                'label' => Retailer::find($rid)?->name ?? 'Unknown',
                'data' => $days->map(fn ($d) => (int) $rows->where('d', $d)->where('retailer_id', $rid)->sum('c'))->all(),
            ];
        }

        return ['datasets' => $datasets, 'labels' => $days->map(fn ($d) => substr($d, 5))->all()];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
