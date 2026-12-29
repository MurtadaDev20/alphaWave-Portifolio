<?php

use Illuminate\Foundation\Inspiring;
use App\Models\Visitor;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Visitor rows hold IP addresses, so keep them only as long as the statistics need them.
Schedule::call(fn () => Visitor::query()->where('visited_at', '<', now()->subDays(90))->delete())
    ->daily()
    ->name('prune-visitors');
