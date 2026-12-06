<?php

namespace App\Providers;

use App\Services\WorkerHeartbeatService;
use Illuminate\Queue\Events\JobProcessing;
use Illuminate\Queue\Events\JobProcessed;
use Illuminate\Queue\Events\JobExceptionOccurred;
use Illuminate\Queue\Events\Looping;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /*
    |--------------------------------------------------------------------------
    | REGISTER SERVICES
    |--------------------------------------------------------------------------
    */

    public function register(): void
    {
        $this->app->singleton(
            WorkerHeartbeatService::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | BOOT SERVICES
    |--------------------------------------------------------------------------
    */

    public function boot(): void
    {
        if (!app()->runningInConsole()) {

            return;
        }

        $command = $_SERVER['argv'][1] ?? null;

        if ($command !== 'queue:work') {

            return;
        }

        $heartbeat = app(
            WorkerHeartbeatService::class
        );

        if (!$heartbeat->enabled()) {

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | WORKER LOOPING
        |--------------------------------------------------------------------------
        */

        Queue::looping(
            function (Looping $event) use ($heartbeat) {

                $heartbeat->idle(

                    connection: $event->connectionName,

                    queue: $event->queue,

                );
            }
        );

        /*
        |--------------------------------------------------------------------------
        | BEFORE JOB PROCESSING
        |--------------------------------------------------------------------------
        */

        Queue::before(
            function (JobProcessing $event) use ($heartbeat) {

                $heartbeat->processing(

                    connection: $event->connectionName,

                    queue: $event->job->getQueue(),

                    jobName: $event->job->resolveName(),

                );
            }
        );

        /*
        |--------------------------------------------------------------------------
        | AFTER JOB PROCESSING
        |--------------------------------------------------------------------------
        */

        Queue::after(
            function (JobProcessed $event) use ($heartbeat) {

                $heartbeat->idle(

                    connection: $event->connectionName,

                    queue: $event->job->getQueue(),

                    force: true,

                );
            }
        );

        /*
        |--------------------------------------------------------------------------
        | JOB EXCEPTION
        |--------------------------------------------------------------------------
        */

        Queue::exceptionOccurred(
            function (JobExceptionOccurred $event) use ($heartbeat) {

                $heartbeat->idle(

                    connection: $event->connectionName,

                    queue: $event->job->getQueue(),

                    force: true,

                );
            }
        );
    }
}