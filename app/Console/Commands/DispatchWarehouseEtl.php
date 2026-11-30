<?php

namespace App\Console\Commands;

use App\Jobs\WarehouseEtlJob;
use App\Models\DistributedJobLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class DispatchWarehouseEtl extends Command
{
    /*
    |--------------------------------------------------------------------------
    | COMMAND SIGNATURE
    |--------------------------------------------------------------------------
    */

    protected $signature = 'warehouse:dispatch
                            {--full : Jalankan full synchronization}';

    protected $description =
        'Mengirim pekerjaan ETL ke Distributed Queue';

    /*
    |--------------------------------------------------------------------------
    | HANDLE COMMAND
    |--------------------------------------------------------------------------
    */

    public function handle(): int
    {
        $database = DB::connection('mysql');

        $lockAcquired = false;

        try {

            /*
            |--------------------------------------------------------------------------
            | DISPATCH LOCK
            |--------------------------------------------------------------------------
            */

            $lock = $database->selectOne(

                'SELECT GET_LOCK(?, 0) AS acquired',

                ['hrd_warehouse_dispatch'],

                false

            );

            if ((int) ($lock->acquired ?? 0) !== 1) {

                $this->warn(
                    'Dispatcher ETL lain sedang berjalan.'
                );

                return self::SUCCESS;

            }

            $lockAcquired = true;

            /*
            |--------------------------------------------------------------------------
            | PREVENT DUPLICATE ETL JOB
            |--------------------------------------------------------------------------
            */

            $existing = DistributedJobLog::where(

                'job_name',

                'WarehouseEtlJob'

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
                    'Masih terdapat pekerjaan ETL aktif.'
                );

                $this->line(
                    'Job UUID: '.$existing->job_uuid
                );

                $this->line(
                    'Status: '.$existing->status
                );

                $this->line(
                    'Pekerjaan baru tidak ditambahkan.'
                );

                return self::SUCCESS;

            }

            /*
            |--------------------------------------------------------------------------
            | GENERATE JOB IDENTIFIER
            |--------------------------------------------------------------------------
            */

            $jobUuid = (string) Str::uuid();

            $fullSync = (bool) $this->option('full');

            /*
            |--------------------------------------------------------------------------
            | CREATE LOG AND DISPATCH JOB
            |--------------------------------------------------------------------------
            */

            $database->transaction(

                function () use (
                    $jobUuid,
                    $fullSync
                ) {

                    DistributedJobLog::create([

                        'job_uuid' => $jobUuid,

                        'job_name' => 'WarehouseEtlJob',

                        'queue_name' => 'warehouse',

                        'status' => 'pending',

                        'attempts' => 0,

                        'payload' => [

                            'command' => 'warehouse:etl',

                            'full_sync' => $fullSync,

                            'mode' => $fullSync
                                ? 'FULL SYNC'
                                : 'INCREMENTAL / AUTO',

                        ],

                        'queued_at' => now('UTC'),

                    ]);

                    WarehouseEtlJob::dispatch(

                        $jobUuid,

                        $fullSync

                    )
                    ->onConnection('database')
                    ->onQueue('warehouse')
                    ->beforeCommit();

                }

            );

            /*
            |--------------------------------------------------------------------------
            | DISPATCH RESULT
            |--------------------------------------------------------------------------
            */

            $this->newLine();

            $this->info(
                '========================================'
            );

            $this->info(
                'WAREHOUSE ETL DISPATCHER'
            );

            $this->info(
                '========================================'
            );

            $this->line(
                'Job UUID : '.$jobUuid
            );

            $this->line(
                'Queue    : warehouse'
            );

            $this->line(
                'Mode     : '.(
                    $fullSync
                        ? 'FULL SYNC'
                        : 'INCREMENTAL / AUTO'
                )
            );

            $this->info(
                'Status   : PENDING'
            );

            $this->newLine();

            $this->info(
                'ETL berhasil dimasukkan ke antrean.'
            );

            return self::SUCCESS;

        } catch (Throwable $exception) {

            report($exception);

            $this->error(
                'Gagal mengirim pekerjaan ETL.'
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

                        ['hrd_warehouse_dispatch'],

                        false

                    );

                } catch (Throwable $exception) {

                    report($exception);

                }

            }

        }
    }
}