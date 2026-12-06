
@extends('layouts.hrd')

@section('title', 'Bank Soal')
@section('page_title', 'Bank Soal')

@section('content')

@php
    $filterAktif = filled($cari ?? null)
        || filled($departemenTerpilih ?? null)
        || filled($jabatanTerpilih ?? null);
@endphp

<div class="w-full min-w-0 space-y-5">

    {{-- HEADER --}}
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold text-[#304c3f]">
                Bank Soal
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Mengelola bank soal assessment berdasarkan departemen dan jabatan.
            </p>
        </div>

        <a href="{{ route('hrd.soal.upload') }}"
           class="inline-flex h-11 items-center justify-center rounded-lg
                  bg-[#4c7b58] px-5 text-sm font-semibold text-white
                  transition-colors hover:bg-[#3e6749]">
            Upload Excel
        </a>
    </div>

    {{-- DAFTAR BANK SOAL --}}
    <section class="w-full min-w-0 overflow-hidden rounded-xl
                    border border-[#e0e5df] bg-white">

        {{-- HEADER TABEL --}}
        <div class="flex flex-col gap-3 border-b border-[#e0e5df]
                    px-5 py-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h2 class="text-base font-bold text-[#304c3f]">
                    Daftar Bank Soal
                </h2>
                <p class="mt-1 text-xs text-gray-500">
                    File soal yang telah diunggah ke sistem.
                </p>
            </div>

            <div class="flex items-center gap-2">
                <span class="text-xs text-gray-500">
                    {{ $filterAktif ? 'Hasil Ditemukan' : 'Total Bank Soal' }}
                </span>
                <span class="rounded-md bg-[#e8eee9] px-3 py-1.5
                             text-xs font-bold text-[#304c3f]">
                    {{ $uploads->total() }}
                </span>
            </div>
        </div>

        {{-- FILTER --}}
        <div class="border-b border-[#e0e5df] bg-[#fcfdfb] px-5 py-5">

            <form id="filterBankSoal"
                  method="GET"
                  action="{{ route('hrd.soal.index') }}"
                  class="grid grid-cols-1 items-end gap-4
                         md:grid-cols-2 xl:grid-cols-12">

                {{-- DEPARTEMEN --}}
                <div class="min-w-0 xl:col-span-3">
                    <label for="filterDepartemen"
                           class="mb-2 block text-sm font-semibold text-[#304c3f]">
                        Departemen
                    </label>

                    <select id="filterDepartemen"
                            name="departemen_id"
                            class="h-11 w-full rounded-lg border border-[#d5ded5]
                                   bg-white px-3 text-sm text-gray-700
                                   outline-none focus:border-[#4c7b58]
                                   focus:ring-2 focus:ring-[#4c7b58]/15">

                        <option value="">Semua Departemen</option>

                        @foreach ($departemens as $departemen)
                            <option value="{{ $departemen->id }}"
                                @selected(
                                    (string) ($departemenTerpilih ?? '') ===
                                    (string) $departemen->id
                                )>
                                {{ $departemen->nama_departemen }}
                            </option>
                        @endforeach
                    </select>
                </div>

                {{-- JABATAN --}}
                <div class="min-w-0 xl:col-span-3">
                    <label for="filterJabatan"
                           class="mb-2 block text-sm font-semibold text-[#304c3f]">
                        Jabatan
                    </label>

                    <select id="filterJabatan"
                            name="jabatan_id"
                            class="h-11 w-full rounded-lg border border-[#d5ded5]
                                   bg-white px-3 text-sm text-gray-700
                                   outline-none focus:border-[#4c7b58]
                                   focus:ring-2 focus:ring-[#4c7b58]/15">
                        <option value="">Semua Jabatan</option>
                    </select>
                </div>

                {{-- PENCARIAN FILE --}}
                <div class="min-w-0 xl:col-span-4">
                    <label for="cariBankSoal"
                           class="mb-2 block text-sm font-semibold text-[#304c3f]">
                        Cari Bank Soal
                    </label>

                    <div class="relative">
                        <input id="cariBankSoal"
                               type="search"
                               name="cari"
                               maxlength="150"
                               value="{{ $cari ?? '' }}"
                               placeholder="Cari nama file Excel..."
                               class="h-11 w-full rounded-lg border border-[#d5ded5]
                                      bg-white py-2 pl-4 pr-12 text-sm
                                      text-gray-700 outline-none
                                      placeholder:text-gray-400
                                      focus:border-[#4c7b58]
                                      focus:ring-2 focus:ring-[#4c7b58]/15">

                        <button type="submit"
                                aria-label="Cari bank soal"
                                class="absolute inset-y-1 right-1 flex w-9
                                       items-center justify-center rounded-md
                                       text-[#4c7b58] hover:bg-[#e8eee9]">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 width="18" height="18"
                                 viewBox="0 0 24 24"
                                 fill="none" stroke="currentColor"
                                 stroke-width="2"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">
                                <circle cx="11" cy="11" r="8"></circle>
                                <path d="m21 21-4.35-4.35"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                {{-- RESET --}}
                <div class="min-w-0 xl:col-span-2">
                    <a href="{{ route('hrd.soal.index') }}"
                       class="inline-flex h-11 w-full items-center
                              justify-center rounded-lg border border-red-300
                              bg-white px-4 text-sm font-semibold text-red-600
                              transition-colors hover:bg-red-50">
                        Reset
                    </a>
                </div>
            </form>
        </div>

        {{-- TABEL --}}
        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[950px] border-collapse text-sm">

                <thead class="bg-[#f4f6f3] text-xs uppercase tracking-wide text-[#304c3f]">
                    <tr>
                        <th class="px-4 py-4 text-left font-bold">No</th>
                        <th class="px-4 py-4 text-left font-bold">Nama File</th>
                        <th class="px-4 py-4 text-left font-bold">Departemen</th>
                        <th class="px-4 py-4 text-left font-bold">Jabatan</th>
                        <th class="px-4 py-4 text-center font-bold">Jumlah Soal</th>
                        <th class="px-4 py-4 text-left font-bold">Tanggal Upload</th>
                        <th class="px-4 py-4 text-center font-bold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e8ece8]">
                    @forelse ($uploads as $upload)
                        <tr class="transition-colors hover:bg-[#fafbf9]">

                            <td class="whitespace-nowrap px-4 py-4 text-gray-600">
                                {{ $uploads->firstItem() + $loop->index }}
                            </td>

                            <td class="px-4 py-4">
                                <span class="break-words font-semibold text-gray-800">
                                    {{ $upload->nama_file_tampilan }}
                                </span>
                            </td>

                            <td class="px-4 py-4 text-gray-700">
                                {{ $upload->departemen?->nama_departemen ?? 'Belum ditentukan' }}
                            </td>

                            <td class="px-4 py-4 text-gray-700">
                                <p>{{ $upload->jabatan?->nama_jabatan ?? '-' }}</p>

                                @if ($upload->jabatan?->tipe_jabatan === 'operasional')
                                    <p class="mt-1 text-xs text-gray-500">
                                        Level {{ $upload->jabatan->level_jabatan }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-center">
                                <span class="font-semibold text-[#304c3f]">
                                    {{ $upload->soals_count }} Soal
                                </span>
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-gray-600">
                                {{ $upload->created_at?->format('d/m/Y H:i') ?? '-' }}
                            </td>

                            <td class="px-4 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <a href="{{ route('hrd.soal.upload.show', $upload) }}"
                                       class="inline-flex h-10 min-w-[92px]
                                              items-center justify-center rounded-lg
                                              border border-[#c9d4df] bg-white px-4
                                              text-sm font-semibold text-[#304c3f]
                                              transition-colors duration-200
                                              hover:border-[#4c7b58]
                                              hover:bg-[#4c7b58] hover:text-white">
                                        Detail
                                    </a>

                                    <form method="POST"
                                          action="{{ route('hrd.soal.upload.destroy', $upload) }}"
                                          onsubmit="return confirm('Hapus file ini beserta {{ $upload->soals_count }} soal di dalamnya?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex h-10 min-w-[92px]
                                                       items-center justify-center rounded-lg
                                                       border border-red-300 bg-white px-4
                                                       text-sm font-semibold text-red-700
                                                       transition-colors duration-200
                                                       hover:border-red-700 hover:bg-red-700
                                                       hover:text-white">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">

                                @if ($filterAktif)
                                    <p class="text-sm font-semibold text-gray-700">
                                        Bank soal tidak ditemukan.
                                    </p>
                                    <p class="mt-2 text-sm text-gray-500">
                                        Tidak ada bank soal yang sesuai dengan filter.
                                    </p>
                                    <a href="{{ route('hrd.soal.index') }}"
                                       class="mt-3 inline-block text-sm font-semibold
                                              text-[#4c7b58] hover:underline">
                                        Tampilkan semua bank soal
                                    </a>
                                @else
                                    <p class="text-sm font-semibold text-gray-600">
                                        Belum ada bank soal yang diunggah.
                                    </p>
                                    <a href="{{ route('hrd.soal.upload') }}"
                                       class="mt-2 inline-block text-sm font-semibold
                                              text-[#4c7b58] hover:underline">
                                        Upload bank soal sekarang
                                    </a>
                                @endif

                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- PAGINATION --}}
        @if ($uploads->hasPages())
            <div class="border-t border-[#e0e5df] px-5 py-4">
                {{ $uploads->links() }}
            </div>
        @endif

    </section>
</div>

{{-- DROPDOWN JABATAN DINAMIS --}}
<script>
document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('filterBankSoal');
    const departemenSelect = document.getElementById('filterDepartemen');
    const jabatanSelect = document.getElementById('filterJabatan');

    if (!form || !departemenSelect || !jabatanSelect) {
        return;
    }

    const daftarJabatan =
        {{ \Illuminate\Support\Js::from($jabatanFilters) }};

    const jabatanAwal =
        @json((string) ($jabatanTerpilih ?? ''));

    function perbaruiPilihanJabatan(jabatanDipilih = '') {

        const departemenId = departemenSelect.value;

        jabatanSelect.innerHTML = '';

        const semua = document.createElement('option');
        semua.value = '';
        semua.textContent = 'Semua Jabatan';
        jabatanSelect.appendChild(semua);

        const idDitampilkan = new Set();

        daftarJabatan.forEach(function (jabatan) {

            if (
                departemenId !== '' &&
                String(jabatan.departemen_id) !== departemenId
            ) {
                return;
            }

            const id = String(jabatan.id);

            if (idDitampilkan.has(id)) {
                return;
            }

            idDitampilkan.add(id);

            const pilihan = document.createElement('option');
            pilihan.value = id;

            let nama = jabatan.nama_jabatan;

            if (
                jabatan.tipe_jabatan === 'operasional' &&
                Number(jabatan.level_jabatan) > 0 &&
                !/level\s*\d+/i.test(nama)
            ) {
                nama += ' - Level ' + jabatan.level_jabatan;
            }

            pilihan.textContent = nama;
            jabatanSelect.appendChild(pilihan);
        });

        const tersedia = Array.from(jabatanSelect.options)
            .some(option => option.value === jabatanDipilih);

        jabatanSelect.value = tersedia ? jabatanDipilih : '';
    }

    // Pertahankan pilihan jabatan saat halaman dimuat.
    perbaruiPilihanJabatan(jabatanAwal);

    // Departemen berubah, jabatan sebelumnya direset.
    departemenSelect.addEventListener('change', function () {
        perbaruiPilihanJabatan('');
        form.requestSubmit();
    });

    // Jabatan berubah, filter langsung dijalankan.
    jabatanSelect.addEventListener('change', function () {
        form.requestSubmit();
    });

});
</script>

@endsection
