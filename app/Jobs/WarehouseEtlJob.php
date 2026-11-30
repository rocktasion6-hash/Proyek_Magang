<?php

namespace App\Jobs;

use App\Models\DistributedJobLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Artisan;
use RuntimeException;
use Throwable;

class WarehouseEtlJob implements ShouldQueue
{
    use Queueable;

    /*
    |--------------------------------------------------------------------------
    | JOB CONFIGURATION
    |--------------------------------------------------------------------------
    */

    public int $tries = 3;

    public int $timeout = 300;

    public array $backoff = [15, 30, 60];

    /*
    |--------------------------------------------------------------------------
    | CONSTRUCTOR
    |--------------------------------------------------------------------------
    */

    public function __construct(

        public string $jobUuid,

        public bool $fullSync = false

    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | PROCESS WAREHOUSE ETL
    |--------------------------------------------------------------------------
    */

    public function handle(): void
    {
        $startedAt = microtime(true);

        $hostname = gethostname() ?: 'unknown-host';

        $processId = getmypid();

        $workerId = getenv('DISTRIBUTED_WORKER_ID')
            ?: $hostname.'-'.$processId;

        $attempt = $this->attempts();

        $log = DistributedJobLog::where(
            'job_uuid',
            $this->jobUuid
        )->firstOrFail();

        /*
        |--------------------------------------------------------------------------
        | PREVENT REPROCESSING COMPLETED JOB
        |--------------------------------------------------------------------------
        */

        if ($log->status === 'completed') {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE JOB STATUS
        |--------------------------------------------------------------------------
        */

        $log->update([

            'worker_id' => $workerId,

            'hostname' => $hostname,

            'process_id' => $processId,

            'status' => 'processing',

            'attempts' => $attempt,

            'started_at' => now('UTC'),

            'finished_at' => null,

            'duration_seconds' => null,

            'error_message' => null,

        ]);

        try {

            /*
            |--------------------------------------------------------------------------
            | ETL PARAMETERS
            |--------------------------------------------------------------------------
            */

            $parameters = [];

            if ($this->fullSync) {

                $parameters['--full'] = true;

            }

            /*
            |--------------------------------------------------------------------------
            | EXECUTE EXISTING ETL COMMAND
            |--------------------------------------------------------------------------
            */

            $exitCode = Artisan::call(
                'warehouse:etl',
                $parameters
            );

            /*
            |--------------------------------------------------------------------------
            | CHECK ETL RESULT
            |--------------------------------------------------------------------------
            */

            if ($exitCode !== 0) {

                throw new RuntimeException(
                    'ETL tidak berhasil. Periksa checkpoint dan log Laravel.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | CALCULATE DURATION
            |--------------------------------------------------------------------------
            */

            $duration = round(
                microtime(true) - $startedAt,
                4
            );

            /*
            |--------------------------------------------------------------------------
            | SAVE DISTRIBUTED JOB RESULT
            |--------------------------------------------------------------------------
            */

            $log->update([

                'status' => 'completed',

                'result' => [

                    'command' => 'warehouse:etl',

                    'mode' => $this->fullSync
                        ? 'FULL SYNC'
                        : 'INCREMENTAL / AUTO',

                    'exit_code' => $exitCode,

                    'worker_id' => $workerId,

                    'hostname' => $hostname,

                    'process_id' => $processId,

                    'attempt' => $attempt,

                    'duration_seconds' => $duration,

                    'message' =>
                        'ETL Data Warehouse berhasil dijalankan.',

                ],

                'finished_at' => now('UTC'),

                'duration_seconds' => $duration,

                'error_message' => null,

            ]);

        } catch (Throwable $exception) {

            /*
            |--------------------------------------------------------------------------
            | RETRY HANDLING
            |--------------------------------------------------------------------------
            */

            $log->update([

                'status' => 'retrying',

                'attempts' => $attempt,

                'duration_seconds' => round(
                    microtime(true) - $startedAt,
                    4
                ),

                'error_message' =>
                    'Percobaan ETL gagal. Periksa log Laravel.',

            ]);

            throw $exception;

        }
    }

    /*
    |--------------------------------------------------------------------------
    | FAILED JOB HANDLING
    |--------------------------------------------------------------------------
    */

    public function failed(
        ?Throwable $exception
    ): void {

        DistributedJobLog::where(
            'job_uuid',
            $this->jobUuid
        )
        ->where('status', '!=', 'completed')
        ->update([

            'status' => 'failed',

            'error_message' =>
                'ETL gagal diproses setelah percobaan ulang.',

            'finished_at' => now('UTC'),

        ]);

    }
}