<?php

namespace App\Jobs;

use App\Models\DistributedJobLog;
use App\Services\BlockchainSynchronizationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use LogicException;
use RuntimeException;
use Throwable;

class BlockchainSynchronizationJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 300;

    public array $backoff = [15, 30, 60];

    public function __construct(
        public string $jobUuid
    ) {}

    public function handle(
        BlockchainSynchronizationService $syncService
    ): void {

        $startedAt = microtime(true);

        $hostname = gethostname()
            ?: 'unknown-host';

        $processId = getmypid();

        $workerId = getenv('DISTRIBUTED_WORKER_ID')
            ?: $hostname.'-'.$processId;

        $attempt = $this->attempts();

        $log = DistributedJobLog::where(
            'job_uuid',
            $this->jobUuid
        )->firstOrFail();

        if ($log->status === 'completed') {
            return;
        }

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

            $nodeId = (string) config(
                'blockchain.node_id',
                'main'
            );

            if ($nodeId !== 'main') {
                throw new LogicException(
                    'Blockchain synchronization hanya boleh '
                    .'dijalankan pada server utama.'
                );
            }

            $result = $syncService->synchronize();

            $syncStatus = $result['status']
                ?? 'unknown';

            $plan = $result['plan'] ?? [];

            $duration = round(
                microtime(true) - $startedAt,
                4
            );

            $jobResult = [

                'operation' =>
                    'blockchain:synchronize',

                'algorithm' =>
                    'signed-quorum',

                'signature_algorithm' =>
                    'Ed25519',

                'sync_status' =>
                    $syncStatus,

                'processed_block' =>
                    $result['processed_block'] ?? null,

                'central_block_number' =>
                    $result['central_block_number']
                    ?? $plan['central_block_number']
                    ?? null,

                'valid_votes' =>
                    $result['valid_votes'] ?? 0,

                'required_votes' =>
                    $result['required_votes']
                    ?? $plan['required_votes']
                    ?? 2,

                'quorum_reached' =>
                    $result['quorum_reached'] ?? null,

                'committed_nodes' =>
                    $result['committed_nodes'] ?? 0,

                'synchronized_nodes' =>
                    $result['synchronized_nodes']
                    ?? $plan['synchronized_nodes']
                    ?? 0,

                'unavailable_nodes' =>
                    $result['unavailable_nodes']
                    ?? $plan['unavailable_nodes']
                    ?? 0,

                'blocked_nodes' =>
                    $plan['blocked_nodes'] ?? 0,

                'all_synchronized' =>
                    $result['all_synchronized'] ?? false,

                'has_pending_blocks' =>
                    $result['has_pending_blocks']
                    ?? $plan['has_pending_blocks']
                    ?? false,

                'next_block' =>
                    $result['next_block']
                    ?? $plan['next_block']
                    ?? null,

                'certificate_source' =>
                    $result['certificate_source'] ?? null,

                'worker_id' => $workerId,

                'hostname' => $hostname,

                'process_id' => $processId,

                'attempt' => $attempt,

                'duration_seconds' => $duration,

                'message' =>
                    $result['message']
                    ?? 'Blockchain synchronization selesai.',
            ];

            $log->update([
                'result' => $jobResult,
                'duration_seconds' => $duration,
            ]);

            /*
            |--------------------------------------------------------------------------
            | BLOCKED SYNCHRONIZATION
            |--------------------------------------------------------------------------
            */

            if ($syncStatus === 'blocked') {

                $exception = new LogicException(
                    'Sinkronisasi Blockchain dihentikan '
                    .'karena chain atau validator tidak valid.'
                );

                $log->update([
                    'status' => 'failed',
                    'finished_at' => now('UTC'),
                    'error_message' =>
                        $exception->getMessage(),
                ]);

                $this->fail($exception);

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | WAITING FOR NODE RECOVERY
            |--------------------------------------------------------------------------
            */

            if ($syncStatus === 'waiting_for_nodes') {

                $log->update([
                    'status' => 'completed',
                    'finished_at' => now('UTC'),
                    'duration_seconds' => $duration,
                    'error_message' => null,
                ]);

                return;
            }

            /*
            |--------------------------------------------------------------------------
            | RETRY SYNCHRONIZATION
            |--------------------------------------------------------------------------
            */

            if (
                ($result['success'] ?? false)
                !== true
            ) {

                throw new RuntimeException(
                    $result['message']
                    ?? 'Blockchain synchronization gagal.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | COMPLETED JOB
            |--------------------------------------------------------------------------
            */

            $log->update([
                'status' => 'completed',
                'result' => $jobResult,
                'finished_at' => now('UTC'),
                'duration_seconds' => $duration,
                'error_message' => null,
            ]);

        } catch (Throwable $exception) {

            $log->update([
                'status' => 'retrying',
                'attempts' => $attempt,
                'duration_seconds' => round(
                    microtime(true) - $startedAt,
                    4
                ),
                'error_message' =>
                    'Percobaan sinkronisasi Blockchain gagal. '
                    .'Periksa hasil job dan log Laravel.',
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
            ->whereNotIn(
                'status',
                ['completed', 'failed']
            )
            ->update([
                'status' => 'failed',
                'error_message' =>
                    'Blockchain synchronization gagal '
                    .'setelah percobaan ulang.',
                'finished_at' => now('UTC'),
            ]);
    }
}
