<?php

namespace App\Console\Commands;

use App\Models\Departemen;
use App\Models\HasilAssessment;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\PengajuanPengembangan;
use App\Models\RiwayatJabatan;
use App\Models\RiwayatSkill;
use App\Models\Skill;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use LogicException;
use Throwable;

class WarehouseEtl extends Command
{
    protected $signature = 'warehouse:etl
                            {--full : Periksa seluruh data sumber}';

    protected $description =
        'Incremental ETL dengan Checkpoint, Logical Deletion dan SCD Type 2';

    private string $processName = 'warehouse_etl';

    private bool $fullSync = false;

    private ?string $extractFrom = null;

    private string $effectiveAt;

    private array $dimensions = [
        'dim_departemen' => 'departemen_asal_id',
        'dim_jabatan' => 'jabatan_asal_id',
        'dim_skill' => 'skill_asal_id',
        'dim_karyawan' => 'karyawan_asal_id',
    ];

    private array $etlStats = [];

    public function handle(): int
    {
        $dw = DB::connection('warehouse');

        $startTime = microtime(true);

        $lockAcquired = false;
        $checkpointStarted = false;

        $this->etlStats = [
            'extracted' => 0,
            'inserted' => 0,
            'updated' => 0,
            'unchanged' => 0,
            'skipped' => 0,
            'deleted' => 0,
            'restored' => 0,
            'new_versions' => 0,
        ];

        try {

            /*
            |--------------------------------------------------------------------------
            | DATABASE LOCK
            |--------------------------------------------------------------------------
            */

            $lock = $dw->selectOne(
                'SELECT GET_LOCK(?, 0) AS acquired',
                ['hrd_warehouse_etl'],
                false
            );

            if ((int) $lock->acquired !== 1) {

                $this->warn('ETL lain sedang berjalan.');

                return self::FAILURE;
            }

            $lockAcquired = true;

            /*
            |--------------------------------------------------------------------------
            | WAKTU DATABASE SUMBER
            |--------------------------------------------------------------------------
            */

            $sourceClock = DB::selectOne(
    'SELECT UTC_TIMESTAMP(6) AS source_time'
);

$startedAt = $sourceClock->source_time;

            $this->effectiveAt = $startedAt;

            /*
            |--------------------------------------------------------------------------
            | BACA CHECKPOINT
            |--------------------------------------------------------------------------
            */

            $checkpoint = $dw->table('etl_checkpoints')
                ->where('process_name', $this->processName)
                ->first();

            $lastSuccess =
                $checkpoint->last_success_at ?? null;

            $this->fullSync =
                (bool) $this->option('full') ||
                ! $lastSuccess;

            $this->extractFrom = $this->fullSync
                ? null
                : Carbon::parse($lastSuccess)
                    ->subMinutes(5)
                    ->format('Y-m-d H:i:s');

            $this->info('========================================');
            $this->info('DATA WAREHOUSE ETL - SCD TYPE 2');
            $this->info('========================================');

            $this->info(
                'Mode: '.(
                    $this->fullSync
                        ? 'FULL SYNC'
                        : 'INCREMENTAL EXTRACT'
                )
            );

            $this->info('Waktu mulai: '.$startedAt);

            $this->info(
                'Checkpoint terakhir: '.
                ($lastSuccess ?? 'Belum tersedia')
            );

            $this->info(
                'Extract sejak: '.
                ($this->extractFrom ?? 'Seluruh data')
            );

            /*
            |--------------------------------------------------------------------------
            | INISIALISASI CHECKPOINT
            |--------------------------------------------------------------------------
            */

            $dw->table('etl_checkpoints')
                ->insertOrIgnore([
                    'process_name' => $this->processName,
                    'status' => 'pending',
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

            $this->updateCheckpoint($dw, [
                'last_started_at' => $startedAt,
                'last_finished_at' => null,
                'status' => 'running',
                'records_inserted' => 0,
                'records_updated' => 0,
                'records_unchanged' => 0,
                'duration_seconds' => 0,
                'error_message' => null,
            ]);

            $checkpointStarted = true;

            /*
            |--------------------------------------------------------------------------
            | TRANSAKSI ETL
            |--------------------------------------------------------------------------
            */

            $dw->transaction(function () use (
                $dw,
                $startedAt,
                $startTime
            ): void {

                /*
                |--------------------------------------------------------------------------
                | VALIDASI RIWAYAT LAMA
                |--------------------------------------------------------------------------
                */

                if (
                    $dw->table('fact_riwayat_jabatan')
                        ->whereNull('riwayat_jabatan_asal_id')
                        ->exists() ||

                    $dw->table('fact_riwayat_skill')
                        ->whereNull('riwayat_skill_asal_id')
                        ->exists()
                ) {

                    throw new LogicException(
                        'Masih terdapat data riwayat tanpa ID sumber.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | DIM DEPARTEMEN - SCD TYPE 2
                |--------------------------------------------------------------------------
                */

                $departemens = $this->extractQuery(
                    Departemen::query()
                )->get();

                $this->etlStats['extracted'] +=
                    $departemens->count();

                foreach ($departemens as $departemen) {

                    $this->syncDimension(
                        $dw,
                        'dim_departemen',
                        $departemen->id,
                        [
                            'nama_departemen' =>
                                $departemen->nama_departemen,

                            'deskripsi' =>
                                $departemen->deskripsi,
                        ]
                    );
                }

                $departemenMap = $this->currentMap(
                    $dw,
                    'dim_departemen'
                );

                $this->info(
                    'Dim Departemen: '.
                    $departemens->count().
                    ' data diekstrak.'
                );

                /*
                |--------------------------------------------------------------------------
                | DIM JABATAN - SCD TYPE 2
                |--------------------------------------------------------------------------
                */

                $jabatans = $this->extractQuery(
                    Jabatan::query()
                )->get();

                $this->etlStats['extracted'] +=
                    $jabatans->count();

                foreach ($jabatans as $jabatan) {

                    $this->syncDimension(
                        $dw,
                        'dim_jabatan',
                        $jabatan->id,
                        [
                            'nama_jabatan' =>
                                $jabatan->nama_jabatan,

                            'level_jabatan' =>
                                $jabatan->level_jabatan,

                            'tipe_jabatan' =>
                                $jabatan->tipe_jabatan,

                            'urutan_struktural' =>
                                $jabatan->urutan_struktural,

                            'standar_nilai' =>
                                $jabatan->standar_nilai,

                            'deskripsi' =>
                                $jabatan->deskripsi,
                        ]
                    );
                }

                $jabatanMap = $this->currentMap(
                    $dw,
                    'dim_jabatan'
                );

                $this->info(
                    'Dim Jabatan: '.
                    $jabatans->count().
                    ' data diekstrak.'
                );

                /*
                |--------------------------------------------------------------------------
                | DIM SKILL - SCD TYPE 2
                |--------------------------------------------------------------------------
                */

                $skills = $this->extractQuery(
                    Skill::query()
                )->get();

                $this->etlStats['extracted'] +=
                    $skills->count();

                foreach ($skills as $skill) {

                    $this->syncDimension(
                        $dw,
                        'dim_skill',
                        $skill->id,
                        [
                            'nama_skill' =>
                                $skill->nama_skill,

                            'deskripsi' =>
                                $skill->deskripsi,
                        ]
                    );
                }

                $skillMap = $this->currentMap(
                    $dw,
                    'dim_skill'
                );

                $this->info(
                    'Dim Skill: '.
                    $skills->count().
                    ' data diekstrak.'
                );

                /*
                |--------------------------------------------------------------------------
                | PERIKSA PERUBAHAN VERSI DIMENSI INDUK
                |--------------------------------------------------------------------------
                */

                $parentChanged =
                    $this->etlStats['new_versions'] > 0;

                /*
                |--------------------------------------------------------------------------
                | BRIDGE JABATAN SKILL
                |--------------------------------------------------------------------------
                */

                $bridgeQuery = DB::table('jabatan_skill');

                if (! $parentChanged) {

                    $bridgeQuery = $this->extractQuery(
                        $bridgeQuery
                    );
                }

                $jabatanSkills = $bridgeQuery->get();

                $this->etlStats['extracted'] +=
                    $jabatanSkills->count();

                foreach ($jabatanSkills as $item) {

                    if (
                        ! isset($jabatanMap[$item->jabatan_id]) ||
                        ! isset($skillMap[$item->skill_id])
                    ) {

                        throw new LogicException(
                            "Relasi jabatan skill {$item->id} tidak valid."
                        );
                    }

                    $this->syncRecord(
                        $dw,
                        'bridge_jabatan_skill',
                        [
                            'jabatan_id' =>
                                $jabatanMap[$item->jabatan_id],

                            'skill_id' =>
                                $skillMap[$item->skill_id],
                        ],
                        [
                            'level_dibutuhkan' =>
                                $item->level_dibutuhkan,
                        ],
                        false
                    );
                }

                $this->info(
                    'Bridge Jabatan Skill: '.
                    $jabatanSkills->count().
                    ' data diekstrak.'
                );

                /*
                |--------------------------------------------------------------------------
                | DIM KARYAWAN - SCD TYPE 2
                |--------------------------------------------------------------------------
                */

                $karyawanQuery = Karyawan::query();

                if (! $parentChanged) {

                    $karyawanQuery = $this->extractQuery(
                        $karyawanQuery
                    );
                }

                $karyawans = $karyawanQuery->get();

                $this->etlStats['extracted'] +=
                    $karyawans->count();

                foreach ($karyawans as $karyawan) {

                    if (
                        ! isset(
                            $departemenMap[$karyawan->departemen_id]
                        ) ||
                        ! isset(
                            $jabatanMap[$karyawan->jabatan_id]
                        )
                    ) {

                        throw new LogicException(
                            "Relasi karyawan {$karyawan->id} tidak valid."
                        );
                    }

                    $this->syncDimension(
                        $dw,
                        'dim_karyawan',
                        $karyawan->id,
                        [
                            'nik' => $karyawan->nik,

                            'nama' => $karyawan->nama,

                            'departemen_id' =>
                                $departemenMap[
                                    $karyawan->departemen_id
                                ],

                            'jabatan_id' =>
                                $jabatanMap[
                                    $karyawan->jabatan_id
                                ],

                            'tanggal_masuk' =>
                                $this->formatTanggal(
                                    $karyawan->tanggal_masuk
                                ),

                            'status' =>
                                $karyawan->status,
                        ]
                    );

                    if ($karyawan->tanggal_masuk) {

                        $this->getWaktuId(
                            $dw,
                            $karyawan->tanggal_masuk
                        );
                    }
                }

                $karyawanMap = $this->currentMap(
                    $dw,
                    'dim_karyawan'
                );

                $this->info(
                    'Dim Karyawan: '.
                    $karyawans->count().
                    ' data diekstrak.'
                );

                /*
                |--------------------------------------------------------------------------
                | FACT ASSESSMENT
                |--------------------------------------------------------------------------
                */

                $assessmentQuery = HasilAssessment::with([
                    'assessmentPeserta.karyawan',
                    'assessmentPeserta.assessment.jabatan',
                ]);

                if (! $this->fullSync) {

                    $assessmentQuery->where(
                        function ($query) {

                            $this->applyChangedCondition(
                                $query
                            );

                            $query->orWhereHas(
                                'assessmentPeserta',
                                function ($query) {

                                    $query->where(
                                        function ($changed) {

                                            $this->applyChangedCondition(
                                                $changed
                                            );
                                        }
                                    );
                                }
                            );

                            $query->orWhereHas(
                                'assessmentPeserta.assessment',
                                function ($query) {

                                    $query->where(
                                        function ($changed) {

                                            $this->applyChangedCondition(
                                                $changed
                                            );
                                        }
                                    );
                                }
                            );
                        }
                    );
                }

                $hasilAssessments =
                    $assessmentQuery->get();

                $this->etlStats['extracted'] +=
                    $hasilAssessments->count();

                $loaded = 0;
                $skipped = 0;

                foreach ($hasilAssessments as $hasil) {

                    $peserta = $hasil->assessmentPeserta;

                    if (
                        ! $peserta ||
                        ! $peserta->karyawan ||
                        ! $peserta->assessment ||
                        ! $hasil->tanggal_ujian ||
                        ! isset(
                            $karyawanMap[$peserta->karyawan->id]
                        )
                    ) {

                        $skipped++;

                        continue;
                    }

                    $assessment = $peserta->assessment;

                    $keys = [
                        'hasil_assessment_asal_id' =>
                            $hasil->id,
                    ];

                    $this->syncFact(
                        $dw,
                        'fact_assessment',
                        $keys,
                        [
                            'waktu_id' =>
                                $this->getWaktuId(
                                    $dw,
                                    $hasil->tanggal_ujian
                                ),

                            'karyawan_id' =>
                                $karyawanMap[
                                    $peserta->karyawan->id
                                ],

                            'jabatan_id' =>
                                $jabatanMap[
                                    $assessment->jabatan_id
                                ] ?? null,

                            'skill_id' => null,

                            'assessment_asal_id' =>
                                $assessment->id,

                            'nilai_akhir' =>
                                $hasil->nilai_akhir,

                            'standar_nilai' =>
                                $hasil->standar_nilai,

                            'status' =>
                                $hasil->status,

                            'jumlah_peserta' => 1,
                        ],
                        [
                            'karyawan_id' => 'dim_karyawan',
                            'jabatan_id' => 'dim_jabatan',
                            'skill_id' => 'dim_skill',
                        ]
                    );

                    $loaded++;
                }

                $factAssessmentMap = $dw
                    ->table('fact_assessment')
                    ->pluck('id', 'hasil_assessment_asal_id')
                    ->all();

                $this->reportFactLoad(
                    'Fact Assessment',
                    $loaded,
                    $skipped
                );

                /*
                |--------------------------------------------------------------------------
                | FACT PENGEMBANGAN
                |--------------------------------------------------------------------------
                */

                $pengembanganQuery =
                    PengajuanPengembangan::with([
                        'karyawan',
                        'skill',
                        'jabatanAsal',
                        'jabatanTujuan',
                    ]);

                if (! $this->fullSync) {

                    $changedAssessmentIds =
                        $hasilAssessments->pluck('id')->all();

                    $pengembanganQuery->where(
                        function ($query) use (
                            $changedAssessmentIds
                        ) {

                            $this->applyChangedCondition(
                                $query
                            );

                            if (! empty($changedAssessmentIds)) {

                                $query->orWhereIn(
                                    'hasil_assessment_id',
                                    $changedAssessmentIds
                                );
                            }
                        }
                    );
                }

                $pengembangans =
                    $pengembanganQuery->get();

                $this->etlStats['extracted'] +=
                    $pengembangans->count();

                $loaded = 0;
                $skipped = 0;

                foreach ($pengembangans as $pengembangan) {

                    if (
                        ! $pengembangan->karyawan ||
                        ! $pengembangan->tanggal_pengajuan ||
                        ! isset(
                            $karyawanMap[
                                $pengembangan->karyawan_id
                            ]
                        )
                    ) {

                        $skipped++;

                        continue;
                    }

                    if ($pengembangan->tanggal_keputusan) {

                        $this->getWaktuId(
                            $dw,
                            $pengembangan->tanggal_keputusan
                        );
                    }

                    $this->syncFact(
                        $dw,
                        'fact_pengembangan',
                        [
                            'pengajuan_asal_id' =>
                                $pengembangan->id,
                        ],
                        [
                            'waktu_id' =>
                                $this->getWaktuId(
                                    $dw,
                                    $pengembangan->tanggal_pengajuan
                                ),

                            'karyawan_id' =>
                                $karyawanMap[
                                    $pengembangan->karyawan_id
                                ],

                            'hasil_assessment_asal_id' =>
                                $factAssessmentMap[
                                    $pengembangan->hasil_assessment_id
                                ] ?? null,

                            'skill_id' =>
                                $skillMap[
                                    $pengembangan->skill_id
                                ] ?? null,

                            'jabatan_asal_id' =>
                                $jabatanMap[
                                    $pengembangan->jabatan_asal_id
                                ] ?? null,

                            'jabatan_tujuan_id' =>
                                $jabatanMap[
                                    $pengembangan->jabatan_tujuan_id
                                ] ?? null,

                            'jenis_pengajuan' =>
                                $pengembangan->jenis_pengajuan,

                            'status' =>
                                $pengembangan->status,

                            'tanggal_keputusan' =>
                                $this->formatTanggal(
                                    $pengembangan->tanggal_keputusan
                                ),

                            'level_sebelum' =>
                                $pengembangan->level_sebelum,

                            'level_sesudah' =>
                                $pengembangan->level_sesudah,

                            'jumlah_pengajuan' => 1,
                        ],
                        [
                            'karyawan_id' => 'dim_karyawan',
                            'skill_id' => 'dim_skill',
                            'jabatan_asal_id' => 'dim_jabatan',
                            'jabatan_tujuan_id' => 'dim_jabatan',
                        ]
                    );

                    $loaded++;
                }

                $this->reportFactLoad(
                    'Fact Pengembangan',
                    $loaded,
                    $skipped
                );

                /*
                |--------------------------------------------------------------------------
                | FACT RIWAYAT JABATAN
                |--------------------------------------------------------------------------
                */

                $riwayatJabatans = $this->extractQuery(
                    RiwayatJabatan::with('karyawan')
                )->get();

                $this->etlStats['extracted'] +=
                    $riwayatJabatans->count();

                $loaded = 0;
                $skipped = 0;

                foreach ($riwayatJabatans as $riwayat) {

                    if (
                        ! $riwayat->karyawan ||
                        ! $riwayat->tanggal_mulai ||
                        ! isset(
                            $karyawanMap[$riwayat->karyawan_id]
                        ) ||
                        ! isset(
                            $jabatanMap[$riwayat->jabatan_id]
                        )
                    ) {

                        $skipped++;

                        continue;
                    }

                    $durasi = null;

                    if ($riwayat->tanggal_selesai) {

                        $durasi = (int) Carbon::parse(
                            $riwayat->tanggal_mulai
                        )->diffInDays(
                            Carbon::parse(
                                $riwayat->tanggal_selesai
                            )
                        );

                        $this->getWaktuId(
                            $dw,
                            $riwayat->tanggal_selesai
                        );
                    }

                    $this->syncFact(
                        $dw,
                        'fact_riwayat_jabatan',
                        [
                            'riwayat_jabatan_asal_id' =>
                                $riwayat->id,
                        ],
                        [
                            'waktu_id' =>
                                $this->getWaktuId(
                                    $dw,
                                    $riwayat->tanggal_mulai
                                ),

                            'karyawan_id' =>
                                $karyawanMap[
                                    $riwayat->karyawan_id
                                ],

                            'jabatan_id' =>
                                $jabatanMap[
                                    $riwayat->jabatan_id
                                ],

                            'pengajuan_asal_id' =>
                                $riwayat->pengajuan_pengembangan_id,

                            'hasil_assessment_asal_id' =>
                                $riwayat->hasil_assessment_id,

                            'jenis_perubahan' =>
                                $riwayat->jenis_perubahan,

                            'tanggal_mulai' =>
                                $this->formatTanggal(
                                    $riwayat->tanggal_mulai
                                ),

                            'tanggal_selesai' =>
                                $this->formatTanggal(
                                    $riwayat->tanggal_selesai
                                ),

                            'durasi_hari' => $durasi,

                            'jumlah_perubahan' => 1,
                        ],
                        [
                            'karyawan_id' => 'dim_karyawan',
                            'jabatan_id' => 'dim_jabatan',
                        ]
                    );

                    $loaded++;
                }

                $this->reportFactLoad(
                    'Fact Riwayat Jabatan',
                    $loaded,
                    $skipped
                );

                /*
                |--------------------------------------------------------------------------
                | FACT RIWAYAT SKILL
                |--------------------------------------------------------------------------
                */

                $riwayatSkills = $this->extractQuery(
                    RiwayatSkill::with([
                        'karyawan',
                        'skill',
                    ])
                )->get();

                $this->etlStats['extracted'] +=
                    $riwayatSkills->count();

                $loaded = 0;
                $skipped = 0;

                foreach ($riwayatSkills as $riwayat) {

                    if (
                        ! $riwayat->karyawan ||
                        ! $riwayat->skill ||
                        ! $riwayat->tanggal_perubahan ||
                        ! isset(
                            $karyawanMap[$riwayat->karyawan_id]
                        ) ||
                        ! isset(
                            $skillMap[$riwayat->skill_id]
                        )
                    ) {

                        $skipped++;

                        continue;
                    }

                    $perubahanLevel =
                        $riwayat->level_sesudah -
                        $riwayat->level_sebelum;

                    $this->syncFact(
                        $dw,
                        'fact_riwayat_skill',
                        [
                            'riwayat_skill_asal_id' =>
                                $riwayat->id,
                        ],
                        [
                            'waktu_id' =>
                                $this->getWaktuId(
                                    $dw,
                                    $riwayat->tanggal_perubahan
                                ),

                            'karyawan_id' =>
                                $karyawanMap[
                                    $riwayat->karyawan_id
                                ],

                            'skill_id' =>
                                $skillMap[
                                    $riwayat->skill_id
                                ],

                            'pengajuan_asal_id' =>
                                $riwayat->pengajuan_pengembangan_id,

                            'hasil_assessment_asal_id' =>
                                $riwayat->hasil_assessment_id,

                            'level_sebelum' =>
                                $riwayat->level_sebelum,

                            'level_sesudah' =>
                                $riwayat->level_sesudah,

                            'perubahan_level' =>
                                $perubahanLevel,

                            'tanggal_perubahan' =>
                                $this->formatTanggal(
                                    $riwayat->tanggal_perubahan
                                ),

                            'jumlah_perubahan' => 1,
                        ],
                        [
                            'karyawan_id' => 'dim_karyawan',
                            'skill_id' => 'dim_skill',
                        ]
                    );

                    $loaded++;
                }

                $this->reportFactLoad(
                    'Fact Riwayat Skill',
                    $loaded,
                    $skipped
                );

                /*
                |--------------------------------------------------------------------------
                | LOGICAL DELETION
                |--------------------------------------------------------------------------
                */

                $this->newLine();

                $this->info(
                    '========================================'
                );

                $this->info(
                    'SINKRONISASI LOGICAL DELETION'
                );

                $this->info(
                    '========================================'
                );

                $this->syncDeletedRecords($dw);

                /*
                |--------------------------------------------------------------------------
                | UPDATE CHECKPOINT
                |--------------------------------------------------------------------------
                */

                $checkpointData = [

                    'last_finished_at' =>
                        now()->format('Y-m-d H:i:s.u'),

                    'status' =>
                        $this->etlStats['skipped'] > 0
                            ? 'partial'
                            : 'success',

                    'records_inserted' =>
                        $this->etlStats['inserted'],

                    'records_updated' =>
                        $this->etlStats['updated'],

                    'records_unchanged' =>
                        $this->etlStats['unchanged'],

                    'duration_seconds' =>
                        round(
                            microtime(true) - $startTime,
                            4
                        ),

                    'error_message' =>
                        $this->etlStats['skipped'] > 0
                            ? $this->etlStats['skipped'].
                                ' data dilewati.'
                            : null,
                ];

                if ($this->etlStats['skipped'] === 0) {

                    $checkpointData['last_success_at'] =
                        $startedAt;
                }

                $this->updateCheckpoint(
                    $dw,
                    $checkpointData
                );
            });

        } catch (Throwable $e) {

            /*
            |--------------------------------------------------------------------------
            | PENANGANAN KEGAGALAN
            |--------------------------------------------------------------------------
            */

            if ($checkpointStarted) {

                try {

                    $this->updateCheckpoint($dw, [
                        'status' => 'failed',

                        'last_finished_at' =>
                            now()->format('Y-m-d H:i:s.u'),

                        'records_inserted' => 0,

                        'records_updated' => 0,

                        'records_unchanged' => 0,

                        'duration_seconds' =>
                            round(
                                microtime(true) - $startTime,
                                4
                            ),

                        'error_message' =>
                            $e->getMessage(),
                    ]);

                } catch (Throwable $checkpointError) {

                    report($checkpointError);
                }
            }

            $this->error('========================================');
            $this->error('ETL DATA WAREHOUSE GAGAL');
            $this->error('========================================');

            $this->error($e->getMessage());

            report($e);

            return self::FAILURE;

        } finally {

            if ($lockAcquired) {

                try {

                    $dw->selectOne(
                        'SELECT RELEASE_LOCK(?) AS released',
                        ['hrd_warehouse_etl'],
                        false
                    );

                } catch (Throwable $lockError) {

                    report($lockError);
                }
            }
        }

        /*
        |--------------------------------------------------------------------------
        | RINGKASAN HASIL ETL
        |--------------------------------------------------------------------------
        */

        $duration = round(
            microtime(true) - $startTime,
            4
        );

        $this->newLine();

        $this->info('========================================');
        $this->info('ETL DATA WAREHOUSE SELESAI');
        $this->info('========================================');

        $this->table(
            ['Keterangan', 'Jumlah'],
            [
                [
                    'Mode ETL',
                    $this->fullSync
                        ? 'FULL SYNC'
                        : 'INCREMENTAL',
                ],
                [
                    'Data sumber diekstrak',
                    $this->etlStats['extracted'],
                ],
                [
                    'Data baru',
                    $this->etlStats['inserted'],
                ],
                [
                    'Data diperbarui',
                    $this->etlStats['updated'],
                ],
                [
                    'Data tidak berubah',
                    $this->etlStats['unchanged'],
                ],
                [
                    'Versi historis baru',
                    $this->etlStats['new_versions'],
                ],
                [
                    'Data ditandai terhapus',
                    $this->etlStats['deleted'],
                ],
                [
                    'Data dipulihkan',
                    $this->etlStats['restored'],
                ],
                [
                    'Data dilewati',
                    $this->etlStats['skipped'],
                ],
                [
                    'Durasi proses',
                    $duration.' detik',
                ],
                [
                    'Status',
                    $this->etlStats['skipped'] > 0
                        ? 'PARTIAL'
                        : 'SUCCESS',
                ],
            ]
        );

        if ($this->etlStats['skipped'] > 0) {

            $this->warn(
                'Checkpoint tidak diperbarui karena terdapat data dilewati.'
            );

            return self::FAILURE;
        }

        $this->info(
            'Checkpoint diperbarui: '.$startedAt
        );

        return self::SUCCESS;
    }

    /*
    |--------------------------------------------------------------------------
    | SLOWLY CHANGING DIMENSION TYPE 2
    |--------------------------------------------------------------------------
    */

    private function syncDimension(
        $dw,
        string $table,
        int $sourceId,
        array $data
    ): int {

        $sourceKey = $this->dimensions[$table];

        $existing = $dw
            ->table($table)
            ->where($sourceKey, $sourceId)
            ->where('is_current', true)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | DATA DIMENSI BARU
        |--------------------------------------------------------------------------
        */

        if (! $existing) {

            $lastVersion = (int) $dw
                ->table($table)
                ->where($sourceKey, $sourceId)
                ->max('version');

            $id = $dw->table($table)->insertGetId(
                array_merge($data, [
                    $sourceKey => $sourceId,

                    'valid_from' => $this->effectiveAt,

                    'valid_to' => null,

                    'is_current' => true,

                    'version' => $lastVersion + 1,

                    'is_deleted' => false,

                    'source_deleted_at' => null,
                ])
            );

            $this->etlStats['inserted']++;

            return (int) $id;
        }

        /*
        |--------------------------------------------------------------------------
        | DETEKSI PERUBAHAN ATRIBUT
        |--------------------------------------------------------------------------
        */

        $changes = [];

        foreach ($data as $column => $value) {

            if (
                ! $this->sameValue(
                    $column,
                    $existing->{$column},
                    $value
                )
            ) {

                $changes[$column] = $value;
            }
        }

        $wasDeleted = (bool) $existing->is_deleted;

        /*
        |--------------------------------------------------------------------------
        | DATA TIDAK BERUBAH
        |--------------------------------------------------------------------------
        */

        if (empty($changes) && ! $wasDeleted) {

            $this->etlStats['unchanged']++;

            return (int) $existing->id;
        }

        /*
        |--------------------------------------------------------------------------
        | TUTUP VERSI LAMA
        |--------------------------------------------------------------------------
        */

        $effectiveAt = $this->effectiveAt;

        if (
            $existing->valid_from &&
            Carbon::parse($effectiveAt)->lte(
                Carbon::parse($existing->valid_from)
            )
        ) {

            $effectiveAt = Carbon::parse(
                $existing->valid_from
            )->addMicrosecond()
                ->format('Y-m-d H:i:s.u');
        }

        $dw->table($table)
            ->where('id', $existing->id)
            ->update([
                'is_current' => false,

                'valid_to' => $effectiveAt,
            ]);

        /*
        |--------------------------------------------------------------------------
        | BUAT VERSI BARU
        |--------------------------------------------------------------------------
        */

        $newVersion = (int) $existing->version + 1;

        $newId = $dw->table($table)->insertGetId(
            array_merge($data, [
                $sourceKey => $sourceId,

                'valid_from' => $effectiveAt,

                'valid_to' => null,

                'is_current' => true,

                'version' => $newVersion,

                'is_deleted' => false,

                'source_deleted_at' => null,
            ])
        );

        $this->etlStats['new_versions']++;

        if ($wasDeleted) {

            $this->etlStats['restored']++;
        }

        $this->info(
            "SCD TYPE 2 | {$table} | ".
            "Source ID: {$sourceId} | ".
            "Versi {$existing->version} -> {$newVersion}"
        );

        return (int) $newId;
    }

    /*
    |--------------------------------------------------------------------------
    | PEMETAAN DIMENSI TERKINI
    |--------------------------------------------------------------------------
    */

    private function currentMap(
        $dw,
        string $table
    ): array {

        return $dw->table($table)
            ->where('is_current', true)
            ->where('is_deleted', false)
            ->pluck(
                'id',
                $this->dimensions[$table]
            )
            ->all();
    }

    /*
    |--------------------------------------------------------------------------
    | FACT TABLE DENGAN PERLINDUNGAN HISTORI
    |--------------------------------------------------------------------------
    */

    private function syncFact(
        $dw,
        string $table,
        array $keys,
        array $data,
        array $dimensionColumns
    ): void {

        $existing = $dw
            ->table($table)
            ->where($keys)
            ->first();

        /*
        |--------------------------------------------------------------------------
        | PERTAHANKAN REFERENSI HISTORIS
        |--------------------------------------------------------------------------
        |
        | Jika ID sumber dimensinya masih sama,
        | pertahankan surrogate key yang lama.
        |
        */

        if ($existing) {

            foreach (
                $dimensionColumns as
                $column => $dimensionTable
            ) {

                $oldId = $existing->{$column} ?? null;

                $newId = $data[$column] ?? null;

                if (
                    $oldId === null ||
                    $newId === null
                ) {

                    continue;
                }

                if ((int) $oldId === (int) $newId) {

                    continue;
                }

                $sourceKey =
                    $this->dimensions[$dimensionTable];

                $oldSourceId = $dw
                    ->table($dimensionTable)
                    ->where('id', $oldId)
                    ->value($sourceKey);

                $newSourceId = $dw
                    ->table($dimensionTable)
                    ->where('id', $newId)
                    ->value($sourceKey);

                if (
                    $oldSourceId !== null &&
                    $newSourceId !== null &&
                    (string) $oldSourceId ===
                    (string) $newSourceId
                ) {

                    $data[$column] = $oldId;
                }
            }
        }

        $this->syncRecord(
            $dw,
            $table,
            $keys,
            $data
        );
    }

    /*
    |--------------------------------------------------------------------------
    | INCREMENTAL EXTRACT
    |--------------------------------------------------------------------------
    */

    private function extractQuery($query)
    {
        if (
            $this->fullSync ||
            ! $this->extractFrom
        ) {

            return $query;
        }

        return $query->where(
            function ($changed) {

                $this->applyChangedCondition(
                    $changed
                );
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER DATA BARU ATAU BERUBAH
    |--------------------------------------------------------------------------
    */

    private function applyChangedCondition(
        $query
    ): void {

        $query->where(
            'updated_at',
            '>=',
            $this->extractFrom
        )

        ->orWhere(
            'created_at',
            '>=',
            $this->extractFrom
        )

        ->orWhere(
            function ($nullDates) {

                $nullDates
                    ->whereNull('created_at')
                    ->whereNull('updated_at');
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DIM WAKTU
    |--------------------------------------------------------------------------
    */

    private function getWaktuId(
        $dw,
        mixed $tanggal
    ): int {

        $date = Carbon::parse($tanggal);

        $dateString = $date->toDateString();

        $existing = $dw
            ->table('dim_waktu')
            ->where('tanggal', $dateString)
            ->first();

        if ($existing) {

            return (int) $existing->id;
        }

        $id = $dw
            ->table('dim_waktu')
            ->insertGetId([
                'tanggal' => $dateString,

                'tahun' => $date->year,

                'bulan' => $date->month,

                'nama_bulan' =>
                    $this->namaBulan(
                        $date->month
                    ),

                'kuartal' => $date->quarter,

                'hari' => $date->day,
            ]);

        $this->etlStats['inserted']++;

        return (int) $id;
    }

    /*
    |--------------------------------------------------------------------------
    | INCREMENTAL LOADING
    |--------------------------------------------------------------------------
    */

    private function syncRecord(
        $dw,
        string $table,
        array $keys,
        array $data,
        bool $hasId = true
    ): ?int {

        $data = array_merge($data, $keys);

        if ($table !== 'dim_waktu') {

            $data['is_deleted'] = false;

            $data['source_deleted_at'] = null;
        }

        $query = $dw->table($table)
            ->where($keys);

        $existing = $query->first();

        if (! $existing) {

            if ($hasId) {

                $id = $dw
                    ->table($table)
                    ->insertGetId($data);

            } else {

                $dw->table($table)->insert($data);

                $id = null;
            }

            $this->etlStats['inserted']++;

            return $id !== null
                ? (int) $id
                : null;
        }

        $wasDeleted =
            $table !== 'dim_waktu' &&
            (bool) $existing->is_deleted;

        $changes = [];

        foreach ($data as $column => $value) {

            $oldValue = $existing->{$column};

            if ($column === 'is_deleted') {

                $same =
                    (bool) $oldValue ===
                    (bool) $value;

            } else {

                $same = $this->sameValue(
                    $column,
                    $oldValue,
                    $value
                );
            }

            if (! $same) {

                $changes[$column] = $value;
            }
        }

        if (! empty($changes)) {

            $query->update($changes);

            if ($wasDeleted) {

                $this->etlStats['restored']++;

            } else {

                $this->etlStats['updated']++;
            }

        } else {

            $this->etlStats['unchanged']++;
        }

        return $hasId
            ? (int) $existing->id
            : null;
    }

    /*
    |--------------------------------------------------------------------------
    | LOGICAL DELETION
    |--------------------------------------------------------------------------
    */

    private function syncDeletedRecords(
        $dw
    ): void {

        $mappings = [
            [
                'source' => 'departemens',
                'target' => 'dim_departemen',
                'key' => 'departemen_asal_id',
            ],
            [
                'source' => 'jabatans',
                'target' => 'dim_jabatan',
                'key' => 'jabatan_asal_id',
            ],
            [
                'source' => 'skills',
                'target' => 'dim_skill',
                'key' => 'skill_asal_id',
            ],
            [
                'source' => 'karyawans',
                'target' => 'dim_karyawan',
                'key' => 'karyawan_asal_id',
            ],
            [
                'source' => 'hasil_assessments',
                'target' => 'fact_assessment',
                'key' => 'hasil_assessment_asal_id',
            ],
            [
                'source' => 'pengajuan_pengembangans',
                'target' => 'fact_pengembangan',
                'key' => 'pengajuan_asal_id',
            ],
            [
                'source' => 'riwayat_jabatans',
                'target' => 'fact_riwayat_jabatan',
                'key' => 'riwayat_jabatan_asal_id',
            ],
            [
                'source' => 'riwayat_skills',
                'target' => 'fact_riwayat_skill',
                'key' => 'riwayat_skill_asal_id',
            ],
        ];

        foreach ($mappings as $mapping) {

            $deleted = 0;

            $isDimension = isset(
                $this->dimensions[$mapping['target']]
            );

            $query = $dw
                ->table($mapping['target'])
                ->where('is_deleted', false)
                ->whereNotNull($mapping['key']);

            /*
             * Jangan menandai seluruh versi historis
             * sebagai terhapus.
             */

            if ($isDimension) {

                $query->where(
                    'is_current',
                    true
                );
            }

            $query->chunkById(
                500,
                function ($records) use (
                    $dw,
                    $mapping,
                    $isDimension,
                    &$deleted
                ) {

                    $warehouseIds = $records
                        ->pluck($mapping['key'])
                        ->all();

                    $sourceIds = DB::table(
                        $mapping['source']
                    )
                        ->whereIn(
                            'id',
                            $warehouseIds
                        )
                        ->pluck('id')
                        ->all();

                    $missingIds = array_diff(
                        $warehouseIds,
                        $sourceIds
                    );

                    if (empty($missingIds)) {

                        return;
                    }

                    $updateQuery = $dw
                        ->table($mapping['target'])
                        ->whereIn(
                            $mapping['key'],
                            array_values($missingIds)
                        )
                        ->where(
                            'is_deleted',
                            false
                        );

                    if ($isDimension) {

                        $updateQuery->where(
                            'is_current',
                            true
                        );
                    }

                    $deleted += $updateQuery->update([
                        'is_deleted' => true,

                        'source_deleted_at' =>
                            now()->format(
                                'Y-m-d H:i:s.u'
                            ),
                    ]);
                }
            );

            $this->etlStats['deleted'] +=
                $deleted;

            $this->info(
                $mapping['target'].': '.
                $deleted.
                ' data ditandai terhapus.'
            );
        }

        $this->syncDeletedBridgeRecords($dw);

        $this->info(
            'Sinkronisasi penghapusan data selesai.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | LOGICAL DELETION BRIDGE JABATAN SKILL
    |--------------------------------------------------------------------------
    */

    private function syncDeletedBridgeRecords(
        $dw
    ): void {

        $sourcePairs = [];

        foreach (
            DB::table('jabatan_skill')
                ->select(
                    'jabatan_id',
                    'skill_id'
                )
                ->cursor() as $item
        ) {

            $key =
                $item->jabatan_id.
                ':'.
                $item->skill_id;

            $sourcePairs[$key] = true;
        }

        $warehousePairs = $dw

            ->table('bridge_jabatan_skill as bridge')

            ->join(
                'dim_jabatan as jabatan',
                'bridge.jabatan_id',
                '=',
                'jabatan.id'
            )

            ->join(
                'dim_skill as skill',
                'bridge.skill_id',
                '=',
                'skill.id'
            )

            ->where('bridge.is_deleted', false)

            ->select(
                'bridge.jabatan_id',
                'bridge.skill_id',
                'jabatan.jabatan_asal_id',
                'skill.skill_asal_id',
                'jabatan.is_current as jabatan_current',
                'skill.is_current as skill_current'
            )

            ->get();

        $deleted = 0;

        foreach ($warehousePairs as $item) {

            /*
             * Relasi versi historis tetap disimpan.
             */

            if (
                ! $item->jabatan_current ||
                ! $item->skill_current
            ) {

                continue;
            }

            $key =
                $item->jabatan_asal_id.
                ':'.
                $item->skill_asal_id;

            if (! isset($sourcePairs[$key])) {

                $deleted += $dw
                    ->table('bridge_jabatan_skill')
                    ->where(
                        'jabatan_id',
                        $item->jabatan_id
                    )
                    ->where(
                        'skill_id',
                        $item->skill_id
                    )
                    ->where(
                        'is_deleted',
                        false
                    )
                    ->update([
                        'is_deleted' => true,

                        'source_deleted_at' =>
                            now()->format(
                                'Y-m-d H:i:s.u'
                            ),
                    ]);
            }
        }

        $this->etlStats['deleted'] +=
            $deleted;

        $this->info(
            'Bridge Jabatan Skill: '.
            $deleted.
            ' relasi ditandai terhapus.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CHANGE DETECTION
    |--------------------------------------------------------------------------
    */

    private function sameValue(
        string $column,
        mixed $oldValue,
        mixed $newValue
    ): bool {

        if (
            $oldValue === null ||
            $newValue === null
        ) {

            return $oldValue === $newValue;
        }

        $dateColumns = [
            'tanggal',
            'tanggal_masuk',
            'tanggal_keputusan',
            'tanggal_mulai',
            'tanggal_selesai',
            'tanggal_perubahan',
        ];

        if (
            in_array(
                $column,
                $dateColumns,
                true
            )
        ) {

            return Carbon::parse($oldValue)
                ->toDateString()

                ===

                Carbon::parse($newValue)
                    ->toDateString();
        }

        $numericColumns = [
            'standar_nilai',
            'nilai_akhir',
            'level_sebelum',
            'level_sesudah',
            'level_dibutuhkan',
            'perubahan_level',
            'durasi_hari',
            'jumlah_peserta',
            'jumlah_pengajuan',
            'jumlah_perubahan',
            'urutan_struktural',
            'tahun',
            'bulan',
            'kuartal',
            'hari',
        ];

        if (
            in_array(
                $column,
                $numericColumns,
                true
            ) &&
            is_numeric($oldValue) &&
            is_numeric($newValue)
        ) {

            return (float) $oldValue

                ===

                (float) $newValue;
        }

        return (string) $oldValue

            ===

            (string) $newValue;
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE CHECKPOINT
    |--------------------------------------------------------------------------
    */

    private function updateCheckpoint(
        $dw,
        array $data
    ): void {

        $data['updated_at'] = now();

        $dw->table('etl_checkpoints')
            ->where(
                'process_name',
                $this->processName
            )
            ->update($data);
    }

    /*
    |--------------------------------------------------------------------------
    | FORMAT TANGGAL
    |--------------------------------------------------------------------------
    */

    private function formatTanggal(
        mixed $tanggal
    ): ?string {

        if (! $tanggal) {

            return null;
        }

        return Carbon::parse($tanggal)
            ->toDateString();
    }

    /*
    |--------------------------------------------------------------------------
    | NAMA BULAN
    |--------------------------------------------------------------------------
    */

    private function namaBulan(
        int $bulan
    ): string {

        return match ($bulan) {
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
            default => '-',
        };
    }

    /*
    |--------------------------------------------------------------------------
    | LAPORAN FACT TABLE
    |--------------------------------------------------------------------------
    */

    private function reportFactLoad(
        string $factTable,
        int $loadedCount,
        int $skippedCount
    ): void {

        $this->etlStats['skipped'] +=
            $skippedCount;

        $message =
            "{$factTable}: {$loadedCount} diperiksa, ".
            "{$skippedCount} dilewati.";

        if ($skippedCount > 0) {

            $this->warn($message);

            return;
        }

        $this->info($message);
    }
}
