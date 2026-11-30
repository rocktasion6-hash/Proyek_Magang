
@extends('layouts.hrd')

@section('title', 'Detail Bank Soal')
@section('page_title', 'Detail Bank Soal')

@section('content')

@php
    $bankSoal = $upload ?? $soalUpload ?? null;

    if (!$bankSoal) {
        throw new \RuntimeException(
            'Data bank soal tidak tersedia dari controller.'
        );
    }

    $daftarSoal = $bankSoal->soals
        ->sortBy('nomor')
        ->values();

    $namaTipe = [
        'pilihan_ganda' => 'Pilihan Ganda',
        'pilihan_tunggal' => 'Pilihan Ganda',
        'multi_jawaban' => 'Multi Jawaban',
        'benar_salah' => 'Benar / Salah',
    ];

    $namaProsedur = [
        'peraturan_perusahaan' => 'Peraturan Perusahaan',
        'pengoperasian_jabatan' => 'SOP',
        'keselamatan_kerja' => 'K3',
    ];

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
        ['label' => 'Total Soal', 'nilai' => $daftarSoal->count()],
        ['label' => 'Pilihan Ganda', 'nilai' => $jumlahPG],
        ['label' => 'Multi Jawaban', 'nilai' => $jumlahMJ],
        ['label' => 'Benar / Salah', 'nilai' => $jumlahBS],
    ];
@endphp

<div class="w-full min-w-0 space-y-5">

    {{-- ======================================== --}}
    {{-- HEADER HALAMAN --}}
    {{-- ======================================== --}}

    <div class="flex flex-col gap-4 sm:flex-row
                sm:items-center sm:justify-between">

        <div>
            <h1 class="text-2xl font-bold text-[#304c3f]">
                Detail Bank Soal
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Informasi file Excel dan daftar soal yang tersimpan.
            </p>
        </div>

        <a
            href="{{ route('hrd.soal.index') }}"
            class="inline-flex h-10 items-center justify-center
                   rounded-lg border border-[#c9d4df]
                   bg-white px-5 text-sm font-semibold
                   text-[#304c3f] transition-colors duration-200
                   hover:border-[#4c7b58]
                   hover:bg-[#4c7b58]
                   hover:text-white"
        >
            Kembali
        </a>

    </div>


    {{-- ======================================== --}}
    {{-- INFORMASI BANK SOAL --}}
    {{-- ======================================== --}}

    <section class="w-full min-w-0 rounded-xl
                    border border-[#e0e5df] bg-white p-5">

        <div class="mb-5 rounded-l-md rounded-r-lg
                    border-l-[5px] border-[#4c7b58]
                    bg-[#f4f6f3] px-5 py-3">

            <h2 class="text-base font-bold text-[#304c3f]">
                Informasi Bank Soal
            </h2>

        </div>

        <div class="grid grid-cols-1 gap-x-8
                    sm:grid-cols-2 xl:grid-cols-4">

            <div class="border-b border-[#e8ece8] py-4">
                <p class="text-xs font-medium text-gray-500">
                    Nama File
                </p>

                <p class="mt-2 break-words text-sm
                          font-semibold text-gray-800">
                    {{ $bankSoal->nama_file_tampilan }}
                </p>
            </div>

            <div class="border-b border-[#e8ece8] py-4">
                <p class="text-xs font-medium text-gray-500">
                    Departemen
                </p>

                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $bankSoal->departemen?->nama_departemen ?? '-' }}
                </p>
            </div>

            <div class="border-b border-[#e8ece8] py-4">
                <p class="text-xs font-medium text-gray-500">
                    Jabatan
                </p>

                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $bankSoal->jabatan?->nama_jabatan ?? '-' }}
                </p>
            </div>

            <div class="border-b border-[#e8ece8] py-4">
                <p class="text-xs font-medium text-gray-500">
                    Tanggal Upload
                </p>

                <p class="mt-2 text-sm font-semibold text-gray-800">
                    {{ $bankSoal->created_at?->format('d M Y H:i') ?? '-' }}
                </p>
            </div>

        </div>

    </section>


    {{-- ======================================== --}}
    {{-- RINGKASAN SOAL --}}
    {{-- ======================================== --}}

    <section class="w-full min-w-0 rounded-xl
                    border border-[#e0e5df] bg-white p-5">

        <div class="mb-5 rounded-l-md rounded-r-lg
                    border-l-[5px] border-[#4c7b58]
                    bg-[#f4f6f3] px-5 py-3">

            <h2 class="text-base font-bold text-[#304c3f]">
                Ringkasan Soal
            </h2>

        </div>

        <div class="grid grid-cols-1 gap-4
                    sm:grid-cols-2 lg:grid-cols-4">

            @foreach ($ringkasan as $item)

                <div class="rounded-lg border
                            border-[#e0e5df] bg-[#fafbf9] p-4">

                    <p class="text-xs font-semibold uppercase
                              tracking-wide text-gray-500">
                        {{ $item['label'] }}
                    </p>

                    <p class="mt-3 text-3xl font-bold text-[#304c3f]">
                        {{ $item['nilai'] }}
                    </p>

                </div>

            @endforeach

        </div>

    </section>


    {{-- ======================================== --}}
    {{-- DAFTAR SOAL --}}
    {{-- ======================================== --}}

    <section class="w-full min-w-0 overflow-hidden
                    rounded-xl border border-[#e0e5df]
                    bg-white">

        <div class="border-b border-[#e0e5df] p-5">

            <div class="rounded-l-md rounded-r-lg
                        border-l-[5px] border-[#4c7b58]
                        bg-[#f4f6f3] px-5 py-3">

                <h2 class="text-base font-bold text-[#304c3f]">
                    Daftar Soal
                </h2>

            </div>

            <div class="mt-3 flex flex-col gap-2
                        sm:flex-row sm:items-center
                        sm:justify-between">

                <p class="text-xs text-gray-500">
                    Klik pada soal untuk melihat pilihan jawaban
                    dan kunci jawaban.
                </p>

                <span class="self-start rounded-md
                             bg-[#e8eee9] px-3 py-1.5
                             text-xs font-semibold text-[#304c3f]">
                    {{ $daftarSoal->count() }} Soal
                </span>

            </div>

        </div>


        <div class="divide-y divide-[#e8ece8]">

            @forelse ($daftarSoal as $soal)

                <details class="group min-w-0">

                    {{-- HEADER SOAL --}}
                    <summary class="cursor-pointer list-none
                                    px-5 py-4 transition-colors
                                    hover:bg-[#fafbf9]
                                    [&::-webkit-details-marker]:hidden">

                        <div class="flex items-start gap-4">

                            {{-- NOMOR BIASA, TANPA IKON/KOTAK --}}
                            <span class="min-w-[28px] pt-0.5
                                         text-sm font-bold text-[#304c3f]">
                                {{ $loop->iteration }}.
                            </span>

                            <div class="min-w-0 flex-1">

                                {{-- TIPE DAN KATEGORI --}}
                                <div class="mb-2 flex flex-wrap gap-2">

                                    <span class="rounded-md bg-[#edf3ee]
                                                 px-2.5 py-1
                                                 text-xs font-semibold
                                                 text-[#304c3f]">
                                        {{ $namaTipe[$soal->tipe_soal]
                                            ?? ucwords(str_replace(
                                                '_',
                                                ' ',
                                                $soal->tipe_soal ?? '-'
                                            )) }}
                                    </span>

                                    <span class="rounded-md bg-gray-100
                                                 px-2.5 py-1
                                                 text-xs font-medium
                                                 text-gray-600">
                                        {{ $namaProsedur[$soal->tipe_prosedur]
                                            ?? $soal->tipe_prosedur
                                            ?? '-' }}
                                    </span>

                                </div>

                                {{-- PERTANYAAN --}}
                                <p class="break-words text-sm
                                          font-semibold leading-6
                                          text-gray-800">
                                    {{ $soal->pertanyaan }}
                                </p>

                            </div>

                            {{-- INDIKATOR TEKS, TANPA IKON --}}
                            <span class="shrink-0 whitespace-nowrap
                                         pt-1 text-xs font-semibold
                                         text-[#4c7b58]">

                                <span class="group-open:hidden">
                                    Lihat Jawaban
                                </span>

                                <span class="hidden group-open:inline">
                                    Tutup Jawaban
                                </span>

                            </span>

                        </div>

                    </summary>


                    {{-- ISI PILIHAN JAWABAN --}}
                    <div class="border-t border-[#e8ece8]
                                bg-[#fafbf9] px-5 py-5">

                        <div class="sm:ml-[44px]">

                            <h3 class="mb-3 text-xs font-bold
                                       uppercase tracking-wide
                                       text-[#304c3f]">
                                Pilihan Jawaban
                            </h3>

                            <div class="space-y-2">

                                @forelse ($soal->pilihanJawabans as $pilihan)

                                    <div class="rounded-lg border p-3
                                        {{ $pilihan->is_benar
                                            ? 'border-[#bfd7c3] bg-[#edf5ee]'
                                            : 'border-[#e0e5df] bg-white' }}">

                                        <div class="flex items-start gap-3">

                                            {{-- KODE JAWABAN TANPA IKON --}}
                                            <span class="shrink-0
                                                text-sm font-bold
                                                {{ $pilihan->is_benar
                                                    ? 'text-[#304c3f]'
                                                    : 'text-gray-600' }}">

                                                {{ $pilihan->kode }}.

                                            </span>

                                            {{-- TEKS JAWABAN --}}
                                            <p class="min-w-0 flex-1
                                                break-words text-sm leading-6
                                                {{ $pilihan->is_benar
                                                    ? 'font-semibold text-[#304c3f]'
                                                    : 'text-gray-700' }}">

                                                {{ $pilihan->teks_jawaban }}

                                            </p>

                                            {{-- LABEL KUNCI --}}
                                            @if ($pilihan->is_benar)

                                                <span class="shrink-0
                                                             rounded-md
                                                             bg-[#4c7b58]
                                                             px-3 py-1
                                                             text-xs font-semibold
                                                             text-white">
                                                    Benar
                                                </span>

                                            @endif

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

                    </div>

                </details>

            @empty

                <div class="px-6 py-12 text-center">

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


    {{-- ======================================== --}}
    {{-- TOMBOL KEMBALI BAWAH --}}
    {{-- ======================================== --}}

    <div class="flex justify-end">

        <a
            href="{{ route('hrd.soal.index') }}"
            class="inline-flex h-10 items-center justify-center
                   rounded-lg border border-[#c9d4df]
                   bg-white px-5 text-sm font-semibold
                   text-[#304c3f] transition-colors duration-200
                   hover:border-[#4c7b58]
                   hover:bg-[#4c7b58]
                   hover:text-white"
        >
            Kembali ke Bank Soal
        </a>

    </div>

</div>

@endsection
