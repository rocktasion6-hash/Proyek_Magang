<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\RencanaAssessment;
use App\Services\ExamRegistrationService;
use App\Services\ExamAssignmentService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use PhpOffice\PhpSpreadsheet\IOFactory;
use App\Services\BlockchainService;

class ExamRegistrationController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | MASTER JABATAN STRUKTURAL
    |--------------------------------------------------------------------------
    */

    private const JABATAN_STRUKTURAL = [
        'wakil foreman' => 1,
        'foreman' => 2,
        'wakil supervisor' => 3,
        'supervisor' => 4,
        'wakil general manager' => 5,
        'manager' => 6,
    ];

    /*
    |--------------------------------------------------------------------------
    | KELOLA JABATAN DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    public function department(Departemen $departemen)
    {
        return view('hrd.departemen.jabatan', [
            'departemen' => $departemen,

            'jabatans' => Jabatan::orderBy(
                'nama_jabatan'
            )->get(),

            'selected' => $departemen->jabatans()
                ->pluck('jabatans.id')
                ->all(),
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN JABATAN DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    public function saveDepartment(
        Request $r,
        Departemen $departemen
    ) {
        $d = $r->validate([
            'jabatan_ids' => 'nullable|array',

            'jabatan_ids.*' =>
            'integer|distinct|exists:jabatans,id',
        ]);

        $ids = array_map(
            'intval',
            $d['jabatan_ids'] ?? []
        );

        $used = collect();

        foreach (
            [
                'karyawans',
                'assessments',
                'soal_uploads',
            ] as $table
        ) {

            $used = $used->merge(
                DB::table($table)
                    ->where(
                        'departemen_id',
                        $departemen->id
                    )
                    ->whereNotNull('jabatan_id')
                    ->pluck('jabatan_id')
            );
        }

        $used = $used->merge(
            RencanaAssessment::where(
                'departemen_tujuan_id',
                $departemen->id
            )
                ->whereNull('dibatalkan_at')
                ->pluck('jabatan_tujuan_id')
        );

        $used = $used->merge(
            RencanaAssessment::where(
                'departemen_tujuan_id',
                $departemen->id
            )
                ->whereNull('dibatalkan_at')
                ->pluck('jabatan_asal_id')
        );

        if ($used->diff($ids)->isNotEmpty()) {

            return back()->withErrors([
                'jabatan_ids' =>
                'Jabatan yang masih digunakan karyawan, '
                    . 'bank soal, assessment atau rencana '
                    . 'tidak dapat dilepas.',
            ]);
        }

        $departemen->jabatans()->sync($ids);

        return back()->with(
            'success',
            'Daftar jabatan departemen berhasil disimpan.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN IMPORT
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        return view('hrd.karyawan.import');
    }

    /*
    |--------------------------------------------------------------------------
    | IMPORT EXCEL LANGSUNG
    |--------------------------------------------------------------------------
    |
    | A = PT (Opsional)
    | B = Departemen
    | C = Nama
    | D = ID Card
    | E = Jabatan Awal
    | F = Jabatan Tujuan
    | G = Jenis Ujian
    |
    | Master departemen dan jabatan dibuat otomatis
    | apabila belum tersedia.
    |
    */

    public function preview(
        Request $r,
        ExamRegistrationService $service
    ) {

        $r->validate([
            'file' => [
                'required',
                'file',
                'mimes:xls,xlsx',
                'max:10240',
            ],
        ], [
            'file.required' =>
            'Silakan pilih file Excel terlebih dahulu.',

            'file.mimes' =>
            'File harus menggunakan format XLS atau XLSX.',

            'file.max' =>
            'Ukuran file maksimal 10 MB.',
        ]);

        $book = null;

        try {

            /*
            |--------------------------------------------------------------------------
            | BACA FILE EXCEL
            |--------------------------------------------------------------------------
            */

            $path = $r->file('file')->getRealPath();

            $reader = IOFactory::createReaderForFile(
                $path
            );

            $reader->setReadDataOnly(false);

            $book = $reader->load($path);

            $sheet = $book->getSheet(0);

            /*
            |--------------------------------------------------------------------------
            | VALIDASI HEADER MANDARIN
            |--------------------------------------------------------------------------
            */

            $headers = [
                'A3' => "公司\nPT",

                'B3' => "部门\nDEPARTEMEN",

                'C3' => "姓名\nNAMA",

                'D3' => "用户名\nID CARD",

                'E3' => "原岗位\nJABATAN AWAL",

                'F3' => "目标岗位\nJABATAN TUJUAN",

                'G3' => "考试类型\nJENIS UJIAN",
            ];

            foreach ($headers as $cell => $header) {

                $actual = $this->normalize(
                    $sheet->getCell($cell)->getValue()
                );

                if (
                    $actual !== $this->normalize($header)
                ) {

                    $this->importError(
                        "Header {$cell} tidak sesuai "
                            . "dengan template Mandarin tujuh kolom."
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | PERSIAPAN PEMBACAAN DATA
            |--------------------------------------------------------------------------
            */

            $columns = [
                'A',
                'B',
                'C',
                'D',
                'E',
                'F',
                'G',
            ];

            $highestRow = max(
                array_map(
                    fn($column) =>
                    $sheet->getHighestDataRow($column),

                    $columns
                )
            );

            $rows = [];

            $usedIds = [];

            /*
            |--------------------------------------------------------------------------
            | BACA DATA MULAI BARIS EMPAT
            |--------------------------------------------------------------------------
            */

            for ($i = 4; $i <= $highestRow; $i++) {

                /*
                |--------------------------------------------------------------------------
                | CEGAH FORMULA EXCEL
                |--------------------------------------------------------------------------
                */

                foreach ($columns as $column) {

                    if (
                        $sheet->getCell(
                            $column . $i
                        )->isFormula()
                    ) {

                        $this->importError(
                            "Baris {$i}: formula Excel "
                                . "tidak diperbolehkan."
                        );
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | AMBIL DATA
                |--------------------------------------------------------------------------
                */

                $pt = trim(
                    (string) $sheet
                        ->getCell('A' . $i)
                        ->getValue()
                );

                $namaDepartemen = $this->cleanText(
                    $sheet->getCell('B' . $i)->getValue()
                );

                $nama = $this->cleanText(
                    $sheet->getCell('C' . $i)->getValue()
                );

                $nik = trim(
                    (string) $sheet
                        ->getCell('D' . $i)
                        ->getFormattedValue()
                );

                $namaJabatanAsal = $this->cleanText(
                    $sheet->getCell('E' . $i)->getValue()
                );

                $namaJabatanTujuan = $this->cleanText(
                    $sheet->getCell('F' . $i)->getValue()
                );

                $kategori = mb_strtoupper(
                    $this->normalize(
                        $sheet->getCell('G' . $i)->getValue()
                    )
                );

                /*
                |--------------------------------------------------------------------------
                | LEWATI BARIS KOSONG
                |--------------------------------------------------------------------------
                */

                if (
                    $pt === ''
                    && $namaDepartemen === ''
                    && $nama === ''
                    && $nik === ''
                    && $namaJabatanAsal === ''
                    && $namaJabatanTujuan === ''
                    && $kategori === ''
                ) {

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDASI KOLOM WAJIB
                |--------------------------------------------------------------------------
                */

                $requiredFields = [
                    'Departemen' => $namaDepartemen,

                    'Nama Karyawan' => $nama,

                    'ID Card' => $nik,

                    'Jabatan Awal' => $namaJabatanAsal,

                    'Jabatan Tujuan' => $namaJabatanTujuan,

                    'Jenis Ujian' => $kategori,
                ];

                foreach (
                    $requiredFields as $label => $value
                ) {

                    if ($value === '') {

                        $this->importError(
                            "Baris {$i}: {$label} wajib diisi."
                        );
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDASI PANJANG DATA
                |--------------------------------------------------------------------------
                */

                if (mb_strlen($nik) > 50) {

                    $this->importError(
                        "Baris {$i}: ID Card maksimal "
                            . "50 karakter."
                    );
                }

                foreach (
                    [
                        'PT' => $pt,

                        'Nama' => $nama,

                        'Departemen' => $namaDepartemen,

                        'Jabatan Awal' => $namaJabatanAsal,

                        'Jabatan Tujuan' => $namaJabatanTujuan,
                    ] as $label => $value
                ) {

                    if (mb_strlen($value) > 255) {

                        $this->importError(
                            "Baris {$i}: {$label} maksimal "
                                . "255 karakter."
                        );
                    }
                }

                /*
                |--------------------------------------------------------------------------
                | CEGAH ID CARD GANDA DALAM EXCEL
                |--------------------------------------------------------------------------
                */

                $idKey = $this->normalize($nik);

                if (isset($usedIds[$idKey])) {

                    $this->importError(
                        "Baris {$i}: ID Card {$nik} "
                            . "terduplikasi dalam file Excel."
                    );
                }

                $usedIds[$idKey] = true;

                /*
                |--------------------------------------------------------------------------
                | KONVERSI JENIS ASSESSMENT
                |--------------------------------------------------------------------------
                */

                $jenisAssessment = match ($kategori) {

                    'PEMINDAHAN JABATAN'
                    => 'pemindahan_jabatan',

                    'PENINGKATAN SKILL',
                    'PENINGKATAN LEVEL',
                    'PENINGKATAN SKILL / LEVEL'
                    => 'peningkatan_skill',

                    'KENAIKAN JABATAN'
                    => 'kenaikan_jabatan',

                    default => null,
                };

                if ($jenisAssessment === null) {

                    $this->importError(
                        "Baris {$i}: jenis ujian "
                            . "'{$kategori}' tidak valid."
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | SIMPAN DATA SEMENTARA
                |--------------------------------------------------------------------------
                |
                | Belum ada perubahan database pada bagian ini.
                |
                */

                $rows[] = [
                    'baris' => $i,

                    'pt' => $pt === '' ? null : $pt,

                    'nik' => $nik,

                    'nama' => $nama,

                    'departemen' => $namaDepartemen,

                    'jabatan_asal' => $namaJabatanAsal,

                    'jabatan_tujuan' => $namaJabatanTujuan,

                    'jenis_assessment' => $jenisAssessment,
                ];

                if (count($rows) > 500) {

                    $this->importError(
                        'Maksimal 500 karyawan '
                            . 'dalam satu kali import.'
                    );
                }
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI DATA KOSONG
            |--------------------------------------------------------------------------
            */

            if (empty($rows)) {

                $this->importError(
                    'Tidak ada data karyawan dalam file Excel.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | STATISTIK IMPORT
            |--------------------------------------------------------------------------
            */

            $stats = [
                'departemen_baru' => 0,

                'jabatan_baru' => 0,

                'relasi_baru' => 0,

                'karyawan_baru' => 0,

                'karyawan_lama' => 0,

                'rencana_baru' => 0,
            ];

            /*
            |--------------------------------------------------------------------------
            | PROSES IMPORT DALAM SATU TRANSAKSI
            |--------------------------------------------------------------------------
            |
            | Jika ada baris yang gagal, seluruh perubahan
            | database dalam transaksi ini dibatalkan.
            |
            */

            DB::transaction(function () use (
                $rows,
                $service,
                &$stats
            ) {

                foreach ($rows as $row) {

                    $baris = $row['baris'];

                    try {

                        /*
                        |--------------------------------------------------------------------------
                        | 1. CARI ATAU BUAT DEPARTEMEN
                        |--------------------------------------------------------------------------
                        */

                        $departemen =
                            $this->findOrCreateDepartment(

                                $row['departemen'],

                                $baris,

                                $stats
                            );

                        /*
                        |--------------------------------------------------------------------------
                        | 2. CARI ATAU BUAT JABATAN AWAL
                        |--------------------------------------------------------------------------
                        */

                        $jabatanAsal =
                            $this->findOrCreateJabatan(

                                $row['jabatan_asal'],

                                $baris,

                                $stats
                            );

                        /*
                        |--------------------------------------------------------------------------
                        | 3. CARI ATAU BUAT JABATAN TUJUAN
                        |--------------------------------------------------------------------------
                        */

                        $jabatanTujuan =
                            $this->findOrCreateJabatan(

                                $row['jabatan_tujuan'],

                                $baris,

                                $stats,

                                $row['jenis_assessment']
                                    === 'kenaikan_jabatan'
                            );

                        /*
                        |--------------------------------------------------------------------------
                        | 4. HUBUNGKAN JABATAN KE DEPARTEMEN
                        |--------------------------------------------------------------------------
                        |
                        | Relasi yang sudah tersedia tidak
                        | akan dibuat ulang atau dihapus.
                        |
                        */

                        $changes = $departemen->jabatans()

                            ->syncWithoutDetaching([

                                $jabatanAsal->id,

                                $jabatanTujuan->id,

                            ]);

                        $stats['relasi_baru'] += count(
                            $changes['attached'] ?? []
                        );

                        /*
                        |--------------------------------------------------------------------------
                        | 5. PERIKSA KARYAWAN LAMA
                        |--------------------------------------------------------------------------
                        */

                        $existingEmployee = Karyawan::where(

                            'nik',

                            $row['nik']

                        )
                            ->lockForUpdate()
                            ->first();

                        /*
                        |--------------------------------------------------------------------------
                        | 6. PERIKSA RENCANA LAMA
                        |--------------------------------------------------------------------------
                        */

                        $existingPlan = false;

                        if ($existingEmployee) {

                            $existingPlan =
                                RencanaAssessment::where([

                                    'karyawan_id' =>
                                    $existingEmployee->id,

                                    'jenis_assessment' =>
                                    $row['jenis_assessment'],

                                    'departemen_tujuan_id' =>
                                    $departemen->id,

                                    'jabatan_asal_id' =>
                                    $jabatanAsal->id,

                                    'jabatan_tujuan_id' =>
                                    $jabatanTujuan->id,

                                ])
                                ->whereNull('dibatalkan_at')
                                ->exists();
                        }

                        /*
                        |--------------------------------------------------------------------------
                        | 7. REGISTRASI KARYAWAN DAN AKUN
                        |--------------------------------------------------------------------------
                        */

                        $data = [
                            'pt' => $row['pt'],

                            'nik' => $row['nik'],

                            'nama' => $row['nama'],

                            'departemen_id' => $departemen->id,

                            'jabatan_id' => $jabatanAsal->id,

                            'jabatan_tujuan_id' =>
                            $jabatanTujuan->id,

                            'jenis_assessment' =>
                            $row['jenis_assessment'],
                        ];

                        $employee = $service->register(
                            $data,
                            true
                        );

                        /*
                        |--------------------------------------------------------------------------
                        | 8. HITUNG HASIL IMPORT
                        |--------------------------------------------------------------------------
                        */

                        if ($existingEmployee) {

                            $stats['karyawan_lama']++;
                        } else {

                            $stats['karyawan_baru']++;
                        }

                        if (!$existingPlan) {

                            $newPlan =
                                RencanaAssessment::where([

                                    'karyawan_id' =>
                                    $employee->id,

                                    'jenis_assessment' =>
                                    $row['jenis_assessment'],

                                    'departemen_tujuan_id' =>
                                    $departemen->id,

                                    'jabatan_asal_id' =>
                                    $jabatanAsal->id,

                                    'jabatan_tujuan_id' =>
                                    $jabatanTujuan->id,

                                ])
                                ->whereNull('dibatalkan_at')
                                ->exists();

                            if ($newPlan) {

                                $stats['rencana_baru']++;
                            }
                        }
                    } catch (ValidationException $e) {

                        $message = collect($e->errors())
                            ->flatten()
                            ->implode(' ');

                        if (
                            !str_starts_with(
                                $message,
                                "Baris {$baris}:"
                            )
                        ) {

                            $message =
                                "Baris {$baris}: {$message}";
                        }

                        throw ValidationException::withMessages([
                            'file' => $message,
                        ]);
                    }
                }
            });

            /*
            |--------------------------------------------------------------------------
            | HAPUS SESSION IMPORT LAMA
            |--------------------------------------------------------------------------
            */

            $r->session()->forget(
                'exam_import_rows'
            );

            /*
            |--------------------------------------------------------------------------
            | PESAN HASIL IMPORT
            |--------------------------------------------------------------------------
            */

            $message =

                'Import berhasil. '

                . $stats['karyawan_baru']
                . ' karyawan baru, '

                . $stats['karyawan_lama']
                . ' karyawan lama, '

                . $stats['departemen_baru']
                . ' departemen baru, '

                . $stats['jabatan_baru']
                . ' jabatan baru, '

                . $stats['relasi_baru']
                . ' relasi jabatan-departemen baru, dan '

                . $stats['rencana_baru']
                . ' rencana assessment baru.';

            return redirect()

                ->route('hrd.karyawan.index')

                ->with('success', $message)

                ->with('import_stats', $stats);
        } catch (ValidationException $e) {

            return back()->withErrors(
                $e->errors()
            );
        } catch (\Throwable $e) {

            report($e);

            return back()->withErrors([
                'file' =>
                'Import karyawan gagal. '
                    . 'Periksa format Excel dan log Laravel.',
            ]);
        } finally {

            if ($book !== null) {

                $book->disconnectWorksheets();
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CARI ATAU BUAT DEPARTEMEN
    |--------------------------------------------------------------------------
    |
    | Contoh:
    |
    | Bijih Nikel sudah ada:
    | Gunakan departemen lama.
    |
    | Feronikel OSMI belum ada:
    | Buat departemen baru.
    |
    | Perbedaan huruf kapital dan spasi
    | tidak menyebabkan duplikasi.
    |
    */

    private function findOrCreateDepartment(
        string $namaDepartemen,
        int $baris,
        array &$stats
    ): Departemen {

        $namaDepartemen = $this->cleanText(
            $namaDepartemen
        );

        $namaNormal = $this->normalize(
            $namaDepartemen
        );

        $matches = Departemen::query()

            ->get()

            ->filter(

                fn($departemen) =>

                $this->normalize(
                    $departemen->nama_departemen
                ) === $namaNormal
            );

        /*
        |--------------------------------------------------------------------------
        | CEGAH MASTER DEPARTEMEN GANDA
        |--------------------------------------------------------------------------
        */

        if ($matches->count() > 1) {

            $this->importError(
                "Baris {$baris}: departemen "
                    . "'{$namaDepartemen}' memiliki data ganda "
                    . "pada master departemen."
            );
        }

        /*
        |--------------------------------------------------------------------------
        | DEPARTEMEN SUDAH TERSEDIA
        |--------------------------------------------------------------------------
        */

        if ($matches->count() === 1) {

            return $matches->first();
        }

        /*
        |--------------------------------------------------------------------------
        | BUAT DEPARTEMEN BARU
        |--------------------------------------------------------------------------
        */

        $departemen = Departemen::create([

            'nama_departemen' => $namaDepartemen,

            'deskripsi' => null,

        ]);

        $stats['departemen_baru']++;

        return $departemen;
    }

    /*
    |--------------------------------------------------------------------------
    | CARI ATAU BUAT JABATAN
    |--------------------------------------------------------------------------
    |
    | Crew                = Level 0
    | Operator Excavator  = Level 1
    | Operator Loader     = Level 1
    | Operator Loader Lev 2 = Level 2
    | Operator Loader Level 3 = Level 3
    |
    | Jabatan Level 1 tidak membutuhkan
    | keterangan level pada nama jabatan.
    |
    */

    private function findOrCreateJabatan(
        string $namaJabatan,
        int $baris,
        array &$stats,
        bool $mustBeStructural = false
    ): Jabatan {

        $namaJabatan = $this->cleanText(
            $namaJabatan
        );

        $namaNormal = $this->normalize(
            $namaJabatan
        );

        $allJobs = Jabatan::query()->get();

        $level = 1;

        $namaDasar = $namaJabatan;

        $namaSimpan = $namaJabatan;

        $tipe = 'operasional';

        $urutanStruktural = null;

        /*
        |--------------------------------------------------------------------------
        | JABATAN CREW
        |--------------------------------------------------------------------------
        */

        if ($namaNormal === 'crew') {

            $level = 0;

            $namaDasar = 'Crew';

            $namaSimpan = 'Crew';

            $matches = $allJobs->filter(

                fn($jabatan) => $jabatan->isCrew()

            );

            /*
        |--------------------------------------------------------------------------
        | JABATAN STRUKTURAL YANG SUDAH ADA
        |--------------------------------------------------------------------------
        */
        } elseif (

            $allJobs->contains(

                fn($jabatan) =>

                $jabatan->tipe_jabatan === 'struktural'

                    && $this->normalize(
                        $jabatan->nama_jabatan
                    ) === $namaNormal
            )

        ) {

            $matches = $allJobs->filter(

                fn($jabatan) =>

                $jabatan->tipe_jabatan === 'struktural'

                    && $this->normalize(
                        $jabatan->nama_jabatan
                    ) === $namaNormal
            );

            /*
        |--------------------------------------------------------------------------
        | MASTER STRUKTURAL BARU
        |--------------------------------------------------------------------------
        */
        } elseif (
            isset(
                self::JABATAN_STRUKTURAL[$namaNormal]
            )
        ) {

            $tipe = 'struktural';

            $urutanStruktural =
                self::JABATAN_STRUKTURAL[$namaNormal];

            $level = 9 + $urutanStruktural;

            $namaSimpan = mb_convert_case(

                $namaNormal,

                MB_CASE_TITLE,

                'UTF-8'

            );

            $matches = $allJobs->filter(

                fn($jabatan) =>

                $jabatan->tipe_jabatan === 'struktural'

                    && $this->normalize(
                        $jabatan->nama_jabatan
                    ) === $namaNormal
            );

            /*
        |--------------------------------------------------------------------------
        | JABATAN OPERASIONAL DENGAN LEVEL
        |--------------------------------------------------------------------------
        */
        } elseif (
            preg_match(

                '/^(.+?)\s+(?:level|lev|lv)\s*\.?\s*(\d+)$/iu',

                $namaJabatan,

                $parts

            )
        ) {

            $namaDasar = $this->cleanText(
                $parts[1]
            );

            $level = (int) $parts[2];

            /*
            |--------------------------------------------------------------------------
            | VALIDASI LEVEL OPERASIONAL
            |--------------------------------------------------------------------------
            */

            if ($level < 1 || $level > 5) {

                $this->importError(
                    "Baris {$baris}: level jabatan "
                        . "'{$namaJabatan}' harus antara "
                        . "Level 1 sampai Level 5."
                );
            }

            if (
                $this->normalize($namaDasar) === 'crew'

                || isset(
                    self::JABATAN_STRUKTURAL[$this->normalize($namaDasar)]
                )
            ) {

                $this->importError(
                    "Baris {$baris}: jabatan "
                        . "'{$namaJabatan}' tidak menggunakan "
                        . "level operasional 1 sampai 5."
                );
            }

            /*
            |--------------------------------------------------------------------------
            | FORMAT NAMA JABATAN
            |--------------------------------------------------------------------------
            |
            | Level 1 tanpa keterangan.
            | Level 2–5 menggunakan Lev.
            |
            */

            $namaSimpan = $level === 1

                ? $namaDasar

                : $namaDasar . ' Lev ' . $level;

            /*
            |--------------------------------------------------------------------------
            | CARI BERDASARKAN NAMA DASAR DAN LEVEL
            |--------------------------------------------------------------------------
            */

            $matches = $allJobs->filter(

                fn($jabatan) =>

                !$jabatan->isCrew()

                    && $jabatan->tipe_jabatan === 'operasional'

                    && $this->normalize(
                        $jabatan->namaDasar()
                    ) === $this->normalize($namaDasar)

                    && (int) $jabatan->level_jabatan === $level
            );

            /*
        |--------------------------------------------------------------------------
        | JABATAN TANPA KETERANGAN LEVEL
        |--------------------------------------------------------------------------
        |
        | Contoh:
        |
        | Operator Excavator
        | Operator Loader
        | Skimmer
        | Tapper
        |
        | Semuanya dianggap Level 1.
        |
        */
        } else {

            $level = 1;

            $matches = $allJobs->filter(

                fn($jabatan) =>

                !$jabatan->isCrew()

                    && $jabatan->tipe_jabatan === 'operasional'

                    && (int) $jabatan->level_jabatan === 1

                    && $this->normalize(
                        $jabatan->namaDasar()
                    ) === $namaNormal
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CEGAH MASTER JABATAN GANDA
        |--------------------------------------------------------------------------
        */

        if ($matches->count() > 1) {

            $this->importError(
                "Baris {$baris}: jabatan "
                    . "'{$namaJabatan}' memiliki data ganda "
                    . "pada master jabatan."
            );
        }

        /*
        |--------------------------------------------------------------------------
        | JABATAN SUDAH ADA
        |--------------------------------------------------------------------------
        |
        | Gunakan jabatan lama tanpa mengubah
        | level, standar nilai, atau deskripsi.
        |
        */

        if ($matches->count() === 1) {

            $existing = $matches->first();

            if (
                $mustBeStructural

                && $existing->tipe_jabatan !== 'struktural'
            ) {

                $this->importError(
                    "Baris {$baris}: jabatan tujuan "
                        . "Kenaikan Jabatan harus struktural."
                );
            }

            return $existing;
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI JABATAN STRUKTURAL BARU
        |--------------------------------------------------------------------------
        */

        if (
            $mustBeStructural

            && $tipe !== 'struktural'
        ) {

            $this->importError(
                "Baris {$baris}: jabatan struktural "
                    . "'{$namaJabatan}' belum dikenali. "
                    . "Periksa nama atau urutan strukturalnya."
            );
        }

        /*
        |--------------------------------------------------------------------------
        | CEGAH NAMA YANG SAMA DENGAN METADATA BERBEDA
        |--------------------------------------------------------------------------
        */

        $namaSudahAda = $allJobs->contains(

            fn($jabatan) =>

            $this->normalize(
                $jabatan->nama_jabatan
            ) === $this->normalize($namaSimpan)

        );

        if ($namaSudahAda) {

            $this->importError(
                "Baris {$baris}: nama jabatan "
                    . "'{$namaSimpan}' sudah tersedia, "
                    . "tetapi memiliki tipe atau level berbeda. "
                    . "Periksa master jabatan."
            );
        }

        if (mb_strlen($namaSimpan) > 255) {

            $this->importError(
                "Baris {$baris}: nama jabatan "
                    . "maksimal 255 karakter."
            );
        }

        /*
        |--------------------------------------------------------------------------
        | BUAT MASTER JABATAN BARU
        |--------------------------------------------------------------------------
        */

        $jabatan = Jabatan::create([

            'nama_jabatan' => $namaSimpan,

            'tipe_jabatan' => $tipe,

            'urutan_struktural' => $urutanStruktural,

            'level_jabatan' => $level,

            'deskripsi' => null,

            'standar_nilai' => 80.00,

        ]);

        $stats['jabatan_baru']++;

        return $jabatan;
    }

    /*
    |--------------------------------------------------------------------------
    | BERSIHKAN TEKS
    |--------------------------------------------------------------------------
    */

    private function cleanText($value): string
    {
        return trim(

            preg_replace(

                '/\s+/u',

                ' ',

                (string) $value

            ) ?? ''

        );
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALISASI TEKS
    |--------------------------------------------------------------------------
    */

    private function normalize($value): string
    {
        return mb_strtolower(
            $this->cleanText($value)
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PESAN ERROR IMPORT
    |--------------------------------------------------------------------------
    */

    private function importError(
        string $message
    ): never {

        throw ValidationException::withMessages([

            'file' => $message,

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | NONAKTIFKAN PREVIEW LAMA
    |--------------------------------------------------------------------------
    */

    public function showPreview(Request $r)
    {
        $r->session()->forget(
            'exam_import_rows'
        );

        return redirect()->route(
            'hrd.karyawan.import'
        );
    }

    public function commit(Request $r)
    {
        $r->session()->forget(
            'exam_import_rows'
        );

        return redirect()

            ->route('hrd.karyawan.import')

            ->withErrors([

                'file' =>
                'Silakan gunakan fitur import langsung.',

            ]);
    }

    /*
    |--------------------------------------------------------------------------
    | HALAMAN RENCANA ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function plan(Karyawan $karyawan)
    {
        return view('hrd.karyawan.plan', [

            'karyawan' => $karyawan,

            'departemens' => Departemen::with('jabatans')

                ->whereKey(
                    $karyawan->departemen_id
                )

                ->get(),

            'plans' => $karyawan

                ->rencanaAssessments()

                ->with([

                    'jabatanTujuan',

                    'assessmentPeserta.assessment',

                ])

                ->latest()

                ->get(),

        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN RENCANA ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function savePlan(
        Request $r,
        Karyawan $karyawan,
        ExamRegistrationService $service
    ) {

        $data = array_merge(

            $r->only(

                'jenis_assessment',

                'jabatan_tujuan_id'

            ),

            [

                'nik' => $karyawan->nik,

                'nama' => $karyawan->nama,

                'pt' => $karyawan->pt,

                'departemen_id' => $karyawan->departemen_id,

                'jabatan_id' => $karyawan->jabatan_id,

            ]
        );

        $service->register(
            $data,
            true
        );

        return back()->with(

            'success',

            'Rencana assessment berhasil disimpan.'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | BATALKAN RENCANA ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function cancelPlan(
        Karyawan $karyawan,
        RencanaAssessment $rencana
    ) {

        abort_unless(

            (int) $rencana->karyawan_id
                === (int) $karyawan->id,

            404

        );

        $updated = RencanaAssessment::whereKey(

            $rencana->id

        )
            ->menunggu()

            ->update([

                'dibatalkan_at' => now(),

            ]);

        if (!$updated) {

            return back()->withErrors([

                'rencana' =>
                'Rencana sudah ditugaskan '
                    . 'atau telah dibatalkan.',

            ]);
        }

        return back()->with(

            'success',

            'Rencana assessment berhasil dibatalkan.'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | SINKRONISASI PESERTA ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function syncAssessment(
        Assessment $assessment,
        ExamAssignmentService $service
    ) {

        $count = $service->assign(
            $assessment
        );

        return back()->with(

            'success',

            $count

                . ' peserta baru berhasil ditugaskan '

                . 'berdasarkan rencana assessment yang sesuai.'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | DOWNLOAD TEMPLATE
    |--------------------------------------------------------------------------
    */

    public function template()
    {

        $path = resource_path(
            'templates/FORMAT_KARYAWAN.xlsx'
        );

        if (
            !is_file($path)
            || !is_readable($path)
        ) {

            return back()->withErrors([

                'file' =>
                'File template Excel tidak ditemukan '
                    . 'atau tidak dapat dibaca.',

            ]);
        }

        try {

            if (IOFactory::identify($path) !== 'Xlsx') {

                return back()->withErrors([

                    'file' =>
                    'Format template tidak sesuai '
                        . 'dengan ekstensi XLSX.',

                ]);
            }
        } catch (\Throwable $e) {

            report($e);

            return back()->withErrors([

                'file' =>
                'Template Excel rusak '
                    . 'atau tidak dapat dikenali.',

            ]);
        }

        clearstatcache(true, $path);

        return response()->download(

            $path,

            'FORMAT_KARYAWAN.xlsx',

            [

                'Content-Type' =>
                'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',

                'Cache-Control' =>
                'no-store, no-cache, must-revalidate',

                'Pragma' => 'no-cache',

                'Expires' => '0',

            ]
        );
    }
    public function storeManual(
        Request $request,
        ExamRegistrationService $service
    ) {
        $data = $request->validate([
            'nik' => [
                'required',
                'string',
                'max:50',
            ],

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'pt' => [
                'nullable',
                'string',
                'max:255',
            ],

            'departemen' => [
                'required',
                'string',
                'max:255',
            ],

            'jabatan_asal' => [
                'required',
                'string',
                'max:255',
            ],

            'jabatan_tujuan' => [
                'required',
                'string',
                'max:255',
            ],

            'jenis_assessment' => [
                'required',
                'in:pemindahan_jabatan,peningkatan_skill,kenaikan_jabatan',
            ],
        ]);

        DB::transaction(function () use ($data, $service) {
            $stats = [
                'departemen_baru' => 0,
                'jabatan_baru' => 0,
                'relasi_baru' => 0,
            ];

            $departemen = $this->findOrCreateDepartment(
                $data['departemen'],
                0,
                $stats
            );

            $jabatanAsal = $this->findOrCreateJabatan(
                $data['jabatan_asal'],
                0,
                $stats
            );

            $jabatanTujuan = null;

            if ($data['jenis_assessment'] !== 'tanpa_assessment') {
                $jabatanTujuan = $this->findOrCreateJabatan(
                    $data['jabatan_tujuan'],
                    0,
                    $stats,
                    $data['jenis_assessment'] === 'kenaikan_jabatan'
                );
            }

            $ids = [$jabatanAsal->id];

            if ($jabatanTujuan) {
                $ids[] = $jabatanTujuan->id;
            }

            $departemen->jabatans()->syncWithoutDetaching(
                array_unique($ids)
            );

            $service->register([
                'nik' => trim($data['nik']),
                'nama' => trim($data['nama']),
                'pt' => $data['pt'] ?? null,
                'departemen_id' => $departemen->id,
                'jabatan_id' => $jabatanAsal->id,
                'jabatan_tujuan_id' => $jabatanTujuan?->id,
                'jenis_assessment' => $data['jenis_assessment'],
            ]);
        });

        return redirect()
            ->route('hrd.karyawan.index')
            ->with('success', 'Karyawan berhasil ditambahkan.');
    }

    public function updateManual(
        Request $request,
        Karyawan $karyawan,
        ExamRegistrationService $service
    ) {
        $buatRencana = $request->boolean('buat_rencana');

        $data = $request->validate([
            'nik' => [
                'required',
                'string',
                'max:50',

                Rule::unique('karyawans', 'nik')
                    ->ignore($karyawan->id),

                Rule::unique('users', 'username')
                    ->ignore($karyawan->user_id),
            ],

            'nama' => [
                'required',
                'string',
                'max:255',
            ],

            'pt' => [
                'nullable',
                'string',
                'max:255',
            ],

            'status' => [
                'required',
                Rule::in(['aktif', 'nonaktif']),
            ],

            'departemen' => [
                'required',
                'string',
                'max:255',
            ],

            'buat_rencana' => [
                'sometimes',
                'boolean',
            ],

            'jenis_assessment' => [
                Rule::requiredIf($buatRencana),
                'nullable',
                'string',
                Rule::in([
                    'pemindahan_jabatan',
                    'peningkatan_skill',
                    'kenaikan_jabatan',
                ]),
            ],

            'jabatan_tujuan' => [
                Rule::requiredIf($buatRencana),
                'nullable',
                'string',
                'max:255',
            ],
        ]);

        if ($buatRencana && $data['status'] !== 'aktif') {
            throw ValidationException::withMessages([
                'buat_rencana' =>
                'Karyawan harus aktif untuk membuat rencana assessment.',
            ]);
        }

        DB::transaction(function () use (
            $karyawan,
            $data,
            $buatRencana,
            $service
        ): void {

            $employee = Karyawan::query()
                ->whereKey($karyawan->id)
                ->lockForUpdate()
                ->firstOrFail();

            $stats = [
                'departemen_baru' => 0,
                'jabatan_baru' => 0,
                'relasi_baru' => 0,
            ];

            /*
        |--------------------------------------------------------------------------
        | CARI ATAU BUAT DEPARTEMEN
        |--------------------------------------------------------------------------
        */

            try {

                $departemen = $this->findOrCreateDepartment(
                    $data['departemen'],
                    0,
                    $stats
                );
            } catch (ValidationException $e) {

                $messages = collect($e->errors())
                    ->flatten()
                    ->map(
                        fn($message) =>
                        preg_replace('/^Baris 0:\s*/u', '', $message)
                    )
                    ->all();

                throw ValidationException::withMessages([
                    'departemen' => $messages,
                ]);
            }

            /*
        |--------------------------------------------------------------------------
        | HUBUNGKAN JABATAN SAAT INI
        |--------------------------------------------------------------------------
        */

            $departemen->jabatans()->syncWithoutDetaching([
                $employee->jabatan_id,
            ]);

            /*
        |--------------------------------------------------------------------------
        | UPDATE DATA KARYAWAN
        |--------------------------------------------------------------------------
        */

            $employee->fill([
                'nik' => trim($data['nik']),

                'nama' => $this->cleanText($data['nama']),

                'pt' => $data['pt'] ?? null,

                'departemen_id' => $departemen->id,

                'status' => $data['status'],
            ]);

            /*
        |--------------------------------------------------------------------------
        | UPDATE AKUN DAN BLOCKCHAIN
        |--------------------------------------------------------------------------
        */

            if ($employee->isDirty()) {

                $employee->save();

                $employee->user()->update([
                    'username' => $employee->nik,
                    'name' => $employee->nama,
                ]);

                app(BlockchainService::class)
                    ->recordKaryawanEvent(
                        'karyawan_diubah',
                        $employee->refresh()
                    );
            }

            /*
        |--------------------------------------------------------------------------
        | JIKA TIDAK MEMBUAT RENCANA
        |--------------------------------------------------------------------------
        */

            if (!$buatRencana) {
                return;
            }

            /*
        |--------------------------------------------------------------------------
        | CARI ATAU BUAT JABATAN TUJUAN
        |--------------------------------------------------------------------------
        */

            try {

                $jabatanTujuan = $this->findOrCreateJabatan(
                    $data['jabatan_tujuan'],
                    0,
                    $stats,
                    $data['jenis_assessment'] === 'kenaikan_jabatan'
                );
            } catch (ValidationException $e) {

                $messages = collect($e->errors())
                    ->flatten()
                    ->map(
                        fn($message) =>
                        preg_replace('/^Baris 0:\s*/u', '', $message)
                    )
                    ->all();

                throw ValidationException::withMessages([
                    'jabatan_tujuan' => $messages,
                ]);
            }

            /*
        |--------------------------------------------------------------------------
        | HUBUNGKAN JABATAN TUJUAN KE DEPARTEMEN
        |--------------------------------------------------------------------------
        */

            $departemen->jabatans()->syncWithoutDetaching([
                $jabatanTujuan->id,
            ]);

            /*
        |--------------------------------------------------------------------------
        | SIMPAN RENCANA ASSESSMENT
        |--------------------------------------------------------------------------
        */

            $service->register([
                'nik' => $employee->nik,

                'nama' => $employee->nama,

                'pt' => $employee->pt,

                'departemen_id' => $departemen->id,

                'jabatan_id' => $employee->jabatan_id,

                'jabatan_tujuan_id' => $jabatanTujuan->id,

                'jenis_assessment' => $data['jenis_assessment'],
            ], true);
        });

        return redirect()
            ->route('hrd.karyawan.show', $karyawan)
            ->with(
                'success',
                'Data karyawan berhasil diperbarui.'
            );
    }
}
