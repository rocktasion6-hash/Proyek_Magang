@extends('layouts.hrd')

@section('title', 'Peningkatan Skill')
@section('page_title')
    <h1 class="leading-tight">Peningkatan Skill</h1>
    <p class="mt-1 text-xs font-normal leading-snug text-gray-600">Manajemen proses peningkatan skill karyawan.</p>
@endsection

@section('content')

<div id="psPage" class="m-0 box-border w-full max-w-none">

    {{-- ======================================
         PESAN BERHASIL
    ====================================== --}}
    @if(session('success'))

        <div
            role="status"
            class="mb-5 rounded-lg border border-[#D1DBD4] border-l-4 border-l-[#438452] bg-[#F5F6EF] px-4 py-[13px] text-[14.5px] font-medium text-[#214B38]"
        >
            {{ session('success') }}
        </div>

    @endif

    {{-- ======================================
         PESAN ERROR
    ====================================== --}}
    @if(session('error'))

        <div
            role="alert"
            class="mb-5 rounded-lg border border-[#FECACA] border-l-4 border-l-[#991B1B] bg-[#FEF2F2] px-4 py-[13px] text-[14.5px] font-medium text-[#991B1B]"
        >
            {{ session('error') }}
        </div>

    @endif

    {{-- ======================================
         FILTER PENGAJUAN
    ====================================== --}}
    <section class="overflow-hidden rounded-xl border border-[#e2e8e4] bg-white">
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-[#e2e8e4] px-5 py-4">
        <h2 class="text-base font-semibold text-[#304c3f]">Daftar Pengajuan</h2>

        <form
            method="GET"
            class="flex min-w-0 flex-wrap items-center gap-2 max-sm:w-full"
        >

            {{-- INPUT PENCARIAN --}}
            <input
                type="text"
                name="search" aria-label="Cari nama atau NIK"
                placeholder="Cari nama / NIK..."
                value="{{ request('search') }}"
                class="box-border h-11 min-w-0 w-60 max-sm:w-full rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-[#111827] outline-none transition-colors duration-200 placeholder:text-[#9CA3AF] focus:border-[#438452] focus:ring-0"
            >

            {{-- FILTER STATUS --}}
            <select
                name="status" aria-label="Filter status pengajuan"
                class="box-border h-11 min-w-[200px] rounded-lg border-[1.5px] border-[#CBD5E1] bg-white px-3.5 text-[14.5px] text-[#111827] outline-none transition-colors duration-200 focus:border-[#438452] focus:ring-0 max-sm:w-full max-sm:min-w-0"
            >

                <option value="">
                    Semua Status
                </option>

                <option
                    value="diajukan"
                    {{ request('status') === 'diajukan' ? 'selected' : '' }}
                >
                    Diajukan
                </option>

                <option
                    value="diproses"
                    {{ request('status') === 'diproses' ? 'selected' : '' }}
                >
                    Diproses
                </option>

                <option
                    value="disetujui"
                    {{ request('status') === 'disetujui' ? 'selected' : '' }}
                >
                    Disetujui
                </option>

                <option
                    value="ditolak"
                    {{ request('status') === 'ditolak' ? 'selected' : '' }}
                >
                    Ditolak
                </option>

            </select>

            {{-- TOMBOL FILTER --}}
            <button
                type="submit"
                class="inline-flex box-border h-11 cursor-pointer items-center justify-center whitespace-nowrap rounded-lg border border-[#438452] bg-[#438452] px-[18px] text-[14.5px] font-semibold text-white transition-colors duration-200 hover:border-[#356C42] hover:bg-[#356C42] active:border-[#356C42] active:bg-[#356C42]"
            >
                Filter
            </button>

            @if(request()->filled('search') || request()->filled('status'))
                <a href="{{ route('hrd.peningkatan-skill.index') }}" class="inline-flex h-11 items-center rounded-lg border border-[#cbd5e1] px-4 text-sm font-semibold text-[#304c3f] hover:bg-[#f4f6f4]">Reset</a>
            @endif
            <span class="inline-flex items-center gap-2 text-xs text-gray-600">
                Total Pengajuan <strong class="rounded-md bg-[#e8ede9] px-3 py-1.5 text-[#304c3f]">{{ $pengajuans->total() }}</strong>
            </span>
        </form>

    </div>

    {{-- ======================================
         TABEL PENINGKATAN SKILL
    ====================================== --}}
    <div class="w-full overflow-x-auto">

        <table class="w-full min-w-[1000px] border-collapse text-left">

            <thead>

                <tr class="border-b border-[#D8E0DA] bg-[#F5F6EF]">

                    <th class="w-16 whitespace-nowrap px-4 py-3.5 text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        No
                    </th>

                    <th class="whitespace-nowrap px-4 py-3.5 text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        Karyawan
                    </th>

                    <th class="whitespace-nowrap px-4 py-3.5 text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        Peningkatan Jabatan
                    </th>

                    <th class="w-[165px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        Nilai Assessment
                    </th>

                    <th class="w-[140px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        Status
                    </th>

                    <th class="w-[130px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        Tanggal
                    </th>

                    <th class="w-[125px] whitespace-nowrap px-4 py-3.5 text-center text-[13px] font-bold uppercase tracking-[0.04em] text-[#214B38]">
                        Aksi
                    </th>

                </tr>

            </thead>

            <tbody class="divide-y divide-[#E5E7EB]">

                @forelse($pengajuans as $pengajuan)

                    <tr class="transition-colors duration-150 hover:bg-[#F5F6EF]">

                        {{-- NOMOR --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-[#1F2937]">
                            {{ $pengajuans->firstItem() + $loop->index }}
                        </td>

                        {{-- DATA KARYAWAN --}}
                        <td class="px-4 py-3.5">

                            <strong class="block text-[14.5px] font-bold text-[#214B38]">
                                {{ $pengajuan->karyawan->nama }}
                            </strong>

                            <small class="mt-1 block text-[12.5px] text-[#6B7280]">
                                {{ $pengajuan->karyawan->nik }}
                            </small>

                        </td>

                        {{-- PENINGKATAN JABATAN --}}
                        <td class="px-4 py-3.5 text-[14.5px] text-[#1F2937]">

                            <div class="flex flex-wrap items-center gap-2">

                                <span>
                                    {{ $pengajuan->jabatanAsal->nama_jabatan ?? '-' }}
                                </span>

                                <span class="font-bold text-[#438452]">
                                    &rarr;
                                </span>

                                <span class="font-semibold text-[#214B38]">
                                    {{ $pengajuan->jabatanTujuan->nama_jabatan ?? '-' }}
                                </span>

                            </div>

                        </td>

                        {{-- NILAI ASSESSMENT --}}
                        <td class="px-4 py-3.5 text-center">

                            <strong class="text-[14.5px] font-bold text-[#214B38]">
                                {{ number_format(
                                    $pengajuan->hasilAssessment->nilai_akhir,
                                    2
                                ) }}
                            </strong>

                        </td>

                        {{-- STATUS PENGAJUAN --}}
                        <td class="px-4 py-3.5 text-center">

                            @if($pengajuan->status === 'diajukan')

                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-[#E8C94E] bg-[#FFF9DF] px-3 py-1 text-[12.5px] font-bold text-[#7A5B12]">
                                    Diajukan
                                </span>

                            @elseif($pengajuan->status === 'diproses')

                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-blue-200 bg-blue-50 px-3 py-1 text-[12.5px] font-bold text-blue-700">
                                    Diproses
                                </span>

                            @elseif($pengajuan->status === 'disetujui')

                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-[#438452] bg-[#438452] px-3 py-1 text-[12.5px] font-bold text-white">
                                    Disetujui
                                </span>

                            @elseif($pengajuan->status === 'ditolak')

                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-red-200 bg-red-50 px-3 py-1 text-[12.5px] font-bold text-red-800">
                                    Ditolak
                                </span>

                            @else

                                <span class="inline-flex items-center justify-center whitespace-nowrap rounded-md border border-gray-300 bg-gray-100 px-3 py-1 text-[12.5px] font-bold text-gray-700">
                                    {{ ucfirst($pengajuan->status) }}
                                </span>

                            @endif

                        </td>

                        {{-- TANGGAL PENGAJUAN --}}
                        <td class="whitespace-nowrap px-4 py-3.5 text-center text-[14.5px] text-[#1F2937]">

                            {{ \Carbon\Carbon::parse(
                                $pengajuan->tanggal_pengajuan
                            )->format('d-m-Y') }}

                        </td>

                        {{-- AKSI DETAIL --}}
                        <td class="px-4 py-3.5 text-center">

                            <button type="button" popovertarget="aksi-pengajuan-{{ $pengajuan->id }}"
                                    aria-label="Kelola {{ $pengajuan->karyawan->nama }}"
                                    class="kelola-pengajuan inline-flex h-10 items-center gap-2 rounded-lg bg-[#4c7b58] px-3.5 text-sm font-semibold text-white hover:bg-[#3b6649]">
                                Kelola
                                <svg aria-hidden="true" width="12" height="12" viewBox="0 0 16 16" fill="none"><path d="m3 6 5 5 5-5" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </button>
                            <div popover="auto" id="aksi-pengajuan-{{ $pengajuan->id }}" class="menu-pengajuan text-left">
                                <a class="block rounded-md bg-[#edf3ee] px-3 py-2.5 text-sm font-semibold text-[#304c3f] hover:bg-[#e2ebe4]" href="{{ route('hrd.peningkatan-skill.create') }}">Buat Pengajuan</a>
                                <a class="block rounded-md px-3 py-2.5 text-sm text-[#304c3f] hover:bg-[#edf3ee]" href="{{ route('hrd.peningkatan-skill.show', $pengajuan) }}">Detail Pengajuan</a>
                            </div>

                        </td>

                    </tr>

                @empty

                    <tr>
                        <td
                            colspan="7"
                            class="px-4 py-9 text-center text-[14.5px] text-[#6B7280]"
                        >
                            Belum ada pengajuan peningkatan skill.
                            <a href="{{ route('hrd.peningkatan-skill.create') }}" class="ml-2 font-semibold text-[#3b6649] underline">Buat Pengajuan</a>
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>
    </div>
    </section>

    {{-- ======================================
         PAGINATION
    ====================================== --}}
    <div class="mt-5">
        {{ $pengajuans->withQueryString()->links() }}
    </div>

</div>

<style>
    body:has(#psPage) .topbar { height: auto; min-height: 68px; padding-block: .5rem; }
    body:has(#psPage) .hamburger-btn { flex-shrink: 0; }
    .menu-pengajuan {
        position: fixed; inset: auto; margin: 0; width: min(13rem, calc(100vw - 16px));
        padding: .3rem; border: 1px solid #d9e2db; border-radius: .625rem;
        background: white; box-shadow: 0 6px 18px rgb(25 49 36 / 13%); overflow-y: auto;
    }
    .kelola-pengajuan:has(+ :popover-open) svg { transform: rotate(180deg); }
    @media (prefers-reduced-motion: no-preference) {
        .kelola-pengajuan svg { transition: transform 150ms ease; }
        .menu-pengajuan:popover-open { animation: buka-menu-pengajuan 150ms ease-out; }
        @keyframes buka-menu-pengajuan { from { opacity: 0; transform: translateY(-4px); } }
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
        document.querySelectorAll('.kelola-pengajuan').forEach(button => {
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