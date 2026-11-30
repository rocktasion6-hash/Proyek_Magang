
@extends('layouts.hrd')

@section('title', 'Tambah Peningkatan Skill')
@section('page_title', 'Tambah Peningkatan Skill')

@section('content')

<div id="tpsPage" class="m-0 box-border w-full max-w-none">

    {{-- ======================================
         CARD UTAMA
    ====================================== --}}
    <div class="box-border w-full rounded-[10px] border border-[#D8E0DA] bg-white p-5 min-[769px]:px-10 min-[769px]:py-8">

        {{-- ======================================
             HEADER HALAMAN
        ====================================== --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-[#E5E7EB] pb-[18px]">

            <div class="min-w-0 flex-1">

                <h1 class="mb-1.5 text-2xl font-bold leading-[1.25] text-[#214B38]">
                    Tambah Pengajuan Peningkatan Skill
                </h1>

                <p class="max-w-3xl text-[14.5px] leading-[1.6] text-[#4B5563]">
                    Pengajuan hanya dapat menggunakan hasil assessment
                    yang sudah selesai dan berstatus
                    <strong class="font-bold text-[#214B38]">
                        LULUS
                    </strong>
                    untuk jabatan satu level di atas jabatan karyawan saat ini.
                </p>

            </div>

            {{-- TOMBOL KEMBALI --}}
            <a
                href="{{ route('hrd.peningkatan-skill.index') }}"
                class="inline-flex box-border items-center justify-center gap-2 whitespace-nowrap rounded-[7px] border border-[#C6D2C9] bg-[#F5F6EF] px-[18px] py-2.5 text-sm font-semibold text-[#214B38] no-underline transition-colors duration-200 hover:border-[#438452] hover:bg-[#438452] hover:text-white active:border-[#438452] active:bg-[#438452] active:text-white"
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
                class="mb-[22px] rounded-lg border border-[#FECACA] border-l-4 border-l-[#991B1B] bg-[#FEF2F2] px-[18px] py-3.5 text-[14.5px] leading-[1.55] text-[#991B1B]"
            >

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
             INFORMASI ALUR PENINGKATAN SKILL
        ====================================== --}}
        <div class="mb-6 rounded-lg border border-[#D8E0DA] border-l-4 border-l-[#E8C94E] bg-[#F5F6EF] px-[18px] py-[15px] text-sm leading-[1.7] text-[#1F2937]">

            <div class="mb-2 font-bold text-[#214B38]">
                Alur Pengembangan
            </div>

            <p class="leading-[1.7] text-[#374151]">

                <strong class="font-bold text-[#214B38]">
                    Crew
                </strong>

                <span class="font-semibold text-[#438452]">
                    &rarr;
                </span>

                <em>Pemindahan Jabatan</em>

                <span class="font-semibold text-[#438452]">
                    &rarr;
                </span>

                <strong class="font-bold text-[#214B38]">
                    Operator Loader Level 1
                </strong>

                <span class="font-semibold text-[#438452]">
                    &rarr;
                </span>

                <em>Assessment Level 2</em>

                <span class="font-semibold text-[#438452]">
                    &rarr;
                </span>

                Pengajuan Peningkatan Skill

                <span class="font-semibold text-[#438452]">
                    &rarr;
                </span>

                <strong class="font-bold text-[#214B38]">
                    Level 2
                </strong>

                <span class="font-semibold text-[#438452]">
                    &rarr;
                </span>

                assessment dan pengajuan berikutnya sampai

                <strong class="font-bold text-[#214B38]">
                    Level 5 (maks).
                </strong>

            </p>

            <div class="mt-3 border-t border-[#D8E0DA] pt-3 text-[13px] leading-[1.6] text-[#4B5563]">
                Jabatan tujuan mengikuti assessment untuk level berikutnya
                dan harus berasal dari jalur jabatan yang sama.
            </div>

        </div>

        {{-- ======================================
             INFORMASI ASSESSMENT KOSONG
        ====================================== --}}
        @if($hasilAssessments->isEmpty())

            <div class="mb-6 rounded-lg border border-[#E8C94E] border-l-4 border-l-[#D4B83B] bg-[#FFF9DF] px-[18px] py-[15px] text-sm leading-[1.6] text-[#214B38]">

                <strong class="mb-1 block font-bold">
                    Informasi Hasil Assessment
                </strong>

                <p>
                    Belum ada hasil assessment lulus yang sesuai
                    dengan jabatan karyawan saat ini dan level berikutnya.
                </p>

            </div>

        @endif

        {{-- ======================================
             FORM PENINGKATAN SKILL
        ====================================== --}}
        <form
            method="POST"
            action="{{ route('hrd.peningkatan-skill.store') }}"
        >
            @csrf

            {{-- ======================================
                 HASIL ASSESSMENT
            ====================================== --}}
            <div class="mb-[22px]">

                <label
                    for="hasil_assessment_id"
                    class="mb-2 block text-[14.5px] font-bold text-[#111827]"
                >
                    Hasil Assessment (Lulus)

                    <span class="text-red-700">*</span>
                </label>

                <select
                    id="hasil_assessment_id"
                    name="hasil_assessment_id"
                    required
                    class="box-border w-full rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-[15px] py-3 text-[14.5px] leading-[1.45] text-[#111827] outline-none transition-colors duration-200 focus:border-[#438452] focus:outline-none focus:ring-0"
                >

                    <option value="">
                        -- Pilih Hasil Assessment --
                    </option>

                    @foreach($hasilAssessments as $hasil)

                        @php
                            $peserta = $hasil->assessmentPeserta;
                            $karyawan = $peserta->karyawan;
                            $jabatan = $karyawan->jabatan;
                            $jabatanTujuan = $peserta->assessment->jabatan;
                        @endphp

                        <option
                            value="{{ $hasil->id }}"
                            {{ old('hasil_assessment_id') == $hasil->id ? 'selected' : '' }}
                        >
                            {{ $karyawan->nama }} ({{ $karyawan->nik }})
                            | {{ $jabatan->nama_jabatan }}
                            &rarr; {{ $jabatanTujuan->nama_jabatan }}
                            (Level {{ $jabatanTujuan->level_jabatan }})
                            | Nilai: {{ number_format($hasil->nilai_akhir, 2) }}
                        </option>

                    @endforeach

                </select>

                <small class="mt-[7px] block text-[13px] leading-[1.5] text-[#6B7280]">
                    Hanya menampilkan karyawan aktif level 1–4
                    dengan assessment level berikutnya yang sudah selesai dan lulus.
                </small>

                @error('hasil_assessment_id')

                    <span class="mt-[7px] block text-[13px] font-semibold text-[#991B1B]">
                        {{ $message }}
                    </span>

                @enderror

            </div>

            {{-- ======================================
                 TANGGAL PENGAJUAN
            ====================================== --}}
            <div class="mb-[22px]">

                <label
                    for="tanggal_pengajuan"
                    class="mb-2 block text-[14.5px] font-bold text-[#111827]"
                >
                    Tanggal Pengajuan

                    <span class="text-red-700">*</span>
                </label>

                <input
                    type="date"
                    id="tanggal_pengajuan"
                    name="tanggal_pengajuan"
                    value="{{ old('tanggal_pengajuan', now()->toDateString()) }}"
                    required
                    class="box-border w-full rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-[#111827] outline-none transition-colors duration-200 focus:border-[#438452] focus:outline-none focus:ring-0"
                >

                @error('tanggal_pengajuan')

                    <span class="mt-[7px] block text-[13px] font-semibold text-[#991B1B]">
                        {{ $message }}
                    </span>

                @enderror

            </div>

            {{-- ======================================
                 CATATAN
            ====================================== --}}
            <div class="mb-[22px]">

                <label
                    for="catatan"
                    class="mb-2 block text-[14.5px] font-bold text-[#111827]"
                >
                    Catatan
                </label>

                <textarea
                    id="catatan"
                    name="catatan"
                    rows="5"
                    placeholder="Masukkan catatan pengajuan..."
                    class="box-border min-h-[130px] w-full resize-y rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-[#111827] outline-none transition-colors duration-200 placeholder:text-[#9CA3AF] focus:border-[#438452] focus:outline-none focus:ring-0"
                >{{ old('catatan') }}</textarea>

                @error('catatan')

                    <span class="mt-[7px] block text-[13px] font-semibold text-[#991B1B]">
                        {{ $message }}
                    </span>

                @enderror

            </div>

            {{-- ======================================
                 TOMBOL AKSI
            ====================================== --}}
            <div class="mt-7 flex flex-wrap items-center gap-3 border-t border-[#E5E7EB] pt-[22px]">

                {{-- SIMPAN PENGAJUAN --}}
                <button
                    type="submit"
                    @disabled($hasilAssessments->isEmpty())
                    class="inline-flex box-border cursor-pointer items-center justify-center rounded-lg border-[1.5px] border-[#438452] bg-[#438452] px-6 py-3 text-[15px] font-bold text-white transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42] active:border-[#356C42] active:bg-[#356C42] disabled:cursor-not-allowed disabled:border-[#CBD5E1] disabled:bg-[#E5E7EB] disabled:text-[#9CA3AF]"
                >
                    Simpan Pengajuan
                </button>

                {{-- BATAL --}}
                <a
                    href="{{ route('hrd.peningkatan-skill.index') }}"
                    class="inline-flex box-border items-center justify-center rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-[22px] py-3 text-[15px] font-semibold text-[#1F2937] no-underline transition-colors duration-200 hover:border-[#438452] hover:bg-[#F5F6EF] active:border-[#438452] active:bg-[#F5F6EF]"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
