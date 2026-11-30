<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class ReportingController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR TABEL DATA WAREHOUSE
    |--------------------------------------------------------------------------
    */

    private array $dimensions = [
        'dim_departemen',
        'dim_jabatan',
        'dim_skill',
        'dim_karyawan',
    ];

    private array $facts = [
        'fact_assessment',
        'fact_pengembangan',
        'fact_riwayat_jabatan',
        'fact_riwayat_skill',
    ];

    /**
     * GET /api/reporting
     * Ringkasan dashboard Data Warehouse.
     */
    public function index(): JsonResponse
    {
        return $this->ringkasan();
    }

    /**
     * GET /api/reporting/ringkasan
     */
    public function ringkasan(): JsonResponse
    {
        $database = DB::connection('warehouse');

        $schema = Schema::connection('warehouse');

        $tables = [
            'dim_waktu',
            'dim_departemen',
            'dim_jabatan',
            'dim_skill',
            'dim_karyawan',
            'fact_assessment',
            'fact_pengembangan',
            'fact_riwayat_jabatan',
            'fact_riwayat_skill',
        ];

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KETERSEDIAAN TABEL
        |--------------------------------------------------------------------------
        */

        $missingTables = [];

        foreach ($tables as $table) {

            if (! $schema->hasTable($table)) {

                $missingTables[] = $table;
            }
        }

        if (! empty($missingTables)) {

            return response()->json([
                'success' => false,

                'message' =>
                    'Terdapat tabel Data Warehouse yang belum tersedia.',

                'missing_tables' =>
                    $missingTables,
            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI STRUKTUR SCD TYPE 2 DAN LOGICAL DELETION
        |--------------------------------------------------------------------------
        */

        $missingColumns = [];

        foreach ($this->dimensions as $table) {

            foreach ([
                'is_current',
                'is_deleted',
                'version',
                'valid_from',
                'valid_to',
            ] as $column) {

                if (! $schema->hasColumn($table, $column)) {

                    $missingColumns[] =
                        $table.'.'.$column;
                }
            }
        }

        foreach ($this->facts as $table) {

            if (! $schema->hasColumn($table, 'is_deleted')) {

                $missingColumns[] =
                    $table.'.is_deleted';
            }
        }

        if (! empty($missingColumns)) {

            return response()->json([
                'success' => false,

                'message' =>
                    'Struktur Data Warehouse belum lengkap.',

                'missing_columns' =>
                    $missingColumns,
            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | JUMLAH RECORD DATA WAREHOUSE
        |--------------------------------------------------------------------------
        |
        | Dimensi:
        | Hanya versi terkini yang tidak terhapus.
        |
        | Fakta:
        | Hanya data yang tidak ditandai terhapus.
        |
        | Dimensi waktu:
        | Seluruh data kalender.
        |
        */

        $jumlahRecord = [];

        foreach ($tables as $table) {

            $jumlahRecord[$table] =
                $this->warehouseQuery($table)->count();
        }

        /*
        |--------------------------------------------------------------------------
        | RINGKASAN DATA MASTER
        |--------------------------------------------------------------------------
        */

        $totalKaryawanAktif = $this
            ->warehouseQuery('dim_karyawan')
            ->where('status', 'aktif')
            ->count();

        $dataMaster = [

            'total_karyawan' =>
                $jumlahRecord['dim_karyawan'],

            'total_karyawan_aktif' =>
                $totalKaryawanAktif,

            'total_departemen' =>
                $jumlahRecord['dim_departemen'],

            'total_jabatan' =>
                $jumlahRecord['dim_jabatan'],

            'total_skill' =>
                $jumlahRecord['dim_skill'],
        ];

        /*
        |--------------------------------------------------------------------------
        | STATISTIK ASSESSMENT
        |--------------------------------------------------------------------------
        */

        $assessmentQuery = $this
            ->warehouseQuery('fact_assessment');

        $assessmentColumns =
            $schema->getColumnListing('fact_assessment');

        $totalAssessment =
            (clone $assessmentQuery)->count();

        $rataRataNilai = null;

        if (
            in_array(
                'nilai_akhir',
                $assessmentColumns,
                true
            )
        ) {

            $rataRataNilai =
                (clone $assessmentQuery)
                    ->avg('nilai_akhir');

            $rataRataNilai =
                $rataRataNilai !== null

                    ? round(
                        (float) $rataRataNilai,
                        2
                    )

                    : null;
        }

        $totalLulus = (clone $assessmentQuery)
            ->where('status', 'lulus')
            ->count();

        $totalTidakLulus = (clone $assessmentQuery)
            ->where('status', 'tidak_lulus')
            ->count();

        $persentaseLulus = $totalAssessment > 0

            ? round(
                ($totalLulus / $totalAssessment) * 100,
                2
            )

            : 0;

        $statusAssessment =
            $this->hitungBerdasarkanKolom(
                'fact_assessment',
                'status'
            );

        /*
        |--------------------------------------------------------------------------
        | STATISTIK PENGEMBANGAN
        |--------------------------------------------------------------------------
        */

        $pengembanganQuery = $this
            ->warehouseQuery('fact_pengembangan');

        $totalPengembangan =
            (clone $pengembanganQuery)->count();

        $totalDiajukan = (clone $pengembanganQuery)
            ->where('status', 'diajukan')
            ->count();

        $totalDiproses = (clone $pengembanganQuery)
            ->where('status', 'diproses')
            ->count();

        $totalDisetujui = (clone $pengembanganQuery)
            ->where('status', 'disetujui')
            ->count();

        $totalDitolak = (clone $pengembanganQuery)
            ->where('status', 'ditolak')
            ->count();

        $pengembanganPerJenis =
            $this->hitungBerdasarkanKolom(
                'fact_pengembangan',
                'jenis_pengajuan'
            );

        $pengembanganPerStatus =
            $this->hitungBerdasarkanKolom(
                'fact_pengembangan',
                'status'
            );

        /*
        |--------------------------------------------------------------------------
        | PROMOSI JABATAN STRUKTURAL
        |--------------------------------------------------------------------------
        |
        | Tetap menggunakan surrogate key jabatan
        | yang terhubung dengan fakta historis.
        |
        | Tidak menggunakan filter is_current
        | pada dimensi jabatan historis.
        |
        */

        $promosiStruktural = $database
            ->table('fact_riwayat_jabatan as frj')

            ->join(
                'dim_jabatan as dj',
                'dj.id',
                '=',
                'frj.jabatan_id'
            )

            ->where('frj.is_deleted', false)

            ->where(
                'frj.jenis_perubahan',
                'kenaikan'
            )

            ->where(
                'dj.tipe_jabatan',
                'struktural'
            );

        $promosiPerUrutan = (clone $promosiStruktural)

            ->select(
                'dj.urutan_struktural',
                'dj.nama_jabatan',
                DB::raw('COUNT(*) as total')
            )

            ->groupBy(
                'dj.urutan_struktural',
                'dj.nama_jabatan'
            )

            ->orderBy('dj.urutan_struktural')

            ->get()

            ->map(fn ($row) => [

                'urutan_struktural' =>
                    $row->urutan_struktural !== null

                        ? (int) $row->urutan_struktural

                        : null,

                'nama_jabatan' =>
                    $row->nama_jabatan,

                'total' =>
                    (int) $row->total,
            ])

            ->all();

        /*
        |--------------------------------------------------------------------------
        | REALISASI PEMINDAHAN JABATAN
        |--------------------------------------------------------------------------
        */

        $totalPemindahanJabatan = $this
            ->warehouseQuery('fact_riwayat_jabatan')

            ->where(
                'jenis_perubahan',
                'pemindahan'
            )

            ->count();

        /*
        |--------------------------------------------------------------------------
        | REALISASI KENAIKAN JABATAN
        |--------------------------------------------------------------------------
        */

        $totalKenaikanJabatan = $this
            ->warehouseQuery('fact_riwayat_jabatan')

            ->where(
                'jenis_perubahan',
                'kenaikan'
            )

            ->count();

        /*
        |--------------------------------------------------------------------------
        | REALISASI PENINGKATAN SKILL
        |--------------------------------------------------------------------------
        */

        $totalPeningkatanSkill = $database
            ->table('fact_pengembangan as fp')

            ->join(
                'dim_waktu as dwk',
                'dwk.tanggal',
                '=',
                'fp.tanggal_keputusan'
            )

            ->where('fp.is_deleted', false)

            ->where(
                'fp.jenis_pengajuan',
                'peningkatan_skill'
            )

            ->where(
                'fp.status',
                'disetujui'
            )

            ->count();

        /*
        |--------------------------------------------------------------------------
        | RINGKASAN REALISASI PENGEMBANGAN
        |--------------------------------------------------------------------------
        */

        $realisasiPengembangan = [

            'promosi_struktural' =>
                (clone $promosiStruktural)->count(),

            'promosi_per_urutan' =>
                $promosiPerUrutan,

            'kenaikan_jabatan' =>
                $totalKenaikanJabatan,

            'pemindahan_jabatan' =>
                $totalPemindahanJabatan,

            'peningkatan_skill' =>
                $totalPeningkatanSkill,

            'total_perubahan_jabatan' =>
                $totalKenaikanJabatan +
                $totalPemindahanJabatan,
        ];

        /*
        |--------------------------------------------------------------------------
        | DISTRIBUSI KARYAWAN PER JABATAN
        |--------------------------------------------------------------------------
        |
        | Menggunakan ID sumber jabatan agar
        | versi historis tidak dihitung ganda.
        |
        */

        $karyawanJabatanAktif = $database
            ->table('dim_karyawan as dk')

            ->join(
                'dim_jabatan as j_ref',
                'j_ref.id',
                '=',
                'dk.jabatan_id'
            )

            ->where('dk.is_current', true)

            ->where('dk.is_deleted', false)

            ->where('dk.status', 'aktif')

            ->select(
                'dk.id',
                'j_ref.jabatan_asal_id'
            );

        $karyawanPerJabatan = $database
            ->table('dim_jabatan as dj')

            ->where('dj.is_current', true)

            ->where('dj.is_deleted', false)

            ->leftJoinSub(
                $karyawanJabatanAktif,
                'dk',
                function ($join) {

                    $join->on(
                        'dk.jabatan_asal_id',
                        '=',
                        'dj.jabatan_asal_id'
                    );
                }
            )

            ->select(
                'dj.jabatan_asal_id',
                'dj.nama_jabatan',
                'dj.tipe_jabatan',
                'dj.urutan_struktural',
                DB::raw('COUNT(dk.id) as total')
            )

            ->groupBy(
                'dj.id',
                'dj.jabatan_asal_id',
                'dj.nama_jabatan',
                'dj.tipe_jabatan',
                'dj.urutan_struktural'
            )

            ->orderByDesc('total')

            ->get()

            ->map(fn ($row) => [

                'jabatan_asal_id' =>
                    (int) $row->jabatan_asal_id,

                'nama_jabatan' =>
                    $row->nama_jabatan,

                'tipe_jabatan' =>
                    $row->tipe_jabatan,

                'urutan_struktural' =>
                    $row->urutan_struktural !== null

                        ? (int) $row->urutan_struktural

                        : null,

                'total' =>
                    (int) $row->total,
            ])

            ->all();

        /*
        |--------------------------------------------------------------------------
        | DISTRIBUSI KARYAWAN PER DEPARTEMEN
        |--------------------------------------------------------------------------
        */

        $karyawanDepartemenAktif = $database
            ->table('dim_karyawan as dk')

            ->join(
                'dim_departemen as d_ref',
                'd_ref.id',
                '=',
                'dk.departemen_id'
            )

            ->where('dk.is_current', true)

            ->where('dk.is_deleted', false)

            ->where('dk.status', 'aktif')

            ->select(
                'dk.id',
                'd_ref.departemen_asal_id'
            );

        $karyawanPerDepartemen = $database
            ->table('dim_departemen as dd')

            ->where('dd.is_current', true)

            ->where('dd.is_deleted', false)

            ->leftJoinSub(
                $karyawanDepartemenAktif,
                'dk',
                function ($join) {

                    $join->on(
                        'dk.departemen_asal_id',
                        '=',
                        'dd.departemen_asal_id'
                    );
                }
            )

            ->select(
                'dd.departemen_asal_id',
                'dd.nama_departemen',
                DB::raw('COUNT(dk.id) as total')
            )

            ->groupBy(
                'dd.id',
                'dd.departemen_asal_id',
                'dd.nama_departemen'
            )

            ->orderByDesc('total')

            ->get()

            ->map(fn ($row) => [

                'departemen_asal_id' =>
                    (int) $row->departemen_asal_id,

                'nama_departemen' =>
                    $row->nama_departemen,

                'total' =>
                    (int) $row->total,
            ])

            ->all();

        /*
        |--------------------------------------------------------------------------
        | STATISTIK SCD TYPE 2
        |--------------------------------------------------------------------------
        */

        $statistikScd = [];

        foreach ($this->dimensions as $table) {

            $totalRecord = $database
                ->table($table)
                ->count();

            $totalCurrent = $database
                ->table($table)
                ->where('is_current', true)
                ->where('is_deleted', false)
                ->count();

            $totalHistoris = $database
                ->table($table)
                ->where('is_current', false)
                ->count();

            $totalTerhapus = $database
                ->table($table)
                ->where('is_current', true)
                ->where('is_deleted', true)
                ->count();

            $statistikScd[$table] = [

                'total_record' =>
                    $totalRecord,

                'total_current' =>
                    $totalCurrent,

                'total_historis' =>
                    $totalHistoris,

                'total_terhapus' =>
                    $totalTerhapus,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | STATISTIK LOGICAL DELETION
        |--------------------------------------------------------------------------
        */

        $statistikPenghapusan = [];

        foreach ($this->facts as $table) {

            $statistikPenghapusan[$table] = [

                'total_tersedia' =>
                    $this->warehouseQuery($table)
                        ->count(),

                'total_terhapus' =>
                    $database->table($table)
                        ->where('is_deleted', true)
                        ->count(),
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | STATUS SINKRONISASI ETL
        |--------------------------------------------------------------------------
        */

        $statusEtl = $this->ambilStatusEtl();

        /*
        |--------------------------------------------------------------------------
        | RESPONSE JSON
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'success' => true,

            'message' =>
                'Ringkasan Data Warehouse berhasil diambil.',

            'source' =>
                $database->getDatabaseName(),

            'data' => [

                /*
                |--------------------------------------------------------------------------
                | JUMLAH RECORD
                |--------------------------------------------------------------------------
                */

                'jumlah_record' =>
                    $jumlahRecord,

                /*
                |--------------------------------------------------------------------------
                | DATA MASTER
                |--------------------------------------------------------------------------
                */

                'master' =>
                    $dataMaster,

                /*
                |--------------------------------------------------------------------------
                | ASSESSMENT
                |--------------------------------------------------------------------------
                */

                'assessment' => [

                    'total_record' =>
                        $totalAssessment,

                    'total_lulus' =>
                        $totalLulus,

                    'total_tidak_lulus' =>
                        $totalTidakLulus,

                    'rata_rata_nilai' =>
                        $rataRataNilai,

                    'persentase_lulus' =>
                        $persentaseLulus,

                    'berdasarkan_status' =>
                        $statusAssessment,
                ],

                /*
                |--------------------------------------------------------------------------
                | PENGEMBANGAN
                |--------------------------------------------------------------------------
                */

                'pengembangan' => [

                    'total_record' =>
                        $totalPengembangan,

                    'total_diajukan' =>
                        $totalDiajukan,

                    'total_diproses' =>
                        $totalDiproses,

                    'total_disetujui' =>
                        $totalDisetujui,

                    'total_ditolak' =>
                        $totalDitolak,

                    'berdasarkan_jenis' =>
                        $pengembanganPerJenis,

                    'berdasarkan_status' =>
                        $pengembanganPerStatus,
                ],

                /*
                |--------------------------------------------------------------------------
                | REALISASI PENGEMBANGAN
                |--------------------------------------------------------------------------
                */

                'realisasi_pengembangan' =>
                    $realisasiPengembangan,

                /*
                |--------------------------------------------------------------------------
                | DISTRIBUSI KARYAWAN
                |--------------------------------------------------------------------------
                */

                'distribusi_karyawan' => [

                    'per_jabatan' =>
                        $karyawanPerJabatan,

                    'per_departemen' =>
                        $karyawanPerDepartemen,
                ],

                /*
                |--------------------------------------------------------------------------
                | RIWAYAT
                |--------------------------------------------------------------------------
                */

                'riwayat' => [

                    'total_riwayat_jabatan' =>
                        $jumlahRecord[
                            'fact_riwayat_jabatan'
                        ],

                    'total_riwayat_skill' =>
                        $jumlahRecord[
                            'fact_riwayat_skill'
                        ],
                ],

                /*
                |--------------------------------------------------------------------------
                | SCD TYPE 2
                |--------------------------------------------------------------------------
                */

                'scd_type_2' =>
                    $statistikScd,

                /*
                |--------------------------------------------------------------------------
                | LOGICAL DELETION
                |--------------------------------------------------------------------------
                */

                'logical_deletion' =>
                    $statistikPenghapusan,

                /*
                |--------------------------------------------------------------------------
                | STATUS ETL
                |--------------------------------------------------------------------------
                */

                'etl' =>
                    $statusEtl,
            ],
        ]);
    }

    /**
     * GET /api/reporting/assessment
     */
    public function assessment(
        Request $request
    ): JsonResponse {

        return $this->ambilDataWarehouse(
            $request,
            'fact_assessment',
            'Data laporan assessment berhasil diambil.'
        );
    }

    /**
     * GET /api/reporting/pengembangan
     */
    public function pengembangan(
        Request $request
    ): JsonResponse {

        return $this->ambilDataWarehouse(
            $request,
            'fact_pengembangan',
            'Data laporan pengembangan berhasil diambil.'
        );
    }

    /**
     * GET /api/reporting/riwayat-jabatan
     */
    public function riwayatJabatan(
        Request $request
    ): JsonResponse {

        return $this->ambilDataWarehouse(
            $request,
            'fact_riwayat_jabatan',
            'Data riwayat jabatan berhasil diambil.'
        );
    }

    /**
     * GET /api/reporting/riwayat-skill
     */
    public function riwayatSkill(
        Request $request
    ): JsonResponse {

        return $this->ambilDataWarehouse(
            $request,
            'fact_riwayat_skill',
            'Data riwayat skill berhasil diambil.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | BASE QUERY DATA WAREHOUSE
    |--------------------------------------------------------------------------
    |
    | Menyeragamkan penyaringan data untuk
    | SCD Type 2 dan Logical Deletion.
    |
    */

    private function warehouseQuery(string $table)
    {
        $query = DB::connection('warehouse')
            ->table($table);

        /*
        |--------------------------------------------------------------------------
        | DIMENSION TABLE
        |--------------------------------------------------------------------------
        */

        if (
            in_array(
                $table,
                $this->dimensions,
                true
            )
        ) {

            $query
                ->where('is_current', true)
                ->where('is_deleted', false);
        }

        /*
        |--------------------------------------------------------------------------
        | FACT TABLE
        |--------------------------------------------------------------------------
        */

        if (
            in_array(
                $table,
                $this->facts,
                true
            )
        ) {

            $query->where(
                'is_deleted',
                false
            );
        }

        return $query;
    }

    /*
    |--------------------------------------------------------------------------
    | HITUNG RECORD BERDASARKAN KOLOM
    |--------------------------------------------------------------------------
    */

    private function hitungBerdasarkanKolom(
        string $table,
        string $column
    ): array {

        $schema = Schema::connection('warehouse');

        if (! $schema->hasTable($table)) {

            return [];
        }

        if (! $schema->hasColumn($table, $column)) {

            return [];
        }

        return $this->warehouseQuery($table)

            ->select(
                $column,
                DB::raw('COUNT(*) as total')
            )

            ->groupBy($column)

            ->orderBy($column)

            ->get()

            ->map(
                function ($row) use ($column) {

                    return [

                        'label' =>
                            $row->{$column},

                        'total' =>
                            (int) $row->total,
                    ];
                }
            )

            ->values()

            ->all();
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL STATUS ETL CHECKPOINT
    |--------------------------------------------------------------------------
    */

    private function ambilStatusEtl(): array
    {
        $schema = Schema::connection('warehouse');

        if (! $schema->hasTable('etl_checkpoints')) {

            return [

                'available' => false,

                'status' => 'unavailable',

                'message' =>
                    'Tabel checkpoint ETL belum tersedia.',
            ];
        }

        $checkpoint = DB::connection('warehouse')
            ->table('etl_checkpoints')

            ->where(
                'process_name',
                'warehouse_etl'
            )

            ->first();

        if (! $checkpoint) {

            return [

                'available' => false,

                'status' => 'pending',

                'message' =>
                    'Checkpoint ETL belum tersedia.',
            ];
        }

        return [

            'available' => true,

            'process_name' =>
                $checkpoint->process_name,

            'status' =>
                $checkpoint->status,

            'last_success_at' =>
                $checkpoint->last_success_at,

            'last_started_at' =>
                $checkpoint->last_started_at,

            'last_finished_at' =>
                $checkpoint->last_finished_at,

            'records_inserted' =>
                (int) $checkpoint->records_inserted,

            'records_updated' =>
                (int) $checkpoint->records_updated,

            'records_unchanged' =>
                (int) $checkpoint->records_unchanged,

            'duration_seconds' =>
                (float) $checkpoint->duration_seconds,

            'has_error' =>
                ! empty($checkpoint->error_message),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL DATA WAREHOUSE DENGAN PAGINATION
    |--------------------------------------------------------------------------
    */

    private function ambilDataWarehouse(
        Request $request,
        string $table,
        string $message
    ): JsonResponse {

        /*
        |--------------------------------------------------------------------------
        | VALIDASI REQUEST
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'page' => [
                'sometimes',
                'integer',
                'min:1',
            ],

            'per_page' => [
                'sometimes',
                'integer',
                'min:1',
                'max:100',
            ],
        ]);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI TABEL
        |--------------------------------------------------------------------------
        */

        $schema = Schema::connection('warehouse');

        if (! in_array($table, $this->facts, true)) {

            return response()->json([

                'success' => false,

                'message' =>
                    'Tabel laporan tidak diizinkan.',
            ], 400);
        }

        if (! $schema->hasTable($table)) {

            return response()->json([

                'success' => false,

                'message' =>
                    "Tabel {$table} tidak ditemukan di Data Warehouse.",
            ], 500);
        }

        if (! $schema->hasColumn($table, 'is_deleted')) {

            return response()->json([

                'success' => false,

                'message' =>
                    "Struktur Logical Deletion pada {$table} belum tersedia.",
            ], 500);
        }

        /*
        |--------------------------------------------------------------------------
        | KONFIGURASI PAGINATION
        |--------------------------------------------------------------------------
        */

        $page = (int) (
            $validated['page'] ?? 1
        );

        $perPage = (int) (
            $validated['per_page'] ?? 20
        );

        $database = DB::connection('warehouse');

        /*
        |--------------------------------------------------------------------------
        | QUERY DATA WAREHOUSE
        |--------------------------------------------------------------------------
        */

        $query = $this->warehouseQuery($table);

        /*
        |--------------------------------------------------------------------------
        | HITUNG TOTAL DATA
        |--------------------------------------------------------------------------
        */

        $total = (clone $query)->count();

        /*
        |--------------------------------------------------------------------------
        | URUTKAN DATA
        |--------------------------------------------------------------------------
        */

        if ($schema->hasColumn($table, 'id')) {

            $query->orderByDesc('id');

        } else {

            $columns = $schema
                ->getColumnListing($table);

            if (! empty($columns)) {

                $query->orderByDesc(
                    $columns[0]
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL DATA BERDASARKAN HALAMAN
        |--------------------------------------------------------------------------
        */

        $rows = $query

            ->offset(
                ($page - 1) * $perPage
            )

            ->limit($perPage)

            ->get();

        $lastPage = max(

            1,

            (int) ceil(
                $total / $perPage
            )
        );

        /*
        |--------------------------------------------------------------------------
        | RESPONSE JSON
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'success' => true,

            'message' =>
                $message,

            'source' =>
                $database->getDatabaseName(),

            'table' =>
                $table,

            'pagination' => [

                'current_page' =>
                    $page,

                'per_page' =>
                    $perPage,

                'total' =>
                    $total,

                'last_page' =>
                    $lastPage,
            ],

            'data' =>
                $rows,
        ]);
    }
}