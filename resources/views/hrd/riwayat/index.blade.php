@extends('layouts.hrd')

@section('title', 'Riwayat Karyawan')
@section('page_title', 'Riwayat Karyawan')
@section('page_description', 'Melihat riwayat perubahan jabatan dan perkembangan skill karyawan.')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA KARYAWAN
    |--------------------------------------------------------------------------
    */

    $memilikiTotal = method_exists($karyawans, 'total');

    $totalKaryawan = $memilikiTotal
        ? $karyawans->total()
        : $karyawans->count();

    $firstNum = $karyawans->firstItem() ?? 0;
    $lastNum = $karyawans->lastItem() ?? 0;

    $statusLabels = [
        'aktif' => 'Aktif',
        'nonaktif' => 'Nonaktif',
    ];

    $statusClasses = [
        'aktif' => 'border-[#d3e3d6] bg-[#edf3ee] text-[#4c7b58]',
        'nonaktif' => 'border-gray-200 bg-gray-100 text-gray-600',
    ];

    /*
    |--------------------------------------------------------------------------
    | CLASS TAILWIND
    |--------------------------------------------------------------------------
    */

    $sectionClass = '
        box-border w-full min-w-0 max-w-full
        rounded-xl border border-[#e0e5df] bg-white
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
    ';

    $outlineButtonClass = '
        border-[#dce3dc] bg-white text-[#304c3f]
        hover:border-[#4c7b58] hover:bg-[#f4f6f3]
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
        px-4 py-3.5 text-xs font-bold
        text-[#304c3f] align-middle whitespace-nowrap
    ';

    $tableBodyClass = '
        px-4 py-4 text-sm leading-relaxed
        align-middle text-gray-700
    ';

    $badgeClass = '
        inline-flex items-center justify-center
        whitespace-nowrap rounded-md border
        px-3 py-1.5 text-xs font-semibold
    ';
@endphp

<div id="riwayatPage"
     class="box-border w-full min-w-0 max-w-full space-y-5">

    {{-- DAFTAR RIWAYAT KARYAWAN --}}

    <section class="{{ $sectionClass }}">

        {{-- HEADER DAN LIVE SEARCH --}}

        <div class="flex min-w-0 flex-wrap items-center
                    justify-between gap-3 border-b
                    border-[#e0e5df] px-5 py-4">

            <h2 class="shrink-0 text-base font-bold text-[#304c3f]">
                Daftar Riwayat Karyawan
            </h2>

            <form id="formFilterRiwayat"
                  method="GET"
                  action="{{ route('hrd.riwayat.index') }}"
                  class="flex min-w-0 flex-1 basis-[430px]
                         flex-wrap items-center justify-end gap-2">

                {{-- PENCARIAN NAMA DAN NIK --}}

                <div class="relative min-w-0 flex-1
                            basis-[180px] max-w-[280px]">

                    <svg aria-hidden="true"
                         class="pointer-events-none absolute
                                left-3 top-1/2 h-4 w-4
                                -translate-y-1/2 text-gray-400"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 4 4"/>
                    </svg>

                    <input type="search"
                           id="searchRiwayat"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama atau NIK..."
                           aria-label="Cari nama atau NIK karyawan"
                           autocomplete="off"
                           class="{{ $inputClass }} !pl-9">
                </div>

                {{-- TOMBOL RESET --}}

                <a id="resetFilterRiwayat"
                   href="{{ route('hrd.riwayat.index') }}"
                   class="{{ $buttonClass }}
                          {{ $outlineButtonClass }} w-[76px]">
                    Reset
                </a>

                {{-- FALLBACK TANPA JAVASCRIPT --}}

                <noscript>
                    <button type="submit"
                            class="{{ $buttonClass }}
                                   {{ $greenButtonClass }}">
                        Cari
                    </button>
                </noscript>

                {{-- TOTAL KARYAWAN --}}

                <span id="totalKaryawanRiwayat"
                      role="status"
                      aria-live="polite"
                      class="inline-flex shrink-0 items-center
                             gap-2 px-2 text-xs text-gray-500">

                    {{ $memilikiTotal ? 'Total Karyawan' : 'Jumlah di Halaman' }}

                    <strong class="rounded-md bg-[#e8eee9]
                                   px-3 py-1.5 font-semibold
                                   tabular-nums text-[#304c3f]">
                        {{ $totalKaryawan }}
                    </strong>
                </span>

            </form>

        </div>

        {{-- STATUS LIVE SEARCH --}}

        <div id="statusFilterRiwayat"
             role="status"
             aria-live="polite"
             class="sr-only">
        </div>

        {{-- HASIL PENCARIAN --}}

        <div id="riwayatResults"
             aria-busy="false"
             class="min-w-0 transition-opacity duration-150">

            {{-- TABEL RIWAYAT KARYAWAN --}}

            <div data-riwayat-table-wrapper
                 class="w-full min-w-0 overflow-x-auto
                        [scrollbar-width:thin]
                        [scrollbar-color:#c4d0c7_#f4f6f3]">

                <table class="w-full min-w-[950px]
                              table-fixed border-collapse text-sm">

                    <colgroup>
                        <col class="w-[55px]">
                        <col class="w-[115px]">
                        <col>
                        <col class="w-[17%]">
                        <col class="w-[23%]">
                        <col class="w-[115px]">
                        <col class="w-[155px]">
                    </colgroup>

                    {{-- HEADER TABEL --}}

                    <thead class="border-b border-[#e0e5df]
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
                                Departemen
                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-left">
                                Jabatan Saat Ini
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

                    {{-- DATA KARYAWAN --}}

                    <tbody class="divide-y divide-[#e8ece8]">

                        @forelse ($karyawans as $karyawan)

                            @php
                                $status = strtolower(
                                    trim($karyawan->status ?? '')
                                );

                                $namaStatus = $statusLabels[$status]
                                    ?? (ucfirst($status) ?: '-');

                                $warnaStatus = $statusClasses[$status]
                                    ?? 'border-gray-200 bg-gray-100 text-gray-600';
                            @endphp

                            <tr class="transition-colors duration-150
                                       hover:bg-[#fafbf9]">

                                {{-- NOMOR --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center tabular-nums">
                                    {{ $firstNum + $loop->index }}
                                </td>

                                {{-- NIK --}}

                                <td class="{{ $tableBodyClass }}
                                           tabular-nums
                                           [overflow-wrap:anywhere]">
                                    {{ $karyawan->nik ?? '-' }}
                                </td>

                                {{-- NAMA KARYAWAN --}}

                                <td class="{{ $tableBodyClass }}
                                           [overflow-wrap:anywhere]">

                                    <span class="font-semibold text-[#304c3f]">
                                        {{ $karyawan->nama ?? '-' }}
                                    </span>

                                </td>

                                {{-- DEPARTEMEN --}}

                                <td class="{{ $tableBodyClass }}
                                           [overflow-wrap:anywhere]">
                                    {{ $karyawan->departemen?->nama_departemen ?? '-' }}
                                </td>

                                {{-- JABATAN SAAT INI --}}

                                <td class="{{ $tableBodyClass }}
                                           [overflow-wrap:anywhere]">
                                    {{ $karyawan->jabatan?->nama_jabatan ?? '-' }}
                                </td>

                                {{-- STATUS KARYAWAN --}}

                                <td class="{{ $tableBodyClass }} text-center">

                                    <span class="{{ $badgeClass }}
                                                 {{ $warnaStatus }}">
                                        {{ $namaStatus }}
                                    </span>

                                </td>

                                {{-- LIHAT RIWAYAT --}}

                                <td class="{{ $tableBodyClass }} text-center">

                                    <a href="{{ route('hrd.riwayat.show', $karyawan) }}"
                                       class="{{ $buttonClass }}
                                              {{ $greenButtonClass }}
                                              w-[125px] !px-3">

                                        Lihat Riwayat

                                    </a>

                                </td>

                            </tr>

                        @empty

                            {{-- DATA KOSONG --}}

                            <tr>
                                <td colspan="7"
                                    class="px-5 py-12 text-center">

                                    @if (request()->filled('search'))

                                        <svg aria-hidden="true"
                                             class="mx-auto mb-3 h-10 w-10
                                                    text-[#9caf9f]"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.5"
                                             stroke-linecap="round">
                                            <circle cx="10" cy="10" r="6"/>
                                            <path d="m15 15 5 5"/>
                                        </svg>

                                        <p class="text-sm font-semibold text-gray-700">
                                            Karyawan tidak ditemukan
                                        </p>

                                        <p class="mt-1.5 text-xs text-gray-500">
                                            Coba gunakan nama atau NIK yang berbeda.
                                        </p>

                                        <a href="{{ route('hrd.riwayat.index') }}"
                                           data-reset-filter-riwayat
                                           class="mt-4 inline-block text-sm
                                                  font-semibold text-[#4c7b58]
                                                  hover:text-[#2c4a3e]
                                                  hover:underline">
                                            Reset Pencarian
                                        </a>

                                    @else

                                        <svg aria-hidden="true"
                                             class="mx-auto mb-3 h-10 w-10
                                                    text-[#9caf9f]"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.5"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">
                                            <circle cx="12" cy="8" r="4"/>
                                            <path d="M4 21v-2a8 8 0 0 1 16 0v2"/>
                                        </svg>

                                        <p class="text-sm font-semibold text-gray-700">
                                            Belum ada data karyawan
                                        </p>

                                        <p class="mt-1.5 text-xs text-gray-500">
                                            Belum ada data karyawan yang dapat ditampilkan.
                                        </p>

                                    @endif

                                </td>
                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- INFORMASI DATA DAN PAGINATION --}}

            @if ($totalKaryawan > 0 || $karyawans->hasPages())

                <div class="min-w-0 border-t
                            border-[#e0e5df] px-5 py-4">

                    @if ($karyawans->hasPages())

                        <div data-riwayat-pagination class="w-full">

                            {{ $karyawans->withQueryString()->links() }}

                        </div>

                    @else

                        <p class="text-xs leading-relaxed text-gray-500">

                            Menampilkan

                            <strong class="font-semibold
                                           tabular-nums text-[#304c3f]">
                                {{ $firstNum }}
                            </strong>

                            –

                            <strong class="font-semibold
                                           tabular-nums text-[#304c3f]">
                                {{ $lastNum }}
                            </strong>

                            @if ($memilikiTotal)

                                dari

                                <strong class="font-semibold
                                               tabular-nums text-[#304c3f]">
                                    {{ $totalKaryawan }}
                                </strong>

                            @endif

                            data karyawan

                        </p>

                    @endif

                </div>

            @endif

        </div>

    </section>

</div>

{{-- JAVASCRIPT LIVE SEARCH DAN PAGINATION --}}

<script>
    (() => {

        const page = document.getElementById('riwayatPage');

        if (!page) return;

        const form = page.querySelector('#formFilterRiwayat');
        const searchInput = page.querySelector('#searchRiwayat');
        const resetButton = page.querySelector('#resetFilterRiwayat');
        const results = page.querySelector('#riwayatResults');
        const totalData = page.querySelector('#totalKaryawanRiwayat');
        const statusMessage = page.querySelector('#statusFilterRiwayat');

        if (
            !form ||
            !searchInput ||
            !resetButton ||
            !results ||
            !totalData ||
            !statusMessage
        ) return;

        let debounceTimer = null;
        let requestController = null;
        let requestVersion = 0;

        const baseUrl = form.action;

        /*
        |--------------------------------------------------------------------------
        | MEMBUAT URL PENCARIAN
        |--------------------------------------------------------------------------
        */

        const buildFilterUrl = () => {

            const url = new URL(baseUrl, window.location.origin);

            const search = searchInput.value.trim();

            if (search !== '') {
                url.searchParams.set('search', search);
            } else {
                url.searchParams.delete('search');
            }

            // Pencarian baru selalu dimulai dari halaman pertama.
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

            debounceTimer = null;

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

            results.classList.toggle('opacity-60', loading);

            results.toggleAttribute('inert', loading);
        };

        /*
        |--------------------------------------------------------------------------
        | MEMUAT DATA TANPA RELOAD HALAMAN
        |--------------------------------------------------------------------------
        */

        const loadRiwayat = async (url) => {

            cancelPendingRequest();

            const currentVersion = requestVersion;
            const controller = new AbortController();

            requestController = controller;

            setLoading(true);

            statusMessage.className = 'sr-only';
            statusMessage.textContent = 'Memuat data karyawan.';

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
                    throw new Error('Gagal memuat data karyawan.');
                }

                const html = await response.text();

                const documentBaru = new DOMParser()
                    .parseFromString(html, 'text/html');

                const hasilBaru = documentBaru
                    .getElementById('riwayatResults');

                const totalBaru = documentBaru
                    .getElementById('totalKaryawanRiwayat');

                if (!hasilBaru || !totalBaru) {
                    throw new Error(
                        'Data riwayat tidak ditemukan pada respons.'
                    );
                }

                // Mencegah respons lama menimpa hasil terbaru.
                if (
                    currentVersion !== requestVersion ||
                    controller.signal.aborted
                ) return;

                // Pertahankan posisi scroll horizontal tabel.
                const wrapperLama = results.querySelector(
                    '[data-riwayat-table-wrapper]'
                );

                const scrollLeft = wrapperLama
                    ? wrapperLama.scrollLeft
                    : 0;

                // Perbarui tabel, total dan pagination.
                results.innerHTML = hasilBaru.innerHTML;

                totalData.innerHTML = totalBaru.innerHTML;

                const wrapperBaru = results.querySelector(
                    '[data-riwayat-table-wrapper]'
                );

                if (wrapperBaru) {
                    wrapperBaru.scrollLeft = scrollLeft;
                }

                // Perbarui URL tanpa reload.
                window.history.replaceState(
                    window.history.state,
                    '',
                    url.toString()
                );

                statusMessage.className = 'sr-only';

                statusMessage.textContent =
                    'Data riwayat berhasil diperbarui.';

            } catch (error) {

                if (
                    error.name === 'AbortError' ||
                    currentVersion !== requestVersion
                ) return;

                console.error(error);

                statusMessage.className =
                    'mx-5 my-3 rounded-lg border ' +
                    'border-red-200 bg-red-50 ' +
                    'px-4 py-3 text-sm text-red-700';

                statusMessage.textContent =
                    'Gagal memperbarui data riwayat. ' +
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

            setLoading(true);

            debounceTimer = setTimeout(() => {

                loadRiwayat(buildFilterUrl());

            }, 250);
        };

        searchInput.addEventListener('input', (event) => {

            if (!event.isComposing) {
                scheduleSearch();
            }
        });

        searchInput.addEventListener(
            'compositionend',
            scheduleSearch
        );

        /*
        |--------------------------------------------------------------------------
        | MENCEGAH RELOAD KETIKA MENEKAN ENTER
        |--------------------------------------------------------------------------
        */

        form.addEventListener('submit', (event) => {

            event.preventDefault();

            loadRiwayat(buildFilterUrl());
        });

        /*
        |--------------------------------------------------------------------------
        | RESET PENCARIAN
        |--------------------------------------------------------------------------
        */

        const resetFilter = () => {

            searchInput.value = '';

            loadRiwayat(buildFilterUrl());

            searchInput.focus();
        };

        resetButton.addEventListener('click', (event) => {

            event.preventDefault();

            resetFilter();
        });

        /*
        |--------------------------------------------------------------------------
        | PAGINATION TANPA RELOAD
        |--------------------------------------------------------------------------
        */

        page.addEventListener('click', (event) => {

            if (!(event.target instanceof Element)) return;

            const resetEmpty = event.target.closest(
                '[data-reset-filter-riwayat]'
            );

            if (resetEmpty) {

                event.preventDefault();

                resetFilter();

                return;
            }

            const paginationLink = event.target.closest(
                '[data-riwayat-pagination] a[href]'
            );

            if (!paginationLink) return;

            if (
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey
            ) return;

            const url = new URL(
                paginationLink.href,
                window.location.origin
            );

            if (url.origin !== window.location.origin) return;

            event.preventDefault();

            const search = searchInput.value.trim();

            const searchPagination =
                url.searchParams.get('search') || '';

            loadRiwayat(
                search === searchPagination
                    ? url
                    : buildFilterUrl()
            );

        });

        /*
        |--------------------------------------------------------------------------
        | BERSIHKAN REQUEST SAAT MENINGGALKAN HALAMAN
        |--------------------------------------------------------------------------
        */

        window.addEventListener('pagehide', () => {

            cancelPendingRequest();

            setLoading(false);
        });

    })();
</script>

@endsection