@extends('layouts.hrd')

@section('title', 'Blockchain Explorer')
@section('page_title', 'Blockchain Explorer')
@section('page_description', 'Memantau block dan memverifikasi integritas blockchain sistem.')

@section('content')

@php
    /*
    |--------------------------------------------------------------------------
    | DATA BLOCKCHAIN
    |--------------------------------------------------------------------------
    */

    $isValid = (bool) ($verification['valid'] ?? false);

    $invalidBlock = $verification['invalid_block'] ?? null;

    $memilikiTotal = method_exists($blocks, 'total');

    $totalHasilFilter = $memilikiTotal
        ? $blocks->total()
        : $blocks->count();

    $statistik = [
        [
            'label' => 'Total Block',
            'nilai' => number_format($totalBlocks),
            'keterangan' => 'Jumlah block dalam blockchain',
        ],
        [
            'label' => 'Genesis Block',
            'nilai' => $genesisBlock?->block_number ?? '-',
            'keterangan' => 'Block pertama dalam blockchain',
        ],
        [
            'label' => 'Block Terakhir',
            'nilai' => $lastBlock?->block_number ?? '-',
            'keterangan' => 'Block terbaru yang tercatat',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | LABEL JENIS DATA
    |--------------------------------------------------------------------------
    */

    $entityLabels = [
        'genesis' => 'Genesis Block',
        'hasil_assessment' => 'Hasil Assessment',
        'pengajuan_pengembangan' => 'Pengajuan Pengembangan',
        'keputusan_kenaikan_jabatan' => 'Keputusan Kenaikan Jabatan',
        'keputusan_pemindahan_jabatan' => 'Keputusan Pemindahan Jabatan',
        'keputusan_peningkatan_skill' => 'Keputusan Peningkatan Skill',
    ];

    $formatEntity = function ($type) use ($entityLabels) {
        return $entityLabels[$type]
            ?? ucwords(str_replace('_', ' ', $type ?? '-'));
    };

    $hashFields = [
        'data_hash' => 'Data Hash',
        'previous_hash' => 'Previous Hash',
        'block_hash' => 'Block Hash',
    ];

    /*
    |--------------------------------------------------------------------------
    | CLASS TAILWIND
    |--------------------------------------------------------------------------
    */

    $sectionClass = '
        box-border w-full min-w-0 max-w-full
        rounded-xl border border-[#e0e5df]
        bg-white p-4 sm:p-5
    ';

    $sectionTitleClass = '
        relative flex min-h-[46px]
        flex-wrap items-center justify-between
        gap-3 rounded-lg bg-[#f4f6f3]
        py-3 pl-5 pr-4
    ';

    $sectionLineClass = '
        absolute bottom-2 top-2 left-0
        w-[5px] rounded-full bg-[#4c7b58]
    ';

    $buttonClass = '
        inline-flex h-10 shrink-0 cursor-pointer
        items-center justify-center gap-2
        whitespace-nowrap rounded-lg border px-4
        text-sm font-semibold no-underline
        transition-colors duration-200
        focus-visible:outline focus-visible:outline-2
        focus-visible:outline-offset-2
    ';

    $greenButtonClass = '
        border-[#4c7b58] bg-[#4c7b58] text-white
        hover:border-[#2c4a3e] hover:bg-[#2c4a3e]
        focus-visible:outline-[#4c7b58]
    ';

    $outlineButtonClass = '
        border-[#dce3dc] bg-white text-[#304c3f]
        hover:border-[#4c7b58] hover:bg-[#f4f6f3]
        focus-visible:outline-[#4c7b58]
    ';

    $inputClass = '
        box-border block h-10 w-full min-w-0
        rounded-lg border border-[#dce3dc]
        bg-white px-3 text-sm text-gray-800
        outline-none placeholder:text-gray-400
        transition-colors duration-200
        focus:border-[#4c7b58]
        focus:ring-2 focus:ring-[#4c7b58]/15
    ';

    $tableHeaderClass = '
        px-4 py-3.5 text-xs font-bold
        text-[#304c3f] align-middle
        whitespace-nowrap
    ';

    $tableBodyClass = '
        px-4 py-4 text-sm leading-relaxed
        align-middle text-gray-700
    ';

    $badgeClass = '
        inline-flex items-center justify-center
        rounded-md border px-3 py-1.5
        text-xs font-semibold whitespace-nowrap
    ';
@endphp

<div id="blockchainPage"
     class="box-border w-full min-w-0 max-w-full space-y-5">

    {{-- =========================================
         PESAN BERHASIL
    ========================================= --}}

    @if (session('success'))

        <div role="status"
             class="flex items-center gap-3 rounded-lg
                    border border-[#d3e3d6]
                    border-l-4 border-l-[#4c7b58]
                    bg-[#edf3ee] px-4 py-3.5
                    text-sm font-medium text-[#304c3f]">

            <svg aria-hidden="true"
                 class="h-5 w-5 shrink-0 text-[#4c7b58]"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round"
                 stroke-linejoin="round">

                <circle cx="12" cy="12" r="9"/>
                <path d="m8 12 3 3 5-6"/>

            </svg>

            {{ session('success') }}

        </div>

    @endif

    {{-- =========================================
         PESAN ERROR
    ========================================= --}}

    @if (session('error'))

        <div role="alert"
             class="flex items-center gap-3 rounded-lg
                    border border-red-200
                    border-l-4 border-l-red-600
                    bg-red-50 px-4 py-3.5
                    text-sm font-medium text-red-700">

            <svg aria-hidden="true"
                 class="h-5 w-5 shrink-0 text-red-600"
                 viewBox="0 0 24 24"
                 fill="none"
                 stroke="currentColor"
                 stroke-width="1.8"
                 stroke-linecap="round">

                <circle cx="12" cy="12" r="9"/>
                <path d="M12 8v4M12 16h.01"/>

            </svg>

            {{ session('error') }}

        </div>

    @endif

    {{-- =========================================
         RINGKASAN BLOCKCHAIN
    ========================================= --}}

    <div id="blockchainOverview" class="min-w-0 space-y-5">

        <section class="{{ $sectionClass }}">

            {{-- HEADER BAGIAN --}}

            <div class="{{ $sectionTitleClass }}">

                <span aria-hidden="true"
                      class="{{ $sectionLineClass }}">
                </span>

                <h2 class="text-base font-bold text-[#304c3f]">
                    Ringkasan Blockchain
                </h2>

                {{-- TOMBOL VERIFIKASI --}}

                <div class="flex flex-wrap items-center gap-2">

                    {{-- VERIFIKASI BLOCKCHAIN --}}

                    <form method="POST"
                          action="{{ route('hrd.blockchain.verify') }}">

                        @csrf

                        <button type="submit"
                                class="{{ $buttonClass }}
                                       {{ $greenButtonClass }}">

                            <svg aria-hidden="true"
                                 class="h-4 w-4 shrink-0"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                                <path d="m9 12 2 2 4-4"/>

                            </svg>

                            Verifikasi Blockchain

                        </button>

                    </form>

                    {{-- VERIFIKASI DATA --}}

                    <form method="POST"
                          action="{{ route('hrd.blockchain.verify-data') }}">

                        @csrf

                        <button type="submit"
                                class="{{ $buttonClass }}
                                       {{ $outlineButtonClass }}">

                            <svg aria-hidden="true"
                                 class="h-4 w-4 shrink-0"
                                 viewBox="0 0 24 24"
                                 fill="none"
                                 stroke="currentColor"
                                 stroke-width="1.8"
                                 stroke-linecap="round"
                                 stroke-linejoin="round">

                                <rect x="5" y="3"
                                      width="14" height="18" rx="2"/>

                                <path d="M9 7h6M9 11h6"/>
                                <path d="m9 16 2 2 4-4"/>

                            </svg>

                            Verifikasi Data

                        </button>

                    </form>

                </div>

            </div>

            <p class="mb-4 mt-4 text-sm leading-relaxed text-gray-500">
                Informasi jumlah block, genesis block,
                dan block terakhir yang tercatat pada sistem.
            </p>

            {{-- =========================================
                 CARD STATISTIK
            ========================================= --}}

            <div class="grid min-w-0 grid-cols-1
                        gap-3 sm:grid-cols-3">

                @foreach ($statistik as $item)

                    <div class="flex min-h-[130px]
                                min-w-0 flex-col rounded-lg
                                border border-[#e0e5df]
                                bg-[#fafbf9] p-4">

                        <p class="text-xs font-medium text-gray-500">
                            {{ $item['label'] }}
                        </p>

                        <p class="mt-2 text-3xl font-bold
                                  tabular-nums text-[#304c3f]">

                            {{ $item['nilai'] }}

                        </p>

                        <p class="mt-2 text-xs leading-relaxed text-gray-500">
                            {{ $item['keterangan'] }}
                        </p>

                        <div class="mt-auto pt-4">

                            <div class="h-1 w-8 rounded-full
                                        {{ $loop->last
                                            ? 'bg-[#e3b535]'
                                            : 'bg-[#4c7b58]' }}">
                            </div>

                        </div>

                    </div>

                @endforeach

            </div>

        </section>

        {{-- =========================================
             STATUS INTEGRITAS BLOCKCHAIN
        ========================================= --}}

        <section class="{{ $sectionClass }}">

            <div class="{{ $sectionTitleClass }}">

                <span aria-hidden="true"
                      class="{{ $sectionLineClass }}">
                </span>

                <h2 class="text-base font-bold text-[#304c3f]">
                    Status Integritas Blockchain
                </h2>

                <span class="{{ $badgeClass }}
                             {{ $isValid
                                 ? 'border-[#d3e3d6] bg-[#edf3ee] text-[#4c7b58]'
                                 : 'border-red-200 bg-red-50 text-red-700' }}">

                    {{ $isValid ? 'Valid' : 'Tidak Valid' }}

                </span>

            </div>

            {{-- HASIL VERIFIKASI --}}

            <div class="mt-4 flex items-start gap-3
                        rounded-lg border border-l-4 p-4
                        {{ $isValid
                            ? 'border-[#d3e3d6] border-l-[#4c7b58] bg-[#edf3ee]'
                            : 'border-red-200 border-l-red-600 bg-red-50' }}">

                {{-- ICON STATUS --}}

                <div class="flex h-10 w-10 shrink-0
                            items-center justify-center rounded-lg
                            {{ $isValid
                                ? 'bg-[#dce9df] text-[#4c7b58]'
                                : 'bg-red-100 text-red-600' }}">

                    <svg aria-hidden="true"
                         class="h-5 w-5"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="12" cy="12" r="9"/>

                        @if ($isValid)
                            <path d="m8 12 3 3 5-6"/>
                        @else
                            <path d="m9 9 6 6m0-6-6 6"/>
                        @endif

                    </svg>

                </div>

                {{-- INFORMASI STATUS --}}

                <div class="min-w-0 flex-1">

                    <h3 class="text-sm font-bold
                               {{ $isValid
                                   ? 'text-[#304c3f]'
                                   : 'text-red-700' }}">

                        {{ $isValid
                            ? 'Blockchain Valid'
                            : 'Blockchain Tidak Valid' }}

                    </h3>

                    <p class="mt-1 text-sm leading-relaxed
                              [overflow-wrap:anywhere]
                              {{ $isValid
                                  ? 'text-[#4c7b58]'
                                  : 'text-red-600' }}">

                        {{ $verification['message'] ?? '-' }}

                    </p>

                    {{-- BLOCK BERMASALAH --}}

                    @if (
                        !$isValid &&
                        $invalidBlock !== null &&
                        $invalidBlock !== false &&
                        $invalidBlock !== ''
                    )

                        <div class="mt-3">

                            <span class="{{ $badgeClass }}
                                         border-red-200 bg-white
                                         text-red-700">

                                Block bermasalah: #{{ $invalidBlock }}

                            </span>

                        </div>

                    @endif

                </div>

            </div>

        </section>

    </div>

    {{-- =========================================
         DAFTAR BLOCK
    ========================================= --}}

    <section class="box-border w-full min-w-0
                    max-w-full rounded-xl
                    border border-[#e0e5df] bg-white">

        {{-- HEADER DAN LIVE FILTER --}}

        <div class="flex min-w-0 flex-wrap items-center
                    justify-between gap-3 border-b
                    border-[#e0e5df] px-5 py-4">

            <h2 class="shrink-0 text-base font-bold text-[#304c3f]">
                Daftar Block
            </h2>

            <form id="formFilterBlockchain"
                  method="GET"
                  action="{{ route('hrd.blockchain.index') }}"
                  class="flex min-w-0 flex-1 basis-[600px]
                         flex-wrap items-center justify-end gap-2">

                {{-- PENCARIAN BLOCK --}}

                <div class="relative min-w-0 flex-1
                            basis-[200px] max-w-[300px]">

                    <svg aria-hidden="true"
                         class="pointer-events-none absolute
                                left-3 top-1/2 h-4 w-4
                                -translate-y-1/2 text-gray-400"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">

                        <circle cx="11" cy="11" r="7"/>
                        <path d="m16 16 4 4"/>

                    </svg>

                    <input type="search"
                           id="searchBlockchain"
                           name="search"
                           value="{{ request('search') }}"
                           placeholder="Nomor block atau entity ID..."
                           aria-label="Cari nomor block atau entity ID"
                           autocomplete="off"
                           class="{{ $inputClass }} !pl-9">

                </div>

                {{-- FILTER JENIS DATA --}}

                <select id="filterEntityType"
                        name="entity_type"
                        aria-label="Filter jenis data blockchain"
                        class="{{ $inputClass }}
                               !w-[200px] cursor-pointer
                               max-sm:flex-1">

                    <option value="">Semua Jenis Data</option>

                    @foreach ($entityTypes as $type)

                        <option value="{{ $type }}"
                            @selected(request('entity_type') === $type)>

                            {{ $formatEntity($type) }}

                        </option>

                    @endforeach

                </select>

                {{-- RESET FILTER --}}

                <a id="resetFilterBlockchain"
                   href="{{ route('hrd.blockchain.index') }}"
                   class="{{ $buttonClass }}
                          {{ $outlineButtonClass }} w-[76px]">

                    Reset

                </a>

                {{-- FALLBACK TANPA JAVASCRIPT --}}

                <noscript>

                    <button type="submit"
                            class="{{ $buttonClass }}
                                   {{ $greenButtonClass }}">

                        Filter

                    </button>

                </noscript>

                {{-- TOTAL HASIL FILTER --}}

                <span id="totalHasilBlockchain"
                      role="status"
                      aria-live="polite"
                      class="inline-flex shrink-0 items-center
                             gap-2 px-2 text-xs text-gray-500">

                    {{ $memilikiTotal
                        ? 'Jumlah Hasil'
                        : 'Jumlah di Halaman' }}

                    <strong class="rounded-md bg-[#e8eee9]
                                   px-3 py-1.5 font-semibold
                                   tabular-nums text-[#304c3f]">

                        {{ $totalHasilFilter }}

                    </strong>

                </span>

            </form>

        </div>

        {{-- KETERANGAN TABEL --}}

        <div class="border-b border-[#e0e5df] px-5 py-3">

            <p class="text-xs leading-relaxed text-gray-500">
                Setiap block setelah genesis block terhubung
                dengan hash block sebelumnya.
                Tekan ikon salin untuk menyalin hash lengkap.
            </p>

        </div>

        {{-- STATUS LIVE FILTER --}}

        <div id="statusFilterBlockchain"
             role="status"
             aria-live="polite"
             class="sr-only">
        </div>

        {{-- =========================================
             HASIL FILTER DAN PAGINATION
        ========================================= --}}

        <div id="blockchainResults"
             aria-busy="false"
             class="min-w-0 transition-opacity duration-150">

            <div data-blockchain-table-wrapper
                 class="w-full min-w-0 overflow-x-auto
                        [scrollbar-width:thin]
                        [scrollbar-color:#c4d0c7_#f4f6f3]">

                <table class="w-full min-w-[1180px]
                              table-fixed border-collapse text-sm">

                    <colgroup>
                        <col class="w-[85px]">
                        <col class="w-[20%]">
                        <col class="w-[90px]">
                        <col>
                        <col>
                        <col>
                        <col class="w-[160px]">
                    </colgroup>

                    {{-- HEADER TABEL --}}

                    <thead class="border-b border-[#e0e5df]
                                  bg-[#f4f6f3]">

                        <tr>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">
                                Block
                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-left">
                                Jenis Data
                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">
                                Entity ID
                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-left">
                                Data Hash
                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-left">
                                Previous Hash
                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-left">
                                Block Hash
                            </th>

                            <th scope="col"
                                class="{{ $tableHeaderClass }} text-center">
                                Waktu
                            </th>

                        </tr>

                    </thead>

                    {{-- =========================================
                         DATA BLOCKCHAIN
                    ========================================= --}}

                    <tbody class="divide-y divide-[#e8ece8]">

                        @forelse ($blocks as $block)

                            <tr class="transition-colors duration-150
                                       hover:bg-[#fafbf9]">

                                {{-- NOMOR BLOCK --}}

                                <td class="{{ $tableBodyClass }} text-center">

                                    <span class="{{ $badgeClass }}
                                                 border-[#d3e3d6]
                                                 bg-[#edf3ee]
                                                 tabular-nums text-[#304c3f]">

                                        #{{ $block->block_number }}

                                    </span>

                                </td>

                                {{-- JENIS DATA --}}

                                <td class="{{ $tableBodyClass }}
                                           [overflow-wrap:anywhere]">

                                    @if ($block->entity_type === 'genesis')

                                        <span class="{{ $badgeClass }}
                                                     border-[#ead79c]
                                                     bg-[#fdf6df]
                                                     text-[#806719]">

                                            Genesis Block

                                        </span>

                                    @else

                                        <p class="font-semibold text-[#304c3f]">

                                            {{ $formatEntity($block->entity_type) }}

                                        </p>

                                    @endif

                                </td>

                                {{-- ENTITY ID --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center tabular-nums
                                           [overflow-wrap:anywhere]">

                                    {{ $block->entity_id ?? '-' }}

                                </td>

                                {{-- =========================================
                                     DATA HASH
                                     PREVIOUS HASH
                                     BLOCK HASH
                                ========================================= --}}

                                @foreach ($hashFields as $field => $label)

                                    @php
                                        $hash = $block->{$field};
                                    @endphp

                                    <td class="{{ $tableBodyClass }}">

                                        @if ($hash !== null && $hash !== '')

                                            <div class="flex min-w-0
                                                        items-center gap-1.5">

                                                {{-- HASH RINGKAS --}}

                                                <code title="{{ $hash }}"
                                                      class="block min-w-0
                                                             flex-1 truncate
                                                             rounded-md
                                                             bg-[#f4f6f3]
                                                             px-2 py-1.5
                                                             font-mono text-xs
                                                             text-gray-600">

                                                    {{ \Illuminate\Support\Str::limit($hash, 20) }}

                                                </code>

                                                {{-- SALIN HASH LENGKAP --}}

                                                <button type="button"
                                                        data-copy-hash="{{ $hash }}"
                                                        data-hash-label="{{ $label }}"
                                                        aria-label="Salin {{ $label }} block {{ $block->block_number }}"
                                                        title="Salin {{ $label }}"
                                                        class="inline-flex h-7 w-7
                                                               shrink-0 items-center
                                                               justify-center
                                                               rounded-md border
                                                               border-[#dce3dc]
                                                               bg-white
                                                               text-[#4c7b58]
                                                               transition-colors
                                                               hover:border-[#4c7b58]
                                                               hover:bg-[#edf3ee]
                                                               focus-visible:outline
                                                               focus-visible:outline-2
                                                               focus-visible:outline-[#4c7b58]">

                                                    <svg data-copy-icon
                                                         aria-hidden="true"
                                                         class="h-3.5 w-3.5"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="1.8"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round">

                                                        <rect x="8" y="8"
                                                              width="12"
                                                              height="12"
                                                              rx="2"/>

                                                        <path d="M16 8V6a2 2 0 0 0-2-2H6a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h2"/>

                                                    </svg>

                                                    <svg data-copied-icon
                                                         hidden
                                                         aria-hidden="true"
                                                         class="h-3.5 w-3.5
                                                                [&[hidden]]:!hidden"
                                                         viewBox="0 0 24 24"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="2"
                                                         stroke-linecap="round"
                                                         stroke-linejoin="round">

                                                        <path d="m5 12 4 4L19 6"/>

                                                    </svg>

                                                </button>

                                            </div>

                                        @else

                                            <span class="text-xs font-medium
                                                         text-gray-400">

                                                {{ $field === 'previous_hash'
                                                    ? 'NULL'
                                                    : '-' }}

                                            </span>

                                        @endif

                                    </td>

                                @endforeach

                                {{-- WAKTU PEMBUATAN BLOCK --}}

                                <td class="{{ $tableBodyClass }}
                                           text-center tabular-nums">

                                    <p class="whitespace-nowrap text-sm
                                              font-medium text-gray-700">

                                        {{ $block->created_at?->format('d-m-Y') ?? '-' }}

                                    </p>

                                    @if ($block->created_at)

                                        <p class="mt-1 text-xs text-gray-500">

                                            {{ $block->created_at->format('H:i:s') }}

                                        </p>

                                    @endif

                                </td>

                            </tr>

                        @empty

                            {{-- DATA BLOCK KOSONG --}}

                            <tr>

                                <td colspan="7"
                                    class="px-5 py-12 text-center">

                                    @if (
                                        request()->filled('search') ||
                                        request()->filled('entity_type')
                                    )

                                        <svg aria-hidden="true"
                                             class="mx-auto mb-3 h-10 w-10
                                                    text-[#9caf9f]"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.5"
                                             stroke-linecap="round">

                                            <circle cx="10" cy="10" r="6"/>
                                            <path d="m15 15 5 5"/>

                                        </svg>

                                        <p class="text-sm font-semibold text-gray-700">
                                            Block tidak ditemukan
                                        </p>

                                        <p class="mt-1.5 text-xs text-gray-500">
                                            Tidak ada block yang sesuai
                                            dengan pencarian atau filter.
                                        </p>

                                        <a href="{{ route('hrd.blockchain.index') }}"
                                           data-reset-blockchain
                                           class="mt-4 inline-block text-sm
                                                  font-semibold text-[#4c7b58]
                                                  hover:text-[#2c4a3e]
                                                  hover:underline">

                                            Reset Filter

                                        </a>

                                    @else

                                        <svg aria-hidden="true"
                                             class="mx-auto mb-3 h-10 w-10
                                                    text-[#9caf9f]"
                                             viewBox="0 0 24 24"
                                             fill="none"
                                             stroke="currentColor"
                                             stroke-width="1.5"
                                             stroke-linecap="round"
                                             stroke-linejoin="round">

                                            <rect x="3" y="3"
                                                  width="8" height="8" rx="2"/>

                                            <rect x="13" y="13"
                                                  width="8" height="8" rx="2"/>

                                            <path d="M11 7h6v6M7 11v6h6"/>

                                        </svg>

                                        <p class="text-sm font-semibold text-gray-700">
                                            Belum ada block blockchain
                                        </p>

                                        <p class="mt-1.5 text-xs text-gray-500">
                                            Block yang tercatat akan
                                            ditampilkan di sini.
                                        </p>

                                    @endif

                                </td>

                            </tr>

                        @endforelse

                    </tbody>

                </table>

            </div>

            {{-- =========================================
                 PAGINATION
            ========================================= --}}

            @if ($totalHasilFilter > 0 || $blocks->hasPages())

                <div class="min-w-0 border-t
                            border-[#e0e5df] px-5 py-4">

                    @if ($blocks->hasPages())

                        <div data-blockchain-pagination class="w-full">

                            {{ $blocks->withQueryString()->links() }}

                        </div>

                    @else

                        <p class="text-xs leading-relaxed text-gray-500">

                            Menampilkan

                            <strong class="font-semibold
                                           tabular-nums text-[#304c3f]">

                                {{ $blocks->firstItem() ?? 0 }}

                            </strong>

                            –

                            <strong class="font-semibold
                                           tabular-nums text-[#304c3f]">

                                {{ $blocks->lastItem() ?? 0 }}

                            </strong>

                            @if ($memilikiTotal)

                                dari

                                <strong class="font-semibold
                                               tabular-nums text-[#304c3f]">

                                    {{ $totalHasilFilter }}

                                </strong>

                            @endif

                            data block

                        </p>

                    @endif

                </div>

            @endif

        </div>

    </section>

    {{-- =========================================
         KETERANGAN VERIFIKASI
    ========================================= --}}

    <section class="{{ $sectionClass }}">

        <div class="{{ $sectionTitleClass }}">

            <span aria-hidden="true"
                  class="{{ $sectionLineClass }}">
            </span>

            <h2 class="text-base font-bold text-[#304c3f]">
                Informasi Verifikasi
            </h2>

        </div>

        <div class="mt-4 grid min-w-0 grid-cols-1
                    gap-3 md:grid-cols-2">

            {{-- VERIFIKASI BLOCKCHAIN --}}

            <div class="rounded-lg border border-[#e0e5df]
                        bg-[#fafbf9] p-4">

                <div class="flex items-start gap-3">

                    <div class="flex h-9 w-9 shrink-0
                                items-center justify-center
                                rounded-lg bg-[#e8eee9]
                                text-[#4c7b58]">

                        <svg aria-hidden="true"
                             class="h-5 w-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <path d="M12 22s8-4 8-11V5l-8-3-8 3v6c0 7 8 11 8 11Z"/>
                            <path d="m9 12 2 2 4-4"/>

                        </svg>

                    </div>

                    <div class="min-w-0">

                        <h3 class="text-sm font-semibold text-[#304c3f]">
                            Verifikasi Blockchain
                        </h3>

                        <p class="mt-1.5 text-xs leading-relaxed text-gray-500">
                            Digunakan untuk memeriksa integritas
                            block dan keterhubungan hash
                            dalam rangkaian blockchain.
                        </p>

                    </div>

                </div>

            </div>

            {{-- VERIFIKASI DATA --}}

            <div class="rounded-lg border border-[#e0e5df]
                        bg-[#fafbf9] p-4">

                <div class="flex items-start gap-3">

                    <div class="flex h-9 w-9 shrink-0
                                items-center justify-center
                                rounded-lg bg-[#e8eee9]
                                text-[#4c7b58]">

                        <svg aria-hidden="true"
                             class="h-5 w-5"
                             viewBox="0 0 24 24"
                             fill="none"
                             stroke="currentColor"
                             stroke-width="1.8"
                             stroke-linecap="round"
                             stroke-linejoin="round">

                            <ellipse cx="12" cy="5" rx="8" ry="3"/>
                            <path d="M4 5v7c0 4 16 4 16 0V5"/>
                            <path d="M4 12v7c0 4 16 4 16 0v-7"/>

                        </svg>

                    </div>

                    <div class="min-w-0">

                        <h3 class="text-sm font-semibold text-[#304c3f]">
                            Verifikasi Data
                        </h3>

                        <p class="mt-1.5 text-xs leading-relaxed text-gray-500">
                            Menjalankan pemeriksaan data melalui
                            fungsi verifikasi data yang tersedia
                            pada sistem.
                        </p>

                    </div>

                </div>

            </div>

        </div>

    </section>

    {{-- =========================================
         NOTIFIKASI SALIN HASH
    ========================================= --}}

    <div id="copyHashNotification"
         role="status"
         aria-live="polite"
         hidden
         class="fixed bottom-5 right-5 z-[100]
                max-w-[calc(100vw-40px)]
                rounded-lg border border-[#d3e3d6]
                bg-white px-4 py-3 text-sm
                font-medium text-[#304c3f]
                shadow-lg [&[hidden]]:!hidden">
    </div>

</div>

{{-- =========================================
     JAVASCRIPT LIVE FILTER DAN COPY HASH
========================================= --}}

<script>
    (() => {

        const page = document.getElementById('blockchainPage');

        if (!page) return;

        const form = page.querySelector('#formFilterBlockchain');
        const searchInput = page.querySelector('#searchBlockchain');
        const entityInput = page.querySelector('#filterEntityType');
        const resetButton = page.querySelector('#resetFilterBlockchain');

        const overview = page.querySelector('#blockchainOverview');
        const results = page.querySelector('#blockchainResults');
        const totalData = page.querySelector('#totalHasilBlockchain');

        const statusMessage = page.querySelector('#statusFilterBlockchain');
        const copyNotification = page.querySelector('#copyHashNotification');

        if (
            !form ||
            !searchInput ||
            !entityInput ||
            !resetButton ||
            !overview ||
            !results ||
            !totalData ||
            !statusMessage
        ) return;

        let debounceTimer = null;
        let requestController = null;
        let requestVersion = 0;
        let notificationTimer = null;

        const baseUrl = form.action;

        /*
        |--------------------------------------------------------------------------
        | MEMBUAT URL FILTER
        |--------------------------------------------------------------------------
        */

        const buildFilterUrl = () => {

            const url = new URL(
                baseUrl,
                window.location.origin
            );

            const search = searchInput.value.trim();
            const entityType = entityInput.value;

            if (search !== '') {
                url.searchParams.set('search', search);
            } else {
                url.searchParams.delete('search');
            }

            if (entityType !== '') {
                url.searchParams.set('entity_type', entityType);
            } else {
                url.searchParams.delete('entity_type');
            }

            // Filter baru dimulai dari halaman pertama.
            url.searchParams.delete('page');

            return url;

        };

        /*
        |--------------------------------------------------------------------------
        | MEMBATALKAN REQUEST SEBELUMNYA
        |--------------------------------------------------------------------------
        */

        const cancelPendingRequest = () => {

            clearTimeout(debounceTimer);

            debounceTimer = null;

            requestVersion++;

            if (requestController) {

                requestController.abort();
                requestController = null;

            }

        };

        /*
        |--------------------------------------------------------------------------
        | STATUS LOADING
        |--------------------------------------------------------------------------
        */

        const setLoading = loading => {

            results.setAttribute(
                'aria-busy',
                loading ? 'true' : 'false'
            );

            results.classList.toggle(
                'opacity-60',
                loading
            );

            results.toggleAttribute(
                'inert',
                loading
            );

        };

        /*
        |--------------------------------------------------------------------------
        | MEMUAT BLOCKCHAIN TANPA RELOAD
        |--------------------------------------------------------------------------
        */

        const loadBlockchain = async url => {

            cancelPendingRequest();

            const currentVersion = requestVersion;

            const controller = new AbortController();

            requestController = controller;

            setLoading(true);

            statusMessage.className = 'sr-only';

            statusMessage.textContent =
                'Memuat data blockchain.';

            try {

                const response = await fetch(url, {

                    method: 'GET',

                    headers: {
                        'Accept': 'text/html'
                    },

                    credentials: 'same-origin',

                    cache: 'no-store',

                    signal: controller.signal

                });

                if (!response.ok) {

                    throw new Error(
                        'Gagal memuat data blockchain.'
                    );

                }

                const html = await response.text();

                const newDocument = new DOMParser()
                    .parseFromString(html, 'text/html');

                const newResults = newDocument
                    .getElementById('blockchainResults');

                const newOverview = newDocument
                    .getElementById('blockchainOverview');

                const newTotal = newDocument
                    .getElementById('totalHasilBlockchain');

                if (
                    !newResults ||
                    !newOverview ||
                    !newTotal
                ) {

                    throw new Error(
                        'Data blockchain tidak ditemukan.'
                    );

                }

                // Cegah respons lama menimpa hasil terbaru.
                if (
                    currentVersion !== requestVersion ||
                    controller.signal.aborted
                ) return;

                /*
                 * Pertahankan posisi scroll horizontal.
                 */

                const oldWrapper = results.querySelector(
                    '[data-blockchain-table-wrapper]'
                );

                const scrollLeft = oldWrapper
                    ? oldWrapper.scrollLeft
                    : 0;

                /*
                 * Perbarui ringkasan, status, tabel dan pagination.
                 */

                overview.innerHTML =
                    newOverview.innerHTML;

                results.innerHTML =
                    newResults.innerHTML;

                totalData.innerHTML =
                    newTotal.innerHTML;

                const newWrapper = results.querySelector(
                    '[data-blockchain-table-wrapper]'
                );

                if (newWrapper) {

                    newWrapper.scrollLeft = scrollLeft;

                }

                /*
                 * Perbarui URL tanpa reload.
                 */

                window.history.replaceState(
                    window.history.state,
                    '',
                    url.toString()
                );

                statusMessage.className = 'sr-only';

                statusMessage.textContent =
                    'Data blockchain berhasil diperbarui.';

            } catch (error) {

                if (
                    error.name === 'AbortError' ||
                    currentVersion !== requestVersion
                ) return;

                console.error(error);

                statusMessage.className =
                    'mx-5 my-3 rounded-lg border ' +
                    'border-red-200 bg-red-50 ' +
                    'px-4 py-3 text-sm text-red-700';

                statusMessage.textContent =
                    'Gagal memperbarui data blockchain. ' +
                    'Silakan ulangi pencarian atau filter.';

            } finally {

                if (currentVersion === requestVersion) {

                    requestController = null;

                    setLoading(false);

                }

            }

        };

        /*
        |--------------------------------------------------------------------------
        | LIVE SEARCH
        |--------------------------------------------------------------------------
        */

        const scheduleSearch = () => {

            cancelPendingRequest();

            setLoading(true);

            debounceTimer = setTimeout(() => {

                loadBlockchain(buildFilterUrl());

            }, 300);

        };

        searchInput.addEventListener('input', event => {

            if (!event.isComposing) {

                scheduleSearch();

            }

        });

        searchInput.addEventListener(
            'compositionend',
            scheduleSearch
        );

        /*
        |--------------------------------------------------------------------------
        | FILTER JENIS DATA OTOMATIS
        |--------------------------------------------------------------------------
        */

        entityInput.addEventListener('change', () => {

            loadBlockchain(buildFilterUrl());

        });

        /*
        |--------------------------------------------------------------------------
        | CEGAH RELOAD FORM FILTER
        |--------------------------------------------------------------------------
        */

        form.addEventListener('submit', event => {

            event.preventDefault();

            loadBlockchain(buildFilterUrl());

        });

        /*
        |--------------------------------------------------------------------------
        | RESET FILTER
        |--------------------------------------------------------------------------
        */

        const resetFilter = () => {

            searchInput.value = '';
            entityInput.value = '';

            loadBlockchain(buildFilterUrl());

            searchInput.focus();

        };

        resetButton.addEventListener('click', event => {

            event.preventDefault();

            resetFilter();

        });

        /*
        |--------------------------------------------------------------------------
        | NOTIFIKASI SALIN HASH
        |--------------------------------------------------------------------------
        */

        const showCopyNotification = message => {

            if (!copyNotification) return;

            clearTimeout(notificationTimer);

            copyNotification.textContent = message;

            copyNotification.hidden = false;

            notificationTimer = setTimeout(() => {

                copyNotification.hidden = true;

            }, 2200);

        };

        /*
        |--------------------------------------------------------------------------
        | MENYALIN HASH LENGKAP
        |--------------------------------------------------------------------------
        */

        const copyHash = async button => {

            const hash = button.dataset.copyHash;

            const label = button.dataset.hashLabel || 'Hash';

            if (!hash) return;

            try {

                if (!navigator.clipboard || !window.isSecureContext) {

                    throw new Error(
                        'Clipboard tidak tersedia.'
                    );

                }

                await navigator.clipboard.writeText(hash);

                showCopyNotification(
                    `${label} berhasil disalin.`
                );

                const copyIcon = button.querySelector(
                    '[data-copy-icon]'
                );

                const copiedIcon = button.querySelector(
                    '[data-copied-icon]'
                );

                if (copyIcon && copiedIcon) {

                    copyIcon.classList.add('hidden');

                    copiedIcon.removeAttribute('hidden');

                    setTimeout(() => {

                        copyIcon.classList.remove('hidden');

                        copiedIcon.setAttribute('hidden', '');

                    }, 1500);

                }

            } catch (error) {

                // Fallback apabila clipboard tidak tersedia.
                window.prompt(
                    `Salin ${label} secara manual:`,
                    hash
                );

            }

        };

        /*
        |--------------------------------------------------------------------------
        | EVENT DELEGATION
        |--------------------------------------------------------------------------
        |
        | Tetap berfungsi setelah isi tabel diperbarui.
        |
        */

        page.addEventListener('click', event => {

            if (!(event.target instanceof Element)) return;

            /*
             * Salin hash.
             */

            const copyButton = event.target.closest(
                '[data-copy-hash]'
            );

            if (copyButton) {

                copyHash(copyButton);

                return;

            }

            /*
             * Reset ketika hasil pencarian kosong.
             */

            const resetEmpty = event.target.closest(
                '[data-reset-blockchain]'
            );

            if (resetEmpty) {

                event.preventDefault();

                resetFilter();

                return;

            }

            /*
             * Pagination tanpa reload.
             */

            const paginationLink = event.target.closest(
                '[data-blockchain-pagination] a[href]'
            );

            if (!paginationLink) return;

            if (
                event.ctrlKey ||
                event.metaKey ||
                event.shiftKey ||
                event.altKey
            ) return;

            const url = new URL(
                paginationLink.href,
                window.location.origin
            );

            if (url.origin !== window.location.origin) return;

            event.preventDefault();

            const search = searchInput.value.trim();

            const entityType = entityInput.value;

            const searchPagination =
                url.searchParams.get('search') || '';

            const entityPagination =
                url.searchParams.get('entity_type') || '';

            const filterSama =
                search === searchPagination &&
                entityType === entityPagination;

            loadBlockchain(
                filterSama
                    ? url
                    : buildFilterUrl()
            );

        });

        /*
        |--------------------------------------------------------------------------
        | BERSIHKAN REQUEST KETIKA MENINGGALKAN HALAMAN
        |--------------------------------------------------------------------------
        */

        window.addEventListener('pagehide', () => {

            cancelPendingRequest();

            clearTimeout(notificationTimer);

            setLoading(false);

            if (copyNotification) {

                copyNotification.hidden = true;

            }

        });

    })();
</script>

@endsection