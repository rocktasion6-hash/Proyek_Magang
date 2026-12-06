<?php

namespace App\Services;

use App\Models\DistributedWorker;
use Throwable;

class WorkerHeartbeatService
{
    private float $lastHeartbeat = 0;

    private int $heartbeatInterval = 5;

    private string $workerId;

    private string $hostname;

    private int $processId;

    private string $startedAt;

    public function __construct()
    {
        $this->workerId = trim(
            (string) getenv('DISTRIBUTED_WORKER_ID')
        );

        $this->hostname = gethostname() ?: 'unknown-host';

        $this->processId = (int) getmypid();

        $this->startedAt = now()
            ->format('Y-m-d H:i:s');
    }

    /*
    |--------------------------------------------------------------------------
    | HEARTBEAT ENABLED
    |--------------------------------------------------------------------------
    */

    public function enabled(): bool
    {
        return app()->runningInConsole()
            && $this->workerId !== '';
    }

    /*
    |--------------------------------------------------------------------------
    | IDLE HEARTBEAT
    |--------------------------------------------------------------------------
    */

    public function idle(
        string $connection = 'database',
        ?string $queue = null,
        bool $force = false
    ): void {

        $this->writeHeartbeat(

            status: 'idle',

            connection: $connection,

            queue: $queue,

            currentJob: null,

            force: $force,

        );
    }

    /*
    |--------------------------------------------------------------------------
    | PROCESSING HEARTBEAT
    |--------------------------------------------------------------------------
    */

    public function processing(
        string $connection,
        ?string $queue,
        ?string $jobName
    ): void {

        $this->writeHeartbeat(

            status: 'processing',

            connection: $connection,

            queue: $queue,

            currentJob: $jobName,

            force: true,

        );
    }

    /*
    |--------------------------------------------------------------------------
    | WRITE HEARTBEAT
    |--------------------------------------------------------------------------
    */

    private function writeHeartbeat(
        string $status,
        string $connection,
        ?string $queue,
        ?string $currentJob,
        bool $force = false
    ): void {

        if (!$this->enabled()) {

            return;
        }

        $currentTime = microtime(true);

        if (
            !$force
            && ($currentTime - $this->lastHeartbeat)
                < $this->heartbeatInterval
        ) {

            return;
        }

        try {

            DistributedWorker::query()->updateOrCreate(

                [
                    'worker_id' => $this->workerId,
                ],

                [
                    'hostname' => $this->hostname,

                    'process_id' => $this->processId,

                    'queue_connection' => $connection,

                    'queue_name' => $queue,

                    'status' => $status,

                    'current_job' => $currentJob,

                    'started_at' => $this->startedAt,

                    'last_heartbeat_at' => now(),
                ]

            );

            $this->lastHeartbeat = $currentTime;

        } catch (Throwable $exception) {

            /*
             * Jangan menghentikan Queue Worker
             * hanya karena pencatatan heartbeat gagal.
             */

            $this->lastHeartbeat = $currentTime;

            report($exception);
        }
    }
}