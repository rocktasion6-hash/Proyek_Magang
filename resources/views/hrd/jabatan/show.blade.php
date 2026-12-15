@extends('layouts.hrd')

@section('title', 'Detail Jabatan')
@section('page_title', 'Detail Jabatan')
@section('page_description', 'Informasi jabatan, daftar karyawan, dan assessment terkait.')

@section('content')

@php

    $isStruktural = $jabatan->tipe_jabatan === 'struktural';

    $isCrew = mb_strtolower(trim($jabatan->nama_jabatan)) === 'crew';

    $karyawans = $jabatan->karyawans;
    $assessments = $jabatan->assessments;

    $labelUrutan = [
        1 => 'Wakil Foreman',
        2 => 'Foreman',
        3 => 'Wakil Supervisor',
        4 => 'Supervisor',
        5 => 'Wakil General Manager',
        6 => 'Manager',
    ];

    $sectionClass = '
        box-border w-full min-w-0 rounded-xl
        border border-[#e0e5df] bg-white p-4 sm:p-5
    ';

    $sectionTitleClass = '
        relative flex min-h-[46px] flex-wrap
        items-center justify-between gap-3
        rounded-lg bg-[#f4f6f3] py-3 pl-5 pr-4
    ';

    $sectionLineClass = '
        absolute bottom-2 left-0 top-2
        w-[5px] rounded-full bg-[#4c7b58]
    ';

    $fieldRowClass = '
        grid min-w-0 grid-cols-1 gap-2 py-4
        sm:grid-cols-[200px_minmax(0,1fr)] sm:gap-5
    ';

    $fieldLabelClass = 'text-sm font-medium text-gray-500';

    $fieldValueClass = '
        min-w-0 text-sm font-semibold text-gray-800
        leading-relaxed [overflow-wrap:anywhere]
    ';

    $buttonClass = '
        inline-flex h-10 items-center justify-center
        whitespace-nowrap rounded-lg border px-4
        text-sm font-semibold transition-colors duration-200
    ';

    $outlineButtonClass = '
        border-[#dce3dc] bg-white text-[#304c3f]
        hover:border-[#4c7b58] hover:bg-[#f4f6f3]
    ';

    $tableHeaderClass = '
        px-4 py-3.5 text-xs font-bold
        text-[#304c3f] align-middle whitespace-nowrap
    ';

    $tableBodyClass = '
        px-4 py-4 text-sm leading-relaxed
        align-middle text-gray-700
    ';

    $badgeGreen = '
        inline-flex items-center justify-center
        rounded-md border border-[#d3e3d6]
        bg-[#edf3ee] px-3 py-1.5 text-xs
        font-semibold text-[#4c7b58]
    ';

    $badgeYellow = '
        inline-flex items-center justify-center
        rounded-md border border-[#ead79c]
        bg-[#fdf6df] px-3 py-1.5 text-xs
        font-semibold text-[#806719]
    ';

    $inputClass = '
        h-10 w-full rounded-lg border border-[#dce3dc]
        bg-white px-3 text-sm text-gray-800 outline-none
        focus:border-[#4c7b58]
    ';

@endphp

<div
    id="djJabatanPage"
    class="box-border w-full min-w-0 max-w-full space-y-5"
>

    {{-- PESAN BERHASIL --}}

    @if (session('success'))

        <div
            role="status"
            class="rounded-lg border border-[#d3e3d6]
                   border-l-4 border-l-[#4c7b58]
                   bg-[#edf3ee] px-4 py-3.5
                   text-sm font-medium text-[#304c3f]"
        >
            {{ session('success') }}
        </div>

    @endif

    {{-- =========================================
         INFORMASI JABATAN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        <div class="{{ $sectionTitleClass }}">

            <span class="{{ $sectionLineClass }}"></span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Informasi Jabatan
            </h2>

            <div class="flex flex-wrap items-center gap-2">

                <a
                    href="{{ route('hrd.jabatan.index') }}"
                    class="{{ $buttonClass }} {{ $outlineButtonClass }} min-w-[100px]"
                >
                    Kembali
                </a>

                <a
                    href="{{ route('hrd.jabatan.edit', $jabatan) }}"
                    class="{{ $buttonClass }} min-w-[100px]
                           border-[#e3b535] bg-[#e3b535] text-[#304c3f]
                           hover:bg-[#d2a52d]"
                >
                    Edit
                </a>

            </div>

        </div>

        <p class="mb-4 mt-4 text-sm text-gray-500">
            Informasi jabatan, tipe, level, dan jumlah karyawan.
        </p>

        <dl class="divide-y divide-[#e8ece8]">

            {{-- NAMA JABATAN --}}

            <div class="{{ $fieldRowClass }}">

                <dt class="{{ $fieldLabelClass }}">
                    Nama Jabatan
                </dt>

                <dd class="{{ $fieldValueClass }}">
                    {{ $jabatan->nama_jabatan }}
                </dd>

            </div>

            {{-- TIPE JABATAN --}}

            <div class="{{ $fieldRowClass }} items-center">

                <dt class="{{ $fieldLabelClass }}">
                    Tipe Jabatan
                </dt>

                <dd>

                    <span class="{{ $isStruktural ? $badgeYellow : $badgeGreen }}">

                        {{ $isStruktural ? 'Struktural' : 'Operasional' }}

                    </span>

                </dd>

            </div>

            {{-- LEVEL ATAU URUTAN STRUKTURAL --}}

            <div class="{{ $fieldRowClass }} items-center">

                <dt class="{{ $fieldLabelClass }}">

                    {{ $isStruktural ? 'Urutan Struktural' : 'Level Jabatan' }}

                </dt>

                <dd>

                    @if ($isStruktural)

                        <span class="{{ $badgeYellow }} mr-2">
                            {{ $jabatan->urutan_struktural ?? '-' }}
                        </span>

                        <span class="{{ $fieldValueClass }}">
                            {{ $labelUrutan[$jabatan->urutan_struktural] ?? '-' }}
                        </span>

                    @elseif ($isCrew)

                        <span
                            class="inline-flex rounded-md
                                   border border-gray-200 bg-gray-100
                                   px-3 py-1.5 text-xs font-medium text-gray-600"
                        >
                            Crew (Jabatan Awal)
                        </span>

                    @elseif ($jabatan->level_jabatan !== null)

                        <span class="{{ $badgeYellow }}">
                            Level {{ $jabatan->level_jabatan }}
                        </span>

                    @else

                        <span class="text-sm text-gray-400">-</span>

                    @endif

                </dd>

            </div>

            {{-- JUMLAH KARYAWAN --}}

            <div class="{{ $fieldRowClass }} items-center">

                <dt class="{{ $fieldLabelClass }}">
                    Jumlah Karyawan
                </dt>

                <dd>

                    <span class="{{ $badgeGreen }}">
                        {{ $karyawans->count() }} Orang
                    </span>

                </dd>

            </div>

            {{-- DESKRIPSI --}}

            <div class="{{ $fieldRowClass }}">

                <dt class="{{ $fieldLabelClass }}">
                    Deskripsi
                </dt>

                <dd
                    class="whitespace-pre-line text-sm leading-7
                           text-gray-700 [overflow-wrap:anywhere]"
                >

                    {{ filled($jabatan->deskripsi)
                        ? trim($jabatan->deskripsi)
                        : 'Belum ada deskripsi jabatan.' }}

                </dd>

            </div>

        </dl>

    </section>

    {{-- =========================================
         DAFTAR KARYAWAN
    ========================================= --}}

    <section class="{{ $sectionClass }}" data-live-filter-section>

        <div class="{{ $sectionTitleClass }}">

            <span class="{{ $sectionLineClass }}"></span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Karyawan pada Jabatan Ini
            </h2>

            <div class="flex flex-wrap items-center gap-2">

                <div class="w-full sm:w-[250px]">

                    <input
                        type="search"
                        data-filter-input
                        placeholder="Cari nama atau NIK..."
                        aria-label="Cari nama atau NIK karyawan"
                        autocomplete="off"
                        class="{{ $inputClass }}"
                    >

                </div>

                <button
                    type="button"
                    data-filter-reset
                    class="{{ $buttonClass }} {{ $outlineButtonClass }} w-[76px]"
                >
                    Reset
                </button>

            </div>

        </div>

        <div class="my-4 flex items-center justify-between gap-3">

            <p class="text-sm text-gray-500">
                Daftar karyawan yang menempati jabatan ini.
            </p>

            <span
                data-filter-count
                data-item-label="Karyawan"
                role="status"
                aria-live="polite"
                class="{{ $badgeGreen }}"
            >
                {{ $karyawans->count() }} Karyawan
            </span>

        </div>

        <div class="w-full overflow-x-auto rounded-lg border border-[#e0e5df]">

            <table class="w-full min-w-[640px] table-fixed border-collapse">

                <colgroup>
                    <col class="w-[60px]">
                    <col class="w-[160px]">
                    <col class="w-[40%]">
                    <col>
                </colgroup>

                <thead class="border-b border-[#e0e5df] bg-[#f4f6f3]">

                    <tr>

                        <th class="{{ $tableHeaderClass }} text-center">No</th>

                        <th class="{{ $tableHeaderClass }} text-left">NIK</th>

                        <th class="{{ $tableHeaderClass }} text-left">Nama Karyawan</th>

                        <th class="{{ $tableHeaderClass }} text-left">Departemen</th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-[#e8ece8]">

                    @forelse ($karyawans as $karyawan)

                        <tr
                            data-filter-row
                            data-search="{{ $karyawan->nama . ' ' . $karyawan->nik }}"
                            class="hover:bg-[#fafbf9] [&[hidden]]:!hidden"
                        >

                            <td
                                data-row-number
                                class="{{ $tableBodyClass }} text-center"
                            >
                                {{ $loop->iteration }}
                            </td>

                            <td class="{{ $tableBodyClass }}">
                                {{ $karyawan->nik }}
                            </td>

                            <td class="{{ $tableBodyClass }} font-semibold text-[#304c3f]">
                                {{ $karyawan->nama }}
                            </td>

                            <td class="{{ $tableBodyClass }}">
                                {{ $karyawan->departemen?->nama_departemen ?? '-' }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="px-5 py-10 text-center text-sm text-gray-500">
                                Belum ada karyawan yang menempati jabatan ini.
                            </td>

                        </tr>

                    @endforelse

                    <tr data-filter-empty hidden class="[&[hidden]]:!hidden">

                        <td colspan="4" class="px-5 py-10 text-center">

                            <p class="text-sm font-semibold text-gray-700">
                                Karyawan tidak ditemukan
                            </p>

                            <button
                                type="button"
                                data-filter-reset
                                class="mt-3 text-sm font-semibold text-[#4c7b58] hover:underline"
                            >
                                Reset Pencarian
                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </section>

    {{-- =========================================
         ASSESSMENT TERKAIT
    ========================================= --}}

    <section class="{{ $sectionClass }}" data-live-filter-section>

        <div class="{{ $sectionTitleClass }}">

            <span class="{{ $sectionLineClass }}"></span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Assessment yang Menggunakan Jabatan Ini
            </h2>

            <div class="flex flex-wrap items-center gap-2">

                <div class="w-full sm:w-[250px]">

                    <input
                        type="search"
                        data-filter-input
                        placeholder="Cari assessment..."
                        aria-label="Cari nama assessment"
                        autocomplete="off"
                        class="{{ $inputClass }}"
                    >

                </div>

                <button
                    type="button"
                    data-filter-reset
                    class="{{ $buttonClass }} {{ $outlineButtonClass }} w-[76px]"
                >
                    Reset
                </button>

            </div>

        </div>

        <div class="my-4 flex items-center justify-between gap-3">

            <p class="text-sm text-gray-500">
                Daftar assessment yang mengacu pada jabatan ini.
            </p>

            <span
                data-filter-count
                data-item-label="Assessment"
                role="status"
                aria-live="polite"
                class="{{ $badgeGreen }}"
            >
                {{ $assessments->count() }} Assessment
            </span>

        </div>

        <div class="w-full overflow-x-auto rounded-lg border border-[#e0e5df]">

            <table class="w-full min-w-[640px] table-fixed border-collapse">

                <colgroup>
                    <col class="w-[60px]">
                    <col>
                    <col class="w-[150px]">
                    <col class="w-[150px]">
                </colgroup>

                <thead class="border-b border-[#e0e5df] bg-[#f4f6f3]">

                    <tr>

                        <th class="{{ $tableHeaderClass }} text-center">No</th>

                        <th class="{{ $tableHeaderClass }} text-left">Nama Assessment</th>

                        <th class="{{ $tableHeaderClass }} text-center">Standar Nilai</th>

                        <th class="{{ $tableHeaderClass }} text-center">Status</th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-[#e8ece8]">

                    @forelse ($assessments as $assessment)

                        @php

                            $status = mb_strtolower(trim((string) $assessment->status));

                            $statusClass = match ($status) {

                                'aktif', 'active'
                                    => 'border-[#d3e3d6] bg-[#edf3ee] text-[#4c7b58]',

                                'nonaktif', 'non-aktif', 'tidak aktif', 'inactive', 'dibatalkan'
                                    => 'border-red-200 bg-red-50 text-red-700',

                                'selesai'
                                    => 'border-blue-200 bg-blue-50 text-blue-700',

                                default
                                    => 'border-gray-200 bg-gray-100 text-gray-600',

                            };

                        @endphp

                        <tr
                            data-filter-row
                            data-search="{{ $assessment->nama_assessment }}"
                            class="hover:bg-[#fafbf9] [&[hidden]]:!hidden"
                        >

                            <td
                                data-row-number
                                class="{{ $tableBodyClass }} text-center"
                            >
                                {{ $loop->iteration }}
                            </td>

                            <td class="{{ $tableBodyClass }} font-semibold text-[#304c3f]">

                                {{ $assessment->nama_assessment }}

                            </td>

                            {{-- STANDAR NILAI MILIK ASSESSMENT --}}

                            <td class="{{ $tableBodyClass }} text-center font-semibold">

                                {{ number_format($assessment->standar_nilai, 2) }}

                            </td>

                            <td class="{{ $tableBodyClass }} text-center">

                                <span
                                    class="inline-flex rounded-md border px-3 py-1.5
                                           text-xs font-semibold {{ $statusClass }}"
                                >
                                    {{ ucfirst($assessment->status ?? '') ?: '-' }}
                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4" class="px-5 py-10 text-center text-sm text-gray-500">

                                Belum ada assessment yang menggunakan jabatan ini.

                            </td>

                        </tr>

                    @endforelse

                    <tr data-filter-empty hidden class="[&[hidden]]:!hidden">

                        <td colspan="4" class="px-5 py-10 text-center">

                            <p class="text-sm font-semibold text-gray-700">
                                Assessment tidak ditemukan
                            </p>

                            <button
                                type="button"
                                data-filter-reset
                                class="mt-3 text-sm font-semibold text-[#4c7b58] hover:underline"
                            >
                                Reset Pencarian
                            </button>

                        </td>

                    </tr>

                </tbody>

            </table>

        </div>

    </section>

</div>

<script>
    (() => {

        const page = document.getElementById('djJabatanPage');

        if (!page) return;

        const normalize = (value) => {

            return String(value ?? '')
                .toLowerCase()
                .trim()
                .replace(/\s+/g, ' ');

        };

        page.querySelectorAll('[data-live-filter-section]').forEach(section => {

            const input = section.querySelector('[data-filter-input]');

            const count = section.querySelector('[data-filter-count]');

            const empty = section.querySelector('[data-filter-empty]');

            const rows = Array.from(
                section.querySelectorAll('[data-filter-row]')
            );

            if (!input || !count || !empty) return;

            const label = count.dataset.itemLabel || 'Data';

            const applyFilter = () => {

                const keyword = normalize(input.value);

                let visible = 0;

                rows.forEach(row => {

                    const match = normalize(row.dataset.search).includes(keyword);

                    row.hidden = !match;

                    if (match) {

                        visible++;

                        const number = row.querySelector('[data-row-number]');

                        if (number) {
                            number.textContent = visible;
                        }

                    }

                });

                count.textContent = keyword
                    ? `${visible} dari ${rows.length} ${label}`
                    : `${rows.length} ${label}`;

                empty.hidden = !(
                    rows.length > 0 && visible === 0
                );

            };

            input.addEventListener('input', applyFilter);

            section.querySelectorAll('[data-filter-reset]').forEach(button => {

                button.addEventListener('click', () => {

                    input.value = '';

                    applyFilter();

                    input.focus();

                });

            });

            applyFilter();

        });

    })();
</script>

@endsection