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
    | DAFTAR ASSESSMENT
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
                ->with(
                    'error',
                    'Assessment ini sudah selesai.'
                );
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
    | KERJAKAN ASSESSMENT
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
            return redirect()->route(
                'karyawan.assessment.hasil',
                $peserta
            );
        }

        if ($peserta->status !== 'sedang_mengerjakan') {

            return redirect()
                ->route(
                    'karyawan.assessment.show',
                    $peserta
                )
                ->with(
                    'error',
                    'Assessment belum dimulai.'
                );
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
                    ->orderBy(
                        'assessment_soal.nomor_soal'
                    );
            },

        ]);

        $peserta->assessment->soals->each(
            function (Soal $soal) use ($peserta): void {

                $soal->setAttribute(
                    'nilai_point',
                    $peserta->assessment
                        ->nilaiPointUntukSoal($soal)
                );
            }
        );

        $soalsPerTipe = $peserta
            ->assessment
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
    | SUBMIT ASSESSMENT
    |--------------------------------------------------------------------------
    */

    public function submit(
        Request $request,
        AssessmentPeserta $peserta
    ) {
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

                $bobot = $peserta
                    ->assessment
                    ->nilaiPointUntukSoal($soal);

                $totalBobot += $bobot;

                $jawabanKaryawan =
                    $jawabanInput[$soal->id] ?? [];

                if (!is_array($jawabanKaryawan)) {
                    $jawabanKaryawan = [$jawabanKaryawan];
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

                    $pilihanId = $jawabanKaryawan[0] ?? null;

                    if ($pilihanId) {

                        $pilihan = $soal
                            ->pilihanJawabans
                            ->firstWhere(
                                'id',
                                (int) $pilihanId
                            );

                        if ($pilihan) {

                            Jawaban::create([
                                'assessment_peserta_id' =>
                                    $peserta->id,

                                'soal_id' =>
                                    $soal->id,

                                'pilihan_jawaban_id' =>
                                    $pilihan->id,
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

                        $pilihan = $soal
                            ->pilihanJawabans
                            ->firstWhere(
                                'id',
                                (int) $pilihanId
                            );

                        if ($pilihan) {

                            Jawaban::create([
                                'assessment_peserta_id' =>
                                    $peserta->id,

                                'soal_id' =>
                                    $soal->id,

                                'pilihan_jawaban_id' =>
                                    $pilihan->id,
                            ]);

                        }

                    }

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
            | CATAT HASIL ASSESSMENT KE BLOCKCHAIN
            |--------------------------------------------------------------------------
            */

            $blockchainRecordExists = BlockchainRecord::query()
                ->where(
                    'entity_type',
                    'hasil_assessment'
                )
                ->where(
                    'entity_id',
                    $hasil->id
                )
                ->exists();

            if (!$blockchainRecordExists) {

                $blockchain = app(BlockchainService::class);

                $blockchain->recordAssessmentParticipantEvent(

                    'assessment_diselesaikan',

                    $peserta->refresh()

                );

                $blockchain->recordAssessmentResultEvent(
                    $hasil
                );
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
        });

        return redirect()->route(

            'karyawan.assessment.hasil',

            $peserta

        );

    }

    /*
    |--------------------------------------------------------------------------
    | HASIL ASSESSMENT DAN RINGKASAN KESALAHAN
    |--------------------------------------------------------------------------
    */

    public function hasil(AssessmentPeserta $peserta)
    {

        $karyawan = Auth::user()->karyawan;

        if (! $karyawan) {

            abort(404, 'Data karyawan tidak ditemukan.');

        }

        if ($peserta->karyawan_id !== $karyawan->id) {

            abort(403, 'Anda tidak memiliki akses ke hasil ini.');

        }

        $peserta->load([

            'assessment',

            'hasilAssessment.pengajuanPengembangans.jabatanAsal',
            'hasilAssessment.pengajuanPengembangans.jabatanTujuan',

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

}
