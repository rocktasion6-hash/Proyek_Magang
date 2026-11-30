
@extends('layouts.hrd')

@section('title', 'Pemindahan Jabatan')
@section('page_title', 'Pemindahan Jabatan')

@section('content')

<div class="w-full min-w-0 space-y-5">

    {{-- HEADER --}}
    <section class="rounded-2xl border border-[#d9e2db] bg-white p-6 sm:p-8">
        <div class="flex flex-col gap-4 sm:flex-row sm:items-start sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-[#304c3f]">
                    Pemindahan Jabatan
                </h1>

                <p class="mt-2 text-sm text-gray-500">
                    Manajemen proses pengajuan dan persetujuan
                    pemindahan jabatan karyawan.
                </p>
            </div>

            <a
                href="{{ route('hrd.pemindahan-jabatan.create') }}"
                class="inline-flex h-11 shrink-0 items-center justify-center
                       self-start rounded-lg bg-[#4c7b58] px-5
                       text-sm font-semibold text-white
                       transition-colors duration-200 hover:bg-[#304c3f]"
            >
                Buat Pengajuan
            </a>
        </div>

        <div class="mt-6 border-t border-[#e3e8e3]"></div>
    </section>

    {{-- NOTIFIKASI --}}
    @if (session('success'))
        <div class="rounded-lg border border-[#d3e3d6] bg-[#f0f6f1] px-5 py-4">
            <p class="text-sm font-medium text-[#304c3f]">
                {{ session('success') }}
            </p>
        </div>
    @endif

    @if (session('error'))
        <div class="rounded-lg border border-red-200 bg-red-50 px-5 py-4">
            <p class="text-sm font-medium text-red-700">
                {{ session('error') }}
            </p>
        </div>
    @endif

    {{-- FILTER --}}
    <section class="rounded-xl border border-[#e0e5df] bg-white p-5">

        <div class="mb-5 overflow-hidden rounded-lg bg-[#f4f6f3]">
            <div class="rounded-l-md border-l-[5px] border-[#4c7b58] px-5 py-3">
                <h2 class="text-base font-bold text-[#304c3f]">
                    Filter Pengajuan
                </h2>
            </div>
        </div>

        <form
            method="GET"
            action="{{ route('hrd.pemindahan-jabatan.index') }}"
            class="flex flex-col gap-4 md:flex-row md:items-end"
        >
            <div class="w-full md:max-w-sm">
                <label
                    for="search"
                    class="mb-2 block text-sm font-semibold text-[#304c3f]"
                >
                    Cari Karyawan
                </label>

                <input
                    id="search"
                    type="text"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Cari nama atau NIK..."
                    class="h-11 w-full rounded-lg border border-[#d9e2db]
                           bg-white px-4 text-sm text-gray-700 outline-none
                           placeholder:text-gray-400
                           focus:border-[#4c7b58]
                           focus:ring-2 focus:ring-[#dce8df]"
                >
            </div>

            <div class="w-full md:w-52">
                <label
                    for="status"
                    class="mb-2 block text-sm font-semibold text-[#304c3f]"
                >
                    Status Pengajuan
                </label>

                <select
                    id="status"
                    name="status"
                    class="h-11 w-full rounded-lg border border-[#d9e2db]
                           bg-white px-4 text-sm text-gray-700 outline-none
                           focus:border-[#4c7b58]
                           focus:ring-2 focus:ring-[#dce8df]"
                >
                    <option value="">Semua Status</option>
                    <option value="diajukan" @selected(request('status') === 'diajukan')>
                        Diajukan
                    </option>
                    <option value="diproses" @selected(request('status') === 'diproses')>
                        Diproses
                    </option>
                    <option value="disetujui" @selected(request('status') === 'disetujui')>
                        Disetujui
                    </option>
                    <option value="ditolak" @selected(request('status') === 'ditolak')>
                        Ditolak
                    </option>
                </select>
            </div>

            <div class="flex items-center gap-2">
                <button
                    type="submit"
                    class="inline-flex h-11 min-w-[96px] items-center justify-center
                           rounded-lg bg-[#4c7b58] px-5 text-sm font-semibold
                           text-white transition-colors hover:bg-[#304c3f]"
                >
                    Filter
                </button>

                <a
                    href="{{ route('hrd.pemindahan-jabatan.index') }}"
                    class="inline-flex h-11 min-w-[96px] items-center justify-center
                           rounded-lg border border-[#c9d4df] bg-white px-5
                           text-sm font-semibold text-[#304c3f]
                           transition-colors hover:border-[#4c7b58]
                           hover:bg-[#4c7b58] hover:text-white"
                >
                    Reset
                </a>
            </div>
        </form>
    </section>

    {{-- DAFTAR PENGAJUAN --}}
    <section class="w-full min-w-0 overflow-hidden rounded-xl
                    border border-[#e0e5df] bg-white">

        <div class="p-5">
            <div class="overflow-hidden rounded-lg bg-[#f4f6f3]">
                <div class="rounded-l-md border-l-[5px] border-[#4c7b58] px-5 py-3">
                    <h2 class="text-base font-bold text-[#304c3f]">
                        Daftar Pengajuan Pemindahan Jabatan
                    </h2>
                </div>
            </div>

            <p class="mt-3 text-sm text-gray-500">
                Informasi jabatan asal, jabatan tujuan, nilai assessment,
                dan status pengajuan pemindahan jabatan.
            </p>
        </div>

        <div class="w-full overflow-x-auto">
            <table class="w-full min-w-[1050px] border-collapse text-sm">

                <thead class="bg-[#f4f6f3]">
                    <tr class="text-xs uppercase tracking-wide text-[#304c3f]">
                        <th class="w-16 px-4 py-4 text-left font-bold">No</th>
                        <th class="px-4 py-4 text-left font-bold">Karyawan</th>
                        <th class="px-4 py-4 text-left font-bold">Jabatan Asal</th>
                        <th class="px-4 py-4 text-left font-bold">Jabatan Tujuan</th>
                        <th class="px-4 py-4 text-center font-bold">Nilai Assessment</th>
                        <th class="px-4 py-4 text-center font-bold">Status</th>
                        <th class="px-4 py-4 text-left font-bold">Tanggal</th>
                        <th class="px-4 py-4 text-center font-bold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e8ece8]">
                    @forelse ($pengajuans as $pengajuan)
                        <tr class="transition-colors hover:bg-[#fafbf9]">

                            <td class="px-4 py-4 align-middle text-gray-600">
                                {{ $pengajuans->firstItem() + $loop->index }}.
                            </td>

                            <td class="px-4 py-4 align-middle">
                                <p class="font-semibold text-gray-800">
                                    {{ $pengajuan->karyawan?->nama ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    {{ $pengajuan->karyawan?->nik ?? '-' }}
                                </p>
                            </td>

                            <td class="px-4 py-4 align-middle text-gray-700">
                                {{ $pengajuan->jabatanAsal?->nama_jabatan ?? '-' }}
                            </td>

                            <td class="px-4 py-4 align-middle text-gray-700">
                                {{ $pengajuan->jabatanTujuan?->nama_jabatan ?? '-' }}
                            </td>

                            <td class="px-4 py-4 text-center align-middle">
                                @if ($pengajuan->hasilAssessment)
                                    <span class="font-bold text-[#304c3f]">
                                        {{ number_format($pengajuan->hasilAssessment->nilai_akhir, 2) }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>

                            <td class="px-4 py-4 text-center align-middle">
                                @if ($pengajuan->status === 'diajukan')
                                    <span class="inline-flex min-w-[100px] justify-center
                                                 rounded-lg border border-[#f2e3ab]
                                                 bg-[#fff8e6] px-3 py-2
                                                 text-xs font-semibold text-[#927018]">
                                        Diajukan
                                    </span>
                                @elseif ($pengajuan->status === 'diproses')
                                    <span class="inline-flex min-w-[100px] justify-center
                                                 rounded-lg border border-blue-200
                                                 bg-blue-50 px-3 py-2
                                                 text-xs font-semibold text-blue-700">
                                        Diproses
                                    </span>
                                @elseif ($pengajuan->status === 'disetujui')
                                    <span class="inline-flex min-w-[100px] justify-center
                                                 rounded-lg bg-[#4c7b58] px-3 py-2
                                                 text-xs font-semibold text-white">
                                        Disetujui
                                    </span>
                                @elseif ($pengajuan->status === 'ditolak')
                                    <span class="inline-flex min-w-[100px] justify-center
                                                 rounded-lg border border-red-200
                                                 bg-red-50 px-3 py-2
                                                 text-xs font-semibold text-red-700">
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex min-w-[100px] justify-center
                                                 rounded-lg bg-gray-100 px-3 py-2
                                                 text-xs font-semibold text-gray-600">
                                        {{ ucwords(str_replace('_', ' ', $pengajuan->status ?? '-')) }}
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 align-middle text-gray-600">
                                {{ $pengajuan->tanggal_pengajuan
                                    ? \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->format('d M Y')
                                    : '-' }}
                            </td>

                            <td class="px-4 py-4 text-center align-middle">
                                <a
                                    href="{{ route('hrd.pemindahan-jabatan.show', $pengajuan) }}"
                                    class="inline-flex h-10 min-w-[90px] items-center
                                           justify-center rounded-lg border border-[#c9d4df]
                                           bg-white px-4 text-sm font-semibold text-[#304c3f]
                                           transition-colors hover:border-[#4c7b58]
                                           hover:bg-[#4c7b58] hover:text-white"
                                >
                                    Detail
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-6 py-14 text-center">
                                <p class="text-sm font-semibold text-gray-600">
                                    Belum ada pengajuan pemindahan jabatan.
                                </p>
                                <p class="mt-2 text-xs text-gray-400">
                                    Pengajuan yang dibuat akan ditampilkan pada tabel ini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if ($pengajuans->hasPages())
            <div class="border-t border-[#e8ece8] px-5 py-4">
                {{ $pengajuans->withQueryString()->links() }}
            </div>
        @endif

    </section>
</div>

@endsection
