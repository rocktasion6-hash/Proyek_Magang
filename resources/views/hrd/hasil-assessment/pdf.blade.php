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
            font-size: 11px;
            line-height: 1.5;
            color: #374151;
            background: #ffffff;
            margin: 0;
            padding: 0;
        }

        /* ========================================
           HEADER LAPORAN
        ======================================== */

        .header {
            border: 1px solid #dce8df;
            background: #f4f6f3;
            padding: 16px;
            margin-bottom: 14px;
            border-radius: 8px;
            page-break-inside: avoid;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .header-table td {
            border: 0;
            padding: 0;
            vertical-align: middle;
        }

        .header-info {
            padding-right: 15px !important;
        }

        .header-score {
            width: 145px;
        }

        .eyebrow {
            color: #4c7b58;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            margin: 0 0 7px;
        }

        .assessment-title {
            color: #2c4a3e;
            font-size: 19px;
            font-weight: bold;
            line-height: 1.4;
            word-wrap: break-word;
            margin: 0 0 12px;
        }

        .header-detail {
            margin-top: 5px;
            color: #6b7280;
            font-size: 10px;
        }

        .header-detail strong {
            color: #374151;
        }

        /* ========================================
           CARD NILAI TES
        ======================================== */

        .score-box {
            padding: 12px;
            border: 1px solid;
            border-radius: 7px;
            text-align: center;
        }

        .score-pass {
            background: #edf3ee;
            border-color: #d3e3d6;
        }

        .score-fail {
            background: #fef2f2;
            border-color: #fecaca;
        }

        .score-label {
            font-size: 9px;
            color: #6b7280;
            font-weight: bold;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .score-value {
            font-size: 28px;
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
            font-size: 10px;
            color: #6b7280;
            margin-top: 7px;
        }

        .score-standard strong {
            color: #374151;
        }

        .score-status {
            font-size: 10px;
            font-weight: bold;
            padding: 4px 10px;
            margin-top: 8px;
            border-radius: 4px;
            display: inline-block;
        }

        .status-pass {
            background: #4c7b58;
            color: #ffffff;
        }

        .status-fail {
            background: #b91c1c;
            color: #ffffff;
        }

        /* ========================================
           INFORMASI KARYAWAN DAN JABATAN
        ======================================== */

        .cards {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            margin-bottom: 14px;
            page-break-inside: avoid;
        }

        .cards > tbody > tr > td {
            vertical-align: top;
            padding: 0;
        }

        .card-column {
            width: 49%;
        }

        .card-gap {
            width: 2%;
        }

        .card {
            border: 1px solid #e0e5df;
            background: #ffffff;
            border-radius: 7px;
            padding: 12px;
        }

        /* ========================================
           JUDUL BAGIAN
        ======================================== */

        .section-heading {
            color: #304c3f;
            background: #f4f6f3;
            border-left: 4px solid #4c7b58;
            border-radius: 4px;
            font-size: 11px;
            font-weight: bold;
            padding: 8px 10px;
            margin-bottom: 12px;
        }

        .field-label {
            font-size: 9px;
            color: #6b7280;
            margin-bottom: 3px;
        }

        .field-value {
            font-size: 11px;
            font-weight: bold;
            color: #1f2937;
            line-height: 1.5;
            word-wrap: break-word;
        }

        .target-position {
            color: #304c3f;
        }

        .separator {
            border: 0;
            border-top: 1px solid #e8ece8;
            margin: 9px 0;
        }

        /* ========================================
           SECTION ANALISIS
        ======================================== */

        .analysis-section {
            border: 1px solid #e0e5df;
            background: #ffffff;
            border-radius: 7px;
            padding: 12px;
            margin-bottom: 14px;
            page-break-inside: avoid;
        }

        .section-description {
            font-size: 9px;
            color: #6b7280;
            margin: 0 0 10px;
            line-height: 1.5;
        }

        /* ========================================
           TABEL ANALISIS
        ======================================== */

        .analysis-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
            font-size: 10px;
        }

        .analysis-table th {
            background: #f4f6f3;
            color: #304c3f;
            font-size: 9px;
            font-weight: bold;
            border: 1px solid #e0e5df;
            padding: 9px 6px;
            vertical-align: middle;
        }

        .analysis-table td {
            border: 1px solid #e0e5df;
            padding: 9px 7px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .analysis-table tr {
            page-break-inside: avoid;
        }

        .analysis-table tbody tr:nth-child(even) {
            background: #fafbf9;
        }

        .analysis-table tfoot td {
            background: #f4f6f3;
            color: #304c3f;
            font-weight: bold;
        }

        .text-left {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .text-bold {
            font-weight: bold;
        }

        .text-green {
            color: #4c7b58;
        }

        .text-red {
            color: #b91c1c;
        }

        .text-muted {
            color: #6b7280;
        }

        .category-label {
            color: #304c3f;
            font-weight: bold;
        }

        .answer-correct {
            color: #4c7b58;
            font-weight: bold;
            margin-bottom: 3px;
        }

        .answer-wrong {
            color: #b91c1c;
            font-weight: bold;
        }

        .answer-zero {
            color: #6b7280;
        }

        .point-value {
            color: #304c3f;
            font-weight: bold;
        }

        .percentage {
            color: #304c3f;
            font-weight: bold;
        }

        .footer-note {
            margin-top: 10px;
            font-size: 8px;
            color: #9ca3af;
            text-align: right;
        }
    </style>

</head>

<body>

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

    $jabatanAwal =
        $karyawan->jabatan?->nama_jabatan ?? '-';

    $jabatanTujuan =
        $assessment->jabatan?->nama_jabatan ?? '-';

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

            'pilihan_tunggal', 'pg' =>
                'pilihan_ganda',

            'mj' =>
                'multi_jawaban',

            'bs', 'true_false' =>
                'benar_salah',

            default => $tipe,

        };

    };

    /*
    |--------------------------------------------------------------------------
    | INISIALISASI REKAP KESALAHAN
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
             * Mengambil bobot soal sesuai assessment.
             */

            $bobot = $assessment->nilaiPointUntukSoal(
                $soal
            );

            $poinMaksimal += $bobot;

            /*
             * Jawaban yang dipilih peserta.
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
             * Kunci jawaban soal.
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
             * Menentukan benar atau salah.
             */

            $benar = count($dipilih) > 0
                && $dipilih === $kunci;

            if ($benar) {

                $poinPeserta += $bobot;

            }

            /*
             * Menghitung kesalahan berdasarkan
             * kategori dan tipe soal.
             */

            $tipe = $normalisasiTipe(
                $soal->tipe_soal
            );

            if (isset($rekapKesalahan[$kategori][$tipe])) {

                $status = $benar
                    ? 'benar'
                    : 'salah';

                $rekapKesalahan[$kategori][$tipe][$status]++;

            }

        }

        /*
         * Persentase pencapaian kategori.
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

@endphp

{{-- =========================================
     HEADER LAPORAN HASIL ASSESSMENT
========================================= --}}

<div class="header">

    <table class="header-table">

        <tbody>

            <tr>

                {{-- INFORMASI ASSESSMENT --}}

                <td class="header-info">

                    <p class="eyebrow">

                        Laporan Hasil Assessment

                    </p>

                    <h1 class="assessment-title">

                        {{ $assessment->nama_assessment }}

                    </h1>

                    {{-- TANGGAL UJIAN --}}

                    <div class="header-detail">

                        Tanggal Ujian:

                        <strong>

                            {{ $hasilAssessment->tanggal_ujian?->format('d M Y H:i') ?? '-' }}

                        </strong>

                    </div>

                    {{-- JUMLAH SOAL --}}

                    <div class="header-detail">

                        Jumlah Soal:

                        <strong>

                            {{ $soals->count() }} Soal

                        </strong>

                    </div>

                </td>

                {{-- =========================================
                     NILAI TES
                ========================================= --}}

                <td class="header-score">

                    <div class="score-box
                        {{ $isLulus
                            ? 'score-pass'
                            : 'score-fail' }}">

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

                            <strong>

                                {{ number_format(
                                    $hasilAssessment->standar_nilai,
                                    2
                                ) }}

                            </strong>

                        </div>

                        {{-- STATUS KELULUSAN --}}

                        <div class="score-status
                            {{ $isLulus
                                ? 'status-pass'
                                : 'status-fail' }}">

                            {{ $isLulus
                                ? 'Lulus'
                                : 'Tidak Lulus' }}

                        </div>

                    </div>

                </td>

            </tr>

        </tbody>

    </table>

</div>

{{-- =========================================
     INFORMASI KARYAWAN DAN JABATAN
========================================= --}}

<table class="cards">

    <tbody>

        <tr>

            {{-- =========================================
                 INFORMASI KARYAWAN
            ========================================= --}}

            <td class="card-column">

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

            {{-- JARAK ANTAR CARD --}}

            <td class="card-gap"></td>

            {{-- =========================================
                 INFORMASI JABATAN
            ========================================= --}}

            <td class="card-column">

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

                    <div class="field-value target-position">

                        {{ $jabatanTujuan }}

                    </div>

                </div>

            </td>

        </tr>

    </tbody>

</table>

{{-- =========================================
     ANALISIS KESALAHAN PER TIPE JAWABAN
========================================= --}}

<div class="analysis-section">

    <div class="section-heading">

        Analisis Kesalahan per Tipe Jawaban

    </div>

    <p class="section-description">

        Jumlah jawaban benar dan salah berdasarkan
        kategori PP, SOP, dan K3.

    </p>

    <table class="analysis-table">

        <colgroup>

            <col width="19%">
            <col width="27%">
            <col width="27%">
            <col width="27%">

        </colgroup>

        <thead>

            <tr>

                <th class="text-left">

                    Kategori

                </th>

                @foreach ($tipeLabels as $tipe => $label)

                    <th class="text-center">

                        {{ $label }}

                    </th>

                @endforeach

            </tr>

        </thead>

        <tbody>

            @foreach ($kategoriLabels as $kategori => $nama)

                <tr>

                    {{-- KATEGORI PENGETAHUAN --}}

                    <td class="category-label">

                        {{ $nama }}

                    </td>

                    {{-- REKAP SETIAP TIPE SOAL --}}

                    @foreach ($tipeLabels as $tipe => $label)

                        @php

                            $rekap =
                                $rekapKesalahan[$kategori][$tipe];

                        @endphp

                        <td class="text-center">

                            <div class="answer-correct">

                                {{ $rekap['benar'] }} Benar

                            </div>

                            <div class="
                                {{ $rekap['salah'] > 0
                                    ? 'answer-wrong'
                                    : 'answer-zero' }}">

                                {{ $rekap['salah'] }} Salah

                            </div>

                        </td>

                    @endforeach

                </tr>

            @endforeach

        </tbody>

    </table>

</div>

{{-- =========================================
     ANALISIS POIN PENGETAHUAN
========================================= --}}

<div class="analysis-section">

    <div class="section-heading">

        Analisis Poin Pengetahuan

    </div>

    <p class="section-description">

        Rincian pencapaian poin berdasarkan
        kategori pengetahuan.

    </p>

    <table class="analysis-table">

        <colgroup>

            <col width="43%">
            <col width="19%">
            <col width="19%">
            <col width="19%">

        </colgroup>

        <thead>

            <tr>

                <th class="text-left">

                    Kategori Pengetahuan

                </th>

                <th class="text-center">

                    Poin Maksimal

                </th>

                <th class="text-center">

                    Poin Peserta

                </th>

                <th class="text-center">

                    Persentase

                </th>

            </tr>

        </thead>

        <tbody>

            @foreach ($analisisPengetahuan as $item)

                <tr>

                    {{-- NAMA KATEGORI --}}

                    <td class="text-left">

                        {{ $item['nama'] }}

                    </td>

                    {{-- POIN MAKSIMAL --}}

                    <td class="text-center">

                        {{ number_format(
                            $item['maksimal'],
                            2
                        ) }}

                    </td>

                    {{-- POIN PESERTA --}}

                    <td class="text-center point-value">

                        {{ number_format(
                            $item['peserta'],
                            2
                        ) }}

                    </td>

                    {{-- PERSENTASE --}}

                    <td class="text-center percentage">

                        {{ number_format(
                            $item['persentase'],
                            2
                        ) }}%

                    </td>

                </tr>

            @endforeach

        </tbody>

    </table>

</div>

{{-- LAPORAN SELESAI SAMPAI ANALISIS POIN PENGETAHUAN --}}

</body>

</html>