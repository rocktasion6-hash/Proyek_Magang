<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BlockchainNodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class BlockchainNodeController extends Controller
{
    public function __construct(
        private BlockchainNodeService $service
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI IDENTITAS DAN TOKEN NODE
    |--------------------------------------------------------------------------
    */

    private function authorizeNode(
        Request $request
    ): string {

        $nodeId = (string) config(
            'blockchain.node_id',
            'main'
        );

        $nodes = config(
            'blockchain.nodes',
            []
        );

        if (! isset($nodes[$nodeId])) {
            abort(
                403,
                'Server ini bukan Blockchain Node.'
            );
        }

        $configuredToken = config(
            'blockchain.token'
        );

        $requestToken = $request->bearerToken();

        if (
            ! is_string($configuredToken)
            || strlen($configuredToken) < 32
        ) {
            abort(
                503,
                'Token jaringan belum dikonfigurasi.'
            );
        }

        if (
            ! is_string($requestToken)
            || ! hash_equals(
                $configuredToken,
                $requestToken
            )
        ) {
            abort(
                401,
                'Token Blockchain tidak valid.'
            );
        }

        return $nodeId;
    }

    /*
    |--------------------------------------------------------------------------
    | GET /api/node/health
    |--------------------------------------------------------------------------
    */

    public function health(
        Request $request
    ): JsonResponse {

        $nodeId = $this->authorizeNode($request);

        try {

            $status = $this->service
                ->getNodeStatus($nodeId);

            if (! $status['success']) {

                return response()->json([

                    'success' => false,

                    'node_id' => $nodeId,

                    'status' => 'unavailable',

                    'message' =>
                        'Database node tidak tersedia.',

                ], 503);
            }

            $healthy = $status['chain_valid'];

            return response()->json([

                'success' => $healthy,

                'node_id' => $nodeId,

                'node_name' => $status['node_name'],

                'network_id' => $status['network_id'],

                'status' => $healthy
                    ? 'online'
                    : 'chain_invalid',

                'database_status' =>
                    $status['database_status'],

                'total_blocks' =>
                    $status['total_blocks'],

                'chain_valid' =>
                    $status['chain_valid'],

                'chain_head' =>
                    $status['chain_head'],

                'checked_at' =>
                    now('UTC')->toIso8601String(),

            ], $healthy ? 200 : 503);

        } catch (Throwable $e) {

            return $this->nodeFailure(
                $nodeId,
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET /api/node/identity
    |--------------------------------------------------------------------------
    */

    public function identity(
        Request $request
    ): JsonResponse {

        $nodeId = $this->authorizeNode($request);

        try {

            $identity = $this->service
                ->getIdentity($nodeId);

            return response()->json([

                'success' => true,

                'message' =>
                    'Identitas node berhasil diambil.',

                'data' => [

                    'node_id' =>
                        $identity['node_id'],

                    'node_name' =>
                        $identity['node_name'],

                    'network_id' =>
                        $identity['network_id'],

                    'url' => config(
                        "blockchain.nodes.{$nodeId}.url"
                    ),
                ],
            ]);

        } catch (Throwable $e) {

            return $this->nodeFailure(
                $nodeId,
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET /api/node/head
    |--------------------------------------------------------------------------
    */

    public function head(
        Request $request
    ): JsonResponse {

        $nodeId = $this->authorizeNode($request);

        try {

            $head = $this->service
                ->getHead($nodeId);

            return response()->json([

                'success' => true,

                'node_id' => $nodeId,

                'data' => $head,

            ]);

        } catch (Throwable $e) {

            return $this->nodeFailure(
                $nodeId,
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET /api/node/ledger
    |--------------------------------------------------------------------------
    */

    public function ledger(
        Request $request
    ): JsonResponse {

        $nodeId = $this->authorizeNode($request);

        $validated = $request->validate([

            'from_block' => [
                'sometimes',
                'integer',
                'min:1',
            ],

            'limit' => [
                'sometimes',
                'integer',
                'min:1',
                'max:1000',
            ],
        ]);

        $fromBlock = (int) (
            $validated['from_block'] ?? 1
        );

        $limit = (int) (
            $validated['limit'] ?? 100
        );

        try {

            $blocks = $this->service->getLedger(
                $nodeId,
                $fromBlock,
                $limit
            );

            $lastBlock = empty($blocks)
                ? null
                : $blocks[array_key_last($blocks)];

            return response()->json([

                'success' => true,

                'node_id' => $nodeId,

                'network_id' => config(
                    'blockchain.network_id'
                ),

                'pagination' => [

                    'from_block' => $fromBlock,

                    'limit' => $limit,

                    'returned_blocks' => count(
                        $blocks
                    ),

                    'next_from_block' => $lastBlock
                        ? $lastBlock['block_number'] + 1
                        : null,
                ],

                'data' => $blocks,

            ]);

        } catch (Throwable $e) {

            return $this->nodeFailure(
                $nodeId,
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET /api/node/verify
    |--------------------------------------------------------------------------
    */

    public function verify(
        Request $request
    ): JsonResponse {

        $nodeId = $this->authorizeNode($request);

        try {

            $verification = $this->service
                ->verifyChain($nodeId);

            return response()->json([

                'success' =>
                    $verification['valid'],

                'node_id' => $nodeId,

                'data' => $verification,

            ], $verification['valid'] ? 200 : 409);

        } catch (Throwable $e) {

            return $this->nodeFailure(
                $nodeId,
                $e
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | POST /api/node/blocks
    |--------------------------------------------------------------------------
    |
    | Penerimaan block belum diaktifkan sampai
    | mekanisme validasi proposal dan consensus dibuat.
    |
    */

    public function store(
        Request $request
    ): JsonResponse {

        $nodeId = $this->authorizeNode($request);

        return response()->json([

            'success' => false,

            'node_id' => $nodeId,

            'status' => 'consensus_not_ready',

            'message' =>
                'Penerimaan block belum diaktifkan.',

        ], 503);
    }

    /*
    |--------------------------------------------------------------------------
    | ERROR HANDLING
    |--------------------------------------------------------------------------
    */

    private function nodeFailure(
        string $nodeId,
        Throwable $exception
    ): JsonResponse {

        report($exception);

        return response()->json([

            'success' => false,

            'node_id' => $nodeId,

            'status' => 'unavailable',

            'message' =>
                'Terjadi kesalahan pada Blockchain Node.',

        ], 503);
    }
}