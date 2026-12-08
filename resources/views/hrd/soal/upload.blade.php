@extends('layouts.hrd')

@section('title', 'Upload Bank Soal')
@section('page_title', 'Upload Bank Soal')
@section('page_description', 'Unggah file Excel bank soal berdasarkan departemen dan jabatan.')

@section('content')

@php
    $sectionClass = '
        box-border w-full min-w-0 max-w-full
        rounded-xl border border-[#e0e5df]
        bg-white p-4 sm:p-5
    ';

    $sectionTitleClass = '
        relative flex min-h-[46px]
        items-center rounded-lg
        bg-[#f4f6f3] py-3 pl-5 pr-4
    ';

    $sectionLineClass = '
        absolute bottom-2 top-2 left-0
        w-[5px] rounded-full bg-[#4c7b58]
    ';

    $buttonClass = '
        inline-flex h-10 shrink-0
        cursor-pointer items-center justify-center
        whitespace-nowrap rounded-lg
        border px-4 text-sm font-semibold
        transition-colors duration-200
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
        border-[#c9d4df] bg-white
        text-[#304c3f]
        hover:border-[#4c7b58]
        hover:bg-[#f4f6f3]
        focus-visible:outline-[#4c7b58]
    ';

    $redButtonClass = '
        border-[#f0b4b4] bg-white
        text-[#b91c1c]
        hover:border-[#b91c1c]
        hover:bg-[#b91c1c]
        hover:text-white
        focus-visible:outline-red-600
    ';

    $inputClass = '
        box-border block w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3.5
        text-sm text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $labelClass = '
        mb-2 block text-sm
        font-semibold text-[#304c3f]
    ';
@endphp

<div class="box-border w-full min-w-0 max-w-full space-y-5">

    {{-- =========================================
         PILIH DEPARTEMEN
    ========================================= --}}

    @if (!$departemen)

        <section class="{{ $sectionClass }}">

            {{-- HEADER DAN LIVE SEARCH --}}

            <div class="{{ $sectionTitleClass }}
                        flex-wrap justify-between
                        gap-x-5 gap-y-3">

                <span aria-hidden="true"
                      class="{{ $sectionLineClass }}">
                </span>

                <h2 class="shrink-0 text-base font-bold text-[#304c3f]">
                    Pilih Departemen
                </h2>

                {{-- PENCARIAN DAN TOMBOL AKSI --}}

                <div class="flex min-w-0 flex-1
                            basis-[400px] flex-wrap
                            items-center justify-end gap-2">

                    {{-- INPUT LIVE SEARCH --}}

                    <div class="relative min-w-0 flex-1
                                basis-[180px] max-w-[280px]">

                        <svg
                            aria-hidden="true"
                            class="pointer-events-none absolute
                                   left-3 top-1/2 h-4 w-4
                                   -translate-y-1/2 text-gray-400"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.8">

                            <circle cx="11" cy="11" r="7"/>

                            <path d="m16 16 4 4"
                                  stroke-linecap="round"/>
                        </svg>

                        <input
                            type="search"
                            id="searchDepartemen"
                            autocomplete="off"
                            aria-label="Cari nama departemen"
                            placeholder="Cari departemen..."

                            class="box-border h-10 w-full
                                   min-w-0 rounded-lg
                                   border border-[#dce3dc]
                                   bg-white pl-9 pr-3
                                   text-sm text-gray-800
                                   outline-none
                                   placeholder:text-gray-400
                                   transition-colors duration-200
                                   focus:border-[#4c7b58]
                                   focus:ring-2
                                   focus:ring-[#4c7b58]/15">
                    </div>

                    {{-- TOMBOL RESET --}}

                    <button
                        type="button"
                        id="resetDepartemen"

                        class="{{ $buttonClass }}
                               {{ $outlineButtonClass }}
                               w-[76px]">

                        Reset

                    </button>

                    {{-- TOMBOL KEMBALI KE BANK SOAL --}}

                    <a href="{{ route('hrd.soal.index') }}"

                       class="{{ $buttonClass }}
                              {{ $greenButtonClass }}">

                        Kembali ke Bank Soal

                    </a>

                </div>

            </div>

            {{-- DESKRIPSI --}}

            <p class="mb-5 mt-4 text-sm
                      leading-relaxed text-gray-500">

                Pilih departemen yang akan digunakan
                untuk mengunggah bank soal.

            </p>

            {{-- =========================================
                 DAFTAR FOLDER DEPARTEMEN
            ========================================= --}}

            <div
                id="departemenContainer"

                class="grid min-w-0
                       grid-cols-[repeat(auto-fill,minmax(min(100%,240px),1fr))]
                       gap-4">

                @forelse ($departemens as $folderDepartemen)

                    <a
                        href="{{ route('hrd.soal.upload', [
                            'departemen_id' => $folderDepartemen->id
                        ]) }}"

                        data-departemen-card
                        data-nama-departemen="{{ $folderDepartemen->nama_departemen }}"

                        class="group relative flex min-h-[170px]
                               min-w-0 flex-col
                               justify-between gap-4
                               rounded-xl border
                               border-[#e0e5df] bg-white p-5
                               no-underline

                               transition-[background-color,border-color,box-shadow]
                               duration-200

                               hover:border-[#4c7b58]
                               hover:bg-[#f4f6f3]
                               hover:shadow-sm

                               focus-visible:outline
                               focus-visible:outline-2
                               focus-visible:outline-offset-2
                               focus-visible:outline-[#4c7b58]

                               [&[hidden]]:!hidden">

                        {{-- IKON FOLDER DAN PANAH --}}

                        <div class="flex items-start
                                    justify-between gap-3">

                            {{-- IKON FOLDER HIJAU --}}

                            <svg
                                aria-hidden="true"

                                class="h-[50px] w-[60px]
                                       shrink-0
                                       transition-transform duration-200
                                       group-hover:-translate-y-1
                                       motion-reduce:!transform-none"

                                viewBox="0 0 64 52"
                                fill="none">

                                {{-- BELAKANG FOLDER --}}

                                <path
                                    d="M4 8 Q4 4 8 4 H25
                                       L32 12 H56 Q60 12 60 16
                                       V44 Q60 48 56 48
                                       H8 Q4 48 4 44 Z"

                                    fill="#2c4a3e"/>

                                {{-- DEPAN FOLDER --}}

                                <path
                                    d="M5 19 Q5 15 10 15 H57
                                       Q62 15 61 20
                                       L56 44 Q55 48 50 48
                                       H8 Q4 48 4 44 Z"

                                    fill="#4c7b58"/>

                                {{-- AKSEN FOLDER --}}

                                <path
                                    d="M9 19 H56"
                                    stroke="#81a78a"
                                    stroke-width="2"
                                    stroke-linecap="round"/>

                            </svg>

                            {{-- INDIKATOR PANAH --}}

                            <span class="inline-flex h-8 w-8
                                         shrink-0 items-center
                                         justify-center rounded-lg
                                         border border-[#e0e5df]
                                         bg-white text-[#4c7b58]

                                         transition-colors duration-200

                                         group-hover:border-[#4c7b58]
                                         group-hover:bg-[#4c7b58]
                                         group-hover:text-white">

                                <svg
                                    aria-hidden="true"
                                    class="h-4 w-4"
                                    viewBox="0 0 24 24"
                                    fill="none"
                                    stroke="currentColor"
                                    stroke-width="2">

                                    <path
                                        d="m9 18 6-6-6-6"
                                        stroke-linecap="round"
                                        stroke-linejoin="round"/>

                                </svg>

                            </span>

                        </div>

                        {{-- NAMA DEPARTEMEN --}}

                        <div class="min-w-0">

                            <h3 class="text-sm font-bold
                                       leading-relaxed
                                       text-[#304c3f]
                                       [overflow-wrap:anywhere]">

                                {{ $folderDepartemen->nama_departemen }}

                            </h3>

                            <p class="mt-1.5 text-xs
                                      leading-relaxed text-gray-500">

                                Pilih departemen

                            </p>

                        </div>

                    </a>

                @empty

                    {{-- DEPARTEMEN BELUM TERSEDIA --}}

                    <div class="col-span-full rounded-lg
                                border border-dashed
                                border-[#e0e5df] bg-[#fafbf9]
                                px-5 py-10 text-center">

                        <p class="text-sm font-semibold text-gray-700">
                            Belum ada departemen.
                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            Tambahkan departemen terlebih dahulu.
                        </p>

                    </div>

                @endforelse

            </div>

            {{-- =========================================
                 HASIL PENCARIAN KOSONG
            ========================================= --}}

            <div
                id="departemenTidakDitemukan"
                hidden
                role="status"

                class="rounded-lg border border-dashed
                       border-[#e0e5df] bg-[#fafbf9]
                       px-5 py-12 text-center
                       [&[hidden]]:!hidden">

                <svg
                    aria-hidden="true"
                    class="mx-auto mb-3 h-12 w-12
                           text-[#9caf9f]"
                    viewBox="0 0 24 24"
                    fill="none"
                    stroke="currentColor"
                    stroke-width="1.5">

                    <path
                        d="M3 7V5a2 2 0 0 1 2-2h4l2 2h8a2 2 0 0 1 2 2v5"
                        stroke-linecap="round"
                        stroke-linejoin="round"/>

                    <path
                        d="M3 7v12a2 2 0 0 0 2 2h7"
                        stroke-linecap="round"/>

                    <circle cx="17" cy="16" r="4"/>

                    <path d="m20 19 3 3"
                          stroke-linecap="round"/>

                </svg>

                <p class="text-sm font-semibold text-gray-700">
                    Departemen tidak ditemukan.
                </p>

                <p class="mt-1 text-xs text-gray-500">

                    Tidak ada nama departemen yang sesuai
                    dengan pencarian.

                </p>

            </div>

        </section>

    @else

        {{-- =========================================
             DEPARTEMEN TERPILIH
        ========================================= --}}

        <section class="{{ $sectionClass }}">

            <div class="flex min-w-0 flex-wrap
                        items-center justify-between gap-4">

                {{-- INFORMASI DEPARTEMEN --}}

                <div class="flex min-w-0 flex-1
                            basis-[220px]
                            items-center gap-4">

                    {{-- IKON FOLDER HIJAU --}}

                    <div class="flex h-[68px] w-[68px]
                                shrink-0 items-center
                                justify-center rounded-xl
                                border border-[#d4e2d6]
                                bg-[#edf3ee]">

                        <svg
                            aria-hidden="true"
                            class="h-[43px] w-[48px]"
                            viewBox="0 0 64 52"
                            fill="none">

                            <path
                                d="M4 8 Q4 4 8 4 H25
                                   L32 12 H56 Q60 12 60 16
                                   V44 Q60 48 56 48
                                   H8 Q4 48 4 44 Z"

                                fill="#2c4a3e"/>

                            <path
                                d="M5 19 Q5 15 10 15 H57
                                   Q62 15 61 20
                                   L56 44 Q55 48 50 48
                                   H8 Q4 48 4 44 Z"

                                fill="#4c7b58"/>

                            <path
                                d="M9 19 H56"
                                stroke="#81a78a"
                                stroke-width="2"
                                stroke-linecap="round"/>

                        </svg>

                    </div>

                    {{-- NAMA DEPARTEMEN TERPILIH --}}

                    <div class="min-w-0">

                        <p class="text-xs font-medium text-gray-500">
                            Departemen Terpilih
                        </p>

                        <h2 class="mt-1 text-lg font-bold
                                   leading-relaxed
                                   text-[#304c3f]
                                   [overflow-wrap:anywhere]">

                            {{ $departemen->nama_departemen }}

                        </h2>

                    </div>

                </div>

                {{-- TOMBOL NAVIGASI --}}

                <div class="flex flex-wrap items-center gap-2">

                    <a href="{{ route('hrd.soal.upload') }}"

                       class="{{ $buttonClass }}
                              {{ $outlineButtonClass }}">

                        Ganti Departemen

                    </a>

                    <a href="{{ route('hrd.soal.index') }}"

                       class="{{ $buttonClass }}
                              {{ $greenButtonClass }}">

                        Kembali ke Bank Soal

                    </a>

                </div>

            </div>

        </section>

        {{-- =========================================
             PESAN VALIDASI
        ========================================= --}}

        @if ($errors->any())

            <div role="alert"
                 class="rounded-lg border border-red-200
                        bg-red-50 px-4 py-3
                        text-sm text-red-700">

                <p class="mb-2 font-semibold">
                    Periksa kembali data upload:
                </p>

                <ul class="list-disc space-y-1 pl-5">

                    @foreach ($errors->all() as $error)

                        <li>{{ $error }}</li>

                    @endforeach

                </ul>

            </div>

        @endif

        {{-- ERROR PROSES IMPORT EXCEL --}}

        @if (session('upload_errors'))

            <div role="alert"
                 class="rounded-lg border border-red-200
                        bg-red-50 px-4 py-3
                        text-sm text-red-700">

                <p class="mb-2 font-semibold">
                    Beberapa data Excel tidak berhasil diproses:
                </p>

                <ul class="list-disc space-y-1 pl-5">

                    @foreach (session('upload_errors') as $error)

                        <li>
                            {{ is_array($error)
                                ? implode(' - ', $error)
                                : $error }}
                        </li>

                    @endforeach

                </ul>

            </div>

        @endif

        {{-- =========================================
             FORM UPLOAD DAN PANDUAN EXCEL
        ========================================= --}}

        <div class="grid min-w-0 grid-cols-1
                    items-start gap-5 xl:grid-cols-3">

            {{-- =========================================
                 FORM UPLOAD BANK SOAL
            ========================================= --}}

            <section class="{{ $sectionClass }} xl:col-span-2">

                <div class="{{ $sectionTitleClass }}">

                    <span aria-hidden="true"
                          class="{{ $sectionLineClass }}">
                    </span>

                    <h2 class="text-base font-bold text-[#304c3f]">
                        Form Upload Bank Soal
                    </h2>

                </div>

                <p class="mb-5 mt-4 text-sm
                          leading-relaxed text-gray-500">

                    Pilih jabatan tujuan, lalu masukkan file
                    Excel berdasarkan level yang diperlukan.

                </p>

                @if ($jabatans->isEmpty())

                    <div class="rounded-lg border
                                border-[#eee4bf]
                                bg-[#faf6e7] p-4
                                text-sm leading-relaxed
                                text-[#806423]">

                        Belum ada jabatan operasional level 1–5
                        atau jabatan struktural yang valid.

                    </div>

                @else

                    <form
                        id="formUploadBankSoal"
                        method="POST"
                        action="{{ route('hrd.soal.upload.store') }}"
                        enctype="multipart/form-data"
                        class="min-w-0">

                        @csrf

                        <input
                            type="hidden"
                            name="departemen_id"
                            value="{{ $departemen->id }}">

                        {{-- =========================================
                             PILIH JABATAN
                        ========================================= --}}

                        <div class="mb-5 min-w-0">

                            <label for="jabatan_id"
                                   class="{{ $labelClass }}">

                                Jabatan Tujuan

                                <span class="text-red-600">*</span>

                            </label>

                            <select
                                id="jabatan_id"
                                name="jabatan_id"
                                required

                                class="{{ $inputClass }}
                                       h-11 cursor-pointer">

                                <option value="">
                                    -- Pilih Jabatan --
                                </option>

                                @foreach ($jabatans as $jabatan)

                                    <option
                                        value="{{ $jabatan->id }}"
                                        @selected(old('jabatan_id') == $jabatan->id)>

                                        {{ $jabatan->nama_jabatan }}

                                        {{ $jabatan->tipe_jabatan === 'struktural'
                                            ? '(Jabatan Struktural)'
                                            : '(Level '.$jabatan->level_jabatan.')' }}

                                    </option>

                                @endforeach

                            </select>

                        </div>

                        {{-- =========================================
                             FILE EXCEL BANK SOAL
                        ========================================= --}}

                        <div class="min-w-0 border-t
                                    border-[#e8ece8] pt-5">

                            <h3 class="text-sm font-bold text-[#304c3f]">
                                File Excel Bank Soal
                            </h3>

                            <p class="mb-4 mt-1.5 text-xs
                                      leading-relaxed text-gray-500">

                                Kolom upload akan muncul otomatis
                                sesuai jabatan dan level yang dipilih.

                            </p>

                            {{-- INPUT FILE DINAMIS --}}

                            <div
                                id="file-level-container"
                                aria-live="polite"
                                class="min-w-0 space-y-3">
                            </div>

                            {{-- KETERANGAN UPLOAD --}}

                            <div
                                id="file-level-help"

                                class="mt-3 rounded-lg
                                       border border-[#e0e5df]
                                       bg-[#f4f6f3]
                                       px-4 py-3 text-xs
                                       leading-6 text-gray-600">

                                Pilih jabatan tujuan untuk menampilkan
                                file Excel yang harus diunggah.

                            </div>

                        </div>

                        {{-- =========================================
                             TOMBOL AKSI
                        ========================================= --}}

                        <div class="mt-6 flex flex-wrap
                                    items-center justify-end gap-3
                                    border-t border-[#e8ece8] pt-5">

                            {{-- TOMBOL BATAL --}}

                            <a href="{{ route('hrd.soal.index') }}"

                               class="{{ $buttonClass }}
                                      {{ $redButtonClass }}
                                      min-w-[110px]">

                                Batal

                            </a>

                            {{-- TOMBOL UPLOAD --}}

                            <button
                                id="submit-upload"
                                type="submit"
                                disabled

                                class="{{ $buttonClass }}
                                       {{ $greenButtonClass }}
                                       min-w-[130px]

                                       disabled:cursor-not-allowed
                                       disabled:!border-gray-300
                                       disabled:!bg-gray-300
                                       disabled:!text-white">

                                Upload Soal

                            </button>

                        </div>

                    </form>

                @endif

            </section>

            {{-- =========================================
                 PANDUAN FORMAT EXCEL
            ========================================= --}}

            <aside class="{{ $sectionClass }}">

                <div class="{{ $sectionTitleClass }}">

                    <span aria-hidden="true"
                          class="{{ $sectionLineClass }}">
                    </span>

                    <h2 class="text-base font-bold text-[#304c3f]">
                        Panduan Format Excel
                    </h2>

                </div>

                <p class="mb-5 mt-4 text-xs
                          leading-6 text-gray-500">

                    Unggah Excel asli perusahaan (.xls atau .xlsx)
                    tanpa mengubah judul, petunjuk, header Mandarin,
                    maupun posisi kolom.

                    Header berada pada baris 3 dan soal
                    dimulai pada baris 4.

                </p>

                {{-- =========================================
                     TABEL FORMAT EXCEL
                ========================================= --}}

                <div class="mb-5 w-full min-w-0
                            overflow-x-auto rounded-lg
                            border border-[#e0e5df]">

                    <table class="w-full border-collapse
                                  text-left text-xs leading-5">

                        <thead class="bg-[#f4f6f3] text-[#304c3f]">

                            <tr>

                                <th class="px-3 py-3 font-semibold">
                                    Kolom
                                </th>

                                <th class="px-3 py-3 font-semibold">
                                    Header asli
                                </th>

                            </tr>

                        </thead>

                        <tbody class="divide-y divide-[#e8ece8]
                                      text-gray-700">

                            @foreach ([
                                'A' => 'Nomor (tanpa header)',
                                'B' => '知识点',
                                'C' => '题型',
                                'D' => '难度',
                                'E' => '分数',
                                'F' => '题目内容',
                                'G' => '可选项A',
                                'H' => '可选项B',
                                'I' => '可选项C',
                                'J' => '可选项D',
                                'K' => '可选项E',
                                'L–U' => '可选项F – 可选项O',
                                'V' => '正确答案',
                                'W' => '说明',
                                'X' => '大题行号',
                                'Y' => '试卷题型说明',
                                'Z' => '有效期'
                            ] as $kolom => $header)

                                <tr class="transition-colors
                                           hover:bg-[#fafbf9]">

                                    <td class="whitespace-nowrap
                                               px-3 py-2 font-medium
                                               text-[#304c3f]">

                                        {{ $kolom }}

                                    </td>

                                    <td class="px-3 py-2">

                                        {{ $header }}

                                    </td>

                                </tr>

                            @endforeach

                        </tbody>

                    </table>

                </div>

                {{-- =========================================
                     KETENTUAN JAWABAN
                ========================================= --}}

                <div class="mb-5">

                    <h3 class="mb-3 text-sm font-semibold text-[#304c3f]">
                        Ketentuan Jawaban
                    </h3>

                    <ul class="list-disc space-y-2 pl-5
                               text-xs leading-6 text-gray-600">

                        <li>
                            <strong class="text-[#304c3f]">
                                单选题 — Pilihan Ganda:
                            </strong>

                            Satu huruf, contoh A.
                        </li>

                        <li>
                            <strong class="text-[#304c3f]">
                                多选题 — Multi Jawaban:
                            </strong>

                            Beberapa huruf tanpa pemisah,
                            contoh ABC.
                        </li>

                        <li>
                            <strong class="text-[#304c3f]">
                                判断题 — Benar/Salah:
                            </strong>

                            1 untuk benar, 0 untuk salah;
                            kolom pilihan kosong.
                        </li>

                        <li>

                            Kolom pilihan A–E didukung.
                            Kolom F–O tetap pada template
                            dan harus kosong.

                        </li>

                        <li>

                            Nilai poin pada kolom E berupa
                            bilangan bulat nonnegatif.

                        </li>

                    </ul>

                </div>

                {{-- =========================================
                     SOP JUMLAH SOAL
                ========================================= --}}

                <div class="border-t border-[#e8ece8] pt-5">

                    <h3 class="mb-3 text-sm font-semibold text-[#304c3f]">
                        SOP Jumlah Soal
                    </h3>

                    <div class="space-y-2">

                        {{-- LEVEL 1 --}}

                        <div class="flex items-center
                                    justify-between gap-3
                                    rounded-lg border
                                    border-[#e0e5df]
                                    bg-[#f4f6f3] px-3 py-3">

                            <span class="text-xs text-gray-600">
                                Level 1
                            </span>

                            <span class="text-xs font-semibold text-[#304c3f]">
                                150 Soal
                            </span>

                        </div>

                        {{-- LEVEL 2–5 --}}

                        <div class="flex items-center
                                    justify-between gap-3
                                    rounded-lg border
                                    border-[#e0e5df]
                                    bg-[#f4f6f3] px-3 py-3">

                            <span class="text-xs text-gray-600">
                                Level 2–5
                            </span>

                            <span class="text-xs font-semibold text-[#304c3f]">
                                50 Soal / Level
                            </span>

                        </div>

                    </div>

                </div>

                {{-- =========================================
                     INFORMASI TAMBAHAN
                ========================================= --}}

                <div class="mt-5 border-t border-[#e8ece8]
                            pt-5 text-xs leading-6 text-gray-600">

                    <p>

                        Untuk jabatan operasional, unggah satu file
                        Excel setiap level dari Level 1 sampai
                        level jabatan tujuan.

                    </p>

                    <p class="mt-3">

                        Untuk jabatan struktural, unggah satu file
                        Excel khusus jabatan tersebut.

                    </p>

                    <div class="mt-4 rounded-lg
                                border border-[#d4e2d6]
                                bg-[#edf3ee] p-3">

                        <p class="font-medium text-[#3b6649]">

                            Bank soal yang sudah diunggah
                            sebelumnya tetap ditambahkan.

                        </p>

                    </div>

                </div>

            </aside>

        </div>

    @endif

</div>

{{-- =========================================
     JAVASCRIPT LIVE SEARCH DEPARTEMEN
========================================= --}}

@if (!$departemen)

<script>
    (() => {

        const searchInput = document.getElementById(
            'searchDepartemen'
        );

        const resetButton = document.getElementById(
            'resetDepartemen'
        );

        const emptyState = document.getElementById(
            'departemenTidakDitemukan'
        );

        const cards = document.querySelectorAll(
            '[data-departemen-card]'
        );

        if (!searchInput || !resetButton || !emptyState) {
            return;
        }

        /*
         * Filter nama departemen secara langsung.
         */

        function filterDepartemen() {

            const keyword = searchInput.value
                .trim()
                .toLowerCase();

            let jumlahDitampilkan = 0;

            cards.forEach((card) => {

                const namaDepartemen = (
                    card.dataset.namaDepartemen || ''
                ).toLowerCase();

                const cocok = namaDepartemen.includes(keyword);

                card.hidden = !cocok;

                if (cocok) {
                    jumlahDitampilkan++;
                }

            });

            /*
             * Tampilkan pesan jika tidak ada hasil.
             */

            emptyState.hidden = !(
                cards.length > 0 &&
                jumlahDitampilkan === 0
            );

        }

        /*
         * Jalankan pencarian saat pengguna mengetik.
         */

        searchInput.addEventListener(
            'input',
            filterDepartemen
        );

        /*
         * Reset pencarian.
         */

        resetButton.addEventListener('click', () => {

            searchInput.value = '';

            filterDepartemen();

            searchInput.focus();

        });

        filterDepartemen();

    })();
</script>

@endif

{{-- =========================================
     JAVASCRIPT UPLOAD FILE DINAMIS
========================================= --}}

@if ($departemen && $jabatans->isNotEmpty())

<script>
    (() => {

        const bankJabatans = @json($bankJabatans);

        const jabatanSelect = document.getElementById(
            'jabatan_id'
        );

        const fileLevelContainer = document.getElementById(
            'file-level-container'
        );

        const fileLevelHelp = document.getElementById(
            'file-level-help'
        );

        const submitUpload = document.getElementById(
            'submit-upload'
        );

        if (
            !jabatanSelect ||
            !fileLevelContainer ||
            !fileLevelHelp ||
            !submitUpload
        ) {
            return;
        }

        /*
         * Menampilkan input file sesuai jabatan.
         */

        function renderFileLevels() {

            fileLevelContainer.replaceChildren();

            submitUpload.disabled = false;

            const jabatanTujuan = bankJabatans.find(
                jabatan =>
                    String(jabatan.id) === jabatanSelect.value
            );

            /*
             * Jika jabatan belum dipilih.
             */

            if (!jabatanTujuan) {

                fileLevelHelp.textContent =
                    'Pilih jabatan tujuan untuk menampilkan file yang harus diunggah.';

                submitUpload.disabled = true;

                return;

            }

            const isStruktural =
                jabatanTujuan.tipe === 'struktural';

            /*
             * Informasi file yang diperlukan.
             */

            fileLevelHelp.textContent = isStruktural

                ? 'Unggah satu file Excel khusus jabatan struktural ini. Maksimal 5 MB.'

                : `Unggah satu file Excel untuk setiap level 1 sampai ${jabatanTujuan.level}. Maksimal 5 MB per file.`;

            /*
             * Membentuk input sesuai level jabatan.
             */

            for (
                let level = 1;
                level <= jabatanTujuan.level;
                level++
            ) {

                const jabatanLevelMatches = bankJabatans.filter(

                    jabatan =>
                        jabatan.nama_dasar === jabatanTujuan.nama_dasar &&
                        jabatan.level === level

                );

                /*
                 * Validasi ketersediaan jabatan.
                 */

                if (jabatanLevelMatches.length !== 1) {

                    const error = document.createElement('p');

                    error.className =
                        'rounded-lg border border-red-200 ' +
                        'bg-red-50 p-3 text-sm ' +
                        'leading-relaxed text-red-700';

                    error.textContent =
                        `Data jabatan Level ${level} tidak ditemukan atau tidak unik. Periksa data jabatan.`;

                    fileLevelContainer.append(error);

                    submitUpload.disabled = true;

                    continue;

                }

                const jabatanLevel =
                    jabatanLevelMatches[0];

                /*
                 * Card upload file.
                 */

                const wrapper = document.createElement('div');

                wrapper.className =
                    'min-w-0 rounded-lg border ' +
                    'border-[#e0e5df] bg-[#fafbf9] p-4';

                /*
                 * Label file Excel.
                 */

                const label = document.createElement('label');

                label.htmlFor = `file_excel_${level}`;

                label.className =
                    'mb-3 block text-sm font-semibold ' +
                    'leading-relaxed text-[#304c3f] ' +
                    '[overflow-wrap:anywhere]';

                label.textContent = isStruktural

                    ? `File Excel Jabatan — ${jabatanLevel.nama}`

                    : `File Excel Level ${level} — ${jabatanLevel.nama} (maks. ${level === 1 ? 150 : 50} soal)`;

                /*
                 * Input file.
                 */

                const input = document.createElement('input');

                input.id = `file_excel_${level}`;

                input.name = `file_excel[${level}]`;

                input.type = 'file';

                input.accept = '.xlsx,.xls';

                input.required = true;

                input.className =
                    'box-border block w-full min-w-0 ' +
                    'cursor-pointer rounded-lg border ' +
                    'border-[#dce3dc] bg-white p-2 ' +
                    'text-sm text-gray-700 outline-none ' +

                    'file:mr-3 file:cursor-pointer ' +
                    'file:rounded-md file:border-0 ' +

                    'file:bg-[#4c7b58] file:px-4 file:py-2 ' +
                    'file:text-xs file:font-semibold ' +
                    'file:text-white ' +

                    'hover:file:bg-[#2c4a3e] ' +
                    'focus:border-[#4c7b58] ' +
                    'focus:ring-2 focus:ring-[#4c7b58]/15';

                /*
                 * Keterangan format file.
                 */

                const fileInfo = document.createElement('p');

                fileInfo.className =
                    'mt-2 text-xs leading-relaxed text-gray-500';

                fileInfo.textContent =
                    'Format .xls atau .xlsx, maksimal 5 MB.';

                /*
                 * Masukkan elemen ke dalam form.
                 */

                wrapper.append(
                    label,
                    input,
                    fileInfo
                );

                fileLevelContainer.append(wrapper);

            }

        }

        /*
         * Event perubahan jabatan.
         */

        jabatanSelect.addEventListener(
            'change',
            renderFileLevels
        );

        /*
         * Inisialisasi halaman.
         */

        renderFileLevels();

    })();
</script>

@endif

@endsection