<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BlockchainPeerService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

class BlockchainPeerController extends Controller
{
    public function __construct(
        private BlockchainPeerService $service
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | AUTHORIZE NODE
    |--------------------------------------------------------------------------
    */

    private function authorizeNode(
        Request $request
    ): string {

        $nodeId = config(
            'blockchain.node_id'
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

        $token = config(
            'blockchain.token'
        );

        if (
            ! is_string($token)
            || strlen($token) < 32
        ) {
            abort(
                503,
                'Token jaringan belum tersedia.'
            );
        }

        $requestToken =
            $request->bearerToken();

        if (
            ! is_string($requestToken)
            || ! hash_equals(
                $token,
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
    | GET /api/node/peers
    |--------------------------------------------------------------------------
    */

    public function index(
        Request $request
    ): JsonResponse {

        $nodeId = $this->authorizeNode(
            $request
        );

        try {

            $peers = $this->service->getPeers();

            return response()->json([

                'success' => true,

                'current_node' => $nodeId,

                'network_id' => config(
                    'blockchain.network_id'
                ),

                'total_peers' =>
                    count($peers),

                'data' =>
                    array_values($peers),
            ]);

        } catch (Throwable $e) {

            return $this->failure($e);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET /api/node/peers/discover
    |--------------------------------------------------------------------------
    */

    public function discover(
        Request $request
    ): JsonResponse {

        $this->authorizeNode($request);

        try {

            return response()->json(
                $this->service->discoverPeers()
            );

        } catch (Throwable $e) {

            return $this->failure($e);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET /api/node/peers/compare
    |--------------------------------------------------------------------------
    */

    public function compare(
        Request $request
    ): JsonResponse {

        $this->authorizeNode($request);

        try {

            return response()->json(
                $this->service->compareNetwork()
            );

        } catch (Throwable $e) {

            return $this->failure($e);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET /api/node/peers/{peerId}/health
    |--------------------------------------------------------------------------
    */

    public function health(
        Request $request,
        string $peerId
    ): JsonResponse {

        $this->authorizeNode($request);

        if (! isset(
            $this->service->getPeers()[$peerId]
        )) {

            return response()->json([

                'success' => false,

                'message' =>
                    'Peer tidak ditemukan.',

            ], 404);
        }

        try {

            $result = $this->service
                ->checkPeer($peerId);

            return response()->json(
                $result,
                $result['success'] ? 200 : 503
            );

        } catch (Throwable $e) {

            return $this->failure($e);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET /api/node/peers/{peerId}/compare
    |--------------------------------------------------------------------------
    */

    public function comparePeer(
        Request $request,
        string $peerId
    ): JsonResponse {

        $this->authorizeNode($request);

        if (! isset(
            $this->service->getPeers()[$peerId]
        )) {

            return response()->json([

                'success' => false,

                'message' =>
                    'Peer tidak ditemukan.',

            ], 404);
        }

        try {

            $result = $this->service
                ->comparePeer($peerId);

            return response()->json(
                $result
            );

        } catch (Throwable $e) {

            return $this->failure($e);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ERROR HANDLING
    |--------------------------------------------------------------------------
    */

    private function failure(
        Throwable $exception
    ): JsonResponse {

        report($exception);

        return response()->json([

            'success' => false,

            'message' =>
                'Terjadi kesalahan komunikasi peer.',

        ], 503);
    }
}