@extends('layouts.hrd')

@section('title', 'Hasil Penilaian')
@section('page_title', 'Hasil Penilaian')
@section('page_description', 'Pantau hasil ujian, nilai, dan status kelulusan karyawan.')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | REKAP HASIL PENILAIAN
    |--------------------------------------------------------------------------
    */

    $dataHalaman = $hasilAssessments->getCollection();

    $totalHasil = $dataHalaman->count();

    $totalLulus = $dataHalaman
        ->where('status', 'lulus')
        ->count();

    $totalTidakLulus = $dataHalaman
        ->where('status', 'tidak_lulus')
        ->count();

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
        items-center rounded-lg
        bg-[#f4f6f3]
        py-3 pl-5 pr-4
    ';

    $sectionLineClass = '
        absolute bottom-2 top-2 left-0
        w-[5px] rounded-full bg-[#4c7b58]
    ';

    $inputClass = '
        box-border block h-10 w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3
        text-sm text-gray-800
        outline-none
        placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $buttonClass = '
        inline-flex h-10 shrink-0
        cursor-pointer items-center justify-center
        whitespace-nowrap rounded-lg
        border px-4 text-sm font-semibold
        transition-colors duration-200
        focus-visible:outline
        focus-visible:outline-2
        focus-visible:outline-offset-2
    ';

    $headerCellClass = '
        box-border h-[52px] px-3 py-3
        align-middle whitespace-nowrap
        font-bold leading-relaxed
    ';

    $bodyCellClass = '
        box-border px-3 py-4
        align-middle leading-relaxed
    ';

    $textWrapClass = '
        min-w-0 whitespace-normal
        [overflow-wrap:anywhere]
        [word-break:normal]
    ';

@endphp

<div id="hasilAssessmentPage"
     class="box-border w-full min-w-0 max-w-full space-y-5">

    {{-- =========================================
         REKAP HASIL PENILAIAN
    ========================================= --}}

    <section class="{{ $sectionClass }} p-4 sm:p-5">

        {{-- JUDUL BAGIAN --}}

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold text-[#304c3f]">

                Rekap Hasil Penilaian

            </h2>

        </div>

        {{-- =========================================
             CARD REKAP

             Diperbarui secara otomatis melalui AJAX.
        ========================================= --}}

        <div
            id="rekapHasilAssessment"

            class="mt-5 grid min-w-0
                   grid-cols-[repeat(auto-fit,minmax(min(100%,200px),1fr))]
                   gap-4">

            {{-- TOTAL HASIL --}}

            <div class="min-w-0 rounded-lg border
                        border-[#e0e5df]
                        bg-[#fafbf9] p-5">

                <p class="text-xs font-semibold
                          uppercase tracking-wide
                          text-gray-500">

                    Total Hasil Ditampilkan

                </p>

                <p class="mt-3 text-3xl font-bold
                          tabular-nums text-[#304c3f]">

                    {{ $totalHasil }}

                </p>

                <p class="mt-1.5 text-xs text-gray-500">

                    Hasil pada halaman ini

                </p>

            </div>

            {{-- TOTAL LULUS --}}

            <div class="min-w-0 rounded-lg border
                        border-[#e0e5df]
                        bg-[#fafbf9] p-5">

                <p class="text-xs font-semibold
                          uppercase tracking-wide
                          text-gray-500">

                    Lulus

                </p>

                <p class="mt-3 text-3xl font-bold
                          tabular-nums text-[#4c7b58]">

                    {{ $totalLulus }}

                </p>

                <p class="mt-1.5 text-xs text-gray-500">

                    Hasil pada halaman ini

                </p>

            </div>

            {{-- TOTAL TIDAK LULUS --}}

            <div class="min-w-0 rounded-lg border
                        border-[#e0e5df]
                        bg-[#fafbf9] p-5">

                <p class="text-xs font-semibold
                          uppercase tracking-wide
                          text-gray-500">

                    Tidak Lulus

                </p>

                <p class="mt-3 text-3xl font-bold
                          tabular-nums text-red-600">

                    {{ $totalTidakLulus }}

                </p>

                <p class="mt-1.5 text-xs text-gray-500">

                    Hasil pada halaman ini

                </p>

            </div>

        </div>

    </section>

    {{-- =========================================
         DAFTAR HASIL PENILAIAN
    ========================================= --}}

    <section class="{{ $sectionClass }} overflow-hidden">

        {{-- =========================================
             HEADER DAN LIVE FILTER
        ========================================= --}}

        <div class="border-b border-[#e0e5df] px-5 py-4">

            <div class="flex min-w-0 flex-wrap
                        items-center justify-between
                        gap-x-5 gap-y-4">

                {{-- JUDUL DAFTAR HASIL --}}

                <div class="min-w-0 flex-1 basis-[200px]">

                    <h2 class="text-base font-bold text-[#304c3f]">

                        Daftar Hasil Penilaian

                    </h2>

                    <p class="mt-1 text-xs
                              leading-relaxed text-gray-500">

                        Data hasil assessment karyawan.

                    </p>

                </div>

                {{-- =========================================
                     FORM LIVE FILTER
                ========================================= --}}

                <form
                    id="formFilterHasilAssessment"
                    method="GET"
                    action="{{ route('hrd.hasil-assessment.index') }}"

                    class="flex min-w-0 flex-1
                           basis-[390px] flex-wrap
                           items-center justify-end gap-2">

                    {{-- =========================================
                         PENCARIAN NAMA / NIK
                    ========================================= --}}

                    <div class="relative min-w-0 flex-1
                                basis-[180px] max-w-[280px]">

                        <svg
                            aria-hidden="true"

                            class="pointer-events-none absolute
                                   left-3 top-1/2 h-4 w-4
                                   -translate-y-1/2
                                   text-gray-400"

                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8">

                            <circle cx="11" cy="11" r="7"/>

                            <path
                                d="m16 16 4 4"
                                stroke-linecap="round"/>

                        </svg>

                        <input
                            type="search"
                            id="search"
                            name="search"

                            value="{{ request('search') }}"

                            autocomplete="off"

                            aria-label="Cari nama atau NIK karyawan"

                            placeholder="Cari nama atau NIK..."

                            class="{{ $inputClass }} !pl-9">

                    </div>

                    {{-- =========================================
                         FILTER STATUS KELULUSAN
                    ========================================= --}}

                    <div class="min-w-0 w-[155px] shrink-0">

                        <select
                            id="status"
                            name="status"

                            aria-label="Status kelulusan"

                            class="{{ $inputClass }}
                                   cursor-pointer">

                            <option value="">

                                Semua Status

                            </option>

                            <option
                                value="lulus"

                                @selected(request('status') === 'lulus')>

                                Lulus

                            </option>

                            <option
                                value="tidak_lulus"

                                @selected(request('status') === 'tidak_lulus')>

                                Tidak Lulus

                            </option>

                        </select>

                    </div>

                    {{-- =========================================
                         TOMBOL RESET
                    ========================================= --}}

                    <a
                        href="{{ route('hrd.hasil-assessment.index') }}"

                        id="resetFilterHasilAssessment"

                        class="{{ $buttonClass }}
                               w-[76px]
                               border-[#c9d4df]
                               bg-white
                               text-[#304c3f]

                               hover:border-[#4c7b58]
                               hover:bg-[#f4f6f3]

                               focus-visible:outline-[#4c7b58]">

                        Reset

                    </a>

                </form>

                {{-- =========================================
                     TOTAL DATA
                ========================================= --}}

                <span
                    id="totalDataHasilAssessment"

                    class="inline-flex min-h-[28px]
                           shrink-0 items-center
                           justify-center
                           whitespace-nowrap
                           rounded-md bg-[#e8eee9]
                           px-3 py-1.5 text-xs
                           font-bold tabular-nums
                           text-[#304c3f]">

                    {{ $hasilAssessments->total() }} Data

                </span>

            </div>

            {{-- STATUS PROSES PENCARIAN --}}

            <p
                id="filterStatusHasilAssessment"
                role="status"
                aria-live="polite"

                class="sr-only text-xs text-gray-500">

            </p>

        </div>

        {{-- =========================================
             HASIL PENCARIAN

             Tabel dan pagination diperbarui
             tanpa reload halaman.
        ========================================= --}}

        <div
            id="hasilAssessmentResults"
            aria-busy="false"

            class="w-full min-w-0
                   transition-opacity duration-150
                   aria-busy:opacity-60">

            {{-- WRAPPER TABEL --}}

            <div
                data-hasil-table-wrapper

                class="block w-full min-w-0 max-w-full
                       overflow-x-auto overscroll-x-contain

                       [scrollbar-width:thin]
                       [scrollbar-color:#c4d0c7_#f4f6f3]

                       [&::-webkit-scrollbar]:h-[7px]
                       [&::-webkit-scrollbar-track]:bg-[#f4f6f3]
                       [&::-webkit-scrollbar-thumb]:rounded-[10px]
                       [&::-webkit-scrollbar-thumb]:bg-[#c4d0c7]
                       [&::-webkit-scrollbar-thumb:hover]:bg-[#9caf9f]">

                <table class="w-full min-w-[1100px]
                              table-fixed border-collapse
                              border-spacing-0 text-sm">

                    {{-- =========================================
                         LEBAR KOLOM TABEL
                    ========================================= --}}

                    <colgroup>

                        <col class="w-[48px]">

                        <col class="w-[16%]">

                        <col class="w-auto">

                        <col class="w-[14%]">

                        <col class="w-[75px]">

                        <col class="w-[80px]">

                        <col class="w-[115px]">

                        <col class="w-[150px]">

                        <col class="w-[110px]">

                    </colgroup>

                    {{-- =========================================
                         HEADER TABEL
                    ========================================= --}}

                    <thead class="bg-[#f4f6f3]
                                  text-xs uppercase
                                  tracking-wide
                                  text-[#304c3f]">

                        <tr>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-center">

                                No

                            </th>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-left">

                                Karyawan

                            </th>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-left">

                                Assessment

                            </th>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-left">

                                Jabatan

                            </th>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-center">

                                Nilai

                            </th>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-center">

                                Standar

                            </th>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-center">

                                Status

                            </th>

                            <th scope="col"
                                class="{{ $headerCellClass }} text-left">

                                Tanggal Ujian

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

                        @forelse ($hasilAssessments as $index => $hasil)

                            @php
                                $peserta = $hasil->assessmentPeserta;

                                $karyawan = $peserta?->karyawan;

                                $assessment = $peserta?->assessment;

                                $isLulus = $hasil->status === 'lulus';
                            @endphp

                            <tr class="h-[78px]
                                       transition-colors
                                       duration-150
                                       hover:bg-[#fafbf9]">

                                {{-- NOMOR --}}

                                <td class="{{ $bodyCellClass }}
                                           whitespace-nowrap
                                           text-center
                                           tabular-nums
                                           text-gray-600">

                                    {{ $hasilAssessments->firstItem() + $index }}

                                </td>

                                {{-- =========================================
                                     INFORMASI KARYAWAN
                                ========================================= --}}

                                <td class="{{ $bodyCellClass }} text-left">

                                    <div class="flex min-w-0
                                                flex-col gap-1">

                                        <p class="{{ $textWrapClass }}
                                                  font-semibold
                                                  text-gray-800">

                                            {{ $karyawan?->nama ?? '-' }}

                                        </p>

                                        <p class="{{ $textWrapClass }}
                                                  text-xs
                                                  text-gray-500">

                                            NIK: {{ $karyawan?->nik ?? '-' }}

                                        </p>

                                    </div>

                                </td>

                                {{-- =========================================
                                     NAMA ASSESSMENT
                                ========================================= --}}

                                <td class="{{ $bodyCellClass }} text-left">

                                    <p class="{{ $textWrapClass }}
                                              font-semibold
                                              text-gray-800">

                                        {{ $assessment?->nama_assessment ?? '-' }}

                                    </p>

                                </td>

                                {{-- =========================================
                                     JABATAN
                                ========================================= --}}

                                <td class="{{ $bodyCellClass }}
                                           text-left text-gray-700">

                                    <div class="{{ $textWrapClass }}">

                                        {{ $assessment?->jabatan?->nama_jabatan ?? '-' }}

                                    </div>

                                </td>

                                {{-- =========================================
                                     NILAI AKHIR
                                ========================================= --}}

                                <td class="{{ $bodyCellClass }}
                                           whitespace-nowrap
                                           text-center tabular-nums">

                                    <span class="font-bold
                                        {{ $isLulus
                                            ? 'text-[#4c7b58]'
                                            : 'text-red-600' }}">

                                        {{ number_format($hasil->nilai_akhir, 2) }}

                                    </span>

                                </td>

                                {{-- =========================================
                                     STANDAR NILAI
                                ========================================= --}}

                                <td class="{{ $bodyCellClass }}
                                           whitespace-nowrap
                                           text-center
                                           tabular-nums
                                           text-gray-700">

                                    {{ number_format($hasil->standar_nilai, 2) }}

                                </td>

                                {{-- =========================================
                                     STATUS KELULUSAN
                                ========================================= --}}

                                <td class="{{ $bodyCellClass }} text-center">

                                    @if ($isLulus)

                                        <span class="inline-flex h-7
                                                     min-w-[90px]
                                                     items-center
                                                     justify-center
                                                     whitespace-nowrap
                                                     rounded-md
                                                     bg-[#4c7b58]
                                                     px-2.5 text-xs
                                                     font-semibold
                                                     text-white">

                                            Lulus

                                        </span>

                                    @else

                                        <span class="inline-flex h-7
                                                     min-w-[90px]
                                                     items-center
                                                     justify-center
                                                     whitespace-nowrap
                                                     rounded-md
                                                     border border-red-200
                                                     bg-red-50
                                                     px-2.5 text-xs
                                                     font-semibold
                                                     text-red-700">

                                            Tidak Lulus

                                        </span>

                                    @endif

                                </td>

                                {{-- =========================================
                                     TANGGAL UJIAN
                                ========================================= --}}

                                <td class="{{ $bodyCellClass }}
                                           whitespace-nowrap
                                           text-left
                                           tabular-nums
                                           text-gray-600">

                                    {{ $hasil->tanggal_ujian?->format('d M Y H:i') ?? '-' }}

                                </td>

                                {{-- =========================================
                                     TOMBOL DETAIL
                                ========================================= --}}

                                <td class="{{ $bodyCellClass }} text-center">

                                    <a
                                        href="{{ route('hrd.hasil-assessment.show', $hasil) }}"

                                        class="{{ $buttonClass }}
                                               w-[84px]
                                               border-[#4c7b58]
                                               bg-[#4c7b58]
                                               text-white

                                               hover:border-[#2c4a3e]
                                               hover:bg-[#2c4a3e]

                                               focus-visible:outline-[#4c7b58]">

                                        Detail

                                    </a>

                                </td>

                            </tr>

                        @empty

                            {{-- =========================================
                                 DATA TIDAK DITEMUKAN
                            ========================================= --}}

                            <tr>

                                <td colspan="9"
                                    class="px-6 py-14 text-center">

                                    <svg
                                        aria-hidden="true"

                                        class="mx-auto mb-3 h-10 w-10
                                               text-[#9caf9f]"

                                        viewBox="0 0 24 24"
                                        fill="none"
                                        stroke="currentColor"
                                        stroke-width="1.5"
                                        stroke-linecap="round"
                                        stroke-linejoin="round">

                                        <circle cx="10" cy="10" r="6"/>

                                        <path d="m15 15 5 5"/>

                                        <path d="M7.5 10h5"/>

                                    </svg>

                                    @if (request()->filled('search') || request()->filled('status'))

                                        <p class="text-sm font-semibold
                                                  text-gray-700">

                                            Hasil penilaian tidak ditemukan.

                                        </p>

                                        <p class="mt-1.5 text-xs
                                                  text-gray-500">

                                            Tidak ada data yang sesuai
                                            dengan pencarian atau status
                                            kelulusan yang dipilih.

                                        </p>

                                        <button
                                            type="button"
                                            data-reset-filter

                                            class="mt-4 text-sm
                                                   font-semibold
                                                   text-[#4c7b58]
                                                   transition-colors
                                                   hover:text-[#2c4a3e]
                                                   hover:underline">

                                            Reset Pencarian

                                        </button>

                                    @else

                                        <p class="text-sm font-semibold
                                                  text-gray-700">

                                            Belum ada hasil penilaian.

                                        </p>

                                        <p class="mt-1.5 text-xs
                                                  text-gray-500">

                                            Data hasil assessment
                                            akan muncul di sini.

                                        </p>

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

            @if ($hasilAssessments->hasPages())

                <div
                    data-hasil-pagination

                    class="w-full min-w-0
                           overflow-x-auto
                           border-t border-[#e0e5df]
                           px-5 py-4">

                    {{ $hasilAssessments->withQueryString()->links() }}

                </div>

            @endif

        </div>

    </section>

</div>

{{-- =========================================
     JAVASCRIPT LIVE FILTER HASIL ASSESSMENT
========================================= --}}

<script>
    (() => {

        /*
        |--------------------------------------------------------------------------
        | ELEMEN HALAMAN
        |--------------------------------------------------------------------------
        */

        const page = document.getElementById(
            'hasilAssessmentPage'
        );

        const form = document.getElementById(
            'formFilterHasilAssessment'
        );

        const searchInput = document.getElementById(
            'search'
        );

        const statusInput = document.getElementById(
            'status'
        );

        const resetButton = document.getElementById(
            'resetFilterHasilAssessment'
        );

        const resultsContainer = document.getElementById(
            'hasilAssessmentResults'
        );

        const rekapContainer = document.getElementById(
            'rekapHasilAssessment'
        );

        const totalData = document.getElementById(
            'totalDataHasilAssessment'
        );

        const filterStatus = document.getElementById(
            'filterStatusHasilAssessment'
        );

        if (
            !page ||
            !form ||
            !searchInput ||
            !statusInput ||
            !resetButton ||
            !resultsContainer ||
            !rekapContainer ||
            !totalData ||
            !filterStatus
        ) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | STATE LIVE FILTER
        |--------------------------------------------------------------------------
        */

        let searchTimer = null;

        let requestController = null;

        let requestVersion = 0;

        /*
        |--------------------------------------------------------------------------
        | STATUS PENCARIAN
        |--------------------------------------------------------------------------
        */

        function setFilterStatus(message = '', isError = false) {

            filterStatus.textContent = message;

            filterStatus.classList.toggle(
                'sr-only',
                !isError
            );

            filterStatus.classList.toggle(
                'mt-2',
                isError
            );

            filterStatus.classList.toggle(
                'text-red-700',
                isError
            );

            filterStatus.classList.toggle(
                'text-gray-500',
                !isError
            );

        }

        /*
        |--------------------------------------------------------------------------
        | MEMBUAT URL FILTER
        |--------------------------------------------------------------------------
        */

        function createFilterUrl() {

            const url = new URL(
                form.action,
                window.location.origin
            );

            const search = searchInput.value.trim();

            const status = statusInput.value;

            /*
             * Filter nama atau NIK.
             */

            if (search !== '') {

                url.searchParams.set(
                    'search',
                    search
                );

            } else {

                url.searchParams.delete(
                    'search'
                );

            }

            /*
             * Filter status kelulusan.
             */

            if (status !== '') {

                url.searchParams.set(
                    'status',
                    status
                );

            } else {

                url.searchParams.delete(
                    'status'
                );

            }

            /*
             * Pencarian baru selalu dimulai
             * dari halaman pertama.
             */

            url.searchParams.delete('page');

            return url;

        }

        /*
        |--------------------------------------------------------------------------
        | MEMBATALKAN REQUEST SEBELUMNYA
        |--------------------------------------------------------------------------
        */

        function cancelPendingRequest() {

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

            rekapContainer.setAttribute(
                'aria-busy',
                'false'
            );

        }

        /*
        |--------------------------------------------------------------------------
        | MENGAMBIL HASIL FILTER
        |--------------------------------------------------------------------------
        */

        async function loadHasilAssessment(url) {

            cancelPendingRequest();

            const currentVersion = requestVersion;

            const controller = new AbortController();

            requestController = controller;

            /*
             * Tampilkan status loading.
             */

            resultsContainer.setAttribute(
                'aria-busy',
                'true'
            );

            rekapContainer.setAttribute(
                'aria-busy',
                'true'
            );

            setFilterStatus(
                'Memperbarui hasil penilaian...'
            );

            try {

                /*
                 * Mengambil halaman hasil filter
                 * dari controller Laravel.
                 */

                const response = await fetch(
                    url.toString(),
                    {
                        method: 'GET',

                        credentials: 'same-origin',

                        headers: {
                            'Accept': 'text/html'
                        },

                        signal: controller.signal
                    }
                );

                if (!response.ok) {

                    throw new Error(
                        'Gagal mengambil hasil penilaian.'
                    );

                }

                const html = await response.text();

                /*
                 * Mencegah request lama menimpa
                 * hasil pencarian terbaru.
                 */

                if (currentVersion !== requestVersion) {

                    return;

                }

                /*
                 * Membaca hasil HTML dari server.
                 */

                const parser = new DOMParser();

                const newDocument = parser.parseFromString(
                    html,
                    'text/html'
                );

                const newResults =
                    newDocument.getElementById(
                        'hasilAssessmentResults'
                    );

                const newRekap =
                    newDocument.getElementById(
                        'rekapHasilAssessment'
                    );

                const newTotal =
                    newDocument.getElementById(
                        'totalDataHasilAssessment'
                    );

                /*
                 * Pastikan seluruh bagian tersedia.
                 */

                if (
                    !newResults ||
                    !newRekap ||
                    !newTotal
                ) {

                    throw new Error(
                        'Bagian hasil penilaian tidak ditemukan.'
                    );

                }

                /*
                 * Simpan posisi scroll horizontal
                 * sebelum tabel diperbarui.
                 */

                const oldWrapper =
                    resultsContainer.querySelector(
                        '[data-hasil-table-wrapper]'
                    );

                const scrollLeft =
                    oldWrapper?.scrollLeft ?? 0;

                /*
                 * Perbarui tabel dan pagination.
                 */

                resultsContainer.innerHTML =
                    newResults.innerHTML;

                /*
                 * Perbarui rekap hasil penilaian.
                 */

                rekapContainer.innerHTML =
                    newRekap.innerHTML;

                /*
                 * Perbarui jumlah data.
                 */

                totalData.textContent =
                    newTotal.textContent.trim();

                /*
                 * Kembalikan posisi scroll horizontal.
                 */

                const newWrapper =
                    resultsContainer.querySelector(
                        '[data-hasil-table-wrapper]'
                    );

                if (newWrapper) {

                    newWrapper.scrollLeft = scrollLeft;

                }

                /*
                 * Perbarui URL browser tanpa reload.
                 */

                window.history.replaceState(
                    window.history.state,
                    '',
                    url.toString()
                );

                setFilterStatus(
                    'Hasil penilaian diperbarui. ' +
                    totalData.textContent.trim()
                );

            } catch (error) {

                /*
                 * Request yang dibatalkan
                 * tidak dianggap sebagai error.
                 */

                if (
                    error.name === 'AbortError' ||
                    currentVersion !== requestVersion
                ) {

                    return;

                }

                console.error(error);

                setFilterStatus(
                    'Gagal memperbarui hasil penilaian. Silakan coba kembali.',
                    true
                );

            } finally {

                if (currentVersion === requestVersion) {

                    resultsContainer.setAttribute(
                        'aria-busy',
                        'false'
                    );

                    rekapContainer.setAttribute(
                        'aria-busy',
                        'false'
                    );

                    requestController = null;

                }

            }

        }

        /*
        |--------------------------------------------------------------------------
        | LIVE SEARCH NAMA DAN NIK
        |--------------------------------------------------------------------------
        */

        searchInput.addEventListener('input', (event) => {

            if (event.isComposing) return;

            cancelPendingRequest();

            setFilterStatus();

            /*
             * Debounce 250ms.
             */

            searchTimer = setTimeout(() => {

                loadHasilAssessment(
                    createFilterUrl()
                );

            }, 250);

        });

        /*
         * Mendukung input dengan metode komposisi teks.
         */

        searchInput.addEventListener('compositionend', () => {

            cancelPendingRequest();

            searchTimer = setTimeout(() => {

                loadHasilAssessment(
                    createFilterUrl()
                );

            }, 250);

        });

        /*
        |--------------------------------------------------------------------------
        | LIVE FILTER STATUS KELULUSAN
        |--------------------------------------------------------------------------
        */

        statusInput.addEventListener('change', () => {

            loadHasilAssessment(
                createFilterUrl()
            );

        });

        /*
        |--------------------------------------------------------------------------
        | MENCEGAH RELOAD KETIKA MENEKAN ENTER
        |--------------------------------------------------------------------------
        */

        form.addEventListener('submit', (event) => {

            event.preventDefault();

            loadHasilAssessment(
                createFilterUrl()
            );

        });

        /*
        |--------------------------------------------------------------------------
        | RESET SELURUH FILTER
        |--------------------------------------------------------------------------
        */

        function resetFilter() {

            cancelPendingRequest();

            searchInput.value = '';

            statusInput.value = '';

            searchInput.focus();

            loadHasilAssessment(
                createFilterUrl()
            );

        }

        resetButton.addEventListener('click', (event) => {

            event.preventDefault();

            resetFilter();

        });

        /*
        |--------------------------------------------------------------------------
        | PAGINATION AJAX
        |--------------------------------------------------------------------------
        |
        | Pagination tetap mengikuti filter
        | nama, NIK, dan status kelulusan.
        |
        */

        resultsContainer.addEventListener('click', (event) => {

            if (!(event.target instanceof Element)) {

                return;

            }

            /*
             * Reset ketika hasil pencarian kosong.
             */

            const resetLink = event.target.closest(
                '[data-reset-filter]'
            );

            if (resetLink) {

                event.preventDefault();

                resetFilter();

                return;

            }

            /*
             * Menangani klik pagination.
             */

            const paginationLink = event.target.closest(
                '[data-hasil-pagination] a[href]'
            );

            if (!paginationLink) {

                return;

            }

            /*
             * Pertahankan fungsi membuka link
             * pada tab baru.
             */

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

            const paginationUrl = new URL(
                paginationLink.href,
                window.location.origin
            );

            /*
             * Gunakan filter terbaru dari form.
             */

            const url = createFilterUrl();

            const requestedSearch =
                paginationUrl.searchParams.get('search') ?? '';

            const requestedStatus =
                paginationUrl.searchParams.get('status') ?? '';

            const currentSearch =
                url.searchParams.get('search') ?? '';

            const currentStatus =
                url.searchParams.get('status') ?? '';

            /*
             * Jika filter belum berubah, gunakan
             * nomor halaman yang dipilih.
             *
             * Jika filter berubah, kembali ke
             * halaman pertama.
             */

            if (
                requestedSearch === currentSearch &&
                requestedStatus === currentStatus
            ) {

                const pageNumber =
                    paginationUrl.searchParams.get('page');

                if (pageNumber) {

                    url.searchParams.set(
                        'page',
                        pageNumber
                    );

                }

            }

            loadHasilAssessment(url);

        });

        /*
         * Batalkan request apabila pengguna
         * meninggalkan halaman.
         */

        window.addEventListener('pagehide', () => {

            cancelPendingRequest();

        });

    })();
</script>

@endsection