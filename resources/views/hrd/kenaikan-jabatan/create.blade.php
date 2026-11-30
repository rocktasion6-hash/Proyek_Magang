
@extends('layouts.hrd')

@section('title', 'Tambah Kenaikan Jabatan')
@section('page_title', 'Tambah Kenaikan Jabatan')

@section('content')

<div id="tkjPage" class="m-0 box-border w-full max-w-none">

    {{-- ======================================
         CARD UTAMA
    ====================================== --}}
    <div class="box-border w-full rounded-[10px] border border-[#D8E0DA] bg-white p-5 min-[769px]:px-10 min-[769px]:py-8">

        {{-- ======================================
             HEADER HALAMAN
        ====================================== --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-[#E5E7EB] pb-[18px]">

            <div class="min-w-0 flex-1">

                <h1 class="mb-1.5 text-2xl font-bold leading-[1.25] text-[#2C4A3E]">
                    Tambah Pengajuan Kenaikan Jabatan
                </h1>

                <p class="max-w-3xl text-[14.5px] leading-[1.6] text-[#4B5563]">
                    Pengajuan hanya dapat menggunakan hasil assessment
                    yang sudah selesai dan berstatus
                    <strong class="font-bold text-[#2C4A3E]">
                        LULUS
                    </strong>
                    untuk tahap struktural berikutnya.
                </p>

            </div>

            {{-- TOMBOL KEMBALI --}}
            <a
                href="{{ route('hrd.kenaikan-jabatan.index') }}"
                class="inline-flex box-border items-center justify-center gap-2 whitespace-nowrap rounded-[7px] border border-[#C6D2C9] bg-[#F4F6F4] px-[18px] py-2.5 text-sm font-semibold text-[#2C4A3E] no-underline transition-colors duration-200 hover:border-[#4A7C59] hover:bg-[#4A7C59] hover:text-[#FDFDFC] active:border-[#4A7C59] active:bg-[#4A7C59] active:text-[#FDFDFC]"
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

                        <li>
                            {{ $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif

        {{-- ======================================
             INFORMASI ALUR KENAIKAN JABATAN
        ====================================== --}}
        <div class="mb-6 rounded-lg border border-[#D8E0DA] border-l-4 border-l-[#E3B535] bg-[#F4F6F4] px-[18px] py-[15px] text-sm leading-[1.7] text-[#1F2937]">

            <div class="mb-2 font-bold text-[#2C4A3E]">
                Alur Kenaikan Jabatan
            </div>

            <p class="leading-[1.7] text-[#374151]">

                Karyawan operasional

                <span class="font-semibold text-[#2C4A3E]">
                    &rarr;
                </span>

                assessment struktural

                <strong class="font-bold text-[#2C4A3E]">
                    Urutan 1 (Wakil Foreman).
                </strong>

                Karyawan struktural harus naik satu urutan setiap kali
                melalui assessment jabatan tujuan berikutnya, sampai

                <strong class="font-bold text-[#2C4A3E]">
                    Urutan 6 (Manager).
                </strong>

                Jabatan tujuan mengikuti assessment yang lulus.

            </p>

            <div class="mt-3 border-t border-[#D8E0DA] pt-3 text-[13px] leading-[1.6] text-[#4B5563]">

                Setiap pengajuan kenaikan jabatan harus didasarkan pada
                hasil assessment yang telah dinyatakan lulus.

            </div>

        </div>

        {{-- ======================================
             INFORMASI JIKA ASSESSMENT KOSONG
        ====================================== --}}
        @if($hasilAssessments->isEmpty())

            <div class="mb-6 rounded-lg border border-[#D8E0DA] border-l-4 border-l-[#E3B535] bg-[#FDF6DF] px-[18px] py-[15px] text-[14px] leading-[1.6] text-[#2C4A3E]">

                <strong class="mb-1 block font-bold">
                    Informasi Hasil Assessment
                </strong>

                <p>
                    Belum ada hasil assessment lulus yang sesuai
                    dengan tahap kenaikan jabatan karyawan.
                </p>

            </div>

        @endif

        {{-- ======================================
             FORM PENGAJUAN KENAIKAN JABATAN
        ====================================== --}}
        <form
            method="POST"
            action="{{ route('hrd.kenaikan-jabatan.store') }}"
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
                    Hasil Assessment

                    <span class="text-red-700">*</span>
                </label>

                <select
                    id="hasil_assessment_id"
                    name="hasil_assessment_id"
                    required
                    class="box-border w-full rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-[15px] py-3 text-[14.5px] leading-[1.45] text-[#111827] outline-none transition-colors duration-200 focus:border-[#4A7C59] focus:outline-none focus:ring-0"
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

                            {{ $karyawan->nama }}
                            |
                            {{ $karyawan->nik }}
                            |
                            {{ $jabatan->nama_jabatan }}

                            @if($jabatan->tipe_jabatan === 'struktural')
                                (Urutan {{ $jabatan->urutan_struktural }})
                            @endif

                            &rarr;

                            {{ $jabatanTujuan->nama_jabatan }}
                            (Urutan {{ $jabatanTujuan->urutan_struktural }})

                            | Nilai:
                            {{ number_format($hasil->nilai_akhir, 2) }}

                            | Lulus

                        </option>

                    @endforeach

                </select>

                <small class="mt-[7px] block text-[13px] leading-[1.5] text-[#4B5563]">
                    Pilih hasil assessment yang telah lulus
                    dan sesuai dengan tahapan kenaikan jabatan.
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
                    class="box-border w-full rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-[#111827] outline-none transition-colors duration-200 focus:border-[#4A7C59] focus:outline-none focus:ring-0"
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
                    class="box-border min-h-[130px] w-full resize-y rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-[1.45] text-[#111827] outline-none transition-colors duration-200 placeholder:text-[#9CA3AF] focus:border-[#4A7C59] focus:outline-none focus:ring-0"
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
                    class="inline-flex box-border items-center justify-center rounded-lg border-[1.5px] border-[#4A7C59] bg-[#4A7C59] px-6 py-3 text-[15px] font-bold text-[#FDFDFC] transition-colors duration-200 hover:border-[#3B6649] hover:bg-[#3B6649] active:border-[#3B6649] active:bg-[#3B6649] disabled:cursor-not-allowed disabled:border-[#CBD5E1] disabled:bg-[#E5E7EB] disabled:text-[#9CA3AF]"
                >
                    Simpan Pengajuan
                </button>

                {{-- BATAL --}}
                <a
                    href="{{ route('hrd.kenaikan-jabatan.index') }}"
                    class="inline-flex box-border items-center justify-center rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-[22px] py-3 text-[15px] font-semibold text-[#1F2937] no-underline transition-colors duration-200 hover:border-[#4A7C59] hover:bg-[#F4F6F4] active:border-[#4A7C59] active:bg-[#F4F6F4]"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
