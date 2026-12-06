
@php
    $monitoringMode = $monitoringMode ?? 'full';
@endphp

@if($monitoringMode === 'full')

@extends('layouts.hrd')

@section('title', 'Monitoring Sistem')
@section('page_title', 'Monitoring Sistem')

@section('content')

@endif

@if($monitoringMode === 'full')

<div id="monitoringDashboard" class="w-full max-w-none space-y-6 text-[#26352C]">

    {{-- ==================================================
         HEADER MONITORING
    ================================================== --}}

    <div class="relative flex flex-col gap-4 rounded-xl border border-[#D5E2D4] bg-[#EDF3EB] px-6 py-5 sm:flex-row sm:items-center sm:justify-between">

        <div class="absolute bottom-4 left-0 top-4 w-[5px] rounded-r-full bg-[#438452]"></div>

        <div>

            <h1 class="mb-1.5 text-2xl font-bold text-[#214B38]">
                Monitoring Sistem
            </h1>

            <p class="text-sm text-[#526557]">
                Pemantauan Data Warehouse, Blockchain,
                dan Sistem Komputasi Terdistribusi.
            </p>

        </div>

        <div class="flex flex-wrap items-center gap-3">

            {{-- AUTO REFRESH STATUS --}}

            <div class="inline-flex items-center gap-2 rounded-lg border border-[#CCE0CB] bg-white px-4 py-2.5">

                <span
                    id="monitoringLiveDot"
                    class="h-2.5 w-2.5 rounded-full bg-[#E3B535]"
                ></span>

                <span
                    id="monitoringLiveStatus"
                    class="text-xs font-bold text-[#214B38]"
                    aria-live="polite"
                >
                    Mengaktifkan Auto Refresh
                </span>

            </div>

            {{-- REFRESH BUTTON --}}

            <button
                type="button"
                id="monitoringRefreshButton"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#438452] px-5 py-2.5 text-sm font-bold text-white transition-colors hover:bg-[#356C42] disabled:cursor-not-allowed disabled:opacity-50"
            >

                <svg
                    id="monitoringRefreshIcon"
                    class="h-4 w-4"
                    fill="none"
                    viewBox="0 0 24 24"
                    stroke="currentColor"
                    stroke-width="2"
                >

                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        d="M20 11a8 8 0 10-2.3 5.7M20 4v7h-7"
                    />

                </svg>

                Refresh Data

            </button>

        </div>

    </div>

    {{-- ==================================================
         CONNECTION ERROR
    ================================================== --}}

    <div
        id="monitoringConnectionError"
        class="hidden rounded-lg border border-[#F0E4AF] bg-[#FDF7DF] px-5 py-3 text-sm text-[#82671F]"
        role="alert"
    >

        Sebagian data monitoring belum berhasil diperbarui.
        Periksa koneksi server atau database.
        Informasi yang ditampilkan mungkin belum terbaru.

    </div>

    {{-- ==================================================
         SUMMARY CARDS
    ================================================== --}}

    @php

        $summaryCards = [

            [
                'id' => 'summaryBlockchain',
                'title' => 'Blockchain Node',
                'value' => $blockchain['total_nodes'],
                'description' => ($blockchain['available'] ?? false) ? $blockchain['online_nodes'].' node merespons' : 'Status jaringan belum terverifikasi',
                'background' => 'bg-[#EAF3E9]',
                'border' => 'border-[#CCE0CB]',
                'accent' => 'bg-[#438452]',
            ],

            [
                'id' => 'summaryWorkers',
                'title' => 'Worker Tercatat',
                'value' => $distributed['available']
                    ? $distributed['total_workers']
                    : '—',
                'description' => 'Berdasarkan riwayat pekerjaan',
                'background' => 'bg-[#F0F4ED]',
                'border' => 'border-[#D9E3D4]',
                'accent' => 'bg-[#214B38]',
            ],

            [
                'id' => 'summaryEtl',
                'title' => 'ETL Completed',
                'value' => $distributed['available']
                    ? $distributed['etl_completed']
                    : '—',
                'description' => 'Pekerjaan ETL berhasil',
                'background' => 'bg-[#FDF7DF]',
                'border' => 'border-[#F0E4AF]',
                'accent' => 'bg-[#E8C94E]',
            ],

            [
                'id' => 'summaryQueue',
                'title' => 'Antrean Job',
                'value' => $distributed['available']
                    ? $distributed['queued_jobs']
                    : '—',
                'description' => 'Warehouse, blockchain, dan distributed',
                'background' => 'bg-[#F5F6EF]',
                'border' => 'border-[#DFE4D7]',
                'accent' => 'bg-[#438452]',
            ],

        ];

    @endphp

    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

        @foreach($summaryCards as $card)

            <div class="relative min-w-0 overflow-hidden rounded-xl border px-6 py-5 {{ $card['background'] }} {{ $card['border'] }}">

                <div class="absolute inset-x-0 top-0 h-1 {{ $card['accent'] }}"></div>

                <p class="mb-4 text-[13px] font-bold text-[#455B49]">

                    {{ $card['title'] }}

                </p>

                <h3
                    id="{{ $card['id'] }}"
                    class="mb-2 text-[34px] font-extrabold leading-tight text-[#214B38]"
                >

                    {{ $card['value'] }}

                </h3>

                <p
                    id="{{ $card['id'] }}Description"
                    class="text-xs leading-relaxed text-[#66766A]"
                >

                    {{ $card['description'] }}

                </p>

            </div>

        @endforeach

    </div>

@endif

{{-- ==================================================
     INFRASTRUCTURE MONITORING
     REFRESH EVERY 15 SECONDS
================================================== --}}

@if(in_array($monitoringMode, ['full', 'infrastructure'], true))

<div id="monitoringInfrastructure" class="min-w-0 space-y-6">

    {{-- WAREHOUSE ERROR --}}

    @if($warehouse['error'])

        <div class="rounded-lg border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700">

            {{ $warehouse['error'] }}

        </div>

    @endif

    {{-- ==================================================
         DATA WAREHOUSE
    ================================================== --}}

    <section class="overflow-hidden rounded-xl border border-[#DDE5DC] bg-white">

        <div class="relative border-b border-[#DDE5DC] bg-[#EDF3EB] px-6 py-4">

            <div class="absolute bottom-3 left-0 top-3 w-1 rounded-r-full bg-[#438452]"></div>

            <h2 class="text-[17px] font-bold text-[#214B38]">

                Data Warehouse

            </h2>

            <p class="mt-1 text-[13px] text-[#657367]">

                Status sinkronisasi dan penyimpanan data historis.

            </p>

        </div>

        <div class="p-5 sm:p-6">

            @php

                $checkpoint = $warehouse['checkpoint'];

                $etlStatus = $checkpoint->status ?? 'unknown';

                $etlStatusColor = match($etlStatus) {

                    'success' => 'text-[#438452]',

                    'failed' => 'text-red-700',

                    'partial', 'running' => 'text-[#82671F]',

                    default => 'text-[#657367]',

                };

            @endphp

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                {{-- ETL STATUS --}}

                <div class="rounded-lg border border-[#DDE5DC] p-4">

                    <p class="mb-2 text-sm text-[#657367]">

                        Status ETL

                    </p>

                    <h3 class="text-xl font-bold {{ $etlStatusColor }}">

                        {{ strtoupper($etlStatus) }}

                    </h3>

                </div>

                {{-- LAST SUCCESS --}}

                <div class="rounded-lg border border-[#DDE5DC] p-4">

                    <p class="mb-2 text-sm text-[#657367]">

                        Sinkronisasi Terakhir (WITA)

                    </p>

                    <h3 class="text-lg font-bold text-[#214B38]">

                        {{ !empty($checkpoint->last_success_at)
                            ? \Carbon\Carbon::parse(
                                $checkpoint->last_success_at,
                                'UTC'
                            )->setTimezone('Asia/Makassar')->format('d/m/Y H:i:s')
                            : '—' }}

                    </h3>

                </div>

                {{-- ETL DURATION --}}

                <div class="rounded-lg border border-[#DDE5DC] p-4">

                    <p class="mb-2 text-sm text-[#657367]">

                        Durasi ETL

                    </p>

                    <h3 class="text-xl font-bold text-[#214B38]">

                        {{ isset($checkpoint->duration_seconds)
                            ? number_format(
                                $checkpoint->duration_seconds,
                                4,
                                ',',
                                '.'
                            ).' s'
                            : '—' }}

                    </h3>

                </div>

            </div>

            {{-- ETL RECORD STATISTICS --}}

            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-3">

                @foreach([

                    'Data Baru' => 'records_inserted',

                    'Data Diperbarui' => 'records_updated',

                    'Data Tidak Berubah' => 'records_unchanged',

                ] as $label => $field)

                    <div class="rounded-lg bg-[#F5F8F3] p-4">

                        <p class="text-sm text-[#657367]">

                            {{ $label }}

                        </p>

                        <p class="mt-2 text-2xl font-bold text-[#214B38]">

                            {{ $checkpoint->{$field} ?? '—' }}

                        </p>

                    </div>

                @endforeach

            </div>

        </div>

    </section>

    {{-- BLOCKCHAIN CONSENSUS MONITORING --}}
    @php
        $networkStatus = $blockchain['status'] ?? 'unknown';
        $networkLabels = [
            'synchronized' => 'Tersinkronisasi',
            'pending_sync' => 'Menunggu Sinkronisasi',
            'waiting_for_nodes' => 'Menunggu Node',
            'partial_sync' => 'Sinkronisasi Sebagian',
            'quorum_not_reached' => 'Quorum Tidak Tercapai',
            'invalid_chain' => 'Chain Tidak Valid',
            'invalid_data' => 'Integritas Data Tidak Valid',
            'monitoring_error' => 'Monitoring Terganggu',
            'blocked' => 'Sinkronisasi Diblokir',
        ];
        $boolLabel = fn ($value) => $value === true ? 'Valid' : ($value === false ? 'Invalid' : 'Belum Terverifikasi');
        $boolColor = fn ($value) => $value === true ? 'text-[#438452]' : ($value === false ? 'text-red-700' : 'text-[#82671F]');
        $networkHealthy = ($blockchain['available'] ?? false)
            && ($blockchain['all_synchronized'] ?? false)
            && ($blockchain['chain_valid'] ?? null) === true
            && ($blockchain['data_integrity_valid'] ?? null) === true;
        $latestJob = $blockchain['latest_job'] ?? null;
        $latestResult = $blockchain['latest_result'] ?? [];
        $formatTime = fn ($value) => $value ? \Carbon\Carbon::parse($value, 'UTC')->setTimezone('Asia/Makassar')->format('d/m/Y H:i:s') : '—';
        $formatDuration = fn ($value) => $value !== null ? number_format((float) $value, 4, ',', '.').' s' : '—';
        $statusColor = fn ($status) => match($status) {
            'completed', 'synchronized' => 'bg-[#EAF3E9] text-[#214B38]',
            'failed', 'offline', 'invalid_chain', 'invalid_data', 'chain_conflict', 'blocked', 'quorum_not_reached' => 'bg-red-50 text-red-700',
            default => 'bg-[#FDF7DF] text-[#82671F]',
        };
    @endphp

    <section class="overflow-hidden rounded-xl border border-[#DDE5DC] bg-white">
        <div class="relative border-b border-[#DDE5DC] bg-[#EDF3EB] px-6 py-4">
            <div class="absolute bottom-3 left-0 top-3 w-1 rounded-r-full bg-[#438452]"></div>
            <h2 class="text-[17px] font-bold text-[#214B38]">Blockchain Consensus Monitoring</h2>
            <p class="mt-1 text-[13px] text-[#657367]">Pemantauan ledger pusat, konsensus validator, dan integritas data.</p>
        </div>
        <div class="space-y-6 p-5 sm:p-6">
            @if(!empty($blockchain['error']))
                <div class="rounded-lg border border-[#F0E4AF] bg-[#FDF7DF] p-4 text-sm text-[#82671F]" role="alert">{{ $blockchain['error'] }}</div>
            @endif
            <div class="flex flex-wrap items-center justify-between gap-3">
                <p class="break-all text-sm text-[#657367]">Network: <strong class="text-[#214B38]">{{ $blockchain['network_id'] ?? '—' }}</strong></p>
                <span class="rounded-md px-3 py-1.5 text-xs font-bold {{ $networkHealthy ? 'bg-[#EAF3E9] text-[#214B38]' : ($networkStatus === 'synchronized' ? 'bg-[#FDF7DF] text-[#82671F]' : $statusColor($networkStatus)) }}">
                    {{ $networkStatus === 'synchronized' && !$networkHealthy ? 'Sinkronisasi Tercapai / Integritas Perlu Diperiksa' : ($networkLabels[$networkStatus] ?? ucfirst(str_replace('_', ' ', $networkStatus))) }}
                </span>
            </div>
            <div class="grid grid-cols-2 gap-3 xl:grid-cols-4">
                @foreach([
                    'Blok Pusat' => $blockchain['central_block_number'] ?? '—',
                    'Validator Siap' => ($blockchain['available'] ?? false) ? $blockchain['ready_validators'].'/'.$blockchain['total_validators'] : '—',
                    'Minimum Quorum' => isset($blockchain['required_votes']) ? $blockchain['required_votes'].'/'.$blockchain['total_validators'] : '—',
                    'Node Tersinkronisasi' => ($blockchain['available'] ?? false) ? $blockchain['synchronized_nodes'].'/'.$blockchain['total_nodes'] : '—',
                ] as $label => $value)
                    <div class="rounded-lg border border-[#DDE5DC] p-4"><p class="text-xs font-semibold text-[#657367]">{{ $label }}</p><p class="mt-2 text-2xl font-bold text-[#214B38]">{{ $value }}</p></div>
                @endforeach
            </div>
            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4">
                @foreach(['Validitas Chain' => $blockchain['chain_valid'] ?? null, 'Integritas Data' => $blockchain['data_integrity_valid'] ?? null] as $label => $value)
                    <div class="rounded-lg border border-[#DDE5DC] p-4"><p class="text-xs text-[#657367]">{{ $label }}</p><p class="mt-2 font-bold {{ $boolColor($value) }}">{{ $boolLabel($value) }}</p></div>
                @endforeach
                <div class="rounded-lg border border-[#DDE5DC] p-4"><p class="text-xs text-[#657367]">Ketersediaan Quorum</p><p class="mt-2 font-bold {{ $boolColor($blockchain['quorum_available'] ?? null) }}">{{ ($blockchain['quorum_available'] ?? null) === true ? 'Tersedia' : (($blockchain['quorum_available'] ?? null) === false ? 'Tidak Tersedia' : 'Belum Terverifikasi') }}</p></div>
                <div class="rounded-lg border border-[#DDE5DC] p-4"><p class="text-xs text-[#657367]">Blok Berikutnya</p><p class="mt-2 font-bold text-[#214B38]">{{ $blockchain['next_block'] ?? '—' }}</p></div>
            </div>
            @if(($blockchain['chain_valid'] ?? null) === false || ($blockchain['data_integrity_valid'] ?? null) === false)
                <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700" role="alert">
                    <p class="font-bold">Peringatan Integritas Blockchain</p>
                    @if(($blockchain['chain_valid'] ?? null) === false)
                        <p class="mt-1">{{ $blockchain['chain_message'] ?? 'Chain tidak valid.' }} Blok: {{ $blockchain['invalid_chain_block'] ?? '—' }}</p>
                    @endif
                    @foreach($blockchain['invalid_blocks'] ?? [] as $invalid)
                        <p class="mt-1">Blok {{ $invalid['block_number'] ?? '—' }}: {{ $invalid['reason'] ?? 'Integritas tidak valid.' }}</p>
                    @endforeach
                </div>
            @endif
            <div class="relative rounded-lg border border-[#D5E2D4] bg-[#EDF3EB] px-5 py-3"><div class="absolute bottom-2 left-0 top-2 w-1 rounded-r-full bg-[#438452]"></div><h3 class="font-bold text-[#214B38]">Topologi Jaringan Blockchain</h3></div>
            <div class="mx-auto max-w-lg rounded-xl border border-[#CCE0CB] bg-[#F5F8F3] p-5 text-center">
                <p class="text-xs font-semibold uppercase tracking-wide text-[#657367]">Central Ledger</p>
                <p class="mt-2 text-3xl font-bold text-[#214B38]">{{ $blockchain['central_block_number'] ?? '—' }}</p>
                <p class="text-xs text-[#657367]">Nomor blok terakhir</p>
                <p class="mt-3 break-all font-mono text-xs text-[#526557]">{{ $blockchain['central_block_hash'] ?? '—' }}</p>
            </div>
            @if(count($blockchain['nodes'] ?? []) === 3)
            <div class="mx-auto hidden h-9 w-full max-w-[75%] lg:block" aria-hidden="true"><svg viewBox="0 0 300 36" preserveAspectRatio="none" class="h-full w-full" fill="none" stroke="#438452" stroke-width="1.5"><path d="M150 0V18M25 36V18H275V36M150 18V36" vector-effect="non-scaling-stroke"/></svg></div>
            @endif
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-3">
                @forelse($blockchain['nodes'] ?? [] as $node)
                    @php
                        $nodeStatus = $node['status'] ?? 'unknown';
                        $nodeOnline = ($node['online'] ?? false) === true;
                        $nodeLabel = match($nodeStatus) {
                            'synchronized' => 'Tersinkronisasi', 'behind' => 'Tertinggal', 'offline', 'unreachable' => 'Offline', 'chain_conflict' => 'Konflik Chain', 'invalid_validator' => 'Validator Tidak Valid', default => ucfirst(str_replace('_', ' ', $nodeStatus)),
                        };
                    @endphp
                    <div class="min-w-0 rounded-xl border border-[#DDE5DC] p-5">
                        <div class="flex flex-wrap items-start justify-between gap-2"><div><h4 class="font-bold text-[#214B38]">{{ $node['name'] ?? $node['node_id'] }}</h4><p class="mt-1 break-all text-xs text-[#657367]">{{ $node['url'] ?? '—' }}</p></div><span class="rounded-md px-2.5 py-1 text-xs font-bold {{ $statusColor($nodeStatus) }}">{{ $nodeLabel }}</span></div>
                        <dl class="mt-4 space-y-3 border-t border-[#E7ECE6] pt-4 text-sm">
                            @foreach(['Koneksi' => $nodeOnline ? 'Online' : ($nodeStatus === 'offline' || $nodeStatus === 'unreachable' ? 'Offline' : 'Belum Terverifikasi'), 'Total Blok' => $node['total_blocks'] ?? '—', 'Blok Tertinggal' => $node['missing_blocks'] ?? '—', 'Total Vote' => $node['total_votes'] ?? '—', 'Total Commit' => $node['total_commits'] ?? '—'] as $label => $value)
                                <div class="flex justify-between gap-3"><dt class="text-[#657367]">{{ $label }}</dt><dd class="text-right font-semibold text-[#214B38]">{{ $value }}</dd></div>
                            @endforeach
                            <div class="flex justify-between gap-3"><dt class="text-[#657367]">Validitas Chain</dt><dd class="font-semibold {{ $boolColor($node['chain_valid'] ?? null) }}">{{ $boolLabel($node['chain_valid'] ?? null) }}</dd></div>
                        </dl>
                        <p class="mt-4 break-all border-t border-[#E7ECE6] pt-3 font-mono text-[11px] text-[#657367]">{{ $node['block_hash'] ?? 'Hash belum tersedia' }}</p>
                        @if(!empty($node['error']))<p class="mt-2 text-xs text-[#82671F]">{{ $node['error'] }}</p>@endif
                    </div>
                @empty
                    <p class="col-span-full text-sm text-[#657367]">Belum ada informasi validator.</p>
                @endforelse
            </div>
            <div class="relative rounded-lg border border-[#D5E2D4] bg-[#EDF3EB] px-5 py-3"><div class="absolute bottom-2 left-0 top-2 w-1 rounded-r-full bg-[#438452]"></div><h3 class="font-bold text-[#214B38]">Informasi Konsensus dan Integritas</h3></div>
            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <dl class="space-y-3 rounded-lg border border-[#DDE5DC] p-4 text-sm">
                    @foreach(['Algoritma Konsensus' => $blockchain['algorithm'] ?? '—', 'Digital Signature' => $blockchain['signature_algorithm'] ?? '—', 'Algoritma Hash' => $blockchain['hash_algorithm'] ?? '—', 'Checkpoint Terpercaya' => $blockchain['checkpoint_number'] ?? '—'] as $label => $value)
                        <div class="flex justify-between gap-3"><dt class="text-[#657367]">{{ $label }}</dt><dd class="text-right font-semibold text-[#214B38]">{{ $value }}</dd></div>
                    @endforeach
                </dl>
                <dl class="space-y-3 rounded-lg border border-[#DDE5DC] p-4 text-sm">
                    @foreach(['Snapshot Diperiksa' => $blockchain['checked_snapshots'] ?? '—', 'Snapshot Dilewati' => $blockchain['skipped_snapshots'] ?? '—', 'Blok Data Tidak Valid' => isset($blockchain['data_integrity_valid']) ? count($blockchain['invalid_blocks'] ?? []) : '—', 'Node Tidak Tersedia' => $blockchain['unavailable_nodes'] ?? '—', 'Node Diblokir' => $blockchain['blocked_nodes'] ?? '—'] as $label => $value)
                        <div class="flex justify-between gap-3"><dt class="text-[#657367]">{{ $label }}</dt><dd class="text-right font-semibold text-[#214B38]">{{ $value }}</dd></div>
                    @endforeach
                </dl>
            </div>
            <div class="relative rounded-lg border border-[#D5E2D4] bg-[#EDF3EB] px-5 py-3"><div class="absolute bottom-2 left-0 top-2 w-1 rounded-r-full bg-[#438452]"></div><h3 class="font-bold text-[#214B38]">Pekerjaan Blockchain</h3></div>
            <div class="grid grid-cols-2 gap-3 md:grid-cols-3 xl:grid-cols-6">
                @foreach(['total_jobs'=>'Total Job','completed_jobs'=>'Completed','failed_jobs'=>'Failed','processing_jobs'=>'Processing','retrying_jobs'=>'Retrying','queued_jobs'=>'Antrean Aktif'] as $field => $label)
                    <div class="rounded-lg border border-[#DDE5DC] p-4"><p class="text-xs text-[#657367]">{{ $label }}</p><p class="mt-2 text-2xl font-bold {{ $field === 'failed_jobs' && ($blockchain[$field] ?? 0) > 0 ? 'text-red-700' : 'text-[#214B38]' }}">{{ $blockchain[$field] ?? '—' }}</p></div>
                @endforeach
            </div>
            <div class="rounded-lg border border-[#DDE5DC] p-5">
                <div class="mb-4 flex flex-wrap items-center justify-between gap-2"><h3 class="font-bold text-[#214B38]">Hasil Konsensus Terakhir</h3>@if($latestJob)<span class="rounded-md px-3 py-1 text-xs font-bold {{ $statusColor($latestJob->status) }}">Job #{{ $latestJob->id }} · {{ ucfirst($latestJob->status) }}</span>@endif</div>
                @if($latestJob)
                    @if(in_array($latestJob->status, ['pending','processing','retrying'], true))<p class="mb-3 text-xs text-[#82671F]">Job belum selesai. Hasil yang tersedia dapat berasal dari percobaan sebelumnya.</p>@endif
                    <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-3 text-sm">
                        @foreach(['Blok Diproses' => $latestResult['processed_block'] ?? '—', 'Vote Valid / Minimum' => isset($latestResult['valid_votes'], $latestResult['required_votes']) ? $latestResult['valid_votes'].'/'.$latestResult['required_votes'] : '—', 'Quorum Tercapai' => isset($latestResult['quorum_reached']) ? ($latestResult['quorum_reached'] ? 'Ya' : 'Tidak') : '—', 'Sumber Sertifikat' => match($latestResult['certificate_source'] ?? null) {'new_votes'=>'Vote Baru','existing_certificate'=>'Sertifikat Tersedia',default=>'—'}, 'Node Commit' => $latestResult['committed_nodes'] ?? '—', 'Worker Hasil' => $latestResult['worker_id'] ?? '—', 'Percobaan Hasil' => $latestResult['attempt'] ?? '—', 'Durasi Hasil' => $formatDuration($latestResult['duration_seconds'] ?? null), 'Waktu Selesai (WITA)' => $formatTime($latestJob->finished_at)] as $label => $value)
                            <div class="rounded-md bg-[#F5F8F3] p-3"><dt class="text-xs text-[#657367]">{{ $label }}</dt><dd class="mt-1 break-words font-semibold text-[#214B38]">{{ $value }}</dd></div>
                        @endforeach
                    </dl>
                    <p class="mt-3 text-xs text-[#657367]">{{ $latestResult['message'] ?? 'Belum ada hasil konsensus.' }}</p>
                @else
                    <p class="text-sm text-[#657367]">Belum ada pekerjaan Blockchain.</p>
                @endif
            </div>
            <div class="overflow-hidden rounded-lg border border-[#DDE5DC]">
                <div class="relative border-b border-[#DDE5DC] bg-[#EDF3EB] px-5 py-3"><div class="absolute bottom-2 left-0 top-2 w-1 rounded-r-full bg-[#438452]"></div><h3 class="font-bold text-[#214B38]">Riwayat Sinkronisasi Blockchain</h3></div>
                <div class="w-full overflow-x-auto">
                    <table class="w-full min-w-[1080px] border-collapse text-left text-[13px]">
                        <thead class="bg-[#F5F8F3]"><tr>@foreach(['Job','Blok','Worker','Vote / Minimum','Konsensus','Sinkronisasi','Attempts','Durasi','Selesai (WITA)','Status'] as $heading)<th class="whitespace-nowrap px-4 py-3 text-xs font-bold text-[#214B38]">{{ $heading }}</th>@endforeach</tr></thead>
                        <tbody class="divide-y divide-[#E7ECE6]">
                            @forelse($blockchain['recent_jobs'] ?? [] as $job)
                                @php $result = $job->result ?? []; @endphp
                                <tr class="even:bg-[#FCFDFB] hover:bg-[#F5F8F3]">
                                    <td class="px-4 py-3 font-semibold text-[#214B38]">#{{ $job->id }}</td>
                                    <td class="px-4 py-3">{{ $result['processed_block'] ?? data_get($job->payload, 'next_block', '—') }}</td>
                                    <td class="px-4 py-3">{{ $job->worker_id ?? '—' }}</td>
                                    <td class="px-4 py-3">{{ isset($result['valid_votes'], $result['required_votes']) ? $result['valid_votes'].'/'.$result['required_votes'] : '—' }}</td>
                                    <td class="px-4 py-3 {{ $boolColor($result['quorum_reached'] ?? null) }}">{{ isset($result['quorum_reached']) ? ($result['quorum_reached'] ? 'Tercapai' : 'Tidak Tercapai') : '—' }}</td>
                                    <td class="px-4 py-3">{{ isset($result['sync_status']) ? ($networkLabels[$result['sync_status']] ?? ucfirst(str_replace('_',' ',$result['sync_status']))) : '—' }}</td>
                                    <td class="px-4 py-3">{{ $job->attempts }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $formatDuration($job->duration_seconds) }}</td>
                                    <td class="whitespace-nowrap px-4 py-3">{{ $formatTime($job->finished_at) }}</td>
                                    <td class="px-4 py-3"><span class="whitespace-nowrap rounded-md px-2.5 py-1 text-xs font-bold {{ $statusColor($job->status) }}">{{ ucfirst($job->status) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="10" class="px-5 py-8 text-center text-sm text-[#657367]">Belum ada riwayat sinkronisasi Blockchain.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                <p class="border-t border-[#DDE5DC] px-5 py-3 text-xs text-[#657367]">Status pekerjaan adalah riwayat eksekusi, bukan status jaringan saat ini. Hasil job aktif dapat berasal dari percobaan sebelumnya.</p>
            </div>
            <p class="text-xs text-[#657367]">Pemeriksaan terakhir (WITA): {{ $formatTime($blockchain['checked_at'] ?? null) }}. Checkpoint historis tidak menyatakan seluruh blok lama memiliki sertifikat konsensus. Latensi tidak diukur pada monitoring ini.</p>
        </div>
    </section>

</div>

@endif

{{-- ==================================================
     DISTRIBUTED SYSTEM MONITORING
     REFRESH EVERY 5 SECONDS
================================================== --}}

@if(in_array($monitoringMode, ['full', 'distributed'], true))

<div id="monitoringDistributed" class="min-w-0 space-y-6">

    {{-- DISTRIBUTED MONITORING ERROR --}}

    @if($distributed['error'])

        <div class="rounded-lg border border-red-200 bg-red-50 px-5 py-3 text-sm text-red-700">

            {{ $distributed['error'] }}

        </div>

    @endif

    {{-- ==================================================
         DISTRIBUTED JOB PROCESSING
    ================================================== --}}

    <section class="overflow-hidden rounded-xl border border-[#DDE5DC] bg-white">

        <div class="relative border-b border-[#DDE5DC] bg-[#EDF3EB] px-6 py-4">

            <div class="absolute bottom-3 left-0 top-3 w-1 rounded-r-full bg-[#438452]"></div>

            <h2 class="text-[17px] font-bold text-[#214B38]">

                Sistem Komputasi Terdistribusi

            </h2>

            <p class="mt-1 text-[13px] text-[#657367]">

                Riwayat pemrosesan pekerjaan dan mekanisme pemulihan.

            </p>

        </div>

        <div class="space-y-5 p-5 sm:p-6">

            {{-- JOB SUMMARY --}}

            <div class="grid grid-cols-2 gap-3 xl:grid-cols-5">

                @foreach([

                    'Completed' => 'completed_jobs',

                    'Pending' => 'pending_jobs',

                    'Processing' => 'processing_jobs',

                    'Retrying' => 'retrying_jobs',

                    'Failed' => 'failed_jobs',

                ] as $label => $field)

                    <div class="rounded-lg border border-[#DDE5DC] p-4">

                        <p class="text-xs font-semibold text-[#657367]">

                            {{ $label }}

                        </p>

                        <p class="mt-2 text-2xl font-bold {{ $field === 'failed_jobs'
                            && $distributed[$field] > 0
                            ? 'text-red-700'
                            : 'text-[#214B38]' }}">

                            {{ $distributed['available']
                                ? $distributed[$field]
                                : '—' }}

                        </p>

                    </div>

                @endforeach

            </div>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-3">
                @foreach(['warehouse' => 'Warehouse', 'blockchain' => 'Blockchain', 'distributed' => 'Distributed'] as $queue => $label)
                    <div class="rounded-lg border border-[#DDE5DC] bg-[#F5F8F3] p-4">
                        <p class="text-xs text-[#657367]">Antrean {{ $label }}</p>
                        <p class="mt-2 text-xl font-bold text-[#214B38]">{{ $distributed['available'] ? ($distributed['queue_breakdown'][$queue] ?? '—') : '—' }}</p>
                    </div>
                @endforeach
            </div>

            {{-- ==================================================
                 WORKER HEARTBEAT MONITORING
            ================================================== --}}

            <div class="space-y-5">

                <div class="relative rounded-lg border border-[#D5E2D4] bg-[#EDF3EB] px-5 py-4">

                    <div class="absolute bottom-3 left-0 top-3 w-1 rounded-r-full bg-[#438452]"></div>

                    <h3 class="text-[16px] font-bold text-[#214B38]">

                        Status Queue Worker

                    </h3>

                    <p class="mt-1 text-[13px] text-[#657367]">

                        Pemantauan status worker berdasarkan heartbeat terakhir.

                    </p>

                </div>

                @if(!$workerHeartbeat['available'])

                    <div class="rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-700">

                        {{ $workerHeartbeat['error'] }}

                    </div>

                @else

                    {{-- WORKER SUMMARY --}}

                    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">

                        @foreach([

                            [
                                'label' => 'Total Worker',
                                'value' => $workerHeartbeat['total_workers'],
                                'color' => 'text-[#214B38]',
                            ],

                            [
                                'label' => 'Online / Idle',
                                'value' => $workerHeartbeat['online_workers'],
                                'color' => 'text-[#438452]',
                            ],

                            [
                                'label' => 'Processing',
                                'value' => $workerHeartbeat['processing_workers'],
                                'color' => 'text-[#927321]',
                            ],

                            [
                                'label' => 'Offline',
                                'value' => $workerHeartbeat['offline_workers'],
                                'color' => 'text-red-700',
                            ],

                        ] as $item)

                            <div class="rounded-lg border border-[#DDE5DC] bg-white p-4">

                                <p class="text-xs font-semibold text-[#657367]">

                                    {{ $item['label'] }}

                                </p>

                                <h4 class="mt-2 text-2xl font-extrabold {{ $item['color'] }}">

                                    {{ $item['value'] }}

                                </h4>

                            </div>

                        @endforeach

                    </div>

                    {{-- WORKER HEARTBEAT CARDS --}}

                    <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">

                        @forelse($workerHeartbeat['workers'] as $worker)

                            @php

                                $statusStyle = match($worker['status']) {

                                    'online' => [

                                        'dot' => 'bg-[#438452]',

                                        'badge' => 'bg-[#EAF3E9] text-[#214B38]',

                                        'label' => 'Online',

                                    ],

                                    'processing' => [

                                        'dot' => 'bg-[#E3B535]',

                                        'badge' => 'bg-[#FDF7DF] text-[#82671F]',

                                        'label' => 'Processing',

                                    ],

                                    default => [

                                        'dot' => 'bg-red-600',

                                        'badge' => 'bg-red-50 text-red-700',

                                        'label' => 'Offline',

                                    ],

                                };

                            @endphp

                            <div class="min-w-0 overflow-hidden rounded-xl border border-[#DDE5DC] bg-white">

                                {{-- HEADER WORKER --}}

                                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-[#DDE5DC] bg-[#F5F8F3] px-5 py-4">

                                    <div class="flex min-w-0 items-center gap-3">

                                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg border border-[#D5E2D4] bg-white text-[#438452]">

                                            <svg
                                                class="h-6 w-6"
                                                fill="none"
                                                viewBox="0 0 24 24"
                                                stroke="currentColor"
                                                stroke-width="1.6"
                                            >

                                                <rect
                                                    x="3"
                                                    y="3"
                                                    width="18"
                                                    height="7"
                                                    rx="2"
                                                />

                                                <rect
                                                    x="3"
                                                    y="14"
                                                    width="18"
                                                    height="7"
                                                    rx="2"
                                                />

                                                <path d="M7 6.5h.01M7 17.5h.01M12 6.5h5M12 17.5h5"/>

                                            </svg>

                                        </div>

                                        <div class="min-w-0">

                                            <h4 class="break-all font-bold text-[#214B38]">

                                                {{ $worker['worker_id'] }}

                                            </h4>

                                            <p class="text-[11px] text-[#657367]">

                                                Queue Worker

                                            </p>

                                        </div>

                                    </div>

                                    <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-md px-2.5 py-1.5 text-xs font-bold {{ $statusStyle['badge'] }}">

                                        <span class="h-2 w-2 rounded-full {{ $statusStyle['dot'] }}"></span>

                                        {{ $statusStyle['label'] }}

                                    </span>

                                </div>

                                {{-- WORKER DETAILS --}}

                                <div class="space-y-3 p-5 text-[13px]">

                                    {{-- PROCESS ID --}}

                                    <div class="flex items-start justify-between gap-3">

                                        <span class="text-[#657367]">

                                            Process ID

                                        </span>

                                        <strong class="text-[#214B38]">

                                            {{ $worker['process_id'] }}

                                        </strong>

                                    </div>

                                    {{-- HOSTNAME --}}

                                    <div class="flex items-start justify-between gap-3">

                                        <span class="text-[#657367]">

                                            Hostname

                                        </span>

                                        <strong class="min-w-0 break-all text-right text-[#214B38]">

                                            {{ $worker['hostname'] }}

                                        </strong>

                                    </div>

                                    {{-- CONNECTION --}}

                                    <div class="flex items-start justify-between gap-3">

                                        <span class="text-[#657367]">

                                            Connection

                                        </span>

                                        <strong class="text-[#214B38]">

                                            {{ $worker['queue_connection'] ?? '—' }}

                                        </strong>

                                    </div>

                                    {{-- QUEUE --}}

                                    <div class="flex items-start justify-between gap-3">

                                        <span class="text-[#657367]">

                                            Queue

                                        </span>

                                        <strong class="min-w-0 break-all text-right text-[#214B38]">

                                            {{ $worker['queue_name'] ?? '—' }}

                                        </strong>

                                    </div>

                                    {{-- HEARTBEAT AGE --}}

                                    <div class="flex items-start justify-between gap-3">

                                        <span class="text-[#657367]">

                                            Heartbeat Age

                                        </span>

                                        <strong class="{{ $worker['status'] === 'offline'
                                            ? 'text-red-700'
                                            : ($worker['status'] === 'processing'
                                                ? 'text-[#82671F]'
                                                : 'text-[#438452]') }}">

                                            {{ $worker['heartbeat_age'] !== null
                                                ? $worker['heartbeat_age'].' detik'
                                                : '—' }}

                                        </strong>

                                    </div>

                                    {{-- LAST HEARTBEAT --}}

                                    <div class="border-t border-[#E7ECE6] pt-3">

                                        <p class="mb-1 text-xs text-[#657367]">

                                            Heartbeat Terakhir (WITA)

                                        </p>

                                        <p class="font-semibold text-[#214B38]">

                                            {{ $worker['last_heartbeat_at']
                                                ? $worker['last_heartbeat_at']
                                                    ->copy()
                                                    ->setTimezone('Asia/Makassar')
                                                    ->format('d/m/Y H:i:s')
                                                : '—' }}

                                        </p>

                                    </div>

                                    {{-- CURRENT JOB --}}

                                    @if($worker['status'] === 'processing')

                                        <div class="rounded-lg border border-[#F0E4AF] bg-[#FDF7DF] p-3">

                                            <p class="mb-1 text-xs font-semibold text-[#82671F]">

                                                Pekerjaan Terakhir Terdeteksi

                                            </p>

                                            <p class="break-all text-xs text-[#82671F]">

                                                {{ $worker['current_job'] ?? '—' }}

                                            </p>

                                        </div>

                                    @endif

                                </div>

                            </div>

                        @empty

                            <div class="col-span-full rounded-lg border border-[#DDE5DC] p-6 text-center text-sm text-[#657367]">

                                Belum ada Queue Worker yang terdaftar.

                            </div>

                        @endforelse

                    </div>

                    <p class="text-xs leading-relaxed text-[#657367]">

                        Status diperbarui otomatis setiap 5 detik saat halaman aktif.
                        Worker idle dianggap offline jika heartbeat melebihi
                        30 detik. Worker yang sedang memproses pekerjaan
                        memiliki batas 330 detik.

                    </p>

                @endif

            </div>

            {{-- ==================================================
                 QUEUE WORKER HISTORY
            ================================================== --}}

            <h3 class="font-bold text-[#214B38]">

                Riwayat Queue Worker

            </h3>

            <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                @forelse($distributed['workers'] as $worker)

                    <div class="min-w-0 rounded-lg border border-[#DDE5DC] bg-[#F5F8F3] p-5">

                        <h4 class="mb-4 font-bold text-[#214B38]">

                            {{ $worker->worker_id }}

                        </h4>

                        <div class="space-y-3 text-sm">

                            {{-- TOTAL JOB --}}

                            <div class="flex justify-between gap-3">

                                <span>

                                    Total Job

                                </span>

                                <strong>

                                    {{ $worker->total_jobs }}

                                </strong>

                            </div>

                            {{-- COMPLETED JOB --}}

                            <div class="flex justify-between gap-3">

                                <span>

                                    Completed

                                </span>

                                <strong class="text-[#438452]">

                                    {{ $worker->completed_jobs }}

                                </strong>

                            </div>

                            {{-- FAILED JOB --}}

                            <div class="flex justify-between gap-3">

                                <span>

                                    Failed

                                </span>

                                <strong class="{{ $worker->failed_jobs > 0
                                    ? 'text-red-700'
                                    : 'text-[#26352C]' }}">

                                    {{ $worker->failed_jobs }}

                                </strong>

                            </div>

                            {{-- LAST ACTIVITY --}}

                            <div class="border-t border-[#DDE5DC] pt-3">

                                <p class="text-xs text-[#657367]">

                                    Aktivitas terakhir (WITA)

                                </p>

                                <p class="mt-1 text-xs font-semibold text-[#214B38]">

                                    {{ $worker->last_activity
                                        ? \Carbon\Carbon::parse(
                                            $worker->last_activity,
                                            'UTC'
                                        )->setTimezone('Asia/Makassar')->format('d/m/Y H:i:s')
                                        : '—' }}

                                </p>

                            </div>

                        </div>

                    </div>

                @empty

                    <p class="col-span-full text-sm text-[#657367]">

                        Belum ada riwayat worker.

                    </p>

                @endforelse

            </div>

            <p class="text-xs leading-relaxed text-[#657367]">

                Riwayat Queue Worker menampilkan akumulasi pekerjaan
                yang tercatat. Status aktif worker ditampilkan secara
                terpisah pada bagian Status Queue Worker.

            </p>

        </div>

    </section>

    {{-- ==================================================
         ETL JOB HISTORY
    ================================================== --}}

    <section class="overflow-hidden rounded-xl border border-[#DDE5DC] bg-white">

        <div class="relative border-b border-[#DDE5DC] bg-[#EDF3EB] px-6 py-4">

            <div class="absolute bottom-3 left-0 top-3 w-1 rounded-r-full bg-[#438452]"></div>

            <h2 class="text-[17px] font-bold text-[#214B38]">

                Riwayat ETL Terbaru

            </h2>

            <p class="mt-1 text-[13px] text-[#657367]">

                Hasil pekerjaan ETL yang dijalankan melalui Queue Worker.

            </p>

        </div>

        <div class="w-full overflow-x-auto">

            <table class="w-full min-w-[850px] border-collapse text-left">

                <thead class="bg-[#F5F8F3]">

                    <tr class="border-b border-[#DDE5DC]">

                        @foreach([

                            'No',

                            'Worker',

                            'Process ID',

                            'Waktu Selesai (WITA)',

                            'Attempts',

                            'Durasi',

                            'Status',

                        ] as $heading)

                            <th class="whitespace-nowrap px-5 py-3.5 text-xs font-bold text-[#214B38]">

                                {{ $heading }}

                            </th>

                        @endforeach

                    </tr>

                </thead>

                <tbody class="divide-y divide-[#E7ECE6]">

                    @forelse($distributed['recent_etl'] as $job)

                        <tr class="text-[13px] even:bg-[#FCFDFB] hover:bg-[#F5F8F3]">

                            {{-- NUMBER --}}

                            <td class="px-5 py-4">

                                {{ $loop->iteration }}

                            </td>

                            {{-- WORKER ID --}}

                            <td class="px-5 py-4 font-semibold text-[#214B38]">

                                {{ $job->worker_id ?? '—' }}

                            </td>

                            {{-- PROCESS ID --}}

                            <td class="px-5 py-4">

                                {{ $job->process_id ?? '—' }}

                            </td>

                            {{-- FINISHED AT --}}

                            <td class="whitespace-nowrap px-5 py-4">

                                {{ $job->finished_at
                                    ? $job->finished_at
                                        ->copy()
                                        ->setTimezone('Asia/Makassar')
                                        ->format('d/m/Y H:i:s')
                                    : '—' }}

                            </td>

                            {{-- ATTEMPTS --}}

                            <td class="px-5 py-4">

                                {{ $job->attempts }}

                            </td>

                            {{-- DURATION --}}

                            <td class="whitespace-nowrap px-5 py-4">

                                {{ $job->duration_seconds !== null
                                    ? number_format(
                                        $job->duration_seconds,
                                        4,
                                        ',',
                                        '.'
                                    ).' s'
                                    : '—' }}

                            </td>

                            {{-- JOB STATUS --}}

                            <td class="px-5 py-4">

                                @php

                                    $statusClass = match($job->status) {

                                        'completed' =>
                                            'bg-[#EAF3E9] text-[#214B38]',

                                        'failed' =>
                                            'bg-red-50 text-red-700',

                                        'retrying', 'processing' =>
                                            'bg-[#FDF7DF] text-[#82671F]',

                                        default =>
                                            'bg-gray-100 text-gray-600',

                                    };

                                @endphp

                                <span class="inline-flex rounded-md px-3 py-1 text-xs font-bold {{ $statusClass }}">

                                    {{ ucfirst($job->status) }}

                                </span>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td
                                colspan="7"
                                class="px-5 py-10 text-center text-sm text-[#657367]"
                            >

                                Belum ada riwayat pekerjaan ETL.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </section>

</div>

@endif

{{-- ==================================================
     MONITORING FOOTER
================================================== --}}

@if($monitoringMode === 'full')

    <div class="flex flex-col gap-3 rounded-lg border border-[#DDE5DC] bg-[#F5F8F3] px-5 py-4 text-xs text-[#657367] md:flex-row md:items-center md:justify-between">

        <div class="flex items-center gap-2">

            <span class="h-2 w-2 rounded-full bg-[#438452]"></span>

            <span>

                Worker dan Job: 5 detik |
                Infrastruktur: 15 detik

            </span>

        </div>

        <div class="space-y-1 md:text-right">

            <p>

                Worker dan Job:

                <span
                    id="monitoringDistributedCheckedAt"
                    class="font-semibold text-[#214B38]"
                >

                    {{ $checkedAt
                        ->copy()
                        ->setTimezone('Asia/Makassar')
                        ->format('d/m/Y H:i:s') }}

                </span>

                WITA

            </p>

            <p>

                Infrastruktur:

                <span
                    id="monitoringInfrastructureCheckedAt"
                    class="font-semibold text-[#214B38]"
                >

                    {{ $checkedAt
                        ->copy()
                        ->setTimezone('Asia/Makassar')
                        ->format('d/m/Y H:i:s') }}

                </span>

                WITA

            </p>

        </div>

    </div>

</div>

@endsection

{{-- ==================================================
     JAVASCRIPT AUTOMATIC MONITORING REFRESH
================================================== --}}

@push('scripts')

<script>
document.addEventListener('DOMContentLoaded', function () {

    /*
    |--------------------------------------------------------------------------
    | CONFIGURATION
    |--------------------------------------------------------------------------
    */

    const config = {

        distributedUrl:
            @json(route('hrd.monitoring.distributed-data')),

        infrastructureUrl:
            @json(route('hrd.monitoring.infrastructure-data')),

        distributedInterval: 5000,

        infrastructureInterval: 15000,

        requestTimeout: 60000,

    };

    /*
    |--------------------------------------------------------------------------
    | DOM ELEMENTS
    |--------------------------------------------------------------------------
    */

    const refreshButton =
        document.getElementById('monitoringRefreshButton');

    const refreshIcon =
        document.getElementById('monitoringRefreshIcon');

    const liveDot =
        document.getElementById('monitoringLiveDot');

    const liveStatus =
        document.getElementById('monitoringLiveStatus');

    const connectionError =
        document.getElementById('monitoringConnectionError');

    if (
        !refreshButton
        || !refreshIcon
        || !liveDot
        || !liveStatus
        || !connectionError
    ) {

        console.error(
            'Elemen Monitoring Sistem tidak ditemukan.'
        );

        return;
    }

    /*
    |--------------------------------------------------------------------------
    | MONITORING STATE
    |--------------------------------------------------------------------------
    */

    const state = {

        distributed: {

            loading: false,

            error: false,

            initialized: false,

        },

        infrastructure: {

            loading: false,

            error: false,

            initialized: false,

        },

    };

    /*
    |--------------------------------------------------------------------------
    | UPDATE TEXT
    |--------------------------------------------------------------------------
    */

    function updateText(id, value) {

        const element =
            document.getElementById(id);

        if (element) {

            element.textContent =
                value ?? '—';

        }
    }

    /*
    |--------------------------------------------------------------------------
    | UPDATE CONNECTION INDICATOR
    |--------------------------------------------------------------------------
    */

    function updateConnectionStatus() {

        const hasError =
            state.distributed.error
            || state.infrastructure.error;

        const isLoading =
            state.distributed.loading
            || state.infrastructure.loading;

        const initialized =
            state.distributed.initialized
            && state.infrastructure.initialized;

        liveDot.classList.remove(

            'bg-[#438452]',

            'bg-[#E3B535]',

            'bg-red-600',

            'animate-pulse'

        );

        if (hasError) {

            liveDot.classList.add(
                'bg-[#E3B535]'
            );

            liveStatus.textContent =
                'Pembaruan Terganggu';

            connectionError.classList.remove(
                'hidden'
            );

        } else if (!initialized) {

            liveDot.classList.add(

                'bg-[#E3B535]',

                'animate-pulse'

            );

            liveStatus.textContent =
                'Menghubungkan Monitoring';

            connectionError.classList.add(
                'hidden'
            );

        } else {

            liveDot.classList.add(

                'bg-[#438452]',

                'animate-pulse'

            );

            liveStatus.textContent =
                'Auto Refresh Aktif';

            connectionError.classList.add(
                'hidden'
            );
        }

        refreshIcon.classList.toggle(

            'animate-spin',

            isLoading

        );

        refreshButton.disabled =
            isLoading;
    }

    /*
    |--------------------------------------------------------------------------
    | FETCH MONITORING DATA
    |--------------------------------------------------------------------------
    */

    async function fetchMonitoring(url) {

        const controller =
            new AbortController();

        const timeout = setTimeout(

            function () {

                controller.abort();

            },

            config.requestTimeout

        );

        try {

            const response = await fetch(url, {

                method: 'GET',

                credentials: 'same-origin',

                cache: 'no-store',

                redirect: 'error',

                headers: {

                    'Accept': 'application/json',

                    'X-Requested-With': 'XMLHttpRequest',

                },

                signal: controller.signal,

            });

            if (!response.ok) {

                throw new Error(

                    'HTTP Error: '
                    + response.status

                );
            }

            const contentType =

                response.headers.get(
                    'content-type'
                ) || '';

            if (
                !contentType.includes(
                    'application/json'
                )
            ) {

                throw new Error(
                    'Respons monitoring bukan JSON.'
                );
            }

            const data =
                await response.json();

            if (
                !data.success
                || typeof data.html !== 'string'
            ) {

                throw new Error(
                    'Data monitoring tidak tersedia.'
                );
            }

            return data;

        } finally {

            clearTimeout(timeout);

        }
    }

    /*
    |--------------------------------------------------------------------------
    | REPLACE MONITORING CONTENT
    |--------------------------------------------------------------------------
    */

    function replaceMonitoringContent(id, html) {

        const currentElement =
            document.getElementById(id);

        const parser =
            new DOMParser();

        const parsedDocument =
            parser.parseFromString(

                html,

                'text/html'

            );

        const newElement =
            parsedDocument.getElementById(id);

        if (
            !currentElement
            || !newElement
        ) {

            throw new Error(

                'Bagian monitoring tidak ditemukan: '
                + id

            );
        }

        /*
         * Simpan posisi scroll halaman dan tabel.
         */

        const scrollX =
            window.scrollX;

        const scrollY =
            window.scrollY;

        const oldScrollAreas = Array.from(

            currentElement.querySelectorAll(
                '.overflow-x-auto'
            )

        ).map(function (element) {

            return {

                left: element.scrollLeft,

                top: element.scrollTop,

            };

        });

        /*
         * Perbarui hanya bagian monitoring.
         * Sidebar dan topbar tidak ikut diperbarui.
         */

        currentElement.innerHTML =
            newElement.innerHTML;

        /*
         * Kembalikan posisi scroll tabel.
         */

        currentElement.querySelectorAll(
            '.overflow-x-auto'
        ).forEach(function (element, index) {

            const previousScroll =
                oldScrollAreas[index];

            if (previousScroll) {

                element.scrollLeft =
                    previousScroll.left;

                element.scrollTop =
                    previousScroll.top;

            }
        });

        /*
         * Pertahankan posisi scroll halaman.
         */

        window.scrollTo(

            scrollX,

            scrollY

        );
    }

    /*
    |--------------------------------------------------------------------------
    | REFRESH DISTRIBUTED MONITORING
    |--------------------------------------------------------------------------
    */

    async function refreshDistributed() {

        if (
            state.distributed.loading
            || document.hidden
        ) {

            return;

        }

        state.distributed.loading = true;

        updateConnectionStatus();

        try {

            const data = await fetchMonitoring(

                config.distributedUrl

            );

            replaceMonitoringContent(

                'monitoringDistributed',

                data.html

            );

            /*
             * Update summary cards.
             */

            updateText(

                'summaryWorkers',

                data.total_workers

            );

            updateText(

                'summaryEtl',

                data.etl_completed

            );

            updateText(

                'summaryQueue',

                data.queued_jobs

            );

            /*
             * Update last checked time.
             */

            updateText(

                'monitoringDistributedCheckedAt',

                data.checked_at

            );

            state.distributed.error = false;

            state.distributed.initialized = true;

        } catch (error) {

            state.distributed.error = true;

            console.error(

                'Distributed Monitoring:',

                error

            );

        } finally {

            state.distributed.loading = false;

            updateConnectionStatus();

        }
    }

    /*
    |--------------------------------------------------------------------------
    | REFRESH INFRASTRUCTURE MONITORING
    |--------------------------------------------------------------------------
    */

    async function refreshInfrastructure() {

        if (
            state.infrastructure.loading
            || document.hidden
        ) {

            return;

        }

        state.infrastructure.loading = true;

        updateConnectionStatus();

        try {

            const data = await fetchMonitoring(

                config.infrastructureUrl

            );

            replaceMonitoringContent(

                'monitoringInfrastructure',

                data.html

            );

            /*
             * Update blockchain summary.
             */

            updateText(

                'summaryBlockchain',

                data.total_nodes

            );

            updateText(

                'summaryBlockchainDescription',

                data.blockchain_available === false
                    ? 'Status jaringan belum terverifikasi'
                    : data.online_nodes + ' node merespons'

            );

            /*
             * Update last checked time.
             */

            updateText(

                'monitoringInfrastructureCheckedAt',

                data.checked_at

            );

            state.infrastructure.error = false;

            state.infrastructure.initialized = true;

        } catch (error) {

            state.infrastructure.error = true;

            console.error(

                'Infrastructure Monitoring:',

                error

            );

        } finally {

            state.infrastructure.loading = false;

            updateConnectionStatus();

        }
    }

    /*
    |--------------------------------------------------------------------------
    | REFRESH ALL MONITORING
    |--------------------------------------------------------------------------
    */

    async function refreshAll() {

        await Promise.all([

            refreshDistributed(),

            refreshInfrastructure(),

        ]);

    }

    /*
    |--------------------------------------------------------------------------
    | MANUAL REFRESH BUTTON
    |--------------------------------------------------------------------------
    */

    refreshButton.addEventListener(

        'click',

        function () {

            refreshAll();

        }

    );

    /*
    |--------------------------------------------------------------------------
    | DISTRIBUTED MONITORING INTERVAL
    |--------------------------------------------------------------------------
    */

    const distributedTimer = setInterval(

        refreshDistributed,

        config.distributedInterval

    );

    /*
    |--------------------------------------------------------------------------
    | INFRASTRUCTURE MONITORING INTERVAL
    |--------------------------------------------------------------------------
    */

    const infrastructureTimer = setInterval(

        refreshInfrastructure,

        config.infrastructureInterval

    );

    /*
    |--------------------------------------------------------------------------
    | TAB VISIBILITY
    |--------------------------------------------------------------------------
    |
    | Hindari request ketika browser tab tidak aktif.
    |
    */

    document.addEventListener(

        'visibilitychange',

        function () {

            if (!document.hidden) {

                refreshAll();

            }
        }

    );

    /*
    |--------------------------------------------------------------------------
    | CLEANUP INTERVALS
    |--------------------------------------------------------------------------
    */

    window.addEventListener(

        'beforeunload',

        function () {

            clearInterval(
                distributedTimer
            );

            clearInterval(
                infrastructureTimer
            );

        }

    );

    /*
    |--------------------------------------------------------------------------
    | INITIAL MONITORING REFRESH
    |--------------------------------------------------------------------------
    */

    updateConnectionStatus();

    refreshAll();

});
</script>

@endpush

@endif
