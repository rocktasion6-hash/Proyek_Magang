
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

/*
|--------------------------------------------------------------------------
| DATA WAREHOUSE - DISTRIBUTED ETL SCHEDULER
|--------------------------------------------------------------------------
*/

Schedule::command('warehouse:dispatch')
    ->everyFiveMinutes()
    ->withoutOverlapping(10)
    ->appendOutputTo(
        storage_path('logs/warehouse-dispatch.log')
    );

/*
|--------------------------------------------------------------------------
| BLOCKCHAIN - AUTOMATIC SYNCHRONIZATION SCHEDULER
|--------------------------------------------------------------------------
*/

Schedule::command('blockchain:dispatch')
    ->everyMinute()
    ->withoutOverlapping(10)
    ->appendOutputTo(
        storage_path('logs/blockchain-dispatch.log')
    );
