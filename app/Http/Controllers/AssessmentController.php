<?php

namespace App\Http\Controllers;

use App\Models\AssessmentPeserta;
use App\Models\BlockchainRecord;
use App\Models\HasilAssessment;
use App\Models\Jawaban;
use App\Models\Karyawan;
use App\Models\Soal;
use App\Services\AutomaticExamDevelopmentService;
use App\Services\BlockchainService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class AssessmentController extends Controller
{
    /*
    |--------------------------------------------------------------------------
<<<<<<< Updated upstream
    | DAFTAR ASSESSMENT KARYAWAN
=======
    | DAFTAR ASSESSMENT
>>>>>>> Stashed changes
    |--------------------------------------------------------------------------
    */

    public function index()
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            abort(404, 'Data karyawan tidak ditemukan.');
        }

        $assessmentPeserta = AssessmentPeserta::with([
            'assessment.jabatan',
            'assessment.soalUpload',
        ])
            ->where('karyawan_id', $karyawan->id)
            ->latest()
            ->get();

        return view(
            'karyawan.assessment.index',
            compact('assessmentPeserta')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function show(AssessmentPeserta $peserta)
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            abort(404, 'Data karyawan tidak ditemukan.');
        }

        if ($peserta->karyawan_id !== $karyawan->id) {
            abort(
                403,
                'Anda tidak memiliki akses ke assessment ini.'
            );
        }

        $peserta->load([
            'assessment.jabatan',
            'assessment.soalUpload',
            'assessment.soals.pilihanJawabans',
        ]);

        return view(
            'karyawan.assessment.show',
            compact('peserta')
        );
    }

    /*
    |--------------------------------------------------------------------------
    | MULAI ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function start(AssessmentPeserta $peserta)
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            abort(404, 'Data karyawan tidak ditemukan.');
        }

        if ($peserta->karyawan_id !== $karyawan->id) {
            abort(
                403,
                'Anda tidak memiliki akses ke assessment ini.'
            );
        }

        if (
            $peserta->status === 'ditugaskan'
            && $peserta->assessment->status !== 'aktif'
        ) {
            return redirect()
                ->route('karyawan.assessment.show', $peserta)
                ->with(
                    'error',
                    'Assessment ini sedang tidak aktif dan belum dapat dikerjakan.'
                );
        }

        if ($peserta->status === 'selesai') {

            return redirect()
                ->route('karyawan.assessment.hasil', $peserta)
<<<<<<< Updated upstream
                ->with('error', 'Assessment ini sudah selesai.');

=======
                ->with(
                    'error',
                    'Assessment ini sudah selesai.'
                );
>>>>>>> Stashed changes
        }

        if ($peserta->status === 'ditugaskan') {

            DB::transaction(function () use ($peserta): void {

                $participant = AssessmentPeserta::query()
                    ->whereKey($peserta->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($participant->status !== 'ditugaskan') {
                    return;
                }

                $participant->update([
                    'status' => 'sedang_mengerjakan',
                    'waktu_mulai' => now(),
                ]);

                app(BlockchainService::class)
                    ->recordAssessmentParticipantEvent(
                        'assessment_dimulai',
                        $participant->refresh()
                    );

            });

            $peserta->refresh();

        }

        return redirect()->route(
            'karyawan.assessment.kerjakan',
            $peserta
        );
    }

    /*
    |--------------------------------------------------------------------------
<<<<<<< Updated upstream
    | HALAMAN PENGERJAAN ASSESSMENT
=======
    | KERJAKAN ASSESSMENT
>>>>>>> Stashed changes
    |--------------------------------------------------------------------------
    */

    public function kerjakan(AssessmentPeserta $peserta)
    {
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            abort(404, 'Data karyawan tidak ditemukan.');
        }

        if ($peserta->karyawan_id !== $karyawan->id) {
            abort(
                403,
                'Anda tidak memiliki akses ke assessment ini.'
            );
        }

        if ($peserta->status === 'selesai') {
<<<<<<< Updated upstream

=======
>>>>>>> Stashed changes
            return redirect()->route(
                'karyawan.assessment.hasil',
                $peserta
            );
<<<<<<< Updated upstream

=======
>>>>>>> Stashed changes
        }

        if ($peserta->status !== 'sedang_mengerjakan') {

            return redirect()
<<<<<<< Updated upstream
                ->route('karyawan.assessment.show', $peserta)
                ->with('error', 'Assessment belum dimulai.');

=======
                ->route(
                    'karyawan.assessment.show',
                    $peserta
                )
                ->with(
                    'error',
                    'Assessment belum dimulai.'
                );
>>>>>>> Stashed changes
        }

        $peserta->load([

            'assessment',

            'assessment.jabatan',

            'assessment.soals' => function ($query) {

                $query->with('pilihanJawabans')
                    ->orderByRaw("
                        CASE soals.tipe_soal
                            WHEN 'pilihan_ganda' THEN 1
                            WHEN 'multi_jawaban' THEN 2
                            WHEN 'benar_salah' THEN 3
                            ELSE 4
                        END
                    ")
<<<<<<< Updated upstream
                    ->orderBy('assessment_soal.nomor_soal');

=======
                    ->orderBy(
                        'assessment_soal.nomor_soal'
                    );
>>>>>>> Stashed changes
            },

        ]);

        $peserta->assessment->soals->each(
            function (Soal $soal) use ($peserta): void {

                $soal->setAttribute(
                    'nilai_point',
<<<<<<< Updated upstream
                    $peserta->assessment->nilaiPointUntukSoal($soal)
                );

            }
        );

        $soalsPerTipe = $peserta->assessment
=======
                    $peserta->assessment
                        ->nilaiPointUntukSoal($soal)
                );
            }
        );

        $soalsPerTipe = $peserta
            ->assessment
>>>>>>> Stashed changes
            ->soals
            ->groupBy('tipe_soal');

        return view(
            'karyawan.assessment.kerjakan',
            compact(
                'peserta',
                'soalsPerTipe'
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
<<<<<<< Updated upstream
    | SUBMIT DAN PENILAIAN ASSESSMENT
=======
    | SUBMIT ASSESSMENT
>>>>>>> Stashed changes
    |--------------------------------------------------------------------------
    */

    public function submit(
        Request $request,
        AssessmentPeserta $peserta
    ) {
<<<<<<< Updated upstream

=======
>>>>>>> Stashed changes
        $karyawan = Auth::user()->karyawan;

        if (!$karyawan) {
            abort(404, 'Data karyawan tidak ditemukan.');
        }

        if ($peserta->karyawan_id !== $karyawan->id) {
            abort(
                403,
                'Anda tidak memiliki akses ke assessment ini.'
            );
        }

        if ($peserta->status !== 'sedang_mengerjakan') {
<<<<<<< Updated upstream

            return redirect()
                ->route('karyawan.assessment.hasil', $peserta)
                ->with(
                    'error',
                    'Assessment sudah tidak dapat dikerjakan.'
                );

        }
=======
>>>>>>> Stashed changes

            return redirect()
                ->route(
                    'karyawan.assessment.hasil',
                    $peserta
                )
                ->with(
                    'error',
                    'Assessment sudah tidak dapat dikerjakan.'
                );
        }

        $jawabanInput = $request->input('jawaban', []);

        $waktuSelesai = now();

        $totalBobot = 0;

        $totalNilai = 0;

        DB::transaction(function () use (
            $peserta,
            $karyawan,
            $jawabanInput,
            $waktuSelesai,
            &$totalBobot,
            &$totalNilai
        ) {

            /*
            |--------------------------------------------------------------------------
<<<<<<< Updated upstream
            | HAPUS JAWABAN SEBELUMNYA
=======
            | KUNCI DATA KARYAWAN DAN PESERTA
            |--------------------------------------------------------------------------
            */

            $karyawan = Karyawan::whereKey(
                $karyawan->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            $peserta = AssessmentPeserta::whereKey(
                $peserta->id
            )
                ->lockForUpdate()
                ->firstOrFail();

            abort_unless(
                (int) $peserta->karyawan_id
                    === (int) $karyawan->id,
                403
            );

            if ($peserta->status !== 'sedang_mengerjakan') {
                return;
            }

            $peserta->load([
                'assessment.jabatan',
                'assessment.soals.pilihanJawabans',
            ]);

            /*
            |--------------------------------------------------------------------------
            | HAPUS JAWABAN LAMA
>>>>>>> Stashed changes
            |--------------------------------------------------------------------------
            */

            Jawaban::where(
                'assessment_peserta_id',
                $peserta->id
            )->delete();

            /*
            |--------------------------------------------------------------------------
            | PROSES JAWABAN KARYAWAN
            |--------------------------------------------------------------------------
            */

            foreach ($peserta->assessment->soals as $soal) {

<<<<<<< Updated upstream
                $bobot = $peserta->assessment
=======
                $bobot = $peserta
                    ->assessment
>>>>>>> Stashed changes
                    ->nilaiPointUntukSoal($soal);

                $totalBobot += $bobot;

                $jawabanKaryawan =
                    $jawabanInput[$soal->id] ?? [];

<<<<<<< Updated upstream
                if (! is_array($jawabanKaryawan)) {

                    $jawabanKaryawan = [
                        $jawabanKaryawan
                    ];

=======
                if (!is_array($jawabanKaryawan)) {
                    $jawabanKaryawan = [$jawabanKaryawan];
>>>>>>> Stashed changes
                }

                $jawabanKaryawan = array_values(
                    array_filter($jawabanKaryawan)
                );

                /*
                |--------------------------------------------------------------------------
                | PILIHAN GANDA DAN BENAR SALAH
                |--------------------------------------------------------------------------
                */

                if (
                    in_array(
                        $soal->tipe_soal,
                        [
                            'pilihan_ganda',
                            'pilihan_tunggal',
                            'benar_salah',
                        ]
                    )
                ) {

<<<<<<< Updated upstream
                    $pilihanId =
                        $jawabanKaryawan[0] ?? null;

                    if ($pilihanId) {

                        $pilihan = $soal->pilihanJawabans
=======
                    $pilihanId = $jawabanKaryawan[0] ?? null;

                    if ($pilihanId) {

                        $pilihan = $soal
                            ->pilihanJawabans
>>>>>>> Stashed changes
                            ->firstWhere(
                                'id',
                                (int) $pilihanId
                            );

                        if ($pilihan) {

                            Jawaban::create([
<<<<<<< Updated upstream

=======
>>>>>>> Stashed changes
                                'assessment_peserta_id' =>
                                    $peserta->id,

                                'soal_id' =>
                                    $soal->id,

                                'pilihan_jawaban_id' =>
                                    $pilihan->id,
<<<<<<< Updated upstream

=======
>>>>>>> Stashed changes
                            ]);

                            if ($pilihan->is_benar) {

                                $totalNilai += $bobot;

                            }

                        }

                    }

                }

                /*
                |--------------------------------------------------------------------------
                | MULTI JAWABAN
                |--------------------------------------------------------------------------
                */

                if ($soal->tipe_soal === 'multi_jawaban') {

                    $pilihanBenar = $soal
                        ->pilihanJawabans
                        ->where('is_benar', true)
                        ->pluck('id')
                        ->map(fn ($id) => (string) $id)
                        ->sort()
                        ->values()
                        ->toArray();

                    $pilihanDipilih = collect(
                        $jawabanKaryawan
                    )
                        ->map(fn ($id) => (string) $id)
                        ->sort()
                        ->values()
                        ->toArray();

                    foreach ($pilihanDipilih as $pilihanId) {

<<<<<<< Updated upstream
                        $pilihan = $soal->pilihanJawabans
=======
                        $pilihan = $soal
                            ->pilihanJawabans
>>>>>>> Stashed changes
                            ->firstWhere(
                                'id',
                                (int) $pilihanId
                            );

                        if ($pilihan) {

                            Jawaban::create([
<<<<<<< Updated upstream

=======
>>>>>>> Stashed changes
                                'assessment_peserta_id' =>
                                    $peserta->id,

                                'soal_id' =>
                                    $soal->id,

                                'pilihan_jawaban_id' =>
                                    $pilihan->id,
<<<<<<< Updated upstream

=======
>>>>>>> Stashed changes
                            ]);

                        }

                    }

<<<<<<< Updated upstream
                    // Nilai penuh jika seluruh pilihan tepat.

=======
>>>>>>> Stashed changes
                    if ($pilihanDipilih === $pilihanBenar) {

                        $totalNilai += $bobot;

                    }

                }

            }

            /*
            |--------------------------------------------------------------------------
            | HITUNG NILAI AKHIR
            |--------------------------------------------------------------------------
            */

            $nilaiAkhir = $totalBobot > 0
                ? round(
                    ($totalNilai / $totalBobot) * 100,
                    2
                )
                : 0;

            $standarNilai = (float) $peserta
                ->assessment
                ->standar_nilai;

            $status =
                $totalBobot > 0
                && $nilaiAkhir >= $standarNilai

                    ? 'lulus'

                    : 'tidak_lulus';

            /*
            |--------------------------------------------------------------------------
            | UPDATE STATUS PESERTA
            |--------------------------------------------------------------------------
            */

            $peserta->update([

                'status' => 'selesai',

                'waktu_selesai' => $waktuSelesai,

            ]);

            /*
            |--------------------------------------------------------------------------
            | SIMPAN HASIL ASSESSMENT
            |--------------------------------------------------------------------------
            */

            $hasil = HasilAssessment::updateOrCreate(

                [

                    'assessment_peserta_id' => $peserta->id,

                ],

                [

                    'nilai_akhir' => $nilaiAkhir,

                    'standar_nilai' => $standarNilai,

                    'status' => $status,

                    'tanggal_ujian' => $peserta->waktu_mulai,

                    'waktu_mulai' => $peserta->waktu_mulai,

                    'waktu_selesai' => $waktuSelesai,

                ]
            );

            /*
            |--------------------------------------------------------------------------
<<<<<<< Updated upstream
            | RECORD BLOCKCHAIN
=======
            | CATAT HASIL ASSESSMENT KE BLOCKCHAIN
>>>>>>> Stashed changes
            |--------------------------------------------------------------------------
            */

            $blockchainRecordExists = BlockchainRecord::query()
<<<<<<< Updated upstream

=======
>>>>>>> Stashed changes
                ->where(
                    'entity_type',
                    'hasil_assessment'
                )
<<<<<<< Updated upstream

=======
>>>>>>> Stashed changes
                ->where(
                    'entity_id',
                    $hasil->id
                )
<<<<<<< Updated upstream

                ->exists();

            if (! $blockchainRecordExists) {
=======
                ->exists();

            if (!$blockchainRecordExists) {
>>>>>>> Stashed changes

                $blockchain = app(BlockchainService::class);

                $blockchain->recordAssessmentParticipantEvent(

                    'assessment_diselesaikan',

                    $peserta->refresh()

                );

                $blockchain->recordAssessmentResultEvent(
                    $hasil
                );
<<<<<<< Updated upstream

            }

=======
            }

            /*
            |--------------------------------------------------------------------------
            | PERUBAHAN JABATAN OTOMATIS
            |--------------------------------------------------------------------------
            |
            | Pemindahan Jabatan
            | Peningkatan Skill
            | Kenaikan Jabatan
            |
            */

            app(AutomaticExamDevelopmentService::class)
                ->apply(
                    $hasil,
                    $peserta,
                    $karyawan
                );
>>>>>>> Stashed changes
        });

        return redirect()->route(

            'karyawan.assessment.hasil',

            $peserta

        );

    }

    /*
    |--------------------------------------------------------------------------
<<<<<<< Updated upstream
    | HASIL ASSESSMENT DAN RINGKASAN KESALAHAN
=======
    | HASIL ASSESSMENT
>>>>>>> Stashed changes
    |--------------------------------------------------------------------------
    */

    public function hasil(AssessmentPeserta $peserta)
    {

        $karyawan = Auth::user()->karyawan;

<<<<<<< Updated upstream
        if (! $karyawan) {

=======
        if (!$karyawan) {
>>>>>>> Stashed changes
            abort(404, 'Data karyawan tidak ditemukan.');

        }

        if ($peserta->karyawan_id !== $karyawan->id) {
<<<<<<< Updated upstream

            abort(403, 'Anda tidak memiliki akses ke hasil ini.');

=======
            abort(
                403,
                'Anda tidak memiliki akses ke hasil ini.'
            );
>>>>>>> Stashed changes
        }

        $peserta->load([

            'assessment',
<<<<<<< Updated upstream

            'hasilAssessment',

        ]);

        /*
        |--------------------------------------------------------------------------
        | SIAPKAN REKAP KESALAHAN
        |--------------------------------------------------------------------------
        */

        $rekapKesalahan = [

            'pilihan_ganda' => [

                'label' => 'Pilihan Ganda (PG)',

                'total' => 0,

                'salah' => 0,

            ],

            'multi_jawaban' => [

                'label' => 'Multi Jawaban (MJ)',

                'total' => 0,

                'salah' => 0,

            ],

            'benar_salah' => [

                'label' => 'Benar/Salah (BS)',

                'total' => 0,

                'salah' => 0,

            ],

        ];

        /*
        |--------------------------------------------------------------------------
        | HITUNG JUMLAH KESALAHAN
        |--------------------------------------------------------------------------
        */

        if ($peserta->hasilAssessment) {

            $peserta->load([

                'assessment.soals.pilihanJawabans',

                'jawabans',

            ]);

            $jawabanPerSoal = $peserta->jawabans
                ->groupBy('soal_id');

            foreach ($peserta->assessment->soals as $soal) {

                /*
                |--------------------------------------------------------------------------
                | NORMALISASI TIPE SOAL
                |--------------------------------------------------------------------------
                */

                $tipe = match ($soal->tipe_soal) {

                    'pilihan_tunggal', 'pg' =>
                        'pilihan_ganda',

                    'mj' =>
                        'multi_jawaban',

                    'bs', 'true_false' =>
                        'benar_salah',

                    default =>
                        $soal->tipe_soal,

                };

                if (! isset($rekapKesalahan[$tipe])) {

                    continue;

                }

                $rekapKesalahan[$tipe]['total']++;

                /*
                |--------------------------------------------------------------------------
                | JAWABAN KARYAWAN
                |--------------------------------------------------------------------------
                */

                $dipilih = $jawabanPerSoal

                    ->get(
                        $soal->id,
                        collect()
                    )

                    ->pluck('pilihan_jawaban_id')

                    ->filter(fn ($id) => $id !== null)

                    ->map(fn ($id) => (string) $id)

                    ->unique()

                    ->sort()

                    ->values()

                    ->all();

                /*
                |--------------------------------------------------------------------------
                | KUNCI JAWABAN
                |--------------------------------------------------------------------------
                */

                $kunci = $soal->pilihanJawabans

                    ->where('is_benar', true)

                    ->pluck('id')

                    ->map(fn ($id) => (string) $id)

                    ->unique()

                    ->sort()

                    ->values()

                    ->all();

                /*
                |--------------------------------------------------------------------------
                | PERIKSA KESALAHAN
                |--------------------------------------------------------------------------
                */

                $benar = count($dipilih) > 0
                    && $dipilih === $kunci;

                if (! $benar) {

                    $rekapKesalahan[$tipe]['salah']++;

                }

            }

        }

        /*
        |--------------------------------------------------------------------------
        | KIRIM DATA KE HALAMAN HASIL ASSESSMENT
        |--------------------------------------------------------------------------
        */

        return view(

            'karyawan.assessment.hasil',

            compact(

                'peserta',

                'karyawan',

                'rekapKesalahan'

            )

        );

    }

=======
            'hasilAssessment.pengajuanPengembangans.jabatanAsal',
            'hasilAssessment.pengajuanPengembangans.jabatanTujuan',
        ]);

        return view(
            'karyawan.assessment.hasil',
            compact('peserta')
        );
    }
>>>>>>> Stashed changes
}