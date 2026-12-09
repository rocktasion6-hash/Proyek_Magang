@extends('layouts.hrd')

@section('title', 'Detail Peningkatan Skill')
@section('page_title', 'Detail Peningkatan Skill')
@section('page_description', 'Informasi pengajuan, hasil assessment, dan keputusan peningkatan skill karyawan.')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA PENGAJUAN
    |--------------------------------------------------------------------------
    */

    $karyawan = $pengajuan->karyawan;
    $jabatanAsal = $pengajuan->jabatanAsal;
    $jabatanTujuan = $pengajuan->jabatanTujuan;
    $hasilAssessment = $pengajuan->hasilAssessment;

    $levelSebelum = $pengajuan->level_sebelum
        ?? $jabatanAsal?->level_jabatan;

    $levelSesudah = $pengajuan->level_sesudah
        ?? $jabatanTujuan?->level_jabatan;

    $status = $pengajuan->status;

    $bisaDiproses = in_array(
        $status,
        ['diajukan', 'diproses'],
        true
    );

    $statusLabels = [
        'diajukan' => 'Diajukan',
        'diproses' => 'Diproses',
        'disetujui' => 'Disetujui',
        'ditolak' => 'Ditolak',
    ];

    $statusClasses = [
        'diajukan' => 'border-[#ead79c] bg-[#fdf6df] text-[#806719]',
        'diproses' => 'border-blue-200 bg-blue-50 text-blue-700',
        'disetujui' => 'border-[#d3e3d6] bg-[#edf3ee] text-[#4c7b58]',
        'ditolak' => 'border-red-200 bg-red-50 text-red-700',
    ];

    $namaStatus = $statusLabels[$status]
        ?? (ucfirst($status ?? '') ?: '-');

    $warnaStatus = $statusClasses[$status]
        ?? 'border-gray-200 bg-gray-100 text-gray-600';

    $isLulus = $hasilAssessment?->status === 'lulus';
    $isTidakLulus = $hasilAssessment?->status === 'tidak_lulus';

    $formatTanggal = function ($tanggal, $format = 'd-m-Y') {
        return $tanggal
            ? \Carbon\Carbon::parse($tanggal)->format($format)
            : '-';
    };

    $formatNilai = function ($nilai) {
        return $nilai !== null
            ? number_format($nilai, 2)
            : '-';
    };

    /*
    |--------------------------------------------------------------------------
    | CLASS TAILWIND
    |--------------------------------------------------------------------------
    */

    $sectionClass = '
        box-border w-full min-w-0 max-w-full
        rounded-xl border border-[#e0e5df]
        bg-white p-4 sm:p-5
    ';

    $sectionTitleClass = '
        relative flex min-h-[46px]
        flex-wrap items-center justify-between
        gap-3 rounded-lg bg-[#f4f6f3]
        py-3 pl-5 pr-4
    ';

    $sectionLineClass = '
        absolute bottom-2 top-2 left-0
        w-[5px] rounded-full bg-[#4c7b58]
    ';

    $fieldRowClass = '
        grid min-w-0 grid-cols-1
        items-start gap-2 py-3.5
        sm:grid-cols-[160px_minmax(0,1fr)]
        sm:gap-4
    ';

    $fieldLabelClass = '
        text-sm font-medium text-gray-500
    ';

    $fieldValueClass = '
        min-w-0 text-sm font-semibold
        leading-relaxed text-gray-800
        [overflow-wrap:anywhere]
    ';

    $buttonClass = '
        inline-flex h-10 shrink-0
        cursor-pointer items-center justify-center
        gap-2 whitespace-nowrap rounded-lg
        border px-4 text-sm font-semibold
        no-underline transition-colors duration-200
        focus-visible:outline
        focus-visible:outline-2
        focus-visible:outline-offset-2
    ';

    $greenButtonClass = '
        border-[#4c7b58] bg-[#4c7b58]
        text-white
        hover:border-[#2c4a3e]
        hover:bg-[#2c4a3e]
        focus-visible:outline-[#4c7b58]
    ';

    $outlineButtonClass = '
        border-[#dce3dc] bg-white
        text-[#304c3f]
        hover:border-[#4c7b58]
        hover:bg-[#f4f6f3]
        focus-visible:outline-[#4c7b58]
    ';

    $yellowButtonClass = '
        border-[#e3b535] bg-[#e3b535]
        text-[#304c3f]
        hover:border-[#d2a52d]
        hover:bg-[#d2a52d]
        focus-visible:outline-[#e3b535]
    ';

    $redButtonClass = '
        border-red-300 bg-white
        text-red-600
        hover:border-red-600
        hover:bg-red-50
        focus-visible:outline-red-600
    ';

    $badgeClass = '
        inline-flex items-center justify-center
        whitespace-nowrap rounded-md border
        px-3 py-1.5 text-xs font-semibold
    ';

    $levelBadgeClass = '
        inline-flex items-center justify-center
        whitespace-nowrap rounded-md border
        border-[#ead79c] bg-[#fdf6df]
        px-3 py-1.5 text-xs font-semibold
        text-[#806719]
    ';

    $textareaClass = '
        box-border block min-h-[120px]
        w-full min-w-0 resize-y
        rounded-lg border border-[#dce3dc]
        bg-white px-3.5 py-3
        text-sm leading-7 text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $errorInputClass = '
        !border-red-400
        focus:!border-red-500
        focus:!ring-red-100
    ';

    $errorTextClass = '
        mt-1.5 text-xs font-medium
        leading-relaxed text-red-600
    ';
@endphp

<div id="dpsPage"
     class="box-border w-full min-w-0 max-w-full space-y-5">

    {{-- =========================================
         PESAN BERHASIL
    ========================================= --}}

    @if (session('success'))
        <div role="status"
             class="flex items-center gap-3 rounded-lg
                    border border-[#d3e3d6]
                    border-l-4 border-l-[#4c7b58]
                    bg-[#edf3ee] px-4 py-3.5
                    text-sm font-medium text-[#304c3f]">

            <svg aria-hidden="true"
                 class="h-5 w-5 shrink-0 text-[#4c7b58]"
                 viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="m8 12 3 3 5-6"/>
            </svg>

            {{ session('success') }}
        </div>
    @endif

    {{-- =========================================
         PESAN ERROR
    ========================================= --}}

    @if (session('error'))
        <div role="alert"
             class="flex items-center gap-3 rounded-lg
                    border border-red-200
                    border-l-4 border-l-red-600
                    bg-red-50 px-4 py-3.5
                    text-sm font-medium text-red-700">

            <svg aria-hidden="true"
                 class="h-5 w-5 shrink-0 text-red-600"
                 viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v4M12 16h.01"/>
            </svg>

            {{ session('error') }}
        </div>
    @endif

    {{-- =========================================
         ERROR VALIDASI
    ========================================= --}}

    @if ($errors->any())
        <div role="alert"
             class="rounded-lg border border-red-200
                    border-l-4 border-l-red-600
                    bg-red-50 px-4 py-3.5">

            <p class="text-sm font-semibold text-red-700">
                Terjadi kesalahan
            </p>

            <ul class="mt-2 list-disc space-y-1 pl-5
                       text-sm leading-relaxed text-red-700">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>
        </div>
    @endif

    {{-- =========================================
         INFORMASI PENGAJUAN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        <div class="{{ $sectionTitleClass }}">

            <span aria-hidden="true"
                  class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Informasi Pengajuan
            </h2>

            <div class="flex flex-wrap items-center gap-2">

                {{-- STATUS PENGAJUAN --}}

                <span class="{{ $badgeClass }} {{ $warnaStatus }}">
                    {{ $namaStatus }}
                </span>

                {{-- TOMBOL KEMBALI --}}

                <a href="{{ route('hrd.peningkatan-skill.index') }}"
                   class="{{ $buttonClass }} {{ $outlineButtonClass }}">

                    Kembali
                </a>

            </div>
        </div>

        <p class="mb-4 mt-4 text-sm leading-relaxed text-gray-500">
            Informasi karyawan dan perubahan level jabatan
            berdasarkan pengajuan peningkatan skill.
        </p>

        <div class="grid min-w-0 grid-cols-1 gap-4 xl:grid-cols-2">

            {{-- =========================================
                 INFORMASI KARYAWAN
            ========================================= --}}

            <div class="min-w-0 rounded-xl
                        border border-[#e0e5df] bg-white p-4">

                <div class="{{ $sectionTitleClass }}">

                    <span aria-hidden="true"
                          class="{{ $sectionLineClass }}">
                    </span>

                    <h3 class="text-sm font-bold text-[#304c3f]">
                        Informasi Karyawan
                    </h3>

                </div>

                <dl class="mt-2 divide-y divide-[#e8ece8]">

                    {{-- NAMA KARYAWAN --}}

                    <div class="{{ $fieldRowClass }}">
                        <dt class="{{ $fieldLabelClass }}">
                            Nama Karyawan
                        </dt>

                        <dd class="{{ $fieldValueClass }}">
                            {{ $karyawan?->nama ?? '-' }}
                        </dd>
                    </div>

                    {{-- NIK --}}

                    <div class="{{ $fieldRowClass }}">
                        <dt class="{{ $fieldLabelClass }}">
                            NIK
                        </dt>

                        <dd class="{{ $fieldValueClass }}">
                            {{ $karyawan?->nik ?? '-' }}
                        </dd>
                    </div>

                    {{-- DEPARTEMEN --}}

                    <div class="{{ $fieldRowClass }}">
                        <dt class="{{ $fieldLabelClass }}">
                            Departemen
                        </dt>

                        <dd class="{{ $fieldValueClass }}">
                            {{ $karyawan?->departemen?->nama_departemen ?? '-' }}
                        </dd>
                    </div>

                    {{-- JABATAN SAAT INI --}}

                    <div class="{{ $fieldRowClass }}">
                        <dt class="{{ $fieldLabelClass }}">
                            Jabatan Saat Ini
                        </dt>

                        <dd class="{{ $fieldValueClass }}">
                            {{ $karyawan?->jabatan?->nama_jabatan ?? '-' }}
                        </dd>
                    </div>

                </dl>

            </div>

            {{-- =========================================
                 INFORMASI JABATAN
            ========================================= --}}

            <div class="min-w-0 rounded-xl
                        border border-[#e0e5df] bg-white p-4">

                <div class="{{ $sectionTitleClass }}">

                    <span aria-hidden="true"
                          class="{{ $sectionLineClass }}">
                    </span>

                    <h3 class="text-sm font-bold text-[#304c3f]">
                        Informasi Jabatan
                    </h3>

                </div>

                <dl class="mt-2 divide-y divide-[#e8ece8]">

                    {{-- JABATAN ASAL --}}

                    <div class="{{ $fieldRowClass }}">

                        <dt class="{{ $fieldLabelClass }}">
                            Jabatan Asal
                        </dt>

                        <dd class="min-w-0">

                            <p class="{{ $fieldValueClass }}">
                                {{ $jabatanAsal?->nama_jabatan ?? '-' }}
                            </p>

                            <span class="{{ $levelBadgeClass }} mt-2">
                                {{ $levelSebelum !== null
                                    ? 'Level ' . $levelSebelum
                                    : '-' }}
                            </span>

                        </dd>
                    </div>

                    {{-- JABATAN TUJUAN --}}

                    <div class="{{ $fieldRowClass }}">

                        <dt class="{{ $fieldLabelClass }}">
                            Jabatan Tujuan
                        </dt>

                        <dd class="min-w-0">

                            <p class="text-sm font-semibold
                                      leading-relaxed text-[#304c3f]
                                      [overflow-wrap:anywhere]">

                                {{ $jabatanTujuan?->nama_jabatan ?? '-' }}

                            </p>

                            <span class="{{ $levelBadgeClass }} mt-2">
                                {{ $levelSesudah !== null
                                    ? 'Level ' . $levelSesudah
                                    : '-' }}
                            </span>

                        </dd>

                    </div>

                </dl>

                {{-- =========================================
                     RINGKASAN PENINGKATAN LEVEL
                ========================================= --}}

                <div class="mt-3 rounded-lg border
                            border-[#e0e5df]
                            bg-[#fafbf9] p-3">

                    <p class="mb-3 text-xs font-semibold
                              text-[#304c3f]">
                        Peningkatan Level
                    </p>

                    <div class="flex min-w-0 items-center gap-3">

                        {{-- LEVEL SEBELUM --}}

                        <div class="min-w-0 flex-1
                                    rounded-lg border
                                    border-[#e0e5df]
                                    bg-white px-3 py-3 text-center">

                            <p class="text-xs text-gray-500">
                                Level Sebelum
                            </p>

                            <p class="mt-1 text-xl font-bold
                                      tabular-nums text-[#304c3f]">

                                {{ $levelSebelum ?? '-' }}

                            </p>

                        </div>

                        {{-- PANAH PENINGKATAN --}}

                        <svg aria-hidden="true"
                             class="h-5 w-5 shrink-0 text-[#4c7b58]"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M4 12h16"/>
                            <path d="m14 6 6 6-6 6"/>
                        </svg>

                        {{-- LEVEL TUJUAN --}}

                        <div class="min-w-0 flex-1
                                    rounded-lg border
                                    border-[#ead79c]
                                    bg-[#fdf6df]
                                    px-3 py-3 text-center">

                            <p class="text-xs text-[#806719]">
                                Level Tujuan
                            </p>

                            <p class="mt-1 text-xl font-bold
                                      tabular-nums text-[#806719]">

                                {{ $levelSesudah ?? '-' }}

                            </p>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================
         HASIL ASSESSMENT
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        <div class="{{ $sectionTitleClass }}">

            <span aria-hidden="true"
                  class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Hasil Assessment
            </h2>

            {{-- STATUS ASSESSMENT --}}

            @if ($isLulus)

                <span class="{{ $badgeClass }}
                             border-[#d3e3d6]
                             bg-[#edf3ee] text-[#4c7b58]">

                    <svg aria-hidden="true"
                         class="mr-1.5 h-3.5 w-3.5"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="2"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="m5 12 4 4L19 6"/>
                    </svg>

                    Lulus
                </span>

            @elseif ($isTidakLulus)

                <span class="{{ $badgeClass }}
                             border-red-200 bg-red-50
                             text-red-700">

                    Tidak Lulus

                </span>

            @else

                <span class="{{ $badgeClass }}
                             border-gray-200 bg-gray-100
                             text-gray-600">

                    {{ ucfirst(str_replace(
                        '_',
                        ' ',
                        $hasilAssessment?->status ?? ''
                    )) ?: '-' }}

                </span>

            @endif

        </div>

        <p class="mb-4 mt-4 text-sm leading-relaxed text-gray-500">
            Hasil ujian yang digunakan sebagai dasar
            pengajuan peningkatan skill karyawan.
        </p>

        <div class="grid min-w-0 grid-cols-1 gap-3 sm:grid-cols-3">

            {{-- NILAI ASSESSMENT --}}

            <div class="min-w-0 rounded-xl border p-4
                        {{ $isLulus
                            ? 'border-[#d3e3d6] bg-[#edf3ee]'
                            : ($isTidakLulus
                                ? 'border-red-200 bg-red-50'
                                : 'border-[#e0e5df] bg-white') }}">

                <p class="text-xs font-medium text-gray-500">
                    Nilai Assessment
                </p>

                <p class="mt-2 text-3xl font-bold tabular-nums
                          {{ $isLulus
                              ? 'text-[#4c7b58]'
                              : ($isTidakLulus
                                  ? 'text-red-700'
                                  : 'text-gray-600') }}">

                    {{ $formatNilai($hasilAssessment?->nilai_akhir) }}

                </p>

            </div>

            {{-- STANDAR NILAI --}}

            <div class="min-w-0 rounded-xl border
                        border-[#e0e5df] bg-white p-4">

                <p class="text-xs font-medium text-gray-500">
                    Standar Nilai
                </p>

                <p class="mt-2 text-3xl font-bold
                          tabular-nums text-[#304c3f]">

                    {{ $formatNilai($hasilAssessment?->standar_nilai) }}

                </p>

            </div>

            {{-- TANGGAL UJIAN --}}

            <div class="min-w-0 rounded-xl border
                        border-[#e0e5df] bg-white p-4">

                <p class="text-xs font-medium text-gray-500">
                    Tanggal Ujian
                </p>

                <p class="mt-2 text-base font-bold
                          tabular-nums text-[#304c3f]">

                    {{ $formatTanggal($hasilAssessment?->tanggal_ujian) }}

                </p>

                @if ($hasilAssessment?->tanggal_ujian)

                    <p class="mt-1 text-xs text-gray-500">

                        {{ $formatTanggal(
                            $hasilAssessment->tanggal_ujian,
                            'H:i'
                        ) }}

                    </p>

                @endif

            </div>

        </div>

    </section>

    {{-- =========================================
         DETAIL PENGAJUAN DAN KEPUTUSAN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        <div class="{{ $sectionTitleClass }}">

            <span aria-hidden="true"
                  class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Detail Pengajuan dan Keputusan
            </h2>

        </div>

        <p class="mb-3 mt-4 text-sm leading-relaxed text-gray-500">
            Informasi waktu pengajuan, keputusan,
            dan catatan terkait peningkatan skill.
        </p>

        <dl class="divide-y divide-[#e8ece8]">

            {{-- STATUS PENGAJUAN --}}

            <div class="{{ $fieldRowClass }} !items-center">

                <dt class="{{ $fieldLabelClass }}">
                    Status Pengajuan
                </dt>

                <dd>

                    <span class="{{ $badgeClass }} {{ $warnaStatus }}">
                        {{ $namaStatus }}
                    </span>

                </dd>

            </div>

            {{-- TANGGAL PENGAJUAN --}}

            <div class="{{ $fieldRowClass }}">

                <dt class="{{ $fieldLabelClass }}">
                    Tanggal Pengajuan
                </dt>

                <dd class="{{ $fieldValueClass }} tabular-nums">

                    {{ $formatTanggal($pengajuan->tanggal_pengajuan) }}

                </dd>

            </div>

            {{-- TANGGAL KEPUTUSAN --}}

            @if ($pengajuan->tanggal_keputusan)

                <div class="{{ $fieldRowClass }}">

                    <dt class="{{ $fieldLabelClass }}">
                        Tanggal Keputusan
                    </dt>

                    <dd class="{{ $fieldValueClass }} tabular-nums">

                        {{ $formatTanggal($pengajuan->tanggal_keputusan) }}

                    </dd>

                </div>

            @endif

            {{-- CATATAN --}}

            <div class="{{ $fieldRowClass }}">

                <dt class="{{ $fieldLabelClass }}">
                    Catatan
                </dt>

                <dd class="min-w-0">

                    @if (filled($pengajuan->catatan))

                        <p class="m-0 whitespace-pre-line
                                  text-sm leading-7 text-gray-700
                                  text-left sm:text-justify
                                  [overflow-wrap:anywhere]">{{ trim($pengajuan->catatan) }}</p>

                    @else

                        <p class="text-sm italic text-gray-400">
                            Tidak ada catatan.
                        </p>

                    @endif

                </dd>

            </div>

        </dl>

        {{-- =========================================
             INFORMASI KEPUTUSAN
        ========================================= --}}

        @if ($status === 'disetujui')

            <div class="mt-4 flex items-start gap-3
                        rounded-lg border border-[#d3e3d6]
                        bg-[#edf3ee] px-4 py-3.5">

                <svg aria-hidden="true"
                     class="mt-0.5 h-5 w-5 shrink-0 text-[#4c7b58]"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">

                    <circle cx="12" cy="12" r="9"/>
                    <path d="m8 12 3 3 5-6"/>

                </svg>

                <div class="min-w-0">

                    <p class="text-sm font-semibold text-[#304c3f]">
                        Pengajuan Disetujui
                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-gray-600">

                        Pengajuan peningkatan skill dari

                        <strong class="font-semibold">
                            {{ $jabatanAsal?->nama_jabatan ?? '-' }}
                        </strong>

                        menuju

                        <strong class="font-semibold">
                            {{ $jabatanTujuan?->nama_jabatan ?? '-' }}
                        </strong>

                        telah disetujui.

                    </p>

                </div>

            </div>

        @elseif ($status === 'ditolak')

            <div class="mt-4 flex items-start gap-3
                        rounded-lg border border-red-200
                        bg-red-50 px-4 py-3.5">

                <svg aria-hidden="true"
                     class="mt-0.5 h-5 w-5 shrink-0 text-red-600"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor"
                     stroke-width="1.8"
                     stroke-linecap="round">

                    <circle cx="12" cy="12" r="9"/>
                    <path d="m9 9 6 6m0-6-6 6"/>

                </svg>

                <div class="min-w-0">

                    <p class="text-sm font-semibold text-red-700">
                        Pengajuan Ditolak
                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-red-600">

                        Pengajuan peningkatan skill ini tidak disetujui.
                        Lihat catatan pengajuan untuk informasi terkait.

                    </p>

                </div>

            </div>

        @endif

        {{-- =========================================
             TOMBOL PROSES DAN PERSETUJUAN
        ========================================= --}}

        @if ($bisaDiproses)

            <div class="mt-5 border-t border-[#e8ece8] pt-5">

                {{-- INFORMASI SEBELUM PERSETUJUAN --}}

                <div class="mb-4 flex items-start gap-2.5
                            rounded-lg border border-[#ead79c]
                            bg-[#fdf9eb] px-4 py-3">

                    <svg aria-hidden="true"
                         class="mt-0.5 h-4 w-4 shrink-0 text-[#a18124]"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round">

                        <circle cx="12" cy="12" r="9"/>
                        <path d="M12 8v4M12 16h.01"/>

                    </svg>

                    <p class="text-xs leading-relaxed text-gray-600">

                        Pastikan hasil assessment, jabatan asal,
                        jabatan tujuan, dan peningkatan level
                        sudah sesuai sebelum menyetujui pengajuan.

                    </p>

                </div>

                <div class="flex flex-wrap items-center
                            justify-end gap-2.5">

                    {{-- PROSES PENGAJUAN --}}

                    @if ($status === 'diajukan')

                        <form method="POST"
                              action="{{ route(
                                  'hrd.peningkatan-skill.process',
                                  $pengajuan
                              ) }}">

                            @csrf

                            <button type="submit"
                                    class="{{ $buttonClass }}
                                           {{ $yellowButtonClass }}
                                           min-w-[150px]">

                                <svg aria-hidden="true"
                                     class="h-4 w-4 shrink-0"
                                     viewBox="0 0 24 24" fill="none"
                                     stroke="currentColor"
                                     stroke-width="1.8"
                                     stroke-linecap="round"
                                     stroke-linejoin="round">

                                    <circle cx="12" cy="12" r="9"/>
                                    <path d="M12 7v5l3 2"/>

                                </svg>

                                Proses Pengajuan

                            </button>

                        </form>

                    @endif

                    {{-- SETUJUI PENGAJUAN --}}

                    <form method="POST"
                          action="{{ route(
                              'hrd.peningkatan-skill.approve',
                              $pengajuan
                          ) }}"
                          onsubmit="return confirm(
                              'Yakin ingin menyetujui peningkatan skill ini?'
                          )">

                        @csrf

                        <button type="submit"
                                class="{{ $buttonClass }}
                                       {{ $greenButtonClass }}
                                       min-w-[150px]">

                            <svg aria-hidden="true"
                                 class="h-4 w-4 shrink-0"
                                 viewBox="0 0 24 24" fill="none"
                                 stroke="currentColor"
                                 stroke-width="2"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="m5 12 4 4L19 6"/>

                            </svg>

                            Setujui Pengajuan

                        </button>

                    </form>

                </div>

            </div>

        @endif

    </section>

    {{-- =========================================
         FORM TOLAK PENGAJUAN
    ========================================= --}}

    @if ($bisaDiproses)

        <section class="{{ $sectionClass }}">

            <div class="{{ $sectionTitleClass }}">

                <span aria-hidden="true"
                      class="{{ $sectionLineClass }}">
                </span>

                <h2 class="text-base font-bold text-[#304c3f]">
                    Tolak Pengajuan
                </h2>

            </div>

            <p class="mb-5 mt-4 text-sm leading-relaxed text-gray-500">
                Berikan alasan penolakan sebelum menolak
                pengajuan peningkatan skill karyawan.
            </p>

            <form method="POST"
                  action="{{ route(
                      'hrd.peningkatan-skill.reject',
                      $pengajuan
                  ) }}"
                  onsubmit="return confirm(
                      'Yakin ingin menolak pengajuan ini?'
                  )">

                @csrf

                {{-- ALASAN PENOLAKAN --}}

                <div class="min-w-0">

                    <label for="catatan_penolakan"
                           class="mb-2 block text-sm
                                  font-semibold text-gray-700">

                        Alasan Penolakan

                        <span class="text-red-600">*</span>

                    </label>

                    <textarea id="catatan_penolakan"
                              name="catatan"
                              required
                              rows="4"
                              placeholder="Masukkan alasan penolakan pengajuan..."

                              @error('catatan')
                                  aria-invalid="true"
                                  aria-describedby="helpCatatanPenolakan errorCatatanPenolakan"
                              @else
                                  aria-describedby="helpCatatanPenolakan"
                              @enderror

                              class="{{ $textareaClass }}
                                     {{ $errors->has('catatan')
                                         ? $errorInputClass : '' }}">{{ old('catatan') }}</textarea>

                    @error('catatan')

                        <p id="errorCatatanPenolakan"
                           class="{{ $errorTextClass }}">

                            {{ $message }}

                        </p>

                    @enderror

                    <small id="helpCatatanPenolakan"
                           class="mt-1.5 block text-xs
                                  leading-relaxed text-gray-500">

                        Tuliskan alasan penolakan secara jelas
                        sebagai catatan keputusan pengajuan.

                    </small>

                </div>

                {{-- TOMBOL TOLAK PENGAJUAN --}}

                <div class="mt-5 flex flex-wrap
                            items-center justify-end
                            gap-2.5 border-t
                            border-[#e8ece8] pt-5">

                    <button type="submit"
                            class="{{ $buttonClass }}
                                   {{ $redButtonClass }}
                                   min-w-[150px]">

                        <svg aria-hidden="true"
                             class="h-4 w-4 shrink-0"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round">

                            <path d="m6 6 12 12M18 6 6 18"/>

                        </svg>

                        Tolak Pengajuan

                    </button>

                </div>

            </form>

        </section>

    @endif

</div>

@endsection