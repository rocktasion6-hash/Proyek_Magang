@extends('layouts.hrd')

@section('title', 'Manajemen Skill')
@section('page_title', 'Manajemen Skill')
@section('page_description', 'Jalur peningkatan skill karyawan operasional (Level 2 – Level 5).')

@section('content')

@php

    /*
    |--------------------------------------------------------------------------
    | DATA MANAJEMEN SKILL
    |--------------------------------------------------------------------------
    */

    $totalJabatan = $jabatans->total();

    $firstNum = $jabatans->firstItem() ?? 0;

    $lastNum = $jabatans->lastItem() ?? 0;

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

    $inputClass = '
        box-border block h-10 w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3 text-sm text-gray-800
        outline-none placeholder:text-gray-400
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

    $levelBadgeClass = '
        inline-flex items-center justify-center
        whitespace-nowrap rounded-md
        border border-[#ead79c]
        bg-[#fdf6df] px-3 py-1.5
        text-xs font-semibold text-[#806719]
    ';

    $countBadgeClass = '
        inline-flex items-center justify-center
        whitespace-nowrap rounded-md
        border border-[#d3e3d6]
        bg-[#edf3ee] px-3 py-1.5
        text-xs font-semibold tabular-nums
        text-[#304c3f]
    ';

@endphp

<div id="msSkillPage"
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
         ALUR PENINGKATAN SKILL
    ========================================= --}}

    <section class="{{ $sectionClass }} p-4 sm:p-5">

        {{-- JUDUL BAGIAN --}}

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold text-[#304c3f]">

                Alur Peningkatan Skill

            </h2>

        </div>

        <p class="mb-4 mt-4 text-sm
                  leading-relaxed text-gray-500">

            Jalur pengembangan kompetensi karyawan
            operasional melalui assessment secara bertahap.

        </p>

        {{-- =========================================
             ALUR JABATAN DAN LEVEL SKILL
        ========================================= --}}

        <div class="rounded-lg border
                    border-[#e0e5df]
                    bg-[#fafbf9] p-4">

            <div class="mb-4 flex items-center gap-2">

                <svg
                    aria-hidden="true"
                    class="h-4 w-4 shrink-0 text-[#4c7b58]"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <path d="M3 17l6-6 4 4 8-8"/>
                    <path d="M15 7h6v6"/>

                </svg>

                <h3 class="text-sm font-semibold text-[#304c3f]">

                    Contoh Jalur Operator Loader

                </h3>

            </div>

            <div class="flex min-w-0 flex-col
                        items-stretch gap-2.5
                        xl:flex-row xl:items-center">

                {{-- =========================================
                     CREW
                ========================================= --}}

                <div class="flex min-w-0 flex-1
                            flex-col items-center
                            justify-center rounded-lg
                            border border-[#e0e5df]
                            bg-white px-3 py-4
                            text-center">

                    <span class="text-xs text-gray-500">

                        Jabatan Awal

                    </span>

                    <span class="mt-1 text-sm
                                 font-semibold text-gray-700">

                        Crew

                    </span>

                </div>

                {{-- PEMINDAHAN JABATAN --}}

                <div class="flex shrink-0
                            flex-col items-center
                            justify-center gap-1
                            px-1 text-center">

                    <span class="text-[11px]
                                 font-medium text-gray-500">

                        Pemindahan Jabatan

                    </span>

                    <svg
                        aria-hidden="true"

                        class="h-5 w-5 rotate-90
                               text-[#4c7b58]
                               xl:rotate-0"

                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.8"
                        stroke-linecap="round"
                        stroke-linejoin="round">

                        <path d="M4 12h16"/>
                        <path d="m14 6 6 6-6 6"/>

                    </svg>

                </div>

                {{-- =========================================
                     LEVEL 1
                ========================================= --}}

                <div class="flex min-w-0 flex-1
                            flex-col items-center
                            justify-center rounded-lg
                            border border-[#d3e3d6]
                            bg-[#edf3ee] px-3 py-4
                            text-center">

                    <span class="text-xs text-[#4c7b58]">

                        Operator Loader

                    </span>

                    <span class="mt-1 text-sm
                                 font-semibold text-[#304c3f]">

                        Level 1

                    </span>

                </div>

                {{-- =========================================
                     LEVEL 2 SAMPAI LEVEL 5
                ========================================= --}}

                @for ($level = 2; $level <= 5; $level++)

                    {{-- LULUS ASSESSMENT --}}

                    <div class="flex shrink-0
                                flex-col items-center
                                justify-center gap-1
                                px-1 text-center">

                        <span class="text-[11px]
                                     font-medium text-gray-500">

                            Lulus Assessment

                        </span>

                        <svg
                            aria-hidden="true"

                            class="h-5 w-5 rotate-90
                                   text-[#4c7b58]
                                   xl:rotate-0"

                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8"
                            stroke-linecap="round"
                            stroke-linejoin="round">

                            <path d="M4 12h16"/>
                            <path d="m14 6 6 6-6 6"/>

                        </svg>

                    </div>

                    {{-- LEVEL SKILL --}}

                    <div class="flex min-w-0 flex-1
                                flex-col items-center
                                justify-center rounded-lg
                                border px-3 py-4
                                text-center

                                {{ $level === 5
                                    ? 'border-[#e3b535] bg-[#fdf6df]'
                                    : 'border-[#d3e3d6] bg-[#edf3ee]' }}">

                        <span class="text-xs
                                     {{ $level === 5
                                        ? 'text-[#806719]'
                                        : 'text-[#4c7b58]' }}">

                            Operator Loader

                        </span>

                        <span class="mt-1 whitespace-nowrap
                                     text-sm font-semibold
                                     {{ $level === 5
                                        ? 'text-[#806719]'
                                        : 'text-[#304c3f]' }}">

                            Level {{ $level }}

                        </span>

                        @if ($level === 5)

                            <span class="mt-1 text-[11px]
                                         text-[#806719]">

                                Maksimal

                            </span>

                        @endif

                    </div>

                @endfor

            </div>

            {{-- =========================================
                 KETERANGAN ALUR
            ========================================= --}}

            <div class="mt-4 flex items-start
                        gap-2.5 border-t
                        border-[#e0e5df] pt-3">

                <svg
                    aria-hidden="true"

                    class="mt-0.5 h-4 w-4
                           shrink-0 text-[#4c7b58]"

                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <circle cx="12" cy="12" r="9"/>
                    <path d="M12 11v5"/>
                    <path d="M12 8h.01"/>

                </svg>

                <p class="text-xs leading-relaxed text-gray-600">

                    Karyawan dengan jabatan Crew terlebih dahulu
                    mengikuti pemindahan jabatan menuju Level 1.
                    Peningkatan skill dari Level 2 hingga Level 5
                    dilakukan dengan lulus assessment jabatan tujuan
                    pada setiap tahapan.

                </p>

            </div>

        </div>

    </section>

    {{-- =========================================
         DAFTAR SKILL
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        {{-- =========================================
             HEADER DAN LIVE SEARCH
        ========================================= --}}

        <div class="flex min-w-0 flex-wrap
                    items-center justify-between
                    gap-3 border-b
                    border-[#e0e5df]
                    px-5 py-4">

            <h2 class="shrink-0 text-base
                       font-bold text-[#304c3f]">

                Daftar Skill

            </h2>

            {{-- =========================================
                 FORM PENCARIAN
            ========================================= --}}

            <form
                id="formFilterSkill"

                method="GET"

                action="{{ route('hrd.skill.index') }}"

                class="flex min-w-0 flex-1
                       basis-[400px] flex-wrap
                       items-center justify-end
                       gap-2">

                {{-- INPUT PENCARIAN --}}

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

                        id="searchSkill"

                        name="search"

                        value="{{ request('search') }}"

                        placeholder="Cari nama jabatan..."

                        aria-label="Cari nama jabatan"

                        autocomplete="off"

                        class="{{ $inputClass }} !pl-9">

                </div>

                {{-- TOMBOL RESET --}}

                <a
                    id="resetFilterSkill"

                    href="{{ route('hrd.skill.index') }}"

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

                        Cari

                    </button>

                </noscript>

                {{-- TOTAL JABATAN --}}

                <span
                    id="totalSkillJabatan"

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
             STATUS LIVE SEARCH
        ========================================= --}}

        <div
            id="statusFilterSkill"

            role="status"
            aria-live="polite"

            class="sr-only">
        </div>

        {{-- =========================================
             HASIL PENCARIAN DAN PAGINATION
        ========================================= --}}

        <div
            id="skillResults"

            aria-busy="false"

            class="min-w-0 transition-opacity
                   duration-150">

            {{-- =========================================
                 TABEL MANAJEMEN SKILL
            ========================================= --}}

            <div
                data-skill-table-wrapper

                class="w-full min-w-0
                       overflow-x-auto
                       [scrollbar-width:thin]
                       [scrollbar-color:#c4d0c7_#f4f6f3]">

                <table class="w-full min-w-[800px]
                              table-fixed border-collapse
                              text-sm">

                    {{-- =========================================
                         LEBAR KOLOM
                    ========================================= --}}

                    <colgroup>

                        <col class="w-[60px]">

                        <col>

                        <col class="w-[135px]">

                        <col class="w-[140px]">

                        <col class="w-[135px]">

                        <col class="w-[130px]">

                    </colgroup>

                    {{-- =========================================
                         HEADER TABEL
                    ========================================= --}}

                    <thead class="border-b
                                  border-[#e0e5df]
                                  bg-[#f4f6f3]">

                        <tr>

                            <th scope="col"
                                class="{{ $tableHeaderClass }}
                                       text-center">

                                No

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }}
                                       text-left">

                                Nama Jabatan

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }}
                                       text-center">

                                Level Skill

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }}
                                       text-center">

                                Standar Nilai

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }}
                                       text-center">

                                Karyawan

                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }}
                                       text-center">

                                Aksi

                            </th>

                        </tr>

                    </thead>

                    {{-- =========================================
                         DATA SKILL
                    ========================================= --}}

                    <tbody class="divide-y divide-[#e8ece8]">

                        @forelse ($jabatans as $jabatan)

                            <tr class="transition-colors
                                       duration-150
                                       hover:bg-[#fafbf9]">

                                {{-- NOMOR --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center
                                           tabular-nums">

                                    {{ $jabatans->firstItem() + $loop->index }}

                                </td>

                                {{-- NAMA JABATAN --}}

                                <td class="{{ $tableBodyClass }}
                                           font-semibold
                                           text-[#304c3f]
                                           [overflow-wrap:anywhere]">

                                    {{ $jabatan->nama_jabatan }}

                                </td>

                                {{-- LEVEL SKILL --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center">

                                    <span class="{{ $levelBadgeClass }}">

                                        Level {{ $jabatan->level_jabatan }}

                                    </span>

                                </td>

                                {{-- STANDAR NILAI --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center
                                           font-semibold
                                           tabular-nums
                                           text-[#304c3f]">

                                    {{ number_format($jabatan->standar_nilai, 2) }}

                                </td>

                                {{-- JUMLAH KARYAWAN --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center">

                                    <span class="{{ $countBadgeClass }}">

                                        {{ $jabatan->karyawans_count }} Orang

                                    </span>

                                </td>

                                {{-- =========================================
                                     AKSI SKILL
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center">

                                    <div class="inline-flex
                                                items-center
                                                justify-center">

                                        {{-- TOMBOL KELOLA --}}

                                        <button
                                            type="button"

                                            data-kelola-skill

                                            popovertarget="aksi-skill-{{ $jabatan->id }}"

                                            aria-controls="aksi-skill-{{ $jabatan->id }}"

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

                                            id="aksi-skill-{{ $jabatan->id }}"

                                            data-menu-skill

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

                                    </div>

                                </td>

                            </tr>

                        @empty

                            {{-- =========================================
                                 DATA SKILL KOSONG
                            ========================================= --}}

                            <tr>

                                <td colspan="6"
                                    class="px-5 py-12
                                           text-center">

                                    @if (request()->filled('search'))

                                        {{-- HASIL PENCARIAN KOSONG --}}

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

                                            Jabatan tidak ditemukan

                                        </p>

                                        <p class="mt-1.5 text-xs
                                                  text-gray-500">

                                            Tidak ada jabatan yang
                                            sesuai dengan pencarian.

                                        </p>

                                        <a
                                            href="{{ route('hrd.skill.index') }}"

                                            data-reset-filter-skill

                                            class="mt-4 inline-block
                                                   text-sm font-semibold
                                                   text-[#4c7b58]
                                                   hover:text-[#2c4a3e]
                                                   hover:underline">

                                            Reset Pencarian

                                        </a>

                                    @else

                                        {{-- BELUM ADA DATA SKILL --}}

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

                                            <path d="M3 17l6-6 4 4 8-8"/>
                                            <path d="M15 7h6v6"/>

                                        </svg>

                                        <p class="text-sm font-semibold
                                                  text-gray-700">

                                            Belum ada data skill

                                        </p>

                                        <p class="mt-1.5 text-xs
                                                  leading-relaxed
                                                  text-gray-500">

                                            Belum ada jabatan operasional
                                            Level 2 sampai Level 5.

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

                        <div data-skill-pagination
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
     JAVASCRIPT LIVE SEARCH DAN DROPDOWN
========================================= --}}

<script>
    (() => {

        /*
        |--------------------------------------------------------------------------
        | ELEMEN HALAMAN
        |--------------------------------------------------------------------------
        */

        const page = document.getElementById('msSkillPage');

        if (!page) return;

        const form = page.querySelector('#formFilterSkill');

        const searchInput = page.querySelector('#searchSkill');

        const resetButton = page.querySelector('#resetFilterSkill');

        const results = page.querySelector('#skillResults');

        const totalData = page.querySelector('#totalSkillJabatan');

        const statusMessage = page.querySelector('#statusFilterSkill');

        if (
            !form ||
            !searchInput ||
            !resetButton ||
            !results ||
            !totalData ||
            !statusMessage
        ) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | KONFIGURASI LIVE SEARCH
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
        | MEMBUAT URL PENCARIAN
        |--------------------------------------------------------------------------
        */

        const buildSearchUrl = () => {

            const url = new URL(
                baseUrl,
                window.location.origin
            );

            const keyword = searchInput.value.trim();

            if (keyword !== '') {

                url.searchParams.set(
                    'search',
                    keyword
                );

            } else {

                url.searchParams.delete('search');

            }

            /*
             * Pencarian dimulai dari halaman pertama.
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

            if (loading) {

                results.setAttribute('inert', '');

            } else {

                results.removeAttribute('inert');

            }

        };

        /*
        |--------------------------------------------------------------------------
        | MEMUAT DATA SKILL TANPA RELOAD
        |--------------------------------------------------------------------------
        */

        const loadSkill = async (url) => {

            cancelPendingRequest();

            closeMenu();

            const currentVersion = requestVersion;

            const controller = new AbortController();

            requestController = controller;

            setLoading(true);

            statusMessage.className = 'sr-only';

            statusMessage.textContent =
                'Memuat data skill.';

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
                        'Gagal memuat data skill.'
                    );

                }

                const html = await response.text();

                const parser = new DOMParser();

                const documentBaru = parser.parseFromString(
                    html,
                    'text/html'
                );

                const hasilBaru = documentBaru.getElementById(
                    'skillResults'
                );

                const totalBaru = documentBaru.getElementById(
                    'totalSkillJabatan'
                );

                if (!hasilBaru || !totalBaru) {

                    throw new Error(
                        'Data skill tidak ditemukan pada respons.'
                    );

                }

                /*
                 * Cegah respons lama menimpa hasil terbaru.
                 */

                if (
                    currentVersion !== requestVersion ||
                    controller.signal.aborted
                ) {
                    return;
                }

                /*
                 * Simpan posisi scroll horizontal tabel.
                 */

                const wrapperLama = results.querySelector(
                    '[data-skill-table-wrapper]'
                );

                const scrollLeft = wrapperLama
                    ? wrapperLama.scrollLeft
                    : 0;

                closeMenu();

                /*
                 * Update tabel, total, dan pagination.
                 */

                results.innerHTML = hasilBaru.innerHTML;

                totalData.innerHTML = totalBaru.innerHTML;

                const wrapperBaru = results.querySelector(
                    '[data-skill-table-wrapper]'
                );

                if (wrapperBaru) {

                    wrapperBaru.scrollLeft = scrollLeft;

                }

                /*
                 * Update URL tanpa reload halaman.
                 */

                window.history.replaceState(
                    window.history.state,
                    '',
                    url.toString()
                );

                statusMessage.className = 'sr-only';

                statusMessage.textContent =
                    'Data skill berhasil diperbarui.';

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
                    'Gagal memperbarui data skill. ' +
                    'Tabel masih menampilkan hasil sebelumnya. ' +
                    'Silakan ulangi pencarian.';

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

                loadSkill(
                    buildSearchUrl()
                );

            }, 250);

        };

        /*
        |--------------------------------------------------------------------------
        | RESET PENCARIAN
        |--------------------------------------------------------------------------
        */

        const resetSearch = () => {

            searchInput.value = '';

            loadSkill(
                buildSearchUrl()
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
        | CEGAH SUBMIT FORM RELOAD
        |--------------------------------------------------------------------------
        */

        form.addEventListener(
            'submit',

            (event) => {

                event.preventDefault();

                loadSkill(
                    buildSearchUrl()
                );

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

                resetSearch();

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

            /*
             * Hitung ruang yang tersedia di bawah
             * dan di atas tombol Kelola.
             */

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
        | Menggunakan native popover agar menu tidak
        | menggeser baris tabel saat dibuka.
        |
        */

        page.addEventListener(
            'beforetoggle',

            (event) => {

                const menu = event.target;

                if (
                    !(menu instanceof HTMLElement) ||
                    !menu.matches('[data-menu-skill]')
                ) {
                    return;
                }

                const button = menu.previousElementSibling;

                if (
                    !button ||
                    !button.matches('[data-kelola-skill]')
                ) {
                    return;
                }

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
                 * Reset ketika hasil pencarian kosong.
                 */

                const resetEmpty = event.target.closest(
                    '[data-reset-filter-skill]'
                );

                if (resetEmpty) {

                    event.preventDefault();

                    resetSearch();

                    return;

                }

                /*
                 * Pagination tanpa reload halaman.
                 */

                const paginationLink = event.target.closest(
                    '[data-skill-pagination] a[href]'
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
                 * pencarian yang sedang aktif.
                 */

                const keyword = searchInput.value.trim();

                const keywordPagination =
                    url.searchParams.get('search') || '';

                if (keyword !== keywordPagination) {

                    loadSkill(
                        buildSearchUrl()
                    );

                } else {

                    loadSkill(url);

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