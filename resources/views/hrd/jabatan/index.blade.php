@extends('layouts.hrd')

@section('title', 'Manajemen Jabatan')
@section('page_title', 'Manajemen Jabatan')
@section('page_description', 'Mengelola jabatan, level, dan standar nilai assessment.')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | DATA JABATAN
    |--------------------------------------------------------------------------
    */

    $totalJabatan = $jabatans->total();

    $firstNum = $jabatans->firstItem() ?? 0;

    $lastNum = $jabatans->lastItem() ?? 0;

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
        bg-white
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

    $redButtonClass = '
        border-red-300 bg-white
        text-red-600
        hover:border-red-600
        hover:bg-red-50
        focus-visible:outline-red-600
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

    $selectClass = '
        box-border block h-10 min-w-0
        cursor-pointer rounded-lg border
        border-[#dce3dc] bg-white px-3
        text-sm text-gray-800 outline-none
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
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

    $dropdownLinkClass = '
        block rounded-md px-3 py-2.5
        text-sm text-[#304c3f]
        transition-colors duration-150
        hover:bg-[#edf3ee]
    ';

@endphp

<div id="mjJabatanPage"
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
         DAFTAR JABATAN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        {{-- =========================================
             HEADER DAN LIVE FILTER
        ========================================= --}}

        <div class="flex min-w-0 flex-wrap
                    items-center justify-between
                    gap-3 border-b
                    border-[#e0e5df]
                    px-5 py-4">

            <h2 class="shrink-0 text-base
                       font-bold text-[#304c3f]">

                Daftar Jabatan

            </h2>

            {{-- =========================================
                 FORM LIVE FILTER
            ========================================= --}}

            <form
                id="formFilterJabatan"

                method="GET"

                action="{{ route('hrd.jabatan.index') }}"

                class="flex min-w-0 flex-1
                       basis-[500px] flex-wrap
                       items-center justify-end
                       gap-2">

                {{-- =========================================
                     INPUT PENCARIAN
                ========================================= --}}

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

                        id="searchJabatan"

                        name="search"

                        value="{{ request('search') }}"

                        placeholder="Cari jabatan..."

                        aria-label="Cari nama jabatan"

                        autocomplete="off"

                        class="{{ $inputClass }} !pl-9">

                </div>

                {{-- =========================================
                     FILTER TIPE JABATAN
                ========================================= --}}

                <select
                    id="filterTipeJabatan"

                    name="tipe_jabatan"

                    aria-label="Filter tipe jabatan"

                    class="{{ $selectClass }}
                           w-[155px] max-sm:flex-1">

                    <option value="">

                        Semua Tipe

                    </option>

                    <option
                        value="operasional"

                        @selected(request('tipe_jabatan') === 'operasional')>

                        Operasional

                    </option>

                    <option
                        value="struktural"

                        @selected(request('tipe_jabatan') === 'struktural')>

                        Struktural

                    </option>

                </select>

                {{-- =========================================
                     TOMBOL RESET
                ========================================= --}}

                <a
                    id="resetFilterJabatan"

                    href="{{ route('hrd.jabatan.index') }}"

                    class="{{ $buttonClass }}
                           {{ $outlineButtonClass }}
                           w-[76px]">

                    Reset

                </a>

                {{-- FALLBACK JIKA JAVASCRIPT NONAKTIF --}}

                <noscript>

                    <button
                        type="submit"

                        class="{{ $buttonClass }}
                               {{ $greenButtonClass }}">

                        Filter

                    </button>

                </noscript>

                {{-- =========================================
                     TOTAL JABATAN
                ========================================= --}}

                <span
                    id="totalJabatan"

                    role="status"
                    aria-live="polite"

                    class="inline-flex shrink-0
                           items-center gap-2
                           px-2 text-xs text-gray-500">

                    Total Jabatan

                    <strong class="rounded-md
                                   bg-[#e8eee9]
                                   px-3 py-1.5
                                   font-semibold
                                   tabular-nums
                                   text-[#304c3f]">

                        {{ $totalJabatan }}

                    </strong>

                </span>

            </form>

        </div>

        {{-- =========================================
             STATUS LIVE FILTER
        ========================================= --}}

        <div
            id="statusFilterJabatan"

            role="status"
            aria-live="polite"

            class="sr-only">

        </div>

        {{-- =========================================
             HASIL FILTER DAN PAGINATION
        ========================================= --}}

        <div
            id="jabatanResults"

            aria-busy="false"

            class="min-w-0 transition-opacity
                   duration-150">

            {{-- =========================================
                 TABEL JABATAN
            ========================================= --}}

            <div
                data-jabatan-table-wrapper

                class="w-full min-w-0
                       overflow-x-auto
                       [scrollbar-width:thin]
                       [scrollbar-color:#c4d0c7_#f4f6f3]">

                <table class="w-full min-w-[1050px]
                              table-fixed border-collapse
                              text-sm">

                    {{-- =========================================
                         LEBAR KOLOM
                    ========================================= --}}

                    <colgroup>

                        <col class="w-[55px]">

                        <col>

                        <col class="w-[155px]">

                        <col class="w-[175px]">

                        <col class="w-[125px]">

                        <col class="w-[130px]">

                        <col class="w-[220px]">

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

                                Jabatan

                            </th>

                            <th
                                scope="col"

                                class="{{ $tableHeaderClass }}
                                       text-center">

                                Tipe

                            </th>

                            <th
                                scope="col"

                                class="{{ $tableHeaderClass }}
                                       text-left">

                                Level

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

                                Karyawan

                            </th>

                            <th
                                scope="col"

                                class="{{ $tableHeaderClass }}
                                       text-center">

                                Aksi

                            </th>

                        </tr>

                    </thead>

                    {{-- =========================================
                         DATA JABATAN
                    ========================================= --}}

                    <tbody class="divide-y
                                  divide-[#e8ece8]">

                        @forelse ($jabatans as $jabatan)

                            @php

                                $isStruktural =
                                    $jabatan->tipe_jabatan === 'struktural';

                                $isCrew =
                                    mb_strtolower(
                                        trim($jabatan->nama_jabatan)
                                    ) === 'crew';

                            @endphp

                            <tr class="transition-colors
                                       duration-150
                                       hover:bg-[#fafbf9]">

                                {{-- =========================================
                                     NOMOR
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center
                                           tabular-nums">

                                    {{ $jabatans->firstItem() + $loop->index }}

                                </td>

                                {{-- =========================================
                                     NAMA JABATAN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           font-semibold
                                           text-[#304c3f]
                                           [overflow-wrap:anywhere]">

                                    {{ $jabatan->nama_jabatan }}

                                </td>

                                {{-- =========================================
                                     TIPE JABATAN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center">

                                    @if ($isStruktural)

                                        {{-- STRUKTURAL --}}

                                        <span class="inline-flex
                                                     items-center
                                                     justify-center
                                                     whitespace-nowrap
                                                     rounded-md border
                                                     border-[#ead79c]
                                                     bg-[#fdf6df]
                                                     px-3 py-1.5
                                                     text-xs font-semibold
                                                     text-[#806719]">

                                            Struktural

                                            @if ($jabatan->urutan_struktural)

                                                <span class="ml-1">

                                                    ({{ $jabatan->urutan_struktural }})

                                                </span>

                                            @endif

                                        </span>

                                    @else

                                        {{-- OPERASIONAL --}}

                                        <span class="inline-flex
                                                     items-center
                                                     justify-center
                                                     whitespace-nowrap
                                                     rounded-md border
                                                     border-[#d3e3d6]
                                                     bg-[#edf3ee]
                                                     px-3 py-1.5
                                                     text-xs font-semibold
                                                     text-[#4c7b58]">

                                            Operasional

                                        </span>

                                    @endif

                                </td>

                                {{-- =========================================
                                     LEVEL JABATAN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           [overflow-wrap:anywhere]">

                                    @if ($isStruktural)

                                        <span class="font-medium
                                                     text-gray-700">

                                            {{ $labelUrutan[$jabatan->urutan_struktural] ?? '-' }}

                                        </span>

                                    @elseif ($isCrew)

                                        <span class="inline-flex
                                                     rounded-md
                                                     border border-gray-200
                                                     bg-gray-100
                                                     px-2.5 py-1
                                                     text-xs font-medium
                                                     text-gray-600">

                                            Crew

                                        </span>

                                    @elseif ($jabatan->level_jabatan !== null)

                                        <span class="font-medium
                                                     text-gray-700">

                                            Level {{ $jabatan->level_jabatan }}

                                        </span>

                                    @else

                                        <span class="text-gray-400">

                                            -

                                        </span>

                                    @endif

                                </td>

                                {{-- =========================================
                                     STANDAR NILAI
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center
                                           font-semibold
                                           tabular-nums
                                           text-[#304c3f]">

                                    {{ number_format($jabatan->standar_nilai, 2) }}

                                </td>

                                {{-- =========================================
                                     JUMLAH KARYAWAN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center">

                                    <span class="inline-flex
                                                 items-center
                                                 justify-center
                                                 whitespace-nowrap
                                                 rounded-md border
                                                 border-[#d3e3d6]
                                                 bg-[#edf3ee]
                                                 px-3 py-1.5
                                                 text-xs font-semibold
                                                 tabular-nums
                                                 text-[#304c3f]">

                                        {{ $jabatan->karyawans_count }} Orang

                                    </span>

                                </td>

                                {{-- =========================================
                                     AKSI JABATAN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center">

                                    <div class="inline-flex
                                                items-center
                                                justify-center
                                                gap-2">

                                        {{-- =========================================
                                             TOMBOL KELOLA
                                        ========================================= --}}

                                        <button
                                            type="button"

                                            data-kelola-jabatan

                                            popovertarget="aksi-jabatan-{{ $jabatan->id }}"

                                            aria-controls="aksi-jabatan-{{ $jabatan->id }}"

                                            aria-label="Kelola {{ $jabatan->nama_jabatan }}"

                                            aria-expanded="false"

                                            class="{{ $buttonClass }}
                                                   {{ $greenButtonClass }}
                                                   group w-[92px]">

                                            Kelola

                                            <svg
                                                aria-hidden="true"

                                                class="h-3.5 w-3.5
                                                       shrink-0
                                                       transition-transform
                                                       duration-150
                                                       group-aria-expanded:rotate-180
                                                       motion-reduce:transition-none"

                                                viewBox="0 0 16 16"
                                                fill="none"
                                                stroke="currentColor"
                                                stroke-width="1.7"
                                                stroke-linecap="round"
                                                stroke-linejoin="round">

                                                <path d="m3 6 5 5 5-5"/>

                                            </svg>

                                        </button>

                                        {{-- =========================================
                                             DROPDOWN KELOLA
                                        ========================================= --}}

                                        <div
                                            popover="auto"

                                            id="aksi-jabatan-{{ $jabatan->id }}"

                                            data-menu-jabatan

                                            class="fixed inset-auto m-0
                                                   hidden w-[208px]
                                                   max-w-[calc(100vw-16px)]
                                                   overflow-y-auto
                                                   rounded-xl border
                                                   border-[#dce3dc]
                                                   bg-white p-1.5
                                                   text-left shadow-lg
                                                   [&:popover-open]:block">

                                            {{-- TAMBAH JABATAN --}}

                                            <a
                                                href="{{ route('hrd.jabatan.create') }}"

                                                class="{{ $dropdownLinkClass }}
                                                       bg-[#edf3ee]
                                                       font-semibold">

                                                Tambah Jabatan

                                            </a>

                                            {{-- DETAIL JABATAN --}}

                                            <a
                                                href="{{ route('hrd.jabatan.show', $jabatan) }}"

                                                class="{{ $dropdownLinkClass }}">

                                                Detail Jabatan

                                            </a>

                                            {{-- EDIT JABATAN --}}

                                            <a
                                                href="{{ route('hrd.jabatan.edit', $jabatan) }}"

                                                class="{{ $dropdownLinkClass }}">

                                                Edit Jabatan

                                            </a>

                                        </div>

                                        {{-- =========================================
                                             TOMBOL HAPUS
                                        ========================================= --}}

                                        <form
                                            method="POST"

                                            action="{{ route('hrd.jabatan.destroy', $jabatan) }}"

                                            class="inline"

                                            onsubmit="return confirm('Yakin ingin menghapus jabatan ini?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"

                                                class="{{ $buttonClass }}
                                                       {{ $redButtonClass }}
                                                       w-[78px]">

                                                Hapus

                                            </button>

                                        </form>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            {{-- =========================================
                                 DATA JABATAN KOSONG
                            ========================================= --}}

                            <tr>

                                <td colspan="7"
                                    class="px-5 py-12
                                           text-center">

                                    @if (
                                        request()->filled('search') ||
                                        request()->filled('tipe_jabatan')
                                    )

                                        {{-- HASIL FILTER KOSONG --}}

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

                                            Jabatan tidak ditemukan

                                        </p>

                                        <p class="mt-1.5 text-xs
                                                  text-gray-500">

                                            Tidak ada jabatan yang
                                            sesuai dengan pencarian
                                            atau filter yang dipilih.

                                        </p>

                                        <button
                                            type="button"

                                            data-reset-filter-jabatan

                                            class="mt-4 text-sm
                                                   font-semibold
                                                   text-[#4c7b58]
                                                   transition-colors
                                                   hover:text-[#2c4a3e]
                                                   hover:underline">

                                            Reset Filter

                                        </button>

                                    @else

                                        {{-- BELUM ADA DATA JABATAN --}}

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
                                                x="3"
                                                y="7"
                                                width="18"
                                                height="14"
                                                rx="2"/>

                                            <path d="M8 7V3h8v4"/>
                                            <path d="M3 13h18"/>

                                        </svg>

                                        <p class="text-sm
                                                  font-semibold
                                                  text-gray-700">

                                            Belum ada jabatan

                                        </p>

                                        <p class="mt-1.5 text-xs
                                                  text-gray-500">

                                            Belum ada data jabatan
                                            yang terdaftar pada sistem.

                                        </p>

                                        <a
                                            href="{{ route('hrd.jabatan.create') }}"

                                            class="{{ $buttonClass }}
                                                   {{ $greenButtonClass }}
                                                   mt-4">

                                            Tambah Jabatan

                                        </a>

                                    @endif

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- =========================================
                 INFORMASI DATA DAN PAGINATION
            ========================================= --}}

            @if ($totalJabatan > 0)

                <div class="min-w-0 border-t
                            border-[#e0e5df]
                            px-5 py-4">

                    @if ($jabatans->hasPages())

                        <div
                            data-jabatan-pagination

                            class="w-full">

                            {{ $jabatans->withQueryString()->links() }}

                        </div>

                    @else

                        <div class="text-xs
                                    leading-relaxed
                                    text-gray-500">

                            Menampilkan

                            <strong class="font-semibold
                                           tabular-nums
                                           text-[#304c3f]">

                                {{ $firstNum }}

                            </strong>

                            –

                            <strong class="font-semibold
                                           tabular-nums
                                           text-[#304c3f]">

                                {{ $lastNum }}

                            </strong>

                            dari

                            <strong class="font-semibold
                                           tabular-nums
                                           text-[#304c3f]">

                                {{ $totalJabatan }}

                            </strong>

                            data jabatan

                        </div>

                    @endif

                </div>

            @endif

        </div>

    </section>

</div>

{{-- =========================================
     JAVASCRIPT LIVE FILTER DAN DROPDOWN
========================================= --}}

<script>
    (() => {

        /*
        |--------------------------------------------------------------------------
        | ELEMEN HALAMAN
        |--------------------------------------------------------------------------
        */

        const page = document.getElementById(
            'mjJabatanPage'
        );

        const form = document.getElementById(
            'formFilterJabatan'
        );

        const searchInput = document.getElementById(
            'searchJabatan'
        );

        const tipeInput = document.getElementById(
            'filterTipeJabatan'
        );

        const resetButton = document.getElementById(
            'resetFilterJabatan'
        );

        const results = document.getElementById(
            'jabatanResults'
        );

        const totalData = document.getElementById(
            'totalJabatan'
        );

        const statusMessage = document.getElementById(
            'statusFilterJabatan'
        );

        if (
            !page ||
            !form ||
            !searchInput ||
            !tipeInput ||
            !resetButton ||
            !results ||
            !totalData ||
            !statusMessage
        ) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | KONFIGURASI LIVE FILTER
        |--------------------------------------------------------------------------
        */

        let debounceTimer = null;

        let requestController = null;

        let requestVersion = 0;

        let activeMenu = null;

        const baseUrl = form.action;

        /*
        |--------------------------------------------------------------------------
        | MENUTUP DROPDOWN
        |--------------------------------------------------------------------------
        */

        const closeMenu = () => {

            if (!activeMenu) return;

            const { button, menu } = activeMenu;

            activeMenu = null;

            if (menu.matches(':popover-open')) {

                menu.hidePopover();

            }

            button.setAttribute(
                'aria-expanded',
                'false'
            );

        };

        /*
        |--------------------------------------------------------------------------
        | MEMBUAT URL FILTER
        |--------------------------------------------------------------------------
        */

        const buildFilterUrl = () => {

            const url = new URL(
                baseUrl,
                window.location.origin
            );

            const search = searchInput.value.trim();

            const tipe = tipeInput.value;

            /*
             * Pencarian nama jabatan.
             */

            if (search !== '') {

                url.searchParams.set(
                    'search',
                    search
                );

            } else {

                url.searchParams.delete('search');

            }

            /*
             * Filter tipe jabatan.
             */

            if (tipe !== '') {

                url.searchParams.set(
                    'tipe_jabatan',
                    tipe
                );

            } else {

                url.searchParams.delete(
                    'tipe_jabatan'
                );

            }

            /*
             * Perubahan filter selalu dimulai
             * dari halaman pertama.
             */

            url.searchParams.delete('page');

            return url;

        };

        /*
        |--------------------------------------------------------------------------
        | MEMBATALKAN REQUEST SEBELUMNYA
        |--------------------------------------------------------------------------
        */

        const cancelPendingRequest = () => {

            clearTimeout(debounceTimer);

            requestVersion++;

            if (requestController) {

                requestController.abort();

                requestController = null;

            }

        };

        /*
        |--------------------------------------------------------------------------
        | STATUS LOADING
        |--------------------------------------------------------------------------
        */

        const setLoading = (loading) => {

            results.setAttribute(
                'aria-busy',
                loading ? 'true' : 'false'
            );

            results.classList.toggle(
                'opacity-60',
                loading
            );

            results.classList.toggle(
                'pointer-events-none',
                loading
            );

        };

        /*
        |--------------------------------------------------------------------------
        | LOAD DATA JABATAN TANPA RELOAD
        |--------------------------------------------------------------------------
        */

        const loadJabatan = async (url) => {

            cancelPendingRequest();

            closeMenu();

            const currentVersion = requestVersion;

            const controller = new AbortController();

            requestController = controller;

            setLoading(true);

            statusMessage.className = 'sr-only';

            statusMessage.textContent =
                'Memuat data jabatan.';

            try {

                const response = await fetch(url, {

                    method: 'GET',

                    headers: {
                        'Accept': 'text/html'
                    },

                    credentials: 'same-origin',

                    cache: 'no-store',

                    signal: controller.signal

                });

                if (!response.ok) {

                    throw new Error(
                        'Gagal memuat data jabatan.'
                    );

                }

                const html = await response.text();

                const parser = new DOMParser();

                const documentBaru = parser.parseFromString(
                    html,
                    'text/html'
                );

                const hasilBaru =
                    documentBaru.getElementById(
                        'jabatanResults'
                    );

                const totalBaru =
                    documentBaru.getElementById(
                        'totalJabatan'
                    );

                if (!hasilBaru || !totalBaru) {

                    throw new Error(
                        'Data jabatan tidak ditemukan pada respons.'
                    );

                }

                /*
                |--------------------------------------------------------------------------
                | CEGAH RESPONS LAMA MENIMPA RESPONS BARU
                |--------------------------------------------------------------------------
                */

                if (
                    currentVersion !== requestVersion ||
                    controller.signal.aborted
                ) {

                    return;

                }

                /*
                |--------------------------------------------------------------------------
                | SIMPAN POSISI SCROLL TABEL
                |--------------------------------------------------------------------------
                */

                const wrapperLama = results.querySelector(
                    '[data-jabatan-table-wrapper]'
                );

                const scrollLeft = wrapperLama
                    ? wrapperLama.scrollLeft
                    : 0;

                closeMenu();

                /*
                |--------------------------------------------------------------------------
                | UPDATE TABEL, TOTAL, DAN PAGINATION
                |--------------------------------------------------------------------------
                */

                results.innerHTML = hasilBaru.innerHTML;

                totalData.innerHTML = totalBaru.innerHTML;

                const wrapperBaru = results.querySelector(
                    '[data-jabatan-table-wrapper]'
                );

                if (wrapperBaru) {

                    wrapperBaru.scrollLeft = scrollLeft;

                }

                /*
                |--------------------------------------------------------------------------
                | UPDATE URL TANPA RELOAD
                |--------------------------------------------------------------------------
                */

                window.history.replaceState(
                    window.history.state,
                    '',
                    url.toString()
                );

                statusMessage.className = 'sr-only';

                statusMessage.textContent =
                    'Data jabatan berhasil diperbarui.';

            } catch (error) {

                if (
                    error.name === 'AbortError' ||
                    currentVersion !== requestVersion
                ) {
                    return;
                }

                console.error(error);

                statusMessage.className =
                    'mx-5 my-3 rounded-lg border ' +
                    'border-red-200 bg-red-50 ' +
                    'px-4 py-3 text-sm text-red-700';

                statusMessage.textContent =
                    'Gagal memperbarui data jabatan. ' +
                    'Silakan ulangi pencarian atau filter.';

            } finally {

                if (currentVersion === requestVersion) {

                    requestController = null;

                    setLoading(false);

                }

            }

        };

        /*
        |--------------------------------------------------------------------------
        | LIVE SEARCH OTOMATIS
        |--------------------------------------------------------------------------
        */

        const scheduleSearch = () => {

            cancelPendingRequest();

            closeMenu();

            setLoading(true);

            debounceTimer = setTimeout(() => {

                loadJabatan(
                    buildFilterUrl()
                );

            }, 250);

        };

        /*
        |--------------------------------------------------------------------------
        | FILTER TIPE JABATAN
        |--------------------------------------------------------------------------
        */

        const applyFilter = () => {

            loadJabatan(
                buildFilterUrl()
            );

        };

        /*
        |--------------------------------------------------------------------------
        | RESET SELURUH FILTER
        |--------------------------------------------------------------------------
        */

        const resetFilter = () => {

            searchInput.value = '';

            tipeInput.value = '';

            loadJabatan(
                buildFilterUrl()
            );

            searchInput.focus();

        };

        /*
        |--------------------------------------------------------------------------
        | EVENT PENCARIAN
        |--------------------------------------------------------------------------
        */

        searchInput.addEventListener(
            'input',

            (event) => {

                if (event.isComposing) return;

                scheduleSearch();

            }
        );

        searchInput.addEventListener(
            'compositionend',
            scheduleSearch
        );

        /*
        |--------------------------------------------------------------------------
        | EVENT FILTER TIPE
        |--------------------------------------------------------------------------
        */

        tipeInput.addEventListener(
            'change',
            applyFilter
        );

        /*
        |--------------------------------------------------------------------------
        | CEGAH SUBMIT FORM RELOAD
        |--------------------------------------------------------------------------
        */

        form.addEventListener(
            'submit',

            (event) => {

                event.preventDefault();

                applyFilter();

            }
        );

        /*
        |--------------------------------------------------------------------------
        | TOMBOL RESET
        |--------------------------------------------------------------------------
        */

        resetButton.addEventListener(
            'click',

            (event) => {

                event.preventDefault();

                resetFilter();

            }
        );

        /*
        |--------------------------------------------------------------------------
        | POSISI DROPDOWN KELOLA
        |--------------------------------------------------------------------------
        */

        const positionMenu = () => {

            if (!activeMenu) return;

            const { button, menu } = activeMenu;

            if (
                !button.isConnected ||
                !menu.matches(':popover-open')
            ) {
                return;
            }

            const rect = button.getBoundingClientRect();

            const viewportWidth =
                document.documentElement.clientWidth;

            const viewportHeight =
                window.innerHeight;

            const gap = 6;

            const safeSpace = 8;

            const availableBelow =
                viewportHeight - rect.bottom
                - gap - safeSpace;

            const availableAbove =
                rect.top - gap - safeSpace;

            const menuHeight = menu.scrollHeight + 2;

            const openAbove =
                availableBelow < menuHeight &&
                availableAbove > availableBelow;

            const maxHeight = Math.max(
                0,

                openAbove
                    ? availableAbove
                    : availableBelow
            );

            menu.style.maxHeight =
                `${maxHeight}px`;

            const menuWidth = menu.offsetWidth;

            const left = Math.max(
                safeSpace,

                Math.min(
                    rect.right - menuWidth,

                    viewportWidth
                        - menuWidth
                        - safeSpace
                )
            );

            const top = openAbove

                ? rect.top - menu.offsetHeight - gap

                : rect.bottom + gap;

            menu.style.left = `${left}px`;

            menu.style.top =
                `${Math.max(safeSpace, top)}px`;

        };

        /*
        |--------------------------------------------------------------------------
        | EVENT DROPDOWN KELOLA
        |--------------------------------------------------------------------------
        |
        | Menggunakan native popover agar dropdown
        | tidak menggeser baris maupun ukuran tabel.
        |
        */

        page.addEventListener(
            'beforetoggle',

            (event) => {

                const menu = event.target;

                if (
                    !(menu instanceof HTMLElement) ||
                    !menu.matches('[data-menu-jabatan]')
                ) {
                    return;
                }

                const button = menu.previousElementSibling;

                if (
                    !button ||
                    !button.matches('[data-kelola-jabatan]')
                ) {
                    return;
                }

                /*
                 * Ketika dropdown dibuka.
                 */

                if (event.newState === 'open') {

                    if (
                        activeMenu &&
                        activeMenu.menu !== menu
                    ) {

                        closeMenu();

                    }

                    activeMenu = {
                        button,
                        menu
                    };

                    button.setAttribute(
                        'aria-expanded',
                        'true'
                    );

                    requestAnimationFrame(() => {

                        if (
                            !activeMenu ||
                            activeMenu.menu !== menu ||
                            !menu.matches(':popover-open')
                        ) {
                            return;
                        }

                        positionMenu();

                        /*
                         * Animasi dropdown.
                         */

                        if (
                            !window.matchMedia(
                                '(prefers-reduced-motion: reduce)'
                            ).matches
                        ) {

                            menu.animate(
                                [
                                    {
                                        opacity: 0,
                                        transform: 'translateY(-4px)'
                                    },

                                    {
                                        opacity: 1,
                                        transform: 'translateY(0)'
                                    }
                                ],

                                {
                                    duration: 150,
                                    easing: 'ease-out'
                                }
                            );

                        }

                    });

                } else {

                    /*
                     * Ketika dropdown ditutup.
                     */

                    button.setAttribute(
                        'aria-expanded',
                        'false'
                    );

                    if (activeMenu?.menu === menu) {

                        activeMenu = null;

                    }

                }

            },

            true
        );

        /*
        |--------------------------------------------------------------------------
        | EVENT DELEGATION
        |--------------------------------------------------------------------------
        |
        | Reset dan pagination tetap berfungsi
        | setelah tabel diperbarui.
        |
        */

        page.addEventListener(
            'click',

            (event) => {

                /*
                 * Reset ketika hasil filter kosong.
                 */

                const resetEmpty = event.target.closest(
                    '[data-reset-filter-jabatan]'
                );

                if (resetEmpty) {

                    event.preventDefault();

                    resetFilter();

                    return;

                }

                /*
                 * Pagination tanpa reload.
                 */

                const paginationLink = event.target.closest(
                    '[data-jabatan-pagination] a[href]'
                );

                if (!paginationLink) return;

                if (
                    event.ctrlKey ||
                    event.metaKey ||
                    event.shiftKey ||
                    event.altKey
                ) {
                    return;
                }

                const url = new URL(
                    paginationLink.href,
                    window.location.origin
                );

                if (
                    url.origin !== window.location.origin
                ) {
                    return;
                }

                event.preventDefault();

                /*
                 * Pastikan pagination menggunakan
                 * filter yang sedang dipilih.
                 */

                const search = searchInput.value.trim();

                const tipe = tipeInput.value;

                const searchPagination =
                    url.searchParams.get('search') || '';

                const tipePagination =
                    url.searchParams.get('tipe_jabatan') || '';

                const filterSama =
                    search === searchPagination &&
                    tipe === tipePagination;

                if (!filterSama) {

                    loadJabatan(
                        buildFilterUrl()
                    );

                } else {

                    loadJabatan(url);

                }

            }
        );

        /*
        |--------------------------------------------------------------------------
        | POSISI DROPDOWN SAAT RESIZE
        |--------------------------------------------------------------------------
        */

        window.addEventListener(
            'resize',
            positionMenu
        );

        /*
        |--------------------------------------------------------------------------
        | TUTUP DROPDOWN SAAT SCROLL
        |--------------------------------------------------------------------------
        */

        window.addEventListener(
            'scroll',

            (event) => {

                if (
                    activeMenu &&
                    event.target instanceof Node &&
                    activeMenu.menu.contains(event.target)
                ) {
                    return;
                }

                closeMenu();

            },

            true
        );

        /*
        |--------------------------------------------------------------------------
        | BERSIHKAN REQUEST SAAT MENINGGALKAN HALAMAN
        |--------------------------------------------------------------------------
        */

        window.addEventListener(
            'pagehide',

            () => {

                cancelPendingRequest();

                closeMenu();

                setLoading(false);

            }
        );

    })();
</script>

@endsection