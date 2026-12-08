@extends('layouts.hrd')

@section('title', 'Detail Bank Soal')
@section('page_title', 'Detail Bank Soal')
@section('page_description', 'Informasi file Excel dan daftar soal yang tersimpan.')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA BANK SOAL
    |--------------------------------------------------------------------------
    */

    $bankSoal = $upload ?? $soalUpload ?? null;

    if (!$bankSoal) {
        throw new \RuntimeException(
            'Data bank soal tidak tersedia dari controller.'
        );
    }

    $daftarSoal = $bankSoal->soals
        ->sortBy('nomor')
        ->values();

    /*
    |--------------------------------------------------------------------------
    | NAMA TIPE SOAL
    |--------------------------------------------------------------------------
    */

    $namaTipe = [
        'pilihan_ganda' => 'Pilihan Ganda',
        'pilihan_tunggal' => 'Pilihan Ganda',
        'multi_jawaban' => 'Multi Jawaban',
        'benar_salah' => 'Benar / Salah',
    ];

    /*
    |--------------------------------------------------------------------------
    | NAMA TIPE PROSEDUR
    |--------------------------------------------------------------------------
    */

    $namaProsedur = [
        'peraturan_perusahaan' => 'Peraturan Perusahaan',
        'pengoperasian_jabatan' => 'SOP',
        'keselamatan_kerja' => 'K3',
    ];

    /*
    |--------------------------------------------------------------------------
    | PERHITUNGAN JUMLAH SOAL
    |--------------------------------------------------------------------------
    */

    $jumlahPG = $daftarSoal->filter(
        fn ($soal) => in_array(
            $soal->tipe_soal,
            ['pilihan_ganda', 'pilihan_tunggal']
        )
    )->count();

    $jumlahMJ = $daftarSoal
        ->where('tipe_soal', 'multi_jawaban')
        ->count();

    $jumlahBS = $daftarSoal
        ->where('tipe_soal', 'benar_salah')
        ->count();

    $ringkasan = [
        [
            'label' => 'Total Soal',
            'nilai' => $daftarSoal->count()
        ],
        [
            'label' => 'Pilihan Ganda',
            'nilai' => $jumlahPG
        ],
        [
            'label' => 'Multi Jawaban',
            'nilai' => $jumlahMJ
        ],
        [
            'label' => 'Benar / Salah',
            'nilai' => $jumlahBS
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | CLASS TAILWIND
    |--------------------------------------------------------------------------
    */

    $sectionClass = '
        box-border w-full min-w-0
        max-w-full rounded-xl
        border border-[#e0e5df]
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
        w-[5px] rounded-full
        bg-[#4c7b58]
    ';

    $backButtonClass = '
        inline-flex h-10
        min-w-[100px] shrink-0
        items-center justify-center
        whitespace-nowrap rounded-lg
        border border-[#4c7b58]
        bg-[#4c7b58] px-5
        text-sm font-semibold text-white
        transition-colors duration-200
        hover:border-[#2c4a3e]
        hover:bg-[#2c4a3e]
        focus-visible:outline
        focus-visible:outline-2
        focus-visible:outline-offset-2
        focus-visible:outline-[#4c7b58]
    ';

    $informationItemClass = '
        min-w-0 border-b
        border-[#e8ece8]
        py-3
    ';

    $informationLabelClass = '
        text-xs font-medium
        leading-relaxed text-gray-500
    ';

    $informationValueClass = '
        mt-1.5 text-sm font-semibold
        leading-relaxed text-gray-800
        [overflow-wrap:anywhere]
    ';
@endphp

<div class="box-border w-full min-w-0
            max-w-full space-y-5">

    {{-- =========================================
         TOMBOL KEMBALI
    ========================================= --}}

    <div class="flex w-full items-center justify-end">

        <a
            href="{{ route('hrd.soal.index') }}"
            class="{{ $backButtonClass }}"
        >
            Kembali
        </a>

    </div>

    {{-- =========================================
         INFORMASI BANK SOAL
    ========================================= --}}

    <section class="{{ $sectionClass }} p-4 sm:p-5">

        {{-- JUDUL BAGIAN --}}

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}"
            ></span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Informasi Bank Soal
            </h2>

        </div>

        {{-- =========================================
             DETAIL INFORMASI
        ========================================= --}}

        <div class="mt-3 grid min-w-0
                    grid-cols-[repeat(auto-fit,minmax(min(100%,200px),1fr))]
                    gap-x-6 gap-y-1">

            {{-- NAMA FILE --}}

            <div class="{{ $informationItemClass }}">

                <p class="{{ $informationLabelClass }}">
                    Nama File
                </p>

                <p class="{{ $informationValueClass }}">
                    {{ $bankSoal->nama_file_tampilan }}
                </p>

            </div>

            {{-- DEPARTEMEN --}}

            <div class="{{ $informationItemClass }}">

                <p class="{{ $informationLabelClass }}">
                    Departemen
                </p>

                <p class="{{ $informationValueClass }}">
                    {{ $bankSoal->departemen?->nama_departemen ?? '-' }}
                </p>

            </div>

            {{-- JABATAN --}}

            <div class="{{ $informationItemClass }}">

                <p class="{{ $informationLabelClass }}">
                    Jabatan
                </p>

                <p class="{{ $informationValueClass }}">
                    {{ $bankSoal->jabatan?->nama_jabatan ?? '-' }}
                </p>

                @if ($bankSoal->jabatan?->tipe_jabatan === 'operasional'
                    && $bankSoal->jabatan?->level_jabatan !== null)

                    <p class="mt-1 text-xs text-gray-500">
                        Level {{ $bankSoal->jabatan->level_jabatan }}
                    </p>

                @endif

            </div>

            {{-- TANGGAL UPLOAD --}}

            <div class="{{ $informationItemClass }}">

                <p class="{{ $informationLabelClass }}">
                    Tanggal Upload
                </p>

                <p class="{{ $informationValueClass }}
                          tabular-nums">

                    {{ $bankSoal->created_at?->format('d M Y H:i') ?? '-' }}

                </p>

            </div>

        </div>

    </section>

    {{-- =========================================
         RINGKASAN SOAL
    ========================================= --}}

    <section class="{{ $sectionClass }} p-4 sm:p-5">

        {{-- JUDUL BAGIAN --}}

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}"
            ></span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Ringkasan Soal
            </h2>

        </div>

        {{-- =========================================
             CARD RINGKASAN
        ========================================= --}}

        <div class="mt-4 grid min-w-0
                    grid-cols-[repeat(auto-fit,minmax(min(100%,150px),1fr))]
                    gap-3">

            @foreach ($ringkasan as $item)

                <div class="flex min-h-[108px]
                            min-w-0 flex-col
                            justify-between
                            gap-3 rounded-lg border p-4

                            {{ $loop->first
                                ? 'border-[#d4e2d6] bg-[#edf3ee]'
                                : 'border-[#e0e5df] bg-[#fafbf9]' }}">

                    {{-- LABEL --}}

                    <p class="text-xs font-medium
                              leading-relaxed text-gray-500">

                        {{ $item['label'] }}

                    </p>

                    {{-- JUMLAH SOAL --}}

                    <div class="flex items-baseline
                                gap-1.5">

                        <span class="text-2xl font-bold
                                     leading-none tabular-nums
                                     text-[#304c3f]">

                            {{ $item['nilai'] }}

                        </span>

                        <span class="text-xs text-gray-500">
                            Soal
                        </span>

                    </div>

                </div>

            @endforeach

        </div>

    </section>

    {{-- =========================================
         DAFTAR SOAL
    ========================================= --}}

    <section class="{{ $sectionClass }} overflow-hidden">

        {{-- =========================================
             HEADER DAFTAR SOAL
        ========================================= --}}

        <div class="border-b border-[#e0e5df]
                    p-4 sm:p-5">

            <div class="{{ $sectionTitleClass }}
                        flex-wrap justify-between gap-2">

                <span
                    aria-hidden="true"
                    class="{{ $sectionLineClass }}"
                ></span>

                <h2 class="text-base font-bold
                           text-[#304c3f]">

                    Daftar Soal

                </h2>

                <span class="shrink-0 whitespace-nowrap
                             rounded-md bg-[#e8eee9]
                             px-3 py-1.5
                             text-xs font-semibold
                             tabular-nums text-[#304c3f]">

                    {{ $daftarSoal->count() }} Soal

                </span>

            </div>

            <p class="mt-3 text-xs leading-relaxed
                      text-gray-500">

                Klik pada soal untuk melihat pilihan jawaban
                dan kunci jawaban.

            </p>

        </div>

        {{-- =========================================
             LIST DAFTAR SOAL
        ========================================= --}}

        <div class="space-y-3 p-4 sm:p-5">

            @forelse ($daftarSoal as $soal)

                <details class="group/soal min-w-0
                                overflow-hidden rounded-lg
                                border border-[#e0e5df]
                                bg-white
                                open:border-[#c9dbcc]">

                    {{-- =========================================
                         HEADER PERTANYAAN
                    ========================================= --}}

                    <summary class="cursor-pointer list-none
                                    px-4 py-4
                                    transition-colors duration-200
                                    hover:bg-[#f4f6f3]
                                    group-open/soal:bg-[#f4f6f3]
                                    focus-visible:outline
                                    focus-visible:outline-2
                                    focus-visible:outline-offset-[-2px]
                                    focus-visible:outline-[#4c7b58]
                                    [&::-webkit-details-marker]:hidden">

                        <div class="grid min-w-0
                                    grid-cols-[28px_minmax(0,1fr)]
                                    items-start gap-3">

                            {{-- NOMOR SOAL --}}

                            <span class="pt-0.5 text-sm
                                         font-bold tabular-nums
                                         text-[#304c3f]">

                                {{ $loop->iteration }}.

                            </span>

                            {{-- INFORMASI SOAL --}}

                            <div class="min-w-0">

                                {{-- =========================================
                                     TIPE DAN PROSEDUR
                                ========================================= --}}

                                <div class="mb-2.5 flex flex-wrap
                                            items-center justify-between
                                            gap-x-4 gap-y-2">

                                    {{-- LABEL SOAL --}}

                                    <div class="flex min-w-0
                                                flex-wrap items-center
                                                gap-2">

                                        {{-- TIPE SOAL --}}

                                        <span class="rounded-md
                                                     bg-[#e8eee9]
                                                     px-2.5 py-1
                                                     text-xs font-semibold
                                                     leading-relaxed
                                                     text-[#304c3f]">

                                            {{ $namaTipe[$soal->tipe_soal]
                                                ?? ucwords(str_replace(
                                                    '_',
                                                    ' ',
                                                    $soal->tipe_soal ?? '-'
                                                )) }}

                                        </span>

                                        {{-- TIPE PROSEDUR --}}

                                        <span class="rounded-md
                                                     border border-[#e0e5df]
                                                     bg-white
                                                     px-2.5 py-1
                                                     text-xs font-medium
                                                     leading-relaxed
                                                     text-gray-600">

                                            {{ $namaProsedur[$soal->tipe_prosedur]
                                                ?? $soal->tipe_prosedur
                                                ?? '-' }}

                                        </span>

                                    </div>

                                    {{-- =========================================
                                         INDIKATOR LIHAT JAWABAN
                                    ========================================= --}}

                                    <span class="shrink-0
                                                 whitespace-nowrap
                                                 text-xs font-semibold
                                                 text-[#4c7b58]
                                                 transition-colors
                                                 group-hover/soal:text-[#2c4a3e]">

                                        <span class="group-open/soal:hidden">
                                            Lihat Jawaban
                                        </span>

                                        <span class="hidden
                                                     group-open/soal:inline">
                                            Tutup Jawaban
                                        </span>

                                    </span>

                                </div>

                                {{-- =========================================
                                     TEKS PERTANYAAN
                                ========================================= --}}

                                <p class="min-w-0 text-sm
                                          font-semibold leading-6
                                          text-gray-800
                                          [overflow-wrap:anywhere]">

                                    {{ $soal->pertanyaan }}

                                </p>

                            </div>

                        </div>

                    </summary>

                    {{-- =========================================
                         ISI PILIHAN JAWABAN
                    ========================================= --}}

                    <div class="min-w-0
                                border-t border-[#e0e5df]
                                bg-[#fafbf9]
                                p-4 sm:p-5">

                        <div class="min-w-0
                                    sm:pl-[37px]">

                            {{-- JUDUL PILIHAN JAWABAN --}}

                            <h3 class="mb-3 text-xs
                                       font-bold uppercase
                                       tracking-wide
                                       text-[#304c3f]">

                                Pilihan Jawaban

                            </h3>

                            {{-- =========================================
                                 DAFTAR PILIHAN
                            ========================================= --}}

                            <div class="space-y-2">

                                @forelse ($soal->pilihanJawabans as $pilihan)

                                    <div class="min-w-0
                                                rounded-lg
                                                border px-3 py-3
                                                transition-colors
                                                duration-150

                                                {{ $pilihan->is_benar
                                                    ? 'border-[#bfd7c3] bg-[#edf3ee]'
                                                    : 'border-[#e0e5df] bg-white' }}">

                                        <div class="grid min-w-0
                                                    grid-cols-[24px_minmax(0,1fr)]
                                                    items-start gap-2">

                                            {{-- =========================================
                                                 KODE JAWABAN
                                            ========================================= --}}

                                            <span class="text-sm
                                                         font-semibold
                                                         leading-6

                                                         {{ $pilihan->is_benar
                                                             ? 'text-[#304c3f]'
                                                             : 'text-gray-600' }}">

                                                {{ $pilihan->kode }}.

                                            </span>

                                            {{-- =========================================
                                                 ISI JAWABAN
                                            ========================================= --}}

                                            <div class="flex min-w-0
                                                        flex-wrap
                                                        items-start
                                                        justify-between
                                                        gap-x-3 gap-y-2">

                                                <p class="min-w-0
                                                          flex-1
                                                          basis-[160px]
                                                          text-sm leading-6
                                                          [overflow-wrap:anywhere]

                                                          {{ $pilihan->is_benar
                                                              ? 'font-medium text-[#304c3f]'
                                                              : 'text-gray-700' }}">

                                                    {{ $pilihan->teks_jawaban }}

                                                </p>

                                                {{-- =========================================
                                                     PENANDA KUNCI JAWABAN
                                                ========================================= --}}

                                                @if ($pilihan->is_benar)

                                                    <span class="inline-flex
                                                                 h-6 shrink-0
                                                                 items-center
                                                                 justify-center
                                                                 whitespace-nowrap
                                                                 rounded-md
                                                                 bg-[#4c7b58]
                                                                 px-2.5
                                                                 text-xs
                                                                 font-semibold
                                                                 text-white">

                                                        Benar

                                                    </span>

                                                @endif

                                            </div>

                                        </div>

                                    </div>

                                @empty

                                    {{-- PILIHAN JAWABAN KOSONG --}}

                                    <div class="rounded-lg border
                                                border-[#e0e5df]
                                                bg-white p-4">

                                        <p class="text-sm
                                                  leading-relaxed
                                                  text-gray-500">

                                            Pilihan jawaban tidak tersedia.

                                        </p>

                                    </div>

                                @endforelse

                            </div>

                        </div>

                    </div>

                </details>

            @empty

                {{-- =========================================
                     DAFTAR SOAL KOSONG
                ========================================= --}}

                <div class="rounded-lg border
                            border-dashed
                            border-[#e0e5df]
                            bg-[#fafbf9]
                            px-6 py-12
                            text-center">

                    <p class="text-sm font-semibold
                              text-gray-600">

                        Belum ada soal pada bank soal ini.

                    </p>

                    <p class="mt-1 text-xs
                              leading-relaxed
                              text-gray-500">

                        Data soal akan muncul setelah file Excel
                        berhasil diproses.

                    </p>

                </div>

            @endforelse

        </div>

    </section>

    {{-- =========================================
         TOMBOL KEMBALI BAGIAN BAWAH
    ========================================= --}}

    <div class="flex w-full justify-end">

        <a
            href="{{ route('hrd.soal.index') }}"
            class="{{ $backButtonClass }}"
        >
            Kembali ke Bank Soal
        </a>

    </div>

</div>

@endsection