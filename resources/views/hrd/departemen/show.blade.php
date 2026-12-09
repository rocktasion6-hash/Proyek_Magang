@extends('layouts.hrd')

@section('title', 'Detail Departemen')
@section('page_title', 'Detail Departemen')
@section('page_description', 'Informasi departemen dan daftar karyawan yang terdaftar di dalamnya.')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | DATA DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    $karyawans = $departemen->karyawans;

    $totalKaryawan = $karyawans->count();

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
        align-middle
    ';

    $tableBodyClass = '
        px-4 py-4 text-sm
        leading-relaxed align-middle
        text-gray-700
    ';

@endphp

<div id="ddDepartemenPage"
     class="box-border w-full min-w-0
            max-w-full space-y-5">

    {{-- =========================================
         INFORMASI DEPARTEMEN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        {{-- =========================================
             JUDUL BAGIAN DAN TOMBOL AKSI
        ========================================= --}}

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold
                       text-[#304c3f]">

                Informasi Departemen

            </h2>

            {{-- TOMBOL AKSI --}}

            <div class="flex flex-wrap
                        items-center gap-2">

                {{-- TOMBOL KEMBALI --}}

                <a
                    href="{{ route('hrd.departemen.index') }}"

                    class="{{ $buttonClass }}
                           {{ $outlineButtonClass }}
                           min-w-[100px]">

                    Kembali

                </a>

                {{-- TOMBOL EDIT --}}

                <a
                    href="{{ route('hrd.departemen.edit', $departemen) }}"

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

            Informasi lengkap departemen dan jumlah
            karyawan yang terdaftar di dalamnya.

        </p>

        {{-- =========================================
             DATA INFORMASI DEPARTEMEN
        ========================================= --}}

        <dl class="divide-y divide-[#e8ece8]">

            {{-- =========================================
                 NAMA DEPARTEMEN
            ========================================= --}}

            <div class="grid min-w-0 grid-cols-1
                        items-start gap-2 py-4
                        sm:grid-cols-[200px_minmax(0,1fr)]
                        sm:gap-5">

                <dt class="{{ $fieldLabelClass }}">

                    Nama Departemen

                </dt>

                <dd class="{{ $fieldValueClass }}">

                    {{ $departemen->nama_departemen }}

                </dd>

            </div>

            {{-- =========================================
                 JUMLAH KARYAWAN
            ========================================= --}}

            <div class="grid min-w-0 grid-cols-1
                        items-center gap-2 py-4
                        sm:grid-cols-[200px_minmax(0,1fr)]
                        sm:gap-5">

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
                 DESKRIPSI DEPARTEMEN
            ========================================= --}}

            <div class="grid min-w-0 grid-cols-1
                        items-start gap-2 py-4
                        sm:grid-cols-[200px_minmax(0,1fr)]
                        sm:gap-5">

                <dt class="{{ $fieldLabelClass }}">

                    Deskripsi

                </dt>

                <dd class="min-w-0 text-sm
                           leading-relaxed text-gray-700
                           whitespace-pre-line
                           [overflow-wrap:anywhere]">

                    {{ $departemen->deskripsi ?: '-' }}

                </dd>

            </div>

        </dl>

    </section>

    {{-- =========================================
         DAFTAR KARYAWAN DALAM DEPARTEMEN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        {{-- =========================================
             JUDUL BAGIAN DAN LIVE SEARCH
        ========================================= --}}

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="shrink-0 text-base
                       font-bold text-[#304c3f]">

                Karyawan dalam Departemen

            </h2>

            {{-- =========================================
                 FILTER PENCARIAN
            ========================================= --}}

            <div class="flex min-w-0 flex-1
                        basis-[300px] flex-wrap
                        items-center justify-end
                        gap-2">

                {{-- KOLOM PENCARIAN --}}

                <div class="relative min-w-0
                            flex-1 basis-[180px]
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
                        id="searchKaryawanDepartemen"

                        placeholder="Cari nama atau NIK..."

                        aria-label="Cari nama atau NIK karyawan"

                        autocomplete="off"

                        class="{{ $inputClass }} !pl-9">

                </div>

                {{-- TOMBOL RESET --}}

                <button
                    type="button"
                    id="resetKaryawanDepartemen"

                    class="{{ $buttonClass }}
                           {{ $outlineButtonClass }}
                           w-[76px]">

                    Reset

                </button>

            </div>

        </div>

        {{-- =========================================
             DESKRIPSI DAN JUMLAH DATA
        ========================================= --}}

        <div class="mb-4 mt-4 flex min-w-0
                    flex-wrap items-center
                    justify-between gap-3">

            <p class="text-sm leading-relaxed
                      text-gray-500">

                Daftar karyawan yang terdaftar
                pada departemen ini.

            </p>

            <span
                id="jumlahKaryawanDepartemen"

                role="status"
                aria-live="polite"

                class="rounded-md bg-[#e8eee9]
                       px-3 py-1.5 text-xs
                       font-semibold tabular-nums
                       text-[#304c3f]">

                {{ $totalKaryawan }} Karyawan

            </span>

        </div>

        {{-- =========================================
             TABEL KARYAWAN
        ========================================= --}}

        <div class="w-full min-w-0
                    overflow-x-auto rounded-lg
                    border border-[#e0e5df]
                    [scrollbar-width:thin]
                    [scrollbar-color:#c4d0c7_#f4f6f3]">

            <table class="w-full min-w-[640px]
                          table-fixed border-collapse
                          text-sm">

                {{-- LEBAR KOLOM --}}

                <colgroup>

                    <col class="w-[60px]">

                    <col class="w-[160px]">

                    <col class="w-[40%]">

                    <col>

                </colgroup>

                {{-- =========================================
                     HEADER TABEL
                ========================================= --}}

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

                            Jabatan

                        </th>

                    </tr>

                </thead>

                {{-- =========================================
                     DATA KARYAWAN
                ========================================= --}}

                <tbody
                    id="tabelKaryawanDepartemen"

                    class="divide-y divide-[#e8ece8]">

                    @forelse ($karyawans as $karyawan)

                        <tr
                            data-karyawan-row

                            data-nama="{{ $karyawan->nama }}"

                            data-nik="{{ $karyawan->nik }}"

                            class="transition-colors
                                   duration-150
                                   hover:bg-[#fafbf9]
                                   [&[hidden]]:!hidden">

                            {{-- NOMOR --}}

                            <td
                                data-nomor-karyawan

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
                                       text-gray-800
                                       [overflow-wrap:anywhere]">

                                {{ $karyawan->nama }}

                            </td>

                            {{-- JABATAN --}}

                            <td class="{{ $tableBodyClass }}
                                       [overflow-wrap:anywhere]">

                                {{ $karyawan->jabatan?->nama_jabatan ?? '-' }}

                            </td>

                        </tr>

                    @empty

                        {{-- =========================================
                             BELUM ADA KARYAWAN
                        ========================================= --}}

                        <tr>

                            <td colspan="4"
                                class="px-5 py-12
                                       text-center">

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

                                <p class="text-sm
                                          font-semibold
                                          text-gray-700">

                                    Belum ada karyawan

                                </p>

                                <p class="mt-1.5 text-xs
                                          text-gray-500">

                                    Belum ada karyawan yang
                                    terdaftar pada departemen ini.

                                </p>

                            </td>

                        </tr>

                    @endforelse

                    {{-- =========================================
                         HASIL PENCARIAN KOSONG
                    ========================================= --}}

                    <tr
                        id="karyawanDepartemenEmpty"

                        hidden

                        class="[&[hidden]]:!hidden">

                        <td colspan="4"
                            class="px-5 py-12
                                   text-center">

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

                            <p class="text-sm
                                      font-semibold
                                      text-gray-700">

                                Karyawan tidak ditemukan

                            </p>

                            <p class="mt-1.5 text-xs
                                      text-gray-500">

                                Tidak ada karyawan yang sesuai
                                dengan nama atau NIK yang dicari.

                            </p>

                            <button
                                type="button"
                                id="resetKaryawanDepartemenEmpty"

                                class="mt-4 text-sm
                                       font-semibold
                                       text-[#4c7b58]
                                       transition-colors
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
     JAVASCRIPT LIVE SEARCH KARYAWAN
========================================= --}}

<script>

    (() => {

        const page = document.getElementById(
            'ddDepartemenPage'
        );

        if (!page) return;

        const searchInput = document.getElementById(
            'searchKaryawanDepartemen'
        );

        const resetButton = document.getElementById(
            'resetKaryawanDepartemen'
        );

        const resetEmptyButton = document.getElementById(
            'resetKaryawanDepartemenEmpty'
        );

        const jumlahData = document.getElementById(
            'jumlahKaryawanDepartemen'
        );

        const emptyState = document.getElementById(
            'karyawanDepartemenEmpty'
        );

        const rows = Array.from(
            page.querySelectorAll('[data-karyawan-row]')
        );

        if (
            !searchInput ||
            !resetButton ||
            !jumlahData ||
            !emptyState
        ) {
            return;
        }

        const totalKaryawan = rows.length;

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
        | FILTER KARYAWAN OTOMATIS
        |--------------------------------------------------------------------------
        */

        const filterKaryawan = () => {

            const keyword = normalizeText(
                searchInput.value
            );

            let jumlahTampil = 0;

            rows.forEach((row) => {

                const nama = normalizeText(
                    row.dataset.nama
                );

                const nik = normalizeText(
                    row.dataset.nik
                );

                const cocok =
                    keyword === '' ||
                    nama.includes(keyword) ||
                    nik.includes(keyword);

                row.hidden = !cocok;

                if (cocok) {

                    jumlahTampil++;

                    const nomor = row.querySelector(
                        '[data-nomor-karyawan]'
                    );

                    if (nomor) {

                        nomor.textContent = jumlahTampil;

                    }

                }

            });

            /*
            |--------------------------------------------------------------------------
            | UPDATE JUMLAH DATA
            |--------------------------------------------------------------------------
            */

            jumlahData.textContent = keyword

                ? `${jumlahTampil} dari ${totalKaryawan} Karyawan`

                : `${totalKaryawan} Karyawan`;

            /*
            |--------------------------------------------------------------------------
            | TAMPILKAN PESAN JIKA TIDAK DITEMUKAN
            |--------------------------------------------------------------------------
            */

            emptyState.hidden = !(
                totalKaryawan > 0 &&
                jumlahTampil === 0
            );

        };

        /*
        |--------------------------------------------------------------------------
        | RESET PENCARIAN
        |--------------------------------------------------------------------------
        */

        const resetFilter = () => {

            searchInput.value = '';

            filterKaryawan();

            searchInput.focus();

        };

        /*
        |--------------------------------------------------------------------------
        | EVENT LISTENER
        |--------------------------------------------------------------------------
        */

        searchInput.addEventListener(
            'input',
            filterKaryawan
        );

        resetButton.addEventListener(
            'click',
            resetFilter
        );

        if (resetEmptyButton) {

            resetEmptyButton.addEventListener(
                'click',
                resetFilter
            );

        }

        /*
        |--------------------------------------------------------------------------
        | INISIALISASI
        |--------------------------------------------------------------------------
        */

        filterKaryawan();

    })();

</script>

@endsection