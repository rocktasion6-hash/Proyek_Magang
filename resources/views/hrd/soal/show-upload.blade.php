@extends('layouts.hrd')

@section('title', 'Detail Bank Soal')
@section('page_title', 'Detail Bank Soal')
@section('page_description', 'Informasi file Excel dan daftar soal yang tersimpan.')

@section('content')

@php
    $daftarSoal = $soalUpload->soals
        ->sortBy('nomor')
        ->values();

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
            'nilai' => $daftarSoal->count(),
        ],
        [
            'label' => 'Pilihan Ganda',
            'nilai' => $jumlahPG,
        ],
        [
            'label' => 'Multi Jawaban',
            'nilai' => $jumlahMJ,
        ],
        [
            'label' => 'Benar / Salah',
            'nilai' => $jumlahBS,
        ],
    ];

    $sectionClass = '
        box-border w-full min-w-0 max-w-full
        rounded-xl border border-[#e0e5df]
        bg-white
    ';

    $sectionTitleClass = '
        relative flex min-h-[46px]
        items-center rounded-lg
        bg-[#f4f6f3] py-3 pl-5 pr-4
    ';

    $sectionLineClass = '
        absolute bottom-2 top-2 left-0
        w-[5px] rounded-full bg-[#4c7b58]
    ';

    $buttonClass = '
        inline-flex h-10 shrink-0
        items-center justify-center
        whitespace-nowrap rounded-lg
        border px-4 text-sm font-semibold
        transition-colors duration-200
        focus-visible:outline
        focus-visible:outline-2
        focus-visible:outline-offset-2
    ';

    $greenButtonClass = '
        border-[#4c7b58] bg-[#4c7b58]
        text-white hover:border-[#2c4a3e]
        hover:bg-[#2c4a3e]
        focus-visible:outline-[#4c7b58]
    ';

    $redButtonClass = '
        border-[#f0b4b4] bg-white
        text-[#b91c1c]
        hover:border-[#b91c1c]
        hover:bg-[#b91c1c]
        hover:text-white
        focus-visible:outline-red-600
    ';

    $infoLabelClass = '
        text-xs font-medium text-gray-500
    ';

    $infoValueClass = '
        mt-1.5 text-sm font-semibold
        leading-relaxed text-gray-800
        [overflow-wrap:anywhere]
    ';
@endphp

<div class="box-border w-full min-w-0 max-w-full space-y-5">

    {{-- ========================================
         INFORMASI BANK SOAL
    ======================================== --}}

    <section class="{{ $sectionClass }} p-4 sm:p-5">

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}"
            ></span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Informasi Bank Soal
            </h2>

        </div>

        {{-- NAMA FILE DAN TOMBOL AKSI --}}

        <div class="mt-5 flex min-w-0 flex-wrap
                    items-center justify-between gap-4">

            <div class="min-w-0 flex-1 basis-[250px]">

                <p class="{{ $infoLabelClass }}">
                    Nama File
                </p>

                <h3 class="mt-1.5 text-base font-semibold
                           leading-relaxed text-[#304c3f]
                           [overflow-wrap:anywhere]">

                    {{ $soalUpload->nama_file_tampilan }}

                </h3>

            </div>

            <div class="flex shrink-0 flex-wrap
                        items-center gap-2">

                {{-- TOMBOL KEMBALI --}}

                <a
                    href="{{ route('hrd.soal.index') }}"
                    class="{{ $buttonClass }}
                           {{ $greenButtonClass }}
                           min-w-[100px]"
                >
                    Kembali
                </a>

                {{-- TOMBOL HAPUS FILE --}}

                <form
                    method="POST"
                    action="{{ route('hrd.soal.upload.destroy', $soalUpload) }}"
                    class="m-0"
                    onsubmit="return confirm('Hapus file ini beserta seluruh soal di dalamnya?')"
                >

                    @csrf
                    @method('DELETE')

                    <button
                        type="submit"
                        class="{{ $buttonClass }}
                               {{ $redButtonClass }}
                               min-w-[100px]"
                    >
                        Hapus File
                    </button>

                </form>

            </div>

        </div>

        {{-- INFORMASI DETAIL --}}

        <div class="mt-5 grid min-w-0
                    grid-cols-[repeat(auto-fit,minmax(min(100%,180px),1fr))]
                    gap-x-6 gap-y-3
                    border-t border-[#e8ece8] pt-4">

            {{-- DEPARTEMEN --}}

            <div class="min-w-0 border-b
                        border-[#e8ece8] pb-4">

                <p class="{{ $infoLabelClass }}">
                    Departemen
                </p>

                <p class="{{ $infoValueClass }}">
                    {{ $soalUpload->departemen?->nama_departemen
                        ?? 'Belum ditentukan' }}
                </p>

            </div>

            {{-- JABATAN --}}

            <div class="min-w-0 border-b
                        border-[#e8ece8] pb-4">

                <p class="{{ $infoLabelClass }}">
                    Jabatan
                </p>

                <p class="{{ $infoValueClass }}">
                    {{ $soalUpload->jabatan?->nama_jabatan ?? '-' }}
                </p>

            </div>

            {{-- LEVEL JABATAN --}}

            <div class="min-w-0 border-b
                        border-[#e8ece8] pb-4">

                <p class="{{ $infoLabelClass }}">
                    Level Jabatan
                </p>

                <p class="{{ $infoValueClass }}">

                    @if ($soalUpload->jabatan?->tipe_jabatan === 'operasional'
                        && $soalUpload->jabatan?->level_jabatan !== null)

                        Level {{ $soalUpload->jabatan->level_jabatan }}

                    @else

                        -

                    @endif

                </p>

            </div>

            {{-- TANGGAL UPLOAD --}}

            <div class="min-w-0 border-b
                        border-[#e8ece8] pb-4">

                <p class="{{ $infoLabelClass }}">
                    Tanggal Upload
                </p>

                <p class="{{ $infoValueClass }} tabular-nums">

                    {{ $soalUpload->created_at?->format('d/m/Y H:i') ?? '-' }}

                </p>

            </div>

        </div>

    </section>

    {{-- ========================================
         RINGKASAN SOAL
    ======================================== --}}

    <section class="{{ $sectionClass }} p-4 sm:p-5">

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"
                class="{{ $sectionLineClass }}"
            ></span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Ringkasan Soal
            </h2>

        </div>

        <div class="mt-4 grid min-w-0
                    grid-cols-[repeat(auto-fit,minmax(min(100%,150px),1fr))]
                    gap-3">

            @foreach ($ringkasan as $item)

                <div class="flex min-h-[100px]
                            min-w-0 flex-col
                            justify-between gap-3
                            rounded-lg border p-4

                            {{ $loop->first
                                ? 'border-[#d4e2d6] bg-[#edf3ee]'
                                : 'border-[#e0e5df] bg-[#fafbf9]' }}">

                    <p class="text-xs font-medium
                              text-gray-500">

                        {{ $item['label'] }}

                    </p>

                    <div class="flex items-baseline gap-1.5">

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

    {{-- ========================================
         DAFTAR SOAL
    ======================================== --}}

    <section class="{{ $sectionClass }} overflow-hidden">

        {{-- HEADER DAFTAR SOAL --}}

        <div class="border-b border-[#e0e5df]
                    p-4 sm:p-5">

            <div class="{{ $sectionTitleClass }}
                        flex-wrap justify-between gap-2">

                <span
                    aria-hidden="true"
                    class="{{ $sectionLineClass }}"
                ></span>

                <h2 class="text-base font-bold text-[#304c3f]">
                    Daftar Soal
                </h2>

                <span class="shrink-0 rounded-md
                             bg-[#e8eee9] px-3 py-1.5
                             text-xs font-semibold
                             tabular-nums text-[#304c3f]">

                    {{ $daftarSoal->count() }} Soal

                </span>

            </div>

            <p class="mt-3 text-xs leading-relaxed text-gray-500">

                Klik pada pertanyaan untuk melihat pilihan jawaban
                dan kunci jawaban.

            </p>

        </div>

        {{-- ========================================
             LIST SOAL
        ======================================== --}}

        <div class="space-y-3 p-4 sm:p-5">

            @forelse ($daftarSoal as $soal)

                <article class="min-w-0 overflow-hidden
                                rounded-lg border
                                border-[#e0e5df] bg-white">

                    {{-- ========================================
                         HEADER INFORMASI SOAL
                    ======================================== --}}

                    <div class="flex min-w-0 flex-wrap
                                items-center justify-between
                                gap-3 border-b border-[#e8ece8]
                                bg-[#f4f6f3] px-4 py-3">

                        {{-- INFORMASI NOMOR DAN TIPE --}}

                        <div class="flex min-w-0 flex-1
                                    basis-[240px] flex-wrap
                                    items-center gap-x-3 gap-y-2">

                            {{-- NOMOR SOAL --}}

                            <span class="inline-flex min-w-[26px]
                                         shrink-0 items-center
                                         text-sm font-bold
                                         tabular-nums
                                         text-[#304c3f]">

                                {{ $loop->iteration }}.

                            </span>

                            {{-- TIPE SOAL --}}

                            <span class="rounded-md bg-[#e8eee9]
                                         px-2.5 py-1 text-xs
                                         font-semibold text-[#304c3f]">

                                {{ $labelTipe[$soal->tipe_soal]
                                    ?? $soal->tipe_soal }}

                            </span>

                            {{-- NAMA PROSEDUR --}}

                            @if ($soal->nama_prosedur)

                                <span class="min-w-0 rounded-md
                                             border border-[#e0e5df]
                                             bg-white px-2.5 py-1
                                             text-xs font-medium
                                             text-gray-600
                                             [overflow-wrap:anywhere]">

                                    {{ $soal->nama_prosedur }}

                                </span>

                            @endif

                            {{-- NILAI POIN --}}

                            @if ($soal->nilai_point !== null)

                                <span class="whitespace-nowrap
                                             text-xs font-medium
                                             text-gray-500">

                                    {{ $soal->nilai_point }} Poin

                                </span>

                            @endif

                        </div>

                        {{-- ========================================
                             TOMBOL EDIT DAN HAPUS SOAL
                        ======================================== --}}

                        <div class="flex shrink-0
                                    items-center gap-2">

                            {{-- EDIT SOAL --}}

                            <a
                                href="{{ route('hrd.soal.edit', $soal) }}"
                                class="inline-flex h-9 w-[76px]
                                       shrink-0 items-center
                                       justify-center rounded-lg
                                       border border-[#4c7b58]
                                       bg-[#4c7b58]
                                       text-xs font-semibold
                                       text-white
                                       transition-colors duration-200
                                       hover:border-[#2c4a3e]
                                       hover:bg-[#2c4a3e]"
                            >
                                Edit
                            </a>

                            {{-- HAPUS SOAL --}}

                            <form
                                method="POST"
                                action="{{ route('hrd.soal.destroy', $soal) }}"
                                class="m-0 flex items-center"
                                onsubmit="return confirm('Hapus soal ini?')"
                            >

                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    class="inline-flex h-9 w-[76px]
                                           shrink-0 items-center
                                           justify-center rounded-lg
                                           border border-[#f0b4b4]
                                           bg-white text-xs
                                           font-semibold text-[#b91c1c]
                                           transition-colors duration-200
                                           hover:border-[#b91c1c]
                                           hover:bg-[#b91c1c]
                                           hover:text-white"
                                >
                                    Hapus
                                </button>

                            </form>

                        </div>

                    </div>

                    {{-- ========================================
                         PERTANYAAN DAN DROPDOWN JAWABAN
                    ======================================== --}}

                    <details class="group/soal min-w-0">

                        <summary class="cursor-pointer list-none
                                        px-4 py-4
                                        transition-colors duration-200
                                        hover:bg-[#fafbf9]
                                        focus-visible:outline
                                        focus-visible:outline-2
                                        focus-visible:outline-offset-[-2px]
                                        focus-visible:outline-[#4c7b58]
                                        [&::-webkit-details-marker]:hidden">

                            <div class="flex min-w-0 flex-wrap
                                        items-center
                                        justify-between gap-3">

                                {{-- PERTANYAAN --}}

                                <p class="min-w-0 flex-1
                                          basis-[240px]
                                          text-sm font-semibold
                                          leading-6 text-gray-800
                                          [overflow-wrap:anywhere]">

                                    {{ $soal->pertanyaan }}

                                </p>

                                {{-- INDIKATOR DROPDOWN --}}

                                <span class="inline-flex shrink-0
                                             items-center gap-2
                                             whitespace-nowrap
                                             text-xs font-semibold
                                             text-[#4c7b58]">

                                    <span class="group-open/soal:hidden">

                                        Lihat Jawaban

                                    </span>

                                    <span class="hidden
                                                 group-open/soal:inline">

                                        Tutup Jawaban

                                    </span>

                                    <svg
                                        aria-hidden="true"
                                        class="h-4 w-4 shrink-0
                                               transition-transform
                                               duration-200
                                               group-open/soal:rotate-180"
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

                                </span>

                            </div>

                        </summary>

                        {{-- ========================================
                             PILIHAN JAWABAN
                        ======================================== --}}

                        <div class="min-w-0 border-t
                                    border-[#e8ece8]
                                    bg-[#fafbf9] p-4">

                            <h3 class="mb-3 text-xs font-bold
                                       uppercase tracking-wide
                                       text-[#304c3f]">

                                Pilihan Jawaban

                            </h3>

                            <div class="space-y-2">

                                @forelse ($soal->pilihanJawabans as $pilihan)

                                    <div class="min-w-0 rounded-lg
                                                border px-3 py-3

                                                {{ $pilihan->is_benar
                                                    ? 'border-[#bfd7c3] bg-[#edf3ee]'
                                                    : 'border-[#e0e5df] bg-white' }}">

                                        <div class="grid min-w-0
                                                    grid-cols-[24px_minmax(0,1fr)]
                                                    items-start gap-2">

                                            {{-- KODE JAWABAN --}}

                                            <span class="text-sm
                                                         font-semibold leading-6

                                                         {{ $pilihan->is_benar
                                                             ? 'text-[#304c3f]'
                                                             : 'text-gray-600' }}">

                                                {{ $pilihan->kode }}.

                                            </span>

                                            {{-- TEKS JAWABAN --}}

                                            <div class="flex min-w-0
                                                        flex-wrap items-center
                                                        justify-between gap-2">

                                                <p class="min-w-0 flex-1
                                                          basis-[150px]
                                                          text-sm leading-6
                                                          [overflow-wrap:anywhere]

                                                          {{ $pilihan->is_benar
                                                              ? 'font-medium text-[#304c3f]'
                                                              : 'text-gray-700' }}">

                                                    {{ $pilihan->teks_jawaban }}

                                                </p>

                                                {{-- KUNCI JAWABAN --}}

                                                @if ($pilihan->is_benar)

                                                    <span class="inline-flex
                                                                 h-6 shrink-0
                                                                 items-center
                                                                 justify-center
                                                                 whitespace-nowrap
                                                                 rounded-md
                                                                 bg-[#4c7b58]
                                                                 px-3 text-xs
                                                                 font-semibold
                                                                 text-white">

                                                        Benar

                                                    </span>

                                                @endif

                                            </div>

                                        </div>

                                    </div>

                                @empty

                                    <div class="rounded-lg border
                                                border-[#e0e5df]
                                                bg-white p-4">

                                        <p class="text-sm text-gray-500">

                                            Pilihan jawaban tidak tersedia.

                                        </p>

                                    </div>

                                @endforelse

                            </div>

                        </div>

                    </details>

                </article>

            @empty

                {{-- ========================================
                     DATA SOAL KOSONG
                ======================================== --}}

                <div class="rounded-lg border
                            border-dashed border-[#e0e5df]
                            bg-[#fafbf9]
                            px-6 py-12 text-center">

                    <p class="text-sm font-semibold text-gray-600">

                        Belum ada soal pada bank soal ini.

                    </p>

                    <p class="mt-1 text-xs text-gray-500">

                        Data soal akan muncul setelah file Excel
                        berhasil diproses.

                    </p>

                </div>

            @endforelse

        </div>

    </section>

</div>

@endsection