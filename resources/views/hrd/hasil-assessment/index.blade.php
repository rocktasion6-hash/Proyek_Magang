
@extends('layouts.hrd')

@section('title', 'Hasil Penilaian')
@section('page_title', 'Hasil Penilaian')

@section('content')

@php
    $dataHalaman = $hasilAssessments->getCollection();
    $totalHasil = $dataHalaman->count();
    $totalLulus = $dataHalaman->where('status', 'lulus')->count();
    $totalTidakLulus = $dataHalaman->where('status', 'tidak_lulus')->count();
@endphp

<div class="w-full min-w-0 space-y-5">

    {{-- HEADER --}}
    <div>
        <h1 class="text-2xl font-bold text-[#304c3f]">
            Hasil Penilaian
        </h1>
        <p class="mt-1 text-sm text-gray-500">
            Pantau hasil ujian, nilai, dan status kelulusan karyawan.
        </p>
    </div>

    {{-- REKAP --}}
    <section class="w-full min-w-0 rounded-xl border
                    border-[#e0e5df] bg-white p-5">

        <div class="mb-5 rounded-l-md rounded-r-lg
                    border-l-[5px] border-[#4c7b58]
                    bg-[#f4f6f3] px-5 py-3">
            <h2 class="text-base font-bold text-[#304c3f]">
                Rekap Hasil Penilaian
            </h2>
        </div>

        <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

            <div class="rounded-lg border border-[#e0e5df]
                        bg-[#fafbf9] p-5">
                <p class="text-xs font-semibold uppercase text-gray-500">
                    Total Hasil Ditampilkan
                </p>
                <p class="mt-3 text-3xl font-bold text-[#304c3f]">
                    {{ $totalHasil }}
                </p>
                <p class="mt-1 text-xs text-gray-500">
                    Hasil pada halaman ini
                </p>
            </div>

            <div class="rounded-lg border border-[#e0e5df]
                        bg-[#fafbf9] p-5">
                <p class="text-xs font-semibold uppercase text-gray-500">
                    Lulus
                </p>
                <p class="mt-3 text-3xl font-bold text-[#4c7b58]">
                    {{ $totalLulus }}
                </p>
                <p class="mt-1 text-xs text-gray-500">
                    Hasil pada halaman ini
                </p>
            </div>

            <div class="rounded-lg border border-[#e0e5df]
                        bg-[#fafbf9] p-5">
                <p class="text-xs font-semibold uppercase text-gray-500">
                    Tidak Lulus
                </p>
                <p class="mt-3 text-3xl font-bold text-red-600">
                    {{ $totalTidakLulus }}
                </p>
                <p class="mt-1 text-xs text-gray-500">
                    Hasil pada halaman ini
                </p>
            </div>

        </div>
    </section>

    {{-- FILTER --}}
    <section class="w-full min-w-0 rounded-xl border
                    border-[#e0e5df] bg-white">

        <div class="border-b border-[#e0e5df] px-5 py-4">
            <h2 class="text-base font-bold text-[#304c3f]">
                Filter Data
            </h2>
            <p class="mt-1 text-xs text-gray-500">
                Cari berdasarkan nama, NIK, atau status kelulusan.
            </p>
        </div>

        <form method="GET"
              action="{{ route('hrd.hasil-assessment.index') }}">

            <div class="grid grid-cols-1 items-end gap-3
                        p-5 md:grid-cols-12">

                <div class="min-w-0 md:col-span-6">
                    <label for="search"
                           class="mb-2 block text-xs font-semibold text-[#304c3f]">
                        Cari Karyawan
                    </label>

                    <input id="search"
                           name="search"
                           type="text"
                           value="{{ request('search') }}"
                           placeholder="Cari nama atau NIK..."
                           class="block h-11 w-full min-w-0 rounded-lg
                                  border border-[#dfe5df] bg-white px-3
                                  text-sm text-gray-800 outline-none
                                  focus:border-[#4c7b58]
                                  focus:ring-2 focus:ring-[#dce8df]">
                </div>

                <div class="min-w-0 md:col-span-3">
                    <label for="status"
                           class="mb-2 block text-xs font-semibold text-[#304c3f]">
                        Status Kelulusan
                    </label>

                    <select id="status"
                            name="status"
                            class="block h-11 w-full min-w-0 rounded-lg
                                   border border-[#dfe5df] bg-white px-3
                                   text-sm text-gray-800 outline-none
                                   focus:border-[#4c7b58]
                                   focus:ring-2 focus:ring-[#dce8df]">
                        <option value="">Semua Status</option>

                        <option value="lulus"
                            @selected(request('status') === 'lulus')>
                            Lulus
                        </option>

                        <option value="tidak_lulus"
                            @selected(request('status') === 'tidak_lulus')>
                            Tidak Lulus
                        </option>
                    </select>
                </div>

                <div class="min-w-0 md:col-span-3">
                    <div class="flex w-full items-center gap-2">

                        <button type="submit"
                                class="inline-flex h-11 min-w-0 flex-1
                                       items-center justify-center rounded-lg
                                       bg-[#4c7b58] px-3 text-sm font-semibold
                                       text-white transition-colors
                                       hover:bg-[#3e6749]">
                            Filter
                        </button>

                        <a href="{{ route('hrd.hasil-assessment.index') }}"
                           class="inline-flex h-11 min-w-0 flex-1
                                  items-center justify-center rounded-lg
                                  border border-[#dfe5df] bg-white px-3
                                  text-sm font-semibold text-[#304c3f]
                                  transition-colors hover:bg-[#f4f6f3]">
                            Reset
                        </a>

                    </div>
                </div>

            </div>
        </form>
    </section>

    {{-- DAFTAR HASIL --}}
    <section class="w-full min-w-0 overflow-hidden rounded-xl
                    border border-[#e0e5df] bg-white">

        <div class="flex items-center justify-between gap-3
                    border-b border-[#e0e5df] px-5 py-4">

            <div>
                <h2 class="text-base font-bold text-[#304c3f]">
                    Daftar Hasil Penilaian
                </h2>

                <p class="mt-1 text-xs text-gray-500">
                    Data hasil assessment karyawan.
                </p>
            </div>

            <span class="rounded-md bg-[#e8eee9] px-3 py-1.5
                         text-xs font-bold text-[#304c3f]">
                {{ $hasilAssessments->total() }} Data
            </span>
        </div>

        <div class="w-full min-w-0 overflow-x-auto">
            <table class="w-full min-w-[1050px] border-collapse text-sm">

                <thead class="bg-[#f4f6f3] text-xs uppercase
                              tracking-wide text-[#304c3f]">
                    <tr>
                        <th class="px-4 py-4 text-left font-bold">No</th>
                        <th class="px-4 py-4 text-left font-bold">Karyawan</th>
                        <th class="px-4 py-4 text-left font-bold">Assessment</th>
                        <th class="px-4 py-4 text-left font-bold">Jabatan</th>
                        <th class="px-4 py-4 text-center font-bold">Nilai</th>
                        <th class="px-4 py-4 text-center font-bold">Standar</th>
                        <th class="px-4 py-4 text-center font-bold">Status</th>
                        <th class="px-4 py-4 text-left font-bold">Tanggal Ujian</th>
                        <th class="px-4 py-4 text-center font-bold">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#e8ece8]">

                    @forelse ($hasilAssessments as $index => $hasil)

                        @php
                            $peserta = $hasil->assessmentPeserta;
                            $karyawan = $peserta?->karyawan;
                            $assessment = $peserta?->assessment;
                            $isLulus = $hasil->status === 'lulus';
                        @endphp

                        <tr class="transition-colors hover:bg-[#fafbf9]">

                            <td class="whitespace-nowrap px-4 py-4 text-gray-600">
                                {{ $hasilAssessments->firstItem() + $index }}
                            </td>

                            <td class="px-4 py-4">
                                <p class="font-semibold text-gray-800">
                                    {{ $karyawan?->nama ?? '-' }}
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    NIK: {{ $karyawan?->nik ?? '-' }}
                                </p>
                            </td>

                            <td class="px-4 py-4">
                                <p class="min-w-[150px] font-semibold text-gray-800">
                                    {{ $assessment?->nama_assessment ?? '-' }}
                                </p>
                            </td>

                            <td class="px-4 py-4 text-gray-700">
                                {{ $assessment?->jabatan?->nama_jabatan ?? '-' }}
                            </td>

                            <td class="px-4 py-4 text-center">
                                <span class="font-bold
                                    {{ $isLulus ? 'text-[#4c7b58]' : 'text-red-600' }}">
                                    {{ number_format($hasil->nilai_akhir, 2) }}
                                </span>
                            </td>

                            <td class="px-4 py-4 text-center text-gray-700">
                                {{ number_format($hasil->standar_nilai, 2) }}
                            </td>

                            <td class="px-4 py-4 text-center">
                                @if ($isLulus)
                                    <span class="inline-flex items-center justify-center
                                                 rounded-md bg-[#4c7b58]
                                                 px-3 py-1.5 text-xs font-semibold text-white">
                                        Lulus
                                    </span>
                                @else
                                    <span class="inline-flex items-center justify-center
                                                 rounded-md border border-red-200
                                                 bg-red-50 px-3 py-1.5
                                                 text-xs font-semibold text-red-700">
                                        Tidak Lulus
                                    </span>
                                @endif
                            </td>

                            <td class="whitespace-nowrap px-4 py-4 text-gray-600">
                                {{ $hasil->tanggal_ujian?->format('d M Y H:i') ?? '-' }}
                            </td>

                            <td class="px-4 py-4 text-center">

                                <a href="{{ route('hrd.hasil-assessment.show', $hasil) }}"
                                   class="inline-flex h-10 min-w-[92px]
                                          items-center justify-center rounded-lg
                                          border border-[#c9d4df] bg-white px-4
                                          text-sm font-semibold text-[#304c3f]
                                          transition-colors duration-200
                                          hover:border-[#4c7b58] hover:bg-[#4c7b58]
                                          hover:text-white">
                                    Detail
                                </a>

                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="9" class="px-6 py-12 text-center">
                                <p class="text-sm font-semibold text-gray-600">
                                    Belum ada hasil penilaian.
                                </p>
                                <p class="mt-1 text-xs text-gray-400">
                                    Data hasil assessment akan muncul di sini.
                                </p>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if ($hasilAssessments->hasPages())
            <div class="border-t border-[#e0e5df] px-5 py-4">
                {{ $hasilAssessments->withQueryString()->links() }}
            </div>
        @endif

    </section>

</div>

@endsection
