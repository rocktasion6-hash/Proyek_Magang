<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use LogicException;
use Throwable;

class BlockchainPeerService
{
    public function __construct(
        private BlockchainNodeService $nodeService
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | CURRENT NODE
    |--------------------------------------------------------------------------
    */

    public function getCurrentNodeId(): string
    {
        $nodeId = (string) config(
            'blockchain.node_id'
        );

        $nodes = config(
            'blockchain.nodes',
            []
        );

        if (! isset($nodes[$nodeId])) {
            throw new LogicException(
                'Server ini bukan Blockchain Node.'
            );
        }

        return $nodeId;
    }

    /*
    |--------------------------------------------------------------------------
    | PEER DISCOVERY
    |--------------------------------------------------------------------------
    */

    public function getPeers(): array
    {
        $currentNodeId = $this->getCurrentNodeId();

        $nodes = config(
            'blockchain.nodes',
            []
        );

        $peers = [];

        foreach ($nodes as $nodeId => $node) {

            if ($nodeId === $currentNodeId) {
                continue;
            }

            $peers[$nodeId] = [
                'node_id' => $nodeId,
                'node_name' => $node['name'],
                'url' => $node['url'],
            ];
        }

        return $peers;
    }

    /*
    |--------------------------------------------------------------------------
    | HTTP CLIENT
    |--------------------------------------------------------------------------
    */

    private function httpClient()
    {
        $token = config('blockchain.token');

        if (
            ! is_string($token)
            || strlen($token) < 32
        ) {
            throw new LogicException(
                'Token jaringan belum tersedia.'
            );
        }

        return Http::withToken($token)
            ->acceptJson()
            ->asJson()
            ->withOptions([
                'allow_redirects' => false,
            ])
            ->withHeaders([

                'X-Network-ID' => config(
                    'blockchain.network_id'
                ),

                'X-Node-ID' =>
                    $this->getCurrentNodeId(),

            ])
            ->connectTimeout(2)
            ->timeout(3);
    }

    /*
    |--------------------------------------------------------------------------
    | PEER HEALTH CHECK
    |--------------------------------------------------------------------------
    */

    public function checkPeer(
        string $peerId
    ): array {

        $peers = $this->getPeers();

        if (! isset($peers[$peerId])) {
            throw new LogicException(
                'Peer tidak ditemukan.'
            );
        }

        $peer = $peers[$peerId];

        $startedAt = microtime(true);

        try {

            $response = $this
                ->httpClient()
                ->get(
                    rtrim($peer['url'], '/')
                    .'/api/node/health'
                );

            $data = $response->json();

            $latency = round(
                (microtime(true) - $startedAt)
                * 1000,
                2
            );

            if (
                ! is_array($data)
                || ($data['node_id'] ?? null)
                    !== $peerId
                || ($data['network_id'] ?? null)
                    !== config('blockchain.network_id')
            ) {

                return [
                    'success' => false,
                    'node_id' => $peerId,
                    'online' => true,
                    'status' => 'identity_unverified',
                    'http_status' => $response->status(),
                    'latency_ms' => $latency,
                ];
            }

            $healthy =
                $response->successful()
                && ($data['success'] ?? false) === true
                && ($data['chain_valid'] ?? false) === true
                && ($data['status'] ?? null) === 'online';

            return [

                'success' => $healthy,

                'node_id' => $peerId,

                'node_name' => $peer['node_name'],

                'url' => $peer['url'],

                'online' => true,

                'status' =>
                    $data['status'] ?? 'unknown',

                'http_status' =>
                    $response->status(),

                'chain_valid' =>
                    $data['chain_valid'] ?? false,

                'total_blocks' =>
                    $data['total_blocks'] ?? null,

                'block_number' => data_get(
                    $data,
                    'chain_head.block_number'
                ),

                'block_hash' => data_get(
                    $data,
                    'chain_head.block_hash'
                ),

                'latency_ms' => $latency,

                'checked_at' =>
                    now('UTC')->toIso8601String(),
            ];

        } catch (Throwable $e) {

            return [

                'success' => false,

                'node_id' => $peerId,

                'node_name' => $peer['node_name'],

                'url' => $peer['url'],

                'online' => false,

                'status' => 'unreachable',

                'chain_valid' => null,

                'latency_ms' => round(
                    (microtime(true) - $startedAt)
                    * 1000,
                    2
                ),

                'message' =>
                    'Peer tidak dapat dihubungi.',

                'checked_at' =>
                    now('UTC')->toIso8601String(),
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | DISCOVER ALL PEERS
    |--------------------------------------------------------------------------
    */

    public function discoverPeers(): array
    {
        $currentNodeId =
            $this->getCurrentNodeId();

        $peers = $this->getPeers();

        $results = [];

        foreach ($peers as $peerId => $peer) {

            $results[$peerId] =
                $this->checkPeer($peerId);
        }

        $onlinePeers = collect($results)
            ->where('online', true)
            ->count();

        $healthyPeers = collect($results)
            ->where('success', true)
            ->count();

        return [

            'success' => true,

            'network_id' =>
                config('blockchain.network_id'),

            'current_node' =>
                $currentNodeId,

            'total_peers' =>
                count($peers),

            'online_peers' =>
                $onlinePeers,

            'offline_peers' =>
                count($peers) - $onlinePeers,

            'healthy_peers' =>
                $healthyPeers,

            'peers' => $results,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL BLOCK DARI PEER
    |--------------------------------------------------------------------------
    */

    public function getPeerBlock(
        string $peerId,
        int $blockNumber
    ): array {

        $peers = $this->getPeers();

        if (! isset($peers[$peerId])) {
            throw new LogicException(
                'Peer tidak ditemukan.'
            );
        }

        if ($blockNumber < 1) {
            throw new LogicException(
                'Nomor block tidak valid.'
            );
        }

        try {

            $response = $this
                ->httpClient()
                ->get(
                    rtrim(
                        $peers[$peerId]['url'],
                        '/'
                    ).'/api/node/ledger',
                    [
                        'from_block' => $blockNumber,
                        'limit' => 1,
                    ]
                );

            $result = $response->json();

            if (
                ! $response->successful()
                || ! is_array($result)
                || ($result['success'] ?? false) !== true
                || ($result['node_id'] ?? null) !== $peerId
                || ($result['network_id'] ?? null)
                    !== config('blockchain.network_id')
            ) {

                return [
                    'success' => false,
                    'message' =>
                        'Respons ledger peer tidak valid.',
                ];
            }

            $block = data_get(
                $result,
                'data.0'
            );

            if (! is_array($block)) {

                return [
                    'success' => false,
                    'message' =>
                        'Block tidak ditemukan.',
                ];
            }

            if (
                (int) ($block['block_number'] ?? 0)
                    !== $blockNumber
                || ! isset(
                    $block['entity_type'],
                    $block['entity_id'],
                    $block['data_hash'],
                    $block['block_hash']
                )
                || ! array_key_exists(
                    'previous_hash',
                    $block
                )
            ) {
                throw new LogicException(
                    'Format block peer tidak valid.'
                );
            }

            $calculatedHash =
                $this->nodeService->calculateBlockHash(
                    (int) $block['block_number'],
                    $block['entity_type'],
                    (int) $block['entity_id'],
                    $block['data_hash'],
                    $block['previous_hash']
                );

            if (! hash_equals(
                $calculatedHash,
                $block['block_hash']
            )) {
                throw new LogicException(
                    'Hash block peer tidak valid.'
                );
            }

            return [

                'success' => true,

                'node_id' => $peerId,

                'data' => $block,
            ];

        } catch (Throwable $e) {

            return [

                'success' => false,

                'node_id' => $peerId,

                'message' =>
                    'Block peer gagal diambil atau divalidasi.',
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | COMPARE LOCAL CHAIN WITH PEER
    |--------------------------------------------------------------------------
    */

    public function comparePeer(
        string $peerId
    ): array {

        $currentNodeId =
            $this->getCurrentNodeId();

        $localVerification =
            $this->nodeService->verifyChain(
                $currentNodeId
            );

        if (! $localVerification['valid']) {

            return [
                'success' => false,
                'peer_id' => $peerId,
                'status' => 'local_chain_invalid',
                'synchronized' => false,
            ];
        }

        $localNumber = (int)
            $localVerification['last_block_number'];

        $localHash =
            $localVerification['last_block_hash'];

        $peer = $this->checkPeer($peerId);

        if (! ($peer['success'] ?? false)) {

            return [

                'success' => false,

                'peer_id' => $peerId,

                'status' => 'peer_unavailable_or_invalid',

                'synchronized' => false,

                'peer' => $peer,
            ];
        }

        $peerNumber = filter_var(
            $peer['block_number'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0]]
        );

        $peerHash = $peer['block_hash'];

        if (
            $peerNumber === false
            || (int) $peer['total_blocks'] !== $peerNumber
            || (
                $peerNumber === 0
                && $peerHash !== null
            )
            || (
                $peerNumber > 0
                && (
                    ! is_string($peerHash)
                    || preg_match(
                        '/^[a-f0-9]{64}$/D',
                        $peerHash
                    ) !== 1
                )
            )
        ) {

            return [
                'success' => false,
                'peer_id' => $peerId,
                'status' => 'invalid_peer_head',
                'synchronized' => false,
            ];
        }

        $status = 'unknown';

        $commonHeight = min(
            $localNumber,
            $peerNumber
        );

        /*
        |--------------------------------------------------------------------------
        | SAME HEIGHT
        |--------------------------------------------------------------------------
        */

        if ($localNumber === $peerNumber) {

            $status = $localHash === $peerHash
                ? 'synchronized'
                : 'chain_conflict';

        } elseif ($commonHeight === 0) {

            $status = $localNumber > $peerNumber
                ? 'peer_behind'
                : 'local_behind';

        } else {

            /*
            |--------------------------------------------------------------------------
            | COMPARE COMMON BLOCK
            |--------------------------------------------------------------------------
            */

            $localBlock =
                $this->nodeService->getBlock(
                    $currentNodeId,
                    $commonHeight
                );

            $peerBlock = $this->getPeerBlock(
                $peerId,
                $commonHeight
            );

            if (
                ! $localBlock
                || ! ($peerBlock['success'] ?? false)
            ) {

                $status = 'comparison_failed';

            } elseif (
                $localBlock['block_hash']
                !== data_get(
                    $peerBlock,
                    'data.block_hash'
                )
            ) {

                $status = 'chain_conflict';

            } else {

                $status = $localNumber > $peerNumber
                    ? 'peer_behind'
                    : 'local_behind';
            }
        }

        return [

            'success' =>
                $status !== 'comparison_failed',

            'current_node' =>
                $currentNodeId,

            'peer_id' =>
                $peerId,

            'status' =>
                $status,

            'synchronized' =>
                $status === 'synchronized',

            'local_chain' => [

                'block_number' =>
                    $localNumber,

                'block_hash' =>
                    $localHash,
            ],

            'peer_chain' => [

                'block_number' =>
                    $peerNumber,

                'block_hash' =>
                    $peerHash,
            ],

            'common_height' =>
                $commonHeight,

            'block_difference' => abs(
                $localNumber - $peerNumber
            ),

            'latency_ms' =>
                $peer['latency_ms'],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | COMPARE ALL PEERS
    |--------------------------------------------------------------------------
    */

    public function compareNetwork(): array
    {
        $currentNodeId =
            $this->getCurrentNodeId();

        $peers = $this->getPeers();

        $results = [];

        foreach ($peers as $peerId => $peer) {

            $results[$peerId] =
                $this->comparePeer($peerId);
        }

        $synchronized = collect($results)
            ->where('synchronized', true)
            ->count();

        $conflicts = collect($results)
            ->where('status', 'chain_conflict')
            ->count();

        $behindPeers = collect($results)
            ->where('status', 'peer_behind')
            ->count();

        $localBehind = collect($results)
            ->where('status', 'local_behind')
            ->count();

        $failed = collect($results)
            ->where('success', false)
            ->count();

        return [

            'success' =>
                count($peers) > 0
                && $synchronized === count($peers),

            'network_id' =>
                config('blockchain.network_id'),

            'current_node' =>
                $currentNodeId,

            'total_peers' =>
                count($peers),

            'synchronized_peers' =>
                $synchronized,

            'conflicting_peers' =>
                $conflicts,

            'behind_peers' =>
                $behindPeers,

            'peers_ahead_of_local' =>
                $localBehind,

            'failed_peers' =>
                $failed,

            'peers' =>
                $results,
        ];
    }
}