<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| Data Warehouse - Distributed ETL Scheduler
|--------------------------------------------------------------------------
*/

Schedule::command('warehouse:dispatch')
    ->everyFiveMinutes()
    ->withoutOverlapping(10)
    ->appendOutputTo(
        storage_path('logs/warehouse-dispatch.log')
    );