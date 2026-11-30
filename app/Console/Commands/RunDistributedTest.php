<?php

namespace App\Console\Commands;

use App\Jobs\DistributedTestJob;
use App\Models\DistributedJobLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class RunDistributedTest extends Command
{
    /*
    |--------------------------------------------------------------------------
    | COMMAND SIGNATURE
    |--------------------------------------------------------------------------
    */

    protected $signature = 'distributed:test

        {--jobs=12 : Jumlah pekerjaan}

        {--seconds=3 : Durasi simulasi pekerjaan}

        {--queue=distributed : Nama antrean}

        {--fail-first : Gagal pada percobaan pertama}

        {--always-fail : Selalu gagal}';

    /*
    |--------------------------------------------------------------------------
    | COMMAND DESCRIPTION
    |--------------------------------------------------------------------------
    */

    protected $description =
        'Menjalankan pengujian Distributed Task Processing';

    /*
    |--------------------------------------------------------------------------
    | HANDLE COMMAND
    |--------------------------------------------------------------------------
    */

    public function handle(): int
    {
        $totalJobs = (int) $this->option('jobs');

        $seconds = (int) $this->option('seconds');

        $queueName = (string) $this->option('queue');

        $simulateFailure = (bool)
            $this->option('fail-first');

        $alwaysFail = (bool)
            $this->option('always-fail');

        /*
        |--------------------------------------------------------------------------
        | VALIDATION
        |--------------------------------------------------------------------------
        */

        if ($totalJobs < 1 || $totalJobs > 100) {

            $this->error(
                'Jumlah job harus antara 1 sampai 100.'
            );

            return self::FAILURE;
        }

        if ($seconds < 1 || $seconds > 10) {

            $this->error(
                'Durasi harus antara 1 sampai 10 detik.'
            );

            return self::FAILURE;
        }

        if (
            ! preg_match(
                '/^[a-zA-Z0-9_-]{1,100}$/D',
                $queueName
            )
        ) {

            $this->error(
                'Nama antrean tidak valid.'
            );

            return self::FAILURE;
        }

        if ($simulateFailure && $alwaysFail) {

            $this->error(
                'Gunakan salah satu mode kegagalan.'
            );

            return self::FAILURE;
        }

        /*
        |--------------------------------------------------------------------------
        | TEST IDENTIFIER
        |--------------------------------------------------------------------------
        */

        $runId = (string) Str::uuid();

        $this->newLine();

        $this->info(
            'DISTRIBUTED TASK PROCESSING'
        );

        $this->line(
            "Run ID       : {$runId}"
        );

        $this->line(
            "Total Jobs   : {$totalJobs}"
        );

        $this->line(
            "Queue        : {$queueName}"
        );

        $this->line(
            "Duration     : {$seconds} seconds"
        );

        $this->newLine();

        $progress = $this->output
            ->createProgressBar($totalJobs);

        $progress->start();

        /*
        |--------------------------------------------------------------------------
        | DISPATCH ALL JOBS
        |--------------------------------------------------------------------------
        */

        for ($i = 1; $i <= $totalJobs; $i++) {

            $jobUuid = (string) Str::uuid();

            DB::connection('mysql')
                ->transaction(function () use (

                    $jobUuid,
                    $runId,
                    $i,
                    $queueName,
                    $seconds,
                    $simulateFailure,
                    $alwaysFail

                ) {

                    DistributedJobLog::create([

                        'job_uuid' =>
                            $jobUuid,

                        'job_name' =>
                            'DistributedTestJob',

                        'queue_name' =>
                            $queueName,

                        'status' =>
                            'pending',

                        'attempts' =>
                            0,

                        'payload' => [

                            'run_id' =>
                                $runId,

                            'task_number' =>
                                $i,

                            'processing_seconds' =>
                                $seconds,

                            'simulate_failure' =>
                                $simulateFailure,

                            'always_fail' =>
                                $alwaysFail,

                        ],

                        'queued_at' =>
                            now('UTC'),

                    ]);

                    DistributedTestJob::dispatch(

                        $jobUuid,

                        $i,

                        $seconds,

                        $simulateFailure,

                        $alwaysFail

                    )
                    ->onConnection('database')
                    ->onQueue($queueName)
                    ->beforeCommit();

                });

            $progress->advance();
        }

        $progress->finish();

        $this->newLine(2);

        $this->info(
            'Seluruh pekerjaan berhasil dimasukkan ke antrean.'
        );

        $this->line(
            'Jalankan queue worker untuk memproses pekerjaan.'
        );

        return self::SUCCESS;
    }
}