
@extends('layouts.hrd')

@section('title', 'Bank Soal')
@section('page_title', 'Bank Soal')

@section('content')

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
                <span class="text-xs text-gray-500">Total Bank Soal</span>
                <span class="rounded-md bg-[#e8eee9] px-3 py-1.5
                             text-xs font-bold text-[#304c3f]">
                    {{ $uploads->total() }}
                </span>
            </div>
        </div>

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

                            {{-- NAMA FILE TANPA IKON --}}
                            <td class="px-4 py-4">
                                <span class="font-semibold text-gray-800 break-words">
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
                                       class="inline-flex h-10 min-w-[92px] items-center justify-center
                                              rounded-lg border border-[#c9d4df] bg-white px-4
                                              text-sm font-semibold text-[#304c3f]
                                              transition-colors duration-200
                                              hover:border-[#4c7b58] hover:bg-[#4c7b58] hover:text-white">
                                        Detail
                                    </a>

                                    <form method="POST"
                                          action="{{ route('hrd.soal.upload.destroy', $upload) }}"
                                          onsubmit="return confirm('Hapus file ini beserta {{ $upload->soals_count }} soal di dalamnya?')">
                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="inline-flex h-10 min-w-[92px] items-center justify-center
                                                       rounded-lg border border-red-300 bg-white px-4
                                                       text-sm font-semibold text-red-700
                                                       transition-colors duration-200
                                                       hover:border-red-700 hover:bg-red-700 hover:text-white">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center">
                                <p class="text-sm font-semibold text-gray-600">
                                    Belum ada bank soal yang diunggah.
                                </p>

                                <a href="{{ route('hrd.soal.upload') }}"
                                   class="mt-2 inline-block text-sm font-semibold
                                          text-[#4c7b58] hover:underline">
                                    Upload bank soal sekarang
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>

            </table>
        </div>

        @if ($uploads->hasPages())
            <div class="border-t border-[#e0e5df] px-5 py-4">
                {{ $uploads->withQueryString()->links() }}
            </div>
        @endif

    </section>
</div>

@endsection
