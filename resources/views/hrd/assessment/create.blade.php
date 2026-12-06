
@extends('layouts.hrd')

@section('title', 'Tambah Assessment')
@section('page_title', 'Tambah Assessment')

@section('content')

<main class="mx-auto w-full max-w-7xl px-4 py-7 pb-12 sm:px-6">

    {{-- HEADER HALAMAN --}}
    <div class="mb-6 flex flex-col gap-4 border-b border-[#dfe5df] pb-5 sm:flex-row sm:items-start sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-[#304c3f]">
                Buat Assessment
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Buat dan atur assessment baru untuk karyawan sesuai departemen dan jabatan tujuan.
            </p>
        </div>

        <a
            href="{{ route('hrd.assessment.index') }}"
            class="inline-flex h-12 shrink-0 items-center justify-center self-start rounded-lg border border-[#bfcbbf] bg-[#f4f6f3] px-7 text-sm font-semibold text-[#304c3f] transition-colors hover:border-[#4c7b58] hover:bg-[#4c7b58] hover:text-white"
        >
            Kembali
        </a>
    </div>

    {{-- PESAN VALIDASI --}}
    @if ($errors->any())
        <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-red-700">
            <p class="mb-2 text-sm font-semibold">
                Periksa kembali data assessment.
            </p>

            <ul class="list-disc space-y-1 pl-5 text-sm">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form
        id="form-create-assessment"
        method="POST"
        action="{{ route('hrd.assessment.store') }}"
        class="space-y-5"
    >
        @csrf

        {{-- ========================================== --}}
        {{-- INFORMASI ASSESSMENT --}}
        {{-- ========================================== --}}

        <section class="rounded-xl border border-[#dfe5df] bg-white p-5 sm:p-6">

            <div class="mb-5 overflow-hidden rounded-lg bg-[#f4f6f3]">
                <div class="rounded-l-md border-l-[5px] border-[#4c7b58] px-5 py-3">
                    <h2 class="text-base font-bold text-[#304c3f]">
                        Informasi Assessment
                    </h2>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-x-5 gap-y-5 md:grid-cols-3">

                {{-- NAMA ASSESSMENT --}}
                <div>
                    <label for="nama_assessment"
                           class="mb-2 block text-sm font-semibold text-[#304c3f]">
                        Nama Assessment
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        id="nama_assessment"
                        type="text"
                        name="nama_assessment"
                        value="{{ old('nama_assessment') }}"
                        required
                        placeholder="Contoh: Ujian Kenaikan Operator Senior"
                        class="h-11 w-full rounded-lg border border-[#dfe5df] bg-white px-4 text-sm text-gray-800 outline-none placeholder:text-gray-400 focus:border-[#4c7b58] focus:ring-2 focus:ring-[#4c7b58]/10"
                    >
                </div>

                {{-- DEPARTEMEN PESERTA --}}
                <div class="relative" id="departemen-combobox">

                    <label for="departemen-trigger"
                           class="mb-2 block text-sm font-semibold text-[#304c3f]">
                        Departemen Peserta
                        <span class="text-red-600">*</span>
                    </label>

                    <select
                        id="departemen_id"
                        name="departemen_id"
                        required
                        tabindex="-1"
                        aria-hidden="true"
                        class="pointer-events-none absolute bottom-0 left-0 h-px w-px opacity-0"
                    >
                        <option value="">Pilih Departemen</option>

                        @foreach ($departemens as $departemen)
                            <option
                                value="{{ $departemen->id }}"
                                @selected(old('departemen_id') == $departemen->id)
                            >
                                {{ $departemen->nama_departemen }}
                            </option>
                        @endforeach
                    </select>

                    <button
                        id="departemen-trigger"
                        type="button"
                        aria-expanded="false"
                        aria-haspopup="listbox"
                        aria-controls="departemen-panel"
                        class="flex h-11 w-full items-center justify-between gap-3 rounded-lg border border-[#dfe5df] bg-white px-4 text-left text-sm text-gray-800 outline-none transition-colors hover:border-[#4c7b58] focus:border-[#4c7b58] focus:ring-2 focus:ring-[#4c7b58]/10"
                    >
                        <span id="departemen-selected" class="truncate">
                            Pilih Departemen
                        </span>

                        <svg
                            id="departemen-chevron"
                            class="h-4 w-4 shrink-0 text-gray-500 transition-transform"
                            viewBox="0 0 24 24"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="2"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                        >
                            <path d="m6 9 6 6 6-6"></path>
                        </svg>
                    </button>

                    <div
                        id="departemen-panel"
                        class="absolute left-0 right-0 top-full z-50 mt-1 hidden overflow-hidden rounded-lg border border-[#dfe5df] bg-white shadow-lg"
                    >
                        <div class="border-b border-[#e8ece8] p-2">
                            <input
                                id="departemen-search"
                                type="search"
                                autocomplete="off"
                                placeholder="Cari departemen..."
                                aria-label="Cari departemen"
                                class="h-10 w-full rounded-md border border-[#dfe5df] bg-white px-3 text-sm text-gray-800 outline-none focus:border-[#4c7b58]"
                            >
                        </div>

                        <div
                            id="departemen-options"
                            role="listbox"
                            aria-label="Daftar departemen"
                            class="max-h-56 overflow-y-auto p-1"
                        >
                            @foreach ($departemens as $departemen)
                                <button
                                    type="button"
                                    role="option"
                                    aria-selected="false"
                                    data-departemen-option
                                    data-value="{{ $departemen->id }}"
                                    data-name="{{ $departemen->nama_departemen }}"
                                    class="block w-full rounded-md px-3 py-2.5 text-left text-sm text-gray-700 transition-colors hover:bg-[#f4f6f3] hover:text-[#304c3f]"
                                >
                                    {{ $departemen->nama_departemen }}
                                </button>
                            @endforeach
                        </div>

                        <p
                            id="departemen-empty"
                            class="hidden px-4 py-5 text-center text-sm text-gray-500"
                        >
                            Departemen tidak ditemukan.
                        </p>
                    </div>

                    @error('departemen_id')
                        <p class="mt-1 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- JABATAN TUJUAN --}}
                <div>
                    <label for="jabatan_id"
                           class="mb-2 block text-sm font-semibold text-[#304c3f]">
                        Jabatan Tujuan
                        <span class="text-red-600">*</span>
                    </label>

                    <select
                        id="jabatan_id"
                        name="jabatan_id"
                        required
                        class="h-11 w-full rounded-lg border border-[#dfe5df] bg-white px-4 text-sm text-gray-800 outline-none focus:border-[#4c7b58] focus:ring-2 focus:ring-[#4c7b58]/10"
                    >
                        <option value="">Pilih Jabatan</option>

                        @foreach ($jabatans as $jabatan)
                            <option
                                value="{{ $jabatan->id }}"
                                @selected(old('jabatan_id') == $jabatan->id)
                            >
                                {{ $jabatan->nama_jabatan }}{{ $jabatan->tipe_jabatan === 'struktural' ? ' (Kenaikan Jabatan)' : '' }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- DURASI --}}
                <div>
                    <label for="durasi"
                           class="mb-2 block text-sm font-semibold text-[#304c3f]">
                        Durasi (menit)
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="number"
                        id="durasi"
                        name="durasi"
                        value="{{ old('durasi', 60) }}"
                        min="1"
                        required
                        class="h-11 w-full rounded-lg border border-[#dfe5df] bg-white px-4 text-sm text-gray-800 outline-none focus:border-[#4c7b58] focus:ring-2 focus:ring-[#4c7b58]/10"
                    >
                </div>

                {{-- TANGGAL MULAI --}}
                <div>
                    <label for="tanggal_mulai"
                           class="mb-2 block text-sm font-semibold text-[#304c3f]">
                        Tanggal Mulai
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="datetime-local"
                        id="tanggal_mulai"
                        name="tanggal_mulai"
                        value="{{ old('tanggal_mulai') }}"
                        required
                        class="h-11 w-full rounded-lg border border-[#dfe5df] bg-white px-4 text-sm text-gray-800 outline-none focus:border-[#4c7b58] focus:ring-2 focus:ring-[#4c7b58]/10"
                    >
                </div>

                {{-- TANGGAL SELESAI --}}
                <div>
                    <label for="tanggal_selesai"
                           class="mb-2 block text-sm font-semibold text-[#304c3f]">
                        Tanggal Selesai
                        <span class="text-red-600">*</span>
                    </label>

                    <input
                        type="datetime-local"
                        id="tanggal_selesai"
                        name="tanggal_selesai"
                        value="{{ old('tanggal_selesai') }}"
                        required
                        class="h-11 w-full rounded-lg border border-[#dfe5df] bg-white px-4 text-sm text-gray-800 outline-none focus:border-[#4c7b58] focus:ring-2 focus:ring-[#4c7b58]/10"
                    >
                </div>

            </div>

            <div class="mt-5 rounded-lg border border-[#dfe5df] bg-[#f4f6f3] px-4 py-3">
                <p class="text-sm leading-relaxed text-[#526458]">
                    <span class="font-semibold text-[#304c3f]">
                        Catatan:
                    </span>
                    Standar kelulusan otomatis mengikuti standar nilai yang
                    telah ditetapkan pada jabatan tujuan.
                </p>
            </div>

        </section>

        {{-- ========================================== --}}
        {{-- SUSUN SOAL --}}
        {{-- ========================================== --}}

        <section class="rounded-xl border border-[#dfe5df] bg-white p-5 sm:p-6">

            <div class="mb-5 overflow-hidden rounded-lg bg-[#f4f6f3]">
                <div class="rounded-l-md border-l-[5px] border-[#4c7b58] px-5 py-3">
                    <h2 class="text-base font-bold text-[#304c3f]">
                        Susun Soal
                    </h2>
                </div>
            </div>

            <p class="mb-5 text-sm leading-relaxed text-gray-500">
                Pilih Peraturan Perusahaan, K3, atau SOP, lalu klik Tambahkan
                untuk mengatur komposisi soal. Bank soal tersedia mengikuti
                departemen dan jabatan tujuan.
            </p>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-end">
                <div class="min-w-0 flex-1">

                    <label for="pilihan-soal"
                           class="mb-2 block text-sm font-semibold text-[#304c3f]">
                        Pilih Prosedur atau SOP
                    </label>

                    <select
                        id="pilihan-soal"
                        class="h-11 w-full rounded-lg border border-[#dfe5df] bg-white px-4 text-sm text-gray-800 outline-none focus:border-[#4c7b58] focus:ring-2 focus:ring-[#4c7b58]/10"
                    >
                        <option value="">Pilih prosedur atau SOP</option>
                    </select>

                </div>

                <button
                    id="tambah-soal"
                    type="button"
                    disabled
                    class="inline-flex h-11 shrink-0 items-center justify-center rounded-lg bg-[#4c7b58] px-6 text-sm font-semibold text-white transition-colors hover:bg-[#304c3f] disabled:cursor-not-allowed disabled:bg-gray-300"
                >
                    Tambahkan
                </button>
            </div>

            <p
                id="bank-soal-info"
                class="mt-3 text-sm text-gray-500"
                aria-live="polite"
            ></p>

            {{-- PILIH BANK SOAL --}}
            <div
                id="bank-soal-container"
                class="mt-5 grid grid-cols-1 gap-4 md:grid-cols-2"
            ></div>

            {{-- KONFIGURASI PER KATEGORI --}}
            <div
                id="konfigurasi-soal-container"
                class="mt-5 grid grid-cols-1 gap-4"
            >
                <p class="text-sm text-gray-500">
                    Belum ada kategori soal yang ditambahkan.
                </p>
            </div>

            {{-- ====================================== --}}
            {{-- TOTAL JUMLAH SOAL (RINGKAS) --}}
            {{-- ====================================== --}}

            <div
                id="ringkasan-soal-section"
                class="mt-5 hidden rounded-lg border border-[#dfe5df] bg-white px-4 py-3"
            >
                <h3 class="mb-3 text-sm font-semibold text-[#304c3f]">
                    Total Jumlah Soal
                </h3>

                <div class="grid grid-cols-2 gap-2 sm:grid-cols-4">

                    {{-- PILIHAN GANDA --}}
                    <div class="rounded-md px-2 py-2 text-center">

                        <p class="text-xs text-gray-500">
                            Pilihan Ganda
                        </p>

                        <p
                            id="total-pilihan-ganda"
                            class="mt-1 text-base font-semibold text-[#304c3f]"
                        >
                            0
                        </p>

                    </div>

                    {{-- MULTI JAWABAN --}}
                    <div class="rounded-md px-2 py-2 text-center">

                        <p class="text-xs text-gray-500">
                            Multi Jawaban
                        </p>

                        <p
                            id="total-multi-jawaban"
                            class="mt-1 text-base font-semibold text-[#304c3f]"
                        >
                            0
                        </p>

                    </div>

                    {{-- BENAR/SALAH --}}
                    <div class="rounded-md px-2 py-2 text-center">

                        <p class="text-xs text-gray-500">
                            Benar/Salah
                        </p>

                        <p
                            id="total-benar-salah"
                            class="mt-1 text-base font-semibold text-[#304c3f]"
                        >
                            0
                        </p>

                    </div>

                    {{-- TOTAL SELURUH SOAL --}}
                    <div class="rounded-md bg-[#f0f6f1] px-2 py-2 text-center">

                        <p class="text-xs font-medium text-[#304c3f]">
                            Total Seluruh Soal
                        </p>

                        <p
                            id="total-seluruh-soal"
                            class="mt-1 text-base font-semibold text-[#304c3f]"
                            aria-live="polite"
                        >
                            0
                        </p>

                    </div>

                </div>
            </div>

        </section>

        {{-- ========================================== --}}
        {{-- PESERTA OTOMATIS --}}
        {{-- ========================================== --}}

        <section class="rounded-xl border border-[#dfe5df] bg-white p-5 sm:p-6">

            <div class="mb-5 overflow-hidden rounded-lg bg-[#f4f6f3]">
                <div class="rounded-l-md border-l-[5px] border-[#4c7b58] px-5 py-3">
                    <h2 class="text-base font-bold text-[#304c3f]">
                        Peserta Otomatis
                    </h2>
                </div>
            </div>

            <p class="mb-5 text-sm leading-relaxed text-gray-500">
                Peserta yang memenuhi ketentuan akan ditampilkan
                berdasarkan departemen dan jabatan tujuan yang dipilih.
            </p>

            <div class="mb-4 rounded-lg border border-[#dfe5df] bg-[#fafbf9] px-4 py-3">

                <p
                    id="peserta-info"
                    class="text-sm text-[#526458]"
                    aria-live="polite"
                >
                    Pilih departemen dan jabatan tujuan untuk melihat
                    peserta yang akan ditugaskan.
                </p>

            </div>

            <div class="overflow-x-auto rounded-lg border border-[#dfe5df]">

                <table class="w-full min-w-[700px] text-sm">

                    <thead class="bg-[#f4f6f3] text-[#304c3f]">
                        <tr>
                            <th class="px-4 py-4 text-left font-bold">NIK</th>
                            <th class="px-4 py-4 text-left font-bold">Nama</th>
                            <th class="px-4 py-4 text-left font-bold">Departemen</th>
                            <th class="px-4 py-4 text-left font-bold">Jabatan Awal</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#e8ece8]">

                        @foreach ($karyawans as $karyawan)
                            <tr
                                data-karyawan-row
                                data-departemen-id="{{ $karyawan->departemen_id }}"
                                data-jabatan-nama="{{ $karyawan->jabatan?->nama_jabatan ?? '' }}"
                                data-jabatan-level="{{ $karyawan->jabatan?->level_jabatan ?? '' }}"
                                data-jabatan-jenis="{{ $karyawan->jabatan?->tipe_jabatan ?? '' }}"
                                data-jabatan-urutan-struktural="{{ $karyawan->jabatan?->urutan_struktural ?? '' }}"
                                class="hover:bg-[#fafbf9]"
                            >
                                <td class="px-4 py-3 text-gray-700">
                                    {{ $karyawan->nik }}
                                </td>

                                <td class="px-4 py-3 font-semibold text-gray-800">
                                    {{ $karyawan->nama }}
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    {{ $karyawan->departemen?->nama_departemen ?? '-' }}
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    {{ $karyawan->jabatan?->nama_jabatan ?? '-' }}
                                </td>
                            </tr>
                        @endforeach

                    </tbody>

                </table>
            </div>

            <div
                id="peserta-kosong"
                class="hidden border-x border-b border-[#dfe5df] px-4 py-5 text-center text-sm text-gray-500"
            >
                Tidak ada karyawan yang sesuai dengan kriteria.
            </div>

        </section>

        {{-- ========================================== --}}
        {{-- TOMBOL AKSI --}}
        {{-- ========================================== --}}

        <div class="flex flex-col-reverse gap-3 rounded-xl border border-[#dfe5df] bg-white p-5 sm:flex-row sm:items-center sm:justify-end">

            <a
                href="{{ route('hrd.assessment.index') }}"
                class="inline-flex h-11 min-w-[140px] items-center justify-center rounded-lg border border-red-300 bg-white px-6 text-sm font-semibold text-red-700 transition-colors hover:border-red-700 hover:bg-red-700 hover:text-white"
            >
                Batal
            </a>

            <button
                id="btn-simpan-assessment"
                type="submit"
                class="inline-flex h-11 min-w-[180px] items-center justify-center rounded-lg bg-[#4c7b58] px-6 text-sm font-semibold text-white transition-colors hover:bg-[#304c3f]"
            >
                Simpan Assessment
            </button>

        </div>

    </form>
</main>

{{-- ========================================== --}}
{{-- JAVASCRIPT --}}
{{-- ========================================== --}}

<script>
document.addEventListener('DOMContentLoaded', function () {

    // ==========================================
    // DATA LARAVEL
    // ==========================================

    const bankSoals = {{ \Illuminate\Support\Js::from($bankSoals) }};
    const jabatanBankSoals = {{ \Illuminate\Support\Js::from($jabatanBankSoals) }};
    const tipeSoals = {{ \Illuminate\Support\Js::from($tipeSoals) }};

    const konfigurasiLama =
        {{ \Illuminate\Support\Js::from(old('konfigurasi', [])) }};

    const bankLama =
        {{ \Illuminate\Support\Js::from(old('bank_uploads', [])) }};

    // ==========================================
    // REFERENSI ELEMEN
    // ==========================================

    const departemenSelect =
        document.getElementById('departemen_id');

    const jabatanSelect =
        document.getElementById('jabatan_id');

    const pilihanSoalSelect =
        document.getElementById('pilihan-soal');

    const tambahSoalButton =
        document.getElementById('tambah-soal');

    const bankContainer =
        document.getElementById('bank-soal-container');

    const konfigurasiContainer =
        document.getElementById('konfigurasi-soal-container');

    const bankSoalInfo =
        document.getElementById('bank-soal-info');

    const pesertaInfo =
        document.getElementById('peserta-info');

    const pesertaKosong =
        document.getElementById('peserta-kosong');

    const formAssessment =
        document.getElementById('form-create-assessment');

    const tanggalMulai =
        document.getElementById('tanggal_mulai');

    const tanggalSelesai =
        document.getElementById('tanggal_selesai');

    // ==========================================
    // DROPDOWN DEPARTEMEN
    // ==========================================

    const departemenCombobox =
        document.getElementById('departemen-combobox');

    const departemenTrigger =
        document.getElementById('departemen-trigger');

    const departemenPanel =
        document.getElementById('departemen-panel');

    const departemenSearch =
        document.getElementById('departemen-search');

    const departemenSelected =
        document.getElementById('departemen-selected');

    const departemenChevron =
        document.getElementById('departemen-chevron');

    const departemenEmpty =
        document.getElementById('departemen-empty');

    const departemenOptions = Array.from(
        document.querySelectorAll('[data-departemen-option]')
    );

    function normalisasiTeks(teks) {
        return String(teks ?? '')
            .trim()
            .toLocaleLowerCase('id-ID')
            .replace(/\s+/g, ' ');
    }

    function sinkronkanDepartemen() {

        const selectedOption =
            departemenSelect.options[departemenSelect.selectedIndex];

        departemenSelected.textContent =
            departemenSelect.value && selectedOption
                ? selectedOption.textContent.trim()
                : 'Pilih Departemen';

        departemenSelected.classList.toggle(
            'text-gray-400',
            !departemenSelect.value
        );

        departemenOptions.forEach(option => {

            const aktif =
                option.dataset.value === departemenSelect.value;

            option.setAttribute(
                'aria-selected',
                String(aktif)
            );

            option.classList.toggle(
                'bg-[#f4f6f3]',
                aktif
            );

            option.classList.toggle(
                'font-semibold',
                aktif
            );

            option.classList.toggle(
                'text-[#304c3f]',
                aktif
            );
        });
    }

    function filterDepartemen() {

        const keyword =
            normalisasiTeks(departemenSearch.value);

        let ditemukan = 0;

        departemenOptions.forEach(option => {

            const cocok = normalisasiTeks(
                option.dataset.name
            ).includes(keyword);

            option.classList.toggle(
                'hidden',
                !cocok
            );

            if (cocok) {
                ditemukan++;
            }
        });

        departemenEmpty.classList.toggle(
            'hidden',
            ditemukan !== 0
        );
    }

    function bukaDepartemen() {

        departemenPanel.classList.remove('hidden');

        departemenTrigger.setAttribute(
            'aria-expanded',
            'true'
        );

        departemenChevron.classList.add('rotate-180');

        departemenSearch.value = '';

        filterDepartemen();

        departemenSearch.focus();
    }

    function tutupDepartemen() {

        departemenPanel.classList.add('hidden');

        departemenTrigger.setAttribute(
            'aria-expanded',
            'false'
        );

        departemenChevron.classList.remove('rotate-180');
    }

    departemenTrigger.addEventListener('click', function () {

        if (departemenPanel.classList.contains('hidden')) {
            bukaDepartemen();
        } else {
            tutupDepartemen();
        }
    });

    departemenSearch.addEventListener(
        'input',
        filterDepartemen
    );

    departemenOptions.forEach(option => {

        option.addEventListener('click', function () {

            const nilaiBaru = option.dataset.value;

            const berubah =
                departemenSelect.value !== nilaiBaru;

            departemenSelect.value = nilaiBaru;

            sinkronkanDepartemen();
            tutupDepartemen();

            if (berubah) {
                departemenSelect.dispatchEvent(
                    new Event('change', {
                        bubbles: true
                    })
                );
            }

            departemenTrigger.focus();
        });
    });

    document.addEventListener('click', function (event) {

        if (!departemenCombobox.contains(event.target)) {
            tutupDepartemen();
        }
    });

    departemenCombobox.addEventListener(
        'keydown',
        function (event) {

            if (
                event.key === 'Escape' &&
                !departemenPanel.classList.contains('hidden')
            ) {
                event.preventDefault();

                tutupDepartemen();

                departemenTrigger.focus();
            }
        }
    );

    departemenSelect.addEventListener(
        'change',
        sinkronkanDepartemen
    );

    // ==========================================
    // DATA BANK & KONFIGURASI
    // ==========================================

    const bankSumberTerpilih = new Map(
        Object.entries(bankLama ?? {}).map(
            ([level, bankId]) => [
                String(level),
                String(bankId)
            ]
        )
    );

    const pilihanDitambahkan = [];

    (
        Array.isArray(konfigurasiLama)
            ? konfigurasiLama
            : []
    ).forEach(konfigurasi => {

        const level =
            Number(konfigurasi.level_soal);

        const tipeProsedur =
            konfigurasi.tipe_prosedur;

        const key = `${level}|${tipeProsedur}`;

        let pilihan = pilihanDitambahkan.find(
            item => item.key === key
        );

        if (!pilihan) {

            pilihan = {
                level,
                tipeProsedur,
                key,
                jumlahSoal: {}
            };

            pilihanDitambahkan.push(pilihan);
        }

        pilihan.jumlahSoal[konfigurasi.tipe_soal] =
            Number(konfigurasi.jumlah_soal);
    });

    // ==========================================
    // NORMALISASI NAMA JABATAN
    // ==========================================

    function normalizeNamaJabatan(namaJabatan) {

        return String(namaJabatan ?? '')
            .trim()
            .replace(
                /\s+(?:level|lev|lv)\s*\.?\s*\d+\s*$/i,
                ''
            )
            .trim()
            .toLowerCase();
    }

    // ==========================================
    // PESERTA OTOMATIS
    // ==========================================

    function updateDepartmentParticipants() {

        const departemenId =
            departemenSelect.value;

        const jabatanTujuan = jabatanBankSoals.find(
            jabatan =>
                String(jabatan.id) === jabatanSelect.value
        );

        let jumlahPeserta = 0;

        document
            .querySelectorAll('[data-karyawan-row]')
            .forEach(row => {

                let isEligible =
                    departemenId !== '' &&
                    row.dataset.departemenId === departemenId &&
                    Boolean(jabatanTujuan);

                if (
                    isEligible &&
                    Number(jabatanTujuan.level) === 1
                ) {

                    if (jabatanTujuan.jenis === 'struktural') {

                        isEligible =
                            Number(jabatanTujuan.urutan_struktural) === 1
                                ? row.dataset.jabatanJenis === 'operasional'
                                : row.dataset.jabatanJenis === 'struktural' &&
                                  Number(row.dataset.jabatanUrutanStruktural) ===
                                  Number(jabatanTujuan.urutan_struktural) - 1;

                    } else {

                        isEligible =
                            normalisasiTeks(
                                row.dataset.jabatanNama
                            ) === 'crew';
                    }

                } else if (isEligible) {

                    isEligible =
                        Number(row.dataset.jabatanLevel) ===
                            Number(jabatanTujuan.level) - 1 &&
                        normalizeNamaJabatan(
                            row.dataset.jabatanNama
                        ) === normalizeNamaJabatan(
                            jabatanTujuan.nama_dasar
                        );
                }

                row.hidden = !isEligible;

                if (isEligible) {
                    jumlahPeserta++;
                }
            });

        pesertaInfo.textContent =
            !jabatanTujuan || departemenId === ''
                ? 'Pilih departemen dan jabatan tujuan untuk melihat peserta yang akan ditugaskan.'
                : jumlahPeserta > 0
                    ? `${jumlahPeserta} karyawan akan otomatis ditugaskan ke assessment ini.`
                    : 'Belum ada karyawan yang sesuai dengan departemen dan jabatan tujuan.';

        pesertaKosong.classList.toggle(
            'hidden',
            !jabatanTujuan ||
            !departemenId ||
            jumlahPeserta > 0
        );
    }

    // ==========================================
    // LABEL KATEGORI SOAL
    // ==========================================

    function labelPilihanSoal(level, tipeProsedur) {

        const jabatanTujuan = jabatanBankSoals.find(
            jabatan =>
                String(jabatan.id) === jabatanSelect.value
        );

        if (jabatanTujuan?.jenis === 'struktural') {

            return {
                peraturan_perusahaan:
                    'Peraturan Perusahaan',

                keselamatan_kerja:
                    'K3 / Keselamatan Kerja',

                pengoperasian_jabatan:
                    'Prosedur Jabatan'

            }[tipeProsedur] ?? tipeProsedur;
        }

        if (tipeProsedur === 'peraturan_perusahaan') {
            return 'Peraturan Perusahaan / SOP Level 1';
        }

        if (tipeProsedur === 'keselamatan_kerja') {
            return 'K3 / Keselamatan Kerja / SOP Level 1';
        }

        return `Prosedur Pengoperasian Jabatan / SOP Level ${level}`;
    }

    // ==========================================
    // JABATAN BANK SOAL PER LEVEL
    // ==========================================

    function jabatanPadaLevel(jabatanTujuan, level) {

        if (jabatanTujuan.jenis === 'struktural') {
            return level === 1
                ? jabatanTujuan
                : null;
        }

        return jabatanBankSoals.find(jabatan =>
            jabatan.nama_dasar === jabatanTujuan.nama_dasar &&
            Number(jabatan.level) === Number(level)
        );
    }

    function levelDitambahkan(level) {

        return pilihanDitambahkan.some(
            item => item.level === level
        );
    }

    // ==========================================
    // RENDER PILIHAN PROSEDUR / SOP
    // ==========================================

    function renderPilihanSoal() {

        pilihanSoalSelect.replaceChildren();

        pilihanSoalSelect.add(
            new Option(
                'Pilih peraturan, K3, atau SOP',
                ''
            )
        );

        const jabatanTujuan = jabatanBankSoals.find(
            jabatan =>
                String(jabatan.id) === jabatanSelect.value
        );

        const siapPilih = Boolean(
            jabatanTujuan && departemenSelect.value
        );

        if (siapPilih) {

            for (
                let level = 1;
                level <= Number(jabatanTujuan.level);
                level++
            ) {

                if (!jabatanPadaLevel(jabatanTujuan, level)) {
                    continue;
                }

                const tipeProsedurLevel =
                    level === 1
                        ? [
                            'peraturan_perusahaan',
                            'keselamatan_kerja',
                            'pengoperasian_jabatan'
                        ]
                        : ['pengoperasian_jabatan'];

                tipeProsedurLevel.forEach(tipeProsedur => {

                    const key =
                        `${level}|${tipeProsedur}`;

                    if (
                        pilihanDitambahkan.some(
                            item => item.key === key
                        )
                    ) {
                        return;
                    }

                    pilihanSoalSelect.add(
                        new Option(
                            labelPilihanSoal(
                                level,
                                tipeProsedur
                            ),
                            key
                        )
                    );
                });
            }
        }

        pilihanSoalSelect.disabled =
            !siapPilih ||
            pilihanSoalSelect.options.length === 1;

        tambahSoalButton.disabled = true;
    }

    // ==========================================
    // RENDER BANK SOAL
    // ==========================================

    function renderBankSoal() {

        bankContainer.replaceChildren();

        const levels = [
            ...new Set(
                pilihanDitambahkan.map(
                    item => item.level
                )
            )
        ].sort((a, b) => a - b);

        const jabatanTujuan = jabatanBankSoals.find(
            jabatan =>
                String(jabatan.id) === jabatanSelect.value
        );

        if (levels.length === 0) {

            bankSoalInfo.textContent = '';

            renderKonfigurasiSoal();

            return;
        }

        const bankPerLevel = new Map();

        levels.forEach(level => {

            const jabatanLevel = jabatanTujuan
                ? jabatanPadaLevel(jabatanTujuan, level)
                : null;

            const bankTersedia = bankSoals.filter(bank =>
                jabatanLevel &&
                String(bank.jabatan_id) === String(jabatanLevel.id) &&
                String(bank.departemen_id) === departemenSelect.value
            );

            const field =
                document.createElement('div');

            field.className =
                'rounded-lg border border-[#dfe5df] ' +
                'bg-[#fafbf9] p-4';

            const label =
                document.createElement('label');

            label.htmlFor =
                `bank-upload-${level}`;

            label.className =
                'mb-2 block text-sm font-semibold text-[#304c3f]';

            label.textContent =
                jabatanTujuan?.jenis === 'struktural'
                    ? `Bank Soal Jabatan — ${jabatanLevel?.nama ?? ''}`
                    : `Bank Soal Level ${level}${jabatanLevel ? ` — ${jabatanLevel.nama}` : ''}`;

            const select =
                document.createElement('select');

            select.id =
                `bank-upload-${level}`;

            select.name =
                `bank_uploads[${level}]`;

            select.required = true;

            select.className =
                'h-11 w-full rounded-lg border ' +
                'border-[#dfe5df] bg-white px-3 ' +
                'text-sm text-gray-800 outline-none ' +
                'focus:border-[#4c7b58]';

            select.add(
                new Option(
                    bankTersedia.length > 0
                        ? 'Pilih file bank soal'
                        : 'Belum ada bank soal di departemen ini',
                    ''
                )
            );

            bankTersedia.forEach(bank => {

                const option = new Option(
                    `${bank.nama_file} (${bank.jumlah_soal} soal aktif)`,
                    bank.id
                );

                option.selected =
                    bankSumberTerpilih.get(String(level)) ===
                    String(bank.id);

                select.add(option);
            });

            field.append(label, select);

            bankContainer.append(field);

            if (select.value) {

                bankPerLevel.set(
                    level,
                    bankSoals.find(
                        bank =>
                            String(bank.id) === select.value
                    )
                );
            }

            select.addEventListener('change', () => {

                if (select.value) {

                    bankSumberTerpilih.set(
                        String(level),
                        select.value
                    );

                } else {

                    bankSumberTerpilih.delete(
                        String(level)
                    );
                }

                renderKonfigurasiSoal();
            });
        });

        const levelTanpaBank = levels.filter(
            level => !bankPerLevel.has(level)
        );

        bankSoalInfo.textContent =
            jabatanTujuan?.jenis === 'struktural'
                ? (
                    levelTanpaBank.length === 0
                        ? 'Bank soal jabatan struktural sudah dipilih.'
                        : 'Pilih file bank soal untuk jabatan struktural ini.'
                )
                : (
                    levelTanpaBank.length === 0
                        ? `Bank dipilih untuk Level/SOP ${levels.join(', ')}.`
                        : `Pilih file bank soal untuk Level/SOP ${levelTanpaBank.join(', ')}.`
                );

        renderKonfigurasiSoal();
    }

    // ==========================================
    // TOTAL SOAL SEMUA KATEGORI
    // ==========================================

    function updateRingkasanSoal() {

        const section = document.getElementById(
            'ringkasan-soal-section'
        );

        const totalPG = document.getElementById(
            'total-pilihan-ganda'
        );

        const totalMJ = document.getElementById(
            'total-multi-jawaban'
        );

        const totalBS = document.getElementById(
            'total-benar-salah'
        );

        const totalSeluruh = document.getElementById(
            'total-seluruh-soal'
        );

        // Hanya tampil jika kategori sudah ditambahkan.
        section.classList.toggle(
            'hidden',
            pilihanDitambahkan.length === 0
        );

        // Inisialisasi tiga tipe jawaban.
        const totalPerTipe = {
            pilihan_ganda: 0,
            multi_jawaban: 0,
            benar_salah: 0
        };

        // Menyesuaikan alias tipe soal.
        function normalisasiTipe(tipe) {

            switch (String(tipe).toLowerCase()) {

                case 'pilihan_ganda':
                case 'pilihan_tunggal':
                case 'pg':
                    return 'pilihan_ganda';

                case 'multi_jawaban':
                case 'mj':
                    return 'multi_jawaban';

                case 'benar_salah':
                case 'bs':
                case 'true_false':
                    return 'benar_salah';

                default:
                    return null;
            }
        }

        // Semua kategori digabung.
        pilihanDitambahkan.forEach(item => {

            Object.entries(item.jumlahSoal).forEach(
                ([tipeSoal, jumlah]) => {

                    const tipe =
                        normalisasiTipe(tipeSoal);

                    if (!tipe) {
                        return;
                    }

                    const angka =
                        Number(jumlah);

                    const nilaiAman =
                        Number.isFinite(angka)
                            ? Math.max(0, angka)
                            : 0;

                    totalPerTipe[tipe] += nilaiAman;
                }
            );
        });

        const jumlahPG =
            totalPerTipe.pilihan_ganda;

        const jumlahMJ =
            totalPerTipe.multi_jawaban;

        const jumlahBS =
            totalPerTipe.benar_salah;

        const jumlahSeluruh =
            jumlahPG + jumlahMJ + jumlahBS;

        // Memperbarui tampilan tanpa refresh.
        totalPG.textContent =
            String(jumlahPG);

        totalMJ.textContent =
            String(jumlahMJ);

        totalBS.textContent =
            String(jumlahBS);

        totalSeluruh.textContent =
            String(jumlahSeluruh);
    }

    // ==========================================
    // RENDER KONFIGURASI JUMLAH SOAL
    // ==========================================

    function renderKonfigurasiSoal() {

        konfigurasiContainer.replaceChildren();

        const bankPerLevel = new Map(
            Array.from(
                bankContainer.querySelectorAll(
                    'select[name^="bank_uploads["]'
                )
            )
            .map(select => [
                Number(
                    select.name.match(/\[(\d+)\]/)?.[1]
                ),
                bankSoals.find(
                    bank =>
                        String(bank.id) === select.value
                )
            ])
            .filter(([, bank]) => Boolean(bank))
        );

        if (pilihanDitambahkan.length === 0) {

            const message =
                document.createElement('p');

            message.className =
                'text-sm text-gray-500';

            message.textContent =
                'Belum ada kategori soal yang ditambahkan.';

            konfigurasiContainer.append(message);

            updateRingkasanSoal();

            return;
        }

        // Hidden level yang dipakai controller.
        const levels = [
            ...new Set(
                pilihanDitambahkan.map(
                    item => item.level
                )
            )
        ];

        levels.forEach(level => {

            const input =
                document.createElement('input');

            input.type = 'hidden';

            input.name = 'soal_levels[]';

            input.value = String(level);

            konfigurasiContainer.append(input);
        });

        let index = 0;

        pilihanDitambahkan.forEach(
            (item, pilihanIndex) => {

                const card =
                    document.createElement('section');

                card.className =
                    'rounded-lg border border-[#dfe5df] ' +
                    'bg-white p-4 sm:p-5';

                // HEADER KATEGORI
                const header =
                    document.createElement('div');

                header.className =
                    'mb-4 flex flex-wrap items-center ' +
                    'justify-between gap-3';

                const heading =
                    document.createElement('h3');

                heading.className =
                    'font-semibold text-[#304c3f]';

                heading.textContent =
                    `${pilihanIndex + 1}. ${labelPilihanSoal(item.level, item.tipeProsedur)}`;

                const removeButton =
                    document.createElement('button');

                removeButton.type = 'button';

                removeButton.className =
                    'inline-flex h-9 items-center justify-center ' +
                    'rounded-lg border border-red-300 ' +
                    'bg-white px-4 text-xs font-semibold ' +
                    'text-red-700 hover:border-red-700 ' +
                    'hover:bg-red-700 hover:text-white';

                removeButton.textContent =
                    'Hapus';

                removeButton.addEventListener(
                    'click',
                    () => {

                        pilihanDitambahkan.splice(
                            pilihanIndex,
                            1
                        );

                        if (
                            !levelDitambahkan(item.level)
                        ) {
                            bankSumberTerpilih.delete(
                                String(item.level)
                            );
                        }

                        renderPilihanSoal();
                        renderBankSoal();
                    }
                );

                header.append(
                    heading,
                    removeButton
                );

                card.append(header);

                // Hidden prosedur yang digunakan.
                const prosedurLevelInput =
                    document.createElement('input');

                prosedurLevelInput.type = 'hidden';

                prosedurLevelInput.name =
                    `prosedur_levels[${item.level}][]`;

                prosedurLevelInput.value =
                    item.tipeProsedur;

                card.append(prosedurLevelInput);

                // Tiga input jumlah.
                const jumlahContainer =
                    document.createElement('div');

                jumlahContainer.className =
                    'grid grid-cols-1 gap-4 sm:grid-cols-3';

                Object.entries(tipeSoals).forEach(
                    ([tipeSoal, labelSoal]) => {

                        const tersedia = Number(
                            bankPerLevel.get(item.level)
                                ?.jumlah_tersedia
                                ?.[item.tipeProsedur]
                                ?.[tipeSoal] ?? 0
                        );

                        const field =
                            document.createElement('div');

                        // Hidden level soal.
                        const levelInput =
                            document.createElement('input');

                        levelInput.type = 'hidden';

                        levelInput.name =
                            `konfigurasi[${index}][level_soal]`;

                        levelInput.value =
                            item.level;

                        // Hidden kategori/prosedur.
                        const tipeProsedurInput =
                            document.createElement('input');

                        tipeProsedurInput.type = 'hidden';

                        tipeProsedurInput.name =
                            `konfigurasi[${index}][tipe_prosedur]`;

                        tipeProsedurInput.value =
                            item.tipeProsedur;

                        // Hidden tipe soal.
                        const tipeSoalInput =
                            document.createElement('input');

                        tipeSoalInput.type = 'hidden';

                        tipeSoalInput.name =
                            `konfigurasi[${index}][tipe_soal]`;

                        tipeSoalInput.value =
                            tipeSoal;

                        // Label jumlah.
                        const label =
                            document.createElement('label');

                        label.htmlFor =
                            `jumlah-soal-${index}`;

                        label.className =
                            'mb-2 block text-sm font-medium text-[#304c3f]';

                        label.textContent =
                            `${labelSoal} (tersedia ${tersedia})`;

                        // Input jumlah soal.
                        const jumlahInput =
                            document.createElement('input');

                        jumlahInput.id =
                            `jumlah-soal-${index}`;

                        jumlahInput.type = 'number';

                        jumlahInput.name =
                            `konfigurasi[${index}][jumlah_soal]`;

                        jumlahInput.min = '0';

                        jumlahInput.max =
                            String(tersedia);

                        jumlahInput.step = '1';

                        jumlahInput.required = true;

                        jumlahInput.value =
                            item.jumlahSoal[tipeSoal] ?? 0;

                        jumlahInput.className =
                            'h-11 w-full rounded-lg border ' +
                            'border-[#dfe5df] bg-white ' +
                            'px-3 text-sm text-gray-800 ' +
                            'outline-none focus:border-[#4c7b58]';

                        // Ringkasan selalu mengikuti input.
                        jumlahInput.addEventListener(
                            'input',
                            () => {

                                item.jumlahSoal[tipeSoal] =
                                    Number(
                                        jumlahInput.value
                                    );

                                updateRingkasanSoal();
                            }
                        );

                        field.append(
                            levelInput,
                            tipeProsedurInput,
                            tipeSoalInput,
                            label,
                            jumlahInput
                        );

                        jumlahContainer.append(field);

                        index++;
                    }
                );

                card.append(jumlahContainer);

                konfigurasiContainer.append(card);
            }
        );

        // Hitung ulang setelah render atau hapus kategori.
        updateRingkasanSoal();
    }

    // ==========================================
    // TAMBAH KATEGORI SOAL
    // ==========================================

    function tambahPilihanSoal() {

        const [levelValue, tipeProsedur] =
            pilihanSoalSelect.value.split('|');

        const level =
            Number(levelValue);

        const key =
            `${level}|${tipeProsedur}`;

        if (
            !level ||
            !tipeProsedur ||
            pilihanDitambahkan.some(
                item => item.key === key
            )
        ) {
            return;
        }

        const nilaiLama = (
            Array.isArray(konfigurasiLama)
                ? konfigurasiLama
                : []
        ).filter(konfigurasi =>
            Number(konfigurasi.level_soal) === level &&
            konfigurasi.tipe_prosedur === tipeProsedur
        );

        pilihanDitambahkan.push({
            level,
            tipeProsedur,
            key,
            jumlahSoal: Object.fromEntries(
                nilaiLama.map(konfigurasi => [
                    konfigurasi.tipe_soal,
                    Number(konfigurasi.jumlah_soal)
                ])
            )
        });

        pilihanSoalSelect.value = '';

        renderPilihanSoal();
        renderBankSoal();
    }

    // ==========================================
    // VALIDASI TANGGAL
    // ==========================================

    function validasiTanggal() {

        if (
            tanggalMulai.value &&
            tanggalSelesai.value &&
            tanggalSelesai.value <= tanggalMulai.value
        ) {
            tanggalSelesai.setCustomValidity(
                'Tanggal selesai harus setelah tanggal mulai.'
            );

        } else {

            tanggalSelesai.setCustomValidity('');
        }
    }

    tanggalMulai.addEventListener(
        'change',
        validasiTanggal
    );

    tanggalSelesai.addEventListener(
        'change',
        validasiTanggal
    );

    // ==========================================
    // GANTI DEPARTEMEN
    // ==========================================

    departemenSelect.addEventListener(
        'change',
        () => {

            updateDepartmentParticipants();

            bankSumberTerpilih.clear();

            // Mencegah konfigurasi departemen lama terbawa.
            pilihanDitambahkan.splice(
                0,
                pilihanDitambahkan.length
            );

            renderPilihanSoal();
            renderBankSoal();
        }
    );

    // ==========================================
    // GANTI JABATAN TUJUAN
    // ==========================================

    jabatanSelect.addEventListener(
        'change',
        () => {

            updateDepartmentParticipants();

            bankSumberTerpilih.clear();

            pilihanDitambahkan.splice(
                0,
                pilihanDitambahkan.length
            );

            renderPilihanSoal();
            renderBankSoal();
        }
    );

    pilihanSoalSelect.addEventListener(
        'change',
        () => {

            tambahSoalButton.disabled =
                !pilihanSoalSelect.value;
        }
    );

    tambahSoalButton.addEventListener(
        'click',
        tambahPilihanSoal
    );

    // ==========================================
    // VALIDASI SEBELUM SIMPAN
    // ==========================================

    formAssessment.addEventListener(
        'submit',
        function (event) {

            if (!departemenSelect.value) {

                event.preventDefault();

                bukaDepartemen();

                alert(
                    'Pilih departemen peserta terlebih dahulu.'
                );

                return;
            }

            validasiTanggal();

            if (!formAssessment.reportValidity()) {

                event.preventDefault();

                return;
            }

            if (pilihanDitambahkan.length === 0) {

                event.preventDefault();

                alert(
                    'Tambahkan minimal satu prosedur atau SOP terlebih dahulu.'
                );

                return;
            }

            const jumlahSoalInput = Array.from(
                konfigurasiContainer.querySelectorAll(
                    'input[name$="[jumlah_soal]"]'
                )
            );

            const totalSoal = jumlahSoalInput.reduce(
                (total, input) =>
                    total + Number(input.value || 0),
                0
            );

            if (totalSoal <= 0) {

                event.preventDefault();

                alert(
                    'Jumlah soal harus lebih dari 0.'
                );

                return;
            }

            const daftarBank = Array.from(
                bankContainer.querySelectorAll(
                    'select[name^="bank_uploads["]'
                )
            );

            if (
                daftarBank.some(
                    select => !select.value
                )
            ) {

                event.preventDefault();

                alert(
                    'Pilih semua file Bank Soal yang diperlukan.'
                );

                return;
            }
        }
    );

    // ==========================================
    // INISIALISASI HALAMAN
    // ==========================================

    sinkronkanDepartemen();

    updateDepartmentParticipants();

    renderPilihanSoal();

    renderBankSoal();

    validasiTanggal();

});
</script>

@endsection
