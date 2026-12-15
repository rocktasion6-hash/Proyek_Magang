<?php

namespace App\Http\Controllers\Hrd;

use App\Http\Controllers\Controller;
use App\Models\Assessment;
use App\Models\AssessmentKonfigurasiSoal;
use App\Models\AssessmentPeserta;
use App\Models\AssessmentSoal;
use App\Models\Departemen;
use App\Models\Jabatan;
use App\Models\Karyawan;
use App\Models\RencanaAssessment;
use App\Models\Soal;
use App\Models\SoalUpload;
use App\Services\BlockchainService;
use App\Services\ExamAssignmentService;
use App\Services\ExamRegistrationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AssessmentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | KONSTANTA PROSEDUR DAN TIPE SOAL
    |--------------------------------------------------------------------------
    */

    private const TIPE_PROSEDURS = [
        'pengoperasian_jabatan' => 'Prosedur Pengoperasian Jabatan',
        'keselamatan_kerja' => 'Prosedur Pengoperasian Keselamatan',
        'peraturan_perusahaan' => 'Peraturan Perusahaan',
    ];

    private const TIPE_PROSEDUR_LEVEL_SATU = [
        'keselamatan_kerja',
        'peraturan_perusahaan',
    ];

    private const TIPE_SOALS = [
        'pilihan_ganda' => 'Pilihan Ganda / Pilihan Tunggal',
        'multi_jawaban' => 'Multi Jawaban',
        'benar_salah' => 'Benar / Salah',
    ];

    /*
    |--------------------------------------------------------------------------
    | DAFTAR ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function index(Request $request): View
    {
        $validated = $request->validate([

            'kategori' => [
                'sometimes',
                Rule::in([
                    'semua',
                    'pemindahan_jabatan',
                    'peningkatan_skill',
                    'kenaikan_jabatan',
                ]),
            ],

            'assessment_id' => [
                'nullable',
                'integer',
                'exists:assessments,id',
            ],

            'search' => [
                'nullable',
                'string',
                'max:255',
            ],

            'departemen_id' => [
                'nullable',
                'integer',
                'exists:departemens,id',
            ],

            'jabatan_id' => [
                'nullable',
                'integer',
                'exists:jabatans,id',
            ],

            'status' => [
                'nullable',
                Rule::in([
                    'aktif',
                    'draft',
                    'selesai',
                    'dibatalkan',
                ]),
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | PARAMETER FILTER
        |--------------------------------------------------------------------------
        */

        $kategori = $validated['kategori'] ?? 'semua';

        $assessmentTerpilih =
            $validated['assessment_id'] ?? null;

        $search = trim(
            $validated['search'] ?? ''
        );

        $departemenTerpilih =
            $validated['departemen_id'] ?? null;

        $jabatanTerpilih =
            $validated['jabatan_id'] ?? null;

        $statusTerpilih =
            $validated['status'] ?? null;

        $filterAktif =
            $search !== '' ||
            $assessmentTerpilih !== null ||
            $departemenTerpilih !== null ||
            $jabatanTerpilih !== null ||
            $statusTerpilih !== null;

        /*
        |--------------------------------------------------------------------------
        | DATA PILIHAN DEPARTEMEN
        |--------------------------------------------------------------------------
        */

        $departemens = Departemen::query()
            ->orderBy('nama_departemen')
            ->get([
                'id',
                'nama_departemen',
            ]);

        /*
        |--------------------------------------------------------------------------
        | DATA PILIHAN JABATAN
        |--------------------------------------------------------------------------
        */

        $jabatans = Jabatan::query()
            ->orderBy('nama_jabatan')
            ->get([
                'id',
                'nama_jabatan',
            ]);

        /*
        |--------------------------------------------------------------------------
        | DATA PILIHAN ASSESSMENT
        |--------------------------------------------------------------------------
        */

        $pilihanQuery = Assessment::query();

        $this->filterKategoriAssessment(
            $pilihanQuery,
            $kategori
        );

        $pilihanAssessments = $pilihanQuery
            ->orderBy('nama_assessment')
            ->orderBy('id')
            ->get([
                'id',
                'nama_assessment',
            ]);

        /*
        |--------------------------------------------------------------------------
        | QUERY UTAMA ASSESSMENT
        |--------------------------------------------------------------------------
        */

        $query = Assessment::query()
            ->with([
                'jabatan',
                'departemen',
                'soalUpload',
            ])
            ->withCount('peserta');

        /*
        |--------------------------------------------------------------------------
        | FILTER KATEGORI
        |--------------------------------------------------------------------------
        */

        $this->filterKategoriAssessment(
            $query,
            $kategori
        );

        /*
        |--------------------------------------------------------------------------
        | FILTER ASSESSMENT
        |--------------------------------------------------------------------------
        */

        $query->when(
            $assessmentTerpilih,
            fn (Builder $q) =>
                $q->whereKey($assessmentTerpilih)
        );

        /*
        |--------------------------------------------------------------------------
        | FILTER PENCARIAN
        |--------------------------------------------------------------------------
        */

        if ($search !== '') {

            $keyword = '%' . $search . '%';

            $query->where(
                function (Builder $q) use ($keyword) {

                    $q->where(
                        'nama_assessment',
                        'like',
                        $keyword
                    )

                    ->orWhereHas(
                        'soalUpload',
                        fn (Builder $q) =>
                            $q->where(
                                'nama_file',
                                'like',
                                $keyword
                            )
                    )

                    ->orWhereHas(
                        'jabatan',
                        fn (Builder $q) =>
                            $q->where(
                                'nama_jabatan',
                                'like',
                                $keyword
                            )
                    );

                }
            );

        }

        /*
        |--------------------------------------------------------------------------
        | FILTER DEPARTEMEN
        |--------------------------------------------------------------------------
        */

        $query->when(
            $departemenTerpilih,
            fn (Builder $q) =>
                $q->where(
                    'departemen_id',
                    $departemenTerpilih
                )
        );

        /*
        |--------------------------------------------------------------------------
        | FILTER JABATAN
        |--------------------------------------------------------------------------
        */

        $query->when(
            $jabatanTerpilih,
            fn (Builder $q) =>
                $q->where(
                    'jabatan_id',
                    $jabatanTerpilih
                )
        );

        /*
        |--------------------------------------------------------------------------
        | FILTER STATUS
        |--------------------------------------------------------------------------
        */

        $query->when(
            $statusTerpilih,
            fn (Builder $q) =>
                $q->where(
                    'status',
                    $statusTerpilih
                )
        );

        /*
        |--------------------------------------------------------------------------
        | PENGURUTAN DAN PAGINATION
        |--------------------------------------------------------------------------
        */

        $assessments = $query
            ->latest()
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE VIEW
        |--------------------------------------------------------------------------
        */

        return view(
            'hrd.assessment.index',
            compact(
                'assessments',
                'kategori',
                'pilihanAssessments',
                'assessmentTerpilih',
                'departemens',
                'jabatans',
                'search',
                'departemenTerpilih',
                'jabatanTerpilih',
                'statusTerpilih',
                'filterAktif'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FILTER KATEGORI ASSESSMENT
    |--------------------------------------------------------------------------
    */

    private function filterKategoriAssessment(
        Builder $query,
        string $kategori
    ): void {

        if ($kategori === 'semua') {
            return;
        }

        $query->where(
            'jenis_assessment',
            $kategori
        );
    }

    /*
    |--------------------------------------------------------------------------
    | FORM EDIT ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function edit(
        Assessment $assessment
    ): View|RedirectResponse {

        if ($this->hasStartedParticipants($assessment)) {

            return redirect()
                ->route('hrd.assessment.index')
                ->with(
                    'error',
                    'Assessment tidak dapat diubah karena '
                    . 'sudah mulai dikerjakan atau memiliki hasil.'
                );
        }

        return view(
            'hrd.assessment.edit',
            compact('assessment')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function update(
        Request $request,
        Assessment $assessment
    ): RedirectResponse {

        $validated = $request->validate([
            'nama_assessment' => [
                'required',
                'string',
                'max:255',
            ],

            'standar_nilai' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
                'decimal:0,2',
            ],

            'durasi' => [
                'required',
                'integer',
                'min:1',
            ],

            'tanggal_mulai' => [
                'required',
                'date',
            ],

            'tanggal_selesai' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai',
            ],
        ]);

        DB::transaction(function () use (
            $assessment,
            $validated
        ): void {

            $lockedAssessment = Assessment::query()
                ->whereKey($assessment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $this->hasStartedParticipants(
                    $lockedAssessment
                )
            ) {

                throw ValidationException::withMessages([
                    'assessment' =>
                        'Assessment tidak dapat diubah karena '
                        . 'sudah mulai dikerjakan atau memiliki hasil.',
                ]);
            }

            $lockedAssessment->update($validated);

            app(BlockchainService::class)
                ->recordAssessmentEvent(
                    'assessment_diubah',
                    $lockedAssessment->refresh()
                );
        });

        return redirect()
            ->route('hrd.assessment.index')
            ->with(
                'success',
                'Assessment berhasil diperbarui.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | AKTIFKAN ATAU NONAKTIFKAN ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function toggleStatus(
        Assessment $assessment
    ): RedirectResponse {

        $toggleError = null;
        $status = null;
        $jumlahPeserta = 0;

        DB::transaction(function () use (
            $assessment,
            &$toggleError,
            &$status,
            &$jumlahPeserta
        ): void {

            $lockedAssessment = Assessment::query()
                ->whereKey($assessment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                !in_array(
                    $lockedAssessment->status,
                    ['aktif', 'draft'],
                    true
                )
            ) {

                $toggleError =
                    'Status assessment ini tidak dapat diubah.';

                return;
            }

            $statusBaru =
                $lockedAssessment->status === 'aktif'
                    ? 'draft'
                    : 'aktif';

            $lockedAssessment->update([
                'status' => $statusBaru,
            ]);

            app(BlockchainService::class)
                ->recordAssessmentEvent(
                    'assessment_status_diubah',
                    $lockedAssessment->refresh()
                );

            if ($statusBaru === 'aktif') {

                if (
                    !$this->hasStartedParticipants(
                        $lockedAssessment
                    )
                ) {

                    $jumlahPeserta = app(
                        ExamAssignmentService::class
                    )->assign(
                        $lockedAssessment
                    );
                }
            }

            $status = $lockedAssessment->status;
        });

        if ($toggleError !== null) {

            return back()->with(
                'error',
                $toggleError
            );
        }

        if ($status === 'aktif') {

            return back()->with(
                'success',
                'Assessment berhasil diaktifkan. '
                . $jumlahPeserta
                . ' peserta baru berhasil ditugaskan.'
            );
        }

        return back()->with(
            'success',
            'Assessment berhasil dinonaktifkan.'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HAPUS ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function destroy(
        Assessment $assessment
    ): RedirectResponse {

        $destroyError = null;

        DB::transaction(function () use (
            $assessment,
            &$destroyError
        ): void {

            $lockedAssessment = Assessment::query()
                ->whereKey($assessment->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $this->hasStartedParticipants(
                    $lockedAssessment
                )
            ) {

                $destroyError =
                    'Assessment tidak dapat dihapus karena '
                    . 'sudah mulai dikerjakan atau memiliki hasil.';

                return;
            }

            $blockchain = app(
                BlockchainService::class
            );

            $participants = $lockedAssessment
                ->peserta()
                ->lockForUpdate()
                ->get();

            /*
             * Kembalikan rencana assessment ke status
             * menunggu sebelum assessment dihapus.
             */

            RencanaAssessment::whereIn(
                'assessment_peserta_id',
                $participants->modelKeys()
            )->update([
                'assessment_peserta_id' => null,
            ]);

            foreach ($participants as $participant) {

                $blockchain
                    ->recordAssessmentParticipantEvent(
                        'assessment_peserta_dihapus',
                        $participant,
                        true
                    );
            }

            $blockchain->recordAssessmentEvent(
                'assessment_dihapus',
                $lockedAssessment,
                true
            );

            $lockedAssessment->delete();
        });

        if ($destroyError !== null) {

            return back()->with(
                'error',
                $destroyError
            );
        }

        return redirect()
            ->route('hrd.assessment.index')
            ->with(
                'success',
                'Assessment berhasil dihapus.'
            );
    }

    /*
    |--------------------------------------------------------------------------
    | PERIKSA RIWAYAT PENGERJAAN ASSESSMENT
    |--------------------------------------------------------------------------
    */

    private function hasStartedParticipants(
        Assessment $assessment
    ): bool {

        return $assessment->peserta()

            ->where(function (Builder $query): void {

                $query
                    ->where(
                        'status',
                        '!=',
                        'ditugaskan'
                    )
                    ->orWhereHas('jawabans')
                    ->orWhereHas('hasilAssessment');
            })

            ->exists();
    }

    /*
    |--------------------------------------------------------------------------
    | FORM BUAT ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function create(
        ?Assessment $sumber = null
    ): View {

        /*
        |--------------------------------------------------------------------------
        | MASTER DEPARTEMEN
        |--------------------------------------------------------------------------
        */

        $departemens = Departemen::with('jabatans')
            ->orderBy('nama_departemen')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | MASTER JABATAN
        |--------------------------------------------------------------------------
        */

        $jabatans = Jabatan::query()

            ->where(function (Builder $query): void {

                $query->where(
                    function (Builder $query): void {

                        $query
                            ->where(
                                'tipe_jabatan',
                                'operasional'
                            )

                            ->whereRaw(
                                'LOWER(TRIM(nama_jabatan)) != ?',
                                ['crew']
                            )

                            ->whereBetween(
                                'level_jabatan',
                                [1, 5]
                            );
                    }
                )

                ->orWhere(
                    function (Builder $query): void {

                        $query
                            ->where(
                                'tipe_jabatan',
                                'struktural'
                            )

                            ->whereBetween(
                                'urutan_struktural',
                                [1, 6]
                            );
                    }
                );
            })

            ->orderBy('tipe_jabatan')

            ->orderByRaw(
                'LOWER(TRIM(nama_jabatan))'
            )

            ->orderBy('level_jabatan')

            ->get();

        /*
        |--------------------------------------------------------------------------
        | KARYAWAN DAN RENCANA ASSESSMENT
        |--------------------------------------------------------------------------
        */

        $karyawans = Karyawan::with([

            'jabatan',

            'departemen',

            'rencanaAssessments' =>
                fn ($query) => $query->siap(),

        ])
            ->where('status', 'aktif')
            ->orderBy('nama')
            ->get();

        /*
        |--------------------------------------------------------------------------
        | DATA BANK SOAL
        |--------------------------------------------------------------------------
        */

        $soalUploads = SoalUpload::query()

            ->with([
                'jabatan',
                'departemen',
            ])

            ->whereNotNull('departemen_id')

            ->whereIn(
                'jabatan_id',
                $jabatans->modelKeys()
            )

            ->latest()

            ->get();

        /*
        |--------------------------------------------------------------------------
        | DATA JABATAN UNTUK FILTER BANK SOAL
        |--------------------------------------------------------------------------
        */

        $jabatanBankSoals = $jabatans
            ->map(fn (Jabatan $jabatan): array => [

                'id' => (int) $jabatan->id,

                'nama' => $jabatan->nama_jabatan,

                'level' =>
                    $jabatan->tipe_jabatan === 'struktural'
                        ? 1
                        : (int) $jabatan->level_jabatan,

                'nama_dasar' =>
                    $jabatan->namaDasar(),

                'jenis' =>
                    $jabatan->tipe_jabatan,

                'urutan_struktural' =>
                    (int) $jabatan->urutan_struktural,

            ])
            ->values();

        /*
        |--------------------------------------------------------------------------
        | HITUNG KETERSEDIAAN SOAL
        |--------------------------------------------------------------------------
        */

        $jumlahSoalTersedia = Soal::query()

            ->selectRaw(
                'upload_id, nama_prosedur, '
                . 'tipe_soal, COUNT(*) AS jumlah'
            )

            ->whereIn(
                'upload_id',
                $soalUploads->modelKeys()
            )

            ->where('status', true)

            ->groupBy(
                'upload_id',
                'nama_prosedur',
                'tipe_soal'
            )

            ->get();

        $jumlahPerBank = [];

        foreach ($jumlahSoalTersedia as $baris) {

            $tipeProsedur =
                Soal::tipeProsedurDariNama(
                    $baris->nama_prosedur
                );

            if (
                !isset(
                    self::TIPE_SOALS[
                        $baris->tipe_soal
                    ]
                )
            ) {
                continue;
            }

            $jumlahPerBank
                [$baris->upload_id]
                [$tipeProsedur]
                [$baris->tipe_soal] =

                (
                    $jumlahPerBank
                        [$baris->upload_id]
                        [$tipeProsedur]
                        [$baris->tipe_soal] ?? 0
                )

                + (int) $baris->jumlah;
        }

        /*
        |--------------------------------------------------------------------------
        | FORMAT DATA BANK SOAL
        |--------------------------------------------------------------------------
        */

        $bankSoals = $soalUploads->map(
            function (
                SoalUpload $soalUpload
            ) use (
                $jumlahPerBank
            ): array {

                $jumlahTersedia = [];

                foreach (
                    self::TIPE_PROSEDURS
                    as $tipeProsedur => $labelProsedur
                ) {

                    foreach (
                        self::TIPE_SOALS
                        as $tipeSoal => $labelSoal
                    ) {

                        $jumlahTersedia
                            [$tipeProsedur]
                            [$tipeSoal] =

                            $jumlahPerBank
                                [$soalUpload->id]
                                [$tipeProsedur]
                                [$tipeSoal] ?? 0;
                    }
                }

                return [

                    'id' =>
                        $soalUpload->id,

                    'jabatan_id' =>
                        $soalUpload->jabatan_id,

                    'departemen_id' =>
                        $soalUpload->departemen_id,

                    'nama_dasar' =>
                        $soalUpload->jabatan?->namaDasar(),

                    'nama_file' =>
                        $soalUpload->nama_file_tampilan,

                    'nama_jabatan' =>
                        $soalUpload->jabatan?->nama_jabatan
                        ?? 'Jabatan tidak tersedia',

                    'level_jabatan' =>
                        (int) $soalUpload
                            ->jabatan?->level_jabatan,

                    'jumlah_soal' =>
                        array_sum(
                            array_map(
                                'array_sum',
                                $jumlahTersedia
                            )
                        ),

                    'jumlah_tersedia' =>
                        $jumlahTersedia,

                ];
            }
        );

        $tipeProsedurs = self::TIPE_PROSEDURS;

        $tipeSoals = self::TIPE_SOALS;

        $jenisAssessments =
            Assessment::jenisAssessmentOptions();

        /*
        |--------------------------------------------------------------------------
        | DUPLIKASI ASSESSMENT
        |--------------------------------------------------------------------------
        */

        $bankAwal = [];

        $konfigurasiAwal = [];

        if ($sumber?->exists) {

            $sumber->load(
                'konfigurasiSoals',
                'jabatan',
                'soalUpload.jabatan'
            );

            $soalSumber = $sumber->soals()

                ->with('jabatan')

                ->orderByPivot('nomor_soal')

                ->get();

            $konfigurasiAwal = $sumber
                ->konfigurasiSoals

                ->sortBy('id')

                ->values()

                ->toArray();

            $hitung = [];

            $bankPerLevel = [];

            foreach ($soalSumber as $soal) {

                $level =
                    $sumber->jabatan?->tipe_jabatan
                        === 'struktural'

                    ? 1

                    : (int) $soal->jabatan?->level_jabatan;

                if ($level < 1 || $level > 5) {
                    continue;
                }

                if ($soal->upload_id) {

                    $bankPerLevel
                        [$level]
                        [$soal->upload_id] = true;
                }

                $prosedur =
                    Soal::tipeProsedurDariNama(
                        $soal->nama_prosedur
                    );

                $tipe =
                    $soal->tipe_soal === 'pilihan_tunggal'
                        ? 'pilihan_ganda'
                        : $soal->tipe_soal;

                $key = "$level|$prosedur|$tipe";

                $hitung[$key] ??= [

                    'level_soal' => $level,

                    'tipe_prosedur' => $prosedur,

                    'tipe_soal' => $tipe,

                    'jumlah_soal' => 0,

                ];

                $hitung[$key]['jumlah_soal']++;
            }

            if ($sumber->soalUpload) {

                $level =
                    $sumber->jabatan?->tipe_jabatan
                        === 'struktural'

                    ? 1

                    : (int) $sumber
                        ->soalUpload
                        ->jabatan?->level_jabatan;

                $bankPerLevel
                    [$level]
                    [$sumber->soal_upload_id] = true;
            }

            foreach (
                $bankPerLevel as $level => $ids
            ) {

                if (count($ids) === 1) {

                    $bankAwal[$level] =
                        array_key_first($ids);
                }
            }

            $konfigurasiAwal =
                $konfigurasiAwal
                    ?: array_values($hitung);
        }

        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE BLADE
        |--------------------------------------------------------------------------
        */

        return view(
            'hrd.assessment.create',

            compact(
                'sumber',
                'bankAwal',
                'konfigurasiAwal',
                'departemens',
                'jabatans',
                'karyawans',
                'bankSoals',
                'jabatanBankSoals',
                'tipeSoals',
                'tipeProsedurs',
                'jenisAssessments'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN ASSESSMENT BARU
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ): RedirectResponse {

        /*
        |--------------------------------------------------------------------------
        | VALIDASI INPUT
        |--------------------------------------------------------------------------
        */

        $validated = $request->validate([

            'sumber_id' => [
                'nullable',
                'integer',
                'exists:assessments,id',
            ],

            'nama_assessment' => [
                'required',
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

                Rule::in(
                    array_keys(
                        Assessment::jenisAssessmentOptions()
                    )
                ),
            ],

            'standar_nilai' => [
                'required',
                'numeric',
                'min:0',
                'max:100',
                'decimal:0,2',
            ],

            'durasi' => [
                'required',
                'integer',
                'min:1',
            ],

            'tanggal_mulai' => [
                'required',
                'date',
            ],

            'tanggal_selesai' => [
                'required',
                'date',
                'after_or_equal:tanggal_mulai',
            ],

            'soal_levels' => [
                'required',
                'array',
                'min:1',
                'max:5',
            ],

            'soal_levels.*' => [
                'required',
                'integer',
                'distinct',
                'min:1',
                'max:5',
            ],

            'prosedur_levels' => [
                'sometimes',
                'array',
            ],

            'prosedur_levels.*' => [
                'required',
                'array',
                'min:1',
                'max:3',
            ],

            'prosedur_levels.*.*' => [
                'required',

                Rule::in(
                    array_keys(
                        self::TIPE_PROSEDURS
                    )
                ),
            ],

            'konfigurasi' => [
                'required',
                'array',
                'min:1',
                'max:45',
            ],

            'konfigurasi.*.level_soal' => [
                'required',
                'integer',
                'min:1',
                'max:5',
            ],

            'konfigurasi.*.tipe_prosedur' => [
                'required',

                Rule::in(
                    array_keys(
                        self::TIPE_PROSEDURS
                    )
                ),
            ],

            'konfigurasi.*.tipe_soal' => [
                'required',

                Rule::in(
                    array_keys(
                        self::TIPE_SOALS
                    )
                ),
            ],

            'konfigurasi.*.jumlah_soal' => [
                'required',
                'integer',
                'min:0',
                'max:65535',
            ],

        ]);

        /*
        |--------------------------------------------------------------------------
        | AMBIL DEPARTEMEN DAN JABATAN
        |--------------------------------------------------------------------------
        */

        $departemen = Departemen::findOrFail(
            $validated['departemen_id']
        );

        $jabatan = Jabatan::findOrFail(
            $validated['jabatan_id']
        );

        $jenisAssessment =
            $validated['jenis_assessment'];

        $isJabatanStruktural =
            $jabatan->tipe_jabatan === 'struktural';

        /*
        |--------------------------------------------------------------------------
        | VALIDASI RELASI DEPARTEMEN DAN JABATAN
        |--------------------------------------------------------------------------
        */

        if (

            !$departemen->jabatans()

                ->where(
                    'jabatans.id',
                    $jabatan->id
                )

                ->exists()

            || $jabatan->isCrew()

        ) {

            return back()

                ->withInput()

                ->withErrors([

                    'jabatan_id' =>
                        'Jabatan tujuan tidak tersedia '
                        . 'pada departemen yang dipilih.',

                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI JENIS UJIAN
        |--------------------------------------------------------------------------
        */

        switch ($jenisAssessment) {

            /*
            |--------------------------------------------------------------------------
            | PEMINDAHAN JABATAN
            |--------------------------------------------------------------------------
            */

            case Assessment::PEMINDAHAN_JABATAN:

                if (

                    $jabatan->tipe_jabatan
                        !== 'operasional'

                    || (int) $jabatan->level_jabatan < 1

                    || (int) $jabatan->level_jabatan > 5

                ) {

                    return back()

                        ->withInput()

                        ->withErrors([

                            'jabatan_id' =>
                                'Pemindahan Jabatan hanya '
                                . 'dapat ditujukan ke jabatan '
                                . 'operasional Level 1 sampai 5.',

                        ]);
                }

                break;

            /*
            |--------------------------------------------------------------------------
            | PENINGKATAN SKILL
            |--------------------------------------------------------------------------
            */

            case Assessment::PENINGKATAN_SKILL:

                if (

                    $jabatan->tipe_jabatan
                        !== 'operasional'

                    || (int) $jabatan->level_jabatan < 2

                    || (int) $jabatan->level_jabatan > 5

                ) {

                    return back()

                        ->withInput()

                        ->withErrors([

                            'jabatan_id' =>
                                'Peningkatan Skill hanya '
                                . 'dapat ditujukan ke jabatan '
                                . 'operasional Level 2 sampai 5.',

                        ]);
                }

                break;

            /*
            |--------------------------------------------------------------------------
            | KENAIKAN JABATAN
            |--------------------------------------------------------------------------
            */

            case Assessment::KENAIKAN_JABATAN:

                if (

                    !$isJabatanStruktural

                    || (int) $jabatan->urutan_struktural < 1

                    || (int) $jabatan->urutan_struktural > 6

                ) {

                    return back()

                        ->withInput()

                        ->withErrors([

                            'jabatan_id' =>
                                'Kenaikan Jabatan hanya '
                                . 'dapat ditujukan ke jabatan '
                                . 'struktural urutan 1 sampai 6.',

                        ]);
                }

                break;
        }

        /*
        |--------------------------------------------------------------------------
        | LEVEL SOAL
        |--------------------------------------------------------------------------
        */

        $levelTujuan = $isJabatanStruktural

            ? 1

            : (int) $jabatan->level_jabatan;


        $levelSoals = array_map(
            'intval',
            $validated['soal_levels']
        );

        if (

            array_diff(
                $levelSoals,
                range(1, $levelTujuan)
            ) !== []

        ) {

            return back()

                ->withInput()

                ->withErrors([

                    'soal_levels' =>
                        "Pilih level/SOP dari level 1 "
                        . "sampai level tujuan ($levelTujuan).",

                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | KONFIGURASI PROSEDUR PER LEVEL
        |--------------------------------------------------------------------------
        */

        $prosedurPerLevel = [];

        foreach (

            $validated['prosedur_levels'] ?? []

            as $level => $prosedurs

        ) {

            $prosedurPerLevel[(int) $level] =
                array_values($prosedurs);
        }

        foreach (
            $prosedurPerLevel as $level => $prosedurs
        ) {

            if (
                !in_array(
                    $level,
                    $levelSoals,
                    true
                )
            ) {

                return back()

                    ->withInput()

                    ->withErrors([

                        'prosedur_levels' =>
                            'Prosedur hanya dapat dipilih '
                            . 'untuk level/SOP yang disertakan.',

                    ]);
            }

            if (

                count($prosedurs)

                !== count(
                    array_unique($prosedurs)
                )

            ) {

                return back()

                    ->withInput()

                    ->withErrors([

                        'prosedur_levels' =>
                            'Kategori prosedur tidak boleh '
                            . 'dipilih lebih dari satu kali '
                            . 'pada level yang sama.',

                    ]);
            }

            if (

                $level !== 1

                && array_intersect(

                    self::TIPE_PROSEDUR_LEVEL_SATU,

                    $prosedurs

                ) !== []

            ) {

                return back()

                    ->withInput()

                    ->withErrors([

                        'prosedur_levels' =>
                            'Prosedur keselamatan dan '
                            . 'peraturan perusahaan hanya '
                            . 'dapat diambil dari Level/SOP 1.',

                    ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KOMBINASI KONFIGURASI SOAL
        |--------------------------------------------------------------------------
        */

        $kombinasi = array_map(

            fn (array $konfigurasi): string =>

                (int) $konfigurasi['level_soal']

                . '|'

                . $konfigurasi['tipe_prosedur']

                . '|'

                . $konfigurasi['tipe_soal'],

            $validated['konfigurasi']
        );

        if (

            count($kombinasi)

            !== count(
                array_unique($kombinasi)
            )

        ) {

            return back()

                ->withInput()

                ->withErrors([

                    'konfigurasi' =>
                        'Kombinasi level, prosedur, '
                        . 'dan tipe soal tidak boleh dipilih '
                        . 'lebih dari satu kali.',

                ]);
        }

        foreach (
            $validated['konfigurasi'] as $konfigurasi
        ) {

            $levelSoal =
                (int) $konfigurasi['level_soal'];

            if (

                !in_array(
                    $levelSoal,
                    $levelSoals,
                    true
                )

                || !in_array(

                    $konfigurasi['tipe_prosedur'],

                    $prosedurPerLevel[
                        $levelSoal
                    ] ?? [],

                    true

                )

            ) {

                return back()

                    ->withInput()

                    ->withErrors([

                        'konfigurasi' =>
                            'Konfigurasi soal harus sesuai '
                            . 'dengan level/SOP dan '
                            . 'prosedur yang dipilih.',

                    ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | HAPUS KONFIGURASI DENGAN JUMLAH SOAL NOL
        |--------------------------------------------------------------------------
        */

        $validated['konfigurasi'] = array_values(

            array_filter(

                $validated['konfigurasi'],

                fn (array $konfigurasi): bool =>

                    $konfigurasi['jumlah_soal'] > 0

            )
        );

        $levelDenganSoal = array_unique(

            array_map(

                fn (array $konfigurasi): int =>

                    (int) $konfigurasi['level_soal'],

                $validated['konfigurasi']

            )
        );

        if (

            $validated['konfigurasi'] === []

            || array_diff(

                $levelSoals,

                $levelDenganSoal

            ) !== []

        ) {

            return back()

                ->withInput()

                ->withErrors([

                    'konfigurasi' =>
                        'Setiap level/SOP yang dipilih '
                        . 'harus memiliki minimal satu soal '
                        . 'dengan jumlah lebih dari 0.',

                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI FILE BANK SOAL
        |--------------------------------------------------------------------------
        */

        $validatedBanks = $request->validate([

            'bank_uploads' => [
                'required',
                'array',
            ],

            'bank_uploads.*' => [
                'required',
                'integer',
                'distinct',
                'exists:soal_uploads,id',
            ],

        ], [

            'bank_uploads.required' =>
                'Pilih satu file bank soal untuk '
                . 'setiap level/SOP yang dipilih.',

            'bank_uploads.*.required' =>
                'Pilih file bank soal untuk '
                . 'setiap level/SOP yang dipilih.',

        ]);

        $levelBankTerpilih = array_map(

            'intval',

            array_keys(
                $validatedBanks['bank_uploads']
            )
        );

        sort($levelBankTerpilih);

        $levelSoalsTerurut = $levelSoals;

        sort($levelSoalsTerurut);

        if (
            $levelBankTerpilih
                !== $levelSoalsTerurut
        ) {

            return back()

                ->withInput()

                ->withErrors([

                    'bank_uploads' =>
                        'Pilih tepat satu file bank soal '
                        . 'untuk setiap level/SOP yang dipilih.',

                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL JABATAN KUMULATIF
        |--------------------------------------------------------------------------
        */

        if ($isJabatanStruktural) {

            $jabatanPerLevel = collect([

                1 => collect([$jabatan]),

            ]);

        } else {

            $jabatansTerkait = Jabatan::query()

                ->where(
                    'tipe_jabatan',
                    'operasional'
                )

                ->whereBetween(
                    'level_jabatan',
                    [1, $levelTujuan]
                )

                ->whereIn(
                    'id',
                    $departemen->jabatans()
                        ->pluck('jabatans.id')
                )

                ->get();

            $jabatanIdsKumulatif =
                $this->jabatanIdsKumulatif(

                    $jabatan,

                    $jabatansTerkait

                );

            $jabatanPerLevel =
                $jabatansTerkait

                    ->filter(

                        fn (Jabatan $kandidat): bool =>

                            in_array(

                                (int) $kandidat->id,

                                $jabatanIdsKumulatif,

                                true

                            )
                    )

                    ->groupBy(

                        fn (Jabatan $kandidat): int =>

                            (int) $kandidat->level_jabatan

                    );
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI JABATAN PADA SETIAP LEVEL
        |--------------------------------------------------------------------------
        */

        $levelTidakValid = collect($levelSoals)

            ->filter(

                fn (int $level): bool =>

                    $jabatanPerLevel
                        ->get($level)?->count() !== 1

            )

            ->values();

        if ($levelTidakValid->isNotEmpty()) {

            return back()

                ->withInput()

                ->withErrors([

                    'soal_levels' =>

                        'Jabatan harus memiliki tepat satu '
                        . 'data untuk setiap level/SOP '
                        . 'yang dipilih. Level bermasalah: '

                        . $levelTidakValid->implode(', ')

                        . '.',

                ]);
        }

        /*
        |--------------------------------------------------------------------------
        | AMBIL BANK SOAL TERPILIH
        |--------------------------------------------------------------------------
        */

        $bankUploadIdsPerLevel =
            $validatedBanks['bank_uploads'];

        $bankUploadsTerpilih = SoalUpload::query()

            ->with('jabatan')

            ->where(

                'departemen_id',

                $validated['departemen_id']

            )

            ->whereIn(

                'id',

                array_values(
                    $bankUploadIdsPerLevel
                )

            )

            ->get()

            ->keyBy(

                fn (SoalUpload $bankUpload): int =>

                    $isJabatanStruktural

                        ? 1

                        : (int) $bankUpload
                            ->jabatan?->level_jabatan

            );

        /*
        |--------------------------------------------------------------------------
        | VALIDASI BANK SOAL DAN JABATAN
        |--------------------------------------------------------------------------
        */

        foreach ($levelSoals as $level) {

            $bankUpload =
                $bankUploadsTerpilih->get($level);

            $jabatanLevel =
                $jabatanPerLevel
                    ->get($level)?->first();

            if (

                !$bankUpload

                || !$jabatanLevel

                || (int) $bankUpload->jabatan_id

                    !== (int) $jabatanLevel->id

                || (int) $bankUpload->getKey()

                    !== (int) $bankUploadIdsPerLevel[$level]

            ) {

                return back()

                    ->withInput()

                    ->withErrors([

                        'bank_uploads' =>

                            $isJabatanStruktural

                            ? 'File bank soal tidak sesuai '
                                . 'dengan departemen dan '
                                . 'jabatan struktural assessment.'

                            : "File bank soal Level $level "
                                . 'tidak sesuai dengan departemen '
                                . 'dan jabatan assessment.',

                    ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | BANK SOAL UTAMA
        |--------------------------------------------------------------------------
        */

        $soalUpload =
            $bankUploadsTerpilih->get($levelTujuan)

            ?? $bankUploadsTerpilih->first();

        $bankLevelPerUpload =
            $bankUploadsTerpilih->mapWithKeys(

                fn (SoalUpload $bankUpload): array => [

                    $bankUpload->id =>

                        $isJabatanStruktural

                            ? 1

                            : (int) $bankUpload
                                ->jabatan->level_jabatan,

                ]
            );

        /*
        |--------------------------------------------------------------------------
        | AMBIL SOAL YANG TERSEDIA
        |--------------------------------------------------------------------------
        */

        $soalPools = [];

        $soalsTersedia = Soal::query()

            ->whereIn(

                'upload_id',

                array_values(
                    $bankUploadIdsPerLevel
                )

            )

            ->where('status', true)

            ->get([

                'id',

                'upload_id',

                'nama_prosedur',

                'tipe_soal',

            ]);

        foreach ($soalsTersedia as $soal) {

            $levelSoal =
                $bankLevelPerUpload->get(
                    $soal->upload_id
                );

            $tipeProsedur =
                Soal::tipeProsedurDariNama(
                    $soal->nama_prosedur
                );

            $soalPools
                [$levelSoal]
                [$tipeProsedur]
                [$soal->tipe_soal][] = $soal->id;
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI JUMLAH SOAL
        |--------------------------------------------------------------------------
        */

        foreach (
            $validated['konfigurasi'] as $k
        ) {

            $tersedia = count(

                $soalPools

                    [$k['level_soal']]

                    [$k['tipe_prosedur']]

                    [$k['tipe_soal']]

                    ?? []

            );

            if ($tersedia < $k['jumlah_soal']) {

                return back()

                    ->withInput()

                    ->withErrors([

                        'konfigurasi' =>

                            'Bank soal tidak cukup: Level '

                            . $k['level_soal']

                            . ' / '

                            . self::TIPE_PROSEDURS[
                                $k['tipe_prosedur']
                            ]

                            . ' / '

                            . self::TIPE_SOALS[
                                $k['tipe_soal']
                            ]

                            . " hanya tersedia {$tersedia} soal, "

                            . "dibutuhkan {$k['jumlah_soal']}.",

                    ]);
            }
        }

        /*
        |--------------------------------------------------------------------------
        | SIMPAN ASSESSMENT
        |--------------------------------------------------------------------------
        */

        $jumlahPeserta = 0;

        DB::transaction(function () use (

            $validated,

            $jabatan,

            $soalUpload,

            $soalPools,

            &$jumlahPeserta

        ) {

            /*
            |--------------------------------------------------------------------------
            | SOAL DARI ASSESSMENT SUMBER
            |--------------------------------------------------------------------------
            */

            $nomorSumber = isset(
                $validated['sumber_id']
            )

                ? AssessmentSoal::where(

                    'assessment_id',

                    $validated['sumber_id']

                )

                    ->orderBy('nomor_soal')

                    ->pluck('soal_id')

                    ->all()

                : [];

            /*
            |--------------------------------------------------------------------------
            | BUAT DATA ASSESSMENT
            |--------------------------------------------------------------------------
            */

            $assessment = Assessment::create([

                'nama_assessment' =>
                    $validated['nama_assessment'],

                'jabatan_id' =>
                    $jabatan->id,

                'departemen_id' =>
                    $validated['departemen_id'],

                'jenis_assessment' =>
                    $validated['jenis_assessment'],

                'soal_upload_id' =>
                    $soalUpload->id,

                'standar_nilai' =>
                    $validated['standar_nilai'],

                'durasi' =>
                    $validated['durasi'],

                'tanggal_mulai' =>
                    $validated['tanggal_mulai'],

                'tanggal_selesai' =>
                    $validated['tanggal_selesai'],

                'status' =>
                    'aktif',

            ]);

            /*
            |--------------------------------------------------------------------------
            | BLOCKCHAIN
            |--------------------------------------------------------------------------
            */

            $blockchain = app(
                BlockchainService::class
            );

            $blockchain->recordAssessmentEvent(

                'assessment_dibuat',

                $assessment

            );

            /*
            |--------------------------------------------------------------------------
            | SIMPAN KONFIGURASI DAN PENGACAKAN SOAL
            |--------------------------------------------------------------------------
            */

            $nomorSoal = 1;

            foreach (
                $validated['konfigurasi'] as $k
            ) {

                AssessmentKonfigurasiSoal::create([

                    'assessment_id' =>
                        $assessment->id,

                    'level_soal' =>
                        $k['level_soal'],

                    'tipe_prosedur' =>
                        $k['tipe_prosedur'],

                    'tipe_soal' =>
                        $k['tipe_soal'],

                    'jumlah_soal' =>
                        $k['jumlah_soal'],

                ]);

                $pool =

                    $soalPools

                        [$k['level_soal']]

                        [$k['tipe_prosedur']]

                        [$k['tipe_soal']];

                $jumlah =
                    (int) $k['jumlah_soal'];

                $terpilih = array_slice(

                    array_intersect(

                        $nomorSumber,

                        $pool

                    ),

                    0,

                    $jumlah

                );

                $kurang =
                    $jumlah - count($terpilih);

                if ($kurang > 0) {

                    $cadangan = array_values(

                        array_diff(

                            $pool,

                            $terpilih

                        )
                    );

                    shuffle($cadangan);

                    $terpilih = array_merge(

                        $terpilih,

                        array_slice(

                            $cadangan,

                            0,

                            $kurang

                        )
                    );
                }

                foreach (
                    $terpilih as $soalId
                ) {

                    AssessmentSoal::create([

                        'assessment_id' =>
                            $assessment->id,

                        'soal_id' =>
                            $soalId,

                        'nomor_soal' =>
                            $nomorSoal++,

                    ]);
                }
            }

            /*
            |--------------------------------------------------------------------------
            | PENUGASAN PESERTA OTOMATIS
            |--------------------------------------------------------------------------
            |
            | Pemindahan Jabatan
            | Peningkatan Skill
            | Kenaikan Jabatan
            |
            | Semua menggunakan service yang sama.
            |
            */

            $jumlahPeserta = app(

                ExamAssignmentService::class

            )->assign(

                $assessment

            );
        });

        /*
        |--------------------------------------------------------------------------
        | ASSESSMENT BERHASIL DIBUAT
        |--------------------------------------------------------------------------
        */

        return redirect()

            ->route('hrd.assessment.index')

            ->with(

                'success',

                'Assessment berhasil dibuat. '

                . $jumlahPeserta

                . ' peserta otomatis ditugaskan.'

            );
    }

    /*
    |--------------------------------------------------------------------------
    | PENUGASAN ULANG PESERTA ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function tugaskanUlang(

        Request $request,

        Assessment $assessment

    ): RedirectResponse {

        $validated = $request->validate([

            'karyawan_ids' => [

                'required',

                'array',

                'min:1',

            ],

            'karyawan_ids.*' => [

                'integer',

                'distinct',

                'exists:karyawans,id',

            ],

        ], [

            'karyawan_ids.required' =>
                'Minimal satu karyawan harus dipilih.',

            'karyawan_ids.min' =>
                'Minimal satu karyawan harus dipilih.',

        ]);

        $jumlahPeserta = 0;

        DB::transaction(function () use (

            $validated,

            $assessment,

            &$jumlahPeserta

        ) {

            /*
            |--------------------------------------------------------------------------
            | KUNCI DATA ASSESSMENT
            |--------------------------------------------------------------------------
            */

            $exam = Assessment::query()

                ->whereKey($assessment->id)

                ->lockForUpdate()

                ->firstOrFail();

            /*
            |--------------------------------------------------------------------------
            | VALIDASI STATUS DAN WAKTU
            |--------------------------------------------------------------------------
            */

            if (

                $exam->status !== 'aktif'

                || !$exam->tanggal_selesai

                || $exam->tanggal_selesai->isPast()

            ) {

                throw ValidationException::withMessages([

                    'karyawan_ids' =>
                        'Assessment harus aktif dan belum '
                        . 'melewati batas waktu pengerjaan.',

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDASI JENIS UJIAN
            |--------------------------------------------------------------------------
            */

            if (

                !array_key_exists(

                    $exam->jenis_assessment ?? '',

                    Assessment::jenisAssessmentOptions()

                )

            ) {

                throw ValidationException::withMessages([

                    'karyawan_ids' =>
                        'Jenis ujian assessment belum ditentukan.',

                ]);
            }

            $target = $exam->jabatan;

            $department = $exam->departemen;

            if (!$target || !$department) {

                throw ValidationException::withMessages([

                    'karyawan_ids' =>
                        'Departemen atau jabatan tujuan '
                        . 'tidak tersedia.',

                ]);
            }

            /*
            |--------------------------------------------------------------------------
            | JABATAN PADA DEPARTEMEN
            |--------------------------------------------------------------------------
            */

            $departmentJobIds = $department

                ->jabatans()

                ->pluck('jabatans.id')

                ->map(
                    fn ($id) => (int) $id
                )

                ->all();

            if (

                !in_array(

                    (int) $target->id,

                    $departmentJobIds,

                    true

                )

            ) {

                throw ValidationException::withMessages([

                    'karyawan_ids' =>
                        'Jabatan tujuan tidak terdaftar '
                        . 'pada departemen.',

                ]);
            }

            $registrationService = app(

                ExamRegistrationService::class

            );

            /*
            |--------------------------------------------------------------------------
            | PROSES PESERTA
            |--------------------------------------------------------------------------
            */

            foreach (

                $validated['karyawan_ids']

                as $karyawanId

            ) {

                $karyawan = Karyawan::query()

                    ->whereKey($karyawanId)

                    ->lockForUpdate()

                    ->firstOrFail();

                /*
                |--------------------------------------------------------------------------
                | VALIDASI KARYAWAN
                |--------------------------------------------------------------------------
                */

                if (

                    $karyawan->status !== 'aktif'

                    || (int) $karyawan->departemen_id

                        !== (int) $exam->departemen_id

                    || !$karyawan->jabatan

                    || !in_array(

                        (int) $karyawan->jabatan_id,

                        $departmentJobIds,

                        true

                    )

                ) {

                    throw ValidationException::withMessages([

                        'karyawan_ids' =>

                            $karyawan->nama

                            . ' tidak memenuhi ketentuan peserta.',

                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDASI JALUR JABATAN
                |--------------------------------------------------------------------------
                */

                try {

                    $registrationService

                        ->validateAssessmentType(

                            $exam->jenis_assessment,

                            $karyawan->jabatan,

                            $target

                        );

                } catch (ValidationException $e) {

                    throw ValidationException::withMessages([

                        'karyawan_ids' =>

                            $karyawan->nama

                            . ': '

                            . collect($e->errors())

                                ->flatten()

                                ->implode(' '),

                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | AMBIL PERCOBAAN TERAKHIR
                |--------------------------------------------------------------------------
                */

                $pesertaTerakhir =
                    AssessmentPeserta::query()

                        ->where(

                            'assessment_id',

                            $exam->id

                        )

                        ->where(

                            'karyawan_id',

                            $karyawan->id

                        )

                        ->orderByDesc('percobaan_ke')

                        ->lockForUpdate()

                        ->first();

                /*
                |--------------------------------------------------------------------------
                | HARUS PERNAH DITUGASKAN
                |--------------------------------------------------------------------------
                */

                if (!$pesertaTerakhir) {

                    throw ValidationException::withMessages([

                        'karyawan_ids' =>

                            $karyawan->nama

                            . ' belum pernah ditugaskan '
                            . 'pada assessment ini. '
                            . 'Gunakan fitur Rencana Assessment.',

                    ]);
                }

                /*
                |--------------------------------------------------------------------------
                | CEGAH PERCOBAAN AKTIF GANDA
                |--------------------------------------------------------------------------
                */

                if (

                    !in_array(

                        $pesertaTerakhir->status,

                        [

                            'selesai',

                            'dibatalkan',

                        ],

                        true

                    )

                ) {

                    continue;
                }

                /*
                |--------------------------------------------------------------------------
                | BUAT PERCOBAAN BARU
                |--------------------------------------------------------------------------
                */

                $participant =
                    AssessmentPeserta::create([

                        'assessment_id' =>
                            $exam->id,

                        'karyawan_id' =>
                            $karyawan->id,

                        'percobaan_ke' =>

                            (int) $pesertaTerakhir
                                ->percobaan_ke + 1,

                        'status' =>
                            'ditugaskan',

                        'waktu_mulai' =>
                            null,

                        'waktu_selesai' =>
                            null,

                    ]);

                /*
                |--------------------------------------------------------------------------
                | BLOCKCHAIN
                |--------------------------------------------------------------------------
                */

                app(BlockchainService::class)

                    ->recordAssessmentParticipantEvent(

                        'assessment_peserta_ditugaskan_ulang',

                        $participant

                    );

                $jumlahPeserta++;
            }
        });

        return back()->with(

            'success',

            $jumlahPeserta

            . ' peserta berhasil ditugaskan kembali. '

            . 'Hasil ujian sebelumnya tetap tersimpan.'

        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function show(
        Assessment $assessment
    ) {

        $assessment->load([

            'jabatan',

            'departemen',

            'soalUpload',

            'konfigurasiSoals',

            'soals.pilihanJawabans',

            'peserta.karyawan',

        ]);

        /*
        |--------------------------------------------------------------------------
        | DAFTAR KARYAWAN UNTUK PENUGASAN ULANG
        |--------------------------------------------------------------------------
        */

        $karyawans = collect();

        $target = $assessment->jabatan;

        $department = $assessment->departemen;

        $jenis = $assessment->jenis_assessment;

        if (

            $target

            && $department

            && $assessment->status === 'aktif'

            && $assessment->tanggal_selesai

            && !$assessment->tanggal_selesai->isPast()

            && array_key_exists(

                $jenis ?? '',

                Assessment::jenisAssessmentOptions()

            )

        ) {

            $departmentJobIds = $department

                ->jabatans()

                ->pluck('jabatans.id')

                ->map(
                    fn ($id) => (int) $id
                )

                ->all();

            $registrationService = app(

                ExamRegistrationService::class

            );

            if (

                in_array(

                    (int) $target->id,

                    $departmentJobIds,

                    true

                )

            ) {

                /*
                |--------------------------------------------------------------------------
                | PERCOBAAN TERAKHIR SETIAP PESERTA
                |--------------------------------------------------------------------------
                */

                $pesertaTerakhir = $assessment

                    ->peserta

                    ->sortByDesc('percobaan_ke')

                    ->unique('karyawan_id')

                    ->filter(

                        fn ($peserta) =>

                            in_array(

                                $peserta->status,

                                [

                                    'selesai',

                                    'dibatalkan',

                                ],

                                true

                            )
                    );

                /*
                |--------------------------------------------------------------------------
                | FILTER KARYAWAN YANG MEMENUHI KETENTUAN
                |--------------------------------------------------------------------------
                */

                $karyawans = Karyawan::with(

                    'jabatan'

                )

                    ->where('status', 'aktif')

                    ->where(

                        'departemen_id',

                        $assessment->departemen_id

                    )

                    ->whereIn(

                        'id',

                        $pesertaTerakhir
                            ->pluck('karyawan_id')

                    )

                    ->orderBy('nama')

                    ->get()

                    ->filter(function ($karyawan) use (

                        $registrationService,

                        $departmentJobIds,

                        $jenis,

                        $target

                    ) {

                        if (

                            !$karyawan->jabatan

                            || !in_array(

                                (int) $karyawan->jabatan_id,

                                $departmentJobIds,

                                true

                            )

                        ) {

                            return false;
                        }

                        try {

                            $registrationService

                                ->validateAssessmentType(

                                    $jenis,

                                    $karyawan->jabatan,

                                    $target

                                );

                            return true;

                        } catch (
                            ValidationException $e
                        ) {

                            return false;
                        }
                    })

                    ->values();
            }
        }

        return view(

            'hrd.assessment.show',

            compact(

                'assessment',

                'karyawans'

            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | JABATAN KUMULATIF UNTUK BANK SOAL
    |--------------------------------------------------------------------------
    */

    private function jabatanIdsKumulatif(

        Jabatan $jabatan,

        Collection $jabatans

    ): array {

        $namaDasar = $jabatan->namaDasar();

        return $jabatans

            ->filter(

                fn (Jabatan $kandidat): bool =>

                    (int) $kandidat->level_jabatan

                        <= (int) $jabatan->level_jabatan

                    && $kandidat->namaDasar()

                        === $namaDasar

            )

            ->map(

                fn (Jabatan $kandidat): int =>

                    (int) $kandidat->getKey()

            )

            ->all();
    }
}