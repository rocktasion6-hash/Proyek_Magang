
@extends('layouts.hrd')

@section('title', 'Tambah Departemen')
@section('page_title', 'Tambah Departemen')

@section('content')

<div id="tdDepartemenPage" class="w-full max-w-none">

    {{-- ======================================
         CARD UTAMA
    ====================================== --}}
    <div class="w-full rounded-xl border border-[#D8E0DA] bg-white p-5 sm:p-7 lg:px-10 lg:py-8">

        {{-- ======================================
             HEADER
        ====================================== --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 pb-[18px]">

            <div>
                <h1 class="mb-1.5 text-2xl font-bold leading-tight text-[#214B38]">
                    Tambah Departemen
                </h1>

                <p class="text-[14.5px] leading-relaxed text-gray-600">
                    Tambahkan departemen baru ke sistem.
                </p>
            </div>

            {{-- TOMBOL KEMBALI - HIJAU --}}
            <a
                href="{{ route('hrd.departemen.index') }}"
                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-[#438452] bg-[#F5F6EF] px-[18px] py-2.5 text-sm font-semibold text-[#214B38] no-underline transition-colors duration-200 hover:border-[#438452] hover:bg-[#438452] hover:text-white"
            >
                Kembali
            </a>

        </div>

        {{-- ======================================
             PESAN ERROR VALIDASI
        ====================================== --}}
        @if($errors->any())

            <div
                role="alert"
                class="mb-[22px] rounded-lg border border-red-200 border-l-4 border-l-red-700 bg-red-50 px-[18px] py-3.5 text-[14.5px] leading-relaxed text-red-800"
            >

                <strong class="font-bold">
                    Terjadi kesalahan:
                </strong>

                <ul class="mt-2 list-disc space-y-1 pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        {{-- ======================================
             FORM TAMBAH DEPARTEMEN
        ====================================== --}}
        <form
            method="POST"
            action="{{ route('hrd.departemen.store') }}"
        >
            @csrf

            {{-- ======================================
                 NAMA DEPARTEMEN
            ====================================== --}}
            <div class="mb-[22px]">

                <label
                    for="nama_departemen"
                    class="mb-2 block text-[14.5px] font-bold text-gray-900"
                >
                    Nama Departemen
                </label>

                <input
                    type="text"
                    id="nama_departemen"
                    name="nama_departemen"
                    value="{{ old('nama_departemen') }}"
                    placeholder="Contoh: Produksi"
                    autocomplete="off"
                    required
                    class="w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-relaxed text-gray-900 outline-none transition-colors duration-200 placeholder:text-gray-400 focus:border-[#438452] focus:ring-2 focus:ring-[#438452]/20"
                >

                @error('nama_departemen')
                    <span class="mt-1.5 block text-[13px] font-semibold text-red-700">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            {{-- ======================================
                 DESKRIPSI
            ====================================== --}}
            <div class="mb-[22px]">

                <label
                    for="deskripsi"
                    class="mb-2 block text-[14.5px] font-bold text-gray-900"
                >
                    Deskripsi
                </label>

                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="5"
                    placeholder="Deskripsi departemen..."
                    class="min-h-[130px] w-full resize-y rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-relaxed text-gray-900 outline-none transition-colors duration-200 placeholder:text-gray-400 focus:border-[#438452] focus:ring-2 focus:ring-[#438452]/20"
                >{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <span class="mt-1.5 block text-[13px] font-semibold text-red-700">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            {{-- ======================================
                 TOMBOL AKSI
            ====================================== --}}
            <div class="mt-7 flex flex-wrap items-center gap-3 border-t border-gray-200 pt-[22px]">

                {{-- SIMPAN - HIJAU --}}
                <button
                    type="submit"
                    class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-[#438452] bg-[#438452] px-6 py-3 text-[15px] font-bold text-white transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42]"
                >
                    Simpan Departemen
                </button>

                {{-- BATAL - BORDER MERAH --}}
                <a
                    href="{{ route('hrd.departemen.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-[22px] py-3 text-[15px] font-semibold text-gray-700 no-underline transition-colors duration-200 hover: bg-[#F5F6EF]"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
