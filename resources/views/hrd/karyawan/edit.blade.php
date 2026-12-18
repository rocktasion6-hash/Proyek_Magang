@extends('layouts.hrd')

@section('title', 'Edit Karyawan')
@section('page_title', 'Edit Karyawan')
@section('page_description', 'Perbarui data karyawan dan rencana assessment.')

@section('content')

@php
    $sectionClass = 'w-full min-w-0 rounded-xl
        border border-[#e0e5df] bg-white p-5 sm:p-6';

    $titleClass = 'relative flex min-h-[46px] items-center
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

    $lockedClass = 'block h-11 w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-[#f2f4f3] px-3.5 text-sm text-[#304c3f]';

    $errorClass = 'mt-1.5 text-xs font-medium text-red-600';

    $helpClass = 'mt-1.5 text-xs leading-relaxed text-gray-500';

    $buttonClass = 'inline-flex h-11 shrink-0 items-center
        justify-center rounded-lg border px-5
        text-sm font-semibold transition-colors';

    $gridClass = 'grid grid-cols-1 gap-5 md:grid-cols-2';

    $buatRencana = (bool) old('buat_rencana', false);

    $jabatanSaatIni = $karyawan->jabatan;
@endphp

<div class="w-full min-w-0 space-y-5">

    {{-- PESAN VALIDASI --}}

    @if ($errors->any())
        <div
            role="alert"
            class="rounded-lg border border-red-200
                   border-l-4 border-l-red-600
                   bg-red-50 px-4 py-3"
        >
            <p class="text-sm font-semibold text-red-700">
                Periksa kembali data berikut
            </p>

            <ul class="mt-2 list-disc space-y-1 pl-5 text-sm text-red-700">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        method="POST"
        action="{{ route('hrd.karyawan.update', $karyawan) }}"
        class="space-y-5"
        id="formEditKaryawan"
    >
        @csrf
        @method('PUT')

        {{-- INFORMASI KARYAWAN --}}

        <section class="{{ $sectionClass }}">

            <h2 class="{{ $titleClass }}">
                <span class="{{ $lineClass }}" aria-hidden="true"></span>
                Informasi Karyawan
            </h2>

            <div class="{{ $gridClass }} mt-5">

                <div>
                    <label for="nik" class="{{ $labelClass }}">
                        ID Card <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="nik"
                        name="nik"
                        value="{{ old('nik', $karyawan->nik) }}"
                        maxlength="50"
                        class="{{ $inputClass }}"
                        required
                    >

                    @error('nik')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nama" class="{{ $labelClass }}">
                        Nama Karyawan <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama', $karyawan->nama) }}"
                        maxlength="255"
                        class="{{ $inputClass }}"
                        required
                    >

                    @error('nama')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="pt" class="{{ $labelClass }}">
                        PT <span class="font-normal text-gray-400">(Opsional)</span>
                    </label>

                    <input
                        type="text"
                        id="pt"
                        name="pt"
                        value="{{ old('pt', $karyawan->pt) }}"
                        maxlength="255"
                        placeholder="Masukkan nama PT"
                        class="{{ $inputClass }}"
                    >

                    @error('pt')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="status" class="{{ $labelClass }}">
                        Status Karyawan <span class="text-red-600">*</span>
                    </label>

                    <select
                        id="status"
                        name="status"
                        class="{{ $inputClass }} cursor-pointer"
                        required
                    >
                        <option
                            value="aktif"
                            @selected(old('status', $karyawan->status) === 'aktif')
                        >
                            Aktif
                        </option>

                        <option
                            value="nonaktif"
                            @selected(old('status', $karyawan->status) === 'nonaktif')
                        >
                            Nonaktif
                        </option>
                    </select>

                    @error('status')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

            </div>

        </section>

        {{-- AKUN LOGIN --}}

        <section class="{{ $sectionClass }}">

            <h2 class="{{ $titleClass }}">
                <span class="{{ $lineClass }}" aria-hidden="true"></span>
                Akun Login
            </h2>

            <div class="{{ $gridClass }} mt-5">

                <div>
                    <label for="usernamePreview" class="{{ $labelClass }}">
                        Username
                    </label>

                    <input
                        type="text"
                        id="usernamePreview"
                        value="{{ old('nik', $karyawan->nik) }}"
                        class="{{ $lockedClass }}"
                        readonly
                    >

                    <p class="{{ $helpClass }}">
                        Username mengikuti ID Card.
                    </p>
                </div>

                <div>
                    <label class="{{ $labelClass }}">
                        Password
                    </label>

                    <div class="{{ $lockedClass }} flex items-center">
                        Tetap menggunakan password akun saat ini
                    </div>

                    <p class="{{ $helpClass }}">
                        Penyimpanan data tidak mengubah password.
                    </p>
                </div>

            </div>

        </section>

        {{-- DEPARTEMEN DAN JABATAN --}}

        <section class="{{ $sectionClass }}">

            <h2 class="{{ $titleClass }}">
                <span class="{{ $lineClass }}" aria-hidden="true"></span>
                Departemen dan Jabatan
            </h2>

            <div class="{{ $gridClass }} mt-5">

                <div>
                    <label for="departemen" class="{{ $labelClass }}">
                        Departemen <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="text"
                        id="departemen"
                        name="departemen"
                        value="{{ old('departemen', $karyawan->departemen?->nama_departemen) }}"
                        maxlength="255"
                        autocomplete="off"
                        placeholder="Contoh: Bijih Nikel"
                        class="{{ $inputClass }}"
                        required
                    >

                    <p class="{{ $helpClass }}">
                        Ketik nama departemen. Departemen yang sudah ada akan digunakan kembali.
                    </p>

                    @error('departemen')
                        <p class="{{ $errorClass }}">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="jabatanSaatIni" class="{{ $labelClass }}">
                        Jabatan Saat Ini
                    </label>

                    <input
                        type="text"
                        id="jabatanSaatIni"
                        value="{{ $jabatanSaatIni?->nama_jabatan ?? '-' }}"
                        class="{{ $lockedClass }}"
                        readonly
                    >

                    <p class="{{ $helpClass }}">
                        Jabatan berubah otomatis setelah karyawan lulus assessment.
                    </p>
                </div>

            </div>

        </section>

        {{-- RENCANA ASSESSMENT --}}

        <section class="{{ $sectionClass }}">

            <h2 class="{{ $titleClass }}">
                <span class="{{ $lineClass }}" aria-hidden="true"></span>
                Rencana Assessment
            </h2>

            <label
                class="mt-5 flex cursor-pointer items-center gap-3
                       rounded-lg border border-[#dce3dc]
                       bg-[#f4f6f3] px-4 py-3"
            >
                <input
                    type="checkbox"
                    id="buatRencana"
                    name="buat_rencana"
                    value="1"
                    class="h-4 w-4 accent-[#4c7b58]"
                    @checked($buatRencana)
                >

                <span class="text-sm font-semibold text-[#2c4a3e]">
                    Buat Rencana Assessment
                </span>
            </label>

            <fieldset
                id="rencanaFields"
                class="mt-5"
                @disabled(!$buatRencana)
                @if (!$buatRencana) hidden @endif
            >

                <div class="{{ $gridClass }}">

                    <div>
                        <label for="jenis_assessment" class="{{ $labelClass }}">
                            Jenis Assessment <span class="text-red-600">*</span>
                        </label>

                        <select
                            id="jenis_assessment"
                            name="jenis_assessment"
                            class="{{ $inputClass }} cursor-pointer"
                            required
                        >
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
                                    @selected(old('jenis_assessment') === $value)
                                >
                                    {{ $label }}
                                </option>

                            @endforeach
                        </select>

                        @error('jenis_assessment')
                            <p class="{{ $errorClass }}">{{ $message }}</p>
                        @enderror
                    </div>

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
                            autocomplete="off"
                            placeholder="Contoh: Operator Loader"
                            class="{{ $inputClass }}"
                            required
                        >

                        <p class="{{ $helpClass }}">
                            Ketik jabatan tujuan. Untuk Level 1 cukup nama jabatan.
                            Level berikutnya gunakan Lev 2, Lev 3, dan seterusnya.
                        </p>

                        @error('jabatan_tujuan')
                            <p class="{{ $errorClass }}">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div
                    class="mt-5 rounded-lg border border-[#dce3dc]
                           bg-[#f4f6f3] px-4 py-3"
                >
                    <p class="text-sm leading-relaxed text-[#304c3f]">
                        Jabatan tujuan yang belum tersedia akan ditambahkan.
                        Rencana assessment mengikuti departemen dan jabatan saat ini.
                        Penugasan berlangsung otomatis jika assessment yang sesuai tersedia.
                    </p>
                </div>

            </fieldset>

            <p class="{{ $helpClass }} mt-3">
                Rencana dan hasil assessment yang sudah tercatat tetap disimpan.
            </p>

        </section>

        {{-- TOMBOL AKSI --}}

        <div class="flex flex-wrap justify-end gap-3">

            <a
                href="{{ route('hrd.karyawan.show', $karyawan) }}"
                class="{{ $buttonClass }}
                       border-red-300 bg-white text-red-600
                       hover:border-red-600 hover:bg-red-50"
            >
                Batal
            </a>

            <button
                type="submit"
                class="{{ $buttonClass }}
                       cursor-pointer border-[#4c7b58]
                       bg-[#4c7b58] text-white
                       hover:border-[#2c4a3e] hover:bg-[#2c4a3e]"
            >
                Simpan Perubahan
            </button>

        </div>

    </form>

</div>

<script>
(() => {
    const nik = document.getElementById('nik');
    const username = document.getElementById('usernamePreview');
    const checkbox = document.getElementById('buatRencana');
    const fields = document.getElementById('rencanaFields');

    if (nik && username) {
        const updateUsername = () => {
            username.value = nik.value.trim();
        };

        nik.addEventListener('input', updateUsername);
        updateUsername();
    }

    if (checkbox && fields) {
        const updateRencana = () => {
            fields.hidden = !checkbox.checked;
            fields.disabled = !checkbox.checked;
        };

        checkbox.addEventListener('change', updateRencana);
        updateRencana();
    }
})();
</script>

@endsection