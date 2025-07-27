<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote')->hourly();

// Schedule tasks
Schedule::command('devices:cleanup-duplicates')
    ->daily()
    ->at('02:00')
    ->withoutOverlapping();
