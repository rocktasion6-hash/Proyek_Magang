@extends('layouts.hrd')

@section('title', 'Peningkatan Skill')
@section('page_title', 'Peningkatan Skill')
@section('page_description', 'Manajemen proses peningkatan skill karyawan.')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA PENGAJUAN
    |--------------------------------------------------------------------------
    */

    $totalPengajuan = $pengajuans->total();
    $firstNum = $pengajuans->firstItem() ?? 0;
    $lastNum = $pengajuans->lastItem() ?? 0;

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

    $dropdownLinkClass = '
        block rounded-md px-3 py-2.5
        text-sm text-[#304c3f]
        transition-colors duration-150
        hover:bg-[#edf3ee]
    ';

    $badgeClass = '
        inline-flex items-center justify-center
        whitespace-nowrap rounded-md border
        px-3 py-1.5 text-xs font-semibold
    ';
@endphp

<div id="psPage"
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
                 stroke-linecap="round" stroke-linejoin="round">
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
         DAFTAR PENGAJUAN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        {{-- HEADER DAN LIVE FILTER --}}

        <div class="flex min-w-0 flex-wrap items-center
                    justify-between gap-3 border-b
                    border-[#e0e5df] px-5 py-4">

            <h2 class="shrink-0 text-base font-bold text-[#304c3f]">
                Daftar Pengajuan
            </h2>

            <form id="formFilterPeningkatan"
                  method="GET"
                  action="{{ route('hrd.peningkatan-skill.index') }}"
                  class="flex min-w-0 flex-1 basis-[500px]
                         flex-wrap items-center justify-end gap-2">

                {{-- PENCARIAN NAMA DAN NIK --}}

                <div class="relative min-w-0 flex-1
                            basis-[180px] max-w-[280px]">

                    <svg aria-hidden="true"
                         class="pointer-events-none absolute
                                left-3 top-1/2 h-4 w-4
                                -translate-y-1/2 text-gray-400"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 4 4"/>
                    </svg>

                    <input
                        type="search"
                        id="searchPeningkatan"
                        name="search"
                        value="{{ request('search') }}"
                        placeholder="Cari nama atau NIK..."
                        aria-label="Cari nama atau NIK karyawan"
                        autocomplete="off"
                        class="{{ $inputClass }} !pl-9"
                    >
                </div>

                {{-- FILTER STATUS --}}

                <select
                    id="filterStatusPeningkatan"
                    name="status"
                    aria-label="Filter status pengajuan"
                    class="{{ $inputClass }}
                           !w-[155px] cursor-pointer max-sm:flex-1"
                >
                    <option value="">Semua Status</option>

                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}"
                            @selected(request('status') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach

                </select>

                {{-- TOMBOL RESET --}}

                <a id="resetFilterPeningkatan"
                   href="{{ route('hrd.peningkatan-skill.index') }}"
                   class="{{ $buttonClass }}
                          {{ $outlineButtonClass }} w-[76px]">
                    Reset
                </a>

                {{-- FALLBACK TANPA JAVASCRIPT --}}

                <noscript>
                    <button type="submit"
                            class="{{ $buttonClass }}
                                   {{ $greenButtonClass }}">
                        Filter
                    </button>
                </noscript>

                {{-- TOTAL PENGAJUAN --}}

                <span id="totalPengajuanPeningkatan"
                      role="status"
                      aria-live="polite"
                      class="inline-flex shrink-0 items-center
                             gap-2 px-2 text-xs text-gray-500">

                    Total Pengajuan

                    <strong class="rounded-md bg-[#e8eee9]
                                   px-3 py-1.5 font-semibold
                                   tabular-nums text-[#304c3f]">
                        {{ $totalPengajuan }}
                    </strong>
                </span>

            </form>

        </div>

        {{-- STATUS LIVE FILTER --}}

        <div id="statusFilterPeningkatan"
             role="status"
             aria-live="polite"
             class="sr-only">
        </div>

        {{-- =========================================
             HASIL FILTER DAN PAGINATION
        ========================================= --}}

        <div id="peningkatanResults"
             aria-busy="false"
             class="min-w-0 transition-opacity duration-150">

            {{-- TABEL PENINGKATAN SKILL --}}

            <div data-peningkatan-table-wrapper
                 class="w-full min-w-0 overflow-x-auto
                        [scrollbar-width:thin]
                        [scrollbar-color:#c4d0c7_#f4f6f3]">

                <table class="w-full min-w-[1000px]
                              table-fixed border-collapse text-sm">

                    <colgroup>
                        <col class="w-[55px]">
                        <col class="w-[19%]">
                        <col>
                        <col class="w-[140px]">
                        <col class="w-[135px]">
                        <col class="w-[125px]">
                        <col class="w-[125px]">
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
                                Karyawan
                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-left">
                                Peningkatan Jabatan
                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">
                                Nilai Assessment
                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">
                                Status
                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">
                                Tanggal
                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">
                                Aksi
                            </th>
                        </tr>

                    </thead>

                    {{-- =========================================
                         DATA PENGAJUAN
                    ========================================= --}}

                    <tbody class="divide-y divide-[#e8ece8]">

                        @forelse ($pengajuans as $pengajuan)

                            @php
                                $status = $pengajuan->status;

                                $warnaStatus = $statusClasses[$status]
                                    ?? 'border-gray-200 bg-gray-100 text-gray-600';

                                $namaStatus = $statusLabels[$status]
                                    ?? (ucfirst($status ?? '') ?: '-');

                                $nilai = $pengajuan->hasilAssessment?->nilai_akhir;

                                $jabatanAsal =
                                    $pengajuan->jabatanAsal?->nama_jabatan ?? '-';

                                $jabatanTujuan =
                                    $pengajuan->jabatanTujuan?->nama_jabatan ?? '-';
                            @endphp

                            <tr class="transition-colors duration-150
                                       hover:bg-[#fafbf9]">

                                {{-- NOMOR --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center tabular-nums">
                                    {{ $pengajuans->firstItem() + $loop->index }}
                                </td>

                                {{-- DATA KARYAWAN --}}

                                <td class="{{ $tableBodyClass }}
                                           [overflow-wrap:anywhere]">

                                    <span class="block font-semibold
                                                 text-[#304c3f]">
                                        {{ $pengajuan->karyawan?->nama ?? '-' }}
                                    </span>

                                    <span class="mt-1 block text-xs
                                                 text-gray-500">
                                        {{ $pengajuan->karyawan?->nik ?? '-' }}
                                    </span>

                                </td>

                                {{-- =========================================
                                     PENINGKATAN JABATAN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }}">

                                    <div class="flex min-w-0
                                                flex-wrap items-center gap-2">

                                        {{-- JABATAN ASAL --}}

                                        <span class="min-w-0 text-gray-600
                                                     [overflow-wrap:anywhere]">

                                            {{ $jabatanAsal }}

                                        </span>

                                        {{-- PANAH PENINGKATAN --}}

                                        <svg aria-hidden="true"
                                             class="h-4 w-4 shrink-0
                                                    text-[#4c7b58]"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.8"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <path d="M4 12h16"/>
                                            <path d="m14 6 6 6-6 6"/>

                                        </svg>

                                        {{-- JABATAN TUJUAN --}}

                                        <span class="min-w-0 font-semibold
                                                     text-[#304c3f]
                                                     [overflow-wrap:anywhere]">

                                            {{ $jabatanTujuan }}

                                        </span>

                                    </div>

                                </td>

                                {{-- NILAI ASSESSMENT --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center font-semibold
                                           tabular-nums text-[#304c3f]">

                                    {{ $nilai !== null
                                        ? number_format($nilai, 2)
                                        : '-' }}

                                </td>

                                {{-- STATUS PENGAJUAN --}}

                                <td class="{{ $tableBodyClass }} text-center">

                                    <span class="{{ $badgeClass }}
                                                 {{ $warnaStatus }}">
                                        {{ $namaStatus }}
                                    </span>

                                </td>

                                {{-- TANGGAL PENGAJUAN --}}

                                <td class="{{ $tableBodyClass }}
                                           whitespace-nowrap
                                           text-center tabular-nums">

                                    {{ $pengajuan->tanggal_pengajuan
                                        ? \Carbon\Carbon::parse(
                                            $pengajuan->tanggal_pengajuan
                                          )->format('d-m-Y')
                                        : '-' }}

                                </td>

                                {{-- =========================================
                                     AKSI PENGAJUAN
                                ========================================= --}}

                                <td class="{{ $tableBodyClass }} text-center">

                                    <div class="inline-flex items-center
                                                justify-center">

                                        {{-- TOMBOL KELOLA --}}

                                        <button
                                            type="button"
                                            data-kelola-peningkatan
                                            popovertarget="aksi-skill-{{ $pengajuan->id }}"
                                            aria-controls="aksi-skill-{{ $pengajuan->id }}"
                                            aria-label="Kelola {{ $pengajuan->karyawan?->nama ?? 'pengajuan' }}"
                                            aria-expanded="false"
                                            class="{{ $buttonClass }}
                                                   {{ $greenButtonClass }}
                                                   group w-[92px]"
                                        >
                                            Kelola

                                            <svg aria-hidden="true"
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

                                        {{-- DROPDOWN KELOLA --}}

                                        <div
                                            popover="auto"
                                            id="aksi-skill-{{ $pengajuan->id }}"
                                            data-menu-peningkatan
                                            class="fixed inset-auto m-0 hidden
                                                   w-[208px]
                                                   max-w-[calc(100vw-16px)]
                                                   overflow-y-auto rounded-xl
                                                   border border-[#dce3dc]
                                                   bg-white p-1.5
                                                   text-left shadow-lg
                                                   [&:popover-open]:block"
                                        >

                                            {{-- BUAT PENGAJUAN --}}

                                            <a href="{{ route('hrd.peningkatan-skill.create') }}"
                                               class="{{ $dropdownLinkClass }}
                                                      bg-[#edf3ee] font-semibold">
                                                Buat Pengajuan
                                            </a>

                                            {{-- DETAIL PENGAJUAN --}}

                                            <a href="{{ route('hrd.peningkatan-skill.show', $pengajuan) }}"
                                               class="{{ $dropdownLinkClass }}">
                                                Detail Pengajuan
                                            </a>

                                        </div>

                                    </div>

                                </td>

                            </tr>

                        @empty

                            {{-- =========================================
                                 DATA PENGAJUAN KOSONG
                            ========================================= --}}

                            <tr>
                                <td colspan="7"
                                    class="px-5 py-12 text-center">

                                    @if (request()->filled('search') ||
                                         request()->filled('status'))

                                        {{-- HASIL FILTER KOSONG --}}

                                        <svg aria-hidden="true"
                                             class="mx-auto mb-3 h-10 w-10
                                                    text-[#9caf9f]"
                                             viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.5"
                                             stroke-linecap="round">

                                            <circle cx="10" cy="10" r="6"/>
                                            <path d="m15 15 5 5"/>

                                        </svg>

                                        <p class="text-sm font-semibold
                                                  text-gray-700">
                                            Pengajuan tidak ditemukan
                                        </p>

                                        <p class="mt-1.5 text-xs text-gray-500">
                                            Tidak ada pengajuan yang sesuai
                                            dengan pencarian atau filter.
                                        </p>

                                        <a href="{{ route('hrd.peningkatan-skill.index') }}"
                                           data-reset-filter-peningkatan
                                           class="mt-4 inline-block text-sm
                                                  font-semibold text-[#4c7b58]
                                                  hover:text-[#2c4a3e]
                                                  hover:underline">

                                            Reset Filter

                                        </a>

                                    @else

                                        {{-- BELUM ADA PENGAJUAN --}}

                                        <svg aria-hidden="true"
                                             class="mx-auto mb-3 h-10 w-10
                                                    text-[#9caf9f]"
                                             viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.5"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <path d="M3 17l6-6 4 4 8-8"/>
                                            <path d="M15 7h6v6"/>

                                        </svg>

                                        <p class="text-sm font-semibold
                                                  text-gray-700">
                                            Belum ada pengajuan
                                        </p>

                                        <p class="mt-1.5 text-xs text-gray-500">
                                            Belum ada pengajuan peningkatan
                                            skill yang terdaftar.
                                        </p>

                                        <a href="{{ route('hrd.peningkatan-skill.create') }}"
                                           class="{{ $buttonClass }}
                                                  {{ $greenButtonClass }} mt-4">

                                            Buat Pengajuan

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

            @if ($totalPengajuan > 0)

                <div class="min-w-0 border-t
                            border-[#e0e5df] px-5 py-4">

                    @if ($pengajuans->hasPages())

                        <div data-peningkatan-pagination
                             class="w-full">

                            {{ $pengajuans->withQueryString()->links() }}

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

                            dari

                            <strong class="font-semibold
                                           tabular-nums text-[#304c3f]">
                                {{ $totalPengajuan }}
                            </strong>

                            data pengajuan

                        </p>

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

        const page = document.getElementById('psPage');

        if (!page) return;

        const form = page.querySelector('#formFilterPeningkatan');
        const searchInput = page.querySelector('#searchPeningkatan');
        const statusInput = page.querySelector('#filterStatusPeningkatan');
        const resetButton = page.querySelector('#resetFilterPeningkatan');
        const results = page.querySelector('#peningkatanResults');
        const totalData = page.querySelector('#totalPengajuanPeningkatan');
        const statusMessage = page.querySelector('#statusFilterPeningkatan');

        if (
            !form ||
            !searchInput ||
            !statusInput ||
            !resetButton ||
            !results ||
            !totalData ||
            !statusMessage
        ) return;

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

            button.setAttribute('aria-expanded', 'false');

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
            const status = statusInput.value;

            if (search !== '') {
                url.searchParams.set('search', search);
            } else {
                url.searchParams.delete('search');
            }

            if (status !== '') {
                url.searchParams.set('status', status);
            } else {
                url.searchParams.delete('status');
            }

            // Pencarian dimulai dari halaman pertama.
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

        const loadPengajuan = async (url) => {

            cancelPendingRequest();
            closeMenu();

            const currentVersion = requestVersion;
            const controller = new AbortController();

            requestController = controller;

            setLoading(true);

            statusMessage.className = 'sr-only';

            statusMessage.textContent =
                'Memuat data pengajuan.';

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
                        'Gagal memuat data pengajuan.'
                    );
                }

                const html = await response.text();

                const documentBaru = new DOMParser()
                    .parseFromString(html, 'text/html');

                const hasilBaru = documentBaru
                    .getElementById('peningkatanResults');

                const totalBaru = documentBaru
                    .getElementById('totalPengajuanPeningkatan');

                if (!hasilBaru || !totalBaru) {
                    throw new Error(
                        'Data pengajuan tidak ditemukan pada respons.'
                    );
                }

                /*
                 * Mencegah respons lama menimpa
                 * hasil pencarian terbaru.
                 */

                if (
                    currentVersion !== requestVersion ||
                    controller.signal.aborted
                ) return;

                /*
                 * Pertahankan posisi scroll horizontal.
                 */

                const wrapperLama = results.querySelector(
                    '[data-peningkatan-table-wrapper]'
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
                    '[data-peningkatan-table-wrapper]'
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
                    'Data pengajuan berhasil diperbarui.';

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
                    'Gagal memperbarui data pengajuan. ' +
                    'Tabel masih menampilkan hasil sebelumnya. ' +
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
                loadPengajuan(buildFilterUrl());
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
        | FILTER STATUS OTOMATIS
        |--------------------------------------------------------------------------
        */

        statusInput.addEventListener('change', () => {

            loadPengajuan(buildFilterUrl());

        });

        /*
        |--------------------------------------------------------------------------
        | CEGAH SUBMIT FORM RELOAD
        |--------------------------------------------------------------------------
        */

        form.addEventListener('submit', (event) => {

            event.preventDefault();

            loadPengajuan(buildFilterUrl());

        });

        /*
        |--------------------------------------------------------------------------
        | RESET SELURUH FILTER
        |--------------------------------------------------------------------------
        */

        const resetFilter = () => {

            searchInput.value = '';
            statusInput.value = '';

            loadPengajuan(buildFilterUrl());

            searchInput.focus();

        };

        resetButton.addEventListener('click', (event) => {

            event.preventDefault();

            resetFilter();

        });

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
            ) return;

            const rect = button.getBoundingClientRect();

            const viewportWidth =
                document.documentElement.clientWidth;

            const viewportHeight =
                window.innerHeight;

            const gap = 6;
            const safeSpace = 8;

            const availableBelow =
                viewportHeight -
                rect.bottom -
                gap -
                safeSpace;

            const availableAbove =
                rect.top -
                gap -
                safeSpace;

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
                    viewportWidth - menuWidth - safeSpace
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
        | Native popover digunakan agar menu tidak
        | menggeser baris tabel ketika dibuka.
        |
        */

        page.addEventListener('beforetoggle', (event) => {

            const menu = event.target;

            if (
                !(menu instanceof HTMLElement) ||
                !menu.matches('[data-menu-peningkatan]')
            ) return;

            const button = menu.previousElementSibling;

            if (
                !button ||
                !button.matches('[data-kelola-peningkatan]')
            ) return;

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
                        activeMenu?.menu !== menu ||
                        !menu.matches(':popover-open')
                    ) return;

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

        }, true);

        /*
        |--------------------------------------------------------------------------
        | EVENT DELEGATION RESET DAN PAGINATION
        |--------------------------------------------------------------------------
        */

        page.addEventListener('click', (event) => {

            if (!(event.target instanceof Element)) return;

            /*
             * Reset ketika hasil filter kosong.
             */

            const resetEmpty = event.target.closest(
                '[data-reset-filter-peningkatan]'
            );

            if (resetEmpty) {

                event.preventDefault();

                resetFilter();

                return;

            }

            /*
             * Pagination tanpa reload halaman.
             */

            const paginationLink = event.target.closest(
                '[data-peningkatan-pagination] a[href]'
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
            const status = statusInput.value;

            const searchPagination =
                url.searchParams.get('search') || '';

            const statusPagination =
                url.searchParams.get('status') || '';

            const filterSama =
                search === searchPagination &&
                status === statusPagination;

            loadPengajuan(
                filterSama
                    ? url
                    : buildFilterUrl()
            );

        });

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

        window.addEventListener('scroll', (event) => {

            if (
                activeMenu &&
                event.target instanceof Node &&
                activeMenu.menu.contains(event.target)
            ) return;

            closeMenu();

        }, true);

        /*
        |--------------------------------------------------------------------------
        | BERSIHKAN REQUEST SAAT MENINGGALKAN HALAMAN
        |--------------------------------------------------------------------------
        */

        window.addEventListener('pagehide', () => {

            cancelPendingRequest();

            closeMenu();

            setLoading(false);

        });

    })();
</script>

@endsection