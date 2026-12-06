<?php

namespace App\Console\Commands;

use App\Jobs\BlockchainSynchronizationJob;
use App\Models\DistributedJobLog;
use App\Services\BlockchainSynchronizationService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Bus;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use LogicException;
use Throwable;

class DispatchBlockchainSync extends Command
{
    /*
    |--------------------------------------------------------------------------
    | COMMAND SIGNATURE
    |--------------------------------------------------------------------------
    */

    protected $signature = 'blockchain:dispatch
                            {--force : Jalankan pemeriksaan meskipun semua node sudah sinkron}';

    protected $description =
        'Mengirim pekerjaan sinkronisasi Blockchain ke Distributed Queue';

    /*
    |--------------------------------------------------------------------------
    | HANDLE COMMAND
    |--------------------------------------------------------------------------
    */

    public function handle(
        BlockchainSynchronizationService $syncService
    ): int {

        $database = DB::connection('mysql');

        $lockAcquired = false;

        try {

            /*
            |--------------------------------------------------------------------------
            | VALIDATE MAIN SERVER
            |--------------------------------------------------------------------------
            */

            $nodeId = (string) config(
                'blockchain.node_id',
                'main'
            );

            if ($nodeId !== 'main') {

                throw new LogicException(
                    'Dispatcher Blockchain hanya boleh '
                    .'dijalankan pada server utama.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | VALIDATE QUEUE DATABASE CONNECTION
            |--------------------------------------------------------------------------
            */

            $queueConnection = config(
                'queue.connections.database.connection'
            ) ?: config('database.default');

            if ($queueConnection !== 'mysql') {

                throw new LogicException(
                    'Queue dan Distributed Job Log '
                    .'harus menggunakan koneksi mysql yang sama.'
                );

            }

            /*
            |--------------------------------------------------------------------------
            | DISPATCH LOCK
            |--------------------------------------------------------------------------
            */

            $lock = $database->selectOne(
                'SELECT GET_LOCK(?, 0) AS acquired',
                ['hrd_blockchain_dispatch'],
                false
            );

            if ((int) ($lock->acquired ?? 0) !== 1) {

                $this->warn(
                    'Dispatcher Blockchain lain sedang berjalan.'
                );

                return self::SUCCESS;

            }

            $lockAcquired = true;

            /*
            |--------------------------------------------------------------------------
            | PREVENT DUPLICATE ACTIVE JOB
            |--------------------------------------------------------------------------
            */

            $existing = DistributedJobLog::where(
                'job_name',
                'BlockchainSynchronizationJob'
            )
                ->whereIn('status', [
                    'pending',
                    'processing',
                    'retrying',
                ])
                ->latest('id')
                ->first();

            if ($existing) {

                $this->warn(
                    'Masih terdapat pekerjaan Blockchain aktif.'
                );

                $this->line(
                    'Job UUID : '.$existing->job_uuid
                );

                $this->line(
                    'Status   : '.$existing->status
                );

                $this->line(
                    'Pekerjaan baru tidak ditambahkan.'
                );

                return self::SUCCESS;

            }

            /*
            |--------------------------------------------------------------------------
            | CHECK BLOCKCHAIN SYNCHRONIZATION PLAN
            |--------------------------------------------------------------------------
            */

            $plan = $syncService->getPlan();

            $force = (bool) $this->option('force');

            /*
            |--------------------------------------------------------------------------
            | BLOCK UNSAFE SYNCHRONIZATION
            |--------------------------------------------------------------------------
            */

            if ($plan['blocked_nodes'] > 0) {

                $this->error(
                    'Sinkronisasi dihentikan karena '
                    .'terdapat validator atau chain tidak valid.'
                );

                $this->line(
                    'Blocked Nodes : '.$plan['blocked_nodes']
                );

                return self::FAILURE;

            }

            /*
            |--------------------------------------------------------------------------
            | SKIP SYNCHRONIZED NETWORK
            |--------------------------------------------------------------------------
            */

            if (
                $plan['all_synchronized']
                && ! $force
            ) {

                $this->info(
                    'Seluruh node sudah tersinkronisasi.'
                );

                $this->line(
                    'Central Block : '
                    .$plan['central_block_number']
                );

                $this->line(
                    'Synchronized Nodes : '
                    .$plan['synchronized_nodes']
                    .'/'.$plan['total_validators']
                );

                $this->line(
                    'Tidak ada pekerjaan baru yang ditambahkan.'
                );

                return self::SUCCESS;

            }

            /*
            |--------------------------------------------------------------------------
            | WAIT FOR NODE RECOVERY
            |--------------------------------------------------------------------------
            */

            if (
                ! $plan['all_synchronized']
                && $plan['next_block'] === null
            ) {

                $this->warn(
                    'Menunggu node yang belum tersedia.'
                );

                $this->line(
                    'Unavailable Nodes : '
                    .$plan['unavailable_nodes']
                );

                return self::SUCCESS;

            }

            /*
            |--------------------------------------------------------------------------
            | GENERATE JOB UUID
            |--------------------------------------------------------------------------
            */

            $jobUuid = (string) Str::uuid();

            /*
            |--------------------------------------------------------------------------
            | CREATE LOG AND DISPATCH JOB
            |--------------------------------------------------------------------------
            |
            | Log dan antrean dibuat dalam transaksi
            | database yang sama.
            |
            */

            $database->transaction(
                function () use (
                    $jobUuid,
                    $plan,
                    $force
                ) {

                    DistributedJobLog::create([

                        'job_uuid' => $jobUuid,

                        'job_name' =>
                            'BlockchainSynchronizationJob',

                        'queue_name' => 'blockchain',

                        'status' => 'pending',

                        'attempts' => 0,

                        'payload' => [

                            'operation' =>
                                'blockchain:synchronize',

                            'algorithm' =>
                                $plan['algorithm'],

                            'network_id' =>
                                $plan['network_id'],

                            'central_block_number' =>
                                $plan['central_block_number'],

                            'next_block' =>
                                $plan['next_block'],

                            'total_validators' =>
                                $plan['total_validators'],

                            'required_votes' =>
                                $plan['required_votes'],

                            'ready_validators' =>
                                $plan['ready_validators'],

                            'synchronized_nodes' =>
                                $plan['synchronized_nodes'],

                            'unavailable_nodes' =>
                                $plan['unavailable_nodes'],

                            'force' => $force,

                            'mode' => $force
                                ? 'MANUAL CHECK'
                                : 'AUTOMATIC SYNC',

                        ],

                        'queued_at' => now('UTC'),

                    ]);

                    $job = (
                        new BlockchainSynchronizationJob(
                            $jobUuid
                        )
                    )
                        ->onConnection('database')
                        ->onQueue('blockchain')
                        ->beforeCommit();

                    Bus::dispatch($job);

                }
            );

            /*
            |--------------------------------------------------------------------------
            | DISPLAY DISPATCH RESULT
            |--------------------------------------------------------------------------
            */

            $this->newLine();

            $this->info(
                '========================================'
            );

            $this->info(
                'BLOCKCHAIN SYNCHRONIZATION DISPATCHER'
            );

            $this->info(
                '========================================'
            );

            $this->line(
                'Job UUID       : '.$jobUuid
            );

            $this->line(
                'Queue          : blockchain'
            );

            $this->line(
                'Algorithm      : signed-quorum'
            );

            $this->line(
                'Central Block  : '
                .$plan['central_block_number']
            );

            $this->line(
                'Next Block     : '
                .($plan['next_block'] ?? '-')
            );

            $this->line(
                'Ready Nodes    : '
                .$plan['ready_validators']
                .'/'.$plan['total_validators']
            );

            $this->line(
                'Required Votes : '
                .$plan['required_votes']
            );

            $this->line(
                'Mode           : '
                .($force
                    ? 'MANUAL CHECK'
                    : 'AUTOMATIC SYNC')
            );

            $this->info(
                'Status         : PENDING'
            );

            $this->newLine();

            $this->info(
                'Pekerjaan Blockchain berhasil dimasukkan ke antrean.'
            );

            return self::SUCCESS;

        } catch (Throwable $exception) {

            report($exception);

            $this->error(
                'Gagal mengirim pekerjaan Blockchain.'
            );

            $this->line(
                'Periksa konfigurasi dan log Laravel.'
            );

            return self::FAILURE;

        } finally {

            /*
            |--------------------------------------------------------------------------
            | RELEASE DISPATCH LOCK
            |--------------------------------------------------------------------------
            */

            if ($lockAcquired) {

                try {

                    $database->selectOne(
                        'SELECT RELEASE_LOCK(?) AS released',
                        ['hrd_blockchain_dispatch'],
                        false
                    );

                } catch (Throwable $exception) {

                    report($exception);

                }

            }
        }
    }
}
