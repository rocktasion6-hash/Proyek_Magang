@extends('layouts.hrd')

@section('title', 'Bank Soal')
@section('page_title', 'Bank Soal')
@section('page_description', 'Mengelola bank soal assessment berdasarkan departemen dan jabatan.')

@section('content')

@php
$headerCellClass = '
box-border h-[52px] px-3 py-3
align-middle whitespace-nowrap
font-bold leading-[1.4]
max-[640px]:py-[11px]
';

$bodyCellClass = '
box-border px-3 py-3.5
align-middle leading-normal
max-[640px]:py-3
';

$textWrapClass = '
min-w-0 whitespace-normal
[overflow-wrap:anywhere]
[word-break:normal]
';

$actionButtonClass = '
box-border inline-flex
h-10 w-[82px] min-w-[82px]
shrink-0 cursor-pointer
items-center justify-center
whitespace-nowrap rounded-lg
border m-0 px-2 py-0
text-[13px] font-semibold leading-none
transition-[background-color,border-color,color]
duration-[180ms] ease-[ease]
focus-visible:outline
focus-visible:outline-2
focus-visible:outline-offset-2
motion-reduce:!transition-none
';

$dropdownLinkClass = '
box-border flex w-full min-h-[38px]
items-center rounded-md
px-3 py-[9px]
text-left text-[13px] font-medium
leading-[1.4] text-[#2c4a3e]
no-underline
transition-colors duration-150
focus-visible:bg-[#edf3ee]
focus-visible:outline
focus-visible:outline-2
focus-visible:outline-[#4c7b58]
focus-visible:outline-offset-[-2px]
';
@endphp

<div id="bankSoalPage"
    class="box-border w-full min-w-0 max-w-full space-y-5">

    {{-- =========================================
         DAFTAR BANK SOAL
    ========================================= --}}

    <section class="box-border w-full min-w-0
                    max-w-full overflow-hidden
                    rounded-xl border
                    border-[#e0e5df] bg-white">

        {{-- =========================================
             HEADER DAN LIVE SEARCH
        ========================================= --}}

        <div class="border-b border-[#e0e5df] px-5 py-4">

            <div class="flex min-w-0 flex-wrap
                        items-center justify-between
                        gap-x-5 gap-y-4">

                {{-- JUDUL DAFTAR BANK SOAL --}}

                <div class="min-w-0 flex-1 basis-[200px]">

                    <h2 class="text-base font-bold text-[#304c3f]">
                        Daftar Bank Soal
                    </h2>

                    <p class="mt-1 text-xs leading-relaxed text-gray-500">
                        File soal yang telah diunggah ke sistem.
                    </p>

                </div>

                {{-- =========================================
                     LIVE SEARCH NAMA FILE
                ========================================= --}}

                <form
                    id="formSearchBankSoal"
                    method="GET"
                    action="{{ route('hrd.soal.index') }}"

                    class="flex min-w-0 flex-1 basis-[280px]
                           items-center justify-end gap-2">

                    {{-- INPUT PENCARIAN --}}

                    <div class="relative w-full min-w-0 max-w-[300px]">

                        <svg
                            aria-hidden="true"
                            class="pointer-events-none absolute
                                   left-3 top-1/2 h-4 w-4
                                   -translate-y-1/2 text-gray-400"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8">

                            <circle cx="11" cy="11" r="7" />

                            <path
                                d="m16 16 4 4"
                                stroke-linecap="round" />

                        </svg>

                        <input
                            type="search"
                            name="search"
                            id="searchBankSoal"

                            value="{{ $search ?? '' }}"

                            autocomplete="off"
                            aria-label="Cari nama file bank soal"

                            placeholder="Cari nama file..."

                            class="box-border h-10 w-full min-w-0
                                   rounded-lg border border-[#dce3dc]
                                   bg-white pl-9 pr-3
                                   text-sm text-gray-800
                                   outline-none
                                   placeholder:text-gray-400
                                   transition-colors duration-200
                                   focus:border-[#4c7b58]
                                   focus:ring-2 focus:ring-[#4c7b58]/15">

                    </div>

                    {{-- TOMBOL RESET --}}

                    <a
                        href="{{ route('hrd.soal.index') }}"
                        id="resetSearchBankSoal"

                        class="inline-flex h-10 w-[76px]
                               shrink-0 items-center justify-center
                               rounded-lg border border-[#c9d4df]
                               bg-white text-sm font-semibold
                               text-[#304c3f]
                               transition-colors duration-200
                               hover:border-[#4c7b58]
                               hover:bg-[#f4f6f3]">

                        Reset

                    </a>

                </form>

                {{-- TOTAL BANK SOAL --}}

                <div class="flex shrink-0 items-center gap-2">

                    <span class="whitespace-nowrap text-xs text-gray-500">
                        Total Bank Soal
                    </span>

                    <span
                        id="totalBankSoal"

                        class="inline-flex min-w-[36px]
                               items-center justify-center
                               rounded-md bg-[#e8eee9]
                               px-3 py-1.5 text-xs font-bold
                               tabular-nums text-[#304c3f]">

                        {{ $uploads->total() }}

                    </span>

                </div>

            </div>

            {{-- STATUS PENCARIAN --}}

            <p
                id="searchStatusBankSoal"
                role="status"
                aria-live="polite"
                class="mt-2 hidden text-xs text-gray-500">
            </p>

        </div>

        {{-- =========================================
             HASIL PENCARIAN

             Bagian ini diperbarui secara otomatis
             tanpa me-reload seluruh halaman.
        ========================================= --}}

        <div id="bankSoalResults"
            aria-busy="false"
            class="w-full min-w-0
                    transition-opacity duration-150
                    aria-busy:opacity-60">

            {{-- WRAPPER TABEL --}}

            <div
                data-bank-soal-table-wrapper

                class="block w-full min-w-0 max-w-full
                       overflow-x-auto overscroll-x-contain

                       [scrollbar-width:thin]
                       [scrollbar-color:#c4d0c7_#f4f6f3]

                       [&::-webkit-scrollbar]:h-[7px]
                       [&::-webkit-scrollbar-track]:bg-[#f4f6f3]
                       [&::-webkit-scrollbar-thumb]:rounded-[10px]
                       [&::-webkit-scrollbar-thumb]:bg-[#c4d0c7]
                       [&::-webkit-scrollbar-thumb:hover]:bg-[#9caf9f]">

                <table class="w-full min-w-[950px]
                              table-fixed border-collapse
                              border-spacing-0 text-sm">

                    {{-- LEBAR KOLOM --}}

                    <colgroup>
                        <col class="w-[48px]">
                        <col class="w-auto">
                        <col class="w-[14%]">
                        <col class="w-[15%]">
                        <col class="w-[105px]">
                        <col class="w-[150px]">
                        <col class="w-[200px]">
                    </colgroup>

                    {{-- HEADER TABEL --}}

                    <thead class="bg-[#f4f6f3]
                                  text-xs uppercase
                                  tracking-wide text-[#304c3f]">

                        <tr>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-center">
                                No
                            </th>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-left">
                                Nama File
                            </th>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-left">
                                Departemen
                            </th>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-left">
                                Jabatan
                            </th>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-center">
                                Jumlah Soal
                            </th>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-left">
                                Tanggal Upload
                            </th>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-center">
                                Aksi
                            </th>

                        </tr>

                    </thead>

                    {{-- =========================================
                         ISI TABEL
                    ========================================= --}}

                    <tbody class="divide-y divide-[#e8ece8]">

                        @forelse ($uploads as $upload)

                        <tr class="h-[78px]
                                       transition-colors duration-150
                                       hover:bg-[#fafbf9]">

                            {{-- NOMOR --}}

                            <td class="{{ $bodyCellClass }}
                                           whitespace-nowrap
                                           text-center tabular-nums
                                           text-gray-600">

                                {{ $uploads->firstItem() + $loop->index }}

                            </td>

                            {{-- NAMA FILE --}}

                            <td class="{{ $bodyCellClass }} text-left">

                                <div
                                    class="{{ $textWrapClass }}
                                               font-semibold leading-relaxed
                                               text-gray-800"

                                    title="{{ $upload->nama_file_tampilan }}">

                                    {{ $upload->nama_file_tampilan }}

                                </div>

                            </td>

                            {{-- DEPARTEMEN --}}

                            <td class="{{ $bodyCellClass }}
                                           text-left text-gray-700">

                                <div class="{{ $textWrapClass }} leading-relaxed">

                                    {{ $upload->departemen?->nama_departemen ?? 'Belum ditentukan' }}

                                </div>

                            </td>

                            {{-- JABATAN --}}

                            <td class="{{ $bodyCellClass }}
                                           text-left text-gray-700">

                                <div class="flex min-w-0 flex-col
                                                justify-center gap-1">

                                    <p class="{{ $textWrapClass }}
                                                  m-0 leading-relaxed">

                                        {{ $upload->jabatan?->nama_jabatan ?? '-' }}

                                    </p>

                                    @if ($upload->jabatan?->tipe_jabatan === 'operasional')

                                    <p class="m-0 text-xs
                                                      leading-relaxed text-gray-500">

                                        Level {{ $upload->jabatan->level_jabatan }}

                                    </p>

                                    @endif

                                </div>

                            </td>

                            {{-- JUMLAH SOAL --}}

                            <td class="{{ $bodyCellClass }}
                                           whitespace-nowrap
                                           text-center tabular-nums">

                                <span class="font-semibold text-[#304c3f]">

                                    {{ $upload->soals_count }} Soal

                                </span>

                            </td>

                            {{-- TANGGAL UPLOAD --}}

                            <td class="{{ $bodyCellClass }}
                                           whitespace-nowrap
                                           text-left tabular-nums
                                           text-gray-600">

                                {{ $upload->created_at?->format('d/m/Y H:i') ?? '-' }}

                            </td>

                            {{-- =========================================
                                     AKSI
                                ========================================= --}}

                            <td class="{{ $bodyCellClass }} text-center">

                                <div
                                    data-kelola

                                    class="box-border m-0 flex
                                               w-full min-h-10 flex-nowrap
                                               items-center justify-center
                                               gap-2 p-0">

                                    {{-- TOMBOL KELOLA --}}

                                    <button
                                        type="button"
                                        data-kelola-toggle
                                        aria-expanded="false"

                                        aria-controls="aksi-bank-soal-{{ $upload->id }}"

                                        aria-label="Kelola {{ $upload->nama_file_tampilan }}"

                                        class="{{ $actionButtonClass }}
                                                   group/kelola gap-1.5
                                                   border-[#4c7b58]
                                                   bg-[#4c7b58] text-white
                                                   hover:border-[#2c4a3e]
                                                   hover:bg-[#2c4a3e]
                                                   focus-visible:outline-[#4c7b58]">

                                        Kelola

                                        <svg
                                            aria-hidden="true"
                                            class="shrink-0 transition-transform
                                                       duration-[180ms]
                                                       group-aria-expanded/kelola:rotate-180
                                                       motion-reduce:!transition-none"
                                            width="13"
                                            height="13"
                                            viewBox="0 0 20 20"
                                            fill="none">

                                            <path
                                                d="m5 8 5 5 5-5"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round" />

                                        </svg>

                                    </button>

                                    {{-- TOMBOL HAPUS --}}

                                    <form
                                        method="POST"

                                        action="{{ route('hrd.soal.upload.destroy', $upload) }}"

                                        class="m-0 flex shrink-0
                                                   items-center justify-center p-0"

                                        onsubmit="return confirm('Hapus file ini beserta {{ $upload->soals_count }} soal di dalamnya?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"

                                            class="{{ $actionButtonClass }}
                                                       border-[#f0b4b4]
                                                       bg-white text-[#b91c1c]
                                                       hover:border-[#b91c1c]
                                                       hover:bg-[#b91c1c]
                                                       hover:text-white
                                                       focus-visible:outline-red-600">

                                            Hapus

                                        </button>

                                    </form>

                                    {{-- =========================================
                                             FLOATING DROPDOWN
                                        ========================================= --}}

                                    <div
                                        id="aksi-bank-soal-{{ $upload->id }}"

                                        popover="manual"
                                        inert

                                        class="fixed inset-auto
                                                   box-border hidden m-0 p-0

                                                   w-[min(210px,calc(100vw_-_16px))]
                                                   max-h-[calc(100vh_-_16px)]

                                                   overflow-x-hidden
                                                   overflow-y-auto
                                                   overscroll-contain

                                                   rounded-[10px]
                                                   border border-[#d9e2db]
                                                   bg-white

                                                   shadow-[0_6px_20px_rgba(44,74,62,0.12)]

                                                   [&:popover-open]:block">

                                        <div class="flex flex-col gap-0.5 p-[5px]">

                                            {{-- UPLOAD EXCEL --}}

                                            <a
                                                href="{{ route('hrd.soal.upload') }}"

                                                class="{{ $dropdownLinkClass }}
                                                           mb-0.5 !font-semibold
                                                           bg-[#eef4ef]
                                                           hover:bg-[#e0ebe2]">

                                                Upload Bank Soal

                                            </a>

                                            {{-- TAMBAH SOAL MANUAL --}}

                                            <a
                                                href="{{ route('hrd.soal.create') }}"

                                                class="{{ $dropdownLinkClass }}
                                                hover:bg-[#edf3ee]">

                                                Tambah Soal Manual

                                            </a>

                                            {{-- DETAIL BANK SOAL --}}

                                            <a
                                                href="{{ route('hrd.soal.upload.show', $upload) }}"

                                                class="{{ $dropdownLinkClass }}
                                                           hover:bg-[#edf3ee]">

                                                Detail Bank Soal

                                            </a>

                                        </div>

                                    </div>

                                </div>

                            </td>

                        </tr>

                        @empty

                        {{-- =========================================
                                 HASIL PENCARIAN KOSONG
                            ========================================= --}}

                        <tr>

                            <td colspan="7"
                                class="px-6 py-12 align-middle text-center">

                                @if (($search ?? '') !== '')

                                <p class="text-sm font-semibold text-gray-600">

                                    Bank soal tidak ditemukan.

                                </p>

                                <p class="mt-1 text-xs text-gray-500">

                                    Tidak ada nama file yang sesuai
                                    dengan pencarian "{{ $search }}".

                                </p>

                                <button
                                    type="button"
                                    data-reset-search

                                    class="mt-3 text-sm font-semibold
                                                   text-[#4c7b58]
                                                   hover:text-[#2c4a3e]
                                                   hover:underline">

                                    Reset Pencarian

                                </button>

                                @else

                                <p class="text-sm font-semibold text-gray-600">

                                    Belum ada bank soal yang diunggah.

                                </p>

                                <p class="mt-1 text-xs text-gray-500">

                                    Silakan upload file Excel
                                    untuk menambahkan bank soal.

                                </p>

                                <a
                                    href="{{ route('hrd.soal.upload') }}"

                                    class="mt-4 inline-flex h-10
                                                   items-center justify-center
                                                   whitespace-nowrap rounded-lg
                                                   bg-[#4c7b58] px-5
                                                   text-sm font-semibold text-white
                                                   transition-colors duration-200
                                                   hover:bg-[#2c4a3e]">

                                    Upload Excel

                                </a>

                                @endif

                            </td>

                        </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- =========================================
                 PAGINATION
            ========================================= --}}

            @if ($uploads->hasPages())

            <div
                data-bank-soal-pagination

                class="w-full min-w-0 overflow-x-auto
                           border-t border-[#e0e5df]
                           px-5 py-4">

                {{ $uploads->withQueryString()->links() }}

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

        const page = document.getElementById('bankSoalPage');

        if (!page) return;

        const form = document.getElementById('formSearchBankSoal');
        const searchInput = document.getElementById('searchBankSoal');
        const resetButton = document.getElementById('resetSearchBankSoal');
        const searchStatus = document.getElementById('searchStatusBankSoal');
        const resultsContainer = document.getElementById('bankSoalResults');
        const totalBankSoal = document.getElementById('totalBankSoal');

        /*
        |--------------------------------------------------------------------------
        | STATE LIVE SEARCH
        |--------------------------------------------------------------------------
        */

        let searchTimer = null;
        let requestController = null;
        let requestVersion = 0;

        /*
        |--------------------------------------------------------------------------
        | STATE DROPDOWN
        |--------------------------------------------------------------------------
        */

        let activeButton = null;
        let activePanel = null;
        let dropdownAnimation = null;

        /*
        |--------------------------------------------------------------------------
        | STATUS PENCARIAN
        |--------------------------------------------------------------------------
        */

        function setSearchStatus(message = '', isError = false) {

            searchStatus.textContent = message;

            searchStatus.classList.toggle(
                'hidden',
                message === ''
            );

            searchStatus.classList.toggle(
                'text-red-700',
                isError
            );

            searchStatus.classList.toggle(
                'text-gray-500',
                !isError
            );

        }

        /*
        |--------------------------------------------------------------------------
        | MEMBUAT URL PENCARIAN
        |--------------------------------------------------------------------------
        */

        function createSearchUrl() {

            const url = new URL(
                form.action,
                window.location.origin
            );

            const keyword = searchInput.value.trim();

            if (keyword !== '') {

                url.searchParams.set('search', keyword);

            } else {

                url.searchParams.delete('search');

            }

            // Setiap pencarian baru dimulai dari halaman pertama.
            url.searchParams.delete('page');

            return url;

        }

        /*
        |--------------------------------------------------------------------------
        | MEMBATALKAN REQUEST LAMA
        |--------------------------------------------------------------------------
        */

        function cancelPendingSearch() {

            clearTimeout(searchTimer);

            searchTimer = null;

            requestVersion++;

            if (requestController) {

                requestController.abort();

                requestController = null;

            }

            resultsContainer.setAttribute(
                'aria-busy',
                'false'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | MENGAMBIL HASIL PENCARIAN
        |--------------------------------------------------------------------------
        */

        async function loadBankSoal(url) {

            cancelPendingSearch();

            closeMenu();

            const currentVersion = requestVersion;

            const controller = new AbortController();

            requestController = controller;

            resultsContainer.setAttribute(
                'aria-busy',
                'true'
            );

            setSearchStatus('Mencari bank soal...');

            try {

                const response = await fetch(url.toString(), {

                    method: 'GET',

                    credentials: 'same-origin',

                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'text/html'
                    },

                    signal: controller.signal

                });

                if (!response.ok) {

                    throw new Error('Gagal mengambil data bank soal.');

                }

                const html = await response.text();

                /*
                 * Mencegah hasil pencarian lama
                 * menimpa pencarian terbaru.
                 */

                if (currentVersion !== requestVersion) {
                    return;
                }

                const parser = new DOMParser();

                const newDocument = parser.parseFromString(
                    html,
                    'text/html'
                );

                const newResults = newDocument.getElementById(
                    'bankSoalResults'
                );

                const newTotal = newDocument.getElementById(
                    'totalBankSoal'
                );

                if (!newResults || !newTotal) {

                    throw new Error('Hasil pencarian tidak tersedia.');

                }

                /*
                 * Tutup dropdown sebelum tabel
                 * diperbarui.
                 */

                closeMenu();

                /*
                 * Perbarui tabel dan pagination saja.
                 * Input pencarian tidak ikut diganti.
                 */

                resultsContainer.innerHTML =
                    newResults.innerHTML;

                totalBankSoal.textContent =
                    newTotal.textContent.trim();

                /*
                 * Perbarui URL tanpa reload.
                 */

                window.history.replaceState(
                    window.history.state,
                    '',
                    url.toString()
                );

                setSearchStatus();

            } catch (error) {

                if (
                    error.name === 'AbortError' ||
                    currentVersion !== requestVersion
                ) {
                    return;
                }

                console.error(error);

                setSearchStatus(
                    'Pencarian gagal. Silakan coba kembali.',
                    true
                );

            } finally {

                if (currentVersion === requestVersion) {

                    resultsContainer.setAttribute(
                        'aria-busy',
                        'false'
                    );

                    requestController = null;

                }

            }

        }

        /*
        |--------------------------------------------------------------------------
        | LIVE SEARCH SAAT MENGETIK
        |--------------------------------------------------------------------------
        */

        searchInput.addEventListener('input', () => {

            cancelPendingSearch();

            setSearchStatus();

            /*
             * Debounce 250ms agar server tidak
             * menerima request pada setiap huruf.
             */

            searchTimer = setTimeout(() => {

                loadBankSoal(createSearchUrl());

            }, 250);

        });

        /*
        |--------------------------------------------------------------------------
        | MENCEGAH FORM RELOAD HALAMAN
        |--------------------------------------------------------------------------
        */

        form.addEventListener('submit', (event) => {

            event.preventDefault();

            loadBankSoal(createSearchUrl());

        });

        /*
        |--------------------------------------------------------------------------
        | RESET PENCARIAN
        |--------------------------------------------------------------------------
        */

        function resetSearch() {

            cancelPendingSearch();

            searchInput.value = '';

            searchInput.focus();

            loadBankSoal(createSearchUrl());

        }

        resetButton.addEventListener('click', (event) => {

            event.preventDefault();

            resetSearch();

        });

        /*
        |--------------------------------------------------------------------------
        | PAGINATION AJAX DAN RESET HASIL KOSONG
        |--------------------------------------------------------------------------
        */

        resultsContainer.addEventListener('click', (event) => {

            if (!(event.target instanceof Element)) {
                return;
            }

            const reset = event.target.closest(
                '[data-reset-search]'
            );

            if (reset) {

                event.preventDefault();

                resetSearch();

                return;

            }

            const paginationLink = event.target.closest(
                '[data-bank-soal-pagination] a[href]'
            );

            if (!paginationLink) return;

            if (
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey ||
                event.button !== 0
            ) {
                return;
            }

            event.preventDefault();

            const url = new URL(
                paginationLink.href,
                window.location.origin
            );

            searchInput.value =
                url.searchParams.get('search') ?? '';

            loadBankSoal(url);

        });

        /*
        |--------------------------------------------------------------------------
        | MENGATUR POSISI DROPDOWN
        |--------------------------------------------------------------------------
        */

        function positionPanel() {

            if (!activeButton || !activePanel) return;

            const rect =
                activeButton.getBoundingClientRect();

            const margin = 8;
            const gap = 6;

            const viewportWidth =
                document.documentElement.clientWidth;

            const viewportHeight =
                document.documentElement.clientHeight;

            if (
                rect.bottom <= 0 ||
                rect.top >= viewportHeight ||
                rect.right <= 0 ||
                rect.left >= viewportWidth
            ) {

                closeMenu();

                return;

            }

            /*
             * Ambil wrapper terbaru karena tabel
             * dapat berubah setelah pencarian.
             */

            const tableWrapper = page.querySelector(
                '[data-bank-soal-table-wrapper]'
            );

            if (tableWrapper) {

                const wrapperRect =
                    tableWrapper.getBoundingClientRect();

                if (
                    rect.right <= wrapperRect.left ||
                    rect.left >= wrapperRect.right
                ) {

                    closeMenu();

                    return;

                }

            }

            const spaceBelow = Math.max(
                0,
                viewportHeight - rect.bottom - gap - margin
            );

            const spaceAbove = Math.max(
                0,
                rect.top - gap - margin
            );

            activePanel.style.removeProperty('max-height');

            const naturalHeight =
                activePanel.scrollHeight + 2;

            const openAbove =
                naturalHeight > spaceBelow &&
                spaceAbove > spaceBelow;

            const availableSpace = openAbove ?
                spaceAbove :
                spaceBelow;

            if (availableSpace <= 0) {

                closeMenu();

                return;

            }

            activePanel.style.maxHeight =
                `${availableSpace}px`;

            const panelWidth = activePanel.offsetWidth;

            const panelHeight = activePanel.offsetHeight;

            const left = Math.max(
                margin,
                Math.min(
                    rect.left,
                    viewportWidth - panelWidth - margin
                )
            );

            const top = openAbove ?
                rect.top - gap - panelHeight :
                rect.bottom + gap;

            activePanel.style.left = `${left}px`;

            activePanel.style.top =
                `${Math.max(margin, top)}px`;

        }

        /*
        |--------------------------------------------------------------------------
        | ANIMASI DROPDOWN
        |--------------------------------------------------------------------------
        */

        function animatePanel(panel) {

            if (
                window.matchMedia(
                    '(prefers-reduced-motion: reduce)'
                ).matches ||
                typeof panel.animate !== 'function'
            ) {
                return;
            }

            dropdownAnimation = panel.animate(

                [{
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

        /*
        |--------------------------------------------------------------------------
        | MENUTUP DROPDOWN
        |--------------------------------------------------------------------------
        */

        function closeMenu(restoreFocus = false) {

            if (!activeButton || !activePanel) return;

            const button = activeButton;
            const panel = activePanel;

            activeButton = null;
            activePanel = null;

            button.setAttribute('aria-expanded', 'false');

            if (dropdownAnimation) {

                dropdownAnimation.cancel();

                dropdownAnimation = null;

            }

            if (panel.matches(':popover-open')) {

                panel.hidePopover();

            }

            panel.inert = true;

            if (restoreFocus && button.isConnected) {

                button.focus({
                    preventScroll: true
                });

            }

        }

        /*
        |--------------------------------------------------------------------------
        | MEMBUKA DROPDOWN
        |--------------------------------------------------------------------------
        */

        function openMenu(button, keyboard = false) {

            const panel = document.getElementById(
                button.getAttribute('aria-controls')
            );

            if (!panel) return;

            activeButton = button;

            activePanel = panel;

            panel.inert = false;

            button.setAttribute('aria-expanded', 'true');

            panel.style.removeProperty('max-height');

            panel.showPopover();

            positionPanel();

            if (activePanel !== panel) return;

            animatePanel(panel);

            if (keyboard) {

                panel.querySelector('a')?.focus({
                    preventScroll: true
                });

            }

        }

        /*
        |--------------------------------------------------------------------------
        | EVENT DROPDOWN
        |--------------------------------------------------------------------------
        |
        | Event delegation membuat dropdown tetap
        | bekerja setelah hasil pencarian diperbarui.
        |
        */

        document.addEventListener('click', (event) => {

            if (!(event.target instanceof Element)) return;

            const button = event.target.closest(
                '[data-kelola-toggle]'
            );

            if (button && page.contains(button)) {

                const shouldOpen = activeButton !== button;

                closeMenu();

                if (shouldOpen) {

                    openMenu(
                        button,
                        event.detail === 0
                    );

                }

                return;

            }

            if (!activePanel) return;

            if (activePanel.contains(event.target)) {

                if (event.target.closest('a')) {

                    closeMenu(true);

                }

            } else {

                closeMenu();

            }

        });

        /*
        |--------------------------------------------------------------------------
        | TUTUP DROPDOWN DENGAN ESCAPE
        |--------------------------------------------------------------------------
        */

        document.addEventListener('keydown', (event) => {

            if (event.key === 'Escape' && activeButton) {

                event.preventDefault();

                closeMenu(true);

            }

        });

        /*
        |--------------------------------------------------------------------------
        | TUTUP DROPDOWN JIKA FOKUS BERPINDAH
        |--------------------------------------------------------------------------
        */

        document.addEventListener('focusin', (event) => {

            if (!activeButton || !activePanel) return;

            const group =
                activeButton.closest('[data-kelola]');

            if (
                !group?.contains(event.target) &&
                !activePanel.contains(event.target)
            ) {

                closeMenu();

            }

        });

        /*
        |--------------------------------------------------------------------------
        | TUTUP DROPDOWN KETIKA SCROLL
        |--------------------------------------------------------------------------
        */

        window.addEventListener('scroll', (event) => {

            if (!activePanel) return;

            const scrollInsideDropdown =
                event.target instanceof Node &&
                activePanel.contains(event.target);

            if (!scrollInsideDropdown) {

                closeMenu();

            }

        }, true);

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE WINDOW
        |--------------------------------------------------------------------------
        */

        window.addEventListener('resize', () => {

            positionPanel();

        });

        /*
        |--------------------------------------------------------------------------
        | RESPONSIVE SIDEBAR
        |--------------------------------------------------------------------------
        */

        if (typeof ResizeObserver !== 'undefined') {

            let previousWidth = page.clientWidth;

            const resizeObserver = new ResizeObserver(() => {

                const currentWidth = page.clientWidth;

                if (currentWidth !== previousWidth) {

                    previousWidth = currentWidth;

                    closeMenu();

                }

            });

            resizeObserver.observe(page);

        }

    })();
</script>

@endsection