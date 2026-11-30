
@extends('layouts.hrd')

@section('title', 'Edit Jabatan')
@section('page_title', 'Edit Jabatan')

@section('content')

<div id="ejJabatanPage" class="m-0 box-border w-full max-w-none">

    {{-- ======================================
         CARD UTAMA
    ====================================== --}}
    <div class="box-border w-full max-w-none rounded-[10px] border border-[#D8E0DA] bg-white p-5 md:px-10 md:py-8">

        {{-- ======================================
             HEADER
        ====================================== --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 pb-[18px]">

            <div>
                <h1 class="mb-1.5 text-2xl font-bold leading-tight text-[#2C4A3E]">
                    Edit Jabatan
                </h1>

                <p class="text-[14.5px] leading-[1.45] text-gray-600">
                    Perbarui informasi jabatan.
                </p>
            </div>

            {{-- TOMBOL KEMBALI --}}
            <a
                href="{{ route('hrd.jabatan.show', $jabatan) }}"
                class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-[7px] border border-[#C6D2C9] bg-[#F4F6F4] px-[18px] py-2.5 text-sm font-semibold text-[#2C4A3E] no-underline transition-colors duration-200 hover:border-[#4A7C59] hover:bg-[#4A7C59] hover:text-[#FDFDFC] active:border-[#4A7C59] active:bg-[#4A7C59] active:text-[#FDFDFC]"
            >
                Kembali
            </a>

        </div>

        {{-- ======================================
             PESAN ERROR
        ====================================== --}}
        @if($errors->any())

            <div class="mb-[22px] rounded-lg border border-red-200 border-l-4 border-l-red-800 bg-red-50 px-[18px] py-3.5 text-[14.5px] leading-[1.55] text-red-800">

                <strong class="font-bold">
                    Terjadi kesalahan:
                </strong>

                <ul class="ml-5 mt-2 list-disc space-y-1 pl-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>

            </div>

        @endif

        {{-- ======================================
             PERINGATAN
        ====================================== --}}
        <div class="mb-6 rounded-lg border border-[#D8E0DA] border-l-4 border-l-[#E3B535] bg-[#F4F6F4] px-[18px] py-[15px] text-sm leading-[1.55] text-gray-800">

            <strong class="font-bold text-[#2C4A3E]">
                Perhatian:
            </strong>

            Perubahan tipe atau urutan struktural dapat memengaruhi alur kenaikan jabatan.

        </div>

        {{-- ======================================
             FORM EDIT JABATAN
        ====================================== --}}
        <form
            method="POST"
            action="{{ route('hrd.jabatan.update', $jabatan) }}"
        >
            @csrf
            @method('PUT')

            {{-- ======================================
                 NAMA JABATAN DAN TIPE JABATAN
            ====================================== --}}
            <div class="mb-[22px] grid grid-cols-1 gap-x-8 gap-y-[22px] md:grid-cols-2">

                {{-- NAMA JABATAN --}}
                <div>
                    <label
                        for="nama_jabatan"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        Nama Jabatan
                    </label>

                    <input
                        type="text"
                        id="nama_jabatan"
                        name="nama_jabatan"
                        value="{{ old('nama_jabatan', $jabatan->nama_jabatan) }}"
                        required
                        autocomplete="off"
                        class="box-border w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-gray-900 outline-none transition-colors duration-200 focus:border-[#4A7C59] focus:outline-none"
                    >

                    @error('nama_jabatan')
                        <span class="mt-[7px] block text-[13px] font-semibold text-red-800">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- TIPE JABATAN --}}
                <div>
                    <label
                        for="tipe_jabatan"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        Tipe Jabatan
                    </label>

                    <select
                        name="tipe_jabatan"
                        id="tipe_jabatan"
                        required
                        onchange="toggleUrutan()"
                        class="box-border w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-gray-900 outline-none transition-colors duration-200 focus:border-[#4A7C59] focus:outline-none"
                    >
                        <option
                            value="operasional"
                            {{ old('tipe_jabatan', $jabatan->tipe_jabatan) === 'operasional' ? 'selected' : '' }}
                        >
                            Operasional (Crew, Operator, Teknisi, dll)
                        </option>

                        <option
                            value="struktural"
                            {{ old('tipe_jabatan', $jabatan->tipe_jabatan) === 'struktural' ? 'selected' : '' }}
                        >
                            Struktural (Wakil Foreman, Foreman, Supervisor, dll)
                        </option>
                    </select>

                    @error('tipe_jabatan')
                        <span class="mt-[7px] block text-[13px] font-semibold text-red-800">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

            </div>

            {{-- ======================================
                 LEVEL, URUTAN DAN STANDAR NILAI
            ====================================== --}}
            <div class="mb-[22px] grid grid-cols-1 gap-x-8 gap-y-[22px] md:grid-cols-2">

                {{-- URUTAN STRUKTURAL --}}
                <div
                    id="wrap_urutan"
                    class="{{ old('tipe_jabatan', $jabatan->tipe_jabatan) === 'struktural' ? 'block' : 'hidden' }}"
                >

                    <label
                        for="urutan_struktural"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        Urutan Struktural
                    </label>

                    <select
                        id="urutan_struktural"
                        name="urutan_struktural"
                        class="box-border w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-gray-900 outline-none transition-colors duration-200 focus:border-[#4A7C59] focus:outline-none"
                    >

                        <option value="">
                            -- Pilih Urutan --
                        </option>

                        <option
                            value="1"
                            {{ old('urutan_struktural', $jabatan->urutan_struktural) == 1 ? 'selected' : '' }}
                        >
                            1 — Wakil Foreman
                        </option>

                        <option
                            value="2"
                            {{ old('urutan_struktural', $jabatan->urutan_struktural) == 2 ? 'selected' : '' }}
                        >
                            2 — Foreman
                        </option>

                        <option
                            value="3"
                            {{ old('urutan_struktural', $jabatan->urutan_struktural) == 3 ? 'selected' : '' }}
                        >
                            3 — Wakil Supervisor
                        </option>

                        <option
                            value="4"
                            {{ old('urutan_struktural', $jabatan->urutan_struktural) == 4 ? 'selected' : '' }}
                        >
                            4 — Supervisor
                        </option>

                        <option
                            value="5"
                            {{ old('urutan_struktural', $jabatan->urutan_struktural) == 5 ? 'selected' : '' }}
                        >
                            5 — Wakil General Manager
                        </option>

                        <option
                            value="6"
                            {{ old('urutan_struktural', $jabatan->urutan_struktural) == 6 ? 'selected' : '' }}
                        >
                            6 — Manager
                        </option>

                    </select>

                    <small class="mt-[7px] block text-[13px] leading-[1.45] text-gray-600">
                        Urutan menentukan hierarki kenaikan jabatan struktural.
                    </small>

                    @error('urutan_struktural')
                        <span class="mt-[7px] block text-[13px] font-semibold text-red-800">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                {{-- LEVEL JABATAN --}}
                <div
                    id="wrap_level"
                    class="{{ old('tipe_jabatan', $jabatan->tipe_jabatan) === 'struktural' ? 'hidden' : 'block' }}"
                >

                    <label
                        for="level_jabatan"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        Level Jabatan
                    </label>

                    <input
                        type="number"
                        id="level_jabatan"
                        name="level_jabatan"
                        value="{{ old('level_jabatan', $jabatan->level_jabatan) }}"
                        min="0"
                        class="box-border w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-gray-900 outline-none transition-colors duration-200 focus:border-[#4A7C59] focus:outline-none"
                    >

                    <small class="mt-[7px] block text-[13px] leading-[1.45] text-gray-600">
                        0 = Crew, 1 = Level 1, 2 = Level 2, dst.
                    </small>

                    @error('level_jabatan')
                        <span class="mt-[7px] block text-[13px] font-semibold text-red-800">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                {{-- STANDAR NILAI ASSESSMENT --}}
                <div>
                    <label
                        for="standar_nilai"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        Standar Nilai Assessment
                    </label>

                    <input
                        type="number"
                        id="standar_nilai"
                        name="standar_nilai"
                        value="{{ old('standar_nilai', $jabatan->standar_nilai) }}"
                        min="0"
                        max="100"
                        step="0.01"
                        required
                        class="box-border w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-gray-900 outline-none transition-colors duration-200 focus:border-[#4A7C59] focus:outline-none"
                    >

                    <small class="mt-[7px] block text-[13px] leading-[1.45] text-gray-600">
                        Nilai minimal yang digunakan sebagai standar kelulusan.
                    </small>

                    @error('standar_nilai')
                        <span class="mt-[7px] block text-[13px] font-semibold text-red-800">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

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
                    class="box-border min-h-[125px] w-full resize-y rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-gray-900 outline-none transition-colors duration-200 focus:border-[#4A7C59] focus:outline-none"
                >{{ old('deskripsi', $jabatan->deskripsi) }}</textarea>

                @error('deskripsi')
                    <span class="mt-[7px] block text-[13px] font-semibold text-red-800">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            {{-- ======================================
                 TOMBOL AKSI
            ====================================== --}}
            <div class="mt-7 flex flex-wrap items-center gap-3 border-t border-gray-200 pt-[22px]">

                {{-- SIMPAN PERUBAHAN --}}
                <button
                    type="submit"
                    class="inline-flex box-border cursor-pointer items-center justify-center rounded-lg border border-[#4A7C59] bg-[#4A7C59] px-6 py-3 text-[15px] font-bold text-[#FDFDFC] transition-colors duration-200 hover:border-[#3B6649] hover:bg-[#3B6649] active:border-[#3B6649] active:bg-[#3B6649]"
                >
                    Simpan Perubahan
                </button>

                {{-- BATAL --}}
                <a
                    href="{{ route('hrd.jabatan.show', $jabatan) }}"
                    class="inline-flex box-border items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-[22px] py-3 text-[15px] font-semibold text-gray-800 no-underline transition-colors duration-200 hover:border-[#4A7C59] hover:bg-[#F4F6F4] active:border-[#4A7C59] active:bg-[#F4F6F4]"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

{{-- ======================================
     SCRIPT TIPE JABATAN
====================================== --}}
<script>
    function toggleUrutan() {
        const tipe = document.getElementById('tipe_jabatan').value;

        const wrapUrutan = document.getElementById('wrap_urutan');
        const wrapLevel = document.getElementById('wrap_level');

        if (tipe === 'struktural') {
            wrapUrutan.classList.remove('hidden');
            wrapUrutan.classList.add('block');

            wrapLevel.classList.remove('block');
            wrapLevel.classList.add('hidden');
        } else {
            wrapUrutan.classList.remove('block');
            wrapUrutan.classList.add('hidden');

            wrapLevel.classList.remove('hidden');
            wrapLevel.classList.add('block');
        }
    }
</script>

@endsection
