
@extends('layouts.hrd')

@section('title', 'Manajemen Karyawan')
@section('page_title', 'Manajemen Karyawan')

@section('content')

<div class="w-full max-w-none">

    {{-- ======================================
         HEADER
    ====================================== --}}
    <div class="mb-5 flex flex-wrap items-center justify-between gap-4">

        <div>
            <h1 class="mb-1 text-2xl font-bold text-[#214B38]">
                Manajemen Karyawan
            </h1>

            <p class="text-[14.5px] text-gray-600">
                Mengelola data karyawan perusahaan.
            </p>
        </div>

        {{-- TOMBOL TAMBAH - HIJAU --}}
        <a
            href="{{ route('hrd.karyawan.create') }}"
            class="inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-[#438452] bg-[#438452] px-[18px] py-[11px] text-[14.5px] font-semibold leading-tight text-white no-underline transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42] hover:text-white"
        >
            + Tambah Karyawan
        </a>

    </div>

    {{-- ======================================
         PESAN BERHASIL
    ====================================== --}}
    @if(session('success'))

        <div
            role="status"
            class="mb-5 rounded-lg border border-[#D1DBD4] border-l-4 border-l-[#438452] bg-[#F5F6EF] px-4 py-3 text-[14.5px] font-medium text-[#214B38]"
        >
            {{ session('success') }}
        </div>

    @endif

    {{-- ======================================
         FILTER KARYAWAN
    ====================================== --}}
    <div class="mb-5 rounded-xl border border-[#E2E8E4] bg-white px-4 py-[18px] sm:px-[22px]">

        <form
            method="GET"
            action="{{ route('hrd.karyawan.index') }}"
            class="flex flex-wrap items-center gap-3"
        >

            {{-- PENCARIAN --}}
            <input
                type="text"
                name="search"
                placeholder="Cari nama atau NIK..."
                value="{{ request('search') }}"
                class="h-11 min-w-0 flex-[1_1_280px] rounded-lg border border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-2 focus:ring-[#438452]/20"
            >

            {{-- FILTER DEPARTEMEN --}}
            <select
                name="departemen_id"
                class="h-11 min-w-[200px] rounded-lg border border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-gray-900 outline-none transition-colors focus:border-[#438452] focus:ring-2 focus:ring-[#438452]/20 max-sm:w-full max-sm:min-w-0"
            >
                <option value="">
                    Semua Departemen
                </option>

                @foreach($departemens as $departemen)
                    <option
                        value="{{ $departemen->id }}"
                        {{ request('departemen_id') == $departemen->id ? 'selected' : '' }}
                    >
                        {{ $departemen->nama_departemen }}
                    </option>
                @endforeach
            </select>

            {{-- FILTER STATUS --}}
            <select
                name="status"
                id="filterStatus"
                class="h-11 min-w-[200px] rounded-lg border px-3.5 text-[14.5px] outline-none transition-colors focus:border-[#438452] focus:ring-2 focus:ring-[#438452]/20 max-sm:w-full max-sm:min-w-0
                    {{ request('status') === 'aktif'
                        ? 'border-[#438452] bg-[#F5F6EF] font-semibold text-[#214B38]'
                        : (request('status') === 'nonaktif'
                            ? 'border-red-200 bg-red-50 font-semibold text-red-800'
                            : 'border-[#CBD5E1] bg-white text-gray-900') }}"
            >
                <option value="">
                    Semua Status
                </option>

                <option
                    value="aktif"
                    {{ request('status') === 'aktif' ? 'selected' : '' }}
                >
                    Aktif
                </option>

                <option
                    value="nonaktif"
                    {{ request('status') === 'nonaktif' ? 'selected' : '' }}
                >
                    Nonaktif
                </option>
            </select>

            {{-- TOMBOL FILTER - HIJAU --}}
            <button
                type="submit"
                class="inline-flex h-11 cursor-pointer items-center justify-center rounded-lg border border-[#438452] bg-[#438452] px-[18px] text-[14.5px] font-semibold text-white transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42]"
            >
                Filter
            </button>

            {{-- TOMBOL RESET - AKSEN HIJAU --}}
            @if(
                request()->filled('search') ||
                request()->filled('departemen_id') ||
                request()->filled('status')
            )
                <a
                    href="{{ route('hrd.karyawan.index') }}"
                    class="inline-flex h-11 items-center justify-center rounded-lg border border-[#438452] bg-white px-[18px] text-[14.5px] font-semibold text-[#214B38] no-underline transition-colors duration-200 hover:bg-[#F5F6EF] hover:text-[#214B38]"
                >
                    Reset
                </a>
            @endif

        </form>

    </div>

    {{-- ======================================
         TABEL KARYAWAN
    ====================================== --}}
    <div class="w-full overflow-x-auto rounded-xl border border-[#E2E8E4] bg-white">

        <table class="w-full min-w-[960px] border-collapse text-left">

            <thead>
                <tr class="border-b border-[#D8E0DA] bg-[#F5F6EF]">

                    <th class="w-16 px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        No
                    </th>

                    <th class="px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        NIK
                    </th>

                    <th class="px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Nama
                    </th>

                    <th class="px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        PT/Perusahaan
                    </th>

                    <th class="px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Departemen
                    </th>

                    <th class="px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Jabatan
                    </th>

                    <th class="px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Status
                    </th>

                    <th class="w-[220px] px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Aksi
                    </th>

                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($karyawans as $karyawan)

                    <tr class="transition-colors duration-150 hover:bg-[#F5F6EF]">

                        {{-- NOMOR --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">
                            {{ $karyawans->firstItem() + $loop->index }}
                        </td>

                        {{-- NIK --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">
                            {{ $karyawan->nik }}
                        </td>

                        {{-- NAMA --}}
                        <td class="px-4 py-3.5 text-[14.5px] font-bold text-gray-800">
                            {{ $karyawan->nama }}
                        </td>

                        {{-- PT / PERUSAHAAN --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">
                            {{ $karyawan->pt ?: '-' }}
                        </td>

                        {{-- DEPARTEMEN --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">
                            {{ $karyawan->departemen->nama_departemen }}
                        </td>

                        {{-- JABATAN --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">
                            {{ $karyawan->jabatan->nama_jabatan }}
                        </td>

                        {{-- STATUS --}}
                        <td class="px-4 py-3.5">

                            @if($karyawan->status === 'aktif')

                                {{-- STATUS AKTIF - HIJAU --}}
                                <span class="inline-flex whitespace-nowrap rounded-md border border-[#438452] bg-[#438452] px-3 py-1 text-[12.5px] font-bold leading-tight text-white">
                                    Aktif
                                </span>

                            @elseif($karyawan->status === 'nonaktif')

                                <span class="inline-flex whitespace-nowrap rounded-md border border-red-800 bg-red-800 px-3 py-1 text-[12.5px] font-bold leading-tight text-white">
                                    Nonaktif
                                </span>

                            @else

                                <span class="inline-flex whitespace-nowrap rounded-md border border-gray-300 bg-gray-100 px-3 py-1 text-[12.5px] font-bold leading-tight text-gray-700">
                                    {{ ucfirst($karyawan->status) }}
                                </span>

                            @endif

                        </td>

                        {{-- AKSI --}}
                        <td class="px-4 py-3.5">

                            <div class="inline-flex items-center gap-2">

                                {{-- DETAIL - AKSEN HIJAU --}}
                                <a
                                    href="{{ route('hrd.karyawan.show', $karyawan) }}"
                                    class="inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-[#438452] bg-[#F5F6EF] px-[13px] py-[7px] text-[13.5px] font-bold leading-tight text-[#214B38] no-underline transition-colors duration-200 hover:bg-[#438452] hover:text-white"
                                >
                                    Detail
                                </a>

                                {{-- EDIT - KUNING --}}
                                <a
                                    href="{{ route('hrd.karyawan.edit', $karyawan) }}"
                                    class="inline-flex items-center justify-center whitespace-nowrap rounded-lg border border-[#E8C94E] bg-[#E8C94E] px-[13px] py-[7px] text-[13.5px] font-bold leading-tight text-[#214B38] no-underline transition-colors duration-200 hover:border-[#D4B83B] hover:bg-[#D4B83B] hover:text-[#214B38]"
                                >
                                    Edit
                                </a>

                                {{-- HAPUS - TETAP MERAH --}}
                                <form
                                    action="{{ route('hrd.karyawan.destroy', $karyawan) }}"
                                    method="POST"
                                    class="inline"
                                    onsubmit="return confirm('Hapus karyawan ini beserta akun login, hasil assessment, dan seluruh riwayat terkait? Tindakan ini tidak dapat dibatalkan.')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-red-200 bg-white px-[13px] py-[7px] text-[13.5px] font-bold leading-tight text-red-800 transition-colors duration-200 hover:border-red-800 hover:bg-red-800 hover:text-white"
                                    >
                                        Hapus
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="8"
                            class="px-4 py-9 text-center text-[14.5px] text-gray-500"
                        >
                            Belum ada data karyawan.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

    {{-- ======================================
         PAGINATION
    ====================================== --}}
    <div class="mt-[18px]">
        {{ $karyawans->links() }}
    </div>

</div>

{{-- ======================================
     SCRIPT FILTER STATUS
====================================== --}}
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const el = document.getElementById('filterStatus');

        if (!el) return;

        const statusClasses = [
            'border-[#438452]',
            'bg-[#F5F6EF]',
            'font-semibold',
            'text-[#214B38]',
            'border-red-200',
            'bg-red-50',
            'text-red-800',
            'border-[#CBD5E1]',
            'bg-white',
            'text-gray-900'
        ];

        function syncStatusClass() {
            el.classList.remove(...statusClasses);

            if (el.value === 'aktif') {
                el.classList.add(
                    'border-[#438452]',
                    'bg-[#F5F6EF]',
                    'font-semibold',
                    'text-[#214B38]'
                );
            } else if (el.value === 'nonaktif') {
                el.classList.add(
                    'border-red-200',
                    'bg-red-50',
                    'font-semibold',
                    'text-red-800'
                );
            } else {
                el.classList.add(
                    'border-[#CBD5E1]',
                    'bg-white',
                    'text-gray-900'
                );
            }
        }

        el.addEventListener('change', syncStatusClass);
        syncStatusClass();
    });
</script>

@endsection
