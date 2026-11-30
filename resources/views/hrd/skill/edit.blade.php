
@extends('layouts.hrd')

@section('title', 'Edit Skill')
@section('page_title', 'Edit Skill')

@section('content')

<div id="esSkillPage" class="m-0 box-border w-full max-w-none">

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
                    Edit Skill
                </h1>

                <p class="text-[14.5px] leading-[1.45] text-[#4B5563]">
                    Perbarui informasi skill.
                </p>
            </div>

            {{-- TOMBOL KEMBALI --}}
            <a
                href="{{ route('hrd.skill.show', $skill) }}"
                class="inline-flex box-border items-center justify-center whitespace-nowrap rounded-[7px] border border-[#C6D2C9] bg-[#F4F6F4] px-[18px] py-2.5 text-sm font-semibold text-[#2C4A3E] no-underline transition-[background-color,border-color,color] duration-200 ease-in-out hover:border-[#4A7C59] hover:bg-[#4A7C59] hover:text-[#FDFDFC] active:border-[#4A7C59] active:bg-[#4A7C59] active:text-[#FDFDFC]"
            >
                Kembali
            </a>

        </div>

        {{-- ======================================
             PESAN ERROR
        ====================================== --}}
        @if($errors->any())

            <div class="mb-[22px] rounded-lg border border-[#FECACA] border-l-4 border-l-[#991B1B] bg-[#FEF2F2] px-[18px] py-3.5 text-[14.5px] leading-[1.55] text-[#991B1B]">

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
             FORM EDIT SKILL
        ====================================== --}}
        <form
            method="POST"
            action="{{ route('hrd.skill.update', $skill) }}"
        >
            @csrf
            @method('PUT')

            {{-- ======================================
                 NAMA SKILL
            ====================================== --}}
            <div class="mb-[22px]">

                <label
                    for="nama_skill"
                    class="mb-2 block text-[14.5px] font-bold text-[#111827]"
                >
                    Nama Skill
                </label>

                <input
                    type="text"
                    id="nama_skill"
                    name="nama_skill"
                    value="{{ old('nama_skill', $skill->nama_skill) }}"
                    required
                    autocomplete="off"
                    class="box-border w-full rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-[#111827] outline-none transition-colors duration-200 ease-in-out focus:border-[#4A7C59] focus:outline-none focus:ring-0"
                >

                @error('nama_skill')
                    <span class="mt-[7px] block text-[13px] font-semibold text-[#991B1B]">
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
                    class="mb-2 block text-[14.5px] font-bold text-[#111827]"
                >
                    Deskripsi
                </label>

                <textarea
                    id="deskripsi"
                    name="deskripsi"
                    rows="5"
                    class="box-border min-h-[130px] w-full resize-y rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-[#111827] outline-none transition-colors duration-200 ease-in-out focus:border-[#4A7C59] focus:outline-none focus:ring-0"
                >{{ old('deskripsi', $skill->deskripsi) }}</textarea>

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

                {{-- SIMPAN PERUBAHAN --}}
                <button
                    type="submit"
                    class="inline-flex box-border cursor-pointer items-center justify-center rounded-lg border-[1.5px] border-[#4A7C59] bg-[#4A7C59] px-6 py-3 text-[15px] font-bold text-[#FDFDFC] transition-[background-color,border-color] duration-200 ease-in-out hover:border-[#3B6649] hover:bg-[#3B6649] active:border-[#3B6649] active:bg-[#3B6649]"
                >
                    Simpan Perubahan
                </button>

                {{-- BATAL --}}
                <a
                    href="{{ route('hrd.skill.show', $skill) }}"
                    class="inline-flex box-border items-center justify-center rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-[22px] py-3 text-[15px] font-semibold text-[#1F2937] no-underline transition-[background-color,border-color] duration-200 ease-in-out hover:border-[#4A7C59] hover:bg-[#F4F6F4] active:border-[#4A7C59] active:bg-[#F4F6F4]"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
