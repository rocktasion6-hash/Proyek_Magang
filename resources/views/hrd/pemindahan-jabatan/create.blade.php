@extends('layouts.hrd')

@section('title', 'Tambah Pemindahan Jabatan')
@section('page_title', 'Tambah Pemindahan Jabatan')
@section('page_description', 'Membuat pengajuan pemindahan jabatan berdasarkan hasil assessment yang lulus.')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA ASSESSMENT
    |--------------------------------------------------------------------------
    */

    $assessmentKosong = $hasilAssessments->isEmpty();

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

    $labelClass = '
        mb-2 block text-sm font-semibold text-gray-700
    ';

    $inputClass = '
        box-border block h-11 w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3.5 text-sm text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
        disabled:cursor-not-allowed
        disabled:bg-gray-100
        disabled:text-gray-400
    ';

    $textareaClass = '
        box-border block min-h-[130px]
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

    $helpTextClass = '
        mt-1.5 block text-xs
        leading-relaxed text-gray-500
    ';

    $buttonClass = '
        inline-flex h-10 shrink-0 cursor-pointer
        items-center justify-center gap-2
        whitespace-nowrap rounded-lg border px-4
        text-sm font-semibold no-underline
        transition-colors duration-200
        focus-visible:outline focus-visible:outline-2
        focus-visible:outline-offset-2
    ';

    $greenButtonClass = '
        border-[#4c7b58] bg-[#4c7b58] text-white
        hover:border-[#2c4a3e] hover:bg-[#2c4a3e]
        focus-visible:outline-[#4c7b58]
        disabled:cursor-not-allowed
        disabled:!border-gray-200
        disabled:!bg-gray-100
        disabled:!text-gray-400
    ';

    $outlineButtonClass = '
        border-[#dce3dc] bg-white text-[#304c3f]
        hover:border-[#4c7b58] hover:bg-[#f4f6f3]
        focus-visible:outline-[#4c7b58]
    ';

    $redButtonClass = '
        border-red-300 bg-white text-red-600
        hover:border-red-600 hover:bg-red-50
        focus-visible:outline-red-600
    ';

    $detailLabelClass = '
        text-xs font-medium text-gray-500
    ';

    $detailValueClass = '
        mt-1.5 text-sm font-semibold
        leading-relaxed text-[#304c3f]
        [overflow-wrap:anywhere]
    ';
@endphp

<div id="tpjPage"
     class="box-border w-full min-w-0 max-w-full space-y-5">

    {{-- =========================================
         PESAN ERROR VALIDASI
    ========================================= --}}

    @if ($errors->any())
        <div role="alert"
             class="rounded-lg border border-red-200
                    border-l-4 border-l-red-600
                    bg-red-50 px-4 py-3.5">

            <div class="flex items-start gap-3">

                <svg aria-hidden="true"
                     class="mt-0.5 h-5 w-5 shrink-0 text-red-600"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4M12 16h.01"/>
                </svg>

                <div class="min-w-0">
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

            </div>

        </div>
    @endif

    {{-- =========================================
         ALUR PEMINDAHAN JABATAN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        <div class="{{ $sectionTitleClass }}">

            <span aria-hidden="true"
                  class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Alur Pemindahan Jabatan
            </h2>

            <a href="{{ route('hrd.pemindahan-jabatan.index') }}"
               class="{{ $buttonClass }} {{ $outlineButtonClass }}">

                Kembali
            </a>

        </div>

        <p class="mb-4 mt-4 text-sm leading-relaxed text-gray-500">
            Pemindahan karyawan dari jabatan Crew menuju jabatan
            operasional Level 1 berdasarkan hasil assessment.
        </p>

        {{-- DIAGRAM ALUR --}}

        <div class="rounded-lg border border-[#e0e5df]
                    bg-[#fafbf9] p-4">

            <div class="flex min-w-0 flex-col
                        items-stretch gap-3
                        lg:flex-row lg:items-stretch">

                {{-- TAHAP 1: CREW --}}

                <div class="flex min-h-[100px] min-w-0 flex-1
                            flex-col items-center justify-center
                            rounded-lg border border-[#e0e5df]
                            bg-white px-4 py-4 text-center">

                    <svg aria-hidden="true"
                         class="mb-2 h-6 w-6 text-[#4c7b58]"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="12" cy="8" r="4"/>
                        <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                    </svg>

                    <span class="text-xs text-gray-500">
                        Jabatan Awal
                    </span>

                    <span class="mt-1 text-sm font-semibold text-[#304c3f]">
                        Crew
                    </span>

                </div>

                {{-- PANAH --}}

                <div class="flex shrink-0 items-center
                            justify-center self-center">

                    <svg aria-hidden="true"
                         class="h-5 w-5 rotate-90
                                text-[#4c7b58] lg:rotate-0"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M4 12h16"/>
                        <path d="m14 6 6 6-6 6"/>
                    </svg>

                </div>

                {{-- TAHAP 2: ASSESSMENT --}}

                <div class="flex min-h-[100px] min-w-0 flex-1
                            flex-col items-center justify-center
                            rounded-lg border border-[#ead79c]
                            bg-[#fdf6df] px-4 py-4 text-center">

                    <svg aria-hidden="true"
                         class="mb-2 h-6 w-6 text-[#806719]"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="5" y="4" width="14" height="17" rx="2"/>
                        <path d="M9 9h6M9 13h6M9 17h4"/>
                    </svg>

                    <span class="text-xs text-[#806719]">
                        Ujian Kompetensi
                    </span>

                    <span class="mt-1 text-sm font-semibold text-[#806719]">
                        Lulus Assessment Level 1
                    </span>

                </div>

                {{-- PANAH --}}

                <div class="flex shrink-0 items-center
                            justify-center self-center">

                    <svg aria-hidden="true"
                         class="h-5 w-5 rotate-90
                                text-[#4c7b58] lg:rotate-0"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M4 12h16"/>
                        <path d="m14 6 6 6-6 6"/>
                    </svg>

                </div>

                {{-- TAHAP 3: PENGAJUAN --}}

                <div class="flex min-h-[100px] min-w-0 flex-1
                            flex-col items-center justify-center
                            rounded-lg border border-[#d3e3d6]
                            bg-[#edf3ee] px-4 py-4 text-center">

                    <svg aria-hidden="true"
                         class="mb-2 h-6 w-6 text-[#4c7b58]"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="5" y="4" width="14" height="17" rx="2"/>
                        <path d="m9 13 2 2 4-5"/>
                    </svg>

                    <span class="text-xs text-[#4c7b58]">
                        Pengajuan Pemindahan
                    </span>

                    <span class="mt-1 text-sm font-semibold text-[#304c3f]">
                        Persetujuan HRD
                    </span>

                </div>

                {{-- PANAH --}}

                <div class="flex shrink-0 items-center
                            justify-center self-center">

                    <svg aria-hidden="true"
                         class="h-5 w-5 rotate-90
                                text-[#4c7b58] lg:rotate-0"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <path d="M4 12h16"/>
                        <path d="m14 6 6 6-6 6"/>
                    </svg>

                </div>

                {{-- TAHAP 4: JABATAN TUJUAN --}}

                <div class="flex min-h-[100px] min-w-0 flex-1
                            flex-col items-center justify-center
                            rounded-lg border border-[#d3e3d6]
                            bg-[#edf3ee] px-4 py-4 text-center">

                    <svg aria-hidden="true"
                         class="mb-2 h-6 w-6 text-[#4c7b58]"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.7"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="3" y="7" width="18" height="14" rx="2"/>
                        <path d="M8 7V3h8v4M3 13h18"/>
                    </svg>

                    <span class="text-xs text-[#4c7b58]">
                        Jabatan Tujuan
                    </span>

                    <span class="mt-1 text-sm font-semibold text-[#304c3f]">
                        Operasional Level 1
                    </span>

                </div>

            </div>

            {{-- KETERANGAN ALUR --}}

            <div class="mt-4 flex items-start gap-2.5
                        border-t border-[#e0e5df] pt-3">

                <svg aria-hidden="true"
                     class="mt-0.5 h-4 w-4 shrink-0 text-[#4c7b58]"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5M12 8h.01"/>
                </svg>

                <div class="min-w-0 space-y-1.5
                            text-xs leading-relaxed text-gray-600">

                    <p>
                        Pengajuan hanya dapat dibuat untuk karyawan
                        aktif berjabatan Crew yang telah lulus
                        assessment operasional Level 1.
                    </p>

                    <p>
                        Jabatan tujuan mengikuti jabatan yang diujikan,
                        sehingga tidak perlu dipilih secara terpisah.
                        Pemindahan jabatan dilakukan setelah pengajuan
                        disetujui.
                    </p>

                </div>

            </div>

        </div>

    </section>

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

        </div>

        <p class="mb-5 mt-4 text-sm leading-relaxed text-gray-500">
            Lengkapi informasi pengajuan pemindahan jabatan
            berdasarkan hasil assessment yang telah dinyatakan lulus.
        </p>

        {{-- =========================================
             ASSESSMENT BELUM TERSEDIA
        ========================================= --}}

        @if ($assessmentKosong)

            <div class="mb-5 flex items-start gap-3
                        rounded-lg border border-[#ead79c]
                        border-l-4 border-l-[#e3b535]
                        bg-[#fdf9eb] px-4 py-3.5">

                <svg aria-hidden="true"
                     class="mt-0.5 h-5 w-5 shrink-0 text-[#a18124]"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 8v4M12 16h.01"/>
                </svg>

                <div class="min-w-0">

                    <p class="text-sm font-semibold text-[#806719]">
                        Hasil Assessment Belum Tersedia
                    </p>

                    <p class="mt-1 text-xs leading-relaxed text-gray-600">
                        Belum ada hasil assessment lulus yang memenuhi
                        syarat untuk pengajuan pemindahan jabatan.
                    </p>

                </div>

            </div>

        @endif

        {{-- =========================================
             FORM PEMINDAHAN JABATAN
        ========================================= --}}

        <form id="formTambahPemindahan"
              method="POST"
              action="{{ route('hrd.pemindahan-jabatan.store') }}"
              class="space-y-5">

            @csrf

            {{-- HASIL ASSESSMENT --}}

            <div class="min-w-0">

                <label for="hasil_assessment_id"
                       class="{{ $labelClass }}">

                    Hasil Assessment
                    <span class="text-red-600">*</span>

                </label>

                <select id="hasil_assessment_id"
                        name="hasil_assessment_id"
                        required
                        @disabled($assessmentKosong)

                        @error('hasil_assessment_id')
                            aria-invalid="true"
                            aria-describedby="helpAssessment errorAssessment"
                        @else
                            aria-describedby="helpAssessment"
                        @enderror

                        class="{{ $inputClass }} cursor-pointer
                               {{ $errors->has('hasil_assessment_id')
                                    ? $errorInputClass : '' }}">

                    <option value="">

                        {{ $assessmentKosong
                            ? 'Belum ada hasil assessment yang tersedia'
                            : 'Pilih Hasil Assessment' }}

                    </option>

                    @foreach ($hasilAssessments as $hasil)

                        @php
                            $peserta = $hasil->assessmentPeserta;
                            $karyawan = $peserta?->karyawan;
                            $assessment = $peserta?->assessment;

                            $jabatanAsal = $karyawan?->jabatan;
                            $jabatanTujuan = $assessment?->jabatan;

                            $namaJabatanAsal =
                                $jabatanAsal?->nama_jabatan ?? '-';

                            $namaJabatanTujuan =
                                $jabatanTujuan?->nama_jabatan ?? '-';

                            $levelTujuan =
                                $jabatanTujuan?->level_jabatan;

                            $labelLevelTujuan = $levelTujuan !== null
                                ? 'Level ' . $levelTujuan
                                : '-';
                        @endphp

                        <option
                            value="{{ $hasil->id }}"

                            @selected(old('hasil_assessment_id') == $hasil->id)

                            data-nama="{{ $karyawan?->nama ?? '-' }}"
                            data-nik="{{ $karyawan?->nik ?? '-' }}"
                            data-assessment="{{ $assessment?->nama_assessment ?? '-' }}"
                            data-jabatan-asal="{{ $namaJabatanAsal }}"
                            data-jabatan-tujuan="{{ $namaJabatanTujuan }}"
                            data-level-tujuan="{{ $labelLevelTujuan }}"
                            data-nilai="{{ $hasil->nilai_akhir !== null
                                ? number_format($hasil->nilai_akhir, 2) : '-' }}"
                            data-standar="{{ $hasil->standar_nilai !== null
                                ? number_format($hasil->standar_nilai, 2) : '-' }}"
                        >

                            {{ $karyawan?->nama ?? '-' }}
                            | {{ $karyawan?->nik ?? '-' }}
                            | {{ $namaJabatanAsal }}

                            &rarr;

                            {{ $namaJabatanTujuan }}
                            ({{ $labelLevelTujuan }})

                            | Nilai: {{ $hasil->nilai_akhir !== null
                                ? number_format($hasil->nilai_akhir, 2) : '-' }}
                            | Lulus

                        </option>

                    @endforeach

                </select>

                <small id="helpAssessment"
                       class="{{ $helpTextClass }}">

                    Pilih hasil assessment lulus untuk pemindahan
                    dari jabatan Crew menuju jabatan operasional Level 1.

                </small>

                @error('hasil_assessment_id')
                    <p id="errorAssessment"
                       class="{{ $errorTextClass }}">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- =========================================
                 DETAIL ASSESSMENT OTOMATIS
            ========================================= --}}

            <div id="detailAssessmentPemindahan"
                 hidden
                 aria-live="polite"
                 class="min-w-0 rounded-xl border
                        border-[#e0e5df] bg-[#fafbf9] p-4
                        [&[hidden]]:!hidden">

                {{-- HEADER DETAIL ASSESSMENT --}}

                <div class="mb-4 flex flex-wrap
                            items-center justify-between
                            gap-3 border-b border-[#e0e5df] pb-3">

                    <h3 class="text-sm font-bold text-[#304c3f]">
                        Detail Hasil Assessment
                    </h3>

                    <span class="inline-flex items-center gap-1.5
                                 rounded-md border border-[#d3e3d6]
                                 bg-[#edf3ee] px-3 py-1.5
                                 text-xs font-semibold text-[#4c7b58]">

                        <svg aria-hidden="true"
                             class="h-3.5 w-3.5"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="2"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="m5 12 4 4L19 6"/>
                        </svg>

                        Lulus

                    </span>

                </div>

                {{-- INFORMASI KARYAWAN --}}

                <dl class="grid min-w-0 grid-cols-1
                           gap-x-5 gap-y-4 sm:grid-cols-2">

                    <div class="min-w-0">
                        <dt class="{{ $detailLabelClass }}">
                            Nama Karyawan
                        </dt>
                        <dd id="detailNamaKaryawan"
                            class="{{ $detailValueClass }}">
                            -
                        </dd>
                    </div>

                    <div class="min-w-0">
                        <dt class="{{ $detailLabelClass }}">
                            NIK
                        </dt>
                        <dd id="detailNikKaryawan"
                            class="{{ $detailValueClass }}">
                            -
                        </dd>
                    </div>

                    <div class="min-w-0 sm:col-span-2">
                        <dt class="{{ $detailLabelClass }}">
                            Nama Assessment
                        </dt>
                        <dd id="detailNamaAssessment"
                            class="{{ $detailValueClass }}">
                            -
                        </dd>
                    </div>

                </dl>

                {{-- =========================================
                     INFORMASI PERUBAHAN JABATAN
                ========================================= --}}

                <div class="mt-4 flex min-w-0 flex-col
                            items-stretch gap-3
                            rounded-lg border border-[#e0e5df]
                            bg-white p-3 sm:flex-row">

                    {{-- JABATAN ASAL --}}

                    <div class="min-w-0 flex-1
                                rounded-lg bg-[#f4f6f3] p-4">

                        <p class="{{ $detailLabelClass }}">
                            Jabatan Asal
                        </p>

                        <p id="detailJabatanAsal"
                           class="{{ $detailValueClass }}">
                            -
                        </p>

                        <p class="mt-1.5 text-xs text-gray-500">
                            Jabatan sebelum pemindahan
                        </p>

                    </div>

                    {{-- PANAH PERUBAHAN --}}

                    <div class="flex shrink-0 items-center
                                justify-center px-1">

                        <svg aria-hidden="true"
                             class="h-6 w-6 rotate-90
                                    text-[#4c7b58] sm:rotate-0"
                             viewBox="0 0 24 24" fill="none"
                             stroke="currentColor" stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">
                            <path d="M4 12h16"/>
                            <path d="m14 6 6 6-6 6"/>
                        </svg>

                    </div>

                    {{-- JABATAN TUJUAN --}}

                    <div class="min-w-0 flex-1 rounded-lg
                                border border-[#d3e3d6]
                                bg-[#edf3ee] p-4">

                        <p class="text-xs font-medium text-[#4c7b58]">
                            Jabatan Tujuan
                        </p>

                        <p id="detailJabatanTujuan"
                           class="{{ $detailValueClass }}">
                            -
                        </p>

                        <span id="detailLevelTujuan"
                              class="mt-2 inline-flex rounded-md
                                     border border-[#ead79c]
                                     bg-[#fdf6df] px-2.5 py-1
                                     text-xs font-semibold text-[#806719]">
                            -
                        </span>

                    </div>

                </div>

                {{-- =========================================
                     INFORMASI NILAI ASSESSMENT
                ========================================= --}}

                <div class="mt-4 grid min-w-0
                            grid-cols-2 gap-3">

                    <div class="min-w-0 rounded-lg
                                border border-[#d3e3d6]
                                bg-[#edf3ee] p-4">

                        <p class="text-xs font-medium text-gray-500">
                            Nilai Assessment
                        </p>

                        <p id="detailNilaiAssessment"
                           class="mt-2 text-2xl font-bold
                                  tabular-nums text-[#4c7b58]">
                            -
                        </p>

                    </div>

                    <div class="min-w-0 rounded-lg border
                                border-[#e0e5df] bg-white p-4">

                        <p class="text-xs font-medium text-gray-500">
                            Standar Nilai
                        </p>

                        <p id="detailStandarNilai"
                           class="mt-2 text-2xl font-bold
                                  tabular-nums text-[#304c3f]">
                            -
                        </p>

                    </div>

                </div>

            </div>

            {{-- =========================================
                 TANGGAL PENGAJUAN
            ========================================= --}}

            <div class="min-w-0">

                <label for="tanggal_pengajuan"
                       class="{{ $labelClass }}">

                    Tanggal Pengajuan
                    <span class="text-red-600">*</span>

                </label>

                <input type="date"
                       id="tanggal_pengajuan"
                       name="tanggal_pengajuan"
                       value="{{ old('tanggal_pengajuan', now()->toDateString()) }}"
                       required

                       @error('tanggal_pengajuan')
                           aria-invalid="true"
                           aria-describedby="errorTanggalPengajuan"
                       @enderror

                       class="{{ $inputClass }}
                              {{ $errors->has('tanggal_pengajuan')
                                  ? $errorInputClass : '' }}">

                @error('tanggal_pengajuan')
                    <p id="errorTanggalPengajuan"
                       class="{{ $errorTextClass }}">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- =========================================
                 CATATAN PENGAJUAN
            ========================================= --}}

            <div class="min-w-0">

                <label for="catatan"
                       class="{{ $labelClass }}">

                    Catatan

                    <span class="ml-1 text-xs
                                 font-normal text-gray-400">
                        (Opsional)
                    </span>

                </label>

                <textarea id="catatan"
                          name="catatan"
                          rows="5"
                          placeholder="Masukkan catatan pengajuan..."

                          @error('catatan')
                              aria-invalid="true"
                              aria-describedby="errorCatatan"
                          @enderror

                          class="{{ $textareaClass }}
                                 {{ $errors->has('catatan')
                                     ? $errorInputClass : '' }}">{{ old('catatan') }}</textarea>

                <small class="{{ $helpTextClass }}">
                    Tambahkan informasi atau keterangan terkait
                    pengajuan pemindahan jabatan apabila diperlukan.
                </small>

                @error('catatan')
                    <p id="errorCatatan"
                       class="{{ $errorTextClass }}">
                        {{ $message }}
                    </p>
                @enderror

            </div>

            {{-- =========================================
                 INFORMASI SEBELUM MENYIMPAN
            ========================================= --}}

            <div class="flex items-start gap-2.5 rounded-lg
                        border border-[#e0e5df] bg-[#f4f6f3]
                        px-4 py-3">

                <svg aria-hidden="true"
                     class="mt-0.5 h-4 w-4 shrink-0 text-[#4c7b58]"
                     viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="1.8"
                     stroke-linecap="round"
                     stroke-linejoin="round">
                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5M12 8h.01"/>
                </svg>

                <p class="text-xs leading-relaxed text-gray-600">

                    Pastikan data karyawan, hasil assessment,
                    dan jabatan tujuan sudah sesuai sebelum
                    menyimpan pengajuan.

                    Kolom bertanda
                    <span class="font-semibold text-red-600">*</span>
                    wajib diisi.

                </p>

            </div>

            {{-- =========================================
                 TOMBOL AKSI
            ========================================= --}}

            <div class="flex flex-wrap items-center
                        justify-end gap-2.5 border-t
                        border-[#e8ece8] pt-5">

                {{-- BATAL --}}

                <a href="{{ route('hrd.pemindahan-jabatan.index') }}"
                   class="{{ $buttonClass }}
                          {{ $redButtonClass }} min-w-[90px]">

                    Batal

                </a>

                {{-- SIMPAN PENGAJUAN --}}

                <button type="submit"
                        id="simpanPengajuanPemindahan"
                        @disabled($assessmentKosong)
                        class="{{ $buttonClass }}
                               {{ $greenButtonClass }} min-w-[160px]">

                    Simpan Pengajuan

                </button>

            </div>

        </form>

    </section>

</div>

{{-- =========================================
     JAVASCRIPT DETAIL ASSESSMENT OTOMATIS
========================================= --}}

<script>
    (() => {

        const page = document.getElementById('tpjPage');

        if (!page) return;

        const assessmentInput = page.querySelector(
            '#hasil_assessment_id'
        );

        const detailCard = page.querySelector(
            '#detailAssessmentPemindahan'
        );

        const simpanButton = page.querySelector(
            '#simpanPengajuanPemindahan'
        );

        if (!assessmentInput || !detailCard || !simpanButton) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | MENGISI INFORMASI ASSESSMENT
        |--------------------------------------------------------------------------
        */

        const setText = (id, value) => {

            const element = page.querySelector(`#${id}`);

            if (element) {
                element.textContent = value || '-';
            }

        };

        const updateDetailAssessment = () => {

            const selectedOption =
                assessmentInput.selectedOptions[0];

            const assessmentTerpilih = Boolean(
                !assessmentInput.disabled &&
                selectedOption &&
                selectedOption.value !== ''
            );

            // Tampilkan detail apabila assessment dipilih.
            detailCard.hidden = !assessmentTerpilih;

            // Aktifkan tombol simpan.
            simpanButton.disabled = !assessmentTerpilih;

            if (!assessmentTerpilih) return;

            const data = selectedOption.dataset;

            /*
             * INFORMASI KARYAWAN
             */

            setText('detailNamaKaryawan', data.nama);
            setText('detailNikKaryawan', data.nik);
            setText('detailNamaAssessment', data.assessment);

            /*
             * INFORMASI JABATAN
             */

            setText('detailJabatanAsal', data.jabatanAsal);
            setText('detailJabatanTujuan', data.jabatanTujuan);
            setText('detailLevelTujuan', data.levelTujuan);

            /*
             * INFORMASI NILAI ASSESSMENT
             */

            setText('detailNilaiAssessment', data.nilai);
            setText('detailStandarNilai', data.standar);

        };

        /*
        |--------------------------------------------------------------------------
        | EVENT PERUBAHAN HASIL ASSESSMENT
        |--------------------------------------------------------------------------
        */

        assessmentInput.addEventListener(
            'change',
            updateDetailAssessment
        );

        /*
        |--------------------------------------------------------------------------
        | INISIALISASI HALAMAN
        |--------------------------------------------------------------------------
        |
        | Menampilkan kembali informasi apabila terdapat
        | old input setelah kesalahan validasi.
        |
        */

        updateDetailAssessment();

    })();
</script>

@endsection