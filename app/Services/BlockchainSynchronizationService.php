<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use LogicException;

class BlockchainSynchronizationService
{
    public function __construct(
        private BlockchainConsensusCoordinator $coordinator
    ) {}

    /*
    |--------------------------------------------------------------------------
    | TRUSTED BOOTSTRAP CHECKPOINT
    |--------------------------------------------------------------------------
    |
    | Block 1 sampai 13 merupakan ledger historis
    | yang sebelumnya sudah direplikasi.
    |
    */

    private const CHECKPOINT_NUMBER = 13;

    private const CHECKPOINT_HASH =
        '814cd6d0f745bee3b41c0a7aa8ee836a1f815bd61bee6cc6f8dfff74b4d7763b';

    /*
    |--------------------------------------------------------------------------
    | VALIDATE MAIN SERVER
    |--------------------------------------------------------------------------
    */

    private function assertMainServer(): void
    {
        $nodeId = (string) config(
            'blockchain.node_id',
            'main'
        );

        if ($nodeId !== 'main') {
            throw new LogicException(
                'Sinkronisasi hanya dapat dijalankan pada server utama.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATE TRUSTED CHECKPOINT
    |--------------------------------------------------------------------------
    */

    private function assertCheckpoint(): void
    {
        $record = DB::connection('mysql')
            ->table('blockchain_records')
            ->where(
                'block_number',
                self::CHECKPOINT_NUMBER
            )
            ->first([
                'block_number',
                'block_hash',
            ]);

        if (
            ! $record
            || $record->block_hash !== self::CHECKPOINT_HASH
        ) {
            throw new LogicException(
                'Checkpoint Blockchain historis tidak sesuai.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET SYNCHRONIZATION PLAN
    |--------------------------------------------------------------------------
    */

    public function getPlan(): array
    {
        $this->assertMainServer();

        $this->assertCheckpoint();

        $network = $this->coordinator
            ->getNetworkStatus();

        if (
            ($network['central_chain_valid'] ?? false)
            !== true
        ) {
            throw new LogicException(
                'Blockchain pusat tidak valid.'
            );
        }

        $centralHead = $network['central_head'] ?? null;

        if (! is_array($centralHead)) {
            throw new LogicException(
                'Chain head pusat tidak tersedia.'
            );
        }

        $centralNumber = (int) $centralHead['block_number'];

        if ($centralNumber < self::CHECKPOINT_NUMBER) {
            throw new LogicException(
                'Ledger pusat berada di bawah checkpoint.'
            );
        }

        $nodes = [];

        $readyNodes = [];

        $nextBlocks = [];

        $synchronizedNodes = 0;

        $blockedNodes = 0;

        $unavailableNodes = 0;

        /*
        |--------------------------------------------------------------------------
        | CHECK EACH VALIDATOR
        |--------------------------------------------------------------------------
        */

        foreach ($network['nodes'] as $nodeId => $node) {

            $online = ($node['online'] ?? false) === true;

            /*
            |--------------------------------------------------------------------------
            | NODE OFFLINE
            |--------------------------------------------------------------------------
            */

            if (! $online) {

                $unavailableNodes++;

                $nodes[$nodeId] = [
                    'node_id' => $nodeId,
                    'online' => false,
                    'status' => 'offline',
                    'block_number' => null,
                    'missing_blocks' => null,
                    'next_block' => null,
                ];

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | VALIDATE LOCAL CHAIN AND KEYPAIR
            |--------------------------------------------------------------------------
            */

            if (
                ($node['chain_valid'] ?? false) !== true
                || ($node['keypair_valid'] ?? false) !== true
            ) {

                $blockedNodes++;

                $nodes[$nodeId] = [
                    'node_id' => $nodeId,
                    'online' => true,
                    'status' => 'invalid_validator',
                    'block_number' =>
                        $node['chain_head']['block_number'] ?? null,
                    'missing_blocks' => null,
                    'next_block' => null,
                ];

                continue;
            }

            $head = $node['chain_head'] ?? null;

            if (
                ! is_array($head)
                || ! isset(
                    $head['block_number'],
                    $head['block_hash']
                )
            ) {

                $blockedNodes++;

                $nodes[$nodeId] = [
                    'node_id' => $nodeId,
                    'online' => true,
                    'status' => 'invalid_head',
                    'block_number' => null,
                    'missing_blocks' => null,
                    'next_block' => null,
                ];

                continue;
            }

            $nodeNumber = (int) $head['block_number'];

            $nodeHash = $head['block_hash'];

            /*
            |--------------------------------------------------------------------------
            | REQUIRE TRUSTED BOOTSTRAP
            |--------------------------------------------------------------------------
            */

            if ($nodeNumber < self::CHECKPOINT_NUMBER) {

                $blockedNodes++;

                $nodes[$nodeId] = [
                    'node_id' => $nodeId,
                    'online' => true,
                    'status' => 'bootstrap_required',
                    'block_number' => $nodeNumber,
                    'missing_blocks' => null,
                    'next_block' => null,
                ];

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | PREVENT INVALID CHAIN HEIGHT
            |--------------------------------------------------------------------------
            */

            if ($nodeNumber > $centralNumber) {

                $blockedNodes++;

                $nodes[$nodeId] = [
                    'node_id' => $nodeId,
                    'online' => true,
                    'status' => 'node_ahead_of_central',
                    'block_number' => $nodeNumber,
                    'missing_blocks' => null,
                    'next_block' => null,
                ];

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | CHECK NODE AGAINST CENTRAL LEDGER
            |--------------------------------------------------------------------------
            */

            $centralBlock = DB::connection('mysql')
                ->table('blockchain_records')
                ->where('block_number', $nodeNumber)
                ->first(['block_hash']);

            if (
                ! $centralBlock
                || ! is_string($nodeHash)
                || ! hash_equals(
                    $centralBlock->block_hash,
                    $nodeHash
                )
            ) {

                $blockedNodes++;

                $nodes[$nodeId] = [
                    'node_id' => $nodeId,
                    'online' => true,
                    'status' => 'chain_conflict',
                    'block_number' => $nodeNumber,
                    'missing_blocks' => null,
                    'next_block' => null,
                ];

                continue;
            }

            $readyNodes[] = $nodeId;

            $missingBlocks =
                $centralNumber - $nodeNumber;

            /*
            |--------------------------------------------------------------------------
            | NODE ALREADY SYNCHRONIZED
            |--------------------------------------------------------------------------
            */

            if ($missingBlocks === 0) {

                $synchronizedNodes++;

                $nodes[$nodeId] = [
                    'node_id' => $nodeId,
                    'online' => true,
                    'status' => 'synchronized',
                    'block_number' => $nodeNumber,
                    'block_hash' => $nodeHash,
                    'missing_blocks' => 0,
                    'next_block' => null,
                ];

                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | DETERMINE NEXT MISSING BLOCK
            |--------------------------------------------------------------------------
            */

            $nextBlock = $nodeNumber + 1;

            $nextBlocks[] = $nextBlock;

            $nodes[$nodeId] = [
                'node_id' => $nodeId,
                'online' => true,
                'status' => 'behind',
                'block_number' => $nodeNumber,
                'block_hash' => $nodeHash,
                'missing_blocks' => $missingBlocks,
                'next_block' => $nextBlock,
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | SELECT EARLIEST MISSING BLOCK
        |--------------------------------------------------------------------------
        |
        | Block diproses secara berurutan.
        | Tidak boleh melewati block yang belum tersedia.
        |
        */

        $nextBlock = ! empty($nextBlocks)
            ? min($nextBlocks)
            : null;

        $totalValidators = (int) $network['total_validators'];

        $requiredVotes = (int) $network['required_votes'];

        $allSynchronized =
            $synchronizedNodes === $totalValidators;

        $status = match (true) {

            $blockedNodes > 0 =>
                'blocked',

            $allSynchronized =>
                'synchronized',

            $nextBlock !== null =>
                'pending_sync',

            default =>
                'waiting_for_nodes',
        };

        return [
            'success' => $blockedNodes === 0,

            'network_id' =>
                $network['network_id'],

            'algorithm' =>
                $network['algorithm'],

            'status' =>
                $status,

            'checkpoint_number' =>
                self::CHECKPOINT_NUMBER,

            'central_block_number' =>
                $centralNumber,

            'central_block_hash' =>
                $centralHead['block_hash'],

            'total_validators' =>
                $totalValidators,

            'required_votes' =>
                $requiredVotes,

            'ready_validators' =>
                count($readyNodes),

            'ready_nodes' =>
                $readyNodes,

            'synchronized_nodes' =>
                $synchronizedNodes,

            'unavailable_nodes' =>
                $unavailableNodes,

            'blocked_nodes' =>
                $blockedNodes,

            'quorum_available' =>
                $blockedNodes === 0
                && count($readyNodes) >= $requiredVotes,

            'next_block' =>
                $nextBlock,

            'has_pending_blocks' =>
                $nextBlock !== null,

            'all_synchronized' =>
                $allSynchronized,

            'nodes' =>
                $nodes,

            'checked_at' =>
                now('UTC')->toIso8601String(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | SYNCHRONIZE NEXT BLOCK
    |--------------------------------------------------------------------------
    |
    | Memproses maksimal satu block dalam satu
    | eksekusi agar durasi job tetap terkendali.
    |
    */

    public function synchronize(): array
    {
        $this->assertMainServer();

        $startedAt = microtime(true);

        $plan = $this->getPlan();

        /*
        |--------------------------------------------------------------------------
        | BLOCK UNSAFE SYNCHRONIZATION
        |--------------------------------------------------------------------------
        */

        if ($plan['blocked_nodes'] > 0) {

            return [
                'success' => false,
                'status' => 'blocked',
                'processed_block' => null,
                'all_synchronized' => false,
                'plan' => $plan,
                'message' =>
                    'Sinkronisasi dihentikan karena ditemukan validator atau chain yang tidak valid.',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | NO CHANGES REQUIRED
        |--------------------------------------------------------------------------
        */

        if ($plan['all_synchronized']) {

            return [
                'success' => true,
                'status' => 'no_changes',
                'processed_block' => null,
                'committed_nodes' => 0,
                'all_synchronized' => true,
                'duration_seconds' => round(
                    microtime(true) - $startedAt,
                    4
                ),
                'plan' => $plan,
                'message' =>
                    'Seluruh node sudah tersinkronisasi.',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | WAIT FOR NODE RECOVERY
        |--------------------------------------------------------------------------
        */

        if ($plan['next_block'] === null) {

            return [
                'success' => false,
                'status' => 'waiting_for_nodes',
                'processed_block' => null,
                'all_synchronized' => false,
                'plan' => $plan,
                'message' =>
                    'Node yang dapat diverifikasi sudah sinkron. Status node lainnya belum dapat dikonfirmasi.',
            ];
        }

        /*
        |--------------------------------------------------------------------------
        | EXECUTE CONSENSUS
        |--------------------------------------------------------------------------
        |
        | Coordinator dapat menggunakan vote baru
        | atau certificate konsensus yang sudah ada.
        |
        */

        $blockNumber = (int) $plan['next_block'];

        $result = $this->coordinator
            ->run($blockNumber);

        /*
        |--------------------------------------------------------------------------
        | GET UPDATED NETWORK STATUS
        |--------------------------------------------------------------------------
        */

        $updatedPlan = $this->getPlan();

        /*
        |--------------------------------------------------------------------------
        | EVALUATE SYNCHRONIZATION RESULT
        |--------------------------------------------------------------------------
        */

        $consensusSuccess =
            ($result['success'] ?? false) === true;

        $allSynchronized =
            $updatedPlan['all_synchronized'];

        $success =
            $consensusSuccess
            && $updatedPlan['blocked_nodes'] === 0;

        $status = match (true) {

            $updatedPlan['blocked_nodes'] > 0 =>
                'blocked',

            $success && $allSynchronized =>
                'synchronized',

            $success =>
                'partial_sync',

            default =>
                $result['status'] ?? 'sync_failed',
        };

        return [
            'success' =>
                $success,

            'status' =>
                $status,

            'processed_block' =>
                $blockNumber,

            'central_block_number' =>
                $updatedPlan['central_block_number'],

            'valid_votes' =>
                $result['valid_votes'] ?? 0,

            'required_votes' =>
                $plan['required_votes'],

            'quorum_reached' =>
                $result['quorum_reached'] ?? false,

            'committed_nodes' =>
                $result['committed_nodes'] ?? 0,

            'synchronized_nodes' =>
                $updatedPlan['synchronized_nodes'],

            'unavailable_nodes' =>
                $updatedPlan['unavailable_nodes'],

            'certificate_source' =>
                $result['certificate_source'] ?? null,

            'all_synchronized' =>
                $allSynchronized,

            'has_pending_blocks' =>
                $updatedPlan['has_pending_blocks'],

            'next_block' =>
                $updatedPlan['next_block'],

            'duration_seconds' => round(
                microtime(true) - $startedAt,
                4
            ),

            'consensus' =>
                collect($result)
                    ->except([
                        'certificate',
                        'votes',
                    ])
                    ->all(),

            'plan' =>
                $updatedPlan,

            'message' => match ($status) {

                'blocked' =>
                    'Sinkronisasi dihentikan karena kondisi chain atau validator tidak valid.',

                'synchronized' =>
                    'Seluruh node berhasil tersinkronisasi.',

                'partial_sync' =>
                    'Konsensus berhasil, tetapi sinkronisasi jaringan belum lengkap.',

                default =>
                    'Sinkronisasi belum berhasil diselesaikan.',
            },
        ];
    }
}
