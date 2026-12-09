@extends('layouts.hrd')

@section('title', 'Manajemen Karyawan')
@section('page_title', 'Manajemen Karyawan')
@section('page_description', 'Mengelola data karyawan perusahaan.')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | DATA KARYAWAN
    |--------------------------------------------------------------------------
    */

    $totalKaryawan = $karyawans->total();

    $firstNum = $karyawans->firstItem() ?? 0;

    $lastNum = $karyawans->lastItem() ?? 0;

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

<div id="daftar-karyawan"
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
         DAFTAR KARYAWAN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        {{-- =========================================
             HEADER DAN LIVE FILTER
        ========================================= --}}

        <div class="flex min-w-0 flex-wrap
                    items-center justify-between
                    gap-3 border-b border-[#e0e5df]
                    px-5 py-4">

            <h2 class="shrink-0 text-base
                       font-bold text-[#304c3f]">

                Daftar Karyawan

            </h2>

            {{-- =========================================
                 FORM LIVE FILTER
            ========================================= --}}

            <form
                id="formFilterKaryawan"
                method="GET"
                action="{{ route('hrd.karyawan.index') }}"

                class="flex min-w-0 flex-1
                       basis-[650px] flex-wrap
                       items-center justify-end gap-2">

                {{-- =========================================
                     PENCARIAN NAMA ATAU NIK
                ========================================= --}}

                <div class="relative min-w-0 flex-1
                            basis-[180px] max-w-[260px]">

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
                        id="searchKaryawan"
                        name="search"

                        value="{{ request('search') }}"

                        placeholder="Cari nama atau NIK..."

                        aria-label="Cari nama atau NIK karyawan"

                        autocomplete="off"

                        class="{{ $inputClass }} !pl-9">

                </div>

                {{-- =========================================
                     FILTER DEPARTEMEN
                ========================================= --}}

                <select
                    id="filterDepartemenKaryawan"
                    name="departemen_id"

                    aria-label="Filter departemen"

                    class="{{ $selectClass }}
                           w-[170px] max-sm:flex-1">

                    <option value="">

                        Semua Departemen

                    </option>

                    @foreach ($departemens as $departemen)

                        <option
                            value="{{ $departemen->id }}"

                            @selected(request('departemen_id') == $departemen->id)>

                            {{ $departemen->nama_departemen }}

                        </option>

                    @endforeach

                </select>

                {{-- =========================================
                     FILTER STATUS
                ========================================= --}}

                <select
                    id="filterStatusKaryawan"
                    name="status"

                    aria-label="Filter status karyawan"

                    class="{{ $selectClass }}
                           w-[140px] max-sm:flex-1

                           {{ request('status') === 'aktif'
                                ? '!border-[#d3e3d6] !bg-[#edf3ee] !text-[#304c3f] font-semibold'
                                : (request('status') === 'nonaktif'
                                    ? '!border-red-200 !bg-red-50 !text-red-700 font-semibold'
                                    : '') }}">

                    <option value="">

                        Semua Status

                    </option>

                    <option
                        value="aktif"
                        @selected(request('status') === 'aktif')>

                        Aktif

                    </option>

                    <option
                        value="nonaktif"
                        @selected(request('status') === 'nonaktif')>

                        Nonaktif

                    </option>

                </select>

                {{-- =========================================
                     TOMBOL RESET
                ========================================= --}}

                <a
                    id="resetFilterKaryawan"

                    href="{{ route('hrd.karyawan.index') }}"

                    class="{{ $buttonClass }}
                           {{ $outlineButtonClass }}
                           w-[76px]">

                    Reset

                </a>

                {{-- =========================================
                     TOTAL KARYAWAN
                ========================================= --}}

                <span
                    id="totalKaryawan"

                    role="status"
                    aria-live="polite"

                    class="inline-flex shrink-0
                           items-center gap-2
                           px-2 text-xs text-gray-500">

                    Total Karyawan

                    <strong class="rounded-md bg-[#e8eee9]
                                   px-3 py-1.5
                                   font-semibold tabular-nums
                                   text-[#304c3f]">

                        {{ $totalKaryawan }}

                    </strong>

                </span>

            </form>

        </div>

        {{-- =========================================
             STATUS LIVE FILTER
        ========================================= --}}

        <div
            id="statusFilterKaryawan"
            role="status"
            aria-live="polite"
            class="sr-only">
        </div>

        {{-- =========================================
             HASIL FILTER DAN PAGINATION
        ========================================= --}}

        <div
            id="karyawanResults"

            aria-busy="false"

            class="min-w-0 transition-opacity
                   duration-150">

            {{-- =========================================
                 TABEL KARYAWAN
            ========================================= --}}

            <div
                data-karyawan-table-wrapper

                class="w-full min-w-0
                       overflow-x-auto
                       [scrollbar-width:thin]
                       [scrollbar-color:#c4d0c7_#f4f6f3]">

                <table class="w-full min-w-[1100px]
                              table-fixed border-collapse
                              text-sm">

                    {{-- =========================================
                         LEBAR KOLOM
                    ========================================= --}}

                    <colgroup>

                        {{-- No --}}
                        <col class="w-[48px]">

                        {{-- NIK --}}
                        <col class="w-[110px]">

                        {{-- Nama --}}
                        <col class="w-[18%]">

                        {{-- PT --}}
                        <col class="w-[10%]">

                        {{-- Departemen --}}
                        <col class="w-[13%]">

                        {{-- Jabatan --}}
                        <col>

                        {{-- Status --}}
                        <col class="w-[138px]">

                        {{-- Aksi --}}
                        <col class="w-[200px]">

                    </colgroup>

                    {{-- =========================================
                         HEADER TABEL
                    ========================================= --}}

                    <thead class="border-b
                                  border-[#e0e5df]
                                  bg-[#f4f6f3]">

                        <tr>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">

                                No

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-left">

                                NIK

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-left">

                                Nama Karyawan

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-left">

                                PT/Perusahaan

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-left">

                                Departemen

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-left">

                                Jabatan

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">

                                Status

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">

                                Aksi

                            </th>

                        </tr>

                    </thead>

                    {{-- =========================================
                         DATA KARYAWAN
                    ========================================= --}}

                    <tbody class="divide-y divide-[#e8ece8]">

                        @forelse ($karyawans as $karyawan)

                            @php

                                $aktif = $karyawan->status === 'aktif';

                            @endphp

                            <tr class="transition-colors
                                       duration-150
                                       hover:bg-[#fafbf9]">

                                {{-- =========================================
                                     NOMOR
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center tabular-nums">

                                    {{ $karyawans->firstItem() + $loop->index }}

                                </td>

                                {{-- =========================================
                                     NIK
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           tabular-nums
                                           [overflow-wrap:anywhere]">

                                    {{ $karyawan->nik }}

                                </td>

                                {{-- =========================================
                                     NAMA KARYAWAN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           font-semibold
                                           text-[#304c3f]
                                           [overflow-wrap:anywhere]">

                                    {{ $karyawan->nama }}

                                </td>

                                {{-- =========================================
                                     PT / PERUSAHAAN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           [overflow-wrap:anywhere]">

                                    {{ $karyawan->pt ?: '-' }}

                                </td>

                                {{-- =========================================
                                     DEPARTEMEN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           [overflow-wrap:anywhere]">

                                    {{ $karyawan->departemen?->nama_departemen ?? '-' }}

                                </td>

                                {{-- =========================================
                                     JABATAN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           [overflow-wrap:anywhere]">

                                    {{ $karyawan->jabatan?->nama_jabatan ?? '-' }}

                                </td>

                                {{-- =========================================
                                     STATUS KARYAWAN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center">

                                    <span class="inline-flex items-center
                                                 justify-center gap-2
                                                 whitespace-nowrap
                                                 text-xs font-medium

                                                 {{ $aktif
                                                    ? 'text-[#4c7b58]'
                                                    : 'text-gray-500' }}">

                                        {{-- INDIKATOR STATUS --}}

                                        <span
                                            aria-hidden="true"

                                            class="inline-flex h-[24px]
                                                   w-[44px] shrink-0
                                                   items-center rounded-full
                                                   p-[3px]

                                                   {{ $aktif
                                                        ? 'justify-end bg-[#4c7b58]'
                                                        : 'justify-start bg-gray-400' }}">

                                            <span class="block h-[18px]
                                                         w-[18px]
                                                         rounded-full
                                                         bg-white shadow-sm">
                                            </span>

                                        </span>

                                        {{-- TEKS STATUS --}}

                                        {{ ucfirst($karyawan->status ?? '') ?: '-' }}

                                    </span>

                                </td>

                                {{-- =========================================
                                     AKSI KARYAWAN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center">

                                    <div class="inline-flex items-center
                                                justify-center gap-2">

                                        {{-- =========================================
                                             TOMBOL KELOLA
                                        ========================================= --}}

                                        <button
                                            type="button"

                                            data-kelola-karyawan

                                            data-menu-id="aksi-karyawan-{{ $karyawan->id }}"

                                            aria-label="Kelola {{ $karyawan->nama }}"

                                            aria-controls="aksi-karyawan-{{ $karyawan->id }}"

                                            aria-expanded="false"

                                            class="{{ $buttonClass }}
                                                   {{ $greenButtonClass }}
                                                   group w-[92px]">

                                            Kelola

                                            <svg
                                                aria-hidden="true"

                                                class="h-3.5 w-3.5 shrink-0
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

                                            id="aksi-karyawan-{{ $karyawan->id }}"

                                            class="fixed inset-auto m-0
                                                   hidden w-[208px]
                                                   max-w-[calc(100vw-16px)]
                                                   overflow-y-auto
                                                   rounded-xl border
                                                   border-[#dce3dc]
                                                   bg-white p-1.5
                                                   text-left shadow-lg
                                                   [&:popover-open]:block">

                                            {{-- TAMBAH KARYAWAN --}}

                                            <a
                                                href="{{ route('hrd.karyawan.create') }}"

                                                class="{{ $dropdownLinkClass }}
                                                       bg-[#edf3ee]
                                                       font-semibold">

                                                Tambah Karyawan

                                            </a>

                                            {{-- DETAIL KARYAWAN --}}

                                            <a
                                                href="{{ route('hrd.karyawan.show', $karyawan) }}"

                                                class="{{ $dropdownLinkClass }}">

                                                Detail Karyawan

                                            </a>

                                            {{-- EDIT KARYAWAN --}}

                                            <a
                                                href="{{ route('hrd.karyawan.edit', $karyawan) }}"

                                                class="{{ $dropdownLinkClass }}">

                                                Edit Karyawan

                                            </a>

                                        </div>

                                        {{-- =========================================
                                             TOMBOL HAPUS
                                        ========================================= --}}

                                        <form
                                            action="{{ route('hrd.karyawan.destroy', $karyawan) }}"

                                            method="POST"

                                            class="inline"

                                            onsubmit="return confirm('Hapus karyawan ini beserta akun login, hasil assessment, dan seluruh riwayat terkait? Tindakan ini tidak dapat dibatalkan.')">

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
                                 DATA KARYAWAN KOSONG
                            ========================================= --}}

                            <tr>

                                <td colspan="8"
                                    class="px-5 py-12 text-center">

                                    @if (
                                        request()->filled('search') ||
                                        request()->filled('departemen_id') ||
                                        request()->filled('status')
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

                                        <p class="text-sm font-semibold
                                                  text-gray-700">

                                            Karyawan tidak ditemukan

                                        </p>

                                        <p class="mt-1.5 text-xs
                                                  text-gray-500">

                                            Tidak ada karyawan yang
                                            sesuai dengan pencarian
                                            atau filter yang dipilih.

                                        </p>

                                        <button
                                            type="button"

                                            data-reset-filter-karyawan

                                            class="mt-4 text-sm
                                                   font-semibold
                                                   text-[#4c7b58]
                                                   transition-colors
                                                   hover:text-[#2c4a3e]
                                                   hover:underline">

                                            Reset Filter

                                        </button>

                                    @else

                                        {{-- BELUM ADA DATA KARYAWAN --}}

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

                                            Belum ada data karyawan
                                            yang terdaftar dalam sistem.

                                        </p>

                                        <a
                                            href="{{ route('hrd.karyawan.create') }}"

                                            class="{{ $buttonClass }}
                                                   {{ $greenButtonClass }}
                                                   mt-4">

                                            Tambah Karyawan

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

            @if ($totalKaryawan > 0)

                <div class="flex min-w-0 flex-wrap
                            items-center justify-between
                            gap-3 border-t border-[#e0e5df]
                            px-5 py-4">

                    {{-- INFORMASI DATA --}}

                    <div class="text-xs leading-relaxed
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

                            {{ $totalKaryawan }}

                        </strong>

                        data karyawan

                    </div>

                    {{-- PAGINATION --}}

                    @if ($karyawans->hasPages())

                        <div
                            data-karyawan-pagination

                            class="w-full sm:w-auto">

                            {{ $karyawans->withQueryString()->links() }}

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
            'daftar-karyawan'
        );

        const form = document.getElementById(
            'formFilterKaryawan'
        );

        const searchInput = document.getElementById(
            'searchKaryawan'
        );

        const departemenInput = document.getElementById(
            'filterDepartemenKaryawan'
        );

        const statusInput = document.getElementById(
            'filterStatusKaryawan'
        );

        const resetButton = document.getElementById(
            'resetFilterKaryawan'
        );

        const results = document.getElementById(
            'karyawanResults'
        );

        const totalData = document.getElementById(
            'totalKaryawan'
        );

        const statusMessage = document.getElementById(
            'statusFilterKaryawan'
        );

        if (
            !page ||
            !form ||
            !searchInput ||
            !departemenInput ||
            !statusInput ||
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
        | WARNA FILTER STATUS
        |--------------------------------------------------------------------------
        */

        const syncStatusClass = () => {

            statusInput.classList.remove(
                '!border-[#d3e3d6]',
                '!bg-[#edf3ee]',
                '!text-[#304c3f]',
                '!border-red-200',
                '!bg-red-50',
                '!text-red-700',
                'font-semibold'
            );

            if (statusInput.value === 'aktif') {

                statusInput.classList.add(
                    '!border-[#d3e3d6]',
                    '!bg-[#edf3ee]',
                    '!text-[#304c3f]',
                    'font-semibold'
                );

            } else if (
                statusInput.value === 'nonaktif'
            ) {

                statusInput.classList.add(
                    '!border-red-200',
                    '!bg-red-50',
                    '!text-red-700',
                    'font-semibold'
                );

            }

        };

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

            const departemen = departemenInput.value;

            const status = statusInput.value;

            /*
             * Filter pencarian nama / NIK.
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
             * Filter departemen.
             */

            if (departemen !== '') {

                url.searchParams.set(
                    'departemen_id',
                    departemen
                );

            } else {

                url.searchParams.delete(
                    'departemen_id'
                );

            }

            /*
             * Filter status.
             */

            if (status !== '') {

                url.searchParams.set(
                    'status',
                    status
                );

            } else {

                url.searchParams.delete('status');

            }

            /*
             * Setiap perubahan filter dimulai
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
        | LOAD DATA KARYAWAN TANPA RELOAD
        |--------------------------------------------------------------------------
        */

        const loadKaryawan = async (url) => {

            cancelPendingRequest();

            closeMenu();

            const currentVersion = requestVersion;

            const controller = new AbortController();

            requestController = controller;

            setLoading(true);

            statusMessage.className = 'sr-only';

            statusMessage.textContent =
                'Memuat data karyawan.';

            try {

                const response = await fetch(url, {

                    method: 'GET',

                    headers: {
                        'Accept': 'text/html'
                    },

                    credentials: 'same-origin',

                    signal: controller.signal

                });

                if (!response.ok) {

                    throw new Error(
                        'Gagal memuat data karyawan.'
                    );

                }

                const html = await response.text();

                const parser = new DOMParser();

                const documentBaru = parser.parseFromString(
                    html,
                    'text/html'
                );

                const hasilBaru = documentBaru.getElementById(
                    'karyawanResults'
                );

                const totalBaru = documentBaru.getElementById(
                    'totalKaryawan'
                );

                if (!hasilBaru || !totalBaru) {

                    throw new Error(
                        'Data karyawan tidak ditemukan pada respons.'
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
                    '[data-karyawan-table-wrapper]'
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
                    '[data-karyawan-table-wrapper]'
                );

                if (wrapperBaru) {

                    wrapperBaru.scrollLeft = scrollLeft;

                }

                /*
                |--------------------------------------------------------------------------
                | UPDATE URL TANPA RELOAD HALAMAN
                |--------------------------------------------------------------------------
                */

                window.history.replaceState(
                    {},
                    '',
                    url.toString()
                );

                statusMessage.className = 'sr-only';

                statusMessage.textContent =
                    'Data karyawan berhasil diperbarui.';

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
                    'Gagal memuat data karyawan. ' +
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
        | LIVE SEARCH NAMA / NIK
        |--------------------------------------------------------------------------
        */

        const scheduleSearch = () => {

            cancelPendingRequest();

            closeMenu();

            setLoading(false);

            debounceTimer = setTimeout(() => {

                loadKaryawan(
                    buildFilterUrl()
                );

            }, 250);

        };

        /*
        |--------------------------------------------------------------------------
        | FILTER DEPARTEMEN DAN STATUS
        |--------------------------------------------------------------------------
        */

        const applyFilter = () => {

            syncStatusClass();

            loadKaryawan(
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

            departemenInput.value = '';

            statusInput.value = '';

            syncStatusClass();

            loadKaryawan(
                buildFilterUrl()
            );

            searchInput.focus();

        };

        /*
        |--------------------------------------------------------------------------
        | EVENT PENCARIAN OTOMATIS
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
        | EVENT FILTER DEPARTEMEN
        |--------------------------------------------------------------------------
        */

        departemenInput.addEventListener(
            'change',
            applyFilter
        );

        /*
        |--------------------------------------------------------------------------
        | EVENT FILTER STATUS
        |--------------------------------------------------------------------------
        */

        statusInput.addEventListener(
            'change',
            applyFilter
        );

        /*
        |--------------------------------------------------------------------------
        | CEGAH FORM MELAKUKAN RELOAD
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
        | EVENT TOMBOL RESET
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
        | MENENTUKAN POSISI DROPDOWN KELOLA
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
        | MEMBUKA DROPDOWN KELOLA
        |--------------------------------------------------------------------------
        */

        const openMenu = (button) => {

            const menu = document.getElementById(
                button.dataset.menuId
            );

            if (!menu) return;

            if (menu.matches(':popover-open')) {

                closeMenu();

                return;

            }

            closeMenu();

            activeMenu = {
                button,
                menu
            };

            menu.showPopover();

            button.setAttribute(
                'aria-expanded',
                'true'
            );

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

        };

        /*
        |--------------------------------------------------------------------------
        | EVENT DELEGATION
        |--------------------------------------------------------------------------
        |
        | Tombol Kelola, Reset, dan Pagination
        | tetap berjalan setelah tabel diperbarui.
        |
        */

        page.addEventListener(
            'click',
            (event) => {

                /*
                 * Reset ketika hasil filter kosong.
                 */

                const resetEmpty = event.target.closest(
                    '[data-reset-filter-karyawan]'
                );

                if (resetEmpty) {

                    event.preventDefault();

                    resetFilter();

                    return;

                }

                /*
                 * Tombol Kelola.
                 */

                const kelolaButton = event.target.closest(
                    '[data-kelola-karyawan]'
                );

                if (kelolaButton) {

                    event.preventDefault();

                    openMenu(kelolaButton);

                    return;

                }

                /*
                 * Pagination tanpa reload.
                 */

                const paginationLink = event.target.closest(
                    '[data-karyawan-pagination] a[href]'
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

                const departemen = departemenInput.value;

                const status = statusInput.value;

                const searchPagination =
                    url.searchParams.get('search') || '';

                const departemenPagination =
                    url.searchParams.get('departemen_id') || '';

                const statusPagination =
                    url.searchParams.get('status') || '';

                const filterSama =
                    search === searchPagination &&
                    departemen === departemenPagination &&
                    status === statusPagination;

                if (!filterSama) {

                    loadKaryawan(
                        buildFilterUrl()
                    );

                } else {

                    loadKaryawan(url);

                }

            }
        );

        /*
        |--------------------------------------------------------------------------
        | SINKRONISASI STATUS DROPDOWN
        |--------------------------------------------------------------------------
        */

        page.addEventListener(
            'toggle',

            (event) => {

                if (
                    activeMenu &&
                    event.target === activeMenu.menu &&
                    !activeMenu.menu.matches(':popover-open')
                ) {

                    activeMenu.button.setAttribute(
                        'aria-expanded',
                        'false'
                    );

                    activeMenu = null;

                }

            },

            true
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

        /*
        |--------------------------------------------------------------------------
        | INISIALISASI WARNA STATUS
        |--------------------------------------------------------------------------
        */

        syncStatusClass();

    })();
</script>

@endsection