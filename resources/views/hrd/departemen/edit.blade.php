@extends('layouts.hrd')

@section('title', 'Edit Departemen')
@section('page_title', 'Edit Departemen')
@section('page_description', 'Memperbarui informasi departemen yang terdaftar dalam sistem.')

@section('content')

@php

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

    $labelClass = '
        mb-2 block text-sm
        font-semibold text-gray-700
    ';

    $inputClass = '
        box-border block h-11 w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3.5 text-sm text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $textareaClass = '
        box-border block min-h-[130px]
        w-full min-w-0 resize-y
        rounded-lg border border-[#dce3dc]
        bg-white px-3.5 py-3
        text-sm leading-7 text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $buttonClass = '
        inline-flex h-10 shrink-0
        cursor-pointer items-center justify-center
        gap-2 whitespace-nowrap rounded-lg
        border px-4 text-sm font-semibold
        no-underline transition-colors duration-200
        focus-visible:outline
        focus-visible:outline-2
        focus-visible:outline-offset-2
    ';

    $greenButtonClass = '
        border-[#4c7b58] bg-[#4c7b58]
        text-white
        hover:border-[#2c4a3e]
        hover:bg-[#2c4a3e]
        focus-visible:outline-[#4c7b58]
    ';

    $outlineButtonClass = '
        border-[#dce3dc] bg-white
        text-[#304c3f]
        hover:border-[#4c7b58]
        hover:bg-[#f4f6f3]
        focus-visible:outline-[#4c7b58]
    ';

    $redButtonClass = '
        border-red-300 bg-white
        text-red-600
        hover:border-red-600
        hover:bg-red-50
        focus-visible:outline-red-600
    ';

@endphp

<div id="edDepartemenPage"
     class="box-border w-full min-w-0
            max-w-full space-y-5">

    {{-- =========================================
         PESAN ERROR VALIDASI
    ========================================= --}}

    @if ($errors->any())

        <div role="alert"
             class="rounded-lg border border-red-200
                    border-l-4 border-l-red-600
                    bg-red-50 px-4 py-3.5">

            <div class="flex items-start gap-3">

                <svg
                    aria-hidden="true"

                    class="mt-0.5 h-5 w-5 shrink-0
                           text-red-600"

                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round">

                    <circle cx="12" cy="12" r="9"/>

                    <path d="M12 8v4"/>

                    <path d="M12 16h.01"/>

                </svg>

                <div class="min-w-0">

                    <p class="text-sm font-semibold
                              text-red-700">

                        Terjadi kesalahan

                    </p>

                    <ul class="mt-2 list-disc
                               space-y-1 pl-5
                               text-sm leading-relaxed
                               text-red-700">

                        @foreach ($errors->all() as $error)

                            <li>{{ $error }}</li>

                        @endforeach

                    </ul>

                </div>

            </div>

        </div>

    @endif

    {{-- =========================================
         CARD INFORMASI DEPARTEMEN
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        {{-- =========================================
             JUDUL BAGIAN DAN TOMBOL KEMBALI
        ========================================= --}}

        <div class="{{ $sectionTitleClass }}">

            <span
                aria-hidden="true"

                class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold
                       text-[#304c3f]">

                Informasi Departemen

            </h2>

            {{-- TOMBOL KEMBALI --}}

            <a
                href="{{ route('hrd.departemen.show', $departemen) }}"

                class="{{ $buttonClass }}
                       {{ $outlineButtonClass }}">

                Kembali

            </a>

        </div>

        {{-- =========================================
             DESKRIPSI BAGIAN
        ========================================= --}}

        <p class="mb-6 mt-4 text-sm
                  leading-relaxed text-gray-500">

            Perbarui nama dan deskripsi departemen
            sesuai dengan informasi terbaru.

        </p>

        {{-- =========================================
             FORM EDIT DEPARTEMEN
        ========================================= --}}

        <form
            id="formEditDepartemen"

            method="POST"

            action="{{ route('hrd.departemen.update', $departemen) }}">

            @csrf
            @method('PUT')

            <div class="space-y-5">

                {{-- =========================================
                     NAMA DEPARTEMEN
                ========================================= --}}

                <div>

                    <label
                        for="nama_departemen"

                        class="{{ $labelClass }}">

                        Nama Departemen

                        <span class="text-red-600">*</span>

                    </label>

                    <input
                        type="text"

                        id="nama_departemen"

                        name="nama_departemen"

                        value="{{ old('nama_departemen', $departemen->nama_departemen) }}"

                        placeholder="Masukkan nama departemen..."

                        autocomplete="off"

                        required

                        @error('nama_departemen')
                            aria-invalid="true"
                            aria-describedby="errorNamaDepartemen"
                        @enderror

                        class="{{ $inputClass }}

                               @error('nama_departemen')
                                   !border-red-400
                                   focus:!border-red-500
                                   focus:!ring-red-100
                               @enderror">

                    {{-- ERROR NAMA DEPARTEMEN --}}

                    @error('nama_departemen')

                        <p
                            id="errorNamaDepartemen"

                            class="mt-1.5 text-xs
                                   font-medium text-red-600">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

                {{-- =========================================
                     DESKRIPSI DEPARTEMEN
                ========================================= --}}

                <div>

                    <label
                        for="deskripsi"

                        class="{{ $labelClass }}">

                        Deskripsi

                        <span class="ml-1 text-xs
                                     font-normal text-gray-400">

                            (Opsional)

                        </span>

                    </label>

                    <textarea
                        id="deskripsi"

                        name="deskripsi"

                        rows="5"

                        placeholder="Masukkan deskripsi departemen..."

                        @error('deskripsi')
                            aria-invalid="true"
                            aria-describedby="errorDeskripsi"
                        @enderror

                        class="{{ $textareaClass }}

                               @error('deskripsi')
                                   !border-red-400
                                   focus:!border-red-500
                                   focus:!ring-red-100
                               @enderror">{{ old('deskripsi', $departemen->deskripsi) }}</textarea>

                    {{-- ERROR DESKRIPSI --}}

                    @error('deskripsi')

                        <p
                            id="errorDeskripsi"

                            class="mt-1.5 text-xs
                                   font-medium text-red-600">

                            {{ $message }}

                        </p>

                    @enderror

                </div>

            </div>

            {{-- =========================================
                 TOMBOL AKSI
            ========================================= --}}

            <div class="mt-6 flex flex-wrap
                        items-center justify-end
                        gap-2.5 border-t
                        border-[#e8ece8] pt-5">

                {{-- TOMBOL BATAL --}}

                <a
                    href="{{ route('hrd.departemen.index') }}"

                    class="{{ $buttonClass }}
                           {{ $redButtonClass }}
                           min-w-[90px]">

                    Batal

                </a>

                {{-- TOMBOL SIMPAN PERUBAHAN --}}

                <button
                    type="submit"

                    class="{{ $buttonClass }}
                           {{ $greenButtonClass }}
                           min-w-[160px]">

                    Simpan Perubahan

                </button>

            </div>

        </form>

    </section>

</div>

@endsection