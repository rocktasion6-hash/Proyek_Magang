
@extends('layouts.hrd')

@section('title', 'Detail Departemen')
@section('page_title', 'Detail Departemen')

@section('content')

<div id="ddDepartemenPage" class="w-full max-w-none">

    {{-- ======================================
         INFORMASI DEPARTEMEN
    ====================================== --}}
    <div class="mb-5 w-full rounded-xl border border-[#D8E0DA] bg-white p-5 sm:p-7 lg:px-9 lg:py-7">

        {{-- HEADER --}}
        <div class="mb-5 flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 pb-4">

            <div>
                <h1 class="mb-1 text-2xl font-bold leading-tight text-[#214B38]">
                    Detail Departemen
                </h1>

                <p class="text-sm leading-relaxed text-gray-600">
                    Informasi lengkap departemen dan jumlah karyawan aktif di dalamnya.
                </p>
            </div>

            {{-- TOMBOL AKSI --}}
            <div class="flex flex-wrap items-center gap-2.5">

                {{-- KEMBALI - AKSEN HIJAU --}}
                <a
                    href="{{ route('hrd.departemen.index') }}"
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-[#438452] bg-[#F5F6EF] px-[18px] py-2.5 text-sm font-semibold leading-tight text-[#214B38] no-underline transition-colors duration-200 hover:border-[#438452] hover:bg-[#438452] hover:text-white"
                >
                    Kembali
                </a>

                {{-- EDIT - KUNING --}}
                <a
                    href="{{ route('hrd.departemen.edit', $departemen) }}"
                    class="inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-[#E8C94E] bg-[#E8C94E] px-[18px] py-2.5 text-sm font-bold leading-tight text-[#214B38] no-underline transition-colors duration-200 hover:border-[#D4B83B] hover:bg-[#D4B83B] hover:text-[#214B38]"
                >
                    Edit
                </a>

            </div>

        </div>

        {{-- ======================================
             DATA INFORMASI DEPARTEMEN
        ====================================== --}}
        <div class="grid grid-cols-1 border-t border-[#EDF0EE] md:grid-cols-[220px_minmax(0,1fr)]">

            {{-- NAMA DEPARTEMEN --}}
            <div class="pt-3 text-sm font-bold text-gray-600 md:border-b md:border-[#EDF0EE] md:py-[13px] md:pr-4">
                Nama Departemen
            </div>

            <div class="break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold text-gray-900 md:py-[13px]">
                {{ $departemen->nama_departemen }}
            </div>

            {{-- JUMLAH KARYAWAN --}}
            <div class="pt-3 text-sm font-bold text-gray-600 md:border-b md:border-[#EDF0EE] md:py-[13px] md:pr-4">
                Jumlah Karyawan
            </div>

            <div class="border-b border-[#EDF0EE] pb-3 md:py-[13px]">

                {{-- BADGE - HIJAU --}}
                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-[#438452] bg-[#438452] px-3 py-1 text-[13px] font-bold text-white">
                    {{ $departemen->karyawans->count() }} orang
                </span>

            </div>

            {{-- DESKRIPSI --}}
            <div class="pt-3 text-sm font-bold text-gray-600 md:border-b md:border-[#EDF0EE] md:py-[13px] md:pr-4">
                Deskripsi
            </div>

            <div class="break-words border-b border-[#EDF0EE] pb-3 text-[14.5px] font-semibold leading-relaxed text-gray-900 md:py-[13px]">
                {{ $departemen->deskripsi ?: '-' }}
            </div>

        </div>

    </div>

    {{-- ======================================
         KARYAWAN DALAM DEPARTEMEN
    ====================================== --}}
    <div class="mb-5 w-full rounded-xl border border-[#D8E0DA] bg-white p-5 sm:p-7 lg:px-9 lg:py-7">

        {{-- HEADER DAFTAR KARYAWAN --}}
        <div class="mb-5 border-b border-gray-200 pb-4">

            <h2 class="mb-1 text-lg font-bold leading-snug text-[#214B38]">
                Karyawan dalam Departemen
            </h2>

            <p class="text-sm leading-relaxed text-gray-600">
                Daftar karyawan yang terdaftar pada departemen ini.
            </p>

        </div>

        {{-- TABEL KARYAWAN --}}
        <div class="w-full overflow-x-auto rounded-lg border border-[#E2E8E4]">

            <table class="w-full min-w-[640px] border-collapse text-left">

                <thead>
                    <tr class="border-b border-[#D8E0DA] bg-[#F5F6EF]">

                        <th class="w-16 whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                            No
                        </th>

                        <th class="w-[160px] whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                            NIK
                        </th>

                        <th class="whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                            Nama
                        </th>

                        <th class="whitespace-nowrap px-4 py-[13px] text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                            Jabatan
                        </th>

                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200">

                    @forelse($departemen->karyawans as $karyawan)

                        <tr class="transition-colors duration-150 hover:bg-[#F5F6EF]">

                            {{-- NOMOR --}}
                            <td class="px-4 py-[13px] text-[14.5px] text-gray-800">
                                {{ $loop->iteration }}
                            </td>

                            {{-- NIK --}}
                            <td class="px-4 py-[13px] text-[14.5px] text-gray-800">
                                {{ $karyawan->nik }}
                            </td>

                            {{-- NAMA --}}
                            <td class="px-4 py-[13px] text-[14.5px] font-bold text-gray-800">
                                {{ $karyawan->nama }}
                            </td>

                            {{-- JABATAN --}}
                            <td class="px-4 py-[13px] text-[14.5px] text-gray-800">
                                {{ $karyawan->jabatan->nama_jabatan }}
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td
                                colspan="4"
                                class="px-4 py-7 text-center text-[14.5px] text-gray-500"
                            >
                                Belum ada karyawan di departemen ini.
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

@endsection
