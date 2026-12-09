@extends('layouts.hrd')

@section('title', 'Manajemen Departemen')
@section('page_title')
    <h1 class="leading-tight">Manajemen Departemen</h1>
    <p class="mt-1 text-xs font-normal leading-snug text-gray-600">Mengelola data departemen perusahaan.</p>
@endsection

@section('content')

@php
    $isPaginator = method_exists($departemens, 'firstItem');
    $totalData = $isPaginator ? $departemens->total() : $departemens->count();

    $firstNum = $isPaginator
        ? ($departemens->firstItem() ?? 0)
        : ($totalData > 0 ? 1 : 0);

    $lastNum = $isPaginator
        ? ($departemens->lastItem() ?? 0)
        : $totalData;
@endphp

<div id="daftar-departemen" class="w-full max-w-none">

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
         FILTER PENCARIAN
    ====================================== --}}
    <section class="overflow-hidden rounded-xl border border-[#E2E8E4] bg-white">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#E2E8E4] px-5 py-4">
        <h2 class="text-base font-bold text-[#304c3f]">Daftar Departemen</h2>

        <form
            method="GET"
            action="{{ route('hrd.departemen.index') }}"
            class="flex min-w-0 flex-wrap items-center gap-2 max-sm:w-full"
        >

            {{-- INPUT PENCARIAN --}}
            <input
                type="text"
                name="search" aria-label="Cari nama atau deskripsi departemen"
                value="{{ request('search') }}"
                placeholder="Cari nama atau deskripsi departemen..."
                class="h-11 min-w-0 w-72 max-sm:w-full rounded-lg border border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-gray-900 outline-none transition-colors duration-200 placeholder:text-gray-400 focus:border-[#438452] focus:ring-2 focus:ring-[#438452]/20"
            >

            {{-- CARI - HIJAU --}}
            <button
                type="submit"
                class="inline-flex h-11 cursor-pointer items-center justify-center rounded-lg border border-[#438452] bg-[#438452] px-[18px] text-[14.5px] font-semibold text-white transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42]"
            >
                Cari
            </button>

            {{-- RESET - AKSEN HIJAU --}}
            @if(request()->filled('search'))

                <a
                    href="{{ route('hrd.departemen.index') }}"
                    class="inline-flex h-11 items-center justify-center rounded-lg border border-[#438452] bg-white px-[18px] text-[14.5px] font-semibold text-[#214B38] no-underline transition-colors duration-200 hover:bg-[#F5F6EF] hover:text-[#214B38]"
                >
                    Reset
                </a>

            @endif

            <span class="inline-flex items-center gap-2 px-2 text-xs text-gray-600">
                Total Departemen <strong class="rounded-md bg-[#e8ede9] px-3 py-1.5 text-[#304c3f]">{{ $totalData }}</strong>
            </span>
        </form>

    </div>

    {{-- ======================================
         TABEL DEPARTEMEN
    ====================================== --}}
    <div class="w-full overflow-x-auto">

        <table class="w-full min-w-[900px] border-collapse text-left">

            <thead>
                <tr class="border-b border-[#D8E0DA] bg-[#f4f6f3]">

                    <th class="w-16 whitespace-nowrap px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        No
                    </th>

                    <th class="w-[220px] whitespace-nowrap px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Nama Departemen
                    </th>

                    <th class="whitespace-nowrap px-4 py-3.5 text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Deskripsi
                    </th>

                    <th class="w-[195px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Jumlah Karyawan
                    </th>

                    <th class="w-[240px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-wide text-[#214B38]">
                        Aksi
                    </th>

                </tr>
            </thead>

            <tbody class="divide-y divide-gray-200">

                @forelse($departemens as $departemen)

                    <tr class="transition-colors duration-150 hover:bg-[#F5F6EF]">

                        {{-- NOMOR --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-gray-800">
                            {{ $isPaginator
                                ? ($departemens->firstItem() + $loop->index)
                                : $loop->iteration }}
                        </td>

                        {{-- NAMA DEPARTEMEN --}}
                        <td class="px-4 py-3.5 text-[14.5px] font-bold text-[#214B38]">
                            {{ $departemen->nama_departemen }}
                        </td>

                        {{-- DESKRIPSI --}}
                        <td class="px-4 py-3.5 text-[14.5px] leading-relaxed text-gray-800">
                            {{ $departemen->deskripsi ?: '-' }}
                        </td>

                        {{-- JUMLAH KARYAWAN - HIJAU --}}
                        <td class="px-4 py-3.5 text-center">

                            <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-[#438452] bg-[#438452] px-3 py-1 text-[13px] font-semibold text-white">
                                {{ $departemen->karyawans_count }} orang
                            </span>

                        </td>

                        {{-- AKSI --}}
                        <td class="px-4 py-3.5 text-center">

                            <div class="inline-flex items-center justify-center gap-2">

                                <button type="button" popovertarget="aksi-departemen-{{ $departemen->id }}"
                                        aria-label="Kelola {{ $departemen->nama_departemen }}"
                                        class="kelola-departemen inline-flex h-10 items-center gap-2 rounded-lg bg-[#4c7b58] px-3.5 text-sm font-semibold text-white hover:bg-[#3b6649]">
                                    Kelola
                                    <svg aria-hidden="true" width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="m3 6 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </button>
                                <div popover="auto" id="aksi-departemen-{{ $departemen->id }}" class="menu-departemen text-left">
                                    <a class="block rounded-md bg-[#edf3ee] px-3 py-2.5 text-sm font-semibold text-[#304c3f] hover:bg-[#e2ebe4]" href="{{ route('hrd.departemen.create') }}">Tambah Departemen</a>
                                    <a class="block rounded-md px-3 py-2.5 text-sm text-[#304c3f] hover:bg-[#edf3ee]" href="{{ route('hrd.departemen.show', $departemen) }}">Detail Departemen</a>
                                    <a class="block rounded-md px-3 py-2.5 text-sm text-[#304c3f] hover:bg-[#edf3ee]" href="{{ route('hrd.departemen.edit', $departemen) }}">Edit Departemen</a>
                                </div>

                                {{-- HAPUS - TETAP MERAH --}}
                                <form
                                    method="POST"
                                    action="{{ route('hrd.departemen.destroy', $departemen) }}"
                                    class="inline"
                                    onsubmit="return confirm('Yakin ingin menghapus departemen ini?')"
                                >
                                    @csrf
                                    @method('DELETE')

                                    <button
                                        type="submit"
                                        class="inline-flex h-10 cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-red-200 bg-white px-[13px] py-[7px] text-[13.5px] font-bold leading-tight text-red-800 transition-colors duration-200 hover:border-red-800 hover:bg-red-800 hover:text-white"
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
                            colspan="5"
                            class="px-4 py-9 text-center text-[14.5px] text-gray-500"
                        >
                            Belum ada data departemen.
                            <a href="{{ route('hrd.departemen.create') }}" class="ml-2 font-semibold text-[#3b6649] underline">Tambah Departemen</a>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>
    </section>

    {{-- ======================================
         INFORMASI DATA & PAGINATION
    ====================================== --}}
    @if($totalData > 0)

        <div class="mt-[18px] flex flex-wrap items-center justify-between gap-3 rounded-xl border border-[#E2E8E4] bg-white px-[18px] py-3.5">

            {{-- INFORMASI DATA --}}
            <div class="text-[13.5px] text-gray-600">

                Menampilkan

                <strong class="font-bold text-[#214B38]">
                    {{ $firstNum }}
                </strong>

                –

                <strong class="font-bold text-[#214B38]">
                    {{ $lastNum }}
                </strong>

                dari

                <strong class="font-bold text-[#214B38]">
                    {{ $totalData }}
                </strong>

                data departemen

            </div>

            {{-- PAGINATION --}}
            @if($isPaginator && $departemens->hasPages())

                <div class="w-full sm:w-auto">
                    {{ method_exists($departemens, 'withQueryString')
                        ? $departemens->withQueryString()->links()
                        : $departemens->links() }}
                </div>

            @endif

        </div>

    @endif

</div>

<style>
    body:has(#daftar-departemen) .topbar { height: auto; min-height: 68px; padding-block: .5rem; }
    body:has(#daftar-departemen) .hamburger-btn { flex-shrink: 0; }
    .menu-departemen {
        position: fixed; inset: auto; margin: 0; width: min(13rem, calc(100vw - 16px));
        padding: .3rem; border: 1px solid #d9e2db; border-radius: .625rem;
        background: white; box-shadow: 0 6px 18px rgb(25 49 36 / 13%); overflow-y: auto;
    }
    .kelola-departemen:has(+ :popover-open) svg { transform: rotate(180deg); }
    @media (prefers-reduced-motion: no-preference) {
        .kelola-departemen svg { transition: transform 150ms ease; }
        .menu-departemen:popover-open { animation: buka-menu-departemen 150ms ease-out; }
        @keyframes buka-menu-departemen { from { opacity: 0; transform: translateY(-4px); } }
    }
</style>
<script>
    (() => {
        let active = null;
        function positionMenu() {
            if (!active) return;
            const { button, menu } = active;
            const rect = button.getBoundingClientRect();
            const width = document.documentElement.clientWidth;
            const below = window.innerHeight - rect.bottom - 14;
            const above = below < 50 && rect.top > 64;
            menu.style.maxHeight = Math.max(0, above ? rect.top - 14 : below) + 'px';
            menu.style.left = Math.max(8, Math.min(rect.left, width - menu.offsetWidth - 8)) + 'px';
            menu.style.top = (above ? rect.top - menu.offsetHeight - 6 : rect.bottom + 6) + 'px';
        }
        document.querySelectorAll('.kelola-departemen').forEach(button => {
            const menu = document.getElementById(button.getAttribute('popovertarget'));
            menu.addEventListener('beforetoggle', event => {
                if (event.newState === 'open') {
                    active = { button, menu };
                    requestAnimationFrame(positionMenu);
                } else if (active?.menu === menu) {
                    active = null;
                }
            });
        });
        window.addEventListener('resize', positionMenu);
        window.addEventListener('scroll', positionMenu, true);
    })();
</script>
@endsection