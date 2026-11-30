<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use LogicException;
use Throwable;

class BlockchainReplicationService
{
    public function __construct(
        private BlockchainService $blockchain
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI KONFIGURASI
    |--------------------------------------------------------------------------
    */

    private function assertConfiguration(): void
    {
        if (config('blockchain.node_id') !== 'main') {
            throw new LogicException(
                'Bootstrap hanya boleh dijalankan dari server utama.'
            );
        }

        if (! config('blockchain.bootstrap.enabled')) {
            throw new LogicException(
                'Bootstrap belum diaktifkan.'
            );
        }

        $networkToken = config('blockchain.token');

        $bootstrapToken = config(
            'blockchain.bootstrap.token'
        );

        if (
            ! is_string($networkToken)
            || strlen($networkToken) < 32
            || ! is_string($bootstrapToken)
            || strlen($bootstrapToken) < 32
        ) {
            throw new LogicException(
                'Token jaringan atau bootstrap belum tersedia.'
            );
        }

        $height = (int) config(
            'blockchain.bootstrap.height'
        );

        $hash = config('blockchain.bootstrap.hash');

        if (
            $height < 1
            || $height > 1000
            || ! is_string($hash)
            || ! preg_match('/^[a-f0-9]{64}$/D', $hash)
        ) {
            throw new LogicException(
                'Checkpoint bootstrap tidak valid.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL BLOCKCHAIN UTAMA
    |--------------------------------------------------------------------------
    */

    private function getMainLedger(): array
    {
        $this->assertConfiguration();

        $database = DB::connection('mysql');

        return $database->transaction(function () use (
            $database
        ) {

            $head = $database
                ->table('blockchain_chain_heads')
                ->where('id', 1)
                ->lockForUpdate()
                ->first();

            if (! $head) {
                throw new LogicException(
                    'Chain head utama tidak ditemukan.'
                );
            }

            $verification = $this->blockchain
                ->verifyChain();

            if (! $verification['valid']) {
                throw new LogicException(
                    'Blockchain utama tidak valid.'
                );
            }

            $height = (int) config(
                'blockchain.bootstrap.height'
            );

            $expectedHash = config(
                'blockchain.bootstrap.hash'
            );

            $blocks = $database
                ->table('blockchain_records')
                ->where('block_number', '<=', $height)
                ->orderBy('block_number')
                ->get([
                    'block_number',
                    'entity_type',
                    'entity_id',
                    'data_hash',
                    'previous_hash',
                    'block_hash',
                ])
                ->map(fn ($block) => [

                    'block_number' =>
                        (int) $block->block_number,

                    'entity_type' =>
                        $block->entity_type,

                    'entity_id' =>
                        (int) $block->entity_id,

                    'data_hash' =>
                        $block->data_hash,

                    'previous_hash' =>
                        $block->previous_hash,

                    'block_hash' =>
                        $block->block_hash,

                ])
                ->values()
                ->all();

            if (count($blocks) !== $height) {
                throw new LogicException(
                    'Jumlah block utama tidak sesuai checkpoint.'
                );
            }

            $lastBlock = $blocks[array_key_last($blocks)];

            if (
                $lastBlock['block_hash']
                !== $expectedHash
            ) {
                throw new LogicException(
                    'Hash ledger utama tidak sesuai checkpoint.'
                );
            }

            return $blocks;
        });
    }

    /*
    |--------------------------------------------------------------------------
    | HTTP CLIENT
    |--------------------------------------------------------------------------
    */

    private function httpClient()
    {
        return Http::withToken(
            config('blockchain.token')
        )
            ->withHeaders([

                'X-Bootstrap-Token' => config(
                    'blockchain.bootstrap.token'
                ),

            ])
            ->acceptJson()
            ->asJson()
            ->connectTimeout(3)
            ->timeout(
                max(
                    10,
                    (int) config(
                        'blockchain.http_timeout',
                        10
                    )
                )
            );
    }

    /*
    |--------------------------------------------------------------------------
    | SINKRONISASI SATU NODE
    |--------------------------------------------------------------------------
    */

    private function replicateNode(
        string $nodeId,
        array $node,
        array $blocks
    ): array {

        try {

            $url = rtrim($node['url'], '/');

            /*
            |--------------------------------------------------------------------------
            | PERIKSA IDENTITAS NODE
            |--------------------------------------------------------------------------
            */

            $identityResponse = $this
                ->httpClient()
                ->get(
                    $url.'/api/node/identity'
                );

            if (! $identityResponse->successful()) {

                return [
                    'success' => false,
                    'node_id' => $nodeId,
                    'status' => 'unavailable',
                    'http_status' =>
                        $identityResponse->status(),
                ];
            }

            $identity = $identityResponse->json();

            if (
                ($identity['success'] ?? false) !== true
                || data_get(
                    $identity,
                    'data.node_id'
                ) !== $nodeId
                || data_get(
                    $identity,
                    'data.network_id'
                ) !== config('blockchain.network_id')
            ) {
                throw new LogicException(
                    'Identitas node tujuan tidak sesuai.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | KIRIM LEDGER MELALUI HTTP
            |--------------------------------------------------------------------------
            */

            $response = $this
                ->httpClient()
                ->post(
                    $url.'/api/node/bootstrap',
                    [

                        'network_id' => config(
                            'blockchain.network_id'
                        ),

                        'blocks' => $blocks,
                    ]
                );

            $result = $response->json();

            if (
                ! $response->successful()
                || ! is_array($result)
                || ($result['success'] ?? false) !== true
            ) {

                return [

                    'success' => false,

                    'node_id' => $nodeId,

                    'status' => 'replication_failed',

                    'http_status' => $response->status(),

                    'message' => is_array($result)
                        ? (
                            $result['message']
                            ?? 'Replikasi gagal.'
                        )
                        : 'Respons node tidak valid.',
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | VERIFIKASI HASIL REPLIKASI
            |--------------------------------------------------------------------------
            */

            if (
                ($result['node_id'] ?? null) !== $nodeId

                || ($result['total_blocks'] ?? null)
                    !== count($blocks)

                || ($result['last_block_hash'] ?? null)
                    !== config('blockchain.bootstrap.hash')

                || ($result['chain_valid'] ?? false)
                    !== true
            ) {

                throw new LogicException(
                    'Hasil replikasi tidak sesuai ledger utama.'
                );
            }

            return $result;

        } catch (Throwable $e) {

            report($e);

            return [

                'success' => false,

                'node_id' => $nodeId,

                'status' => 'failed',

                'message' =>
                    'Komunikasi atau validasi node gagal.',
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DISTRIBUSI LEDGER KE SELURUH NODE
    |--------------------------------------------------------------------------
    */

    public function replicateAll(): array
    {
        $startedAt = microtime(true);

        $blocks = $this->getMainLedger();

        $nodes = config(
            'blockchain.nodes',
            []
        );

        $results = [];

        foreach ($nodes as $nodeId => $node) {

            $results[$nodeId] =
                $this->replicateNode(
                    $nodeId,
                    $node,
                    $blocks
                );
        }

        $successfulNodes = collect($results)
            ->where('success', true)
            ->count();

        $totalNodes = count($nodes);

        return [

            'success' =>
                $totalNodes > 0
                && $successfulNodes === $totalNodes,

            'network_id' => config(
                'blockchain.network_id'
            ),

            'mode' => 'initial_synchronization',

            'total_main_blocks' => count($blocks),

            'total_nodes' => $totalNodes,

            'successful_nodes' => $successfulNodes,

            'failed_nodes' =>
                $totalNodes - $successfulNodes,

            'last_block_hash' => config(
                'blockchain.bootstrap.hash'
            ),

            'duration_seconds' => round(
                microtime(true) - $startedAt,
                4
            ),

            'nodes' => $results,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFIKASI DISTRIBUTED LEDGER
    |--------------------------------------------------------------------------
    */

    public function verifyNetwork(): array
    {
        $blocks = $this->getMainLedger();

        $expectedHeight = count($blocks);

        $expectedHash = config(
            'blockchain.bootstrap.hash'
        );

        $results = [];

        foreach (
            config('blockchain.nodes', [])
            as $nodeId => $node
        ) {

            try {

                $response = $this
                    ->httpClient()
                    ->get(
                        rtrim($node['url'], '/')
                        .'/api/node/verify'
                    );

                $result = $response->json();

                $valid =
                    $response->successful()

                    && ($result['success'] ?? false)
                        === true

                    && ($result['node_id'] ?? null)
                        === $nodeId

                    && data_get(
                        $result,
                        'data.valid'
                    ) === true;

                $height = data_get(
                    $result,
                    'data.total_blocks'
                );

                $hash = data_get(
                    $result,
                    'data.last_block_hash'
                );

                $synchronized =
                    $valid
                    && $height === $expectedHeight
                    && $hash === $expectedHash;

                $results[$nodeId] = [

                    'online' => true,

                    'chain_valid' => $valid,

                    'total_blocks' => $height,

                    'last_block_hash' => $hash,

                    'synchronized' => $synchronized,
                ];

            } catch (Throwable $e) {

                report($e);

                $results[$nodeId] = [

                    'online' => false,

                    'chain_valid' => false,

                    'synchronized' => false,

                    'message' =>
                        'Node tidak dapat dihubungi.',
                ];
            }
        }

        $synchronizedNodes = collect($results)
            ->where('synchronized', true)
            ->count();

        return [

            'success' =>
                count($results) > 0
                && $synchronizedNodes === count($results),

            'expected_blocks' => $expectedHeight,

            'expected_hash' => $expectedHash,

            'total_nodes' => count($results),

            'synchronized_nodes' => $synchronizedNodes,

            'nodes' => $results,
        ];
    }
}