
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">

    <title>Laporan Hasil Assessment</title>

    <style>
        @page {
            size: A4 portrait;
            margin: 15mm;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 10px;
            line-height: 1.5;
            color: #374151;
            margin: 0;
            padding: 0;
        }

        /* ==========================================
           HEADER LAPORAN
        ========================================== */

        .header {
            border: 1px solid #dce8df;
            background-color: #f1f7f2;
            padding: 16px;
            margin-bottom: 15px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            padding: 0;
            border: none;
            vertical-align: middle;
        }

        .eyebrow {
            color: #4a7c59;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 0 0 7px;
        }

        .assessment-title {
            color: #2c4a3e;
            font-size: 18px;
            font-weight: bold;
            line-height: 1.4;
            margin: 0 0 10px;
        }

        .header-meta {
            font-size: 9px;
            color: #6b7280;
            margin: 5px 0;
        }

        .header-meta strong {
            color: #374151;
        }

        /* ==========================================
           NILAI TES
        ========================================== */

        .score-box {
            width: 135px;
            padding: 12px;
            border: 1px solid #dce8df;
            text-align: center;
            background-color: white;
        }

        .score-pass {
            background-color: #f0fdf4;
            border-color: #bbf7d0;
        }

        .score-fail {
            background-color: #fef2f2;
            border-color: #fecaca;
        }

        .score-label {
            font-size: 9px;
            font-weight: bold;
            color: #6b7280;
            margin-bottom: 5px;
        }

        .score-value {
            font-size: 26px;
            font-weight: bold;
            line-height: 1.2;
        }

        .score-pass .score-value {
            color: #4c7b58;
        }

        .score-fail .score-value {
            color: #b91c1c;
        }

        .score-standard {
            font-size: 9px;
            color: #6b7280;
            margin-top: 6px;
        }

        .score-status {
            font-size: 9px;
            font-weight: bold;
            margin-top: 6px;
        }

        .score-pass .score-status {
            color: #4c7b58;
        }

        .score-fail .score-status {
            color: #b91c1c;
        }

        /* ==========================================
           INFORMASI KARYAWAN DAN JABATAN
        ========================================== */

        .cards {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 18px;
        }

        .cards > tbody > tr > td {
            width: 50%;
            vertical-align: top;
            padding: 0 5px;
        }

        .cards > tbody > tr > td:first-child {
            padding-left: 0;
        }

        .cards > tbody > tr > td:last-child {
            padding-right: 0;
        }

        .card {
            border: 1px solid #e5e7eb;
            padding: 12px;
            min-height: 115px;
        }

        .section-heading {
            color: #2c4a3e;
            background-color: #edf5ef;
            border-left: 4px solid #4a7c59;
            font-size: 11px;
            font-weight: bold;
            padding: 8px 10px;
            margin-bottom: 12px;
        }

        .field-label {
            font-size: 9px;
            color: #6b7280;
            margin-bottom: 4px;
        }

        .field-value {
            font-size: 10px;
            font-weight: bold;
            color: #1f2937;
            line-height: 1.5;
            word-wrap: break-word;
        }

        .separator {
            border: 0;
            border-top: 1px solid #e5e7eb;
            margin: 10px 0;
        }

        /* ==========================================
           BAGIAN ANALISIS
        ========================================== */

        .analysis-section {
            margin-top: 16px;
        }

        .analysis-title {
            color: #2c4a3e;
            background-color: #edf5ef;
            border-left: 4px solid #4a7c59;
            padding: 9px 11px;
            font-size: 11px;
            font-weight: bold;
            margin-bottom: 9px;
        }

        .analysis-description {
            font-size: 9px;
            color: #6b7280;
            margin: 0 0 10px;
        }

        /* ==========================================
           TABEL ANALISIS
        ========================================== */

        .analysis-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            border: 1px solid #e0e5df;
            font-size: 9px;
        }

        .analysis-table thead {
            display: table-header-group;
        }

        .analysis-table th {
            background-color: #f4f6f3;
            color: #304c3f;
            font-weight: bold;
            padding: 9px 6px;
            border-bottom: 1px solid #dfe5df;
            text-align: center;
            vertical-align: middle;
        }

        .analysis-table td {
            color: #374151;
            padding: 9px 6px;
            border-bottom: 1px solid #e8ece8;
            text-align: center;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .analysis-table tr {
            page-break-inside: avoid;
        }

        .analysis-table .left {
            text-align: left;
        }

        .category-label {
            color: #304c3f;
            font-weight: bold;
        }

        .correct {
            color: #4c7b58;
            font-weight: bold;
        }

        .incorrect {
            color: #b91c1c;
            font-weight: bold;
        }

        .neutral {
            color: #6b7280;
            font-weight: normal;
        }

        .point-value {
            color: #304c3f;
            font-weight: bold;
        }

        .total-row td {
            background-color: #f4f6f3;
            font-weight: bold;
            border-top: 1px solid #dfe5df;
        }

        .small-note {
            margin-top: 8px;
            font-size: 8px;
            color: #6b7280;
        }

        /* ==========================================
           PENGATURAN HALAMAN
        ========================================== */

        .keep-together {
            page-break-inside: avoid;
        }

        .analysis-title {
            page-break-after: avoid;
        }

    </style>
</head>

<body>

@php

    /*
    |--------------------------------------------------------------------------
    | DATA UTAMA HASIL ASSESSMENT
    |--------------------------------------------------------------------------
    */

    $peserta = $hasilAssessment->assessmentPeserta;

    $karyawan = $peserta->karyawan;

    $assessment = $peserta->assessment;

    $jawabans = $peserta->jawabans;

    $soals = $assessment->soals;

    $isLulus = $hasilAssessment->status === 'lulus';

    $jabatanAwal = $karyawan->jabatan?->nama_jabatan ?? '-';

    $jabatanTujuan = $assessment->jabatan?->nama_jabatan ?? '-';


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
    | TIPE JAWABAN
    |--------------------------------------------------------------------------
    */

    $tipeLabels = [
        'pilihan_ganda' => 'Pilihan Ganda',
        'multi_jawaban' => 'Multi Jawaban',
        'benar_salah' => 'Benar/Salah',
    ];


    /*
    |--------------------------------------------------------------------------
    | NORMALISASI TIPE SOAL
    |--------------------------------------------------------------------------
    */

    $normalisasiTipe = function ($tipe) {

        return match ($tipe) {

            'pilihan_tunggal', 'pg'
                => 'pilihan_ganda',

            'mj'
                => 'multi_jawaban',

            'bs', 'true_false'
                => 'benar_salah',

            default => $tipe,
        };
    };


    /*
    |--------------------------------------------------------------------------
    | REKAP KESALAHAN PER TIPE JAWABAN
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

            /*
            | Bobot soal menggunakan metode
            | yang sudah ada pada model Assessment.
            */

            $bobot = $assessment->nilaiPointUntukSoal($soal);

            $poinMaksimal += $bobot;


            /*
            | Ambil jawaban peserta.
            */

            $dipilih = $jawabans
                ->where('soal_id', $soal->id)
                ->pluck('pilihan_jawaban_id')
                ->filter(fn ($id) => $id !== null)
                ->map(fn ($id) => (string) $id)
                ->unique()
                ->sort()
                ->values()
                ->all();


            /*
            | Ambil kunci jawaban.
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
            | Sama dengan logika show.blade.php.
            | Jawaban benar jika pilihan peserta
            | sama persis dengan kunci jawaban.
            */

            $benar = count($dipilih) > 0
                && $dipilih === $kunci;


            /*
            | Tambahkan bobot bila benar.
            */

            if ($benar) {

                $poinPeserta += $bobot;
            }


            /*
            | Hitung jumlah benar dan salah
            | berdasarkan tipe soal.
            */

            $tipe = $normalisasiTipe(
                $soal->tipe_soal
            );

            if (
                isset(
                    $rekapKesalahan[$kategori][$tipe]
                )
            ) {

                $status = $benar
                    ? 'benar'
                    : 'salah';

                $rekapKesalahan[$kategori][$tipe][$status]++;
            }

        }


        /*
        | Simpan hasil analisis kategori.
        */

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
    | TOTAL POIN SELURUH KATEGORI
    |--------------------------------------------------------------------------
    */

    $totalPoinMaksimal = collect($analisisPengetahuan)
        ->sum('maksimal');

    $totalPoinPeserta = collect($analisisPengetahuan)
        ->sum('peserta');

    $totalPersentase = $totalPoinMaksimal > 0
        ? ($totalPoinPeserta / $totalPoinMaksimal) * 100
        : 0;

@endphp


{{-- ==========================================
     HEADER LAPORAN
========================================== --}}

<div class="header">

    <table class="header-table">

        <tr>

            <td style="padding-right: 14px;">

                <p class="eyebrow">
                    Laporan Hasil Assessment
                </p>

                <h1 class="assessment-title">
                    {{ $assessment->nama_assessment }}
                </h1>

                <p class="header-meta">

                    Tanggal Ujian:

                    <strong>
                        {{ $hasilAssessment->tanggal_ujian?->format('d M Y H:i') ?? '-' }}
                    </strong>

                </p>

                <p class="header-meta">

                    Jumlah Soal:

                    <strong>
                        {{ $soals->count() }}
                    </strong>

                </p>

            </td>


            <td style="width: 140px;">

                <div class="score-box {{ $isLulus ? 'score-pass' : 'score-fail' }}">

                    <div class="score-label">
                        NILAI TES
                    </div>

                    <div class="score-value">

                        {{ number_format(
                            $hasilAssessment->nilai_akhir,
                            2
                        ) }}

                    </div>

                    <div class="score-standard">

                        Standar:

                        {{ number_format(
                            $hasilAssessment->standar_nilai,
                            2
                        ) }}

                    </div>

                    <div class="score-status">

                        {{ $isLulus ? 'Lulus' : 'Tidak Lulus' }}

                    </div>

                </div>

            </td>

        </tr>

    </table>

</div>


{{-- ==========================================
     INFORMASI KARYAWAN DAN JABATAN
========================================== --}}

<table class="cards">

    <tr>

        {{-- INFORMASI KARYAWAN --}}

        <td>

            <div class="card">

                <div class="section-heading">
                    Informasi Karyawan
                </div>


                <div class="field-label">
                    Nama Karyawan
                </div>

                <div class="field-value">
                    {{ $karyawan->nama }}
                </div>


                <hr class="separator">


                <div class="field-label">
                    NIK
                </div>

                <div class="field-value">
                    {{ $karyawan->nik }}
                </div>

            </div>

        </td>


        {{-- INFORMASI JABATAN --}}

        <td>

            <div class="card">

                <div class="section-heading">
                    Informasi Jabatan
                </div>


                <div class="field-label">
                    Jabatan Awal
                </div>

                <div class="field-value">
                    {{ $jabatanAwal }}
                </div>


                <hr class="separator">


                <div class="field-label">
                    Jabatan Tujuan
                </div>

                <div
                    class="field-value"
                    style="color: #2c4a3e;"
                >
                    {{ $jabatanTujuan }}
                </div>

            </div>

        </td>

    </tr>

</table>


{{-- ==========================================
     ANALISIS KESALAHAN PER TIPE JAWABAN
========================================== --}}

<div class="analysis-section">

    <div class="analysis-title">
        Analisis Kesalahan per Tipe Jawaban
    </div>

    <p class="analysis-description">

        Jumlah jawaban benar dan salah berdasarkan
        kategori PP, SOP, dan K3.

    </p>


    <table class="analysis-table">

        <thead>

            <tr>

                <th
                    class="left"
                    style="width: 16%;"
                >
                    Kategori
                </th>

                @foreach ($tipeLabels as $tipe => $label)

                    <th style="width: 28%;">

                        {{ $label }}

                    </th>

                @endforeach

            </tr>

        </thead>


        <tbody>

            @foreach ($kategoriLabels as $kategori => $nama)

                <tr>

                    <td class="left">

                        <span class="category-label">
                            {{ $nama }}
                        </span>

                    </td>


                    @foreach ($tipeLabels as $tipe => $label)

                        @php

                            $rekap = $rekapKesalahan[$kategori][$tipe];

                        @endphp

                        <td>

                            <div class="correct">

                                {{ $rekap['benar'] }} Benar

                            </div>


                            <div
                                style="margin-top: 4px;"
                                class="{{ $rekap['salah'] > 0 ? 'incorrect' : 'neutral' }}"
                            >

                                {{ $rekap['salah'] }} Salah

                            </div>

                        </td>

                    @endforeach

                </tr>

            @endforeach

        </tbody>

    </table>

</div>


{{-- ==========================================
     ANALISIS POIN PENGETAHUAN
========================================== --}}

<div class="analysis-section">

    <div class="analysis-title">
        Analisis Poin Pengetahuan
    </div>

    <p class="analysis-description">

        Rincian pencapaian poin berdasarkan
        kategori pengetahuan.

    </p>


    <table class="analysis-table">

        <thead>

            <tr>

                <th
                    class="left"
                    style="width: 42%;"
                >
                    Kategori Pengetahuan
                </th>

                <th style="width: 19%;">
                    Poin Maksimal
                </th>

                <th style="width: 19%;">
                    Poin Peserta
                </th>

                <th style="width: 20%;">
                    Persentase
                </th>

            </tr>

        </thead>


        <tbody>

            @foreach ($analisisPengetahuan as $item)

                <tr>

                    <td class="left">

                        {{ $item['nama'] }}

                    </td>


                    <td>

                        {{ number_format(
                            $item['maksimal'],
                            2
                        ) }}

                    </td>


                    <td>

                        <span class="point-value">

                            {{ number_format(
                                $item['peserta'],
                                2
                            ) }}

                        </span>

                    </td>


                    <td>

                        <span class="point-value">

                            {{ number_format(
                                $item['persentase'],
                                2
                            ) }}%

                        </span>

                    </td>

                </tr>

            @endforeach


            {{-- TOTAL SELURUH KATEGORI --}}

            <tr class="total-row">

                <td class="left">

                    Total

                </td>


                <td>

                    {{ number_format(
                        $totalPoinMaksimal,
                        2
                    ) }}

                </td>


                <td>

                    {{ number_format(
                        $totalPoinPeserta,
                        2
                    ) }}

                </td>


                <td>

                    {{ number_format(
                        $totalPersentase,
                        2
                    ) }}%

                </td>

            </tr>

        </tbody>

    </table>


    <p class="small-note">

        Persentase dihitung berdasarkan perbandingan
        poin peserta dengan poin maksimal setiap kategori.

    </p>

</div>

</body>
</html>
