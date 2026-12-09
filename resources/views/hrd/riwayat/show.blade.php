@extends('layouts.hrd')

@section('title', 'Detail Riwayat Karyawan')
@section('page_title', 'Detail Riwayat Karyawan')
@section('page_description', 'Informasi perjalanan dan perubahan jabatan karyawan selama masa kerja.')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA RIWAYAT KARYAWAN
    |--------------------------------------------------------------------------
    */

    $jabatanSaatIni = $karyawan->jabatan;

    $totalRiwayat = $riwayatJabatans->count();

    $formatTanggal = function ($tanggal) {
        return $tanggal
            ? \Carbon\Carbon::parse($tanggal)->format('d M Y')
            : '-';
    };

    $formatLevel = function ($jabatan) {
        if (!$jabatan) {
            return '-';
        }

        if (mb_strtolower(trim($jabatan->nama_jabatan ?? '')) === 'crew') {
            return 'Jabatan Awal';
        }

        if ($jabatan->tipe_jabatan === 'struktural') {
            return $jabatan->urutan_struktural !== null
                ? 'Urutan ' . $jabatan->urutan_struktural
                : 'Struktural';
        }

        return $jabatan->level_jabatan !== null
            ? 'Level ' . $jabatan->level_jabatan
            : '-';
    };

    /*
    |--------------------------------------------------------------------------
    | JENIS PERUBAHAN JABATAN
    |--------------------------------------------------------------------------
    */

    $jenisLabels = [
        'awal' => 'Jabatan Awal',
        'kenaikan' => 'Kenaikan Jabatan',
        'kenaikan_jabatan' => 'Kenaikan Jabatan',
        'pemindahan' => 'Pemindahan Jabatan',
        'pemindahan_jabatan' => 'Pemindahan Jabatan',
        'peningkatan_skill' => 'Peningkatan Skill',
    ];

    $jenisClasses = [
        'awal' => 'border-gray-200 bg-gray-100 text-gray-600',

        'kenaikan' =>
            'border-[#d3e3d6] bg-[#edf3ee] text-[#4c7b58]',

        'kenaikan_jabatan' =>
            'border-[#d3e3d6] bg-[#edf3ee] text-[#4c7b58]',

        'pemindahan' =>
            'border-blue-200 bg-blue-50 text-blue-700',

        'pemindahan_jabatan' =>
            'border-blue-200 bg-blue-50 text-blue-700',

        'peningkatan_skill' =>
            'border-[#ead79c] bg-[#fdf6df] text-[#806719]',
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

    $fieldRowClass = '
        grid min-w-0 grid-cols-1
        items-start gap-2
        border-b border-[#e8ece8]
        py-3.5
        sm:grid-cols-[160px_minmax(0,1fr)]
        sm:gap-4
    ';

    $fieldLabelClass = '
        text-sm font-medium text-gray-500
    ';

    $fieldValueClass = '
        min-w-0 text-sm font-semibold
        leading-relaxed text-gray-800
        [overflow-wrap:anywhere]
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

    $outlineButtonClass = '
        border-[#dce3dc] bg-white text-[#304c3f]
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

    $levelBadgeClass = '
        inline-flex items-center justify-center
        whitespace-nowrap rounded-md border
        border-[#ead79c] bg-[#fdf6df]
        px-2.5 py-1 text-xs font-semibold
        text-[#806719]
    ';
@endphp

<div id="detailRiwayatPage"
     class="box-border w-full min-w-0 max-w-full space-y-5">

    {{-- =========================================
         INFORMASI KARYAWAN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        {{-- HEADER BAGIAN --}}

        <div class="{{ $sectionTitleClass }}">

            <span aria-hidden="true"
                  class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Informasi Karyawan
            </h2>

            {{-- TOMBOL KEMBALI --}}

            <a href="{{ route('hrd.riwayat.index') }}"
               class="{{ $buttonClass }} {{ $outlineButtonClass }}">

                Kembali
            </a>

        </div>

        <p class="mb-3 mt-4 text-sm leading-relaxed text-gray-500">
            Informasi identitas dan jabatan karyawan saat ini.
        </p>

        {{-- =========================================
             DATA KARYAWAN
        ========================================= --}}

        <dl class="grid min-w-0 grid-cols-1
                   gap-x-8 lg:grid-cols-2">

            {{-- NAMA KARYAWAN --}}

            <div class="{{ $fieldRowClass }}">

                <dt class="{{ $fieldLabelClass }}">
                    Nama Karyawan
                </dt>

                <dd class="{{ $fieldValueClass }}">
                    {{ $karyawan->nama ?? '-' }}
                </dd>

            </div>

            {{-- NIK --}}

            <div class="{{ $fieldRowClass }}">

                <dt class="{{ $fieldLabelClass }}">
                    NIK
                </dt>

                <dd class="{{ $fieldValueClass }}">
                    {{ $karyawan->nik ?? '-' }}
                </dd>

            </div>

            {{-- DEPARTEMEN --}}

            <div class="{{ $fieldRowClass }}">

                <dt class="{{ $fieldLabelClass }}">
                    Departemen
                </dt>

                <dd class="{{ $fieldValueClass }}">
                    {{ $karyawan->departemen?->nama_departemen ?? '-' }}
                </dd>

            </div>

            {{-- JABATAN SAAT INI --}}

            <div class="{{ $fieldRowClass }}">

                <dt class="{{ $fieldLabelClass }}">
                    Jabatan Saat Ini
                </dt>

                <dd class="{{ $fieldValueClass }} text-[#304c3f]">

                    {{ $jabatanSaatIni?->nama_jabatan ?? '-' }}

                </dd>

            </div>

            {{-- LEVEL JABATAN --}}

            <div class="{{ $fieldRowClass }} !items-center">

                <dt class="{{ $fieldLabelClass }}">
                    Level Jabatan
                </dt>

                <dd class="min-w-0">

                    @if ($jabatanSaatIni)

                        @if (
                            mb_strtolower(
                                trim($jabatanSaatIni->nama_jabatan ?? '')
                            ) === 'crew'
                        )

                            <span class="{{ $badgeClass }}
                                         border-gray-200
                                         bg-gray-100
                                         text-gray-600">

                                Jabatan Awal

                            </span>

                        @else

                            <span class="{{ $levelBadgeClass }}">

                                {{ $formatLevel($jabatanSaatIni) }}

                            </span>

                        @endif

                    @else

                        <span class="text-sm text-gray-400">
                            -
                        </span>

                    @endif

                </dd>

            </div>

            {{-- TANGGAL MASUK --}}

            <div class="{{ $fieldRowClass }}">

                <dt class="{{ $fieldLabelClass }}">
                    Tanggal Masuk
                </dt>

                <dd class="{{ $fieldValueClass }} tabular-nums">

                    {{ $formatTanggal($karyawan->tanggal_masuk) }}

                </dd>

            </div>

        </dl>

    </section>

    {{-- =========================================
         RIWAYAT JABATAN
    ========================================= --}}

    <section class="box-border w-full min-w-0
                    max-w-full rounded-xl
                    border border-[#e0e5df] bg-white">

        {{-- =========================================
             HEADER DAN LIVE SEARCH
        ========================================= --}}

        <div class="flex min-w-0 flex-wrap items-center
                    justify-between gap-3 border-b
                    border-[#e0e5df] px-5 py-4">

            <h2 class="shrink-0 text-base font-bold text-[#304c3f]">
                Riwayat Jabatan
            </h2>

            <div class="flex min-w-0 flex-1 basis-[430px]
                        flex-wrap items-center justify-end gap-2">

                {{-- PENCARIAN RIWAYAT --}}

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

                    <input
                        type="search"
                        id="searchRiwayatJabatan"
                        placeholder="Cari riwayat jabatan..."
                        aria-label="Cari riwayat jabatan"
                        autocomplete="off"
                        class="{{ $inputClass }} !pl-9"
                    >

                </div>

                {{-- RESET PENCARIAN --}}

                <button type="button"
                        id="resetRiwayatJabatan"
                        class="{{ $buttonClass }}
                               {{ $outlineButtonClass }} w-[76px]">

                    Reset

                </button>

                {{-- TOTAL RIWAYAT --}}

                <span role="status"
                      aria-live="polite"
                      class="inline-flex shrink-0 items-center
                             gap-2 px-2 text-xs text-gray-500">

                    Total Riwayat

                    <strong id="totalRiwayatJabatan"
                            class="rounded-md bg-[#e8eee9]
                                   px-3 py-1.5 font-semibold
                                   tabular-nums text-[#304c3f]">

                        {{ $totalRiwayat }}

                    </strong>

                </span>

            </div>

        </div>

        {{-- DESKRIPSI RIWAYAT --}}

        <div class="border-b border-[#e0e5df]
                    px-5 py-3">

            <p class="text-xs leading-relaxed text-gray-500">
                Daftar perubahan jabatan, pemindahan jabatan,
                peningkatan skill melalui perubahan level,
                dan kenaikan jabatan selama masa kerja.
            </p>

        </div>

        {{-- =========================================
             TABEL RIWAYAT JABATAN
        ========================================= --}}

        <div class="w-full min-w-0 overflow-x-auto
                    [scrollbar-width:thin]
                    [scrollbar-color:#c4d0c7_#f4f6f3]">

            <table class="w-full min-w-[1100px]
                          table-fixed border-collapse text-sm">

                <colgroup>
                    <col class="w-[55px]">
                    <col class="w-[20%]">
                    <col class="w-[185px]">
                    <col class="w-[125px]">
                    <col class="w-[130px]">
                    <col class="w-[145px]">
                    <col>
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
                            Jabatan
                        </th>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-left">
                            Jenis Perubahan
                        </th>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-center">
                            Tanggal Mulai
                        </th>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-center">
                            Tanggal Selesai
                        </th>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-center">
                            Nilai Assessment
                        </th>

                        <th scope="col"
                            class="{{ $tableHeaderClass }} text-left">
                            Keterangan
                        </th>

                    </tr>

                </thead>

                {{-- =========================================
                     DATA RIWAYAT JABATAN
                ========================================= --}}

                <tbody class="divide-y divide-[#e8ece8]">

                    @forelse ($riwayatJabatans as $riwayat)

                        @php
                            $jabatanRiwayat = $riwayat->jabatan;

                            $jenisPerubahan = $riwayat->jenis_perubahan;

                            /*
                             * Peningkatan skill dapat tercatat sebagai
                             * jenis perubahan "kenaikan".
                             *
                             * Gunakan jenis pengajuan apabila tersedia
                             * agar label riwayat lebih akurat.
                             */

                            $jenisPengajuan =
                                $riwayat->pengajuanPengembangan?->jenis_pengajuan;

                            $jenisTampil = match ($jenisPengajuan) {
                                'peningkatan_skill' => 'peningkatan_skill',
                                'pemindahan_jabatan' => 'pemindahan',
                                'kenaikan_jabatan' => 'kenaikan',
                                default => $jenisPerubahan,
                            };

                            $warnaJenis = $jenisClasses[$jenisTampil]
                                ?? 'border-gray-200 bg-gray-100 text-gray-600';

                            $namaJenis = $jenisLabels[$jenisTampil]
                                ?? (ucfirst(str_replace(
                                    '_',
                                    ' ',
                                    $jenisTampil ?? ''
                                )) ?: '-');

                            $nilaiAssessment =
                                $riwayat->hasilAssessment?->nilai_akhir;

                            $namaJabatan =
                                $jabatanRiwayat?->nama_jabatan ?? '-';

                            $levelJabatan =
                                $formatLevel($jabatanRiwayat);

                            $tanggalMulai =
                                $formatTanggal($riwayat->tanggal_mulai);

                            $tanggalSelesai =
                                $formatTanggal($riwayat->tanggal_selesai);

                            $keterangan =
                                $riwayat->keterangan ?: '-';

                            $dataSearch = implode(' ', [
                                $namaJabatan,
                                $levelJabatan,
                                $namaJenis,
                                $tanggalMulai,
                                $riwayat->tanggal_selesai
                                    ? $tanggalSelesai
                                    : 'Masih Aktif',
                                $nilaiAssessment !== null
                                    ? number_format($nilaiAssessment, 2)
                                    : '',
                                $keterangan,
                            ]);
                        @endphp

                        <tr data-riwayat-row
                            data-search="{{ $dataSearch }}"
                            class="transition-colors duration-150
                                   hover:bg-[#fafbf9]
                                   [&[hidden]]:!hidden">

                            {{-- NOMOR --}}

                            <td data-riwayat-number
                                class="{{ $tableBodyClass }}
                                       text-center tabular-nums">

                                {{ $loop->iteration }}

                            </td>

                            {{-- =========================================
                                 JABATAN
                            ========================================= --}}

                            <td class="{{ $tableBodyClass }}
                                       [overflow-wrap:anywhere]">

                                <p class="font-semibold text-[#304c3f]">

                                    {{ $namaJabatan }}

                                </p>

                                @if ($jabatanRiwayat)

                                    @if (
                                        mb_strtolower(trim($namaJabatan))
                                        === 'crew'
                                    )

                                        <span class="mt-1.5 inline-flex
                                                     rounded-md border
                                                     border-gray-200
                                                     bg-gray-100
                                                     px-2.5 py-1
                                                     text-xs font-medium
                                                     text-gray-600">

                                            Jabatan Awal

                                        </span>

                                    @else

                                        <span class="{{ $levelBadgeClass }} mt-1.5">

                                            {{ $levelJabatan }}

                                        </span>

                                    @endif

                                @endif

                            </td>

                            {{-- =========================================
                                 JENIS PERUBAHAN
                            ========================================= --}}

                            <td class="{{ $tableBodyClass }}">

                                <span class="{{ $badgeClass }}
                                             {{ $warnaJenis }}">

                                    {{ $namaJenis }}

                                </span>

                            </td>

                            {{-- TANGGAL MULAI --}}

                            <td class="{{ $tableBodyClass }}
                                       whitespace-nowrap
                                       text-center tabular-nums">

                                {{ $tanggalMulai }}

                            </td>

                            {{-- =========================================
                                 TANGGAL SELESAI
                            ========================================= --}}

                            <td class="{{ $tableBodyClass }}
                                       whitespace-nowrap text-center">

                                @if ($riwayat->tanggal_selesai)

                                    <span class="tabular-nums text-gray-700">

                                        {{ $tanggalSelesai }}

                                    </span>

                                @else

                                    <span class="inline-flex items-center
                                                 justify-center gap-1.5
                                                 rounded-md border
                                                 border-[#d3e3d6]
                                                 bg-[#edf3ee]
                                                 px-2.5 py-1.5
                                                 text-xs font-semibold
                                                 text-[#4c7b58]">

                                        <span aria-hidden="true"
                                              class="h-1.5 w-1.5
                                                     shrink-0 rounded-full
                                                     bg-[#4c7b58]">
                                        </span>

                                        Masih Aktif

                                    </span>

                                @endif

                            </td>

                            {{-- =========================================
                                 NILAI ASSESSMENT
                            ========================================= --}}

                            <td class="{{ $tableBodyClass }}
                                       text-center tabular-nums">

                                @if ($nilaiAssessment !== null)

                                    <span class="font-semibold text-[#304c3f]">

                                        {{ number_format(
                                            $nilaiAssessment,
                                            2
                                        ) }}

                                    </span>

                                @else

                                    <span class="text-gray-400">
                                        -
                                    </span>

                                @endif

                            </td>

                            {{-- =========================================
                                 KETERANGAN
                            ========================================= --}}

                            <td class="{{ $tableBodyClass }}
                                       [overflow-wrap:anywhere]">

                                <p class="m-0 whitespace-pre-line
                                          text-sm leading-relaxed
                                          text-gray-600">{{ $keterangan }}</p>

                            </td>

                        </tr>

                    @empty

                        {{-- =========================================
                             BELUM ADA RIWAYAT
                        ========================================= --}}

                        <tr>

                            <td colspan="7"
                                class="px-5 py-12 text-center">

                                <div class="flex flex-col
                                            items-center gap-2">

                                    <div class="mb-1 flex h-12 w-12
                                                items-center justify-center
                                                rounded-xl bg-[#f4f6f3]">

                                        <svg aria-hidden="true"
                                             class="h-6 w-6 text-[#9caf9f]"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.5"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <rect x="5" y="4"
                                                  width="14"
                                                  height="17"
                                                  rx="2"/>

                                            <path d="M9 9h6M9 13h6M9 17h4"/>

                                        </svg>

                                    </div>

                                    <p class="text-sm font-semibold text-gray-700">

                                        Belum ada riwayat jabatan

                                    </p>

                                    <p class="text-xs text-gray-500">

                                        Perubahan jabatan karyawan
                                        akan ditampilkan di sini.

                                    </p>

                                </div>

                            </td>

                        </tr>

                    @endforelse

                    {{-- =========================================
                         HASIL PENCARIAN KOSONG
                    ========================================= --}}

                    @if ($totalRiwayat > 0)

                        <tr id="emptySearchRiwayat"
                            hidden
                            class="[&[hidden]]:!hidden">

                            <td colspan="7"
                                class="px-5 py-12 text-center">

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

                                    Riwayat jabatan tidak ditemukan

                                </p>

                                <p class="mt-1.5 text-xs text-gray-500">

                                    Coba gunakan nama jabatan,
                                    level, atau jenis perubahan yang berbeda.

                                </p>

                                <button type="button"
                                        data-reset-riwayat
                                        class="mt-4 text-sm font-semibold
                                               text-[#4c7b58]
                                               hover:text-[#2c4a3e]
                                               hover:underline">

                                    Reset Pencarian

                                </button>

                            </td>

                        </tr>

                    @endif

                </tbody>

            </table>

        </div>

        {{-- =========================================
             INFORMASI JUMLAH RIWAYAT
        ========================================= --}}

        @if ($totalRiwayat > 0)

            <div class="border-t border-[#e0e5df]
                        px-5 py-4">

                <p class="text-xs leading-relaxed text-gray-500">

                    Menampilkan

                    <strong id="jumlahRiwayatTampil"
                            class="font-semibold
                                   tabular-nums text-[#304c3f]">

                        {{ $totalRiwayat }}

                    </strong>

                    dari

                    <strong class="font-semibold
                                   tabular-nums text-[#304c3f]">

                        {{ $totalRiwayat }}

                    </strong>

                    data riwayat jabatan

                </p>

            </div>

        @endif

    </section>

</div>

{{-- =========================================
     JAVASCRIPT LIVE SEARCH RIWAYAT JABATAN
========================================= --}}

<script>
    (() => {

        const page = document.getElementById(
            'detailRiwayatPage'
        );

        if (!page) return;

        const searchInput = page.querySelector(
            '#searchRiwayatJabatan'
        );

        const resetButton = page.querySelector(
            '#resetRiwayatJabatan'
        );

        const totalData = page.querySelector(
            '#totalRiwayatJabatan'
        );

        const jumlahTampil = page.querySelector(
            '#jumlahRiwayatTampil'
        );

        const emptySearch = page.querySelector(
            '#emptySearchRiwayat'
        );

        const rows = Array.from(
            page.querySelectorAll('[data-riwayat-row]')
        );

        if (!searchInput || !resetButton || !totalData) {
            return;
        }

        /*
        |--------------------------------------------------------------------------
        | NORMALISASI PENCARIAN
        |--------------------------------------------------------------------------
        */

        const normalize = (value) => {

            return String(value ?? '')
                .toLowerCase()
                .trim()
                .replace(/\s+/g, ' ');

        };

        /*
        |--------------------------------------------------------------------------
        | FILTER RIWAYAT JABATAN
        |--------------------------------------------------------------------------
        */

        const filterRiwayat = () => {

            const keyword = normalize(
                searchInput.value
            );

            const keywords = keyword
                .split(' ')
                .filter(Boolean);

            let visibleCount = 0;

            rows.forEach((row) => {

                const searchData = normalize(
                    row.dataset.search
                );

                /*
                 * Semua kata pencarian harus
                 * ditemukan dalam data riwayat.
                 */

                const isMatch = keywords.every(
                    word => searchData.includes(word)
                );

                // Tampilkan atau sembunyikan baris.
                row.hidden = !isMatch;

                if (isMatch) {

                    visibleCount++;

                    // Perbarui nomor urut.
                    const numberCell = row.querySelector(
                        '[data-riwayat-number]'
                    );

                    if (numberCell) {

                        numberCell.textContent =
                            visibleCount;

                    }

                }

            });

            /*
             * Perbarui total hasil pencarian.
             */

            totalData.textContent = visibleCount;

            if (jumlahTampil) {

                jumlahTampil.textContent =
                    visibleCount;

            }

            /*
             * Tampilkan pesan jika hasil kosong.
             */

            if (emptySearch) {

                emptySearch.hidden =
                    visibleCount !== 0;

            }

        };

        /*
        |--------------------------------------------------------------------------
        | RESET PENCARIAN
        |--------------------------------------------------------------------------
        */

        const resetFilter = () => {

            searchInput.value = '';

            filterRiwayat();

            searchInput.focus();

        };

        /*
        |--------------------------------------------------------------------------
        | EVENT LIVE SEARCH
        |--------------------------------------------------------------------------
        */

        searchInput.addEventListener('input', (event) => {

            if (!event.isComposing) {

                filterRiwayat();

            }

        });

        searchInput.addEventListener(
            'compositionend',
            filterRiwayat
        );

        /*
        |--------------------------------------------------------------------------
        | EVENT TOMBOL RESET
        |--------------------------------------------------------------------------
        */

        resetButton.addEventListener(
            'click',
            resetFilter
        );

        /*
        |--------------------------------------------------------------------------
        | RESET KETIKA HASIL PENCARIAN KOSONG
        |--------------------------------------------------------------------------
        */

        page.addEventListener('click', (event) => {

            if (!(event.target instanceof Element)) {
                return;
            }

            const resetEmpty = event.target.closest(
                '[data-reset-riwayat]'
            );

            if (resetEmpty) {

                resetFilter();

            }

        });

        /*
        |--------------------------------------------------------------------------
        | INISIALISASI
        |--------------------------------------------------------------------------
        */

        filterRiwayat();

    })();
</script>

@endsection