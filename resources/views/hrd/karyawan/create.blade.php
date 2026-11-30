
@extends('layouts.hrd')

@section('title', 'Tambah Karyawan')
@section('page_title', 'Tambah Karyawan')

@section('content')

<div class="mx-auto w-full max-w-[1220px]">

    <div class="rounded-xl border border-[#DDE5DC] bg-white p-5 sm:p-7">

        {{-- ======================================
             PESAN VALIDASI
        ====================================== --}}
        @if($errors->any())
            <div
                role="alert"
                class="mb-6 rounded-lg border border-red-200 border-l-4 border-l-red-700 bg-red-50 px-4 py-3.5 text-[13.5px] leading-relaxed text-red-800"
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
             FORM TAMBAH KARYAWAN
        ====================================== --}}
        <form
            method="POST"
            action="{{ route('hrd.karyawan.store') }}"
        >
            @csrf

            {{-- ======================================
                 DATA KARYAWAN
            ====================================== --}}
            <div class="mb-[18px] rounded-md border-l-4 border-[#438452] bg-[#F5F6EF] px-3.5 py-2.5 text-sm font-bold text-[#214B38]">
                Data Karyawan
            </div>

            <div class="grid grid-cols-1 gap-x-6 gap-y-[18px] md:grid-cols-2">

                {{-- NIK --}}
                <div>
                    <label
                        for="nik"
                        class="mb-2 block text-[13.5px] font-bold text-[#111827]"
                    >
                        NIK
                    </label>

                    <input
                        type="text"
                        id="nik"
                        name="nik"
                        value="{{ old('nik') }}"
                        required
                        placeholder="Contoh: KRY003"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-[11px] text-sm text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >

                    @error('nik')
                        <span class="mt-1.5 block text-xs font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- NAMA KARYAWAN --}}
                <div>
                    <label
                        for="nama"
                        class="mb-2 block text-[13.5px] font-bold text-[#111827]"
                    >
                        Nama Karyawan
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        required
                        placeholder="Nama lengkap karyawan"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-[11px] text-sm text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >

                    @error('nama')
                        <span class="mt-1.5 block text-xs font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- PT / PERUSAHAAN --}}
                <div class="md:col-span-2">
                    <label
                        for="pt"
                        class="mb-2 block text-[13.5px] font-bold text-[#111827]"
                    >
                        PT/Perusahaan
                    </label>

                    <input
                        type="text"
                        id="pt"
                        name="pt"
                        value="{{ old('pt') }}"
                        maxlength="255"
                        placeholder="Contoh: OSMI atau GCNS"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-[11px] text-sm text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >

                    @error('pt')
                        <span class="mt-1.5 block text-xs font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

            </div>

            {{-- ======================================
                 AKUN LOGIN
            ====================================== --}}
            <div class="mb-[18px] mt-7 rounded-md border-l-4 border-[#438452] bg-[#F5F6EF] px-3.5 py-2.5 text-sm font-bold text-[#214B38]">
                Akun Login
            </div>

            <div class="grid grid-cols-1 gap-x-6 gap-y-[18px] md:grid-cols-2">

                {{-- USERNAME --}}
                <div>
                    <label
                        for="username"
                        class="mb-2 block text-[13.5px] font-bold text-[#111827]"
                    >
                        Username
                    </label>

                    <input
                        type="text"
                        id="username"
                        name="username"
                        value="{{ old('username') }}"
                        required
                        autocomplete="username"
                        placeholder="Contoh: karyawan003"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-[11px] text-sm text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >

                    <small class="mt-1.5 block text-xs text-gray-500">
                        Username digunakan saat login.
                    </small>

                    @error('username')
                        <span class="mt-1.5 block text-xs font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- EMAIL --}}
                <div>
                    <label
                        for="email"
                        class="mb-2 block text-[13.5px] font-bold text-[#111827]"
                    >
                        Email
                    </label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="email"
                        placeholder="Contoh: karyawan@gmail.com"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-[11px] text-sm text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >

                    @error('email')
                        <span class="mt-1.5 block text-xs font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- PASSWORD --}}
                <div>
                    <label
                        for="password"
                        class="mb-2 block text-[13.5px] font-bold text-[#111827]"
                    >
                        Password
                    </label>

                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Minimal 8 karakter"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-[11px] text-sm text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >

                    @error('password')
                        <span class="mt-1.5 block text-xs font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- KONFIRMASI PASSWORD --}}
                <div>
                    <label
                        for="password_confirmation"
                        class="mb-2 block text-[13.5px] font-bold text-[#111827]"
                    >
                        Konfirmasi Password
                    </label>

                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        minlength="8"
                        autocomplete="new-password"
                        placeholder="Ulangi password"
                        class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-[11px] text-sm text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >
                </div>

            </div>

            {{-- ======================================
                 DATA PEKERJAAN
            ====================================== --}}
            <div class="mb-[18px] mt-7 rounded-md border-l-4 border-[#438452] bg-[#F5F6EF] px-3.5 py-2.5 text-sm font-bold text-[#214B38]">
                Data Pekerjaan
            </div>

            <div class="grid grid-cols-1 gap-x-6 gap-y-[18px] md:grid-cols-2">

                {{-- DEPARTEMEN --}}
                <div>
                    <label
                        for="departemen_id"
                        class="mb-2 block text-[13.5px] font-bold text-[#111827]"
                    >
                        Departemen
                    </label>

                    <select
                        id="departemen_id"
                        name="departemen_id"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-[11px] text-sm text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >
                        <option value="">
                            -- Pilih Departemen --
                        </option>

                        @foreach($departemens as $departemen)
                            <option
                                value="{{ $departemen->id }}"
                                {{ old('departemen_id') == $departemen->id ? 'selected' : '' }}
                            >
                                {{ $departemen->nama_departemen }}
                            </option>
                        @endforeach
                    </select>

                    @error('departemen_id')
                        <span class="mt-1.5 block text-xs font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- STATUS --}}
                <div>
                    <label
                        for="status"
                        class="mb-2 block text-[13.5px] font-bold text-[#111827]"
                    >
                        Status
                    </label>

                    <select
                        id="status"
                        name="status"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-[11px] text-sm text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >
                        <option
                            value="aktif"
                            {{ old('status', 'aktif') === 'aktif' ? 'selected' : '' }}
                        >
                            Aktif
                        </option>

                        <option
                            value="nonaktif"
                            {{ old('status') === 'nonaktif' ? 'selected' : '' }}
                        >
                            Nonaktif
                        </option>
                    </select>

                    @error('status')
                        <span class="mt-1.5 block text-xs font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- TANGGAL MASUK --}}
                <div>
                    <label
                        for="tanggal_masuk"
                        class="mb-2 block text-[13.5px] font-bold text-[#111827]"
                    >
                        Tanggal Masuk
                    </label>

                    <input
                        type="date"
                        id="tanggal_masuk"
                        name="tanggal_masuk"
                        value="{{ old('tanggal_masuk', now()->toDateString()) }}"
                        required
                        class="w-full rounded-lg border border-gray-300 bg-white px-3.5 py-[11px] text-sm text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-1 focus:ring-[#438452]/20"
                    >

                    @error('tanggal_masuk')
                        <span class="mt-1.5 block text-xs font-semibold text-red-700">
                            {{ $message }}
                        </span>
                    @enderror
                </div>

                {{-- JABATAN AWAL --}}
                <div>
                    <label
                        for="jabatan_awal"
                        class="mb-2 block text-[13.5px] font-bold text-[#111827]"
                    >
                        Jabatan Awal
                    </label>

                    <input
                        type="text"
                        id="jabatan_awal"
                        value="Crew"
                        disabled
                        class="w-full cursor-not-allowed rounded-lg border border-gray-200 bg-gray-100 px-3.5 py-[11px] text-sm text-gray-500"
                    >

                    <small class="mt-1.5 block text-xs leading-relaxed text-gray-500">
                        Jabatan awal karyawan baru selalu Crew.
                        Perubahan jabatan dilakukan melalui ujian
                        pemindahan jabatan.
                    </small>
                </div>

            </div>

            {{-- ======================================
                 TOMBOL AKSI
            ====================================== --}}
            <div class="mt-7 flex flex-wrap items-center gap-3 border-t border-gray-200 pt-5">

                <button
                    type="submit"
                    class="inline-flex cursor-pointer items-center justify-center rounded-lg border border-[#438452] bg-[#438452] px-5 py-2.5 text-sm font-semibold text-white transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42]"
                >
                    Simpan Karyawan
                </button>

                <a
                    href="{{ route('hrd.karyawan.index') }}"
                    class="inline-flex items-center justify-center rounded-lg border border-gray-300 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 no-underline transition-colors duration-200 hover:bg-[#F5F6EF]"
                >
                    Batal
                </a>

            </div>

        </form>

    </div>

</div>

@endsection
