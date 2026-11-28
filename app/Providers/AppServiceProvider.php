<?php

namespace App\Providers;

use App\Models\Occasion;
use App\Models\Spirit;
use App\Services\PageCache;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        RateLimiter::for('go', fn ($r) => Limit::perMinute(60)->by($r->ip()));

        View::composer('layouts.app', function ($view) {
            $nav = Cache::remember('nav:'.PageCache::version(), 3600, fn () => [
                'spirits' => Spirit::orderBy('sort')->get()->map(fn ($s) => ['name' => $s->name, 'url' => route('spirits.show', $s->slug)])->all(),
                'occasions' => Occasion::orderBy('sort')->get()->map(fn ($o) => ['name' => $o->name, 'url' => route('occasions.show', $o->slug)])->all(),
            ]);
            $view->with('nav', $nav)->with('site', [
                'ga4_id' => config('grabdrinks.ga4_id'),
                'age_cookie' => config('grabdrinks.age_gate.cookie'),
                'age_days' => config('grabdrinks.age_gate.days'),
                'consent_cookie' => config('grabdrinks.consent.cookie'),
                'consent_days' => config('grabdrinks.consent.days'),
                'klaviyo_company_id' => config('grabdrinks.klaviyo_company_id'),
            ]);
        });
    }
}
