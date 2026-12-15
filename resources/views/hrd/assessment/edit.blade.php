@extends('layouts.hrd')

@section('title', 'Ubah Assessment')
@section('page_title', 'Ubah Assessment')
@section('page_description', 'Memperbarui informasi assessment dan standar nilai kelulusan.')

@section('content')

@php

    $labelClass = 'mb-2 block text-sm font-semibold text-gray-700';

    $inputClass = '
        box-border h-11 w-full rounded-lg
        border border-[#dce3dc] bg-white
        px-3.5 text-sm text-gray-800 outline-none
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

@endphp

<div class="box-border w-full min-w-0 max-w-full space-y-5">

    {{-- PESAN ERROR --}}

    @if (session('error'))

        <div
            role="alert"
            class="rounded-lg border border-red-200
                   border-l-4 border-l-red-600
                   bg-red-50 px-4 py-3.5 text-sm text-red-700"
        >
            {{ session('error') }}
        </div>

    @endif

    @if ($errors->any())

        <div
            role="alert"
            class="rounded-lg border border-red-200
                   border-l-4 border-l-red-600
                   bg-red-50 px-4 py-3.5 text-red-700"
        >

            <p class="text-sm font-semibold">
                Terjadi kesalahan
            </p>

            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif

    {{-- CARD UTAMA --}}

    <section
        class="rounded-xl border border-[#e0e5df]
               bg-white p-4 sm:p-5"
    >

        {{-- HEADER --}}

        <div
            class="relative flex flex-wrap items-center
                   justify-between gap-3 rounded-lg
                   bg-[#f4f6f3] py-3 pl-5 pr-4"
        >

            <span
                class="absolute bottom-2 left-0 top-2
                       w-[5px] rounded-full bg-[#4c7b58]"
            ></span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Informasi Assessment
            </h2>

            <a
                href="{{ route('hrd.assessment.index') }}"
                class="inline-flex h-10 items-center justify-center
                       rounded-lg border border-[#dce3dc] bg-white
                       px-4 text-sm font-semibold text-[#304c3f]
                       hover:border-[#4c7b58] hover:bg-[#f4f6f3]"
            >
                Kembali
            </a>

        </div>

        <p class="mb-5 mt-4 text-sm text-gray-500">
            Ubah informasi assessment. Bank soal, konfigurasi soal,
            dan peserta tetap seperti semula.
        </p>

        {{-- FORM EDIT ASSESSMENT --}}

        <form
            method="POST"
            action="{{ route('hrd.assessment.update', $assessment) }}"
        >

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- NAMA ASSESSMENT --}}

                <div class="md:col-span-2">

                    <label for="nama_assessment" class="{{ $labelClass }}">
                        Nama Assessment
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama_assessment"
                        name="nama_assessment"
                        value="{{ old('nama_assessment', $assessment->nama_assessment) }}"
                        maxlength="255"
                        required
                        class="{{ $inputClass }}
                               @error('nama_assessment') !border-red-400 @enderror"
                    >

                    @error('nama_assessment')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- STANDAR NILAI KELULUSAN --}}

                <div>

                    <label for="standar_nilai" class="{{ $labelClass }}">
                        Standar Nilai Kelulusan
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        id="standar_nilai"
                        name="standar_nilai"
                        value="{{ old('standar_nilai', $assessment->standar_nilai) }}"
                        min="0"
                        max="100"
                        step="0.01"
                        required
                        class="{{ $inputClass }}
                               @error('standar_nilai') !border-red-400 @enderror"
                    >

                    <p class="mt-1.5 text-xs text-gray-500">
                        Nilai minimum kelulusan assessment (0–100).
                    </p>

                    @error('standar_nilai')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- DURASI --}}

                <div>

                    <label for="durasi" class="{{ $labelClass }}">
                        Durasi (menit)
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        id="durasi"
                        name="durasi"
                        value="{{ old('durasi', $assessment->durasi) }}"
                        min="1"
                        step="1"
                        required
                        class="{{ $inputClass }}
                               @error('durasi') !border-red-400 @enderror"
                    >

                    @error('durasi')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- TANGGAL MULAI --}}

                <div>

                    <label for="tanggal_mulai" class="{{ $labelClass }}">
                        Tanggal Mulai
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="datetime-local"
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        value="{{ old('tanggal_mulai', $assessment->tanggal_mulai?->format('Y-m-d\TH:i')) }}"
                        required
                        class="{{ $inputClass }}
                               @error('tanggal_mulai') !border-red-400 @enderror"
                    >

                    @error('tanggal_mulai')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

                {{-- TANGGAL SELESAI --}}

                <div>

                    <label for="tanggal_selesai" class="{{ $labelClass }}">
                        Tanggal Selesai
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="datetime-local"
                        id="tanggal_selesai"
                        name="tanggal_selesai"
                        value="{{ old('tanggal_selesai', $assessment->tanggal_selesai?->format('Y-m-d\TH:i')) }}"
                        required
                        class="{{ $inputClass }}
                               @error('tanggal_selesai') !border-red-400 @enderror"
                    >

                    @error('tanggal_selesai')
                        <p class="mt-1.5 text-xs text-red-600">{{ $message }}</p>
                    @enderror

                </div>

            </div>

            {{-- PERINGATAN --}}

            <div
                class="mt-5 rounded-lg border border-[#ead79c]
                       border-l-4 border-l-[#e3b535]
                       bg-[#fdf9eb] px-4 py-3"
            >

                <p class="text-sm font-semibold text-[#806719]">
                    Perhatian
                </p>

                <p class="mt-1 text-xs leading-relaxed text-gray-600">
                    Standar nilai kelulusan hanya dapat diubah sebelum
                    peserta mulai mengerjakan assessment.
                </p>

            </div>

            {{-- TOMBOL AKSI --}}

            <div
                class="mt-6 flex flex-wrap items-center justify-end
                       gap-3 border-t border-[#e0e5df] pt-5"
            >

                <a
                    href="{{ route('hrd.assessment.index') }}"
                    class="inline-flex h-10 min-w-[90px]
                           items-center justify-center rounded-lg
                           border border-red-300 bg-white px-5
                           text-sm font-semibold text-red-600
                           hover:border-red-600 hover:bg-red-50"
                >
                    Batal
                </a>

                <button
                    type="submit"
                    class="inline-flex h-10 min-w-[160px]
                           items-center justify-center rounded-lg
                           border border-[#4c7b58] bg-[#4c7b58]
                           px-5 text-sm font-semibold text-white
                           transition-colors duration-200
                           hover:border-[#2c4a3e] hover:bg-[#2c4a3e]"
                >
                    Simpan Perubahan
                </button>

            </div>

        </form>

    </section>

</div>

@endsection