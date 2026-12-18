@extends('layouts.hrd')

@section('title', 'Tambah Karyawan')
@section('page_title', 'Tambah Karyawan')
@section('page_description', 'Tambah karyawan dan rencana assessment.')

@section('content')

@php
$sectionClass = 'relative flex min-h-[46px] items-center
rounded-lg bg-[#edf1ed] py-3 pl-5 pr-4
text-base font-bold text-[#2c4a3e]';

$lineClass = 'absolute bottom-2 left-0 top-2
w-[5px] rounded-full bg-[#4c7b58]';

$labelClass = 'mb-2 block text-sm font-semibold text-gray-700';

$inputClass = 'box-border block h-11 w-full min-w-0
rounded-lg border border-[#dce3dc] bg-white
px-3.5 text-sm text-gray-800 outline-none
placeholder:text-gray-400 transition-colors
focus:border-[#4c7b58] focus:ring-2 focus:ring-[#4c7b58]/15';

$errorClass = 'mt-1.5 block text-xs font-medium text-red-600';

$buttonClass = 'inline-flex h-11 shrink-0 items-center
justify-center rounded-lg border px-5 text-sm
font-semibold transition-colors';
@endphp

<div class="w-full min-w-0 space-y-5">

    @include('hrd.karyawan.exam-errors')

    <form
        method="POST"
        action="{{ route('hrd.karyawan.store') }}"
        class="w-full min-w-0 space-y-6 rounded-xl
               border border-[#e0e5df] bg-white p-5 sm:p-6">
        @csrf

        {{-- INFORMASI KARYAWAN --}}

        <section>
            <h2 class="{{ $sectionClass }}">
                <span class="{{ $lineClass }}" aria-hidden="true"></span>
                Informasi Karyawan
            </h2>

            <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- ID CARD --}}

                <div>
                    <label for="nik" class="{{ $labelClass }}">
                        ID Card <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="nik"
                        name="nik"
                        value="{{ old('nik') }}"
                        maxlength="50"
                        placeholder="Masukkan ID Card"
                        class="{{ $inputClass }}"
                        required>

                    @error('nik')
                    <span class="{{ $errorClass }}">{{ $message }}</span>
                    @enderror
                </div>

                {{-- NAMA --}}

                <div>
                    <label for="nama" class="{{ $labelClass }}">
                        Nama Karyawan <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        maxlength="255"
                        placeholder="Masukkan nama lengkap"
                        class="{{ $inputClass }}"
                        required>

                    @error('nama')
                    <span class="{{ $errorClass }}">{{ $message }}</span>
                    @enderror
                </div>

                {{-- PT --}}

                <div>
                    <label for="pt" class="{{ $labelClass }}">
                        PT
                        <span class="font-normal text-gray-400">(Opsional)</span>
                    </label>

                    <input
                        type="text"
                        id="pt"
                        name="pt"
                        value="{{ old('pt') }}"
                        maxlength="255"
                        placeholder="Masukkan nama PT"
                        class="{{ $inputClass }}">

                    @error('pt')
                    <span class="{{ $errorClass }}">{{ $message }}</span>
                    @enderror
                </div>

            </div>
        </section>

        {{-- AKUN LOGIN --}}

        <section>
            <h2 class="{{ $sectionClass }}">
                <span class="{{ $lineClass }}" aria-hidden="true"></span>
                Akun Login Otomatis
            </h2>

            <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

                <div>
                    <label for="usernamePreview" class="{{ $labelClass }}">
                        Username
                    </label>

                    <input
                        id="usernamePreview"
                        type="text"
                        value="{{ old('nik') }}"
                        placeholder="Mengikuti ID Card"
                        class="{{ $inputClass }} !bg-[#f2f4f3]"
                        readonly>
                </div>

                <div>
                    <label for="passwordPreview" class="{{ $labelClass }}">
                        Password
                    </label>

                    <input
                        id="passwordPreview"
                        type="text"
                        value="000000"
                        class="{{ $inputClass }} !bg-[#f2f4f3]"
                        readonly>
                </div>

            </div>
        </section>

        {{-- DEPARTEMEN DAN JABATAN --}}

        <section>
            <h2 class="{{ $sectionClass }}">
                <span class="{{ $lineClass }}" aria-hidden="true"></span>
                Departemen dan Rencana Assessment
            </h2>

            <div class="mt-5 grid grid-cols-1 gap-5 md:grid-cols-2">

                {{-- DEPARTEMEN --}}

                <div>
                    <label for="departemen" class="{{ $labelClass }}">
                        Departemen <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="departemen"
                        name="departemen"
                        value="{{ old('departemen') }}"
                        maxlength="255"
                        placeholder="Contoh: Bijih Nikel"
                        autocomplete="off"
                        class="{{ $inputClass }}"
                        required>

                    <p class="mt-1.5 text-xs text-gray-500">
                        Ketik nama departemen.
                    </p>

                    @error('departemen')
                    <span class="{{ $errorClass }}">{{ $message }}</span>
                    @enderror

                    @error('departemen_id')
                    <span class="{{ $errorClass }}">{{ $message }}</span>
                    @enderror
                </div>

                {{-- JABATAN AWAL --}}

                <div>
                    <label for="jabatan_asal" class="{{ $labelClass }}">
                        Jabatan Awal <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="jabatan_asal"
                        name="jabatan_asal"
                        value="{{ old('jabatan_asal') }}"
                        maxlength="255"
                        placeholder="Contoh: Crew"
                        autocomplete="off"
                        class="{{ $inputClass }}"
                        required>

                    <p class="mt-1.5 text-xs text-gray-500">
                        Level 1 tanpa akhiran. Level berikutnya gunakan Lev 2, Lev 3, dan seterusnya.
                    </p>

                    @error('jabatan_asal')
                    <span class="{{ $errorClass }}">{{ $message }}</span>
                    @enderror

                    @error('jabatan_id')
                    <span class="{{ $errorClass }}">{{ $message }}</span>
                    @enderror
                </div>

                {{-- JENIS ASSESSMENT --}}

                <div>
                    <label for="jenis_assessment" class="{{ $labelClass }}">
                        Jenis Assessment <span class="text-red-600">*</span>
                    </label>

                    <select
                        id="jenis_assessment"
                        name="jenis_assessment"
                        class="{{ $inputClass }} cursor-pointer"
                        required>
                        <option value="" disabled @selected(!old('jenis_assessment'))>
                            Pilih jenis assessment
                        </option>

                        @foreach ([
                        'pemindahan_jabatan' => 'Pemindahan Jabatan',
                        'peningkatan_skill' => 'Peningkatan Skill',
                        'kenaikan_jabatan' => 'Kenaikan Jabatan',
                        ] as $value => $label)

                        <option
                            value="{{ $value }}"
                            @selected(old('jenis_assessment')===$value)>
                            {{ $label }}
                        </option>

                        @endforeach
                    </select>

                    @error('jenis_assessment')
                    <span class="{{ $errorClass }}">{{ $message }}</span>
                    @enderror
                </div>

                {{-- JABATAN TUJUAN --}}

                <div>
                    <label for="jabatan_tujuan" class="{{ $labelClass }}">
                        Jabatan Tujuan <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="jabatan_tujuan"
                        name="jabatan_tujuan"
                        value="{{ old('jabatan_tujuan') }}"
                        maxlength="255"
                        placeholder="Contoh: Operator Loader"
                        autocomplete="off"
                        class="{{ $inputClass }}"
                        required>

                    <p class="mt-1.5 text-xs text-gray-500">
                        Masukkan jabatan tujuan sesuai jenis assessment.
                    </p>

                    @error('jabatan_tujuan')
                    <span class="{{ $errorClass }}">{{ $message }}</span>
                    @enderror

                    @error('jabatan_tujuan_id')
                    <span class="{{ $errorClass }}">{{ $message }}</span>
                    @enderror
                </div>

            </div>

            {{-- INFORMASI --}}

            <div class="mt-5 rounded-lg border border-[#dce3dc]
                        bg-[#f4f6f3] px-4 py-3.5">

                <p class="text-sm leading-relaxed text-[#304c3f]">
                    Departemen dan jabatan akan ditambahkan jika belum tersedia.
                    Data yang sudah terdaftar akan digunakan kembali.
                    Rencana assessment mengikuti departemen dan jabatan tujuan.
                </p>

            </div>
        </section>

        {{-- TOMBOL AKSI --}}

        <div class="flex flex-wrap justify-end gap-3
                    border-t border-[#e0e5df] pt-5">

            <a
                href="{{ route('hrd.karyawan.index') }}"
                class="{{ $buttonClass }} min-w-[100px]
                       border-red-300 bg-white text-red-600
                       hover:border-red-600 hover:bg-red-50">
                Batal
            </a>

            <button
                type="submit"
                class="{{ $buttonClass }} min-w-[160px] cursor-pointer
                       border-[#4c7b58] bg-[#4c7b58] text-white
                       hover:border-[#2c4a3e] hover:bg-[#2c4a3e]">
                Simpan Karyawan
            </button>

        </div>

    </form>

</div>

<script>
    (() => {
        const nik = document.getElementById('nik');
        const username = document.getElementById('usernamePreview');

        if (!nik || !username) {
            return;
        }

        function updateUsername() {
            username.value = nik.value.trim();
        }

        nik.addEventListener('input', updateUsername);

        updateUsername();
    })();
</script>

@endsection