<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\DistributedJobLog;
use App\Models\DistributedWorker;
use App\Services\BlockchainService;
use App\Services\BlockchainSynchronizationService;
use Illuminate\Support\Facades\DB;
use Throwable;

class SystemMonitoringController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MONITORING DASHBOARD
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $warehouse = $this->getWarehouseMonitoring();

        $blockchain = $this->getBlockchainMonitoring();

        $distributed = $this->getDistributedMonitoring();

        $workerHeartbeat = $this->getWorkerHeartbeat();

        return view('hrd.monitoring.index', [
            'warehouse' => $warehouse,
            'blockchain' => $blockchain,
            'distributed' => $distributed,
            'workerHeartbeat' => $workerHeartbeat,
            'monitoringMode' => 'full',
            'checkedAt' => now(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | DATA WAREHOUSE MONITORING
    |--------------------------------------------------------------------------
    */

    private function getWarehouseMonitoring(): array
    {
        $data = [
            'connected' => false,
            'checkpoint' => null,
            'dimensions' => [],
            'facts' => [],
            'error' => null,
        ];

        try {

            $dw = DB::connection('warehouse');

            $dw->getPdo();

            $data['connected'] = true;

            /*
            |--------------------------------------------------------------------------
            | ETL CHECKPOINT
            |--------------------------------------------------------------------------
            */

            $data['checkpoint'] = $dw
                ->table('etl_checkpoints')
                ->where('process_name', 'warehouse_etl')
                ->first();

            /*
            |--------------------------------------------------------------------------
            | DIMENSION TABLES
            |--------------------------------------------------------------------------
            */

            $dimensions = [
                'dim_karyawan' => 'Dimensi Karyawan',
                'dim_departemen' => 'Dimensi Departemen',
                'dim_jabatan' => 'Dimensi Jabatan',
                'dim_skill' => 'Dimensi Skill',
            ];

            foreach ($dimensions as $table => $label) {

                $data['dimensions'][] = [
                    'name' => $label,

                    'total' => $dw
                        ->table($table)
                        ->where('is_current', true)
                        ->where('is_deleted', false)
                        ->count(),

                    'historical' => $dw
                        ->table($table)
                        ->where('is_current', false)
                        ->count(),
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | FACT TABLES
            |--------------------------------------------------------------------------
            */

            $facts = [
                'fact_assessment' => 'Fact Assessment',
                'fact_pengembangan' => 'Fact Pengembangan',
                'fact_riwayat_jabatan' => 'Fact Riwayat Jabatan',
                'fact_riwayat_skill' => 'Fact Riwayat Skill',
            ];

            foreach ($facts as $table => $label) {

                $data['facts'][] = [
                    'name' => $label,

                    'total' => $dw
                        ->table($table)
                        ->where('is_deleted', false)
                        ->count(),
                ];
            }

        } catch (Throwable $exception) {

            report($exception);

            $data['error'] =
                'Sebagian atau seluruh data warehouse tidak dapat diakses.';
        }

        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | BLOCKCHAIN NETWORK MONITORING
    |--------------------------------------------------------------------------
    |
    | Monitoring jaringan menggunakan Signed Quorum Consensus.
    | Status sinkronisasi dibandingkan dengan ledger pusat.
    |
    */

    private function getBlockchainMonitoring(): array
    {
        $configuredNodes = config(
            'blockchain.nodes',
            []
        );

        $data = [

            /*
            |--------------------------------------------------------------------------
            | NETWORK INFORMATION
            |--------------------------------------------------------------------------
            */

            'available' => false,

            'network_id' => config(
                'blockchain.network_id'
            ),

            'algorithm' => 'signed-quorum',

            'signature_algorithm' => 'Ed25519',

            'hash_algorithm' => 'SHA-256',

            'status' => 'unknown',

            /*
            |--------------------------------------------------------------------------
            | CENTRAL LEDGER
            |--------------------------------------------------------------------------
            */

            'central_block_number' => null,

            'central_block_hash' => null,

            'checkpoint_number' => null,

            /*
            |--------------------------------------------------------------------------
            | VALIDATOR INFORMATION
            |--------------------------------------------------------------------------
            */

            'total_nodes' => count(
                $configuredNodes
            ),

            'online_nodes' => 0,

            'valid_nodes' => 0,

            'ready_validators' => 0,

            'total_validators' => count(
                $configuredNodes
            ),

            'required_votes' => null,

            /*
            |--------------------------------------------------------------------------
            | SYNCHRONIZATION INFORMATION
            |--------------------------------------------------------------------------
            */

            'synchronized_nodes' => 0,

            'unavailable_nodes' => null,

            'blocked_nodes' => null,

            'quorum_available' => null,

            'all_synchronized' => false,

            'has_pending_blocks' => null,

            'next_block' => null,

            /*
            |--------------------------------------------------------------------------
            | INTEGRITY INFORMATION
            |--------------------------------------------------------------------------
            */

            'chain_valid' => null,

            'chain_message' => null,

            'invalid_chain_block' => null,

            'data_integrity_valid' => null,

            'checked_snapshots' => null,

            'skipped_snapshots' => null,

            'invalid_blocks' => [],

            /*
            |--------------------------------------------------------------------------
            | BLOCKCHAIN JOB STATISTICS
            |--------------------------------------------------------------------------
            */

            'queued_jobs' => null,

            'total_jobs' => null,

            'completed_jobs' => null,

            'pending_jobs' => null,

            'processing_jobs' => null,

            'failed_jobs' => null,

            'retrying_jobs' => null,

            'retried_completed_jobs' => null,

            'average_duration' => null,

            /*
            |--------------------------------------------------------------------------
            | LATEST CONSENSUS RESULT
            |--------------------------------------------------------------------------
            */

            'latest_job' => null,

            'latest_result' => null,

            'latest_completed_job' => null,

            'latest_completed_result' => null,

            'recent_jobs' => collect(),

            /*
            |--------------------------------------------------------------------------
            | NODE DETAIL
            |--------------------------------------------------------------------------
            */

            'nodes' => [],

            'checked_at' => now(),

            'error' => null,

            'errors' => [],
        ];

        /*
        |--------------------------------------------------------------------------
        | 1. VERIFY CENTRAL BLOCKCHAIN
        |--------------------------------------------------------------------------
        */

        try {

            $blockchain = app(
                BlockchainService::class
            );

            $chain = $blockchain->verifyChain();

            $data['chain_valid'] =
                $chain['valid'] ?? null;

            $data['chain_message'] =
                $chain['message'] ?? null;

            $data['invalid_chain_block'] =
                $chain['invalid_block'] ?? null;

            $head = DB::connection('mysql')
                ->table('blockchain_records')
                ->orderByDesc('block_number')
                ->first([
                    'block_number',
                    'block_hash',
                ]);

            $data['central_block_number'] = $head
                ? (int) $head->block_number
                : 0;

            $data['central_block_hash'] =
                $head?->block_hash;

        } catch (Throwable $exception) {

            report($exception);

            $data['errors'][] =
                'Ledger pusat blockchain tidak dapat diperiksa.';
        }

        /*
        |--------------------------------------------------------------------------
        | 2. VERIFY DATA INTEGRITY
        |--------------------------------------------------------------------------
        */

        try {

            $blockchain = app(
                BlockchainService::class
            );

            $integrity =
                $blockchain->verifyDataIntegrity();

            $data['data_integrity_valid'] =
                $integrity['valid'] ?? null;

            $data['checked_snapshots'] =
                $integrity['checked'] ?? null;

            $data['skipped_snapshots'] =
                $integrity['skipped'] ?? null;

            $data['invalid_blocks'] =
                $integrity['invalid_blocks'] ?? [];

        } catch (Throwable $exception) {

            report($exception);

            $data['errors'][] =
                'Verifikasi integritas data blockchain tidak dapat dilakukan.';
        }

        /*
        |--------------------------------------------------------------------------
        | 3. CONSENSUS NETWORK MONITORING
        |--------------------------------------------------------------------------
        */

        $plan = [];

        try {

            $sync = app(
                BlockchainSynchronizationService::class
            );

            $plan = $sync->getPlan();

            $data['available'] =
                ($plan['success'] ?? false) === true;

            /*
            |--------------------------------------------------------------------------
            | NETWORK IDENTITY
            |--------------------------------------------------------------------------
            */

            $data['network_id'] =
                $plan['network_id']
                ?? $data['network_id'];

            $data['algorithm'] =
                $plan['algorithm']
                ?? $data['algorithm'];

            $data['status'] =
                $plan['status'] ?? 'unknown';

            /*
            |--------------------------------------------------------------------------
            | CENTRAL LEDGER INFORMATION
            |--------------------------------------------------------------------------
            */

            $data['central_block_number'] =
                $plan['central_block_number']
                ?? $data['central_block_number'];

            $data['central_block_hash'] =
                $plan['central_block_hash']
                ?? $data['central_block_hash'];

            $data['checkpoint_number'] =
                $plan['checkpoint_number'] ?? null;

            /*
            |--------------------------------------------------------------------------
            | VALIDATOR INFORMATION
            |--------------------------------------------------------------------------
            */

            $data['total_validators'] =
                $plan['total_validators']
                ?? count($configuredNodes);

            $data['required_votes'] =
                $plan['required_votes'] ?? null;

            $data['ready_validators'] =
                $plan['ready_validators'] ?? 0;

            /*
            |--------------------------------------------------------------------------
            | SYNCHRONIZATION INFORMATION
            |--------------------------------------------------------------------------
            */

            $data['synchronized_nodes'] =
                $plan['synchronized_nodes'] ?? 0;

            $data['unavailable_nodes'] =
                $plan['unavailable_nodes'] ?? null;

            $data['blocked_nodes'] =
                $plan['blocked_nodes'] ?? null;

            $data['quorum_available'] =
                $plan['quorum_available'] ?? null;

            $data['all_synchronized'] =
                $plan['all_synchronized'] ?? false;

            $data['has_pending_blocks'] =
                $plan['has_pending_blocks'] ?? null;

            $data['next_block'] =
                $plan['next_block'] ?? null;

            if (! $data['available']) {

                $data['errors'][] =
                    'Pemeriksaan rencana sinkronisasi blockchain tidak berhasil.';
            }

        } catch (Throwable $exception) {

            report($exception);

            $data['available'] = false;

            $data['status'] = 'monitoring_error';

            $data['errors'][] =
                'Status jaringan blockchain tidak dapat dimuat.';
        }

        /*
        |--------------------------------------------------------------------------
        | 4. NODE DATABASE CONNECTIONS
        |--------------------------------------------------------------------------
        */

        $connections = [

            'node-1' => 'blockchain_node_1',

            'node-2' => 'blockchain_node_2',

            'node-3' => 'blockchain_node_3',

        ];

        /*
        |--------------------------------------------------------------------------
        | 5. VALIDATOR DETAIL
        |--------------------------------------------------------------------------
        */

        foreach ($configuredNodes as $nodeId => $node) {

            $nodePlan =
                $plan['nodes'][$nodeId] ?? [];

            $status =
                $nodePlan['status'] ?? 'unknown';

            $online =
                ($nodePlan['online'] ?? false) === true;

            /*
            |--------------------------------------------------------------------------
            | NODE CHAIN VALIDITY
            |--------------------------------------------------------------------------
            |
            | Tidak menganggap node offline memiliki chain invalid.
            | Status null berarti belum dapat diverifikasi.
            |
            */

            $chainValid = match ($status) {

                'synchronized',
                'behind',
                'bootstrap_required',
                'node_ahead_of_central',
                'chain_conflict' => true,

                default => null,
            };

            $result = [

                'node_id' => $nodeId,

                'name' =>
                    $node['name'] ?? $nodeId,

                'url' =>
                    $node['url'] ?? '-',

                'online' => $online,

                'status' => $status,

                'chain_valid' => $chainValid,

                'block_number' =>
                    $nodePlan['block_number'] ?? null,

                'block_hash' =>
                    $nodePlan['block_hash'] ?? null,

                'missing_blocks' =>
                    $nodePlan['missing_blocks'] ?? null,

                'next_block' =>
                    $nodePlan['next_block'] ?? null,

                'total_blocks' => null,

                'total_votes' => null,

                'total_commits' => null,

                'latency_ms' => null,

                'synchronized' =>
                    $status === 'synchronized',

                'error' => null,
            ];

            /*
            |--------------------------------------------------------------------------
            | 6. NODE STATISTICS
            |--------------------------------------------------------------------------
            |
            | Statistik diambil dari database validator lokal.
            | Node offline ditampilkan sebagai unavailable,
            | bukan sebagai node dengan nol blok.
            |
            */

            if (
                $online
                && isset($connections[$nodeId])
            ) {

                try {

                    $connection = DB::connection(
                        $connections[$nodeId]
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | TOTAL BLOCKS
                    |--------------------------------------------------------------------------
                    */

                    $result['total_blocks'] =
                        $connection
                            ->table('blockchain_records')
                            ->count();

                    /*
                    |--------------------------------------------------------------------------
                    | TOTAL VOTES
                    |--------------------------------------------------------------------------
                    */

                    $result['total_votes'] =
                        $connection
                            ->table('blockchain_votes')
                            ->count();

                    /*
                    |--------------------------------------------------------------------------
                    | TOTAL COMMITS
                    |--------------------------------------------------------------------------
                    */

                    $result['total_commits'] =
                        $connection
                            ->table('blockchain_commits')
                            ->count();

                } catch (Throwable $exception) {

                    report($exception);

                    $result['error'] =
                        'Statistik database validator tidak tersedia.';

                    $data['errors'][] =
                        'Statistik '.$nodeId.' tidak dapat dimuat.';
                }
            }

            $data['nodes'][] = $result;
        }

        /*
        |--------------------------------------------------------------------------
        | 7. NETWORK SUMMARY
        |--------------------------------------------------------------------------
        */

        $data['online_nodes'] = collect(
            $data['nodes']
        )
            ->whereStrict('online', true)
            ->count();

        $data['valid_nodes'] = collect(
            $data['nodes']
        )
            ->whereStrict('chain_valid', true)
            ->count();

        /*
        |--------------------------------------------------------------------------
        | 8. BLOCKCHAIN QUEUE MONITORING
        |--------------------------------------------------------------------------
        */

        try {

            $data['queued_jobs'] =
                DB::connection('mysql')
                    ->table('jobs')
                    ->where('queue', 'blockchain')
                    ->count();

            $summary = DistributedJobLog::query()
                ->where(
                    'job_name',
                    'BlockchainSynchronizationJob'
                )
                ->selectRaw(
                    'status, COUNT(*) as total'
                )
                ->groupBy('status')
                ->pluck('total', 'status');

            $data['total_jobs'] =
                (int) $summary->sum();

            $data['completed_jobs'] =
                (int) ($summary['completed'] ?? 0);

            $data['pending_jobs'] =
                (int) ($summary['pending'] ?? 0);

            $data['processing_jobs'] =
                (int) ($summary['processing'] ?? 0);

            $data['failed_jobs'] =
                (int) ($summary['failed'] ?? 0);

            $data['retrying_jobs'] =
                (int) ($summary['retrying'] ?? 0);

            /*
            |--------------------------------------------------------------------------
            | SUCCESSFUL RETRIES
            |--------------------------------------------------------------------------
            */

            $data['retried_completed_jobs'] =
                DistributedJobLog::query()
                    ->where(
                        'job_name',
                        'BlockchainSynchronizationJob'
                    )
                    ->where('status', 'completed')
                    ->where('attempts', '>', 1)
                    ->count();

            /*
            |--------------------------------------------------------------------------
            | AVERAGE BLOCKCHAIN JOB DURATION
            |--------------------------------------------------------------------------
            */

            $averageDuration =
                DistributedJobLog::query()
                    ->where(
                        'job_name',
                        'BlockchainSynchronizationJob'
                    )
                    ->where('status', 'completed')
                    ->avg('duration_seconds');

            $data['average_duration'] =
                $averageDuration !== null
                    ? round(
                        (float) $averageDuration,
                        4
                    )
                    : null;

            /*
            |--------------------------------------------------------------------------
            | 9. BLOCKCHAIN SYNCHRONIZATION HISTORY
            |--------------------------------------------------------------------------
            */

            $data['recent_jobs'] =
                DistributedJobLog::query()
                    ->where(
                        'job_name',
                        'BlockchainSynchronizationJob'
                    )
                    ->latest('id')
                    ->limit(10)
                    ->get();

            /*
            |--------------------------------------------------------------------------
            | LATEST BLOCKCHAIN JOB
            |--------------------------------------------------------------------------
            */

            $data['latest_job'] =
                $data['recent_jobs']->first();

            $data['latest_result'] =
                $data['latest_job']?->result;

            /*
            |--------------------------------------------------------------------------
            | LATEST COMPLETED BLOCKCHAIN JOB
            |--------------------------------------------------------------------------
            */

            $data['latest_completed_job'] =
                DistributedJobLog::query()
                    ->where(
                        'job_name',
                        'BlockchainSynchronizationJob'
                    )
                    ->where('status', 'completed')
                    ->latest('id')
                    ->first();

            $data['latest_completed_result'] =
                $data['latest_completed_job']?->result;

        } catch (Throwable $exception) {

            report($exception);

            $data['errors'][] =
                'Riwayat pekerjaan blockchain tidak dapat dimuat.';
        }

        /*
        |--------------------------------------------------------------------------
        | 10. FINAL MONITORING STATUS
        |--------------------------------------------------------------------------
        */

        if ($data['chain_valid'] === false) {

            $data['status'] = 'invalid_chain';

            $data['all_synchronized'] = false;

        } elseif (
            $data['data_integrity_valid'] === false
        ) {

            $data['status'] = 'invalid_data';

        } elseif (! $data['available']) {

            $data['status'] =
                $data['status'] === 'unknown'
                    ? 'monitoring_error'
                    : $data['status'];
        }

        $data['error'] = ! empty($data['errors'])
            ? implode(' ', array_unique($data['errors']))
            : null;

        $data['checked_at'] = now();

        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | DISTRIBUTED SYSTEM MONITORING
    |--------------------------------------------------------------------------
    */

    private function getDistributedMonitoring(): array
    {
        $data = [

            'available' => false,

            'total_jobs' => 0,

            'completed_jobs' => 0,

            'pending_jobs' => 0,

            'processing_jobs' => 0,

            'retrying_jobs' => 0,

            'failed_jobs' => 0,

            'queued_jobs' => 0,

            'retried_completed_jobs' => 0,

            'etl_completed' => 0,

            'blockchain_completed' => 0,

            'blockchain_failed' => 0,

            'total_workers' => 0,

            'average_duration' => 0,

            'workers' => collect(),

            'recent_jobs' => collect(),

            'recent_etl' => collect(),

            'recent_blockchain' => collect(),

            'queue_breakdown' => [

                'warehouse' => 0,

                'blockchain' => 0,

                'distributed' => 0,

            ],

            'error' => null,
        ];

        try {

            /*
            |--------------------------------------------------------------------------
            | JOB SUMMARY
            |--------------------------------------------------------------------------
            */

            $summary = DistributedJobLog::query()
                ->selectRaw(
                    'status, COUNT(*) as total'
                )
                ->groupBy('status')
                ->pluck('total', 'status');

            $data['total_jobs'] =
                (int) $summary->sum();

            $data['completed_jobs'] =
                (int) ($summary['completed'] ?? 0);

            $data['pending_jobs'] =
                (int) ($summary['pending'] ?? 0);

            $data['processing_jobs'] =
                (int) ($summary['processing'] ?? 0);

            $data['retrying_jobs'] =
                (int) ($summary['retrying'] ?? 0);

            $data['failed_jobs'] =
                (int) ($summary['failed'] ?? 0);

            /*
            |--------------------------------------------------------------------------
            | ACTIVE QUEUE RECORDS
            |--------------------------------------------------------------------------
            |
            | Mencakup antrean Warehouse,
            | Blockchain dan Distributed.
            |
            */

            $queues = DB::connection('mysql')
                ->table('jobs')
                ->whereIn('queue', [
                    'warehouse',
                    'blockchain',
                    'distributed',
                ])
                ->selectRaw(
                    'queue, COUNT(*) as total'
                )
                ->groupBy('queue')
                ->pluck('total', 'queue');

            $data['queue_breakdown'] = [

                'warehouse' =>
                    (int) ($queues['warehouse'] ?? 0),

                'blockchain' =>
                    (int) ($queues['blockchain'] ?? 0),

                'distributed' =>
                    (int) ($queues['distributed'] ?? 0),
            ];

            $data['queued_jobs'] =
                array_sum($data['queue_breakdown']);

            /*
            |--------------------------------------------------------------------------
            | SUCCESSFUL RETRIES
            |--------------------------------------------------------------------------
            */

            $data['retried_completed_jobs'] =
                DistributedJobLog::query()
                    ->where('status', 'completed')
                    ->where('attempts', '>', 1)
                    ->count();

            /*
            |--------------------------------------------------------------------------
            | ETL JOB STATISTICS
            |--------------------------------------------------------------------------
            */

            $data['etl_completed'] =
                DistributedJobLog::query()
                    ->where(
                        'job_name',
                        'WarehouseEtlJob'
                    )
                    ->where('status', 'completed')
                    ->count();

            /*
            |--------------------------------------------------------------------------
            | BLOCKCHAIN JOB STATISTICS
            |--------------------------------------------------------------------------
            */

            $data['blockchain_completed'] =
                DistributedJobLog::query()
                    ->where(
                        'job_name',
                        'BlockchainSynchronizationJob'
                    )
                    ->where('status', 'completed')
                    ->count();

            $data['blockchain_failed'] =
                DistributedJobLog::query()
                    ->where(
                        'job_name',
                        'BlockchainSynchronizationJob'
                    )
                    ->where('status', 'failed')
                    ->count();

            /*
            |--------------------------------------------------------------------------
            | AVERAGE JOB DURATION
            |--------------------------------------------------------------------------
            */

            $data['average_duration'] = round(

                (float) DistributedJobLog::query()
                    ->where('status', 'completed')
                    ->avg('duration_seconds'),

                4

            );

            /*
            |--------------------------------------------------------------------------
            | WORKER HISTORY
            |--------------------------------------------------------------------------
            */

            $data['workers'] =
                DistributedJobLog::query()

                    ->whereNotNull('worker_id')

                    ->selectRaw("

                        worker_id,

                        COUNT(*) as total_jobs,

                        SUM(
                            CASE
                                WHEN status = 'completed'
                                THEN 1 ELSE 0
                            END
                        ) as completed_jobs,

                        SUM(
                            CASE
                                WHEN status = 'failed'
                                THEN 1 ELSE 0
                            END
                        ) as failed_jobs,

                        MAX(started_at) as last_activity

                    ")

                    ->groupBy('worker_id')

                    ->orderBy('worker_id')

                    ->get();

            $data['total_workers'] =
                $data['workers']->count();

            /*
            |--------------------------------------------------------------------------
            | RECENT JOB HISTORY
            |--------------------------------------------------------------------------
            */

            $data['recent_jobs'] =
                DistributedJobLog::query()
                    ->latest('id')
                    ->limit(15)
                    ->get();

            /*
            |--------------------------------------------------------------------------
            | RECENT ETL HISTORY
            |--------------------------------------------------------------------------
            */

            $data['recent_etl'] =
                DistributedJobLog::query()
                    ->where(
                        'job_name',
                        'WarehouseEtlJob'
                    )
                    ->latest('id')
                    ->limit(10)
                    ->get();

            /*
            |--------------------------------------------------------------------------
            | RECENT BLOCKCHAIN HISTORY
            |--------------------------------------------------------------------------
            */

            $data['recent_blockchain'] =
                DistributedJobLog::query()
                    ->where(
                        'job_name',
                        'BlockchainSynchronizationJob'
                    )
                    ->latest('id')
                    ->limit(10)
                    ->get();

            $data['available'] = true;

        } catch (Throwable $exception) {

            report($exception);

            $data['error'] =
                'Data monitoring pekerjaan tidak dapat dimuat.';
        }

        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | WORKER HEARTBEAT MONITORING
    |--------------------------------------------------------------------------
    */

    private function getWorkerHeartbeat(): array
    {
        $data = [

            'available' => false,

            'total_workers' => 0,

            'online_workers' => 0,

            'offline_workers' => 0,

            'processing_workers' => 0,

            'workers' => collect(),

            'error' => null,

        ];

        try {

            /*
            |--------------------------------------------------------------------------
            | GET REGISTERED WORKERS
            |--------------------------------------------------------------------------
            */

            $workers = DistributedWorker::query()

                ->orderBy('worker_id')

                ->get()

                ->map(function ($worker) {

                    return [

                        'worker_id' =>
                            $worker->worker_id,

                        'hostname' =>
                            $worker->hostname,

                        'process_id' =>
                            $worker->process_id,

                        'queue_connection' =>
                            $worker->queue_connection,

                        'queue_name' =>
                            $worker->queue_name,

                        'status' =>
                            $worker->runtime_status,

                        'current_job' =>
                            $worker->current_job,

                        'heartbeat_age' =>
                            $worker->heartbeat_age,

                        'started_at' =>
                            $worker->started_at,

                        'last_heartbeat_at' =>
                            $worker->last_heartbeat_at,

                    ];
                });

            /*
            |--------------------------------------------------------------------------
            | TOTAL REGISTERED WORKERS
            |--------------------------------------------------------------------------
            */

            $data['workers'] = $workers;

            $data['total_workers'] =
                $workers->count();

            /*
            |--------------------------------------------------------------------------
            | ONLINE WORKERS
            |--------------------------------------------------------------------------
            */

            $data['online_workers'] =
                $workers
                    ->where('status', 'online')
                    ->count();

            /*
            |--------------------------------------------------------------------------
            | PROCESSING WORKERS
            |--------------------------------------------------------------------------
            */

            $data['processing_workers'] =
                $workers
                    ->where('status', 'processing')
                    ->count();

            /*
            |--------------------------------------------------------------------------
            | OFFLINE WORKERS
            |--------------------------------------------------------------------------
            */

            $data['offline_workers'] =
                $workers
                    ->where('status', 'offline')
                    ->count();

            /*
            |--------------------------------------------------------------------------
            | HEARTBEAT MONITORING AVAILABLE
            |--------------------------------------------------------------------------
            */

            $data['available'] = true;

        } catch (Throwable $exception) {

            report($exception);

            $data['error'] =
                'Informasi heartbeat worker tidak dapat dimuat.';
        }

        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | AUTOMATIC DISTRIBUTED MONITORING
    |--------------------------------------------------------------------------
    |
    | Digunakan untuk auto refresh worker dan job.
    | Interval pembaruan: 5 detik.
    |
    */

    public function distributedData()
    {
        $distributed =
            $this->getDistributedMonitoring();

        $workerHeartbeat =
            $this->getWorkerHeartbeat();

        return response()->json([

            'success' =>
                $distributed['available']
                && $workerHeartbeat['available'],

            /*
            |--------------------------------------------------------------------------
            | RENDER DISTRIBUTED MONITORING
            |--------------------------------------------------------------------------
            */

            'html' => view(
                'hrd.monitoring.index',
                [
                    'distributed' => $distributed,

                    'workerHeartbeat' => $workerHeartbeat,

                    'monitoringMode' => 'distributed',

                    'checkedAt' => now(),
                ]
            )->render(),

            /*
            |--------------------------------------------------------------------------
            | SUMMARY CARDS
            |--------------------------------------------------------------------------
            */

            'etl_completed' =>
                $distributed['available']
                    ? $distributed['etl_completed']
                    : '-',

            'queued_jobs' =>
                $distributed['available']
                    ? $distributed['queued_jobs']
                    : '-',

            'total_workers' =>
                $distributed['available']
                    ? $distributed['total_workers']
                    : '-',

            /*
            |--------------------------------------------------------------------------
            | BLOCKCHAIN JOB SUMMARY
            |--------------------------------------------------------------------------
            */

            'blockchain_completed' =>
                $distributed['available']
                    ? $distributed['blockchain_completed']
                    : null,

            'blockchain_failed' =>
                $distributed['available']
                    ? $distributed['blockchain_failed']
                    : null,

            'queue_breakdown' =>
                $distributed['available']
                    ? $distributed['queue_breakdown']
                    : null,

            /*
            |--------------------------------------------------------------------------
            | REFRESH TIMESTAMP
            |--------------------------------------------------------------------------
            */

            'checked_at' => now()
                ->setTimezone('Asia/Makassar')
                ->format('d/m/Y H:i:s'),

        ])->header(
            'Cache-Control',
            'no-store'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AUTOMATIC INFRASTRUCTURE MONITORING
    |--------------------------------------------------------------------------
    |
    | Digunakan untuk auto refresh Data Warehouse
    | dan Blockchain Network.
    | Interval pembaruan: 15 detik.
    |
    */

    public function infrastructureData()
    {
        $warehouse =
            $this->getWarehouseMonitoring();

        $blockchain =
            $this->getBlockchainMonitoring();

        return response()->json([

            /*
            |--------------------------------------------------------------------------
            | RESPONSE STATUS
            |--------------------------------------------------------------------------
            |
            | Success menunjukkan respons monitoring
            | berhasil dirender, bukan seluruh node sehat.
            |
            */

            'success' => true,

            /*
            |--------------------------------------------------------------------------
            | RENDER INFRASTRUCTURE MONITORING
            |--------------------------------------------------------------------------
            */

            'html' => view(
                'hrd.monitoring.index',
                [
                    'warehouse' => $warehouse,

                    'blockchain' => $blockchain,

                    'monitoringMode' => 'infrastructure',

                    'checkedAt' => now(),
                ]
            )->render(),

            /*
            |--------------------------------------------------------------------------
            | BLOCKCHAIN SUMMARY
            |--------------------------------------------------------------------------
            */

            'total_nodes' =>
                $blockchain['total_nodes'],

            'online_nodes' =>
                $blockchain['online_nodes'],

            'valid_nodes' =>
                $blockchain['valid_nodes'],

            'central_block_number' =>
                $blockchain['central_block_number'],

            'synchronized_nodes' =>
                $blockchain['synchronized_nodes'],

            'ready_validators' =>
                $blockchain['ready_validators'],

            'required_votes' =>
                $blockchain['required_votes'],

            'quorum_available' =>
                $blockchain['quorum_available'],

            'all_synchronized' =>
                $blockchain['all_synchronized'],

            'blockchain_status' =>
                $blockchain['status'],

            'chain_valid' =>
                $blockchain['chain_valid'],

            'data_integrity_valid' =>
                $blockchain['data_integrity_valid'],

            'has_pending_blocks' =>
                $blockchain['has_pending_blocks'],

            'next_block' =>
                $blockchain['next_block'],

            'blockchain_available' =>
                $blockchain['available'],

            'warehouse_connected' =>
                $warehouse['connected'],

            /*
            |--------------------------------------------------------------------------
            | REFRESH TIMESTAMP
            |--------------------------------------------------------------------------
            */

            'checked_at' => now()
                ->setTimezone('Asia/Makassar')
                ->format('d/m/Y H:i:s'),

        ])->header(
            'Cache-Control',
            'no-store'
        );
    }
}
