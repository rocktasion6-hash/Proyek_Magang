@extends('layouts.hrd')

@section('title', 'Detail Jabatan')
@section('page_title', 'Detail Jabatan')
@section('page_description', 'Informasi jabatan, standar nilai, daftar karyawan, dan assessment terkait.')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | DATA JABATAN
    |--------------------------------------------------------------------------
    */

    $isStruktural = $jabatan->tipe_jabatan === 'struktural';

    $isCrew = mb_strtolower(trim($jabatan->nama_jabatan)) === 'crew';

    $karyawans = $jabatan->karyawans;

    $assessments = $jabatan->assessments;

    $totalKaryawan = $karyawans->count();

    $totalAssessment = $assessments->count();

    $labelUrutan = [
        1 => 'Wakil Foreman',
        2 => 'Foreman',
        3 => 'Wakil Supervisor',
        4 => 'Supervisor',
        5 => 'Wakil General Manager',
        6 => 'Manager',
    ];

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

    $inputClass = '
        box-border block h-10 w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3 text-sm text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $fieldRowClass = '
        grid min-w-0 grid-cols-1
        items-start gap-2 py-4
        sm:grid-cols-[200px_minmax(0,1fr)]
        sm:gap-5
    ';

    $fieldLabelClass = '
        text-sm font-medium text-gray-500
    ';

    $fieldValueClass = '
        min-w-0 text-sm font-semibold
        leading-relaxed text-gray-800
        [overflow-wrap:anywhere]
    ';

    $tableHeaderClass = '
        px-4 py-3.5 text-xs
        font-bold text-[#304c3f]
        align-middle whitespace-nowrap
    ';

    $tableBodyClass = '
        px-4 py-4 text-sm
        leading-relaxed align-middle
        text-gray-700
    ';

    $tableWrapperClass = '
        w-full min-w-0 overflow-x-auto
        rounded-lg border border-[#e0e5df]
        [scrollbar-width:thin]
        [scrollbar-color:#c4d0c7_#f4f6f3]
    ';

    $greenBadgeClass = '
        inline-flex items-center justify-center
        whitespace-nowrap rounded-md
        border border-[#d3e3d6]
        bg-[#edf3ee] px-3 py-1.5
        text-xs font-semibold text-[#4c7b58]
    ';

    $yellowBadgeClass = '
        inline-flex items-center justify-center
        whitespace-nowrap rounded-md
        border border-[#ead79c]
        bg-[#fdf6df] px-3 py-1.5
        text-xs font-semibold text-[#806719]
    ';

    $countClass = '
        rounded-md bg-[#e8eee9]
        px-3 py-1.5 text-xs
        font-semibold tabular-nums
        text-[#304c3f]
    ';

@endphp

<div id="djJabatanPage"
     class="box-border w-full min-w-0
            max-w-full space-y-5">

    {{-- =========================================
         PESAN BERHASIL
    ========================================= --}}

    @if (session('success'))

        <div role="status"
             class="flex items-center gap-3
                    rounded-lg border
                    border-[#d3e3d6]
                    border-l-4 border-l-[#4c7b58]
                    bg-[#edf3ee] px-4 py-3.5
                    text-sm font-medium
                    text-[#304c3f]">

            <svg
                aria-hidden="true"
                class="h-5 w-5 shrink-0 text-[#4c7b58]"
                viewBox="0 0 24 24"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                stroke-linecap="round"
                stroke-linejoin="round">

                <circle cx="12" cy="12" r="9"/>
                <path d="m8 12 3 3 5-6"/>

            </svg>

            {{ session('success') }}

        </div>

    @endif

    {{-- =========================================
         INFORMASI JABATAN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        {{-- JUDUL BAGIAN DAN TOMBOL AKSI --}}

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold
                       text-[#304c3f]">

                Informasi Jabatan

            </h2>

            <div class="flex flex-wrap
                        items-center gap-2">

                {{-- TOMBOL KEMBALI --}}

                <a
                    href="{{ route('hrd.jabatan.index') }}"

                    class="{{ $buttonClass }}
                           {{ $outlineButtonClass }}
                           min-w-[100px]">

                    Kembali

                </a>

                {{-- TOMBOL EDIT --}}

                <a
                    href="{{ route('hrd.jabatan.edit', $jabatan) }}"

                    class="{{ $buttonClass }}
                           {{ $yellowButtonClass }}
                           min-w-[100px]">

                    Edit

                </a>

            </div>

        </div>

        {{-- DESKRIPSI BAGIAN --}}

        <p class="mb-4 mt-4 text-sm
                  leading-relaxed text-gray-500">

            Informasi lengkap mengenai tipe jabatan,
            hierarki, standar nilai assessment,
            dan jumlah karyawan.

        </p>

        {{-- =========================================
             DATA INFORMASI JABATAN
        ========================================= --}}

        <dl class="divide-y divide-[#e8ece8]">

            {{-- =========================================
                 NAMA JABATAN
            ========================================= --}}

            <div class="{{ $fieldRowClass }}">

                <dt class="{{ $fieldLabelClass }}">

                    Nama Jabatan

                </dt>

                <dd class="{{ $fieldValueClass }}">

                    {{ $jabatan->nama_jabatan }}

                </dd>

            </div>

            {{-- =========================================
                 TIPE JABATAN
            ========================================= --}}

            <div class="{{ $fieldRowClass }} !items-center">

                <dt class="{{ $fieldLabelClass }}">

                    Tipe Jabatan

                </dt>

                <dd>

                    @if ($isStruktural)

                        <span class="{{ $yellowBadgeClass }}">

                            Struktural

                        </span>

                    @else

                        <span class="{{ $greenBadgeClass }}">

                            Operasional

                        </span>

                    @endif

                </dd>

            </div>

            {{-- =========================================
                 URUTAN STRUKTURAL
            ========================================= --}}

            @if ($isStruktural)

                <div class="{{ $fieldRowClass }} !items-center">

                    <dt class="{{ $fieldLabelClass }}">

                        Urutan Struktural

                    </dt>

                    <dd class="flex min-w-0
                               flex-wrap items-center
                               gap-2">

                        <span class="inline-flex
                                     h-8 min-w-[32px]
                                     items-center
                                     justify-center rounded-md
                                     border border-[#ead79c]
                                     bg-[#fdf6df]
                                     px-2 text-sm
                                     font-semibold
                                     text-[#806719]">

                            {{ $jabatan->urutan_struktural ?? '-' }}

                        </span>

                        <span class="{{ $fieldValueClass }}">

                            {{ $labelUrutan[$jabatan->urutan_struktural] ?? '-' }}

                        </span>

                    </dd>

                </div>

            @else

                {{-- =========================================
                     LEVEL JABATAN OPERASIONAL
                ========================================= --}}

                <div class="{{ $fieldRowClass }} !items-center">

                    <dt class="{{ $fieldLabelClass }}">

                        Level Jabatan

                    </dt>

                    <dd>

                        @if ($isCrew)

                            <span class="inline-flex
                                         items-center rounded-md
                                         border border-gray-200
                                         bg-gray-100
                                         px-3 py-1.5
                                         text-xs font-medium
                                         text-gray-600">

                                Crew (Jabatan Awal)

                            </span>

                        @elseif ($jabatan->level_jabatan !== null)

                            <span class="{{ $yellowBadgeClass }}">

                                Level {{ $jabatan->level_jabatan }}

                            </span>

                        @else

                            <span class="text-sm text-gray-400">

                                -

                            </span>

                        @endif

                    </dd>

                </div>

            @endif

            {{-- =========================================
                 STANDAR NILAI ASSESSMENT
            ========================================= --}}

            <div class="{{ $fieldRowClass }} !items-center">

                <dt class="{{ $fieldLabelClass }}">

                    Standar Nilai

                </dt>

                <dd>

                    <span class="text-lg font-bold
                                 tabular-nums
                                 text-[#304c3f]">

                        {{ number_format($jabatan->standar_nilai, 2) }}

                    </span>

                </dd>

            </div>

            {{-- =========================================
                 JUMLAH KARYAWAN
            ========================================= --}}

            <div class="{{ $fieldRowClass }} !items-center">

                <dt class="{{ $fieldLabelClass }}">

                    Jumlah Karyawan

                </dt>

                <dd>

                    <span class="inline-flex items-center
                                 justify-center gap-2
                                 rounded-md border
                                 border-[#d3e3d6]
                                 bg-[#edf3ee]
                                 px-3 py-1.5 text-xs
                                 font-semibold tabular-nums
                                 text-[#304c3f]">

                        <svg
                            aria-hidden="true"
                            class="h-4 w-4 shrink-0
                                   text-[#4c7b58]"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>

                            <circle cx="9" cy="7" r="4"/>

                            <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>

                            <path d="M16 3.13a4 4 0 0 1 0 7.75"/>

                        </svg>

                        {{ $totalKaryawan }} Orang

                    </span>

                </dd>

            </div>

            {{-- =========================================
                 DESKRIPSI JABATAN
            ========================================= --}}

            <div class="{{ $fieldRowClass }}">

                <dt class="{{ $fieldLabelClass }}">

                    Deskripsi

                </dt>

                <dd class="min-w-0">

                    @if (filled($jabatan->deskripsi))

                        <p class="m-0 whitespace-pre-line
                                  text-sm leading-7
                                  text-gray-700
                                  text-left sm:text-justify
                                  [overflow-wrap:anywhere]">{{ trim($jabatan->deskripsi) }}</p>

                    @else

                        <p class="text-sm italic text-gray-400">

                            Belum ada deskripsi jabatan.

                        </p>

                    @endif

                </dd>

            </div>

        </dl>

    </section>

    {{-- =========================================
         KARYAWAN PADA JABATAN INI
    ========================================= --}}

    <section
        class="{{ $sectionClass }}"

        data-live-filter-section>

        {{-- =========================================
             JUDUL BAGIAN DAN LIVE SEARCH
        ========================================= --}}

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold
                       text-[#304c3f]">

                Karyawan pada Jabatan Ini

            </h2>

            {{-- FILTER PENCARIAN --}}

            <div class="flex min-w-0 flex-1
                        basis-[260px] flex-wrap
                        items-center justify-end gap-2">

                <div class="relative min-w-0
                            flex-1 basis-[160px]
                            max-w-[280px]">

                    <svg
                        aria-hidden="true"

                        class="pointer-events-none
                               absolute left-3 top-1/2
                               h-4 w-4 -translate-y-1/2
                               text-gray-400"

                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 4 4"/>

                    </svg>

                    <input
                        type="search"

                        data-filter-input

                        placeholder="Cari nama atau NIK..."

                        aria-label="Cari nama atau NIK karyawan"

                        autocomplete="off"

                        class="{{ $inputClass }} !pl-9">

                </div>

                {{-- TOMBOL RESET --}}

                <button
                    type="button"

                    data-filter-reset

                    class="{{ $buttonClass }}
                           {{ $outlineButtonClass }}
                           w-[76px]">

                    Reset

                </button>

            </div>

        </div>

        {{-- =========================================
             DESKRIPSI DAN JUMLAH KARYAWAN
        ========================================= --}}

        <div class="mb-4 mt-4 flex min-w-0
                    flex-wrap items-center
                    justify-between gap-3">

            <p class="text-sm leading-relaxed
                      text-gray-500">

                Daftar karyawan yang saat ini
                menempati jabatan ini.

            </p>

            <span
                data-filter-count
                data-item-label="Karyawan"

                role="status"
                aria-live="polite"

                class="{{ $countClass }}">

                {{ $totalKaryawan }} Karyawan

            </span>

        </div>

        {{-- =========================================
             TABEL KARYAWAN
        ========================================= --}}

        <div class="{{ $tableWrapperClass }}">

            <table class="w-full min-w-[640px]
                          table-fixed border-collapse
                          text-sm">

                <colgroup>

                    <col class="w-[60px]">

                    <col class="w-[160px]">

                    <col class="w-[40%]">

                    <col>

                </colgroup>

                <thead class="border-b
                              border-[#e0e5df]
                              bg-[#f4f6f3]">

                    <tr>

                        <th
                            scope="col"

                            class="{{ $tableHeaderClass }}
                                   text-center">

                            No

                        </th>

                        <th
                            scope="col"

                            class="{{ $tableHeaderClass }}
                                   text-left">

                            NIK

                        </th>

                        <th
                            scope="col"

                            class="{{ $tableHeaderClass }}
                                   text-left">

                            Nama Karyawan

                        </th>

                        <th
                            scope="col"

                            class="{{ $tableHeaderClass }}
                                   text-left">

                            Departemen

                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-[#e8ece8]">

                    @forelse ($karyawans as $karyawan)

                        <tr
                            data-filter-row

                            data-search="{{ $karyawan->nama . ' ' . $karyawan->nik }}"

                            class="transition-colors
                                   duration-150
                                   hover:bg-[#fafbf9]
                                   [&[hidden]]:!hidden">

                            {{-- NOMOR --}}

                            <td
                                data-row-number

                                class="{{ $tableBodyClass }}
                                       text-center tabular-nums">

                                {{ $loop->iteration }}

                            </td>

                            {{-- NIK --}}

                            <td class="{{ $tableBodyClass }}
                                       tabular-nums
                                       [overflow-wrap:anywhere]">

                                {{ $karyawan->nik }}

                            </td>

                            {{-- NAMA KARYAWAN --}}

                            <td class="{{ $tableBodyClass }}
                                       font-semibold
                                       text-[#304c3f]
                                       [overflow-wrap:anywhere]">

                                {{ $karyawan->nama }}

                            </td>

                            {{-- DEPARTEMEN --}}

                            <td class="{{ $tableBodyClass }}
                                       [overflow-wrap:anywhere]">

                                {{ $karyawan->departemen?->nama_departemen ?? '-' }}

                            </td>

                        </tr>

                    @empty

                        {{-- BELUM ADA KARYAWAN --}}

                        <tr>

                            <td colspan="4"
                                class="px-5 py-12 text-center">

                                <svg
                                    aria-hidden="true"

                                    class="mx-auto mb-3
                                           h-10 w-10
                                           text-[#9caf9f]"

                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">

                                    <path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/>

                                    <circle cx="9" cy="7" r="4"/>

                                    <path d="M22 21v-2a4 4 0 0 0-3-3.87"/>

                                    <path d="M16 3.13a4 4 0 0 1 0 7.75"/>

                                </svg>

                                <p class="text-sm font-semibold
                                          text-gray-700">

                                    Belum ada karyawan

                                </p>

                                <p class="mt-1.5 text-xs
                                          text-gray-500">

                                    Belum ada karyawan yang
                                    menempati jabatan ini.

                                </p>

                            </td>

                        </tr>

                    @endforelse

                    {{-- HASIL PENCARIAN KOSONG --}}

                    <tr
                        data-filter-empty

                        hidden

                        class="[&[hidden]]:!hidden">

                        <td colspan="4"
                            class="px-5 py-12 text-center">

                            <svg
                                aria-hidden="true"

                                class="mx-auto mb-3
                                       h-10 w-10
                                       text-[#9caf9f]"

                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <circle cx="10" cy="10" r="6"/>
                                <path d="m15 15 5 5"/>

                            </svg>

                            <p class="text-sm font-semibold
                                      text-gray-700">

                                Karyawan tidak ditemukan

                            </p>

                            <p class="mt-1.5 text-xs
                                      text-gray-500">

                                Tidak ada karyawan yang sesuai
                                dengan pencarian.

                            </p>

                            <button
                                type="button"

                                data-filter-reset

                                class="mt-4 text-sm font-semibold
                                       text-[#4c7b58]
                                       hover:text-[#2c4a3e]
                                       hover:underline">

                                Reset Pencarian

                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </section>

    {{-- =========================================
         ASSESSMENT YANG MENGGUNAKAN JABATAN INI
    ========================================= --}}

    <section
        class="{{ $sectionClass }}"

        data-live-filter-section>

        {{-- =========================================
             JUDUL BAGIAN DAN LIVE SEARCH
        ========================================= --}}

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold
                       text-[#304c3f]">

                Assessment yang Menggunakan Jabatan Ini

            </h2>

            {{-- FILTER PENCARIAN --}}

            <div class="flex min-w-0 flex-1
                        basis-[260px] flex-wrap
                        items-center justify-end gap-2">

                <div class="relative min-w-0
                            flex-1 basis-[160px]
                            max-w-[280px]">

                    <svg
                        aria-hidden="true"

                        class="pointer-events-none
                               absolute left-3 top-1/2
                               h-4 w-4 -translate-y-1/2
                               text-gray-400"

                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 4 4"/>

                    </svg>

                    <input
                        type="search"

                        data-filter-input

                        placeholder="Cari assessment..."

                        aria-label="Cari nama assessment"

                        autocomplete="off"

                        class="{{ $inputClass }} !pl-9">

                </div>

                {{-- TOMBOL RESET --}}

                <button
                    type="button"

                    data-filter-reset

                    class="{{ $buttonClass }}
                           {{ $outlineButtonClass }}
                           w-[76px]">

                    Reset

                </button>

            </div>

        </div>

        {{-- =========================================
             DESKRIPSI DAN JUMLAH ASSESSMENT
        ========================================= --}}

        <div class="mb-4 mt-4 flex min-w-0
                    flex-wrap items-center
                    justify-between gap-3">

            <p class="text-sm leading-relaxed
                      text-gray-500">

                Daftar assessment yang mengacu
                pada jabatan ini.

            </p>

            <span
                data-filter-count
                data-item-label="Assessment"

                role="status"
                aria-live="polite"

                class="{{ $countClass }}">

                {{ $totalAssessment }} Assessment

            </span>

        </div>

        {{-- =========================================
             TABEL ASSESSMENT
        ========================================= --}}

        <div class="{{ $tableWrapperClass }}">

            <table class="w-full min-w-[640px]
                          table-fixed border-collapse
                          text-sm">

                <colgroup>

                    <col class="w-[60px]">

                    <col>

                    <col class="w-[150px]">

                    <col class="w-[150px]">

                </colgroup>

                <thead class="border-b
                              border-[#e0e5df]
                              bg-[#f4f6f3]">

                    <tr>

                        <th
                            scope="col"

                            class="{{ $tableHeaderClass }}
                                   text-center">

                            No

                        </th>

                        <th
                            scope="col"

                            class="{{ $tableHeaderClass }}
                                   text-left">

                            Nama Assessment

                        </th>

                        <th
                            scope="col"

                            class="{{ $tableHeaderClass }}
                                   text-center">

                            Standar Nilai

                        </th>

                        <th
                            scope="col"

                            class="{{ $tableHeaderClass }}
                                   text-center">

                            Status

                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-[#e8ece8]">

                    @forelse ($assessments as $assessment)

                        @php

                            $status = mb_strtolower(
                                trim((string) $assessment->status)
                            );

                            $statusClass = match ($status) {

                                'aktif', 'active'
                                    => 'border-[#d3e3d6] bg-[#edf3ee] text-[#4c7b58]',

                                'nonaktif', 'non-aktif', 'tidak aktif', 'inactive'
                                    => 'border-red-200 bg-red-50 text-red-700',

                                'draft'
                                    => 'border-gray-200 bg-gray-100 text-gray-600',

                                'selesai'
                                    => 'border-blue-200 bg-blue-50 text-blue-700',

                                'dibatalkan'
                                    => 'border-red-200 bg-red-50 text-red-700',

                                default
                                    => 'border-gray-200 bg-gray-100 text-gray-600',

                            };

                        @endphp

                        <tr
                            data-filter-row

                            data-search="{{ $assessment->nama_assessment }}"

                            class="transition-colors
                                   duration-150
                                   hover:bg-[#fafbf9]
                                   [&[hidden]]:!hidden">

                            {{-- NOMOR --}}

                            <td
                                data-row-number

                                class="{{ $tableBodyClass }}
                                       text-center tabular-nums">

                                {{ $loop->iteration }}

                            </td>

                            {{-- NAMA ASSESSMENT --}}

                            <td class="{{ $tableBodyClass }}
                                       font-semibold
                                       text-[#304c3f]
                                       [overflow-wrap:anywhere]">

                                {{ $assessment->nama_assessment }}

                            </td>

                            {{-- STANDAR NILAI --}}

                            <td class="{{ $tableBodyClass }}
                                       text-center font-semibold
                                       tabular-nums
                                       text-[#304c3f]">

                                {{ number_format($assessment->standar_nilai, 2) }}

                            </td>

                            {{-- STATUS ASSESSMENT --}}

                            <td class="{{ $tableBodyClass }}
                                       text-center">

                                <span class="inline-flex
                                             items-center
                                             justify-center
                                             whitespace-nowrap
                                             rounded-md border
                                             px-3 py-1.5
                                             text-xs font-semibold
                                             {{ $statusClass }}">

                                    {{ ucfirst($assessment->status ?? '') ?: '-' }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        {{-- BELUM ADA ASSESSMENT --}}

                        <tr>

                            <td colspan="4"
                                class="px-5 py-12 text-center">

                                <svg
                                    aria-hidden="true"

                                    class="mx-auto mb-3
                                           h-10 w-10
                                           text-[#9caf9f]"

                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="1.5"
                                    stroke-linecap="round"
                                    stroke-linejoin="round">

                                    <rect
                                        x="5"
                                        y="4"
                                        width="14"
                                        height="17"
                                        rx="2"/>

                                    <path d="M9 9h6"/>
                                    <path d="M9 13h6"/>
                                    <path d="M9 17h4"/>

                                </svg>

                                <p class="text-sm font-semibold
                                          text-gray-700">

                                    Belum ada assessment

                                </p>

                                <p class="mt-1.5 text-xs
                                          text-gray-500">

                                    Belum ada assessment yang
                                    menggunakan jabatan ini.

                                </p>

                            </td>

                        </tr>

                    @endforelse

                    {{-- HASIL PENCARIAN KOSONG --}}

                    <tr
                        data-filter-empty

                        hidden

                        class="[&[hidden]]:!hidden">

                        <td colspan="4"
                            class="px-5 py-12 text-center">

                            <svg
                                aria-hidden="true"

                                class="mx-auto mb-3
                                       h-10 w-10
                                       text-[#9caf9f]"

                                viewBox="0 0 24 24"
                                fill="none"
                                stroke="currentColor"
                                stroke-width="1.5"
                                stroke-linecap="round"
                                stroke-linejoin="round">

                                <circle cx="10" cy="10" r="6"/>
                                <path d="m15 15 5 5"/>

                            </svg>

                            <p class="text-sm font-semibold
                                      text-gray-700">

                                Assessment tidak ditemukan

                            </p>

                            <p class="mt-1.5 text-xs
                                      text-gray-500">

                                Tidak ada assessment yang
                                sesuai dengan pencarian.

                            </p>

                            <button
                                type="button"

                                data-filter-reset

                                class="mt-4 text-sm font-semibold
                                       text-[#4c7b58]
                                       hover:text-[#2c4a3e]
                                       hover:underline">

                                Reset Pencarian

                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </section>

</div>

{{-- =========================================
     JAVASCRIPT LIVE FILTER

     Digunakan untuk tabel Karyawan
     dan tabel Assessment secara terpisah.
========================================= --}}

<script>
    (() => {

        const page = document.getElementById(
            'djJabatanPage'
        );

        if (!page) return;

        /*
        |--------------------------------------------------------------------------
        | NORMALISASI PENCARIAN
        |--------------------------------------------------------------------------
        */

        const normalizeText = (value) => {

            return String(value ?? '')
                .toLowerCase()
                .trim()
                .replace(/\s+/g, ' ');

        };

        /*
        |--------------------------------------------------------------------------
        | INISIALISASI FILTER SETIAP BAGIAN
        |--------------------------------------------------------------------------
        */

        const sections = page.querySelectorAll(
            '[data-live-filter-section]'
        );

        sections.forEach((section) => {

            const searchInput = section.querySelector(
                '[data-filter-input]'
            );

            const resetButtons = section.querySelectorAll(
                '[data-filter-reset]'
            );

            const countElement = section.querySelector(
                '[data-filter-count]'
            );

            const emptyState = section.querySelector(
                '[data-filter-empty]'
            );

            const rows = Array.from(
                section.querySelectorAll(
                    '[data-filter-row]'
                )
            );

            if (
                !searchInput ||
                !countElement ||
                !emptyState
            ) {
                return;
            }

            const totalData = rows.length;

            const itemLabel =
                countElement.dataset.itemLabel || 'Data';

            /*
            |--------------------------------------------------------------------------
            | FILTER OTOMATIS
            |--------------------------------------------------------------------------
            */

            const applyFilter = () => {

                const keyword = normalizeText(
                    searchInput.value
                );

                let visibleCount = 0;

                rows.forEach((row) => {

                    const searchText = normalizeText(
                        row.dataset.search
                    );

                    const isMatch =
                        keyword === '' ||
                        searchText.includes(keyword);

                    row.hidden = !isMatch;

                    /*
                     * Perbarui nomor urut berdasarkan
                     * hasil pencarian.
                     */

                    if (isMatch) {

                        visibleCount++;

                        const rowNumber = row.querySelector(
                            '[data-row-number]'
                        );

                        if (rowNumber) {

                            rowNumber.textContent =
                                visibleCount;

                        }

                    }

                });

                /*
                |--------------------------------------------------------------------------
                | UPDATE JUMLAH DATA
                |--------------------------------------------------------------------------
                */

                countElement.textContent = keyword

                    ? `${visibleCount} dari ${totalData} ${itemLabel}`

                    : `${totalData} ${itemLabel}`;

                /*
                |--------------------------------------------------------------------------
                | TAMPILKAN HASIL PENCARIAN KOSONG
                |--------------------------------------------------------------------------
                */

                emptyState.hidden = !(
                    totalData > 0 &&
                    visibleCount === 0
                );

            };

            /*
            |--------------------------------------------------------------------------
            | RESET PENCARIAN
            |--------------------------------------------------------------------------
            */

            const resetFilter = () => {

                searchInput.value = '';

                applyFilter();

                searchInput.focus();

            };

            /*
            |--------------------------------------------------------------------------
            | EVENT LIVE SEARCH
            |--------------------------------------------------------------------------
            */

            searchInput.addEventListener(
                'input',
                applyFilter
            );

            /*
            |--------------------------------------------------------------------------
            | EVENT TOMBOL RESET
            |--------------------------------------------------------------------------
            */

            resetButtons.forEach((button) => {

                button.addEventListener(
                    'click',
                    resetFilter
                );

            });

            /*
            |--------------------------------------------------------------------------
            | INISIALISASI
            |--------------------------------------------------------------------------
            */

            applyFilter();

        });

    })();
</script>

@endsection