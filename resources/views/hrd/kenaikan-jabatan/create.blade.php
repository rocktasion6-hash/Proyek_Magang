
@extends('layouts.hrd')

@section('title', 'Buat Pengajuan Kenaikan Jabatan')
@section('page_title', 'Buat Pengajuan Kenaikan Jabatan')

@section('content')

<div class="w-full min-w-0 space-y-5">

    {{-- ========================================== --}}
    {{-- HEADER HALAMAN --}}
    {{-- ========================================== --}}

    <section class="rounded-2xl border border-[#d9e2db]
                    bg-white p-6 sm:p-8">

        <div class="flex flex-col gap-4
                    sm:flex-row sm:items-start sm:justify-between">

            <div class="min-w-0">

                <h1 class="text-2xl font-bold text-[#304c3f]">
                    Buat Pengajuan Kenaikan Jabatan
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Buat pengajuan kenaikan jabatan karyawan
                    berdasarkan hasil assessment yang telah lulus.
                </p>

            </div>

            {{-- KEMBALI --}}
            <a
                href="{{ route('hrd.kenaikan-jabatan.index') }}"
                class="inline-flex h-12 shrink-0
                       items-center justify-center self-start
                       rounded-lg border border-[#bfcbbf]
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

        <div class="mt-6 border-t border-[#e3e8e3]"></div>

    </section>


    {{-- ========================================== --}}
    {{-- VALIDASI --}}
    {{-- ========================================== --}}

    @if ($errors->any())

        <div class="rounded-xl border border-red-200
                    bg-red-50 px-5 py-4">

            <p class="mb-2 text-sm font-bold text-red-700">
                Terjadi kesalahan pada pengajuan:
            </p>

            <ul class="list-disc space-y-1 pl-5
                       text-sm text-red-700">

                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach

            </ul>

        </div>

    @endif


    {{-- ========================================== --}}
    {{-- INFORMASI ALUR KENAIKAN --}}
    {{-- ========================================== --}}

    <section class="rounded-xl border border-[#e0e5df]
                    bg-white p-5">

        <div class="mb-4 overflow-hidden rounded-lg
                    bg-[#f4f6f3]">

            <div class="rounded-l-md border-l-[5px]
                        border-[#4c7b58] px-5 py-3">

                <h2 class="text-base font-bold text-[#304c3f]">
                    Ketentuan Kenaikan Jabatan
                </h2>

            </div>

        </div>

        <p class="text-sm leading-7 text-gray-600">
            Pengajuan hanya dapat menggunakan hasil assessment
            yang telah selesai dan berstatus
            <span class="font-bold text-[#304c3f]">Lulus</span>.
            Jabatan tujuan harus sesuai dengan tahapan
            kenaikan jabatan yang berlaku.
        </p>

        <div class="mt-4 rounded-lg border border-[#dce7dd]
                    bg-[#f6f9f6] p-4">

            <p class="mb-2 text-sm font-bold text-[#304c3f]">
                Alur Kenaikan Jabatan
            </p>

            <p class="text-sm leading-7 text-gray-600">
                Karyawan operasional dapat mengajukan
                kenaikan ke jabatan struktural
                <span class="font-semibold text-[#304c3f]">
                    Urutan 1 (Wakil Foreman)
                </span>.
                Karyawan yang sudah berada pada jabatan
                struktural hanya dapat naik satu urutan
                pada setiap pengajuan, hingga
                <span class="font-semibold text-[#304c3f]">
                    Urutan 6 (Manager)
                </span>.
            </p>

            <p class="mt-3 text-sm leading-7 text-gray-600">
                Jabatan tujuan ditentukan berdasarkan
                assessment jabatan yang telah dinyatakan lulus.
            </p>

        </div>

    </section>


    {{-- ========================================== --}}
    {{-- FORM PENGAJUAN --}}
    {{-- ========================================== --}}

    <section class="rounded-xl border border-[#e0e5df]
                    bg-white p-5 sm:p-6">

        <div class="mb-5 overflow-hidden rounded-lg
                    bg-[#f4f6f3]">

            <div class="rounded-l-md border-l-[5px]
                        border-[#4c7b58] px-5 py-3">

                <h2 class="text-base font-bold text-[#304c3f]">
                    Informasi Pengajuan
                </h2>

            </div>

        </div>

        <p class="mb-6 text-sm text-gray-500">
            Lengkapi data berikut untuk membuat
            pengajuan kenaikan jabatan.
        </p>


        {{-- INFORMASI JIKA BELUM ADA ASSESSMENT --}}
        @if ($hasilAssessments->isEmpty())

            <div class="mb-6 rounded-lg border border-[#f1dfac]
                        bg-[#fffaf0] px-5 py-4">

                <p class="text-sm font-semibold text-[#927018]">
                    Belum ada hasil assessment yang memenuhi syarat.
                </p>

                <p class="mt-2 text-sm leading-6 text-gray-600">
                    Pengajuan baru dapat dibuat setelah
                    terdapat karyawan yang menyelesaikan
                    dan lulus assessment sesuai tahapan
                    kenaikan jabatan berikutnya.
                </p>

            </div>

        @endif


        <form
            method="POST"
            action="{{ route('hrd.kenaikan-jabatan.store') }}"
            class="space-y-6"
        >

            @csrf

            {{-- ====================================== --}}
            {{-- PILIH HASIL ASSESSMENT --}}
            {{-- ====================================== --}}

            <div>

                <label
                    for="hasil_assessment_id"
                    class="mb-2 block text-sm font-semibold
                           text-[#304c3f]"
                >
                    Hasil Assessment
                    <span class="text-red-600">*</span>
                </label>

                <select
                    name="hasil_assessment_id"
                    id="hasil_assessment_id"
                    required
                    @disabled($hasilAssessments->isEmpty())
                    class="block h-12 w-full rounded-lg
                           border border-[#d9e2db]
                           bg-white px-4 text-sm
                           text-gray-700 outline-none
                           transition-colors duration-200
                           focus:border-[#4c7b58]
                           focus:ring-2 focus:ring-[#dce8df]
                           disabled:cursor-not-allowed
                           disabled:bg-gray-100
                           @error('hasil_assessment_id')
                               border-red-400
                           @enderror"
                >

                    <option value="">
                        -- Pilih Hasil Assessment --
                    </option>

                    @foreach ($hasilAssessments as $hasil)

                        @php
                            $pesertaAssessment = $hasil->assessmentPeserta;

                            $karyawanAssessment =
                                $pesertaAssessment?->karyawan;

                            $jabatanAsal =
                                $karyawanAssessment?->jabatan;

                            $jabatanTujuan =
                                $pesertaAssessment?->assessment?->jabatan;
                        @endphp

                        <option
                            value="{{ $hasil->id }}"
                            @selected(
                                old('hasil_assessment_id') == $hasil->id
                            )
                        >

                            {{ $karyawanAssessment?->nama ?? '-' }}
                            |
                            {{ $karyawanAssessment?->nik ?? '-' }}
                            |
                            {{ $jabatanAsal?->nama_jabatan ?? '-' }}

                            @if ($jabatanAsal?->tipe_jabatan === 'struktural')
                                (Urutan {{ $jabatanAsal->urutan_struktural }})
                            @endif

                            →
                            {{ $jabatanTujuan?->nama_jabatan ?? '-' }}
                            (Urutan {{ $jabatanTujuan?->urutan_struktural ?? '-' }})

                            | Nilai:
                            {{ number_format($hasil->nilai_akhir, 2) }}
                            | Lulus

                        </option>

                    @endforeach

                </select>

                @error('hasil_assessment_id')
                    <p class="mt-2 text-xs font-medium text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                <p class="mt-2 text-xs leading-5 text-gray-500">
                    Hanya hasil assessment yang lulus
                    dan memenuhi tahapan kenaikan jabatan
                    yang ditampilkan.
                </p>

            </div>


            {{-- ====================================== --}}
            {{-- TANGGAL PENGAJUAN --}}
            {{-- ====================================== --}}

            <div class="grid grid-cols-1 gap-5 lg:grid-cols-2">

                <div>

                    <label
                        for="tanggal_pengajuan"
                        class="mb-2 block text-sm font-semibold
                               text-[#304c3f]"
                    >
                        Tanggal Pengajuan
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="date"
                        name="tanggal_pengajuan"
                        id="tanggal_pengajuan"
                        value="{{ old(
                            'tanggal_pengajuan',
                            now()->toDateString()
                        ) }}"
                        required
                        class="block h-12 w-full rounded-lg
                               border border-[#d9e2db]
                               bg-white px-4 text-sm text-gray-700
                               outline-none transition-colors
                               focus:border-[#4c7b58]
                               focus:ring-2 focus:ring-[#dce8df]
                               @error('tanggal_pengajuan')
                                   border-red-400
                               @enderror"
                    >

                    @error('tanggal_pengajuan')
                        <p class="mt-2 text-xs font-medium text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                </div>

            </div>


            {{-- ====================================== --}}
            {{-- CATATAN --}}
            {{-- ====================================== --}}

            <div>

                <label
                    for="catatan"
                    class="mb-2 block text-sm font-semibold
                           text-[#304c3f]"
                >
                    Catatan
                </label>

                <textarea
                    name="catatan"
                    id="catatan"
                    rows="4"
                    placeholder="Masukkan catatan atau alasan pengajuan kenaikan jabatan..."
                    class="block w-full resize-y rounded-lg
                           border border-[#d9e2db]
                           bg-white px-4 py-3
                           text-sm leading-6 text-gray-700
                           outline-none transition-colors
                           placeholder:text-gray-400
                           focus:border-[#4c7b58]
                           focus:ring-2 focus:ring-[#dce8df]
                           @error('catatan')
                               border-red-400
                           @enderror"
                >{{ old('catatan') }}</textarea>

                @error('catatan')
                    <p class="mt-2 text-xs font-medium text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                <p class="mt-2 text-xs text-gray-500">
                    Catatan dapat digunakan untuk memberikan
                    informasi tambahan terkait pengajuan.
                </p>

            </div>


            {{-- ====================================== --}}
            {{-- TOMBOL AKSI --}}
            {{-- ====================================== --}}

            <div class="flex flex-wrap items-center
                        justify-end gap-3
                        border-t border-[#e3e8e3] pt-5">

                {{-- BATAL --}}
                <a
                    href="{{ route('hrd.kenaikan-jabatan.index') }}"
                    class="inline-flex h-11 min-w-[110px]
                           items-center justify-center
                           rounded-lg border border-red-300
                           bg-white px-5 text-sm
                           font-semibold text-red-700
                           transition-colors duration-200
                           hover:border-red-700
                           hover:bg-red-700
                           hover:text-white"
                >
                    Batal
                </a>

                {{-- SIMPAN PENGAJUAN --}}
                <button
                    type="submit"
                    @disabled($hasilAssessments->isEmpty())
                    class="inline-flex h-11 min-w-[165px]
                           items-center justify-center
                           rounded-lg bg-[#4c7b58]
                           px-5 text-sm font-semibold
                           text-white
                           transition-colors duration-200
                           hover:bg-[#304c3f]
                           disabled:cursor-not-allowed
                           disabled:bg-gray-300
                           disabled:text-gray-500"
                >
                    Simpan Pengajuan
                </button>

            </div>

        </form>

    </section>

</div>

@endsection
