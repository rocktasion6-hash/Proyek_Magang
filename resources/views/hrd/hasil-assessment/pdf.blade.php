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

        /*
        |--------------------------------------------------------------------------
        | HEADER LAPORAN
        |--------------------------------------------------------------------------
        */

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

        /*
        |--------------------------------------------------------------------------
        | NILAI TES
        |--------------------------------------------------------------------------
        */

        .score-box {
            padding: 12px;
            border: 1px solid #dce8df;
            border-radius: 8px;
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
            font-weight: bold;
            letter-spacing: 0.7px;
            color: #4c7b58;
        }

        .score-value {
            font-size: 29px;
            font-weight: bold;
            line-height: 1.3;
            color: #2c4a3e;
            margin-top: 5px;
        }

        .score-fail .score-value {
            color: #991b1b;
        }

        .score-standard {
            font-size: 9px;
            color: #6b7280;
            margin-top: 3px;
        }

        .score-status {
            margin-top: 7px;
            font-size: 9px;
            font-weight: bold;
        }

        .status-pass {
            color: #166534;
        }

        .status-fail {
            color: #b91c1c;
        }

        /*
        |--------------------------------------------------------------------------
        | CARD INFORMASI
        |--------------------------------------------------------------------------
        */

        .cards {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            page-break-inside: avoid;
        }

        .card-column {
            width: 48%;
            vertical-align: top;
            padding: 0;
        }

        .card-gap {
            width: 4%;
        }

        .card {
            border: 1px solid #dce8df;
            border-radius: 8px;
            background: #ffffff;
            padding: 12px;
            min-height: 120px;
        }

        .section-heading {
            color: #304c3f;
            background: #f4f6f3;
            border-left: 4px solid #4c7b58;
            border-radius: 4px;
            font-size: 12px;
            font-weight: bold;
            padding: 7px 9px;
            margin-bottom: 10px;
        }

        .field-label {
            font-size: 9px;
            color: #6b7280;
            margin-bottom: 3px;
        }

        .field-value {
            font-size: 11px;
            font-weight: bold;
            color: #374151;
            word-wrap: break-word;
        }

        .target-position {
            color: #2c4a3e;
        }

        .separator {
            border: 0;
            border-top: 1px solid #e5e7eb;
            margin: 9px 0;
        }

        /*
        |--------------------------------------------------------------------------
        | ANALISIS
        |--------------------------------------------------------------------------
        */

        .analysis-section {
            margin-top: 16px;
            margin-bottom: 14px;
        }

        .section-description {
            color: #6b7280;
            font-size: 9px;
            margin: 0 0 9px;
        }

        .analysis-table {
            width: 100%;
            border-collapse: collapse;
            table-layout: fixed;
        }

        .analysis-table th {
            border: 1px solid #dce8df;
            background: #f4f6f3;
            color: #304c3f;
            padding: 8px 6px;
            font-size: 9px;
            font-weight: bold;
            vertical-align: middle;
        }

        .analysis-table td {
            border: 1px solid #dce8df;
            padding: 9px 6px;
            font-size: 10px;
            vertical-align: middle;
            word-wrap: break-word;
        }

        .analysis-table tr {
            page-break-inside: avoid;
        }

        .analysis-table thead {
            display: table-header-group;
        }

        .text-left {
            text-align: left;
        }

        .text-center {
            text-align: center;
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

        .point-value,
        .percentage {
            color: #304c3f;
            font-weight: bold;
        }

        .footer-note {
            margin-top: 14px;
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

    /*
    |--------------------------------------------------------------------------
    | INFORMASI JABATAN AWAL DAN TUJUAN
    |--------------------------------------------------------------------------
    */

    $jabatanAwal = '-';

    $jabatanTujuan =
        $assessment->jabatan?->nama_jabatan ?? '-';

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
             * Ambil bobot soal sesuai level assessment.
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
             * Kunci jawaban.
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
             * Validasi jawaban peserta.
             */

            $benar =
                count($dipilih) > 0
                && $dipilih === $kunci;

            if ($benar) {

                $poinPeserta += $bobot;

            }

            /*
             * Rekap benar dan salah berdasarkan tipe.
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
     HEADER LAPORAN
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

                    <div class="header-detail">

                        Tanggal Ujian:

                        <strong>

                            {{ $hasilAssessment->tanggal_ujian
                                ? \Carbon\Carbon::parse(
                                    $hasilAssessment->tanggal_ujian
                                  )->format('d M Y H:i')
                                : '-' }}

                        </strong>

                    </div>

                    <div class="header-detail">

                        Jumlah Soal:

                        <strong>

                            {{ $soals->count() }} Soal

                        </strong>

                    </div>

                    <div class="header-detail">

                        Jenis Assessment:

                        <strong>

                            {{ $jenisAssessment }}

                        </strong>

                    </div>

                </td>

                {{-- NILAI TES --}}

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

                        <div class="score-status
                                    {{ $isLulus
                                        ? 'status-pass'
                                        : 'status-fail' }}">

                            {{ $isLulus ? 'Lulus' : 'Tidak Lulus' }}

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

            {{-- INFORMASI KARYAWAN --}}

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

            <td class="card-gap"></td>

            {{-- INFORMASI JABATAN --}}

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

            <col width="16%">

            <col width="28%">

            <col width="28%">

            <col width="28%">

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

                    <td class="category-label">

                        {{ $nama }}

                    </td>

                    @foreach ($tipeLabels as $tipe => $label)

                        @php
                            $rekap = $rekapKesalahan[$kategori][$tipe];
                        @endphp

                        <td class="text-center">

                            <div class="answer-correct">

                                {{ $rekap['benar'] }} Benar

                            </div>

                            <div class="{{ $rekap['salah'] > 0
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

        Rincian pencapaian poin berdasarkan kategori pengetahuan.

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

                    <td class="text-left">

                        {{ $item['nama'] }}

                    </td>

                    <td class="text-center">

                        {{ number_format(
                            $item['maksimal'],
                            2
                        ) }}

                    </td>

                    <td class="text-center point-value">

                        {{ number_format(
                            $item['peserta'],
                            2
                        ) }}

                    </td>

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

<div class="footer-note">

    Laporan Hasil Assessment

    @if ($hasilAssessment->waktu_selesai)

        | {{ \Carbon\Carbon::parse(
            $hasilAssessment->waktu_selesai
        )->format('d M Y H:i') }}

    @endif

</div>

</body>

</html>