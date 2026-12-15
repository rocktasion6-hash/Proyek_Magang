@extends('layouts.hrd')

@section('title', 'Manajemen Assessment')
@section('page_title', 'Manajemen Assessment')
@section('page_description', 'Mengelola data assessment dan peserta ujian karyawan.')

@section('content')

@php
    $kategoriAssessment = [
        'semua' => 'Semua Assessment',
        'pemindahan_jabatan' => 'Pemindahan Jabatan',
        'peningkatan_skill' => 'Peningkatan Skill',
        'kenaikan_jabatan' => 'Kenaikan Jabatan',
    ];

    $headerCellClass = '
        box-border h-[52px] px-2.5 py-3
        align-middle whitespace-nowrap
        font-bold leading-[1.4]
        max-[640px]:py-[11px]
    ';

    $bodyCellClass = '
        box-border px-2.5 py-3.5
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
        transition-[background-color,color]
        duration-150 ease-[ease]
        focus-visible:bg-[#edf3ee]
        focus-visible:outline
        focus-visible:outline-2
        focus-visible:outline-[#4c7b58]
        focus-visible:outline-offset-[-2px]
        motion-reduce:!transition-none
    ';

    $statusBadgeClass = '
        box-border inline-flex
        h-[30px] min-w-[90px]
        items-center justify-center
        whitespace-nowrap rounded-md
        px-2.5 text-xs font-semibold
        leading-none
    ';
@endphp

<div class="assessment-page box-border w-full min-w-0 max-w-full space-y-5">

    {{-- =========================================
         TOMBOL BUAT ASSESSMENT
         Hanya muncul jika belum ada assessment
    ========================================= --}}

    @if ($assessments->isEmpty())

        <div class="flex w-full items-center justify-end">

            <a
                href="{{ route('hrd.assessment.create') }}"
                class="inline-flex h-11 shrink-0
                       items-center justify-center
                       whitespace-nowrap rounded-lg
                       bg-[#4c7b58] px-5
                       text-sm font-semibold text-white
                       transition-colors duration-200
                       hover:bg-[#2c4a3e]"
            >
                Buat Assessment
            </a>

        </div>

    @endif

    {{-- =========================================
         FILTER KATEGORI
    ========================================= --}}

    <section class="w-full min-w-0 rounded-xl
                    border border-[#e0e5df]
                    bg-white p-5">

        <div class="flex flex-wrap items-center
                    justify-between gap-x-5 gap-y-3">

            <label class="shrink-0 text-sm
                          font-semibold text-[#304c3f]">

                Kategori Assessment

            </label>

            <nav
                aria-label="Kategori Assessment"
                class="flex min-w-0 flex-wrap items-center gap-2"
            >

                @foreach ($kategoriAssessment as $nilaiKategori => $labelKategori)

                    <a
                        href="{{ route('hrd.assessment.index', [
                            'kategori' => $nilaiKategori
                        ]) }}"

                        @if ($kategori === $nilaiKategori)
                            aria-current="page"
                        @endif

                        class="inline-flex h-10
                               items-center justify-center
                               whitespace-nowrap rounded-lg
                               border px-4
                               text-sm font-semibold
                               transition-colors duration-200

                               {{ $kategori === $nilaiKategori
                                   ? 'border-[#4c7b58] bg-[#4c7b58] text-white hover:bg-[#2c4a3e] hover:border-[#2c4a3e]'
                                   : 'border-[#e0e5df] bg-white text-gray-600 hover:bg-[#f4f6f3] hover:text-[#304c3f]' }}"
                    >

                        {{ $labelKategori }}

                    </a>

                @endforeach

            </nav>

        </div>

    </section>
    {{-- =========================================
         FILTER ASSESSMENT
    ========================================= --}}

    <section
        class="box-border w-full min-w-0 rounded-xl
               border border-[#e0e5df] bg-white p-5"
    >

        {{-- HEADER FILTER --}}

        <div
            class="relative mb-5 flex flex-wrap items-center
                   justify-between gap-3 rounded-lg
                   bg-[#f4f6f3] py-3 pl-5 pr-4"
        >

            {{-- GARIS AKSEN HIJAU --}}

            <span
                class="absolute bottom-2 left-0 top-2
                       w-[5px] rounded-full bg-[#4c7b58]"
            ></span>

            <h2 class="text-sm font-bold text-[#2c4a3e]">
                Filter Assessment
            </h2>

            <p class="text-sm text-gray-600">

                Total Data:

                <strong class="font-bold text-[#2c4a3e]">
                    {{ $assessments->total() }}
                </strong>

            </p>

        </div>

        {{-- CLASS KOMPONEN FILTER --}}

        @php
            $filterInputClass = '
                box-border h-11 w-full min-w-0
                rounded-lg border border-[#dce3dc]
                bg-white px-3 text-sm text-gray-700
                outline-none transition-colors duration-200
                focus:border-[#4c7b58]
                focus:ring-0
            ';

            $filterLabelClass = '
                mb-2 block text-[13px]
                font-semibold text-[#2c4a3e]
            ';
        @endphp

        {{-- FORM FILTER --}}

        <form
            method="GET"
            action="{{ route('hrd.assessment.index') }}"
            class="flex flex-wrap items-end gap-3"
        >

            {{-- MEMPERTAHANKAN KATEGORI --}}

            <input
                type="hidden"
                name="kategori"
                value="{{ $kategori }}"
            >

            @if ($assessmentTerpilih)

                <input
                    type="hidden"
                    name="assessment_id"
                    value="{{ $assessmentTerpilih }}"
                >

            @endif

            {{-- =====================================
                 PENCARIAN
            ===================================== --}}

            <div class="min-w-0 flex-[2_1_220px]">

                <label
                    for="assessmentSearch"
                    class="{{ $filterLabelClass }}"
                >
                    Pencarian
                </label>

                <div class="relative">

                    {{-- ICON SEARCH --}}

                    <svg
                        xmlns="http://www.w3.org/2000/svg"
                        class="pointer-events-none absolute
                               left-3 top-1/2 h-[18px] w-[18px]
                               -translate-y-1/2 text-gray-400"
                        fill="none"
                        viewBox="0 0 24 24"
                        stroke="currentColor"
                        stroke-width="1.8"
                        aria-hidden="true"
                    >
                        <circle cx="11" cy="11" r="7" />

                        <path
                            stroke-linecap="round"
                            d="m20 20-4-4"
                        />
                    </svg>

                    <input
                        type="search"
                        id="assessmentSearch"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari assessment..."
                        maxlength="255"
                        autocomplete="off"
                        class="{{ $filterInputClass }} !pl-10"
                    >

                </div>

            </div>

            {{-- =====================================
                 FILTER DEPARTEMEN
            ===================================== --}}

            <div class="min-w-0 flex-[1_1_160px]">

                <label
                    for="filterDepartemen"
                    class="{{ $filterLabelClass }}"
                >
                    Departemen
                </label>

                <select
                    id="filterDepartemen"
                    name="departemen_id"
                    class="{{ $filterInputClass }} cursor-pointer"
                >

                    <option value="">
                        Semua Departemen
                    </option>

                    @foreach ($departemens as $departemen)

                        <option
                            value="{{ $departemen->id }}"

                            @selected(
                                (string) $departemenTerpilih ===
                                (string) $departemen->id
                            )
                        >
                            {{ $departemen->nama_departemen }}
                        </option>

                    @endforeach

                </select>

            </div>

            {{-- =====================================
                 FILTER JABATAN
            ===================================== --}}

            <div class="min-w-0 flex-[1_1_160px]">

                <label
                    for="filterJabatan"
                    class="{{ $filterLabelClass }}"
                >
                    Jabatan
                </label>

                <select
                    id="filterJabatan"
                    name="jabatan_id"
                    class="{{ $filterInputClass }} cursor-pointer"
                >

                    <option value="">
                        Semua Jabatan
                    </option>

                    @foreach ($jabatans as $jabatan)

                        <option
                            value="{{ $jabatan->id }}"

                            @selected(
                                (string) $jabatanTerpilih ===
                                (string) $jabatan->id
                            )
                        >
                            {{ $jabatan->nama_jabatan }}
                        </option>

                    @endforeach

                </select>

            </div>

            {{-- =====================================
                 FILTER STATUS
            ===================================== --}}

            <div class="min-w-0 flex-[1_1_140px]">

                <label
                    for="filterStatus"
                    class="{{ $filterLabelClass }}"
                >
                    Status
                </label>

                <select
                    id="filterStatus"
                    name="status"
                    class="{{ $filterInputClass }} cursor-pointer"
                >

                    <option value="">
                        Semua Status
                    </option>

                    <option
                        value="aktif"
                        @selected($statusTerpilih === 'aktif')
                    >
                        Aktif
                    </option>

                    <option
                        value="draft"
                        @selected($statusTerpilih === 'draft')
                    >
                        Nonaktif
                    </option>

                    <option
                        value="selesai"
                        @selected($statusTerpilih === 'selesai')
                    >
                        Selesai
                    </option>

                    <option
                        value="dibatalkan"
                        @selected($statusTerpilih === 'dibatalkan')
                    >
                        Dibatalkan
                    </option>

                </select>

            </div>

            {{-- =====================================
                 TOMBOL FILTER DAN RESET
            ===================================== --}}

            <div class="flex w-full items-center gap-2 sm:w-auto">

                {{-- TOMBOL FILTER --}}

                <button
                    type="submit"
                    class="box-border inline-flex h-11
                           flex-1 cursor-pointer items-center
                           justify-center whitespace-nowrap
                           rounded-lg border border-[#4c7b58]
                           bg-[#4c7b58] text-sm font-semibold
                           text-white transition-colors duration-200
                           hover:border-[#3b6649]
                           hover:bg-[#3b6649]
                           sm:w-[100px] sm:flex-none"
                >
                    Filter
                </button>

                {{-- TOMBOL RESET --}}

                <a
                    href="{{ route('hrd.assessment.index', [
                        'kategori' => $kategori
                    ]) }}"
                    class="box-border inline-flex h-11
                           flex-1 items-center justify-center
                           whitespace-nowrap rounded-lg
                           border border-[#dce3dc] bg-white
                           text-sm font-semibold text-[#2c4a3e]
                           no-underline transition-colors duration-200
                           hover:border-[#4c7b58]
                           hover:bg-[#f4f6f3]
                           sm:w-[100px] sm:flex-none"
                >
                    Reset
                </a>

            </div>

        </form>

    </section>

        {{-- WRAPPER RESPONSIVE --}}

        <div
            data-assessment-table-wrapper

            class="block w-full min-w-0 max-w-full
                   overflow-x-auto overscroll-x-contain

                   [scrollbar-width:thin]
                   [scrollbar-color:#c4d0c7_#f4f6f3]

                   [&::-webkit-scrollbar]:h-[7px]

                   [&::-webkit-scrollbar-track]:bg-[#f4f6f3]

                   [&::-webkit-scrollbar-thumb]:rounded-[10px]
                   [&::-webkit-scrollbar-thumb]:bg-[#c4d0c7]

                   [&::-webkit-scrollbar-thumb:hover]:bg-[#9caf9f]"
        >

            <table class="w-full min-w-[1100px]
                          table-fixed border-collapse
                          border-spacing-0 text-sm">

                {{-- =========================================
                     LEBAR KOLOM
                ========================================= --}}

                <colgroup>

                    {{-- NO --}}
                    <col class="w-[48px]">

                    {{-- ASSESSMENT --}}
                    <col class="w-auto">

                    {{-- JABATAN --}}
                    <col class="w-[12%]">

                    {{-- DEPARTEMEN --}}
                    <col class="w-[12%]">

                    {{-- STANDAR --}}
                    <col class="w-20">

                    {{-- DURASI --}}
                    <col class="w-[82px]">

                    {{-- PESERTA --}}
                    <col class="w-[82px]">

                    {{-- STATUS --}}
                    <col class="w-[140px]">

                    {{-- AKSI --}}
                    <col class="w-[192px]">

                </colgroup>

                {{-- =========================================
                     HEADER TABEL
                ========================================= --}}

                <thead class="bg-[#f4f6f3] text-xs
                              uppercase tracking-wide
                              text-[#304c3f]">

                    <tr>

                        <th scope="col"
                            class="{{ $headerCellClass }} text-center">

                            No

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
                            class="{{ $headerCellClass }} text-left">

                            Departemen

                        </th>

                        <th scope="col"
                            class="{{ $headerCellClass }} text-center">

                            Standar

                        </th>

                        <th scope="col"
                            class="{{ $headerCellClass }} text-center">

                            Durasi

                        </th>

                        <th scope="col"
                            class="{{ $headerCellClass }} text-center">

                            Peserta

                        </th>

                        <th scope="col"
                            class="{{ $headerCellClass }} text-center">

                            Status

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

                    @forelse ($assessments as $index => $assessment)

                        <tr class="h-[78px]
                                   transition-colors duration-150
                                   hover:bg-[#fafbf9]">

                            {{-- NOMOR --}}

                            <td class="{{ $bodyCellClass }}
                                       text-center tabular-nums
                                       text-gray-600">

                                {{ $assessments->firstItem() + $index }}

                            </td>

                            {{-- NAMA ASSESSMENT --}}

                            <td class="{{ $bodyCellClass }} text-left">

                                <div class="flex min-w-0 flex-col
                                            justify-center gap-1">

                                    <a
                                        href="{{ route('hrd.assessment.salin', $assessment) }}"

                                        title="{{ $assessment->nama_assessment }}"

                                        class="{{ $textWrapClass }}
                                               font-semibold leading-relaxed
                                               text-[#2c4a3e]
                                               transition-colors
                                               hover:text-[#4c7b58]
                                               hover:underline"
                                    >

                                        {{ $assessment->nama_assessment }}

                                    </a>
                                    <p class="mt-1 text-xs font-medium text-[#3b6649]">{{ $assessment->jenis_assessment_label }}</p>

                                    <p class="{{ $textWrapClass }}
                                              m-0 text-xs
                                              leading-relaxed
                                              text-gray-500">

                                        Bank Soal:
                                        {{ $assessment->soalUpload?->nama_file_tampilan ?? '-' }}

                                    </p>

                                </div>

                            </td>

                            {{-- JABATAN --}}

                            <td class="{{ $bodyCellClass }}
                                       text-left text-gray-700">

                                <div class="{{ $textWrapClass }}
                                            leading-relaxed">

                                    {{ $assessment->jabatan?->nama_jabatan ?? '-' }}

                                </div>

                            </td>

                            {{-- DEPARTEMEN --}}

                            <td class="{{ $bodyCellClass }}
                                       text-left text-gray-700">

                                <div class="{{ $textWrapClass }}
                                            leading-relaxed">

                                    {{ $assessment->departemen?->nama_departemen ?? '-' }}

                                </div>

                            </td>

                            {{-- STANDAR NILAI --}}

                            <td class="{{ $bodyCellClass }}
                                       text-center font-semibold
                                       tabular-nums text-gray-800">

                                {{ number_format($assessment->standar_nilai, 0) }}

                            </td>

                            {{-- DURASI --}}

                            <td class="{{ $bodyCellClass }}
                                       whitespace-nowrap
                                       text-center tabular-nums
                                       text-gray-700">

                                {{ $assessment->durasi }} menit

                            </td>

                            {{-- PESERTA --}}

                            <td class="{{ $bodyCellClass }}
                                       whitespace-nowrap
                                       text-center tabular-nums
                                       text-gray-700">

                                {{ $assessment->peserta_count }} orang

                            </td>

                            {{-- =========================================
                                 STATUS TOGGLE SWITCH
                            ========================================= --}}

                            <td class="{{ $bodyCellClass }} text-center">

                                <div class="m-0 flex w-full min-h-10
                                            items-center justify-center p-0">

                                    @if (in_array($assessment->status, ['aktif', 'draft'], true))

                                        @php
                                            $isActive = $assessment->status === 'aktif';
                                        @endphp

                                        <form
                                            method="POST"

                                            action="{{ route('hrd.assessment.toggle-status', $assessment) }}"

                                            data-status-form

                                            class="m-0 flex items-center
                                                   justify-center p-0
                                                   aria-busy:pointer-events-none
                                                   aria-busy:opacity-70"
                                        >

                                            @csrf

                                            <button
                                                type="submit"

                                                role="switch"

                                                aria-checked="{{ $isActive ? 'true' : 'false' }}"

                                                aria-label="Status {{ $assessment->nama_assessment }}"

                                                title="{{ $isActive
                                                    ? 'Klik untuk menonaktifkan assessment'
                                                    : 'Klik untuk mengaktifkan assessment' }}"

                                                name="status"

                                                value="{{ $isActive ? 'draft' : 'aktif' }}"

                                                class="group/status box-border
                                                       m-0 inline-flex
                                                       h-10 w-[120px]
                                                       cursor-pointer select-none
                                                       flex-row items-center
                                                       justify-center gap-[7px]
                                                       rounded-lg border-0
                                                       bg-transparent p-0
                                                       [-webkit-tap-highlight-color:transparent]
                                                       focus-visible:outline
                                                       focus-visible:outline-2
                                                       focus-visible:outline-offset-4
                                                       focus-visible:outline-[#4c7b58]"
                                            >

                                                {{-- TRACK SWITCH --}}

                                                <span
                                                    aria-hidden="true"

                                                    class="relative inline-flex
                                                           h-6 w-11 shrink-0
                                                           items-center rounded-full

                                                           transition-[background-color,filter]
                                                           duration-[200ms,150ms]
                                                           ease-[ease]
                                                           motion-reduce:!transition-none

                                                           {{ $isActive
                                                               ? 'bg-[#4c7b58] group-hover/status:bg-[#2c4a3e]'
                                                               : 'bg-[#d1d5db] group-hover/status:bg-[#b9c0c8]' }}"
                                                >

                                                    {{-- BULATAN SWITCH --}}

                                                    <span class="absolute
                                                                 left-0.5 top-0.5
                                                                 h-5 w-5
                                                                 rounded-full bg-white

                                                                 shadow-[0_1px_3px_rgba(0,0,0,0.15)]

                                                                 transition-transform
                                                                 duration-200 ease-[ease]
                                                                 motion-reduce:!transition-none

                                                                 {{ $isActive
                                                                     ? 'translate-x-5'
                                                                     : 'translate-x-0' }}">
                                                    </span>

                                                </span>

                                                {{-- LABEL STATUS --}}

                                                <span class="inline-flex
                                                             w-[66px] min-w-[66px]
                                                             items-center justify-start
                                                             whitespace-nowrap
                                                             text-left text-xs
                                                             font-medium leading-tight

                                                             {{ $isActive
                                                                 ? 'text-[#3b6649]'
                                                                 : 'text-gray-500' }}">

                                                    {{ $isActive ? 'Aktif' : 'Tidak Aktif' }}

                                                </span>

                                            </button>

                                        </form>

                                    @elseif ($assessment->status === 'selesai')

                                        <span class="{{ $statusBadgeClass }}
                                                     bg-[#e9eeea]
                                                     text-[#304c3f]">

                                            Selesai

                                        </span>

                                    @else

                                        <span class="{{ $statusBadgeClass }}
                                                     bg-red-50 text-red-700">

                                            Dibatalkan

                                        </span>

                                    @endif

                                </div>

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
                                           gap-2 p-0"
                                >

                                    {{-- TOMBOL KELOLA --}}

                                    <button
                                        type="button"

                                        data-kelola-toggle

                                        aria-expanded="false"

                                        aria-controls="aksi-assessment-{{ $assessment->id }}"

                                        aria-label="Kelola {{ $assessment->nama_assessment }}"

                                        class="{{ $actionButtonClass }}
                                               group/kelola gap-1.5
                                               border-[#4c7b58]
                                               bg-[#4c7b58]
                                               text-white
                                               hover:border-[#2c4a3e]
                                               hover:bg-[#2c4a3e]
                                               hover:text-white
                                               focus-visible:outline-[#4c7b58]"
                                    >

                                        Kelola

                                        <svg
                                            aria-hidden="true"

                                            class="shrink-0
                                                   transition-transform
                                                   duration-[180ms]
                                                   ease-[ease]
                                                   group-aria-expanded/kelola:rotate-180
                                                   motion-reduce:!transition-none"

                                            width="13"
                                            height="13"
                                            viewBox="0 0 20 20"
                                            fill="none"
                                        >

                                            <path
                                                d="m5 8 5 5 5-5"
                                                stroke="currentColor"
                                                stroke-width="1.8"
                                                stroke-linecap="round"
                                                stroke-linejoin="round"
                                            />

                                        </svg>

                                    </button>

                                    {{-- TOMBOL HAPUS --}}

                                    <form
                                        method="POST"

                                        class="m-0 flex shrink-0
                                               items-center justify-center p-0"

                                        action="{{ route('hrd.assessment.destroy', $assessment) }}"

                                        onsubmit="return confirm('Hapus assessment ini? Assessment yang sudah mulai dikerjakan atau memiliki hasil tidak dapat dihapus.')"
                                    >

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
                                                   focus-visible:outline-red-600"
                                        >

                                            Hapus

                                        </button>

                                    </form>

                                    {{-- =========================================
                                         FLOATING DROPDOWN
                                    ========================================= --}}

                                    <div
                                        id="aksi-assessment-{{ $assessment->id }}"

                                        popover="manual"

                                        inert

                                        class="fixed inset-auto
                                               box-border hidden
                                               m-0 p-0

                                               w-[min(240px,calc(100vw_-_16px))]
                                               max-h-[calc(100vh_-_16px)]

                                               overflow-x-hidden
                                               overflow-y-auto
                                               overscroll-contain

                                               rounded-[10px]
                                               border border-[#d9e2db]
                                               bg-white

                                               shadow-[0_6px_20px_rgba(44,74,62,0.12)]

                                               [&:popover-open]:block"
                                    >

                                        <div class="flex flex-col
                                                    gap-0.5 p-[5px]">

                                            {{-- BUAT ASSESSMENT --}}

                                            <a
                                                href="{{ route('hrd.assessment.salin', $assessment) }}"

                                                class="{{ $dropdownLinkClass }}
                                                       mb-0.5 !font-semibold
                                                       bg-[#eef4ef]
                                                       hover:bg-[#e0ebe2]"
                                            >

                                                Buat Assessment

                                            </a>

                                            {{-- DETAIL ASSESSMENT --}}

                                            <a
                                                href="{{ route('hrd.assessment.show', $assessment) }}"

                                                class="{{ $dropdownLinkClass }}
                                                       hover:bg-[#edf3ee]"
                                            >

                                                Detail Assessment

                                            </a>

                                            {{-- EDIT ASSESSMENT --}}

                                            <a
                                                href="{{ route('hrd.assessment.edit', $assessment) }}"

                                                class="{{ $dropdownLinkClass }}
                                                       hover:bg-[#edf3ee]"
                                            >

                                                Edit Assessment

                                            </a>

                                            {{-- WORD ASSESSMENT --}}

                                            <a
                                                href="{{ route('hrd.assessment.word', $assessment) }}"

                                                class="{{ $dropdownLinkClass }}
                                                       hover:bg-[#edf3ee]"
                                            >

                                                Word Assessment

                                            </a>

                                        </div>

                                    </div>

                                </div>

                            </td>

                        </tr>

                    @empty

                        {{-- =========================================
                             DATA KOSONG
                        ========================================= --}}

                        <tr>

                            <td colspan="9"
                                class="px-6 py-12 text-center">

                                <p class="text-sm font-semibold
                                          text-gray-600">

                                    Belum ada assessment.

                                </p>

                                <p class="mt-1 text-xs text-gray-400">

                                    Data assessment akan ditampilkan di sini.

                                </p>

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- =========================================
             PAGINATION
        ========================================= --}}

        @if ($assessments->hasPages())

            <div class="w-full min-w-0 overflow-x-auto
                        border-t border-[#e0e5df]
                        px-5 py-4">

                {{ $assessments->withQueryString()->links() }}

            </div>

        @endif

    </section>

</div>

{{-- =========================================
     JAVASCRIPT
     Digunakan untuk interaksi dan posisi dropdown
========================================= --}}

<script>

    (() => {

        const page = document.querySelector('.assessment-page');

        if (!page) {
            return;
        }

        const tableWrapper = page.querySelector(
            '[data-assessment-table-wrapper]'
        );

        /* =========================================
           STATUS TOGGLE SWITCH
        ========================================= */

        page.addEventListener('submit', (event) => {

            const form = event.target;

            if (!form.matches('[data-status-form]')) {
                return;
            }

            /*
             * Mencegah pengiriman status berulang.
             */

            if (form.dataset.submitting === 'true') {

                event.preventDefault();

                return;

            }

            form.dataset.submitting = 'true';

            form.setAttribute('aria-busy', 'true');

        });

        /* =========================================
           RESET FORM KETIKA HALAMAN DIBUKA KEMBALI
        ========================================= */

        window.addEventListener('pageshow', () => {

            page.querySelectorAll('[data-status-form]')
                .forEach((form) => {

                    delete form.dataset.submitting;

                    form.removeAttribute('aria-busy');

                });

        });

        /* =========================================
           FLOATING DROPDOWN
        ========================================= */

        let activeButton = null;
        let activePanel = null;
        let dropdownAnimation = null;

        /* =========================================
           MENGATUR POSISI DROPDOWN
        ========================================= */

        function positionPanel() {

            if (!activeButton || !activePanel) {
                return;
            }

            const rect = activeButton.getBoundingClientRect();

            const margin = 8;
            const gap = 6;

            const viewportWidth =
                document.documentElement.clientWidth;

            const viewportHeight =
                document.documentElement.clientHeight;

            /*
             * Tutup dropdown jika tombol sudah
             * berada di luar area layar.
             */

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
             * Memastikan tombol masih berada
             * di dalam area tabel.
             */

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

            /*
             * Ruang di bawah tombol.
             */

            const spaceBelow = Math.max(
                0,
                viewportHeight - rect.bottom - gap - margin
            );

            /*
             * Ruang di atas tombol.
             */

            const spaceAbove = Math.max(
                0,
                rect.top - gap - margin
            );

            /*
             * Reset tinggi maksimum sebelum
             * mengukur dropdown.
             */

            activePanel.style.removeProperty('max-height');

            const naturalHeight =
                activePanel.scrollHeight + 2;

            /*
             * Buka ke atas apabila ruang di bawah
             * tidak mencukupi.
             */

            const openAbove =
                naturalHeight > spaceBelow &&
                spaceAbove > spaceBelow;

            const availableSpace = openAbove
                ? spaceAbove
                : spaceBelow;

            if (availableSpace <= 0) {

                closeMenu();

                return;

            }

            /*
             * Tinggi maksimum berdasarkan ruang
             * yang tersedia di layar.
             */

            activePanel.style.maxHeight =
                `${availableSpace}px`;

            const panelWidth =
                activePanel.offsetWidth;

            const panelHeight =
                activePanel.offsetHeight;

            /*
             * Mencegah dropdown keluar dari
             * batas kanan dan kiri layar.
             */

            const left = Math.max(
                margin,
                Math.min(
                    rect.left,
                    viewportWidth - panelWidth - margin
                )
            );

            const top = openAbove
                ? rect.top - gap - panelHeight
                : rect.bottom + gap;

            /*
             * Posisi dihitung secara dinamis.
             * Tidak memengaruhi tinggi baris tabel.
             */

            activePanel.style.left =
                `${left}px`;

            activePanel.style.top =
                `${Math.max(margin, top)}px`;

        }

        /* =========================================
           ANIMASI DROPDOWN
        ========================================= */

        function animatePanel(panel) {

            const reducedMotion = window.matchMedia(
                '(prefers-reduced-motion: reduce)'
            ).matches;

            if (
                reducedMotion ||
                typeof panel.animate !== 'function'
            ) {
                return;
            }

            dropdownAnimation = panel.animate(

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

        /* =========================================
           MENUTUP DROPDOWN
        ========================================= */

        function closeMenu(restoreFocus = false) {

            if (!activeButton || !activePanel) {
                return;
            }

            const button = activeButton;
            const panel = activePanel;

            activeButton = null;
            activePanel = null;

            button.setAttribute(
                'aria-expanded',
                'false'
            );

            if (dropdownAnimation) {

                dropdownAnimation.cancel();

                dropdownAnimation = null;

            }

            if (panel.matches(':popover-open')) {

                panel.hidePopover();

            }

            panel.inert = true;

            if (restoreFocus) {

                button.focus({
                    preventScroll: true
                });

            }

        }

        /* =========================================
           MEMBUKA DROPDOWN
        ========================================= */

        function openMenu(button, keyboard = false) {

            const panelId =
                button.getAttribute('aria-controls');

            const panel =
                document.getElementById(panelId);

            if (!panel) {
                return;
            }

            activeButton = button;
            activePanel = panel;

            panel.inert = false;

            button.setAttribute(
                'aria-expanded',
                'true'
            );

            panel.style.removeProperty('max-height');

            /*
             * Native Popover membuat dropdown
             * mengambang di atas tabel.
             */

            panel.showPopover();

            positionPanel();

            /*
             * Pastikan dropdown masih terbuka
             * setelah pengaturan posisi.
             */

            if (activePanel !== panel) {
                return;
            }

            animatePanel(panel);

            /*
             * Mendukung navigasi keyboard.
             */

            if (keyboard) {

                panel.querySelector('a')?.focus({
                    preventScroll: true
                });

            }

        }

        /* =========================================
           EVENT KLIK DROPDOWN
        ========================================= */

        document.addEventListener('click', (event) => {

            if (!(event.target instanceof Element)) {
                return;
            }

            const button = event.target.closest(
                '[data-kelola-toggle]'
            );

            /*
             * Klik tombol Kelola.
             */

            if (button && page.contains(button)) {

                const shouldOpen =
                    activeButton !== button;

                closeMenu();

                if (shouldOpen) {

                    openMenu(
                        button,
                        event.detail === 0
                    );

                }

                return;

            }

            if (!activePanel) {
                return;
            }

            /*
             * Klik salah satu menu dropdown.
             */

            if (activePanel.contains(event.target)) {

                if (event.target.closest('a')) {

                    closeMenu(true);

                }

            } else {

                /*
                 * Klik di luar dropdown.
                 */

                closeMenu();

            }

        });

        /* =========================================
           TUTUP DROPDOWN DENGAN ESCAPE
        ========================================= */

        document.addEventListener('keydown', (event) => {

            if (
                event.key === 'Escape' &&
                activeButton
            ) {

                event.preventDefault();

                closeMenu(true);

            }

        });

        /* =========================================
           TUTUP DROPDOWN JIKA FOKUS BERPINDAH
        ========================================= */

        document.addEventListener('focusin', (event) => {

            if (!activeButton || !activePanel) {
                return;
            }

            const group =
                activeButton.closest('[data-kelola]');

            const focusInsideGroup =
                group && group.contains(event.target);

            const focusInsidePanel =
                activePanel.contains(event.target);

            if (
                !focusInsideGroup &&
                !focusInsidePanel
            ) {

                closeMenu();

            }

        });

        /* =========================================
           TUTUP DROPDOWN KETIKA SCROLL
        ========================================= */

        window.addEventListener('scroll', (event) => {

            if (!activePanel) {
                return;
            }

            const scrollInsideDropdown =
                event.target instanceof Node &&
                activePanel.contains(event.target);

            if (!scrollInsideDropdown) {

                closeMenu();

            }

        }, true);

        /* =========================================
           RESPONSIVE WINDOW
        ========================================= */

        window.addEventListener('resize', () => {

            positionPanel();

        });

        /* =========================================
           RESPONSIVE SIDEBAR
        ========================================= */

        if (
            tableWrapper &&
            typeof ResizeObserver !== 'undefined'
        ) {

            let previousWidth =
                tableWrapper.clientWidth;

            const resizeObserver =
                new ResizeObserver(() => {

                    const currentWidth =
                        tableWrapper.clientWidth;

                    if (currentWidth !== previousWidth) {

                        previousWidth = currentWidth;

                        /*
                         * Tutup dropdown ketika sidebar
                         * dibuka atau ditutup agar posisi
                         * dropdown tidak tertinggal.
                         */

                        closeMenu();

                    }

                });

            resizeObserver.observe(tableWrapper);

        }

    })();

</script>

@endsection