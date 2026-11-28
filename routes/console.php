<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('clicks:rollup')->dailyAt('02:10');
Schedule::command('offers:check --stale=7')->weeklyOn(1, '03:00');
Schedule::command('queue:work --stop-when-empty --max-time=50')->everyMinute()->withoutOverlapping();
