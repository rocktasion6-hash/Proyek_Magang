
@extends('layouts.hrd')

@section('title', 'Tambah Jabatan')
@section('page_title', 'Tambah Jabatan')

@section('content')

<div id="tjJabatanPage" class="m-0 box-border w-full max-w-none">

    {{-- ======================================
         CARD UTAMA
    ====================================== --}}
    <div class="box-border w-full max-w-none rounded-[10px] border border-[#D8E0DA] bg-white p-5 min-[769px]:px-10 min-[769px]:py-8">

        {{-- ======================================
             HEADER
        ====================================== --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-[#E5E7EB] pb-[18px]">

            <div>
                <h1 class="mb-1.5 text-2xl font-bold leading-[1.25] text-[#2C4A3E]">
                    Tambah Jabatan
                </h1>

                <p class="text-[14.5px] leading-[1.45] text-[#4B5563]">
                    Tambahkan jabatan baru ke sistem.
                </p>
            </div>

            {{-- TOMBOL KEMBALI --}}
            <a
                href="{{ route('hrd.jabatan.index') }}"
                class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-[7px] border border-[#C6D2C9] bg-[#F4F6F4] px-[18px] py-2.5 text-sm font-semibold text-[#2C4A3E] no-underline transition-colors duration-200 hover:border-[#4A7C59] hover:bg-[#4A7C59] hover:text-[#FDFDFC] active:border-[#4A7C59] active:bg-[#4A7C59] active:text-[#FDFDFC]"
            >
                Kembali
            </a>

        </div>

        {{-- ======================================
             PESAN ERROR
        ====================================== --}}
        @if($errors->any())

            <div
                class="mb-[22px] rounded-lg border border-[#FECACA] border-l-4 border-l-[#991B1B] bg-[#FEF2F2] px-[18px] py-3.5 text-[14.5px] leading-[1.55] text-[#991B1B]"
            >
                <strong>
                    Terjadi kesalahan:
                </strong>

                <ul class="ml-5 mt-2 list-disc pl-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>

        @endif

        {{-- ======================================
             PANDUAN TIPE JABATAN
        ====================================== --}}
        <div class="mb-6 rounded-lg border border-[#D8E0DA] border-l-4 border-l-[#E3B535] bg-[#F4F6F4] px-[18px] py-[15px] text-sm leading-[1.6] text-[#1F2937]">

            <strong class="text-[#2C4A3E]">
                Panduan Tipe Jabatan:
            </strong>
            <br>

            <strong class="text-[#2C4A3E]">
                Operasional
            </strong>
            —
            Crew, Operator Loader Level 1, Operator Loader Level 2, dst.
            <br>

            <strong class="text-[#2C4A3E]">
                Struktural
            </strong>
            —
            Wakil Foreman (urutan 1), Foreman (2),
            Wakil Supervisor (3), Supervisor (4),
            Wakil General Manager (5), Manager (6).

        </div>

        {{-- ======================================
             FORM TAMBAH JABATAN
        ====================================== --}}
        <form
            method="POST"
            action="{{ route('hrd.jabatan.store') }}"
        >
            @csrf

            {{-- ======================================
                 NAMA JABATAN DAN TIPE JABATAN
            ====================================== --}}
            <div class="mb-[22px] grid grid-cols-1 gap-x-8 gap-y-[22px] min-[769px]:grid-cols-2">

                {{-- NAMA JABATAN --}}
                <div>

                    <label
                        for="nama_jabatan"
                        class="mb-2 block text-[14.5px] font-bold text-[#111827]"
                    >
                        Nama Jabatan
                    </label>

                    <input
                        type="text"
                        id="nama_jabatan"
                        name="nama_jabatan"
                        value="{{ old('nama_jabatan') }}"
                        required
                        placeholder="Contoh: Operator Loader Level 1"
                        autocomplete="off"
                        class="box-border w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-[#111827] outline-none focus:border-[#4A7C59] focus:outline-none focus:ring-0"
                    >

                    @error('nama_jabatan')
                        <span class="mt-[7px] block text-[13px] font-semibold text-[#991B1B]">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                {{-- TIPE JABATAN --}}
                <div>

                    <label
                        for="tipe_jabatan"
                        class="mb-2 block text-[14.5px] font-bold text-[#111827]"
                    >
                        Tipe Jabatan
                    </label>

                    <select
                        name="tipe_jabatan"
                        id="tipe_jabatan"
                        required
                        onchange="toggleUrutan()"
                        class="box-border w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-[#111827] outline-none focus:border-[#4A7C59] focus:outline-none focus:ring-0"
                    >

                        <option
                            value="operasional"
                            {{ old('tipe_jabatan', 'operasional') === 'operasional' ? 'selected' : '' }}
                        >
                            Operasional (Crew, Operator, Teknisi, dll)
                        </option>

                        <option
                            value="struktural"
                            {{ old('tipe_jabatan') === 'struktural' ? 'selected' : '' }}
                        >
                            Struktural (Wakil Foreman, Foreman, Supervisor, dll)
                        </option>

                    </select>

                    @error('tipe_jabatan')
                        <span class="mt-[7px] block text-[13px] font-semibold text-[#991B1B]">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

            </div>

            {{-- ======================================
                 LEVEL, URUTAN DAN STANDAR NILAI
            ====================================== --}}
            <div class="mb-[22px] grid grid-cols-1 gap-x-8 gap-y-[22px] min-[769px]:grid-cols-2">

                {{-- URUTAN STRUKTURAL --}}
                <div
                    id="wrap_urutan"
                    class="{{ old('tipe_jabatan') === 'struktural' ? 'block' : 'hidden' }}"
                >

                    <label
                        for="urutan_struktural"
                        class="mb-2 block text-[14.5px] font-bold text-[#111827]"
                    >
                        Urutan Struktural
                    </label>

                    <select
                        id="urutan_struktural"
                        name="urutan_struktural"
                        class="box-border w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-[#111827] outline-none focus:border-[#4A7C59] focus:outline-none focus:ring-0"
                    >

                        <option value="">
                            -- Pilih Urutan --
                        </option>

                        <option
                            value="1"
                            {{ old('urutan_struktural') == 1 ? 'selected' : '' }}
                        >
                            1 — Wakil Foreman
                        </option>

                        <option
                            value="2"
                            {{ old('urutan_struktural') == 2 ? 'selected' : '' }}
                        >
                            2 — Foreman
                        </option>

                        <option
                            value="3"
                            {{ old('urutan_struktural') == 3 ? 'selected' : '' }}
                        >
                            3 — Wakil Supervisor
                        </option>

                        <option
                            value="4"
                            {{ old('urutan_struktural') == 4 ? 'selected' : '' }}
                        >
                            4 — Supervisor
                        </option>

                        <option
                            value="5"
                            {{ old('urutan_struktural') == 5 ? 'selected' : '' }}
                        >
                            5 — Wakil General Manager
                        </option>

                        <option
                            value="6"
                            {{ old('urutan_struktural') == 6 ? 'selected' : '' }}
                        >
                            6 — Manager
                        </option>

                    </select>

                    <small class="mt-[7px] block text-[13px] leading-[1.45] text-[#4B5563]">
                        Urutan menentukan hierarki kenaikan jabatan struktural.
                    </small>

                    @error('urutan_struktural')
                        <span class="mt-[7px] block text-[13px] font-semibold text-[#991B1B]">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                {{-- LEVEL JABATAN --}}
                <div
                    id="wrap_level"
                    class="{{ old('tipe_jabatan') === 'struktural' ? 'hidden' : 'block' }}"
                >

                    <label
                        for="level_jabatan"
                        class="mb-2 block text-[14.5px] font-bold text-[#111827]"
                    >
                        Level Jabatan
                    </label>

                    <input
                        type="number"
                        id="level_jabatan"
                        name="level_jabatan"
                        value="{{ old('level_jabatan', 1) }}"
                        min="0"
                        placeholder="Contoh: 1"
                        class="box-border w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-[#111827] outline-none focus:border-[#4A7C59] focus:outline-none focus:ring-0"
                    >

                    <small class="mt-[7px] block text-[13px] leading-[1.45] text-[#4B5563]">
                        0 = Crew, 1 = Level 1, 2 = Level 2, dst.
                    </small>

                    @error('level_jabatan')
                        <span class="mt-[7px] block text-[13px] font-semibold text-[#991B1B]">
                            {{ $message }}
                        </span>
                    @enderror

                </div>

                {{-- STANDAR NILAI ASSESSMENT --}}
                <div>

                    <label
                        for="standar_nilai"
                        class="mb-2 block text-[14.5px] font-bold text-[#111827]"
                    >
                        Standar Nilai Assessment
                    </label>

                    <input
                        type="number"
                        id="standar_nilai"
                        name="standar_nilai"
                        value="{{ old('standar_nilai', 80) }}"
                        min="0"
                        max="100"
                        step="0.01"
                        required
                        placeholder="Contoh: 80"
                        class="box-border w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-[#111827] outline-none focus:border-[#4A7C59] focus:outline-none focus:ring-0"
                    >

                    <small class="mt-[7px] block text-[13px] leading-[1.45] text-[#4B5563]">
                        Nilai minimal yang digunakan sebagai standar kelulusan.
                    </small>

                    @error('standar_nilai')
                        <span class="mt-[7px] block text-[13px] font-semibold text-[#991B1B]">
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
                    class="mb-2 block text-[14.5px] font-bold text-[#111827]"
                >
                    Deskripsi
                </label>

                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="5"
                    placeholder="Deskripsi jabatan..."
                    class="box-border min-h-[125px] w-full resize-y rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-[#111827] outline-none focus:border-[#4A7C59] focus:outline-none focus:ring-0"
                >{{ old('deskripsi') }}</textarea>

                @error('deskripsi')
                    <span class="mt-[7px] block text-[13px] font-semibold text-[#991B1B]">
                        {{ $message }}
                    </span>
                @enderror

            </div>

            {{-- ======================================
                 TOMBOL AKSI
            ====================================== --}}
            <div class="mt-7 flex flex-wrap items-center gap-3 border-t border-[#E5E7EB] pt-[22px]">

                {{-- SIMPAN JABATAN --}}
                <button
                    type="submit"
                    class="inline-flex box-border cursor-pointer items-center justify-center rounded-lg border border-[#4A7C59] bg-[#4A7C59] px-6 py-3 text-[15px] font-bold text-[#FDFDFC] transition-colors duration-200 hover:border-[#3B6649] hover:bg-[#3B6649] active:border-[#3B6649] active:bg-[#3B6649]"
                >
                    Simpan Jabatan
                </button>

                {{-- BATAL --}}
                <a
                    href="{{ route('hrd.jabatan.index') }}"
                    class="inline-flex box-border items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-[22px] py-3 text-[15px] font-semibold text-[#1F2937] no-underline transition-colors duration-200 hover:border-[#4A7C59] hover:bg-[#F4F6F4] active:border-[#4A7C59] active:bg-[#F4F6F4]"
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
