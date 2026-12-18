@extends('layouts.hrd')

@section('title', 'Unduh Word Assessment')

@section('page_title', 'Unduh Word Assessment')

@section('page_description', 'Pilih model soal assessment yang ingin diunduh.')

@section('content')

<div class="w-full min-w-0 space-y-5">

    <section
        class="rounded-xl border border-[#dce3dc]
               bg-white p-5 sm:p-6"
    >

        {{-- HEADER --}}

        <div
            class="relative rounded-lg bg-[#edf1ed]
                   py-3 pl-5 pr-4"
        >

            <span
                class="absolute bottom-2 left-0 top-2
                       w-[5px] rounded-full bg-[#4c7b58]"
                aria-hidden="true"
            ></span>

            <h2 class="text-base font-bold text-[#2c4a3e]">
                Pilih Model Soal
            </h2>

        </div>

        {{-- INFORMASI ASSESSMENT --}}

        <div
            class="mt-5 rounded-lg border border-[#dce3dc]
                   bg-[#f4f6f3] p-4"
        >

            <p class="text-xs font-semibold uppercase text-[#4c7b58]">
                Nama Assessment
            </p>

            <h3 class="mt-1 break-words text-lg font-bold text-[#2c4a3e]">
                {{ $assessment->nama_assessment }}
            </h3>

            <p class="mt-2 text-sm text-gray-600">
                Jumlah soal {{ $jumlahSoal }} soal
            </p>

        </div>

        {{-- PESAN ERROR --}}

        @if (session('word_error'))
            <div
                role="alert"
                class="mt-4 rounded-lg border border-red-200
                       bg-red-50 px-4 py-3 text-sm text-red-700"
            >
                {{ session('word_error') }}
            </div>
        @endif

        @if ($errors->any())
            <div
                role="alert"
                class="mt-4 rounded-lg border border-red-200
                       bg-red-50 px-4 py-3 text-sm text-red-700"
            >
                {{ $errors->first() }}
            </div>
        @endif

        {{-- FORM PILIH MODEL --}}

        <form
            method="GET"
            action="{{ route('hrd.assessment.word', $assessment) }}"
            class="mt-6"
        >

            <fieldset>

                <legend class="mb-3 text-sm font-semibold text-[#2c4a3e]">
                    Model Assessment
                </legend>

                <div
                    class="grid grid-cols-2 gap-3
                           sm:grid-cols-3 lg:grid-cols-5"
                >

                    @for ($i = 1; $i <= 10; $i++)

                        <label
                            class="relative block
                                   {{ $i > $jumlahModel
                                       ? 'cursor-not-allowed opacity-50'
                                       : 'cursor-pointer' }}"
                        >

                            <input
                                type="radio"
                                name="model"
                                value="{{ $i }}"
                                class="peer sr-only"
                                @checked($i === 1)
                                @disabled($i > $jumlahModel)
                                required
                            >

                            <div
                                class="rounded-xl border
                                       border-[#dce3dc] bg-white
                                       p-4 text-center
                                       transition-colors duration-200
                                       peer-checked:border-[#4c7b58]
                                       peer-checked:bg-[#edf3ee]
                                       peer-focus-visible:ring-2
                                       peer-focus-visible:ring-[#4c7b58]
                                       hover:border-[#4c7b58]"
                            >

                                <span
                                    class="block text-xs font-medium
                                           text-gray-500"
                                >
                                    Format Soal
                                </span>

                                <span
                                    class="mt-1 block text-lg
                                           font-bold text-[#2c4a3e]"
                                >
                                    Model {{ $i }}
                                </span>

                            </div>

                        </label>

                    @endfor

                </div>

            </fieldset>

            {{-- INFORMASI --}}

            <div
                class="mt-5 rounded-lg border border-[#dce3dc]
                       bg-[#f4f6f3] px-4 py-3"
            >

                <p class="text-sm leading-relaxed text-[#304c3f]">
                    Setiap model menggunakan urutan soal yang berbeda.
                    Kunci jawaban mengikuti nomor soal pada model yang dipilih.
                </p>

                @if ($jumlahModel < 10)
                    <p class="mt-2 text-sm font-medium text-amber-700">
                        Soal yang tersedia hanya mendukung
                        {{ $jumlahModel }} susunan model berbeda.
                    </p>
                @endif

            </div>

            {{-- TOMBOL --}}

            <div
                class="mt-6 flex flex-wrap justify-end gap-3
                       border-t border-[#e0e5df] pt-5"
            >

                <a
                    href="{{ route('hrd.assessment.show', $assessment) }}"
                    class="inline-flex h-11 items-center
                           justify-center rounded-lg
                           border border-red-300 bg-white
                           px-5 text-sm font-semibold text-red-600
                           hover:bg-red-50"
                >
                    Kembali
                </a>

                <button
                    type="submit"
                    class="inline-flex h-11 cursor-pointer
                           items-center justify-center rounded-lg
                           bg-[#4c7b58] px-6
                           text-sm font-semibold text-white
                           transition-colors hover:bg-[#2c4a3e]"
                >
                    Unduh Word
                </button>

            </div>

        </form>

    </section>

</div>

@endsection