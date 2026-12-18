@extends('layouts.hrd')

@section('title', 'Detail Hasil Penilaian')
@section('page_title', 'Detail Hasil Penilaian')
@section('page_description', 'Informasi nilai, analisis kesalahan, dan detail jawaban assessment karyawan.')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA HASIL ASSESSMENT
    |--------------------------------------------------------------------------
    */

    $peserta = $hasilAssessment->assessmentPeserta;
    $karyawan = $peserta->karyawan;
    $assessment = $peserta->assessment;

    $jawabans = $peserta->jawabans;
    $soals = $assessment->soals;

    $isLulus = $hasilAssessment->status === 'lulus';

    /*
    |--------------------------------------------------------------------------
    | INFORMASI JABATAN AWAL DAN TUJUAN
    |--------------------------------------------------------------------------
    |
    | Prioritas jabatan awal:
    |
    | 1. Data perubahan jabatan yang sudah diterapkan.
    | 2. Rencana assessment.
    | 3. Riwayat jabatan pada saat ujian dimulai.
    |
    | Jabatan aktif karyawan tidak langsung digunakan sebagai
    | jabatan awal karena dapat berubah setelah lulus assessment.
    |
    */

    $jabatanAwal = '-';

    $jabatanTujuan = $assessment->jabatan?->nama_jabatan ?? '-';

    $pengajuanJabatan = $hasilAssessment
        ->pengajuanPengembangans()
        ->with([
            'jabatanAsal',
            'jabatanTujuan',
        ])
        ->where('karyawan_id', $karyawan->id)
        ->whereIn('jenis_pengajuan', [
            'pemindahan_jabatan',
            'peningkatan_skill',
            'kenaikan_jabatan',
        ])
        ->where('status', 'disetujui')
        ->orderBy('id')
        ->first();

    if ($pengajuanJabatan) {

        $jabatanAwal =
            $pengajuanJabatan->jabatanAsal?->nama_jabatan ?? '-';

        $jabatanTujuan =
            $pengajuanJabatan->jabatanTujuan?->nama_jabatan
            ?? $jabatanTujuan;

    } else {

        $rencana = \App\Models\RencanaAssessment::with('jabatanAsal')
            ->where('assessment_peserta_id', $peserta->id)
            ->where('karyawan_id', $karyawan->id)
            ->first();

        $waktuUjian =
            $peserta->waktu_mulai
            ?? $hasilAssessment->waktu_mulai
            ?? $hasilAssessment->tanggal_ujian;

        if ($rencana) {

            $jabatanAwal =
                $rencana->jabatanAsal?->nama_jabatan ?? '-';

        } elseif ($waktuUjian) {

            $waktuUjian = \Carbon\Carbon::parse($waktuUjian);

            $tanggalUjian = $waktuUjian->toDateString();

            $riwayatJabatan = $karyawan
                ->riwayatJabatans()
                ->with('jabatan')
                ->whereDate(
                    'tanggal_mulai',
                    '<=',
                    $tanggalUjian
                )
                ->where(
                    'created_at',
                    '<=',
                    $waktuUjian
                )
                ->where(function ($query) use ($tanggalUjian) {

                    $query->whereNull('tanggal_selesai')
                        ->orWhereDate(
                            'tanggal_selesai',
                            '>=',
                            $tanggalUjian
                        );

                })
                ->orderByDesc('tanggal_mulai')
                ->orderByDesc('created_at')
                ->orderByDesc('id')
                ->first();

            $jabatanAwal =
                $riwayatJabatan?->jabatan?->nama_jabatan ?? '-';
        }
    }

    /*
    |--------------------------------------------------------------------------
    | JENIS ASSESSMENT
    |--------------------------------------------------------------------------
    */

    $jenisAssessmentLabels = [
        'pemindahan_jabatan' => 'Pemindahan Jabatan',
        'peningkatan_skill' => 'Peningkatan Skill',
        'kenaikan_jabatan' => 'Kenaikan Jabatan',
    ];

    $jenisAssessment =
        $jenisAssessmentLabels[$assessment->jenis_assessment ?? '']
        ?? 'Assessment';

    $ujianPengembangan = isset(
        $jenisAssessmentLabels[$assessment->jenis_assessment ?? '']
    );

    /*
    |--------------------------------------------------------------------------
    | KATEGORI PENGETAHUAN
    |--------------------------------------------------------------------------
    */

    $kategoriLabels = [
        'peraturan_perusahaan' => 'PP',
        'pengoperasian_jabatan' => 'SOP',
        'keselamatan_kerja' => 'K3',
    ];

    $kategoriNama = [
        'peraturan_perusahaan' =>
            'PP - Peraturan Perusahaan',

        'pengoperasian_jabatan' =>
            'SOP - Prosedur Pengoperasian Jabatan',

        'keselamatan_kerja' =>
            'K3 - Keselamatan dan Kesehatan Kerja',
    ];

    /*
    |--------------------------------------------------------------------------
    | TIPE SOAL
    |--------------------------------------------------------------------------
    */

    $tipeLabels = [
        'pilihan_ganda' => 'Pilihan Ganda',
        'multi_jawaban' => 'Multi Jawaban',
        'benar_salah' => 'Benar/Salah',
    ];

    $normalisasiTipe = function ($tipe) {

        return match ($tipe) {

            'pilihan_tunggal', 'pg' => 'pilihan_ganda',

            'mj' => 'multi_jawaban',

            'bs', 'true_false' => 'benar_salah',

            default => $tipe,

        };

    };

    $urutanTipe = [
        'pilihan_ganda' => 1,
        'multi_jawaban' => 2,
        'benar_salah' => 3,
    ];

    $urutanKategori = [
        'peraturan_perusahaan' => 1,
        'pengoperasian_jabatan' => 2,
        'keselamatan_kerja' => 3,
    ];

    /*
    |--------------------------------------------------------------------------
    | URUTKAN SOAL
    |--------------------------------------------------------------------------
    */

    $soalTerurut = $soals
        ->sortBy(function ($soal) use (
            $normalisasiTipe,
            $urutanTipe
        ) {

            $tipe = $normalisasiTipe($soal->tipe_soal);

            return sprintf(
                '%02d-%08d',
                $urutanTipe[$tipe] ?? 99,
                $soal->pivot->nomor_soal ?? 9999
            );

        })
        ->values();

    /*
    |--------------------------------------------------------------------------
    | REKAP KESALAHAN
    |--------------------------------------------------------------------------
    */

    $rekapKesalahan = [];

    foreach ($kategoriLabels as $kategori => $label) {

        foreach ($tipeLabels as $tipe => $namaTipe) {

            $rekapKesalahan[$kategori][$tipe] = [
                'benar' => 0,
                'salah' => 0,
            ];

        }

    }

    /*
    |--------------------------------------------------------------------------
    | ANALISIS POIN PENGETAHUAN
    |--------------------------------------------------------------------------
    */

    $analisisPengetahuan = [];

    foreach ($kategoriNama as $kategori => $nama) {

        $soalKategori = $soals->where(
            'tipe_prosedur',
            $kategori
        );

        $poinMaksimal = 0;
        $poinPeserta = 0;

        foreach ($soalKategori as $soal) {

            $bobot = $assessment->nilaiPointUntukSoal($soal);

            $poinMaksimal += $bobot;

            $dipilih = $jawabans
                ->where('soal_id', $soal->id)
                ->pluck('pilihan_jawaban_id')
                ->filter(fn ($id) => $id !== null)
                ->map(fn ($id) => (string) $id)
                ->unique()
                ->sort()
                ->values()
                ->all();

            $kunci = $soal->pilihanJawabans
                ->where('is_benar', true)
                ->pluck('id')
                ->map(fn ($id) => (string) $id)
                ->unique()
                ->sort()
                ->values()
                ->all();

            $benar =
                count($dipilih) > 0
                && $dipilih === $kunci;

            if ($benar) {
                $poinPeserta += $bobot;
            }

            $tipe = $normalisasiTipe($soal->tipe_soal);

            if (isset($rekapKesalahan[$kategori][$tipe])) {

                $status = $benar ? 'benar' : 'salah';

                $rekapKesalahan[$kategori][$tipe][$status]++;

            }

        }

        $analisisPengetahuan[] = [
            'nama' => $nama,
            'maksimal' => $poinMaksimal,
            'peserta' => $poinPeserta,

            'persentase' => $poinMaksimal > 0
                ? ($poinPeserta / $poinMaksimal) * 100
                : 0,
        ];

    }

    /*
    |--------------------------------------------------------------------------
    | DETAIL KESALAHAN JAWABAN
    |--------------------------------------------------------------------------
    */

    $detailKesalahan = [];

    foreach ($soalTerurut as $soal) {

        $kategori = $soal->tipe_prosedur;

        $tipe = $normalisasiTipe($soal->tipe_soal);

        if (
            !isset($kategoriLabels[$kategori])
            || !isset($tipeLabels[$tipe])
        ) {
            continue;
        }

        $dipilih = $jawabans
            ->where('soal_id', $soal->id)
            ->pluck('pilihan_jawaban_id')
            ->filter(fn ($id) => $id !== null)
            ->map(fn ($id) => (string) $id)
            ->unique()
            ->sort()
            ->values()
            ->all();

        $kunci = $soal->pilihanJawabans
            ->where('is_benar', true)
            ->pluck('id')
            ->map(fn ($id) => (string) $id)
            ->unique()
            ->sort()
            ->values()
            ->all();

        if (
            count($dipilih) > 0
            && $dipilih === $kunci
        ) {
            continue;
        }

        $jawabanPeserta = $soal->pilihanJawabans
            ->filter(fn ($pilihan) => in_array(
                (string) $pilihan->id,
                $dipilih,
                true
            ))
            ->map(fn ($pilihan) =>
                $pilihan->kode . '. ' . $pilihan->teks_jawaban
            )
            ->values()
            ->all();

        $jawabanBenar = $soal->pilihanJawabans
            ->where('is_benar', true)
            ->map(fn ($pilihan) =>
                $pilihan->kode . '. ' . $pilihan->teks_jawaban
            )
            ->values()
            ->all();

        $grup = $tipe . '_' . $kategori;

        if (!isset($detailKesalahan[$grup])) {

            $detailKesalahan[$grup] = [
                'tipe' => $tipe,
                'kategori' => $kategori,

                'nama' =>
                    $tipeLabels[$tipe]
                    . ' - '
                    . $kategoriLabels[$kategori],

                'soal' => [],
            ];

        }

        $detailKesalahan[$grup]['soal'][] = [
            'nomor' => $soal->pivot->nomor_soal ?? '-',
            'pertanyaan' => $soal->pertanyaan,
            'dipilih' => $jawabanPeserta,
            'kunci' => $jawabanBenar,
        ];

    }

    $detailKesalahan = collect($detailKesalahan)
        ->sortBy(function ($item) use (
            $urutanTipe,
            $urutanKategori
        ) {

            return sprintf(
                '%02d-%02d',
                $urutanTipe[$item['tipe']] ?? 99,
                $urutanKategori[$item['kategori']] ?? 99
            );

        })
        ->values();

    $totalKesalahan = $detailKesalahan->sum(
        fn ($grup) => count($grup['soal'])
    );

    $totalDetailSoal = $soalTerurut
        ->filter(fn ($soal) =>
            isset($tipeLabels[
                $normalisasiTipe($soal->tipe_soal)
            ])
        )
        ->count();

    /*
    |--------------------------------------------------------------------------
    | KELAS TAILWIND
    |--------------------------------------------------------------------------
    */

    $sectionClass = 'box-border w-full min-w-0 max-w-full
        rounded-xl border border-[#e0e5df]
        bg-white p-4 sm:p-5';

    $sectionTitleClass = 'relative flex min-h-[46px]
        items-center rounded-lg bg-[#f4f6f3]
        py-3 pl-5 pr-4';

    $sectionLineClass = 'absolute bottom-2 left-0 top-2
        w-[5px] rounded-full bg-[#4c7b58]';

    $buttonClass = 'inline-flex h-10 shrink-0 cursor-pointer
        items-center justify-center gap-2 rounded-lg
        border px-4 text-sm font-semibold
        transition-colors duration-200';

    $greenButtonClass = 'border-[#4c7b58]
        bg-[#4c7b58] text-white
        hover:border-[#2c4a3e] hover:bg-[#2c4a3e]';

    $outlineButtonClass = 'border-[#dce3dc]
        bg-white text-[#304c3f]
        hover:border-[#4c7b58] hover:bg-[#f4f6f3]';

    $inputClass = 'box-border block h-10 min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3 text-sm text-gray-800
        outline-none placeholder:text-gray-400
        focus:border-[#4c7b58] focus:ring-2
        focus:ring-[#4c7b58]/15';

@endphp

<style>
    [hidden] {
        display: none !important;
    }

    @page {
        size: A4 portrait;
        margin: 12mm;
    }

    @media print {

        #hrd-sidebar,
        .sidebar,
        .topbar,
        .alert,
        .hasil-no-print {
            display: none !important;
        }

        html,
        body,
        #hrd-app,
        #hrd-app .main,
        #hrd-app .content {
            width: 100% !important;
            max-width: none !important;
            min-height: 0 !important;
            margin: 0 !important;
            padding: 0 !important;
            overflow: visible !important;
            background: white !important;
        }

        #detailHasilAssessmentPage {
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
        }

        .hasil-print-area {
            width: 100% !important;
            max-width: none !important;
            margin: 0 !important;
            padding: 0 !important;
            border: 0 !important;
            box-shadow: none !important;
        }

        .hasil-print-info {
            display: grid !important;
            grid-template-columns: repeat(2, minmax(0, 1fr)) !important;
        }

        .hasil-print-card {
            break-inside: avoid;
            page-break-inside: avoid;
        }

        * {
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
    }
</style>

<div id="detailHasilAssessmentPage"
     class="box-border w-full min-w-0 max-w-full space-y-5">

    {{-- =========================================
         INFORMASI UTAMA HASIL ASSESSMENT
    ========================================= --}}

    <section class="{{ $sectionClass }} hasil-print-area">

        {{-- TOMBOL AKSI --}}

        <div class="hasil-no-print mb-5 flex flex-wrap
                    items-center justify-end gap-2
                    border-b border-[#e8ece8] pb-4">

            <a href="{{ route('hrd.hasil-assessment.index') }}"
               class="{{ $buttonClass }} {{ $outlineButtonClass }}">

                Kembali

            </a>

            <a href="{{ route('hrd.hasil-assessment.pdf', $hasilAssessment) }}"
               class="{{ $buttonClass }} {{ $greenButtonClass }}">

                <svg aria-hidden="true"
                     class="h-4 w-4"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M12 3v12"/>
                    <path d="m7 10 5 5 5-5"/>
                    <path d="M5 17v4h14v-4"/>

                </svg>

                Download PDF

            </a>

            <button type="button"
                    onclick="window.print()"
                    class="{{ $buttonClass }} {{ $outlineButtonClass }}">

                <svg aria-hidden="true"
                     class="h-4 w-4"
                     viewBox="0 0 24 24"
                     fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <path d="M6 9V3h12v6"/>
                    <rect x="3" y="9" width="18" height="10" rx="2"/>
                    <path d="M6 15h12v6H6z"/>
                    <path d="M17 12h.01"/>

                </svg>

                Print

            </button>

        </div>

        {{-- =========================================
             INFORMASI ASSESSMENT DAN NILAI TES
        ========================================= --}}

        <div class="flex min-w-0 flex-wrap items-start
                    justify-between gap-5 border-b
                    border-[#e8ece8] pb-5">

            <div class="min-w-0 flex-1 basis-[280px]">

                <p class="mb-2 text-xs font-semibold uppercase
                          tracking-wide text-[#4c7b58]">

                    Laporan Hasil Assessment

                </p>

                <h2 class="text-xl font-bold leading-relaxed
                           text-[#304c3f] [overflow-wrap:anywhere]
                           sm:text-2xl">

                    {{ $assessment->nama_assessment }}

                </h2>

                <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">

                    <div>

                        <p class="text-xs text-gray-500">
                            Tanggal Ujian
                        </p>

                        <p class="mt-1.5 text-sm font-semibold text-gray-800">

                            {{ $hasilAssessment->tanggal_ujian
                                ? \Carbon\Carbon::parse(
                                    $hasilAssessment->tanggal_ujian
                                  )->format('d M Y H:i')
                                : '-' }}

                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-gray-500">
                            Jumlah Soal
                        </p>

                        <p class="mt-1.5 text-sm font-semibold text-gray-800">

                            {{ $soals->count() }} Soal

                        </p>

                    </div>

                    <div>

                        <p class="text-xs text-gray-500">
                            Jenis Assessment
                        </p>

                        <p class="mt-1.5 text-sm font-semibold text-gray-800">

                            {{ $jenisAssessment }}

                        </p>

                    </div>

                </div>

            </div>

            {{-- NILAI TES --}}

            <div class="w-full rounded-xl border p-4 text-center
                        sm:w-[170px]
                        {{ $isLulus
                            ? 'border-[#d3e3d6] bg-[#edf3ee]'
                            : 'border-red-200 bg-red-50' }}">

                <p class="text-xs font-semibold uppercase tracking-wide
                          {{ $isLulus
                              ? 'text-[#4c7b58]'
                              : 'text-red-700' }}">

                    Nilai Tes

                </p>

                <p class="mt-2 text-4xl font-bold tabular-nums
                          {{ $isLulus
                              ? 'text-[#2c4a3e]'
                              : 'text-red-800' }}">

                    {{ number_format($hasilAssessment->nilai_akhir, 2) }}

                </p>

                <p class="mt-2 text-xs text-gray-600">

                    Standar
                    {{ number_format($hasilAssessment->standar_nilai, 2) }}

                </p>

            </div>

        </div>

        {{-- =========================================
             STATUS PERUBAHAN OTOMATIS
        ========================================= --}}

        @if ($ujianPengembangan && $isLulus)

            @if ($pengajuanJabatan)

                <div class="hasil-no-print mt-4 rounded-lg
                            border border-[#d3e3d6]
                            bg-[#edf3ee] px-4 py-3">

                    <p class="text-sm font-semibold text-[#3b6649]">

                        Perubahan jabatan telah diterapkan

                    </p>

                    <p class="mt-1 text-xs text-[#304c3f]">

                        {{ $jabatanAwal }}
                        &rarr;
                        {{ $jabatanTujuan }}

                    </p>

                </div>

            @else

                <div class="hasil-no-print mt-4 rounded-lg
                            border border-[#E3B535]
                            bg-[#FDF6DF] px-4 py-3">

                    <p class="text-sm font-semibold text-[#806719]">

                        Hasil assessment lulus

                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-[#806719]">

                        Perubahan jabatan belum tercatat.
                        Periksa kesesuaian rencana assessment,
                        departemen, dan jabatan awal karyawan.

                    </p>

                </div>

            @endif

        @endif

        {{-- =========================================
             INFORMASI KARYAWAN DAN JABATAN
        ========================================= --}}

        <div class="hasil-print-info mt-5 grid min-w-0
                    grid-cols-1 gap-4 lg:grid-cols-2">

            {{-- INFORMASI KARYAWAN --}}

            <div class="hasil-print-card min-w-0 rounded-xl
                        border border-[#e0e5df] bg-white p-4">

                <div class="{{ $sectionTitleClass }}">

                    <span aria-hidden="true"
                          class="{{ $sectionLineClass }}"></span>

                    <h3 class="text-base font-bold text-[#304c3f]">

                        Informasi Karyawan

                    </h3>

                </div>

                <dl class="mt-3 divide-y divide-[#e8ece8]">

                    <div class="grid grid-cols-5 items-start gap-3 py-3">

                        <dt class="col-span-2 text-sm font-medium text-gray-500">

                            Nama Karyawan

                        </dt>

                        <dd class="col-span-3 min-w-0 text-sm font-semibold
                                   text-gray-800 [overflow-wrap:anywhere]">

                            {{ $karyawan->nama }}

                        </dd>

                    </div>

                    <div class="grid grid-cols-5 items-start gap-3 py-3">

                        <dt class="col-span-2 text-sm font-medium text-gray-500">

                            NIK

                        </dt>

                        <dd class="col-span-3 min-w-0 text-sm font-semibold
                                   text-gray-800 [overflow-wrap:anywhere]">

                            {{ $karyawan->nik }}

                        </dd>

                    </div>

                </dl>

            </div>

            {{-- INFORMASI JABATAN --}}

            <div class="hasil-print-card min-w-0 rounded-xl
                        border border-[#e0e5df] bg-white p-4">

                <div class="{{ $sectionTitleClass }}">

                    <span aria-hidden="true"
                          class="{{ $sectionLineClass }}"></span>

                    <h3 class="text-base font-bold text-[#304c3f]">

                        Informasi Jabatan

                    </h3>

                </div>

                <dl class="mt-3 divide-y divide-[#e8ece8]">

                    <div class="grid grid-cols-5 items-start gap-3 py-3">

                        <dt class="col-span-2 text-sm font-medium text-gray-500">

                            Jabatan Awal

                        </dt>

                        <dd class="col-span-3 min-w-0 text-sm font-semibold
                                   text-gray-800 [overflow-wrap:anywhere]">

                            {{ $jabatanAwal }}

                        </dd>

                    </div>

                    <div class="grid grid-cols-5 items-start gap-3 py-3">

                        <dt class="col-span-2 text-sm font-medium text-gray-500">

                            Jabatan Tujuan

                        </dt>

                        <dd class="col-span-3 min-w-0 text-sm font-semibold
                                   text-gray-800 [overflow-wrap:anywhere]">

                            {{ $jabatanTujuan }}

                        </dd>

                    </div>

                </dl>

            </div>

        </div>

    </section>

    {{-- =========================================
         ANALISIS KESALAHAN PER TIPE JAWABAN
    ========================================= --}}

    <section class="{{ $sectionClass }} hasil-no-print">

        <div class="{{ $sectionTitleClass }}">

            <span aria-hidden="true"
                  class="{{ $sectionLineClass }}"></span>

            <h2 class="text-base font-bold text-[#304c3f]">

                Analisis Kesalahan per Tipe Jawaban

            </h2>

        </div>

        <p class="mt-3 text-sm leading-relaxed text-gray-500">

            Jumlah jawaban benar dan salah berdasarkan kategori PP, SOP, dan K3.

        </p>

        <div class="mt-4 w-full overflow-x-auto">

            <table class="w-full min-w-[600px] border-collapse text-sm">

                <thead class="bg-[#f4f6f3]">

                    <tr>

                        <th class="border border-[#e0e5df] px-4 py-3
                                   text-left text-xs font-bold text-[#304c3f]">

                            Kategori

                        </th>

                        @foreach ($tipeLabels as $tipe => $label)

                            <th class="border border-[#e0e5df] px-4 py-3
                                       text-center text-xs font-bold text-[#304c3f]">

                                {{ $label }}

                            </th>

                        @endforeach

                    </tr>

                </thead>

                <tbody>

                    @foreach ($kategoriLabels as $kategori => $nama)

                        <tr class="hover:bg-[#fafbf9]">

                            <td class="border border-[#e0e5df]
                                       px-4 py-4 font-semibold text-[#304c3f]">

                                {{ $nama }}

                            </td>

                            @foreach ($tipeLabels as $tipe => $label)

                                @php
                                    $rekap = $rekapKesalahan[$kategori][$tipe];
                                @endphp

                                <td class="border border-[#e0e5df] px-4 py-4 text-center">

                                    <div class="text-xs font-semibold text-[#4c7b58]">

                                        {{ $rekap['benar'] }} Benar

                                    </div>

                                    <div class="mt-1 text-xs font-semibold
                                                {{ $rekap['salah'] > 0
                                                    ? 'text-red-700'
                                                    : 'text-gray-500' }}">

                                        {{ $rekap['salah'] }} Salah

                                    </div>

                                </td>

                            @endforeach

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </section>

    {{-- =========================================
         ANALISIS POIN PENGETAHUAN
    ========================================= --}}

    <section class="{{ $sectionClass }} hasil-no-print">

        <div class="{{ $sectionTitleClass }}">

            <span aria-hidden="true"
                  class="{{ $sectionLineClass }}"></span>

            <h2 class="text-base font-bold text-[#304c3f]">

                Analisis Poin Pengetahuan

            </h2>

        </div>

        <p class="mt-3 text-sm leading-relaxed text-gray-500">

            Rincian pencapaian poin berdasarkan kategori pengetahuan.

        </p>

        <div class="mt-4 w-full overflow-x-auto">

            <table class="w-full min-w-[620px] border-collapse text-sm">

                <thead class="bg-[#f4f6f3]">

                    <tr>

                        <th class="border border-[#e0e5df] px-4 py-3
                                   text-left text-xs font-bold text-[#304c3f]">

                            Kategori Pengetahuan

                        </th>

                        <th class="border border-[#e0e5df] px-4 py-3
                                   text-center text-xs font-bold text-[#304c3f]">

                            Poin Maksimal

                        </th>

                        <th class="border border-[#e0e5df] px-4 py-3
                                   text-center text-xs font-bold text-[#304c3f]">

                            Poin Peserta

                        </th>

                        <th class="border border-[#e0e5df] px-4 py-3
                                   text-center text-xs font-bold text-[#304c3f]">

                            Persentase

                        </th>

                    </tr>

                </thead>

                <tbody>

                    @foreach ($analisisPengetahuan as $item)

                        <tr class="hover:bg-[#fafbf9]">

                            <td class="border border-[#e0e5df] px-4 py-4
                                       font-medium text-gray-700">

                                {{ $item['nama'] }}

                            </td>

                            <td class="border border-[#e0e5df] px-4 py-4
                                       text-center tabular-nums text-gray-700">

                                {{ number_format($item['maksimal'], 2) }}

                            </td>

                            <td class="border border-[#e0e5df] px-4 py-4
                                       text-center font-semibold tabular-nums
                                       text-[#304c3f]">

                                {{ number_format($item['peserta'], 2) }}

                            </td>

                            <td class="border border-[#e0e5df] px-4 py-4
                                       text-center font-semibold tabular-nums
                                       text-[#304c3f]">

                                {{ number_format($item['persentase'], 2) }}%

                            </td>

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

    </section>

    {{-- =========================================
         DETAIL KESALAHAN JAWABAN
    ========================================= --}}

    <section class="{{ $sectionClass }} hasil-no-print">

        <div class="{{ $sectionTitleClass }}">

            <span aria-hidden="true"
                  class="{{ $sectionLineClass }}"></span>

            <h2 class="text-base font-bold text-[#304c3f]">

                Detail Kesalahan Jawaban

            </h2>

        </div>

        <p class="mt-3 text-sm leading-relaxed text-gray-500">

            Jumlah soal yang dijawab salah atau tidak dijawab:
            <strong class="text-[#304c3f]">{{ $totalKesalahan }}</strong>.

        </p>

        <div class="mt-4 space-y-4">

            @forelse ($detailKesalahan as $grup)

                <div class="overflow-hidden rounded-xl
                            border border-[#e0e5df]">

                    <div class="flex flex-wrap items-center
                                justify-between gap-2
                                bg-[#f4f6f3] px-4 py-3">

                        <h3 class="text-sm font-bold text-[#304c3f]">

                            {{ $grup['nama'] }}

                        </h3>

                        <span class="rounded-md border border-red-200
                                     bg-red-50 px-3 py-1
                                     text-xs font-semibold text-red-700">

                            {{ count($grup['soal']) }} Salah

                        </span>

                    </div>

                    <div class="divide-y divide-[#e8ece8]">

                        @foreach ($grup['soal'] as $item)

                            <article class="space-y-3 p-4">

                                <p class="text-sm font-bold text-[#304c3f]">

                                    Soal No. {{ $item['nomor'] }}

                                </p>

                                <p class="whitespace-pre-line text-sm
                                          leading-6 text-gray-800">

                                    {{ $item['pertanyaan'] }}

                                </p>

                                <div>

                                    <p class="text-xs font-semibold text-gray-500">

                                        Jawaban Karyawan

                                    </p>

                                    @forelse ($item['dipilih'] as $jawaban)

                                        <p class="mt-1 text-sm text-red-700">

                                            {{ $jawaban }}

                                        </p>

                                    @empty

                                        <p class="mt-1 text-sm text-gray-500">

                                            Tidak Dijawab

                                        </p>

                                    @endforelse

                                </div>

                                <div>

                                    <p class="text-xs font-semibold text-gray-500">

                                        Kunci Jawaban

                                    </p>

                                    @forelse ($item['kunci'] as $jawaban)

                                        <p class="mt-1 text-sm font-medium
                                                  text-[#3b6649]">

                                            {{ $jawaban }}

                                        </p>

                                    @empty

                                        <p class="mt-1 text-sm text-gray-500">

                                            Kunci jawaban tidak tersedia.

                                        </p>

                                    @endforelse

                                </div>

                            </article>

                        @endforeach

                    </div>

                </div>

            @empty

                <div class="rounded-lg border border-[#e0e5df]
                            bg-[#fafbf9] px-4 py-6 text-center">

                    <p class="text-sm text-gray-500">

                        Tidak ada kesalahan jawaban pada kategori yang dianalisis.

                    </p>

                </div>

            @endforelse

        </div>

    </section>

    {{-- =========================================
         DETAIL SELURUH JAWABAN
    ========================================= --}}

    <section class="{{ $sectionClass }} hasil-no-print">

        <div class="flex min-w-0 flex-wrap items-center
                    justify-between gap-3">

            <div class="{{ $sectionTitleClass }}">

                <span aria-hidden="true"
                      class="{{ $sectionLineClass }}"></span>

                <h2 class="text-base font-bold text-[#304c3f]">

                    Detail Jawaban

                </h2>

            </div>

            <div class="flex min-w-0 flex-wrap items-center gap-2">

                {{-- PENCARIAN SOAL --}}

                <input type="search"
                       id="searchDetailJawaban"
                       placeholder="Cari soal..."
                       aria-label="Cari nomor atau pertanyaan soal"
                       autocomplete="off"
                       class="{{ $inputClass }} w-[200px]">

                {{-- FILTER TIPE --}}

                <select id="filterTipeSoal"
                        aria-label="Filter tipe soal"
                        class="{{ $inputClass }} w-[145px] cursor-pointer">

                    <option value="">Semua Tipe</option>

                    @foreach ($tipeLabels as $tipe => $label)

                        <option value="{{ $tipe }}">

                            {{ $label }}

                        </option>

                    @endforeach

                </select>

                {{-- FILTER STATUS --}}

                <select id="filterStatusJawaban"
                        aria-label="Filter status jawaban"
                        class="{{ $inputClass }} w-[140px] cursor-pointer">

                    <option value="">Semua Status</option>

                    <option value="benar">Benar</option>

                    <option value="salah">Salah</option>

                    <option value="tidak_dijawab">Tidak Dijawab</option>

                </select>

                <button type="button"
                        id="resetDetailJawaban"
                        class="{{ $buttonClass }} {{ $outlineButtonClass }}">

                    Reset

                </button>

            </div>

        </div>

        <div class="mb-4 mt-4 flex flex-wrap items-center
                    justify-between gap-2">

            <p class="text-sm text-gray-500">

                Seluruh soal dan jawaban peserta berdasarkan tipe soal.

            </p>

            <span id="jumlahDetailJawaban"
                  role="status"
                  aria-live="polite"
                  class="rounded-md bg-[#e8eee9] px-3 py-1.5
                         text-xs font-semibold text-[#304c3f]">

                {{ $totalDetailSoal }} Soal

            </span>

        </div>

        <div id="detailJawabanContainer" class="space-y-6">

            @foreach ($tipeLabels as $kodeTipe => $namaTipe)

                @php
                    $soalTipe = $soalTerurut->filter(
                        fn ($soal) =>
                            $normalisasiTipe($soal->tipe_soal) === $kodeTipe
                    );
                @endphp

                @if ($soalTipe->isNotEmpty())

                    <section data-grup-tipe class="space-y-3">

                        <div class="{{ $sectionTitleClass }}">

                            <span aria-hidden="true"
                                  class="{{ $sectionLineClass }}"></span>

                            <h3 class="text-sm font-bold text-[#304c3f]">

                                {{ $namaTipe }}

                            </h3>

                        </div>

                        @foreach ($soalTipe as $soal)

                            @php
                                $pilihanDipilih = $jawabans
                                    ->where('soal_id', $soal->id)
                                    ->pluck('pilihan_jawaban_id')
                                    ->filter(fn ($id) => $id !== null)
                                    ->map(fn ($id) => (string) $id)
                                    ->unique()
                                    ->sort()
                                    ->values()
                                    ->all();

                                $pilihanBenar = $soal->pilihanJawabans
                                    ->where('is_benar', true)
                                    ->pluck('id')
                                    ->map(fn ($id) => (string) $id)
                                    ->unique()
                                    ->sort()
                                    ->values()
                                    ->all();

                                $tidakDijawab = empty($pilihanDipilih);

                                $jawabanBenar =
                                    !$tidakDijawab
                                    && $pilihanDipilih === $pilihanBenar;

                                $nomorSoal =
                                    $soal->pivot->nomor_soal
                                    ?? $loop->iteration;

                                $statusJawaban = $tidakDijawab
                                    ? 'tidak_dijawab'
                                    : ($jawabanBenar ? 'benar' : 'salah');
                            @endphp

                            <article
                                data-detail-soal
                                data-nomor="{{ $nomorSoal }}"
                                data-pertanyaan="{{ $soal->pertanyaan }}"
                                data-tipe="{{ $kodeTipe }}"
                                data-status="{{ $statusJawaban }}"
                                class="overflow-hidden rounded-lg
                                       border border-[#e0e5df] bg-white">

                                <div class="flex flex-wrap items-center
                                            justify-between gap-3
                                            border-b border-[#e8ece8]
                                            bg-[#fafbf9] px-4 py-3">

                                    <div>

                                        <p class="text-sm font-bold text-[#304c3f]">

                                            Soal No. {{ $nomorSoal }}

                                        </p>

                                        <p class="mt-1 text-xs text-gray-500">

                                            {{ $kategoriLabels[$soal->tipe_prosedur]
                                                ?? $soal->tipe_prosedur
                                                ?? '-' }}

                                        </p>

                                    </div>

                                    <span class="rounded-md border
                                                 px-3 py-1 text-xs font-semibold
                                                 {{ $jawabanBenar
                                                     ? 'border-[#d3e3d6] bg-[#edf3ee] text-[#4c7b58]'
                                                     : 'border-red-200 bg-red-50 text-red-700' }}">

                                        {{ $tidakDijawab
                                            ? 'Tidak Dijawab'
                                            : ($jawabanBenar ? 'Benar' : 'Salah') }}

                                    </span>

                                </div>

                                <div class="space-y-3 p-4">

                                    <p class="whitespace-pre-line text-sm
                                              font-medium leading-6 text-gray-800">

                                        {{ $soal->pertanyaan }}

                                    </p>

                                    @foreach ($soal->pilihanJawabans as $pilihan)

                                        @php
                                            $dipilih = in_array(
                                                (string) $pilihan->id,
                                                $pilihanDipilih,
                                                true
                                            );
                                        @endphp

                                        <div class="rounded-lg border px-4 py-3
                                                    {{ $pilihan->is_benar
                                                        ? 'border-[#d3e3d6] bg-[#edf3ee]'
                                                        : ($dipilih
                                                            ? 'border-red-200 bg-red-50'
                                                            : 'border-[#e0e5df] bg-white') }}">

                                            <div class="flex flex-wrap items-start
                                                        justify-between gap-2">

                                                <p class="min-w-0 flex-1 text-sm
                                                          leading-relaxed text-gray-800">

                                                    <strong>

                                                        {{ $pilihan->kode }}.

                                                    </strong>

                                                    {{ $pilihan->teks_jawaban }}

                                                </p>

                                                <div class="flex flex-wrap gap-2">

                                                    @if ($dipilih)

                                                        <span class="rounded-md
                                                                     border border-[#c9d4df]
                                                                     bg-white px-2 py-1
                                                                     text-xs text-gray-600">

                                                            Dipilih

                                                        </span>

                                                    @endif

                                                    @if ($pilihan->is_benar)

                                                        <span class="rounded-md
                                                                     border border-[#d3e3d6]
                                                                     bg-[#edf3ee] px-2 py-1
                                                                     text-xs font-semibold
                                                                     text-[#4c7b58]">

                                                            Kunci Jawaban

                                                        </span>

                                                    @endif

                                                </div>

                                            </div>

                                        </div>

                                    @endforeach

                                    @if ($tidakDijawab)

                                        <p class="text-xs text-gray-500">

                                            Karyawan tidak memilih jawaban pada soal ini.

                                        </p>

                                    @endif

                                </div>

                            </article>

                        @endforeach

                    </section>

                @endif

            @endforeach

        </div>

        <div id="detailJawabanEmpty"
             @if ($totalDetailSoal > 0) hidden @endif
             class="mt-4 rounded-lg border border-dashed
                    border-[#e0e5df] bg-[#fafbf9] px-5 py-8 text-center">

            <p class="text-sm font-semibold text-gray-700">

                Soal tidak ditemukan

            </p>

            <p class="mt-1 text-xs text-gray-500">

                Tidak ada soal yang sesuai dengan pencarian atau filter.

            </p>

            <button type="button"
                    id="resetDetailJawabanEmpty"
                    class="mt-3 text-sm font-semibold text-[#4c7b58]
                           hover:text-[#2c4a3e] hover:underline">

                Reset Pencarian

            </button>

        </div>

    </section>

</div>

{{-- =========================================
     LIVE FILTER DETAIL JAWABAN
========================================= --}}

<script>
(() => {

    const container = document.getElementById('detailJawabanContainer');

    const searchInput = document.getElementById('searchDetailJawaban');

    const tipeInput = document.getElementById('filterTipeSoal');

    const statusInput = document.getElementById('filterStatusJawaban');

    const resetButton = document.getElementById('resetDetailJawaban');

    const resetEmpty = document.getElementById('resetDetailJawabanEmpty');

    const jumlah = document.getElementById('jumlahDetailJawaban');

    const empty = document.getElementById('detailJawabanEmpty');

    if (
        !container ||
        !searchInput ||
        !tipeInput ||
        !statusInput ||
        !resetButton ||
        !jumlah ||
        !empty
    ) {
        return;
    }

    const cards = Array.from(
        container.querySelectorAll('[data-detail-soal]')
    );

    const groups = Array.from(
        container.querySelectorAll('[data-grup-tipe]')
    );

    const filterJawaban = () => {

        const search = searchInput.value
            .trim()
            .toLowerCase();

        const tipe = tipeInput.value;

        const status = statusInput.value;

        let visibleCount = 0;

        cards.forEach(card => {

            const nomor = String(card.dataset.nomor ?? '')
                .toLowerCase();

            const pertanyaan = String(
                card.dataset.pertanyaan ?? ''
            ).toLowerCase();

            const cocokSearch =
                !search ||
                nomor.includes(search) ||
                pertanyaan.includes(search);

            const cocokTipe =
                !tipe ||
                card.dataset.tipe === tipe;

            const cocokStatus =
                !status ||
                card.dataset.status === status;

            const tampil =
                cocokSearch &&
                cocokTipe &&
                cocokStatus;

            card.hidden = !tampil;

            if (tampil) {
                visibleCount++;
            }

        });

        groups.forEach(group => {

            const groupCards = Array.from(
                group.querySelectorAll('[data-detail-soal]')
            );

            group.hidden = !groupCards.some(
                card => !card.hidden
            );

        });

        jumlah.textContent = `${visibleCount} Soal`;

        empty.hidden = visibleCount > 0;

    };

    const resetFilter = () => {

        searchInput.value = '';

        tipeInput.value = '';

        statusInput.value = '';

        filterJawaban();

    };

    searchInput.addEventListener(
        'input',
        filterJawaban
    );

    tipeInput.addEventListener(
        'change',
        filterJawaban
    );

    statusInput.addEventListener(
        'change',
        filterJawaban
    );

    resetButton.addEventListener(
        'click',
        resetFilter
    );

    resetEmpty?.addEventListener(
        'click',
        resetFilter
    );

    filterJawaban();

})();
</script>

@endsection