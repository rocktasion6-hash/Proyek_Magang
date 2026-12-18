@extends('layouts.hrd')

@section('title', 'Peningkatan Skill')
@section('page_title', 'Peningkatan Skill')
@section('page_description', 'Riwayat peningkatan skill karyawan berdasarkan hasil assessment.')

@section('content')

@php
    $totalPengajuan = $pengajuans->total();
    $firstNum = $pengajuans->firstItem() ?? 0;
    $lastNum = $pengajuans->lastItem() ?? 0;

    $statusLabels = [
        'diajukan' => 'Diajukan (lama)',
        'diproses' => 'Diproses (lama)',
        'disetujui' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];

    $statusClasses = [
        'diajukan' => 'border-[#ead79c] bg-[#fdf6df] text-[#806719]',
        'diproses' => 'border-blue-200 bg-blue-50 text-blue-700',
        'disetujui' => 'border-[#d3e3d6] bg-[#edf3ee] text-[#4c7b58]',
        'ditolak' => 'border-red-200 bg-red-50 text-red-700',
    ];

    $sectionClass = 'box-border w-full min-w-0 max-w-full
        rounded-xl border border-[#e0e5df] bg-white';

    $buttonClass = 'inline-flex h-10 shrink-0 cursor-pointer
        items-center justify-center gap-2 whitespace-nowrap
        rounded-lg border px-4 text-sm font-semibold no-underline
        transition-colors duration-200
        focus-visible:outline focus-visible:outline-2
        focus-visible:outline-offset-2';

    $greenButtonClass = 'border-[#4c7b58] bg-[#4c7b58] text-white
        hover:border-[#2c4a3e] hover:bg-[#2c4a3e]
        focus-visible:outline-[#4c7b58]';

    $outlineButtonClass = 'border-[#dce3dc] bg-white text-[#304c3f]
        hover:border-[#4c7b58] hover:bg-[#f4f6f3]
        focus-visible:outline-[#4c7b58]';

    $inputClass = 'box-border block h-10 w-full min-w-0
        rounded-lg border border-[#dce3dc] bg-white px-3
        text-sm text-gray-800 outline-none
        placeholder:text-gray-400 transition-colors
        focus:border-[#4c7b58] focus:ring-2
        focus:ring-[#4c7b58]/15';

    $tableHeaderClass = 'px-4 py-3.5 text-xs font-bold
        text-[#304c3f] align-middle whitespace-nowrap';

    $tableBodyClass = 'px-4 py-4 text-sm leading-relaxed
        align-middle text-gray-700';

    $badgeClass = 'inline-flex items-center justify-center
        whitespace-nowrap rounded-md border px-3 py-1.5
        text-xs font-semibold';
@endphp

<div id="psPage" class="box-border w-full min-w-0 max-w-full space-y-5">

    {{-- PESAN BERHASIL --}}

    @if (session('success'))
        <div role="status"
             class="flex items-center gap-3 rounded-lg
                    border border-[#d3e3d6] border-l-4
                    border-l-[#4c7b58] bg-[#edf3ee]
                    px-4 py-3.5 text-sm font-medium text-[#304c3f]">

            <svg class="h-5 w-5 shrink-0 text-[#4c7b58]"
                 viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round" stroke-linejoin="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="m8 12 3 3 5-6"/>
            </svg>

            {{ session('success') }}
        </div>
    @endif

    {{-- PESAN ERROR --}}

    @if (session('error'))
        <div role="alert"
             class="flex items-center gap-3 rounded-lg
                    border border-red-200 border-l-4
                    border-l-red-600 bg-red-50 px-4 py-3.5
                    text-sm font-medium text-red-700">

            <svg class="h-5 w-5 shrink-0"
                 viewBox="0 0 24 24" fill="none"
                 stroke="currentColor" stroke-width="1.8"
                 stroke-linecap="round">
                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v4M12 16h.01"/>
            </svg>

            {{ session('error') }}
        </div>
    @endif

    <section class="{{ $sectionClass }}">

        {{-- HEADER DAN FILTER --}}

        <div class="flex min-w-0 flex-wrap items-center
                    justify-between gap-3 border-b
                    border-[#e0e5df] px-5 py-4">

            <h2 class="shrink-0 text-base font-bold text-[#304c3f]">
                Daftar Perubahan
            </h2>

            <form id="formFilterPeningkatan"
                  method="GET"
                  action="{{ route('hrd.peningkatan-skill.index') }}"
                  class="flex min-w-0 flex-1 basis-[500px]
                         flex-wrap items-center justify-end gap-2">

                <div class="relative min-w-0 flex-1
                            basis-[180px] max-w-[280px]">

                    <svg class="pointer-events-none absolute left-3
                                top-1/2 h-4 w-4 -translate-y-1/2 text-gray-400"
                         viewBox="0 0 24 24" fill="none"
                         stroke="currentColor" stroke-width="1.8"
                         stroke-linecap="round">
                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 4 4"/>
                    </svg>

                    <input type="search"
                           id="searchPeningkatan"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Cari nama atau NIK..."
                           aria-label="Cari nama atau NIK karyawan"
                           autocomplete="off"
                           class="{{ $inputClass }} !pl-9">
                </div>

                <select id="filterStatusPeningkatan"
                        name="status"
                        aria-label="Filter status perubahan"
                        class="{{ $inputClass }}
                               !w-[155px] cursor-pointer max-sm:flex-1">

                    <option value="">Semua Status</option>

                    @foreach ($statusLabels as $value => $label)
                        <option value="{{ $value }}"
                                @selected(request('status') === $value)>
                            {{ $label }}
                        </option>
                    @endforeach

                </select>

                <a id="resetFilterPeningkatan"
                   href="{{ route('hrd.peningkatan-skill.index') }}"
                   class="{{ $buttonClass }}
                          {{ $outlineButtonClass }} w-[76px]">
                    Reset
                </a>

                <noscript>
                    <button type="submit"
                            class="{{ $buttonClass }} {{ $greenButtonClass }}">
                        Filter
                    </button>
                </noscript>

                <span id="totalPengajuanPeningkatan"
                      role="status"
                      aria-live="polite"
                      class="inline-flex shrink-0 items-center
                             gap-2 px-2 text-xs text-gray-500">

                    Total Perubahan

                    <strong class="rounded-md bg-[#e8eee9]
                                   px-3 py-1.5 font-semibold
                                   tabular-nums text-[#304c3f]">
                        {{ $totalPengajuan }}
                    </strong>
                </span>
            </form>
        </div>

        <div id="statusFilterPeningkatan"
             role="status"
             aria-live="polite"
             class="sr-only"></div>

        {{-- TABEL PENINGKATAN SKILL --}}

        <div id="peningkatanResults"
             aria-busy="false"
             class="min-w-0 transition-opacity duration-150">

            <div data-peningkatan-table-wrapper
                 class="w-full min-w-0 overflow-x-auto
                        [scrollbar-width:thin]
                        [scrollbar-color:#c4d0c7_#f4f6f3]">

                <table class="w-full min-w-[1000px]
                              table-fixed border-collapse text-sm">

                    <colgroup>
                        <col class="w-[55px]">
                        <col class="w-[19%]">
                        <col>
                        <col class="w-[140px]">
                        <col class="w-[135px]">
                        <col class="w-[125px]">
                        <col class="w-[125px]">
                    </colgroup>

                    <thead class="border-b border-[#e0e5df] bg-[#f4f6f3]">
                        <tr>
                            <th scope="col" class="{{ $tableHeaderClass }} text-center">No</th>
                            <th scope="col" class="{{ $tableHeaderClass }} text-left">Karyawan</th>
                            <th scope="col" class="{{ $tableHeaderClass }} text-left">Peningkatan Jabatan</th>
                            <th scope="col" class="{{ $tableHeaderClass }} text-center">Nilai Assessment</th>
                            <th scope="col" class="{{ $tableHeaderClass }} text-center">Status</th>
                            <th scope="col" class="{{ $tableHeaderClass }} text-center">Tanggal</th>
                            <th scope="col" class="{{ $tableHeaderClass }} text-center">Aksi</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-[#e8ece8]">

                        @forelse ($pengajuans as $pengajuan)

                            @php
                                $status = $pengajuan->status;

                                $warnaStatus = $statusClasses[$status]
                                    ?? 'border-gray-200 bg-gray-100 text-gray-600';

                                $namaStatus = $statusLabels[$status]
                                    ?? (ucfirst($status ?? '') ?: '-');

                                $nilai = $pengajuan->hasilAssessment?->nilai_akhir;

                                $jabatanAsal = $pengajuan->jabatanAsal?->nama_jabatan ?? '-';

                                $jabatanTujuan = $pengajuan->jabatanTujuan?->nama_jabatan ?? '-';
                            @endphp

                            <tr class="transition-colors duration-150 hover:bg-[#fafbf9]">

                                <td class="{{ $tableBodyClass }} text-center tabular-nums">
                                    {{ $pengajuans->firstItem() + $loop->index }}
                                </td>

                                <td class="{{ $tableBodyClass }} [overflow-wrap:anywhere]">

                                    <span class="block font-semibold text-[#304c3f]">
                                        {{ $pengajuan->karyawan?->nama ?? '-' }}
                                    </span>

                                    <span class="mt-1 block text-xs text-gray-500">
                                        {{ $pengajuan->karyawan?->nik ?? '-' }}
                                    </span>

                                </td>

                                <td class="{{ $tableBodyClass }}">

                                    <div class="flex min-w-0 flex-wrap items-center gap-2">

                                        <span class="min-w-0 text-gray-600 [overflow-wrap:anywhere]">
                                            {{ $jabatanAsal }}
                                        </span>

                                        <svg class="h-4 w-4 shrink-0 text-[#4c7b58]"
                                             viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="1.8"
                                             stroke-linecap="round" stroke-linejoin="round">

                                            <path d="M4 12h16"/>
                                            <path d="m14 6 6 6-6 6"/>

                                        </svg>

                                        <span class="min-w-0 font-semibold
                                                     text-[#304c3f] [overflow-wrap:anywhere]">

                                            {{ $jabatanTujuan }}

                                        </span>

                                    </div>

                                </td>

                                <td class="{{ $tableBodyClass }} text-center font-semibold
                                           tabular-nums text-[#304c3f]">

                                    {{ $nilai !== null ? number_format($nilai, 2) : '-' }}

                                </td>

                                <td class="{{ $tableBodyClass }} text-center">

                                    <span class="{{ $badgeClass }} {{ $warnaStatus }}">
                                        {{ $namaStatus }}
                                    </span>

                                </td>

                                <td class="{{ $tableBodyClass }} whitespace-nowrap
                                           text-center tabular-nums">

                                    {{ $pengajuan->tanggal_pengajuan
                                        ? \Carbon\Carbon::parse($pengajuan->tanggal_pengajuan)->format('d-m-Y')
                                        : '-' }}

                                </td>

                                <td class="{{ $tableBodyClass }} text-center">

                                    <div class="inline-flex items-center justify-center">

                                        <button type="button"
                                                data-kelola-peningkatan
                                                popovertarget="aksi-skill-{{ $pengajuan->id }}"
                                                aria-controls="aksi-skill-{{ $pengajuan->id }}"
                                                aria-label="Kelola {{ $pengajuan->karyawan?->nama ?? 'pengajuan' }}"
                                                aria-expanded="false"
                                                class="{{ $buttonClass }}
                                                       {{ $greenButtonClass }} group w-[92px]">

                                            Kelola

                                            <svg class="h-3.5 w-3.5 shrink-0
                                                        transition-transform duration-150
                                                        group-aria-expanded:rotate-180"
                                                 viewBox="0 0 16 16" fill="none"
                                                 stroke="currentColor" stroke-width="1.7"
                                                 stroke-linecap="round" stroke-linejoin="round">

                                                <path d="m3 6 5 5 5-5"/>

                                            </svg>

                                        </button>

                                        <div popover="auto"
                                             id="aksi-skill-{{ $pengajuan->id }}"
                                             data-menu-peningkatan
                                             class="fixed inset-auto m-0 hidden w-[208px]
                                                    max-w-[calc(100vw-16px)] overflow-y-auto
                                                    rounded-xl border border-[#dce3dc]
                                                    bg-white p-1.5 text-left shadow-lg
                                                    [&:popover-open]:block">

                                            <a href="{{ route('hrd.peningkatan-skill.show', $pengajuan) }}"
                                               class="block rounded-md px-3 py-2.5
                                                      text-sm text-[#304c3f]
                                                      transition-colors hover:bg-[#edf3ee]">

                                                Detail Perubahan

                                            </a>

                                        </div>

                                    </div>
                                </td>

                            </tr>

                        @empty

                            <tr>
                                <td colspan="7" class="px-5 py-12 text-center">

                                    @if (request()->filled('search') || request()->filled('status'))

                                        <svg class="mx-auto mb-3 h-10 w-10 text-[#9caf9f]"
                                             viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="1.5">
                                            <circle cx="10" cy="10" r="6"/>
                                            <path d="m15 15 5 5"/>
                                        </svg>

                                        <p class="text-sm font-semibold text-gray-700">
                                            Data tidak ditemukan
                                        </p>

                                        <p class="mt-1.5 text-xs text-gray-500">
                                            Tidak ada data yang sesuai dengan pencarian atau filter.
                                        </p>

                                        <a href="{{ route('hrd.peningkatan-skill.index') }}"
                                           data-reset-filter-peningkatan
                                           class="mt-4 inline-block text-sm font-semibold
                                                  text-[#4c7b58] hover:text-[#2c4a3e]
                                                  hover:underline">

                                            Reset Filter

                                        </a>

                                    @else

                                        <svg class="mx-auto mb-3 h-10 w-10 text-[#9caf9f]"
                                             viewBox="0 0 24 24" fill="none"
                                             stroke="currentColor" stroke-width="1.5">

                                            <rect x="5" y="4" width="14" height="17" rx="2"/>
                                            <path d="M9 9h6M9 13h6M9 17h4"/>

                                        </svg>

                                        <p class="text-sm font-semibold text-gray-700">
                                            Belum ada perubahan
                                        </p>

                                        <p class="mt-1.5 text-xs text-gray-500">
                                            Data akan muncul otomatis setelah karyawan lulus
                                            assessment peningkatan skill.
                                        </p>

                                    @endif

                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

            {{-- PAGINATION --}}

            @if ($totalPengajuan > 0)

                <div class="min-w-0 border-t border-[#e0e5df] px-5 py-4">

                    @if ($pengajuans->hasPages())

                        <div data-peningkatan-pagination class="w-full">
                            {{ $pengajuans->withQueryString()->links() }}
                        </div>

                    @else

                        <p class="text-xs leading-relaxed text-gray-500">
                            Menampilkan
                            <strong class="font-semibold text-[#304c3f]">{{ $firstNum }}</strong>
                            –
                            <strong class="font-semibold text-[#304c3f]">{{ $lastNum }}</strong>
                            dari
                            <strong class="font-semibold text-[#304c3f]">{{ $totalPengajuan }}</strong>
                            data perubahan
                        </p>

                    @endif

                </div>

            @endif

        </div>
    </section>
</div>

<script>
(() => {
    const page = document.getElementById('psPage');
    if (!page) return;

    const form = page.querySelector('#formFilterPeningkatan');
    const searchInput = page.querySelector('#searchPeningkatan');
    const statusInput = page.querySelector('#filterStatusPeningkatan');
    const resetButton = page.querySelector('#resetFilterPeningkatan');
    const results = page.querySelector('#peningkatanResults');
    const totalData = page.querySelector('#totalPengajuanPeningkatan');
    const statusMessage = page.querySelector('#statusFilterPeningkatan');

    let debounceTimer = null;
    let requestController = null;
    let requestVersion = 0;
    let activeMenu = null;

    const closeMenu = () => {
        if (!activeMenu) return;

        const { button, menu } = activeMenu;
        activeMenu = null;

        if (menu.matches(':popover-open')) {
            menu.hidePopover();
        }

        button.setAttribute('aria-expanded', 'false');
    };

    const buildFilterUrl = () => {
        const url = new URL(form.action, window.location.origin);

        if (searchInput.value.trim()) {
            url.searchParams.set('search', searchInput.value.trim());
        }

        if (statusInput.value) {
            url.searchParams.set('status', statusInput.value);
        }

        url.searchParams.delete('page');
        return url;
    };

    const cancelPendingRequest = () => {
        clearTimeout(debounceTimer);
        debounceTimer = null;
        requestVersion++;

        if (requestController) {
            requestController.abort();
            requestController = null;
        }
    };

    const setLoading = (loading) => {
        results.setAttribute('aria-busy', String(loading));
        results.classList.toggle('opacity-60', loading);
        results.toggleAttribute('inert', loading);
    };

    const loadPengajuan = async (url) => {
        cancelPendingRequest();
        closeMenu();

        const currentVersion = requestVersion;
        const controller = new AbortController();

        requestController = controller;
        setLoading(true);

        statusMessage.className = 'sr-only';
        statusMessage.textContent = 'Memuat data perubahan.';

        try {

            const response = await fetch(url, {
                method: 'GET',
                headers: { 'Accept': 'text/html' },
                credentials: 'same-origin',
                cache: 'no-store',
                signal: controller.signal
            });

            if (!response.ok) {
                throw new Error('Gagal memuat data.');
            }

            const html = await response.text();
            const documentBaru = new DOMParser().parseFromString(html, 'text/html');

            const hasilBaru = documentBaru.getElementById('peningkatanResults');
            const totalBaru = documentBaru.getElementById('totalPengajuanPeningkatan');

            if (!hasilBaru || !totalBaru) {
                throw new Error('Data tidak ditemukan.');
            }

            if (currentVersion !== requestVersion || controller.signal.aborted) return;

            const scrollLeft = results
                .querySelector('[data-peningkatan-table-wrapper]')
                ?.scrollLeft ?? 0;

            closeMenu();

            results.innerHTML = hasilBaru.innerHTML;
            totalData.innerHTML = totalBaru.innerHTML;

            const wrapperBaru = results.querySelector('[data-peningkatan-table-wrapper]');

            if (wrapperBaru) {
                wrapperBaru.scrollLeft = scrollLeft;
            }

            window.history.replaceState(
                window.history.state,
                '',
                url.toString()
            );

            statusMessage.className = 'sr-only';
            statusMessage.textContent = 'Data berhasil diperbarui.';

        } catch (error) {

            if (error.name === 'AbortError' || currentVersion !== requestVersion) return;

            console.error(error);

            statusMessage.className =
                'mx-5 my-3 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700';

            statusMessage.textContent =
                'Gagal memperbarui data. Silakan ulangi pencarian atau filter.';

        } finally {

            if (currentVersion === requestVersion) {
                requestController = null;
                setLoading(false);
            }
        }
    };

    const scheduleSearch = () => {
        cancelPendingRequest();
        closeMenu();
        setLoading(true);

        debounceTimer = setTimeout(() => {
            loadPengajuan(buildFilterUrl());
        }, 250);
    };

    searchInput.addEventListener('input', event => {
        if (!event.isComposing) scheduleSearch();
    });

    searchInput.addEventListener('compositionend', scheduleSearch);

    statusInput.addEventListener('change', () => {
        loadPengajuan(buildFilterUrl());
    });

    form.addEventListener('submit', event => {
        event.preventDefault();
        loadPengajuan(buildFilterUrl());
    });

    const resetFilter = () => {
        searchInput.value = '';
        statusInput.value = '';
        loadPengajuan(buildFilterUrl());
        searchInput.focus();
    };

    resetButton.addEventListener('click', event => {
        event.preventDefault();
        resetFilter();
    });

    const positionMenu = () => {
        if (!activeMenu) return;

        const { button, menu } = activeMenu;

        if (!button.isConnected || !menu.matches(':popover-open')) return;

        const rect = button.getBoundingClientRect();
        const gap = 6;
        const safeSpace = 8;

        const availableBelow = window.innerHeight - rect.bottom - gap - safeSpace;
        const availableAbove = rect.top - gap - safeSpace;

        const openAbove =
            availableBelow < menu.scrollHeight + 2 &&
            availableAbove > availableBelow;

        menu.style.maxHeight =
            `${Math.max(0, openAbove ? availableAbove : availableBelow)}px`;

        menu.style.left = `${Math.max(
            safeSpace,
            Math.min(
                rect.right - menu.offsetWidth,
                document.documentElement.clientWidth - menu.offsetWidth - safeSpace
            )
        )}px`;

        menu.style.top = `${Math.max(
            safeSpace,
            openAbove ? rect.top - menu.offsetHeight - gap : rect.bottom + gap
        )}px`;
    };

    page.addEventListener('beforetoggle', event => {
        const menu = event.target;

        if (!(menu instanceof HTMLElement) ||
            !menu.matches('[data-menu-peningkatan]')) return;

        const button = menu.previousElementSibling;

        if (!button || !button.matches('[data-kelola-peningkatan]')) return;

        if (event.newState === 'open') {

            if (activeMenu && activeMenu.menu !== menu) closeMenu();

            activeMenu = { button, menu };
            button.setAttribute('aria-expanded', 'true');

            requestAnimationFrame(() => {

                if (activeMenu?.menu !== menu || !menu.matches(':popover-open')) return;

                positionMenu();

                if (!window.matchMedia('(prefers-reduced-motion: reduce)').matches) {

                    menu.animate([
                        { opacity: 0, transform: 'translateY(-4px)' },
                        { opacity: 1, transform: 'translateY(0)' }
                    ], { duration: 150, easing: 'ease-out' });
                }
            });

        } else {

            button.setAttribute('aria-expanded', 'false');

            if (activeMenu?.menu === menu) activeMenu = null;
        }

    }, true);

    page.addEventListener('click', event => {
        if (!(event.target instanceof Element)) return;

        if (event.target.closest('[data-reset-filter-peningkatan]')) {
            event.preventDefault();
            resetFilter();
            return;
        }

        const link = event.target.closest('[data-peningkatan-pagination] a[href]');

        if (!link || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;

        const url = new URL(link.href, window.location.origin);

        if (url.origin !== window.location.origin) return;

        event.preventDefault();

        const filterSama =
            searchInput.value.trim() === (url.searchParams.get('search') || '') &&
            statusInput.value === (url.searchParams.get('status') || '');

        loadPengajuan(filterSama ? url : buildFilterUrl());
    });

    window.addEventListener('resize', positionMenu);

    window.addEventListener('scroll', event => {

        if (activeMenu && event.target instanceof Node &&
            activeMenu.menu.contains(event.target)) return;

        closeMenu();

    }, true);

    window.addEventListener('pagehide', () => {
        cancelPendingRequest();
        closeMenu();
        setLoading(false);
    });

})();
</script>

@endsection