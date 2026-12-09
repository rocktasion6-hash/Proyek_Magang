@extends('layouts.hrd')

@section('title', 'Manajemen Departemen')
@section('page_title', 'Manajemen Departemen')
@section('page_description', 'Mengelola data departemen perusahaan.')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA DEPARTEMEN
    |--------------------------------------------------------------------------
    */

    $isPaginator = method_exists($departemens, 'firstItem');

    $totalData = $isPaginator
        ? $departemens->total()
        : $departemens->count();

    $firstNum = $isPaginator
        ? ($departemens->firstItem() ?? 0)
        : ($totalData > 0 ? 1 : 0);

    $lastNum = $isPaginator
        ? ($departemens->lastItem() ?? 0)
        : $totalData;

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

<div id="daftar-departemen"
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
         DAFTAR DEPARTEMEN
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

                Daftar Departemen

            </h2>

            {{-- =========================================
                 FORM LIVE SEARCH
            ========================================= --}}

            <form
                id="formSearchDepartemen"

                method="GET"

                action="{{ route('hrd.departemen.index') }}"

                class="flex min-w-0 flex-1
                       basis-[400px] flex-wrap
                       items-center justify-end
                       gap-2">

                {{-- KOLOM PENCARIAN --}}

                <div class="relative min-w-0
                            flex-1 basis-[180px]
                            max-w-[320px]">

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

                        id="searchDepartemen"

                        name="search"

                        value="{{ request('search') }}"

                        placeholder="Cari nama atau deskripsi..."

                        aria-label="Cari nama atau deskripsi departemen"

                        autocomplete="off"

                        class="{{ $inputClass }} !pl-9">

                </div>

                {{-- TOMBOL RESET --}}

                <a
                    id="resetSearchDepartemen"

                    href="{{ route('hrd.departemen.index') }}"

                    class="{{ $buttonClass }}
                           {{ $outlineButtonClass }}
                           w-[76px]">

                    Reset

                </a>

                {{-- TOTAL DEPARTEMEN --}}

                <span
                    id="totalDepartemen"

                    role="status"

                    aria-live="polite"

                    class="inline-flex shrink-0
                           items-center gap-2
                           px-2 text-xs text-gray-500">

                    Total Departemen

                    <strong class="rounded-md
                                   bg-[#e8eee9]
                                   px-3 py-1.5
                                   font-semibold
                                   tabular-nums
                                   text-[#304c3f]">

                        {{ $totalData }}

                    </strong>

                </span>

            </form>

        </div>

        {{-- =========================================
             STATUS PENCARIAN
        ========================================= --}}

        <div
            id="statusSearchDepartemen"

            role="status"

            aria-live="polite"

            class="sr-only">

        </div>

        {{-- =========================================
             HASIL PENCARIAN DAN PAGINATION
        ========================================= --}}

        <div
            id="departemenResults"

            aria-busy="false"

            class="min-w-0 transition-opacity
                   duration-150">

            {{-- =========================================
                 TABEL DEPARTEMEN
            ========================================= --}}

            <div
                data-departemen-table-wrapper

                class="w-full min-w-0
                       overflow-x-auto
                       [scrollbar-width:thin]
                       [scrollbar-color:#c4d0c7_#f4f6f3]">

                <table class="w-full min-w-[900px]
                              table-fixed
                              border-collapse text-sm">

                    {{-- LEBAR KOLOM --}}

                    <colgroup>

                        <col class="w-[60px]">

                        <col class="w-[220px]">

                        <col>

                        <col class="w-[160px]">

                        <col class="w-[210px]">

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

                                Nama Departemen

                            </th>

                            <th
                                scope="col"

                                class="{{ $tableHeaderClass }}
                                       text-left">

                                Deskripsi

                            </th>

                            <th
                                scope="col"

                                class="{{ $tableHeaderClass }}
                                       text-center">

                                Jumlah Karyawan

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
                         DATA DEPARTEMEN
                    ========================================= --}}

                    <tbody class="divide-y
                                  divide-[#e8ece8]">

                        @forelse ($departemens as $departemen)

                            <tr class="transition-colors
                                       duration-150
                                       hover:bg-[#fafbf9]">

                                {{-- NOMOR --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center
                                           tabular-nums">

                                    {{ $isPaginator
                                        ? ($departemens->firstItem() + $loop->index)
                                        : $loop->iteration }}

                                </td>

                                {{-- NAMA DEPARTEMEN --}}

                                <td class="{{ $tableBodyClass }}
                                           font-semibold
                                           text-[#304c3f]
                                           [overflow-wrap:anywhere]">

                                    {{ $departemen->nama_departemen }}

                                </td>

                                {{-- DESKRIPSI DEPARTEMEN --}}

                                <td class="{{ $tableBodyClass }}
                                           [overflow-wrap:anywhere]">

                                    @if (filled($departemen->deskripsi))

                                        <p class="m-0 whitespace-pre-line
                                                  text-sm leading-6
                                                  text-gray-700">{{ trim($departemen->deskripsi) }}</p>

                                    @else

                                        <span class="text-gray-400">

                                            -

                                        </span>

                                    @endif

                                </td>

                                {{-- JUMLAH KARYAWAN --}}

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

                                        {{ $departemen->karyawans_count }} Orang

                                    </span>

                                </td>

                                {{-- =========================================
                                     AKSI DEPARTEMEN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center">

                                    <div class="inline-flex
                                                items-center
                                                justify-center
                                                gap-2">

                                        {{-- TOMBOL KELOLA --}}

                                        <button
                                            type="button"

                                            data-kelola-departemen

                                            data-menu-id="aksi-departemen-{{ $departemen->id }}"

                                            aria-label="Kelola {{ $departemen->nama_departemen }}"

                                            aria-controls="aksi-departemen-{{ $departemen->id }}"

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

                                            id="aksi-departemen-{{ $departemen->id }}"

                                            class="fixed inset-auto m-0
                                                   hidden w-[208px]
                                                   max-w-[calc(100vw-16px)]
                                                   overflow-y-auto
                                                   rounded-xl border
                                                   border-[#dce3dc]
                                                   bg-white p-1.5
                                                   text-left
                                                   shadow-lg
                                                   [&:popover-open]:block">

                                            {{-- TAMBAH DEPARTEMEN --}}

                                            <a
                                                href="{{ route('hrd.departemen.create') }}"

                                                class="{{ $dropdownLinkClass }}
                                                       bg-[#edf3ee]
                                                       font-semibold">

                                                Tambah Departemen

                                            </a>

                                            {{-- DETAIL DEPARTEMEN --}}

                                            <a
                                                href="{{ route('hrd.departemen.show', $departemen) }}"

                                                class="{{ $dropdownLinkClass }}">

                                                Detail Departemen

                                            </a>

                                            {{-- EDIT DEPARTEMEN --}}

                                            <a
                                                href="{{ route('hrd.departemen.edit', $departemen) }}"

                                                class="{{ $dropdownLinkClass }}">

                                                Edit Departemen

                                            </a>

                                        </div>

                                        {{-- =========================================
                                             TOMBOL HAPUS
                                        ========================================= --}}

                                        <form
                                            method="POST"

                                            action="{{ route('hrd.departemen.destroy', $departemen) }}"

                                            class="inline"

                                            onsubmit="return confirm('Yakin ingin menghapus departemen ini?')">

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
                                 DATA TIDAK DITEMUKAN
                            ========================================= --}}

                            <tr>

                                <td colspan="5"
                                    class="px-5 py-12
                                           text-center">

                                    @if (request()->filled('search'))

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

                                            Departemen tidak ditemukan

                                        </p>

                                        <p class="mt-1.5
                                                  text-xs
                                                  text-gray-500">

                                            Tidak ada departemen yang
                                            sesuai dengan pencarian.

                                        </p>

                                        <button
                                            type="button"

                                            data-reset-search-departemen

                                            class="mt-4 text-sm
                                                   font-semibold
                                                   text-[#4c7b58]
                                                   transition-colors
                                                   hover:text-[#2c4a3e]
                                                   hover:underline">

                                            Reset Pencarian

                                        </button>

                                    @else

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

                                            <path d="M8 12h.01M12 12h.01M16 12h.01"/>

                                        </svg>

                                        <p class="text-sm
                                                  font-semibold
                                                  text-gray-700">

                                            Belum ada departemen

                                        </p>

                                        <p class="mt-1.5
                                                  text-xs
                                                  text-gray-500">

                                            Belum ada departemen
                                            yang terdaftar pada sistem.

                                        </p>

                                        <a
                                            href="{{ route('hrd.departemen.create') }}"

                                            class="{{ $buttonClass }}
                                                   {{ $greenButtonClass }}
                                                   mt-4">

                                            Tambah Departemen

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

            @if ($totalData > 0)

                <div class="flex min-w-0
                            flex-wrap items-center
                            justify-between gap-3
                            border-t border-[#e0e5df]
                            px-5 py-4">

                    {{-- INFORMASI DATA --}}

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

                            {{ $totalData }}

                        </strong>

                        data departemen

                    </div>

                    {{-- PAGINATION --}}

                    @if ($isPaginator && $departemens->hasPages())

                        <div
                            data-departemen-pagination

                            class="w-full sm:w-auto">

                            {{ $departemens->withQueryString()->links() }}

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

        const page = document.getElementById(
            'daftar-departemen'
        );

        const form = document.getElementById(
            'formSearchDepartemen'
        );

        const searchInput = document.getElementById(
            'searchDepartemen'
        );

        const resetButton = document.getElementById(
            'resetSearchDepartemen'
        );

        const results = document.getElementById(
            'departemenResults'
        );

        const totalData = document.getElementById(
            'totalDepartemen'
        );

        const statusMessage = document.getElementById(
            'statusSearchDepartemen'
        );

        if (
            !page ||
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

            // Setiap pencarian dimulai dari halaman pertama.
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
        | LOAD DATA DEPARTEMEN TANPA RELOAD
        |--------------------------------------------------------------------------
        */

        const loadDepartemen = async (url) => {

            cancelPendingRequest();

            closeMenu();

            const currentVersion = requestVersion;

            const controller = new AbortController();

            requestController = controller;

            setLoading(true);

            statusMessage.className = 'sr-only';

            statusMessage.textContent =
                'Memuat data departemen.';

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
                        'Gagal memuat data departemen.'
                    );

                }

                const html = await response.text();

                const parser = new DOMParser();

                const documentBaru = parser.parseFromString(
                    html,
                    'text/html'
                );

                const hasilBaru = documentBaru.getElementById(
                    'departemenResults'
                );

                const totalBaru = documentBaru.getElementById(
                    'totalDepartemen'
                );

                if (!hasilBaru || !totalBaru) {

                    throw new Error(
                        'Data departemen tidak ditemukan pada respons.'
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
                    '[data-departemen-table-wrapper]'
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
                    '[data-departemen-table-wrapper]'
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
                    {},
                    '',
                    url.toString()
                );

                statusMessage.className = 'sr-only';

                statusMessage.textContent =
                    'Data departemen berhasil diperbarui.';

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
                    'Gagal memuat data departemen. ' +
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

            setLoading(false);

            debounceTimer = setTimeout(() => {

                loadDepartemen(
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

            loadDepartemen(
                buildSearchUrl()
            );

            searchInput.focus();

        };

        /*
        |--------------------------------------------------------------------------
        | EVENT INPUT PENCARIAN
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

        form.addEventListener('submit', (event) => {

            event.preventDefault();

            loadDepartemen(
                buildSearchUrl()
            );

        });

        /*
        |--------------------------------------------------------------------------
        | TOMBOL RESET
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

            menu.style.maxHeight = `${maxHeight}px`;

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
        | MEMBUKA DROPDOWN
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
             * Animasi dropdown tanpa menggeser tabel.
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
        | Tetap berfungsi setelah tabel diperbarui
        | oleh live search.
        |
        */

        page.addEventListener('click', (event) => {

            /*
             * Reset pencarian ketika data kosong.
             */

            const resetEmpty = event.target.closest(
                '[data-reset-search-departemen]'
            );

            if (resetEmpty) {

                event.preventDefault();

                resetSearch();

                return;

            }

            /*
             * Tombol Kelola.
             */

            const kelolaButton = event.target.closest(
                '[data-kelola-departemen]'
            );

            if (kelolaButton) {

                event.preventDefault();

                openMenu(kelolaButton);

                return;

            }

            /*
             * Pagination tanpa reload halaman.
             */

            const paginationLink = event.target.closest(
                '[data-departemen-pagination] a[href]'
            );

            if (paginationLink) {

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

                const keyword = searchInput.value.trim();

                const keywordPagination =
                    url.searchParams.get('search') || '';

                if (keyword !== keywordPagination) {

                    loadDepartemen(
                        buildSearchUrl()
                    );

                } else {

                    loadDepartemen(url);

                }

            }

        });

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
        | POSISI DROPDOWN SAAT SCROLL DAN RESIZE
        |--------------------------------------------------------------------------
        */

        window.addEventListener(
            'resize',
            positionMenu
        );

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