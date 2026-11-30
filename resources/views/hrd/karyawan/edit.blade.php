
@extends('layouts.hrd')

@section('title', 'Edit Karyawan')
@section('page_title', 'Edit Karyawan')

@section('content')

<div class="w-full max-w-none">

    <div class="rounded-xl border border-[#D8E0DA] bg-white p-5 sm:p-7 lg:px-11 lg:py-8">

        {{-- ======================================
             HEADER
        ====================================== --}}
        <div class="mb-6 flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 pb-[18px]">

            <div>
                <h1 class="mb-1.5 text-2xl font-bold leading-tight text-[#214B38]">
                    Edit Karyawan
                </h1>

                <p class="text-[14.5px] leading-relaxed text-gray-600">
                    Perbarui informasi karyawan.
                </p>
            </div>

            <a
                href="{{ route('hrd.karyawan.show', $karyawan) }}"
                class="inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-[#C6D2C9] bg-[#F5F6EF] px-[18px] py-2.5 text-sm font-semibold text-[#214B38] no-underline transition-colors duration-200 hover:border-[#438452] hover:bg-[#438452] hover:text-white"
            >
                Kembali
            </a>

        </div>

        {{-- ======================================
             PESAN ERROR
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
             FORM EDIT KARYAWAN
        ====================================== --}}
        <form
            method="POST"
            action="{{ route('hrd.karyawan.update', $karyawan) }}"
        >
            @csrf
            @method('PUT')

            {{-- ======================================
                 DATA KARYAWAN
            ====================================== --}}
            <div class="mb-4 mt-1.5 rounded-md border-l-4 border-[#438452] bg-[#F5F6EF] px-4 py-2.5 text-[15.5px] font-bold text-[#214B38]">
                Data Karyawan
            </div>

            <div class="grid grid-cols-1 gap-x-9 gap-y-[22px] md:grid-cols-2">

                {{-- NIK --}}
                <div>
                    <label
                        for="nik"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        NIK
                    </label>

                    <input
                        type="text"
                        id="nik"
                        name="nik"
                        value="{{ old('nik', $karyawan->nik) }}"
                        required
                        class="w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-normal text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >

                    @error('nik')
                        <span class="mt-1.5 block text-[13px] font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- NAMA KARYAWAN --}}
                <div>
                    <label
                        for="nama"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        Nama Karyawan
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $karyawan->nama) }}"
                        required
                        class="w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-normal text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >

                    @error('nama')
                        <span class="mt-1.5 block text-[13px] font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- PT / PERUSAHAAN --}}
                <div class="md:col-span-2">
                    <label
                        for="pt"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        PT/Perusahaan
                    </label>

                    <input
                        type="text"
                        id="pt"
                        name="pt"
                        value="{{ old('pt', $karyawan->pt) }}"
                        maxlength="255"
                        placeholder="Contoh: OSMI atau GCNS"
                        class="w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-normal text-gray-900 outline-none transition-colors placeholder:text-gray-400 focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >

                    @error('pt')
                        <span class="mt-1.5 block text-[13px] font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

            </div>

            {{-- ======================================
                 AKUN LOGIN
            ====================================== --}}
            <div class="mb-4 mt-7 rounded-md border-l-4 border-[#438452] bg-[#F5F6EF] px-4 py-2.5 text-[15.5px] font-bold text-[#214B38]">
                Akun Login
            </div>

            <div class="grid grid-cols-1 gap-x-9 gap-y-[22px] md:grid-cols-2">

                {{-- USERNAME --}}
                <div>
                    <label
                        for="username"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        Username
                    </label>

                    <input
                        type="text"
                        id="username"
                        value="{{ $karyawan->user->username ?? '-' }}"
                        readonly
                        class="w-full cursor-not-allowed rounded-lg border border-[#D8E0DA] bg-[#F5F6EF] px-[15px] py-3 text-[15px] leading-normal text-gray-700 outline-none"
                    >

                    <small class="mt-2 block text-[13px] leading-relaxed text-gray-600">
                        Username tidak diubah dari halaman ini.
                    </small>
                </div>

                {{-- EMAIL --}}
                <div>
                    <label
                        for="email"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        value="{{ $karyawan->user->email ?? '-' }}"
                        readonly
                        class="w-full cursor-not-allowed rounded-lg border border-[#D8E0DA] bg-[#F5F6EF] px-[15px] py-3 text-[15px] leading-normal text-gray-700 outline-none"
                    >

                    <small class="mt-2 block text-[13px] leading-relaxed text-gray-600">
                        Email login juga tidak diubah dari halaman ini.
                    </small>
                </div>

            </div>

            {{-- ======================================
                 DATA PEKERJAAN
            ====================================== --}}
            <div class="mb-4 mt-7 rounded-md border-l-4 border-[#438452] bg-[#F5F6EF] px-4 py-2.5 text-[15.5px] font-bold text-[#214B38]">
                Data Pekerjaan
            </div>

            <div class="grid grid-cols-1 gap-x-9 gap-y-[22px] md:grid-cols-2">

                {{-- DEPARTEMEN --}}
                <div>
                    <label
                        for="departemen_id"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        Departemen
                    </label>

                    <select
                        id="departemen_id"
                        name="departemen_id"
                        required
                        class="w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-normal text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >
                        @foreach($departemens as $departemen)
                            <option
                                value="{{ $departemen->id }}"
                                {{ old('departemen_id', $karyawan->departemen_id) == $departemen->id ? 'selected' : '' }}
                            >
                                {{ $departemen->nama_departemen }}
                            </option>
                        @endforeach
                    </select>

                    @error('departemen_id')
                        <span class="mt-1.5 block text-[13px] font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- STATUS --}}
                <div>
                    <label
                        for="status"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                        required
                        class="w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-normal text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >
                        <option
                            value="aktif"
                            {{ old('status', $karyawan->status) === 'aktif' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="nonaktif"
                            {{ old('status', $karyawan->status) === 'nonaktif' ? 'selected' : '' }}
                        >
                            Nonaktif
                        </option>
                    </select>

                    @error('status')
                        <span class="mt-1.5 block text-[13px] font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- TANGGAL MASUK --}}
                <div>
                    <label
                        for="tanggal_masuk"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        Tanggal Masuk
                    </label>

                    <input
                        type="date"
                        id="tanggal_masuk"
                        name="tanggal_masuk"
                        value="{{ old('tanggal_masuk', $karyawan->tanggal_masuk) }}"
                        required
                        class="w-full rounded-lg border border-[#CBD5E1] bg-white px-[15px] py-3 text-[15px] leading-normal text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >

                    @error('tanggal_masuk')
                        <span class="mt-1.5 block text-[13px] font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- JABATAN SAAT INI --}}
                <div>
                    <label
                        for="jabatan_saat_ini"
                        class="mb-2 block text-[14.5px] font-bold text-gray-900"
                    >
                        Jabatan Saat Ini
                    </label>

                    <select
                        id="jabatan_saat_ini"
                        disabled
                        class="w-full cursor-not-allowed rounded-lg border border-[#D8E0DA] bg-[#F5F6EF] px-[15px] py-3 text-[15px] leading-normal text-gray-700 outline-none"
                    >
                        @foreach($jabatans as $jabatan)
                            @if($jabatan->id === $karyawan->jabatan_id)
                                <option selected>
                                    {{ $jabatan->nama_jabatan }} — Level {{ $jabatan->level_jabatan }}
                                </option>
                            @endif
                        @endforeach
                    </select>

                    <small class="mt-2 block text-[13px] leading-relaxed text-gray-600">
                        Jabatan tidak dapat diubah melalui Edit Karyawan.
                        Gunakan modul Kenaikan Jabatan atau Pemindahan Jabatan.
                    </small>
                </div>

            </div>

            {{-- ======================================
                 TOMBOL AKSI
            ====================================== --}}
            <div class="mt-8 flex flex-wrap items-center gap-3 border-t border-gray-200 pt-[22px]">

                <button
                    type="submit"
                    class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-[#438452] bg-[#438452] px-[26px] py-3 text-[15px] font-bold text-white transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42]"
                >
                    Simpan Perubahan
                </button>

                <a
                    href="{{ route('hrd.karyawan.show', $karyawan) }}"
                    class="inline-flex items-center justify-center rounded-lg border border-[#CBD5E1] bg-white px-[22px] py-[11px] text-[15px] font-semibold text-gray-800 no-underline transition-colors duration-200 hover:border-[#438452] hover:bg-[#F5F6EF]"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
