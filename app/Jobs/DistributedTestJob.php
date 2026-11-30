<?php

namespace App\Jobs;

use App\Models\DistributedJobLog;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use RuntimeException;
use Throwable;

class DistributedTestJob implements ShouldQueue
{
    use Queueable;

    /*
    |--------------------------------------------------------------------------
    | JOB CONFIGURATION
    |--------------------------------------------------------------------------
    */

    public int $tries = 3;

    public int $timeout = 30;

    public array $backoff = [5, 10, 15];

    /*
    |--------------------------------------------------------------------------
    | JOB CONSTRUCTOR
    |--------------------------------------------------------------------------
    */

    public function __construct(

        public string $jobUuid,

        public int $taskNumber,

        public int $processingSeconds = 3,

        public bool $simulateFailure = false,

        public bool $alwaysFail = false

    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | PROCESS DISTRIBUTED JOB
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
        | PREVENT DUPLICATE COMPLETION
        |--------------------------------------------------------------------------
        */

        if ($log->status === 'completed') {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | UPDATE PROCESSING STATUS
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
            | SIMULATE PROCESSING
            |--------------------------------------------------------------------------
            */

            sleep(
                max(
                    1,
                    min($this->processingSeconds, 10)
                )
            );

            /*
            |--------------------------------------------------------------------------
            | SIMULATE PERMANENT FAILURE
            |--------------------------------------------------------------------------
            */

            if ($this->alwaysFail) {

                throw new RuntimeException(
                    'Simulasi kegagalan permanen.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | SIMULATE TEMPORARY FAILURE
            |--------------------------------------------------------------------------
            */

            if (
                $this->simulateFailure
                && $attempt === 1
            ) {

                throw new RuntimeException(
                    'Simulasi kegagalan pada percobaan pertama.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | GENERATE JOB RESULT
            |--------------------------------------------------------------------------
            */

            $result = [

                'task_number' =>
                    $this->taskNumber,

                'worker_id' =>
                    $workerId,

                'hostname' =>
                    $hostname,

                'process_id' =>
                    $processId,

                'attempt' =>
                    $attempt,

                'checksum' => hash(
                    'sha256',
                    $this->jobUuid
                    .'|'
                    .$this->taskNumber
                ),

                'message' =>
                    'Distributed task berhasil diproses.',

            ];

            /*
            |--------------------------------------------------------------------------
            | UPDATE COMPLETED STATUS
            |--------------------------------------------------------------------------
            */

            $log->update([

                'status' =>
                    'completed',

                'result' =>
                    $result,

                'finished_at' =>
                    now('UTC'),

                'duration_seconds' =>
                    round(
                        microtime(true) - $startedAt,
                        4
                    ),

                'error_message' =>
                    null,

            ]);

        } catch (Throwable $exception) {

            /*
            |--------------------------------------------------------------------------
            | UPDATE RETRY STATUS
            |--------------------------------------------------------------------------
            */

            $log->update([

                'status' =>
                    'retrying',

                'attempts' =>
                    $attempt,

                'error_message' =>
                    $exception->getMessage(),

                'duration_seconds' =>
                    round(
                        microtime(true) - $startedAt,
                        4
                    ),

            ]);

            /*
            |--------------------------------------------------------------------------
            | LET LARAVEL RETRY THE JOB
            |--------------------------------------------------------------------------
            */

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

            'status' =>
                'failed',

            'error_message' =>
                $exception?->getMessage()
                ?? 'Job gagal diproses.',

            'finished_at' =>
                now('UTC'),

        ]);
    }
}