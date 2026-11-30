<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BlockchainNodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use LogicException;
use Throwable;

class BlockchainBootstrapController extends Controller
{
    public function __construct(
        private BlockchainNodeService $service
    ) {
    }

    /*
    |--------------------------------------------------------------------------
    | AUTHENTICATION
    |--------------------------------------------------------------------------
    */

    private function authorizeBootstrap(
        Request $request
    ): string {

        $nodeId = config('blockchain.node_id');

        $nodes = config('blockchain.nodes', []);

        if (! isset($nodes[$nodeId])) {
            abort(403, 'Server bukan Blockchain Node.');
        }

        if (! config('blockchain.bootstrap.enabled')) {
            abort(403, 'Bootstrap tidak diaktifkan.');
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
            abort(503, 'Token belum dikonfigurasi.');
        }

        if (
            ! hash_equals(
                $networkToken,
                (string) $request->bearerToken()
            )
            || ! hash_equals(
                $bootstrapToken,
                (string) $request->header(
                    'X-Bootstrap-Token'
                )
            )
        ) {
            abort(401, 'Token tidak valid.');
        }

        return $nodeId;
    }

    /*
    |--------------------------------------------------------------------------
    | INITIAL BLOCK SYNCHRONIZATION
    |--------------------------------------------------------------------------
    */

    public function store(
        Request $request
    ): JsonResponse {

        $nodeId = $this->authorizeBootstrap($request);

        $validated = $request->validate([

            'network_id' => [
                'required',
                'string',
            ],

            'blocks' => [
                'required',
                'array',
                'min:1',
                'max:1000',
            ],

            'blocks.*.block_number' => [
                'required',
                'integer',
                'min:1',
            ],

            'blocks.*.entity_type' => [
                'required',
                'string',
                'max:255',
            ],

            'blocks.*.entity_id' => [
                'required',
                'integer',
                'min:0',
            ],

            'blocks.*.data_hash' => [
                'required',
                'regex:/^[a-f0-9]{64}$/D',
            ],

            'blocks.*.previous_hash' => [
                'present',
                'nullable',
                'regex:/^[a-f0-9]{64}$/D',
            ],

            'blocks.*.block_hash' => [
                'required',
                'regex:/^[a-f0-9]{64}$/D',
            ],

        ]);

        if (
            $validated['network_id']
            !== config('blockchain.network_id')
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Network ID tidak sesuai.',
            ], 409);
        }

        $blocks = array_values($validated['blocks']);

        $expectedHeight = (int) config(
            'blockchain.bootstrap.height'
        );

        $expectedHash = config(
            'blockchain.bootstrap.hash'
        );

        if (
            $expectedHeight < 1
            || ! is_string($expectedHash)
            || ! preg_match(
                '/^[a-f0-9]{64}$/D',
                $expectedHash
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Checkpoint bootstrap tidak valid.',
            ], 503);
        }

        if (count($blocks) !== $expectedHeight) {
            return response()->json([
                'success' => false,
                'message' => 'Jumlah block bootstrap tidak sesuai.',
            ], 409);
        }

        try {

            /*
            |--------------------------------------------------------------------------
            | VALIDASI SELURUH BLOCK SEBELUM DISIMPAN
            |--------------------------------------------------------------------------
            */

            $previousHash = null;

            foreach ($blocks as $index => $block) {

                $blockNumber = (int) $block['block_number'];

                $entityId = (int) $block['entity_id'];

                if ($blockNumber !== $index + 1) {
                    throw new LogicException(
                        'Urutan block tidak valid.'
                    );
                }

                if (
                    $block['previous_hash']
                    !== $previousHash
                ) {
                    throw new LogicException(
                        'Previous hash tidak cocok.'
                    );
                }

                if (
                    str_contains(
                        $block['entity_type'],
                        '|'
                    )
                ) {
                    throw new LogicException(
                        'Entity type tidak valid.'
                    );
                }

                if ($blockNumber === 1) {

                    if (
                        $block['entity_type'] !== 'genesis'
                        || $entityId !== 0
                    ) {
                        throw new LogicException(
                            'Genesis block tidak valid.'
                        );
                    }

                } elseif (
                    $block['entity_type'] === 'genesis'
                ) {

                    throw new LogicException(
                        'Genesis hanya boleh berada pada block pertama.'
                    );
                }

                $calculatedHash =
                    $this->service->calculateBlockHash(
                        $blockNumber,
                        $block['entity_type'],
                        $entityId,
                        $block['data_hash'],
                        $block['previous_hash']
                    );

                if (! hash_equals(
                    $calculatedHash,
                    $block['block_hash']
                )) {
                    throw new LogicException(
                        "Hash block {$blockNumber} tidak valid."
                    );
                }

                $previousHash = $block['block_hash'];
            }

            if (! hash_equals(
                $expectedHash,
                (string) $previousHash
            )) {
                throw new LogicException(
                    'Hash terakhir berbeda dari checkpoint bootstrap.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | DATABASE NODE
            |--------------------------------------------------------------------------
            */

            $connection = config(
                "blockchain.nodes.{$nodeId}.connection"
            );

            $database = DB::connection($connection);

            /*
            |--------------------------------------------------------------------------
            | TRANSACTION BOOTSTRAP
            |--------------------------------------------------------------------------
            */

            $result = $database->transaction(
                function () use (
                    $database,
                    $nodeId,
                    $blocks,
                    $expectedHeight,
                    $expectedHash
                ) {

                    $head = $database
                        ->table('blockchain_chain_heads')
                        ->where('id', 1)
                        ->lockForUpdate()
                        ->first();

                    if (! $head) {
                        throw new LogicException(
                            'Chain head tidak ditemukan.'
                        );
                    }

                    if (
                        (int) $head->block_number
                        > $expectedHeight
                    ) {
                        throw new LogicException(
                            'Ledger node sudah melewati checkpoint bootstrap.'
                        );
                    }

                    $before = $this->service
                        ->verifyChain($nodeId);

                    if (! $before['valid']) {
                        throw new LogicException(
                            'Ledger node tidak valid. Bootstrap ditolak.'
                        );
                    }

                    $stored = 0;

                    $existing = 0;

                    foreach ($blocks as $block) {

                        $response = $this->service
                            ->storeBlock(
                                $nodeId,
                                $block
                            );

                        if (
                            $response['status']
                            === 'stored'
                        ) {
                            $stored++;
                        } else {
                            $existing++;
                        }
                    }

                    $verification = $this->service
                        ->verifyChain($nodeId);

                    if (
                        ! $verification['valid']
                        || $verification['total_blocks']
                            !== $expectedHeight
                        || $verification['last_block_hash']
                            !== $expectedHash
                    ) {
                        throw new LogicException(
                            'Verifikasi akhir bootstrap gagal.'
                        );
                    }

                    return [

                        'success' => true,

                        'node_id' => $nodeId,

                        'status' => 'synchronized',

                        'stored_blocks' => $stored,

                        'existing_blocks' => $existing,

                        'total_blocks' =>
                            $verification['total_blocks'],

                        'last_block_hash' =>
                            $verification['last_block_hash'],

                        'chain_valid' => true,
                    ];
                },
                3
            );

            return response()->json($result);

        } catch (LogicException $e) {

            return response()->json([

                'success' => false,

                'node_id' => $nodeId,

                'message' => $e->getMessage(),

            ], 409);

        } catch (Throwable $e) {

            report($e);

            return response()->json([

                'success' => false,

                'node_id' => $nodeId,

                'message' =>
                    'Sinkronisasi awal mengalami kegagalan.',

            ], 503);
        }
    }
}