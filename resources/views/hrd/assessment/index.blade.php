
@extends('layouts.hrd')

@section('title', 'Manajemen Assessment')
@section('page_title', 'Manajemen Assessment')

@section('content')

@php
    $kategoriAssessment = [
        'semua' => 'Semua Assessment',
        'pemindahan_jabatan' => 'Pemindahan Jabatan',
        'peningkatan_skill' => 'Peningkatan Skill',
        'kenaikan_jabatan' => 'Kenaikan Jabatan',
    ];

    $kategori = $kategori ?? 'semua';
    $assessmentTerpilih = $assessmentTerpilih ?? null;
    $filterAktif = filled($assessmentTerpilih);
@endphp

<div class="w-full min-w-0 space-y-5">

    {{-- ========================================
         HEADER HALAMAN
    ======================================== --}}
    <div class="flex flex-col gap-4 border-b border-[#dfe5df]
                pb-5 sm:flex-row sm:items-start sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#304c3f]">
                Manajemen Assessment
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Mengelola assessment, peserta ujian,
                dan status pelaksanaan assessment.
            </p>
        </div>

        <a
            href="{{ route('hrd.assessment.create') }}"
            class="inline-flex h-11 shrink-0 items-center
                   justify-center self-start rounded-lg
                   bg-[#4c7b58] px-6 text-sm font-semibold
                   text-white transition-colors
                   hover:bg-[#304c3f]"
        >
            + Buat Assessment
        </a>

    </div>

    {{-- ========================================
         NOTIFIKASI
    ======================================== --}}
    @if (session('success'))
        <div class="rounded-lg border border-green-200
                    bg-green-50 px-5 py-3 text-sm text-green-800">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-red-200
                    bg-red-50 px-5 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="rounded-lg border border-red-200
                    bg-red-50 px-5 py-3 text-sm text-red-700">

            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    {{-- ========================================
         FILTER ASSESSMENT
    ======================================== --}}
    <section class="rounded-xl border border-[#dfe5df]
                    bg-white p-5">

        <form
            id="form-filter-assessment"
            method="GET"
            action="{{ route('hrd.assessment.index') }}"
            class="flex flex-col gap-3 sm:flex-row sm:items-end"
        >

            {{-- Pertahankan kategori yang aktif --}}
            <input
                type="hidden"
                name="kategori"
                value="{{ $kategori }}"
            >

            {{-- SEARCHABLE DROPDOWN --}}
            <div
                id="assessment-filter-combobox"
                class="relative w-full min-w-0 sm:max-w-md"
            >

                <label
                    for="assessment-filter-trigger"
                    class="mb-2 block text-sm font-semibold
                           text-[#304c3f]"
                >
                    Filter Assessment
                </label>

                {{-- SELECT ASLI UNTUK FORM LARAVEL --}}
                <select
                    id="assessment-filter-select"
                    name="assessment_id"
                    tabindex="-1"
                    aria-hidden="true"
                    class="pointer-events-none absolute
                           bottom-0 left-0 h-px w-px opacity-0"
                >

                    <option value="">
                        Semua Assessment
                    </option>

                    @foreach ($pilihanAssessments as $pilihan)

                        <option
                            value="{{ $pilihan->id }}"
                            @selected(
                                (string) $assessmentTerpilih ===
                                (string) $pilihan->id
                            )
                        >
                            {{ $pilihan->nama_assessment }}
                        </option>

                    @endforeach

                </select>

                {{-- TOMBOL PEMBUKA DROPDOWN --}}
                <button
                    type="button"
                    id="assessment-filter-trigger"
                    aria-haspopup="listbox"
                    aria-expanded="false"
                    aria-controls="assessment-filter-panel"
                    class="flex h-11 w-full items-center
                           justify-between gap-3 rounded-lg
                           border border-[#dfe5df]
                           bg-white px-4 text-left
                           text-sm text-[#304c3f]
                           outline-none transition-colors
                           hover:border-[#4c7b58]
                           focus:border-[#4c7b58]
                           focus:ring-2 focus:ring-[#4c7b58]/10"
                >

                    <span
                        id="assessment-filter-selected"
                        class="truncate"
                    >
                        Semua Assessment
                    </span>

                    <svg
                        id="assessment-filter-chevron"
                        class="h-4 w-4 shrink-0 text-gray-500
                               transition-transform"
                        viewBox="0 0 24 24"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="2"
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        aria-hidden="true"
                    >
                        <path d="m6 9 6 6 6-6"></path>
                    </svg>

                </button>

                {{-- PANEL DROPDOWN --}}
                <div
                    id="assessment-filter-panel"
                    class="absolute left-0 right-0 top-full
                           z-50 mt-1 hidden overflow-hidden
                           rounded-lg border border-[#dfe5df]
                           bg-white shadow-lg"
                >

                    {{-- KOLOM PENCARIAN --}}
                    <div class="border-b border-[#e8ece8] p-2">

                        <input
                            type="search"
                            id="assessment-filter-search"
                            autocomplete="off"
                            aria-label="Cari nama assessment"
                            placeholder="Cari nama assessment..."
                            class="h-10 w-full rounded-md
                                   border border-[#dfe5df]
                                   bg-white px-3 text-sm
                                   text-gray-800 outline-none
                                   placeholder:text-gray-400
                                   focus:border-[#4c7b58]"
                        >

                    </div>

                    {{-- DAFTAR PILIHAN --}}
                    <div
                        id="assessment-filter-options"
                        role="listbox"
                        aria-label="Daftar assessment"
                        class="max-h-60 overflow-y-auto p-1"
                    >

                        <button
                            type="button"
                            role="option"
                            aria-selected="false"
                            data-assessment-option
                            data-value=""
                            data-name="Semua Assessment"
                            class="block w-full rounded-md
                                   px-3 py-2.5 text-left
                                   text-sm text-gray-700
                                   transition-colors
                                   hover:bg-[#f4f6f3]"
                        >
                            Semua Assessment
                        </button>

                        @foreach ($pilihanAssessments as $pilihan)

                            <button
                                type="button"
                                role="option"
                                aria-selected="false"
                                data-assessment-option
                                data-value="{{ $pilihan->id }}"
                                data-name="{{ $pilihan->nama_assessment }}"
                                class="block w-full rounded-md
                                       px-3 py-2.5 text-left
                                       text-sm text-gray-700
                                       transition-colors
                                       hover:bg-[#f4f6f3]
                                       hover:text-[#304c3f]"
                            >
                                {{ $pilihan->nama_assessment }}
                            </button>

                        @endforeach

                    </div>

                    {{-- PESAN TIDAK DITEMUKAN --}}
                    <p
                        id="assessment-filter-empty"
                        class="hidden px-4 py-5
                               text-center text-sm text-gray-500"
                    >
                        Assessment tidak ditemukan.
                    </p>

                </div>

            </div>

            {{-- RESET --}}
            <a
                href="{{ route('hrd.assessment.index', [
                    'kategori' => $kategori
                ]) }}"
                class="inline-flex h-11 min-w-[110px]
                       items-center justify-center
                       rounded-lg border border-red-300
                       bg-white px-6 text-sm font-semibold
                       text-red-600 transition-colors
                       hover:border-red-500 hover:bg-red-50"
            >
                Reset
            </a>

        </form>

        {{-- ========================================
             EMPAT KATEGORI ASSESSMENT
        ======================================== --}}
        <nav
            aria-label="Filter jenis assessment"
            class="mt-5 grid grid-cols-1 gap-2
                   sm:grid-cols-2 xl:grid-cols-4"
        >

            @foreach ($kategoriAssessment as $nilaiKategori => $labelKategori)

                <a
                    href="{{ route('hrd.assessment.index', [
                        'kategori' => $nilaiKategori
                    ]) }}"
                    @if ($kategori === $nilaiKategori)
                        aria-current="page"
                    @endif
                    class="inline-flex min-h-11 items-center
                           justify-center rounded-lg border
                           px-3 py-2 text-center
                           text-sm font-semibold
                           transition-colors duration-200
                           {{ $kategori === $nilaiKategori
                                ? 'border-[#4c7b58] bg-[#4c7b58] text-white'
                                : 'border-[#dfe5df] bg-white text-[#304c3f] hover:border-[#4c7b58] hover:bg-[#f4f6f3]' }}"
                >
                    {{ $labelKategori }}
                </a>

            @endforeach

        </nav>

    </section>

    {{-- ========================================
         DAFTAR ASSESSMENT
    ======================================== --}}
    <section class="overflow-hidden rounded-xl
                    border border-[#dfe5df] bg-white">

        {{-- HEADER TABEL --}}
        <div class="flex flex-col gap-3 border-b
                    border-[#dfe5df] px-5 py-4
                    sm:flex-row sm:items-center sm:justify-between">

            <div>
                <h2 class="text-base font-bold text-[#304c3f]">
                    Daftar Assessment
                </h2>

                <p class="mt-1 text-xs text-gray-500">
                    Assessment yang terdaftar berdasarkan
                    kategori dan assessment yang dipilih.
                </p>
            </div>

            <div class="flex items-center gap-2">

                <span class="text-xs text-gray-500">
                    {{ $filterAktif || $kategori !== 'semua'
                        ? 'Hasil Ditemukan'
                        : 'Total Assessment' }}
                </span>

                <span
                    class="rounded-md bg-[#e8eee9]
                           px-3 py-1.5 text-xs
                           font-bold text-[#304c3f]"
                >
                    {{ $assessments->total() }}
                </span>

            </div>

        </div>

        {{-- TABEL --}}
        <div class="overflow-x-auto">

            <table class="w-full min-w-[1120px]
                          border-collapse text-sm">

                <thead
                    class="bg-[#f4f6f3] text-xs
                           uppercase tracking-wide
                           text-[#304c3f]"
                >

                    <tr>
                        <th class="px-4 py-4 text-left font-bold">
                            No
                        </th>

                        <th class="px-4 py-4 text-left font-bold">
                            Assessment
                        </th>

                        <th class="px-4 py-4 text-left font-bold">
                            Jabatan
                        </th>

                        <th class="px-4 py-4 text-left font-bold">
                            Departemen
                        </th>

                        <th class="px-4 py-4 text-center font-bold">
                            Standar Nilai
                        </th>

                        <th class="px-4 py-4 text-center font-bold">
                            Durasi
                        </th>

                        <th class="px-4 py-4 text-center font-bold">
                            Peserta
                        </th>

                        <th class="px-4 py-4 text-center font-bold">
                            Status
                        </th>

                        <th class="px-4 py-4 text-center font-bold">
                            Aksi
                        </th>
                    </tr>

                </thead>

                <tbody class="divide-y divide-[#e8ece8]">

                    @forelse ($assessments as $index => $assessment)

                        <tr class="transition-colors hover:bg-[#fafbf9]">

                            {{-- NOMOR --}}
                            <td class="px-4 py-4 text-gray-600">
                                {{ $assessments->firstItem() + $index }}.
                            </td>

                            {{-- NAMA ASSESSMENT --}}
                            <td class="px-4 py-4">

                                <p class="font-semibold text-gray-800">
                                    {{ $assessment->nama_assessment }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    Bank Soal:
                                    {{ $assessment->soalUpload?->nama_file_tampilan
                                        ?? $assessment->soalUpload?->nama_file
                                        ?? '-' }}
                                </p>

                            </td>

                            {{-- JABATAN --}}
                            <td class="px-4 py-4 text-gray-700">
                                {{ $assessment->jabatan?->nama_jabatan ?? '-' }}
                            </td>

                            {{-- DEPARTEMEN --}}
                            <td class="px-4 py-4 text-gray-700">
                                {{ $assessment->departemen?->nama_departemen ?? '-' }}
                            </td>

                            {{-- STANDAR NILAI --}}
                            <td
                                class="px-4 py-4 text-center
                                       font-semibold text-gray-800"
                            >
                                {{ number_format((float) $assessment->standar_nilai, 0) }}
                            </td>

                            {{-- DURASI --}}
                            <td class="px-4 py-4 text-center text-gray-700">
                                {{ $assessment->durasi }} menit
                            </td>

                            {{-- PESERTA --}}
                            <td class="px-4 py-4 text-center text-gray-700">
                                {{ $assessment->peserta_count ?? 0 }} orang
                            </td>

                            {{-- ========================================
                                 TOGGLE STATUS
                            ======================================== --}}
                            <td class="px-4 py-4 text-center">

                                @if (in_array(
                                    $assessment->status,
                                    ['aktif', 'draft'],
                                    true
                                ))

                                    @php
                                        $isActive =
                                            $assessment->status === 'aktif';
                                    @endphp

                                    <form
                                        method="POST"
                                        action="{{ route('hrd.assessment.toggle-status', $assessment) }}"
                                        class="inline-block"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            role="switch"
                                            aria-checked="{{ $isActive ? 'true' : 'false' }}"
                                            aria-label="{{ $isActive ? 'Nonaktifkan' : 'Aktifkan' }} {{ $assessment->nama_assessment }}"
                                            title="{{ $isActive ? 'Nonaktifkan Assessment' : 'Aktifkan Assessment' }}"
                                            class="inline-flex items-center
                                                   justify-center gap-2
                                                   rounded-lg p-1
                                                   focus-visible:outline
                                                   focus-visible:outline-2
                                                   focus-visible:outline-[#4c7b58]"
                                        >

                                            <span
                                                class="relative inline-flex
                                                       h-6 w-11 shrink-0
                                                       rounded-full
                                                       transition-colors
                                                       {{ $isActive
                                                            ? 'bg-[#4c7b58]'
                                                            : 'bg-gray-300' }}"
                                            >

                                                <span
                                                    class="absolute top-0.5
                                                           h-5 w-5 rounded-full
                                                           bg-white shadow-sm
                                                           transition-all
                                                           {{ $isActive
                                                                ? 'left-[22px]'
                                                                : 'left-0.5' }}"
                                                ></span>

                                            </span>

                                            <span
                                                class="min-w-[68px]
                                                       text-left text-xs
                                                       font-semibold
                                                       {{ $isActive
                                                            ? 'text-[#304c3f]'
                                                            : 'text-gray-500' }}"
                                            >
                                                {{ $isActive
                                                    ? 'Aktif'
                                                    : 'Tidak Aktif' }}
                                            </span>

                                        </button>
                                    </form>

                                @elseif ($assessment->status === 'selesai')

                                    <span
                                        class="inline-flex rounded-md
                                               bg-[#e9eeea] px-3 py-1.5
                                               text-xs font-semibold
                                               text-[#304c3f]"
                                    >
                                        Selesai
                                    </span>

                                @else

                                    <span
                                        class="inline-flex rounded-md
                                               bg-red-50 px-3 py-1.5
                                               text-xs font-semibold
                                               text-red-700"
                                    >
                                        Dibatalkan
                                    </span>

                                @endif

                            </td>

                            {{-- ========================================
                                 TOMBOL AKSI
                            ======================================== --}}
                            <td class="px-4 py-4">

                                <div
                                    class="flex items-center
                                           justify-center gap-2"
                                >

                                    {{-- DETAIL --}}
                                    <a
                                        href="{{ route('hrd.assessment.show', $assessment) }}"
                                        class="inline-flex h-10 min-w-[75px]
                                               items-center justify-center
                                               rounded-lg border
                                               border-[#c9d4df]
                                               bg-white px-3
                                               text-xs font-semibold
                                               text-[#304c3f]
                                               transition-colors
                                               hover:border-[#4c7b58]
                                               hover:bg-[#4c7b58]
                                               hover:text-white"
                                    >
                                        Detail
                                    </a>

                                    {{-- EDIT --}}
                                    <a
                                        href="{{ route('hrd.assessment.edit', $assessment) }}"
                                        class="inline-flex h-10 min-w-[70px]
                                               items-center justify-center
                                               rounded-lg border
                                               border-[#e3b535]
                                               bg-[#e3b535] px-3
                                               text-xs font-semibold
                                               text-gray-900
                                               transition-colors
                                               hover:bg-[#c99b25]"
                                    >
                                        Edit
                                    </a>

                                    {{-- HAPUS --}}
                                    <form
                                        method="POST"
                                        action="{{ route('hrd.assessment.destroy', $assessment) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus assessment ini?')"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="inline-flex h-10
                                                   min-w-[75px]
                                                   items-center
                                                   justify-center
                                                   rounded-lg border
                                                   border-red-300
                                                   bg-white px-3
                                                   text-xs font-semibold
                                                   text-red-700
                                                   transition-colors
                                                   hover:border-red-700
                                                   hover:bg-red-700
                                                   hover:text-white"
                                        >
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="9"
                                class="px-6 py-12 text-center"
                            >

                                @if ($filterAktif || $kategori !== 'semua')

                                    <p class="text-sm font-semibold text-gray-600">
                                        Assessment tidak ditemukan.
                                    </p>

                                    <p class="mt-1 text-xs text-gray-500">
                                        Tidak ada assessment yang sesuai
                                        dengan filter yang dipilih.
                                    </p>

                                    <a
                                        href="{{ route('hrd.assessment.index') }}"
                                        class="mt-3 inline-block
                                               text-sm font-semibold
                                               text-[#4c7b58]
                                               hover:underline"
                                    >
                                        Tampilkan semua assessment
                                    </a>

                                @else

                                    <p class="text-sm font-semibold text-gray-600">
                                        Belum ada assessment.
                                    </p>

                                    <p class="mt-1 text-xs text-gray-400">
                                        Assessment akan ditampilkan
                                        setelah data ditambahkan.
                                    </p>

                                @endif

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- ========================================
             PAGINATION
        ======================================== --}}
        @if ($assessments->hasPages())

            <div class="border-t border-[#dfe5df] px-5 py-4">
                {{ $assessments->withQueryString()->links() }}
            </div>

        @endif

    </section>

</div>

{{-- ========================================
     JAVASCRIPT SEARCHABLE DROPDOWN
======================================== --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById(
        'assessment-filter-combobox'
    );

    const select = document.getElementById(
        'assessment-filter-select'
    );

    const trigger = document.getElementById(
        'assessment-filter-trigger'
    );

    const panel = document.getElementById(
        'assessment-filter-panel'
    );

    const search = document.getElementById(
        'assessment-filter-search'
    );

    const selectedText = document.getElementById(
        'assessment-filter-selected'
    );

    const chevron = document.getElementById(
        'assessment-filter-chevron'
    );

    const empty = document.getElementById(
        'assessment-filter-empty'
    );

    const form = document.getElementById(
        'form-filter-assessment'
    );

    if (
        !container ||
        !select ||
        !trigger ||
        !panel ||
        !search ||
        !selectedText ||
        !chevron ||
        !empty ||
        !form
    ) {
        return;
    }

    const options = Array.from(
        container.querySelectorAll(
            '[data-assessment-option]'
        )
    );

    // =====================================
    // NORMALISASI PENCARIAN
    // =====================================
    function normalize(text) {
        return String(text ?? '')
            .trim()
            .toLocaleLowerCase('id-ID')
            .replace(/\s+/g, ' ');
    }

    // =====================================
    // SINKRONKAN PILIHAN
    // =====================================
    function syncSelection() {

        const selectedOption =
            select.options[select.selectedIndex];

        selectedText.textContent = selectedOption
            ? selectedOption.textContent.trim()
            : 'Semua Assessment';

        options.forEach(option => {

            const active =
                option.dataset.value === select.value;

            option.setAttribute(
                'aria-selected',
                String(active)
            );

            option.classList.toggle(
                'bg-[#f4f6f3]',
                active
            );

            option.classList.toggle(
                'font-semibold',
                active
            );

            option.classList.toggle(
                'text-[#304c3f]',
                active
            );

        });
    }

    // =====================================
    // FILTER NAMA ASSESSMENT
    // =====================================
    function filterOptions() {

        const keyword = normalize(search.value);

        let visibleCount = 0;

        options.forEach(option => {

            const matches = normalize(
                option.dataset.name
            ).includes(keyword);

            option.classList.toggle(
                'hidden',
                !matches
            );

            if (matches) {
                visibleCount++;
            }

        });

        empty.classList.toggle(
            'hidden',
            visibleCount !== 0
        );
    }

    // =====================================
    // BUKA DROPDOWN
    // =====================================
    function openDropdown() {

        panel.classList.remove('hidden');

        trigger.setAttribute(
            'aria-expanded',
            'true'
        );

        chevron.classList.add('rotate-180');

        search.value = '';

        filterOptions();

        search.focus();
    }

    // =====================================
    // TUTUP DROPDOWN
    // =====================================
    function closeDropdown() {

        panel.classList.add('hidden');

        trigger.setAttribute(
            'aria-expanded',
            'false'
        );

        chevron.classList.remove('rotate-180');
    }

    // =====================================
    // EVENT TOMBOL DROPDOWN
    // =====================================
    trigger.addEventListener('click', function () {

        if (panel.classList.contains('hidden')) {
            openDropdown();
        } else {
            closeDropdown();
        }

    });

    // =====================================
    // EVENT PENCARIAN
    // =====================================
    search.addEventListener('input', filterOptions);

    // =====================================
    // EVENT MEMILIH ASSESSMENT
    // =====================================
    options.forEach(option => {

        option.addEventListener('click', function () {

            select.value = option.dataset.value;

            syncSelection();

            closeDropdown();

            // Langsung jalankan filter.
            form.requestSubmit();

        });

    });

    // =====================================
    // KLIK DI LUAR DROPDOWN
    // =====================================
    document.addEventListener('click', function (event) {

        if (!container.contains(event.target)) {
            closeDropdown();
        }

    });

    // =====================================
    // TOMBOL ESCAPE
    // =====================================
    container.addEventListener('keydown', function (event) {

        if (
            event.key === 'Escape' &&
            !panel.classList.contains('hidden')
        ) {

            event.preventDefault();

            closeDropdown();

            trigger.focus();
        }

    });

    // =====================================
    // INISIALISASI
    // =====================================
    syncSelection();

});
</script>

@endsection
