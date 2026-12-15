
@extends('layouts.hrd')

@section('title', 'Detail Assessment')
@section('page_title', 'Detail Assessment')

@section('content')
@if($assessment->status === 'aktif' && $assessment->jabatan?->tipe_jabatan === 'operasional')
@endif


@php
    $labelProsedur = [
        'pengoperasian_jabatan' => 'Prosedur Pengoperasian Jabatan',
        'keselamatan_kerja' => 'Prosedur Pengoperasian Keselamatan',
        'peraturan_perusahaan' => 'Peraturan Perusahaan',
    ];

    $labelTipeSoal = [
        'pilihan_ganda' => 'Pilihan Ganda / Pilihan Tunggal',
        'pilihan_tunggal' => 'Pilihan Ganda / Pilihan Tunggal',
        'multi_jawaban' => 'Multi Jawaban',
        'benar_salah' => 'Benar / Salah',
    ];

    $statusAssessment = match ($assessment->status) {
        'aktif' => 'Aktif',
        'draft' => 'Tidak Aktif',
        'selesai' => 'Selesai',
        'dibatalkan' => 'Dibatalkan',
        default => ucwords(str_replace('_', ' ', $assessment->status ?? '-')),
    };
@endphp

<div class="w-full min-w-0 space-y-5">

    {{-- ============================================= --}}
    {{-- HEADER DETAIL ASSESSMENT --}}
    {{-- ============================================= --}}

    <section class="w-full min-w-0 rounded-2xl
                    border border-[#d9e2db] bg-white
                    p-6 sm:p-8">

        <div class="flex flex-col gap-4
                    sm:flex-row sm:items-start
                    sm:justify-between">

            <div class="min-w-0">

                <h1 class="text-2xl font-bold text-[#304c3f]">
                    Detail Assessment
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Informasi assessment, konfigurasi soal,
                    dan peserta ujian karyawan.
                </p>

            </div>

            <div class="flex flex-wrap gap-2">
            <a href="{{ route('hrd.assessment.word', $assessment) }}"
               class="inline-flex h-12 items-center justify-center rounded-lg bg-[#2c4a3e] px-5 text-sm font-semibold text-white hover:bg-[#3b6649]">
                Unduh Word
            </a>
            <a
                href="{{ route('hrd.assessment.index') }}"
                class="inline-flex h-12 shrink-0
                       items-center justify-center
                       self-start rounded-lg
                       border border-[#bfcbbf]
                       bg-[#f4f6f3] px-7
                       text-sm font-semibold text-[#304c3f]
                       transition-colors duration-200
                       hover:border-[#4c7b58]
                       hover:bg-[#4c7b58]
                       hover:text-white"
            >
                Kembali
            </a>
            </div>

        </div>

        @if (session('word_error'))
            <p role="alert" class="mt-4 text-sm font-medium text-red-700">{{ session('word_error') }}</p>
        @endif

        <div class="mt-6 border-t border-[#e3e8e3]"></div>


        {{-- NAMA ASSESSMENT --}}
        <div class="mt-6 flex flex-col gap-4
                    sm:flex-row sm:items-center
                    sm:justify-between">

            <div class="min-w-0">

                <p class="text-xs font-bold uppercase
                          tracking-wide text-[#4c7b58]">
                    Manajemen Assessment / Detail
                </p>

                <h2 class="mt-2 break-words text-xl
                           font-bold text-[#304c3f]">
                    {{ $assessment->nama_assessment }}
                </h2>

                <div class="mt-3">

                    @if ($assessment->status === 'aktif')

                        <span class="inline-flex items-center
                                     justify-center rounded-lg
                                     bg-[#4c7b58] px-4 py-2
                                     text-xs font-semibold text-white">
                            Aktif
                        </span>

                    @elseif ($assessment->status === 'draft')

                        <span class="inline-flex items-center
                                     justify-center rounded-lg
                                     border border-[#dfe5df]
                                     bg-[#f4f6f3] px-4 py-2
                                     text-xs font-semibold
                                     text-[#304c3f]">
                            Tidak Aktif
                        </span>

                    @elseif ($assessment->status === 'selesai')

                        <span class="inline-flex items-center
                                     justify-center rounded-lg
                                     bg-[#e8eee9] px-4 py-2
                                     text-xs font-semibold
                                     text-[#304c3f]">
                            Selesai
                        </span>

                    @else

                        <span class="inline-flex items-center
                                     justify-center rounded-lg
                                     border border-red-200
                                     bg-red-50 px-4 py-2
                                     text-xs font-semibold
                                     text-red-700">
                            {{ $statusAssessment }}
                        </span>

                    @endif

                </div>

            </div>


            {{-- TOMBOL EDIT --}}
            <a
                href="{{ route('hrd.assessment.edit', $assessment) }}"
                class="inline-flex h-11 items-center
                       justify-center self-start
                       rounded-lg border border-[#e3b535]
                       bg-[#e3b535] px-5
                       text-sm font-semibold text-gray-900
                       transition-colors duration-200
                       hover:border-[#c99b25]
                       hover:bg-[#c99b25]"
            >
                Edit Assessment
            </a>

        </div>

    </section>


    {{-- ============================================= --}}
    {{-- INFORMASI ASSESSMENT --}}
    {{-- ============================================= --}}

    <section class="w-full min-w-0 rounded-xl
                    border border-[#e0e5df] bg-white p-5">

        {{-- JUDUL SECTION --}}
        <div class="mb-5 overflow-hidden rounded-lg
                    bg-[#f4f6f3]">

            <div class="rounded-l-md border-l-[5px]
                        border-[#4c7b58] px-5 py-3">

                <h2 class="text-base font-bold text-[#304c3f]">
                    Informasi Assessment
                </h2>

            </div>

        </div>


        {{-- DATA ASSESSMENT --}}
        <div class="grid grid-cols-1 gap-x-8
                    lg:grid-cols-2">

            @foreach ([
                ['Departemen', $assessment->departemen?->nama_departemen ?? '-'],
                ['Jenis Ujian', $assessment->jenis_assessment_label],
                ['Jabatan', $assessment->jabatan?->nama_jabatan ?? '-'],
                ['Standar Nilai', number_format($assessment->standar_nilai, 0)],
                ['Durasi Ujian', $assessment->durasi . ' menit'],
                ['Tanggal Mulai', $assessment->tanggal_mulai?->format('d M Y H:i') ?? '-'],
                ['Tanggal Selesai', $assessment->tanggal_selesai?->format('d M Y H:i') ?? '-'],
            ] as [$label, $value])

                <div class="flex flex-col gap-1
                            border-b border-[#e8ece8]
                            py-4 sm:flex-row sm:items-start">

                    <p class="w-full shrink-0 text-sm
                              font-medium text-gray-500
                              sm:w-40">
                        {{ $label }}
                    </p>

                    <p class="min-w-0 flex-1 break-words
                              text-sm font-semibold text-gray-800">
                        {{ $value }}
                    </p>

                </div>

            @endforeach

        </div>


        {{-- FILE BANK SOAL --}}
        <div class="mt-2 border-b border-[#e8ece8]
                    py-4">

            <div class="flex flex-col gap-1
                        sm:flex-row sm:items-start">

                <p class="w-full shrink-0 text-sm
                          font-medium text-gray-500
                          sm:w-40">
                    File Bank Soal
                </p>

                <div class="min-w-0 flex-1">

                    <p class="break-words text-sm
                              font-semibold text-gray-800">
                        {{ $assessment->soalUpload?->nama_file_tampilan ?? '-' }}
                    </p>

                    <p class="mt-1 text-xs text-gray-500">
                        Kumpulan soal: {{ $assessment->jabatan?->tipe_jabatan === 'struktural' ? 'Jabatan struktural' : 'Level/SOP sesuai konfigurasi' }}
                    </p>

                </div>

            </div>

        </div>

    </section>


    {{-- ============================================= --}}
    {{-- KONFIGURASI JUMLAH SOAL --}}
    {{-- ============================================= --}}

    <section class="w-full min-w-0 overflow-hidden
                    rounded-xl border border-[#e0e5df]
                    bg-white">

        <div class="p-5 pb-4">

            <div class="mb-3 overflow-hidden rounded-lg
                        bg-[#f4f6f3]">

                <div class="rounded-l-md border-l-[5px]
                            border-[#4c7b58] px-5 py-3">

                    <h2 class="text-base font-bold text-[#304c3f]">
                        Konfigurasi Jumlah Soal
                    </h2>

                </div>

            </div>

            <div class="flex flex-col gap-3
                        sm:flex-row sm:items-center
                        sm:justify-between">

                <p class="text-sm text-gray-500">
                    Pembagian soal berdasarkan level,
                    prosedur, dan tipe soal.
                </p>

                <span class="self-start rounded-md
                             bg-[#e8eee9] px-3 py-1.5
                             text-xs font-semibold text-[#304c3f]">
                    {{ $assessment->konfigurasiSoals->sum('jumlah_soal') }}
                    Soal
                </span>

            </div>

        </div>


        {{-- TABEL KONFIGURASI --}}
        <div class="w-full min-w-0 overflow-x-auto">

            <table class="w-full min-w-[650px]
                          border-collapse text-sm">

                <thead class="bg-[#f4f6f3]">

                    <tr class="text-xs uppercase
                               tracking-wide text-[#304c3f]">

                        <th class="px-4 py-4 text-left font-bold">
                            Level / SOP
                        </th>

                        <th class="px-4 py-4 text-left font-bold">
                            Prosedur
                        </th>

                        <th class="px-4 py-4 text-left font-bold">
                            Tipe Soal
                        </th>

                        <th class="px-4 py-4 text-center font-bold">
                            Jumlah
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-[#e8ece8]">

                    @forelse ($assessment->konfigurasiSoals as $konfigurasi)

                        <tr class="transition-colors
                                   hover:bg-[#fafbf9]">

                            <td class="px-4 py-4 text-gray-700">

                                {{ $konfigurasi->level_soal
                                    ? 'Level ' . $konfigurasi->level_soal
                                    : 'Gabungan (data lama)' }}

                            </td>

                            <td class="px-4 py-4 text-gray-700">

                                {{ $labelProsedur[$konfigurasi->tipe_prosedur]
                                    ?? $konfigurasi->tipe_prosedur }}

                            </td>

                            <td class="px-4 py-4 text-gray-700">

                                {{ $labelTipeSoal[$konfigurasi->tipe_soal]
                                    ?? $konfigurasi->tipe_soal }}

                            </td>

                            <td class="px-4 py-4 text-center
                                       font-bold text-[#304c3f]">

                                {{ $konfigurasi->jumlah_soal }}

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4"
                                class="px-6 py-12 text-center
                                       text-sm text-gray-500">

                                Tidak ada konfigurasi soal.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- ============================================= --}}
    {{-- SOAL ASSESSMENT --}}
    {{-- ============================================= --}}

    <section class="w-full min-w-0 overflow-hidden
                    rounded-xl border border-[#e0e5df]
                    bg-white">

        <div class="p-5 pb-4">

            <div class="mb-3 overflow-hidden rounded-lg
                        bg-[#f4f6f3]">

                <div class="rounded-l-md border-l-[5px]
                            border-[#4c7b58] px-5 py-3">

                    <h2 class="text-base font-bold text-[#304c3f]">
                        Soal Assessment
                    </h2>

                </div>

            </div>

            <div class="flex flex-col gap-3
                        sm:flex-row sm:items-center
                        sm:justify-between">

                <p class="text-sm text-gray-500">
                    Daftar pertanyaan yang terhubung
                    ke assessment ini.
                </p>

                <span class="self-start rounded-md
                             bg-[#e8eee9] px-3 py-1.5
                             text-xs font-semibold text-[#304c3f]">

                    {{ $assessment->soals->count() }} Soal

                </span>

            </div>

        </div>


        <div class="divide-y divide-[#e8ece8]">

            @forelse ($assessment->soals as $index => $soal)

                <div class="px-5 py-4 transition-colors
                            hover:bg-[#fafbf9]">

                    <div class="flex items-start gap-3">

                        {{-- NOMOR TANPA IKON DAN KOTAK --}}
                        <span class="min-w-[28px] pt-0.5
                                     text-sm font-bold text-[#304c3f]">
                            {{ $index + 1 }}.
                        </span>

                        <div class="min-w-0 flex-1">

                            <p class="break-words text-sm
                                      font-semibold leading-6
                                      text-gray-800">
                                {{ $soal->pertanyaan }}
                            </p>

                            <div class="mt-3 flex flex-wrap
                                        items-center gap-2">

                                <span class="rounded-md
                                             bg-[#edf3ee] px-3 py-1
                                             text-xs font-semibold
                                             text-[#304c3f]">

                                    {{ $labelTipeSoal[$soal->tipe_soal]
                                        ?? ucwords(str_replace(
                                            '_',
                                            ' ',
                                            $soal->tipe_soal
                                        )) }}

                                </span>

                                @if ($soal->nama_prosedur)

                                    <span class="text-xs text-gray-500">
                                        {{ $soal->nama_prosedur }}
                                    </span>

                                @endif

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="px-6 py-12 text-center">

                    <p class="text-sm font-semibold text-gray-600">
                        Belum ada soal assessment.
                    </p>

                </div>

            @endforelse

        </div>

    </section>


    {{-- ============================================= --}}
    {{-- PESERTA ASSESSMENT --}}
    {{-- ============================================= --}}

    <section class="w-full min-w-0 overflow-hidden
                    rounded-xl border border-[#e0e5df]
                    bg-white">

        <div class="p-5 pb-4">

            <div class="mb-3 overflow-hidden rounded-lg
                        bg-[#f4f6f3]">

                <div class="rounded-l-md border-l-[5px]
                            border-[#4c7b58] px-5 py-3">

                    <h2 class="text-base font-bold text-[#304c3f]">
                        Peserta Assessment
                    </h2>

                </div>

            </div>

            <div class="flex flex-col gap-3
                        sm:flex-row sm:items-center
                        sm:justify-between">

                <p class="text-sm text-gray-500">
                    Karyawan yang ditugaskan mengikuti ujian.
                </p>

                <span class="self-start rounded-md
                             bg-[#e8eee9] px-3 py-1.5
                             text-xs font-semibold text-[#304c3f]">

                    {{ $assessment->peserta->count() }} Peserta

                </span>

            </div>

        </div>


        {{-- TABEL PESERTA --}}
        <div class="w-full min-w-0 overflow-x-auto">

            <table class="w-full min-w-[650px]
                          border-collapse text-sm">

                <thead class="bg-[#f4f6f3]">

                    <tr class="text-xs uppercase
                               tracking-wide text-[#304c3f]">

                        <th class="px-4 py-4 text-left font-bold">
                            No
                        </th>

                        <th class="px-4 py-4 text-left font-bold">
                            NIK
                        </th>

                        <th class="px-4 py-4 text-left font-bold">
                            Nama Karyawan
                        </th>

                        <th class="px-4 py-4 text-left font-bold">
                            Jabatan
                        </th>

                        <th class="px-4 py-4 text-center font-bold">
                            Status
                        </th>

                    </tr>

                </thead>


                <tbody class="divide-y divide-[#e8ece8]">

                    @forelse ($assessment->peserta as $index => $peserta)

                        <tr class="transition-colors
                                   hover:bg-[#fafbf9]">

                            <td class="px-4 py-4 text-gray-600">
                                {{ $index + 1 }}
                            </td>

                            <td class="px-4 py-4 text-gray-700">
                                {{ $peserta->karyawan?->nik ?? '-' }}
                            </td>

                            <td class="px-4 py-4
                                       font-semibold text-gray-800">
                                {{ $peserta->karyawan?->nama ?? '-' }}
                            </td>

                            <td class="px-4 py-4 text-gray-700">
                                {{ $peserta->karyawan?->jabatan?->nama_jabatan ?? '-' }}
                            </td>

                            <td class="px-4 py-4 text-center">

                                @if ($peserta->status === 'ditugaskan')

                                    <span class="inline-flex items-center
                                                 justify-center rounded-md
                                                 border border-[#f2e3ab]
                                                 bg-[#fff8e6] px-3 py-1.5
                                                 text-xs font-semibold
                                                 text-[#927018]">

                                        Ditugaskan

                                    </span>

                                @elseif ($peserta->status === 'sedang_mengerjakan')

                                    <span class="inline-flex items-center
                                                 justify-center rounded-md
                                                 border border-blue-200
                                                 bg-blue-50 px-3 py-1.5
                                                 text-xs font-semibold
                                                 text-blue-700">

                                        Sedang Mengerjakan

                                    </span>

                                @elseif ($peserta->status === 'selesai')

                                    <span class="inline-flex items-center
                                                 justify-center rounded-md
                                                 bg-[#4c7b58]
                                                 px-3 py-1.5
                                                 text-xs font-semibold
                                                 text-white">

                                        Selesai

                                    </span>

                                @else

                                    <span class="inline-flex items-center
                                                 justify-center rounded-md
                                                 bg-gray-100 px-3 py-1.5
                                                 text-xs font-semibold
                                                 text-gray-600">

                                        {{ ucwords(str_replace(
                                            '_',
                                            ' ',
                                            $peserta->status ?? '-'
                                        )) }}

                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="5"
                                class="px-6 py-12 text-center
                                       text-sm text-gray-500">

                                Belum ada peserta.

                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>


    {{-- ============================================= --}}
    {{-- TUGASKAN ULANG ASSESSMENT --}}
    {{-- ============================================= --}}

    <section class="w-full min-w-0 rounded-xl
                    border border-[#e0e5df] bg-white p-5">

        <div class="mb-3 overflow-hidden rounded-lg
                    bg-[#f4f6f3]">

            <div class="rounded-l-md border-l-[5px]
                        border-[#4c7b58] px-5 py-3">

                <h2 class="text-base font-bold text-[#304c3f]">
                    Tugaskan Ulang Assessment
                </h2>

            </div>

        </div>

        <p class="mb-5 text-sm text-gray-500">
            Berikan kesempatan ujian baru kepada karyawan
            tanpa mengubah hasil assessment sebelumnya.
        </p>


        <form
            action="{{ route('hrd.assessment.tugaskan-ulang', $assessment) }}"
            method="POST"
        >

            @csrf

            <div>

                <label for="karyawan_ids"
                       class="mb-2 block text-sm
                              font-semibold text-[#304c3f]">
                    Pilih Karyawan
                </label>

                <select
                    id="karyawan_ids"
                    name="karyawan_ids[]"
                    multiple
                    required
                    class="block min-h-[145px] w-full
                           rounded-lg border border-[#dfe5df]
                           bg-white px-3 py-3 text-sm
                           text-gray-700 outline-none
                           transition-colors
                           focus:border-[#4c7b58]
                           focus:ring-2 focus:ring-[#dce8df]"
                >

                    @foreach ($karyawans as $karyawan)

                        <option
                            value="{{ $karyawan->id }}"
                            @selected(in_array(
                                $karyawan->id,
                                old('karyawan_ids', [])
                            ))
                        >

                            {{ $karyawan->nama }} -
                            {{ $karyawan->nik }}

                        </option>

                    @endforeach

                </select>

                <p class="mt-2 text-xs text-gray-500">
                    Tahan Ctrl (Windows) atau Command (Mac)
                    untuk memilih beberapa karyawan.
                </p>

                @error('karyawan_ids')
                    <p class="mt-2 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                @error('karyawan_ids.*')
                    <p class="mt-2 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror

            </div>


            <div class="mt-6 flex justify-end
                        border-t border-[#e0e5df] pt-5">

                <button
                    type="submit"
                    onclick="return confirm('Yakin ingin menugaskan kembali assessment ini?')"
                    class="inline-flex h-11 items-center
                           justify-center rounded-lg
                           bg-[#4c7b58] px-6
                           text-sm font-semibold text-white
                           transition-colors duration-200
                           hover:bg-[#3e6749]"
                >
                    Tugaskan Ulang
                </button>

            </div>

        </form>

    </section>

</div>

@endsection
