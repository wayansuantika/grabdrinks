<?php

namespace App\Console\Commands;

use App\Models\Click;
use App\Models\ClickMonthly;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

#[Signature('clicks:rollup {--month= : YYYY-MM, defaults to current and previous month}')]
#[Description('Rebuild the monthly click rollup (idempotent).')]
class RollupClicks extends Command
{
    public function handle(): int
    {
        $months = $this->option('month')
            ? [Carbon::createFromFormat('Y-m', $this->option('month'))->startOfMonth()]
            : [now()->startOfMonth(), now()->subMonthNoOverflow()->startOfMonth()];

        foreach ($months as $month) {
            DB::transaction(function () use ($month) {
                ClickMonthly::whereDate('month', $month->toDateString())->delete();
                $rows = Click::whereBetween('clicked_at', [$month, $month->copy()->endOfMonth()])
                    ->selectRaw("retailer_id, recipe_id, campaign, placement, medium, COUNT(*) as clicks,
                        SUM(CASE WHEN outcome = 'cart' THEN 1 ELSE 0 END) as cart_clicks,
                        SUM(CASE WHEN outcome IN ('fallback_offer','fallback_page') THEN 1 ELSE 0 END) as fallbacks")
                    ->groupBy('retailer_id', 'recipe_id', 'campaign', 'placement', 'medium')->get();
                foreach ($rows as $r) {
                    ClickMonthly::create(['month' => $month->toDateString()] + $r->only(['retailer_id', 'recipe_id', 'campaign', 'placement', 'medium', 'clicks', 'cart_clicks', 'fallbacks']));
                }
                $this->info($month->format('Y-m').': '.$rows->count().' rows');
            });
        }

        return self::SUCCESS;
    }
}
