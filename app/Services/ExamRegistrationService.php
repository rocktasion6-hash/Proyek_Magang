<?php

namespace App\Services;

use App\Models\Assessment;
use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\User;
use App\Models\RiwayatJabatan;
use App\Models\RencanaAssessment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class ExamRegistrationService
{
    /*
    |--------------------------------------------------------------------------
    | VALIDASI DATA REGISTRASI
    |--------------------------------------------------------------------------
    */

    public static function rules(): array
    {
        return [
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

            'departemen_id' => [
                'required',
                'exists:departemens,id',
            ],

            'jabatan_id' => [
                'required',
                'exists:jabatans,id',
            ],

            'jenis_assessment' => [
                'required',
                'in:tanpa_assessment,pemindahan_jabatan,peningkatan_skill,kenaikan_jabatan',
            ],

            'jabatan_tujuan_id' => [
                'nullable',
                'required_unless:jenis_assessment,tanpa_assessment',
                'exists:jabatans,id',
                'different:jabatan_id',
            ],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | REGISTRASI KARYAWAN DAN RENCANA ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function register(
        array $d,
        bool $reuse = false
    ): Karyawan {

        $d = validator(
            $d,
            self::rules()
        )->validate();

        return DB::transaction(function () use ($d, $reuse) {

            /*
            |--------------------------------------------------------------------------
            | AMBIL DEPARTEMEN DAN JABATAN
            |--------------------------------------------------------------------------
            */

            $department = Departemen::findOrFail(
                $d['departemen_id']
            );

            $origin = Jabatan::findOrFail(
                $d['jabatan_id']
            );

            $target = !empty($d['jabatan_tujuan_id'])

                ? Jabatan::findOrFail(
                    $d['jabatan_tujuan_id']
                )

                : null;

            $kind = $d['jenis_assessment'];

            /*
            |--------------------------------------------------------------------------
            | VALIDASI JABATAN BERDASARKAN DEPARTEMEN
            |--------------------------------------------------------------------------
            */

            $ids = $department->jabatans()
                ->pluck('jabatans.id')
                ->map(fn($value) => (int) $value)
                ->all();

            if (
                !in_array(
                    (int) $origin->id,
                    $ids,
                    true
                )
            ) {

                $this->fail(
                    'Jabatan awal tidak terdaftar pada departemen yang dipilih.',
                    'jabatan_id'
                );
            }

            if (
                $target
                && !in_array(
                    (int) $target->id,
                    $ids,
                    true
                )
            ) {

                $this->fail(
                    'Jabatan tujuan tidak terdaftar pada departemen yang dipilih.',
                    'jabatan_tujuan_id'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI KETIGA JENIS UJIAN
            |--------------------------------------------------------------------------
            */

            $this->validateAssessmentType(
                $kind,
                $origin,
                $target
            );

            /*
            |--------------------------------------------------------------------------
            | PERIKSA KARYAWAN BERDASARKAN ID CARD
            |--------------------------------------------------------------------------
            */

            $employee = Karyawan::where(
                'nik',
                $d['nik']
            )
                ->lockForUpdate()
                ->first();

            /*
            |--------------------------------------------------------------------------
            | KARYAWAN SUDAH TERDAFTAR
            |--------------------------------------------------------------------------
            */

            if ($employee) {

                if (!$reuse) {

                    $this->fail(
                        'ID Card sudah terdaftar. '
                            . 'Gunakan menu Tambah Rencana atau Import Excel.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDASI IDENTITAS KARYAWAN LAMA
                |--------------------------------------------------------------------------
                */

                if (
                    $this->normalize($employee->nama)
                    !== $this->normalize($d['nama'])

                    || (int) $employee->departemen_id
                    !== (int) $department->id

                    || (int) $employee->jabatan_id
                    !== (int) $origin->id

                    || $employee->status !== 'aktif'
                ) {

                    $this->fail(
                        'Data karyawan lama berbeda atau nonaktif. '
                            . 'Periksa nama, departemen, dan jabatan awal '
                            . 'pada master karyawan.'
                    );
                }

                /*
                 * Akun lama tetap dipertahankan.
                 *
                 * Username tidak diubah.
                 * Password tidak direset.
                 * PT lama tidak ditimpa.
                 * Jabatan awal tidak diubah.
                 */
            } else {

                /*
                |--------------------------------------------------------------------------
                | CEGAH DUPLIKASI USERNAME
                |--------------------------------------------------------------------------
                */

                if (
                    User::where(
                        'username',
                        $d['nik']
                    )->exists()
                ) {

                    $this->fail(
                        'ID Card sudah digunakan oleh akun lain.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | BUAT AKUN KARYAWAN OTOMATIS
                |--------------------------------------------------------------------------
                |
                | Username = ID Card
                | Password awal = 000000
                | Email tidak diperlukan
                | Wajib mengganti password awal
                |
                */

                $user = User::create([
                    'username' => $d['nik'],

                    'name' => $d['nama'],

                    'email' => null,

                    'password' => Hash::make('000000'),

                    'role' => 'karyawan',

                    'must_change_password' => false,
                ]);

                /*
                |--------------------------------------------------------------------------
                | TENTUKAN LEVEL KARYAWAN
                |--------------------------------------------------------------------------
                */

                $level = null;

                if (
                    !$origin->isCrew()
                    && $origin->tipe_jabatan === 'operasional'
                ) {

                    $level = (string) $origin->level_jabatan;
                }

                /*
                |--------------------------------------------------------------------------
                | PT BERSIFAT OPSIONAL
                |--------------------------------------------------------------------------
                */

                $pt = trim(
                    (string) ($d['pt'] ?? '')
                );

                /*
                |--------------------------------------------------------------------------
                | SIMPAN DATA KARYAWAN
                |--------------------------------------------------------------------------
                */

                $employee = Karyawan::create([
                    'user_id' => $user->id,

                    'nik' => $d['nik'],

                    'nama' => $d['nama'],

                    'pt' => $pt === ''
                        ? null
                        : $pt,

                    'departemen_id' => $department->id,

                    'jabatan_id' => $origin->id,

                    'level' => $level,

                    'tanggal_masuk' => null,

                    'status' => 'aktif',
                ]);

                /*
                |--------------------------------------------------------------------------
                | CATAT RIWAYAT JABATAN AWAL
                |--------------------------------------------------------------------------
                |
                | Tanggal yang digunakan adalah tanggal
                | pencatatan sistem, bukan tanggal mulai
                | jabatan aktual karyawan.
                |
                */

                RiwayatJabatan::create([
                    'karyawan_id' => $employee->id,

                    'jabatan_id' => $origin->id,

                    'jenis_perubahan' => 'awal',

                    'tanggal_mulai' => now()->toDateString(),

                    'tanggal_selesai' => null,

                    'keterangan' =>
                    'Pencatatan jabatan saat registrasi ujian. '
                        . 'Tanggal mulai jabatan aktual tidak dicatat.',
                ]);

                /*
                |--------------------------------------------------------------------------
                | PENCATATAN BLOCKCHAIN
                |--------------------------------------------------------------------------
                */

                app(BlockchainService::class)
                    ->recordKaryawanEvent(
                        'karyawan_dibuat',
                        $employee->refresh()
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | REGISTRASI TANPA ASSESSMENT
            |--------------------------------------------------------------------------
            |
            | Tetap tersedia untuk penambahan karyawan
            | secara manual tanpa mengikuti ujian.
            |
            */

            if ($kind === 'tanpa_assessment') {

                return $employee;
            }

            /*
            |--------------------------------------------------------------------------
            | SIMPAN RENCANA ASSESSMENT
            |--------------------------------------------------------------------------
            */

            $key = [
                'karyawan_id' => $employee->id,

                'jenis_assessment' => $kind,

                'departemen_tujuan_id' => $department->id,

                'jabatan_asal_id' => $origin->id,

                'jabatan_tujuan_id' => $target->id,
            ];

            /*
            |--------------------------------------------------------------------------
            | CEGAH DUPLIKASI RENCANA ASSESSMENT
            |--------------------------------------------------------------------------
            */

            $existingPlan = RencanaAssessment::where($key)
                ->whereNull('dibatalkan_at')
                ->first();

            if (!$existingPlan) {

                RencanaAssessment::create($key);
            }

            /*
            |--------------------------------------------------------------------------
            | CARI ASSESSMENT YANG TERSEDIA
            |--------------------------------------------------------------------------
            |
            | Mekanisme penugasan lama dipertahankan
            | untuk sementara.
            |
            | Pencocokan berdasarkan jenis ujian akan
            | disempurnakan pada tahap Database dan
            | ExamAssignmentService.
            |
            */

            /*
|--------------------------------------------------------------------------
| CARI ASSESSMENT YANG SESUAI
|--------------------------------------------------------------------------
|
| Assessment harus memiliki:
|
| 1. Departemen yang sama.
| 2. Jabatan tujuan yang sama.
| 3. Jenis ujian yang sama.
| 4. Status aktif.
| 5. Belum melewati batas waktu.
|
*/

            $matches = Assessment::untukTujuan(

                (int) $department->id,

                (int) $target->id,

                $kind

            )

                ->where(
                    'status',
                    'aktif'
                )

                ->where(
                    'tanggal_selesai',
                    '>=',
                    now()
                )

                ->whereDoesntHave(

                    'peserta',

                    fn($query) => $query->where(
                        'status',
                        '!=',
                        'ditugaskan'
                    )

                )

                ->limit(2)

                ->get();

            /*
            |--------------------------------------------------------------------------
            | PENUGASAN ASSESSMENT OTOMATIS
            |--------------------------------------------------------------------------
            */

            if ($matches->count() === 1) {

                app(ExamAssignmentService::class)
                    ->assign(
                        $matches->first()
                    );
            }

            /*
            |--------------------------------------------------------------------------
            | KEMBALIKAN DATA KARYAWAN
            |--------------------------------------------------------------------------
            */

            return $employee;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI JENIS ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function validateAssessmentType(
        string $kind,
        Jabatan $origin,
        ?Jabatan $target
    ): void {

        /*
        |--------------------------------------------------------------------------
        | TANPA ASSESSMENT
        |--------------------------------------------------------------------------
        */

        if ($kind === 'tanpa_assessment') {

            if ($target !== null) {

                $this->fail(
                    'Jabatan tujuan harus dikosongkan '
                        . 'untuk registrasi tanpa assessment.',
                    'jabatan_tujuan_id'
                );
            }

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | JABATAN TUJUAN WAJIB DIISI
        |--------------------------------------------------------------------------
        */

        if (!$target) {

            $this->fail(
                'Jabatan tujuan wajib dipilih.',
                'jabatan_tujuan_id'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | JABATAN AWAL DAN TUJUAN TIDAK BOLEH SAMA
        |--------------------------------------------------------------------------
        */

        if (
            (int) $origin->id
            === (int) $target->id
        ) {

            $this->fail(
                'Jabatan awal dan jabatan tujuan tidak boleh sama.',
                'jabatan_tujuan_id'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | PEMINDAHAN JABATAN
        |--------------------------------------------------------------------------
        */

        if ($kind === 'pemindahan_jabatan') {

            if (
                !$this->isValidTransfer(
                    $origin,
                    $target
                )
            ) {

                $this->fail(
                    'Pemindahan Jabatan hanya diperbolehkan '
                        . 'dari Crew menuju jabatan operasional Level 1, '
                        . 'atau perpindahan antarjenis jabatan operasional '
                        . 'dengan level yang sama atau turun langsung '
                        . 'ke Level 1.',

                    'jabatan_tujuan_id'
                );
            }

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | PENINGKATAN SKILL
        |--------------------------------------------------------------------------
        */

        if ($kind === 'peningkatan_skill') {

            if (
                !$this->isValidSkillUpgrade(
                    $origin,
                    $target
                )
            ) {

                $this->fail(
                    'Peningkatan Skill harus pada jabatan '
                        . 'operasional yang sama dan naik tepat '
                        . 'satu level, maksimal Level 5.',

                    'jabatan_tujuan_id'
                );
            }

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | KENAIKAN JABATAN
        |--------------------------------------------------------------------------
        */

        if ($kind === 'kenaikan_jabatan') {

            if (
                !$this->isValidPromotion(
                    $origin,
                    $target
                )
            ) {

                $this->fail(
                    'Kenaikan Jabatan harus mengikuti '
                        . 'urutan jabatan struktural yang berlaku.',

                    'jabatan_tujuan_id'
                );
            }

            return;
        }

        /*
        |--------------------------------------------------------------------------
        | JENIS ASSESSMENT TIDAK VALID
        |--------------------------------------------------------------------------
        */

        $this->fail(
            'Jenis assessment tidak valid.',
            'jenis_assessment'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI PEMINDAHAN JABATAN
    |--------------------------------------------------------------------------
    |
    | ATURAN FINAL:
    |
    | 1. Crew menuju jabatan operasional Level 1.
    |
    | 2. Perpindahan antarjenis jabatan operasional
    |    dengan level yang sama.
    |
    | 3. Perpindahan antarjenis jabatan operasional
    |    dengan turun langsung ke Level 1.
    |
    | Tidak diperbolehkan berpindah sekaligus naik
    | level atau turun ke level selain Level 1.
    |
    */

    private function isValidTransfer(
        Jabatan $origin,
        Jabatan $target
    ): bool {

        /*
        |--------------------------------------------------------------------------
        | TUJUAN HARUS OPERASIONAL LEVEL 1 - 5
        |--------------------------------------------------------------------------
        */

        if (!$this->isOperationalPosition($target)) {

            return false;
        }

        $targetLevel = (int) $target->level_jabatan;

        /*
        |--------------------------------------------------------------------------
        | JALUR 1: CREW MENUJU OPERASIONAL LEVEL 1
        |--------------------------------------------------------------------------
        */

        if ($origin->isCrew()) {

            return $targetLevel === 1;
        }

        /*
        |--------------------------------------------------------------------------
        | JABATAN AWAL HARUS OPERASIONAL
        |--------------------------------------------------------------------------
        */

        if (!$this->isOperationalPosition($origin)) {

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL NAMA DASAR JABATAN
        |--------------------------------------------------------------------------
        */

        $originName = $this->normalize(
            $origin->namaDasar()
        );

        $targetName = $this->normalize(
            $target->namaDasar()
        );

        /*
        |--------------------------------------------------------------------------
        | NAMA DASAR JABATAN HARUS BERBEDA
        |--------------------------------------------------------------------------
        |
        | Loader menuju Excavator = diperbolehkan.
        |
        | Loader menuju Loader = bukan pemindahan.
        |
        */

        if ($originName === $targetName) {

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL LEVEL JABATAN AWAL
        |--------------------------------------------------------------------------
        */

        $originLevel = (int) $origin->level_jabatan;

        /*
        |--------------------------------------------------------------------------
        | JALUR 2: PEMINDAHAN DENGAN LEVEL YANG SAMA
        |--------------------------------------------------------------------------
        |
        | Loader Level 2 menuju Excavator Level 2.
        |
        | Loader Level 5 menuju Excavator Level 5.
        |
        */

        $sameLevel = $originLevel === $targetLevel;

        /*
        |--------------------------------------------------------------------------
        | JALUR 3: TURUN LANGSUNG KE LEVEL 1
        |--------------------------------------------------------------------------
        |
        | Loader Level 5 menuju Excavator Level 1.
        |
        | Loader Level 3 menuju Excavator Level 1.
        |
        */

        $resetToLevelOne = $targetLevel === 1;

        /*
        |--------------------------------------------------------------------------
        | HASIL VALIDASI PEMINDAHAN JABATAN
        |--------------------------------------------------------------------------
        */

        return $sameLevel || $resetToLevelOne;
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI PENINGKATAN SKILL
    |--------------------------------------------------------------------------
    |
    | 1. Jabatan awal dan tujuan harus operasional.
    |
    | 2. Nama dasar jabatan harus sama.
    |
    | 3. Naik tepat satu level.
    |
    | 4. Maksimal Level 5.
    |
    */

    private function isValidSkillUpgrade(
        Jabatan $origin,
        Jabatan $target
    ): bool {

        /*
        |--------------------------------------------------------------------------
        | VALIDASI JABATAN OPERASIONAL
        |--------------------------------------------------------------------------
        */

        if (
            !$this->isOperationalPosition($origin)

            || !$this->isOperationalPosition($target)
        ) {

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | NAMA DASAR JABATAN HARUS SAMA
        |--------------------------------------------------------------------------
        */

        $originName = $this->normalize(
            $origin->namaDasar()
        );

        $targetName = $this->normalize(
            $target->namaDasar()
        );

        if ($originName !== $targetName) {

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL LEVEL JABATAN
        |--------------------------------------------------------------------------
        */

        $originLevel = (int) $origin->level_jabatan;

        $targetLevel = (int) $target->level_jabatan;

        /*
        |--------------------------------------------------------------------------
        | LEVEL MAKSIMAL
        |--------------------------------------------------------------------------
        */

        if ($originLevel >= 5) {

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | HARUS NAIK TEPAT SATU LEVEL
        |--------------------------------------------------------------------------
        */

        return $targetLevel === $originLevel + 1;
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI KENAIKAN JABATAN
    |--------------------------------------------------------------------------
    |
    | 1. Operasional menuju struktural urutan 1.
    |
    | 2. Struktural menuju urutan berikutnya.
    |
    | 3. Maksimal urutan struktural 6.
    |
    | 4. Crew tidak dapat langsung menuju struktural.
    |
    */

    private function isValidPromotion(
        Jabatan $origin,
        Jabatan $target
    ): bool {

        /*
        |--------------------------------------------------------------------------
        | TUJUAN HARUS JABATAN STRUKTURAL
        |--------------------------------------------------------------------------
        */

        if ($target->tipe_jabatan !== 'struktural') {

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI URUTAN STRUKTURAL TUJUAN
        |--------------------------------------------------------------------------
        */

        $targetOrder = (int) $target->urutan_struktural;

        if (
            $targetOrder < 1
            || $targetOrder > 6
        ) {

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | CREW TIDAK DAPAT LANGSUNG MENUJU STRUKTURAL
        |--------------------------------------------------------------------------
        */

        if ($origin->isCrew()) {

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | OPERASIONAL MENUJU STRUKTURAL PERTAMA
        |--------------------------------------------------------------------------
        */

        if ($origin->tipe_jabatan === 'operasional') {

            return $targetOrder === 1;
        }

        /*
        |--------------------------------------------------------------------------
        | JABATAN AWAL HARUS STRUKTURAL
        |--------------------------------------------------------------------------
        */

        if ($origin->tipe_jabatan !== 'struktural') {

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL URUTAN STRUKTURAL AWAL
        |--------------------------------------------------------------------------
        */

        $originOrder = (int) $origin->urutan_struktural;

        if (
            $originOrder < 1
            || $originOrder >= 6
        ) {

            return false;
        }

        /*
        |--------------------------------------------------------------------------
        | NAIK TEPAT SATU URUTAN STRUKTURAL
        |--------------------------------------------------------------------------
        */

        return $targetOrder === $originOrder + 1;
    }

    /*
    |--------------------------------------------------------------------------
    | PERIKSA JABATAN OPERASIONAL LEVEL 1 - 5
    |--------------------------------------------------------------------------
    */

    private function isOperationalPosition(
        Jabatan $jabatan
    ): bool {

        return

            !$jabatan->isCrew()

            && $jabatan->tipe_jabatan === 'operasional'

            && (int) $jabatan->level_jabatan >= 1

            && (int) $jabatan->level_jabatan <= 5;
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALISASI TEKS
    |--------------------------------------------------------------------------
    |
    | Mengabaikan perbedaan huruf besar, huruf kecil,
    | serta penggunaan spasi yang berlebihan.
    |
    */

    private function normalize($value): string
    {
        return mb_strtolower(
            trim(
                preg_replace(
                    '/\s+/u',
                    ' ',
                    (string) $value
                ) ?? ''
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | PESAN ERROR VALIDASI
    |--------------------------------------------------------------------------
    */

    private function fail(
        string $message,
        string $field = 'nik'
    ): never {

        throw ValidationException::withMessages([
            $field => $message,
        ]);
    }
}
