<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Run feed sync every 6 hours.
Schedule::command('feeds:sync')
    ->everySixHours()
    ->withoutOverlapping()
    ->runInBackground();
