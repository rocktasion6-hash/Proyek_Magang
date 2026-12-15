
@extends('layouts.hrd')

@section('title', 'Import Excel Karyawan')
@section('page_title', 'Import Excel Karyawan')
@section('page_description', 'Registrasi akun dan rencana ujian langsung tanpa preview.')

@section('content')

<div class="w-full min-w-0 space-y-5">

    {{-- ========================================
         NOTIFIKASI DAN VALIDASI
    ======================================== --}}

    @include('hrd.karyawan.exam-errors')

    {{-- ========================================
         FORMAT EXCEL MANDARIN
    ======================================== --}}

    <section class="rounded-xl border border-[#e0e5df] bg-white p-5">

        {{-- JUDUL BAGIAN --}}
        <div class="relative mb-4 flex flex-wrap items-center justify-between gap-3 rounded-lg bg-[#f4f6f3] py-3 pl-5 pr-4">

            {{-- GARIS AKSEN HIJAU --}}
            <span class="absolute bottom-2 left-0 top-2 w-[5px] rounded-full bg-[#4c7b58]"></span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Format Excel Mandarin
            </h2>
        </div>

        {{-- ========================================
             TABEL FORMAT EXCEL
        ======================================== --}}

        <div class="overflow-x-auto rounded-lg border border-[#e0e5df]">

            <table class="w-full min-w-[600px] border-collapse text-left text-sm">

                <thead class="bg-[#f4f6f3] text-[#304c3f]">

                    <tr>

                        <th class="px-4 py-3 font-semibold">
                            Kolom
                        </th>

                        <th class="px-4 py-3 font-semibold">
                            Mandarin
                        </th>

                        <th class="px-4 py-3 font-semibold">
                            Data
                        </th>

                        <th class="px-4 py-3 font-semibold">
                            Ketentuan
                        </th>

                    </tr>

                </thead>

                <tbody class="divide-y divide-[#e0e5df] bg-white">

                    @foreach ([
                        ['A', '公司', 'PT', 'Opsional'],
                        ['B', '部门', 'Departemen', 'Wajib'],
                        ['C', '姓名', 'Nama', 'Wajib'],
                        ['D', '用户名', 'ID Card', 'Wajib'],
                        ['E', '原岗位', 'Jabatan Awal', 'Wajib'],
                        ['F', '目标岗位', 'Jabatan Tujuan', 'Wajib'],
                        ['G', '考试类型', 'Jenis Ujian', 'Wajib']
                    ] as $row)

                        <tr class="transition-colors duration-150 hover:bg-[#f8faf8]">

                            @foreach ($row as $value)

                                <td class="px-4 py-3 text-gray-700">
                                    {{ $value }}
                                </td>

                            @endforeach

                        </tr>

                    @endforeach

                </tbody>

            </table>

        </div>

        {{-- ========================================
             KETENTUAN IMPORT KARYAWAN
        ======================================== --}}

        <div class="mt-4 space-y-2 rounded-lg bg-[#edf1ed] p-4 text-sm leading-relaxed text-[#304c3f]">

            <p>

                <span class="font-bold">
                    Pemindahan Jabatan:
                </span>

                Crew ke Level 1; antarjabatan operasional berbeda
                dengan level sama atau turun langsung ke Level 1.

            </p>

            <p>

                <span class="font-bold">
                    Peningkatan Skill:
                </span>

                Jabatan sama, naik satu level hingga Level 5.

            </p>

            <p>

                <span class="font-bold">
                    Kenaikan Jabatan:
                </span>

                Mengikuti urutan jabatan struktural.

            </p>

            <p>
                Gunakan nama departemen dan jabatan sesuai master,
                serta format teks untuk ID Card.
                Username = ID Card, password awal 000000
                (wajib diganti saat login pertama).
                Akun lama tidak direset.
            </p>

        </div>

    </section>

    {{-- ========================================
         UPLOAD FILE EXCEL
    ======================================== --}}

    <section class="rounded-xl border border-[#e0e5df] bg-white p-5">

        {{-- JUDUL BAGIAN --}}
        <div class="relative rounded-lg bg-[#f4f6f3] py-3 pl-5 pr-4">

            <span class="absolute bottom-2 left-0 top-2 w-[5px] rounded-full bg-[#4c7b58]"></span>

            <h2 class="text-base font-bold text-[#304c3f]">

                Upload File Excel

            </h2>

        </div>

        {{-- ========================================
             FORM IMPORT
        ======================================== --}}

        <form
            action="{{ route('hrd.karyawan.import.read') }}"
            method="POST"
            enctype="multipart/form-data"
            class="mt-4 space-y-4"
        >

            @csrf

            {{-- ========================================
                 INPUT FILE EXCEL
            ======================================== --}}

            <div class="rounded-lg border-2 border-dashed border-[#dce3dc] p-5">

                <label
                    for="file"
                    class="block text-sm font-semibold text-[#304c3f]"
                >

                    Pilih File Excel

                    <span class="text-red-600">*</span>

                </label>

                <input
                    type="file"
                    id="file"
                    name="file"
                    accept=".xls,.xlsx"
                    required
                    class="mt-3 block w-full cursor-pointer overflow-hidden rounded-lg border border-[#dce3dc] bg-white text-sm text-gray-700 outline-none transition-colors duration-200 file:mr-4 file:cursor-pointer file:border-0 file:border-r file:border-[#dce3dc] file:bg-[#edf1ed] file:px-5 file:py-3 file:font-semibold file:text-[#304c3f] hover:file:bg-[#e0e8e0] focus:border-[#4c7b58]"
                >

                <p class="mt-2 text-xs text-gray-500">

                    Maksimal 10 MB dan 500 karyawan.

                </p>

            </div>

            {{-- KETERANGAN PROSES IMPORT --}}

            <p class="text-sm leading-relaxed text-gray-600">

                Data valid langsung disimpan. Jika satu baris tidak
                valid, transaksi database dibatalkan dan pesan
                kesalahan ditampilkan.

            </p>

            {{-- ========================================
                 TOMBOL AKSI
            ======================================== --}}

            <div class="flex flex-wrap items-center justify-end gap-3 border-t border-[#e0e5df] pt-4">

                {{-- TOMBOL BATAL --}}
                <a
                    href="{{ route('hrd.karyawan.index') }}"
                    class="inline-flex min-h-[42px] min-w-[110px] items-center justify-center rounded-lg border border-red-600 bg-white px-5 py-2.5 text-sm font-semibold text-red-600 transition-colors duration-200 hover:bg-red-50"
                >

                    Batal

                </a>

                {{-- TOMBOL IMPORT --}}
                <button
                    type="submit"
                    class="inline-flex min-h-[42px] cursor-pointer items-center justify-center rounded-lg border border-[#3b6649] bg-[#3b6649] px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:border-[#2c4a3e] hover:bg-[#2c4a3e]"
                >

                    Import Karyawan

                </button>

            </div>

        </form>

    </section>

</div>

@endsection
