<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use InvalidArgumentException;
use LogicException;
use RuntimeException;
use Throwable;

class BlockchainConsensusCoordinator
{
    public function __construct(
        private BlockchainConsensusService $consensusService,
        private BlockchainNodeService $nodeService,
        private BlockchainService $blockchainService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | VALIDATE COORDINATOR
    |--------------------------------------------------------------------------
    */

    private function assertCoordinator(): void
    {
        $nodeId = (string) config(
            'blockchain.node_id',
            'main'
        );

        if ($nodeId !== 'main') {
            throw new LogicException(
                'Coordinator hanya boleh dijalankan pada server utama.'
            );
        }

        $this->getToken();
    }

    /*
    |--------------------------------------------------------------------------
    | BLOCKCHAIN TOKEN
    |--------------------------------------------------------------------------
    */

    private function getToken(): string
    {
        $token = config('blockchain.token');

        if (
            ! is_string($token)
            || strlen($token) < 32
        ) {
            throw new LogicException(
                'Blockchain API token belum dikonfigurasi.'
            );
        }

        return $token;
    }

    /*
    |--------------------------------------------------------------------------
    | HTTP CLIENT
    |--------------------------------------------------------------------------
    */

    private function request()
    {
        return Http::withToken(
            $this->getToken()
        )
            ->acceptJson()
            ->asJson()
            ->connectTimeout(3)
            ->timeout(15);
    }

    /*
    |--------------------------------------------------------------------------
    | NODE ENDPOINT
    |--------------------------------------------------------------------------
    */

    private function endpoint(
        string $nodeId,
        string $path
    ): string {

        $node = $this->nodeService
            ->getNode($nodeId);

        return rtrim($node['url'], '/')
            .'/api/node/consensus/'
            .ltrim($path, '/');
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATE NODE RESPONSE
    |--------------------------------------------------------------------------
    */

    private function validateResponse(
        $response,
        string $nodeId
    ): array {

        if (! $response->successful()) {
            throw new RuntimeException(
                "Node {$nodeId} mengembalikan HTTP "
                .$response->status().'.'
            );
        }

        $data = $response->json();

        if (! is_array($data)) {
            throw new RuntimeException(
                'Format response node tidak valid.'
            );
        }

        if (($data['success'] ?? false) !== true) {
            throw new RuntimeException(
                'Operasi pada node tidak berhasil.'
            );
        }

        if (($data['node_id'] ?? null) !== $nodeId) {
            throw new LogicException(
                'Identitas response node tidak sesuai.'
            );
        }

        return $data;
    }

    /*
    |--------------------------------------------------------------------------
    | GET CENTRAL BLOCK
    |--------------------------------------------------------------------------
    */

    public function getCentralBlock(
        int $blockNumber
    ): array {

        if ($blockNumber < 2) {
            throw new InvalidArgumentException(
                'Nomor block minimal 2.'
            );
        }

        $block = DB::connection('mysql')
            ->table('blockchain_records')
            ->where('block_number', $blockNumber)
            ->first([
                'block_number',
                'entity_type',
                'entity_id',
                'data_hash',
                'previous_hash',
                'block_hash',
            ]);

        if (! $block) {
            throw new LogicException(
                "Block {$blockNumber} tidak ditemukan pada ledger pusat."
            );
        }

        return [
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
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY CENTRAL CHAIN
    |--------------------------------------------------------------------------
    */

    private function assertCentralChain(): void
    {
        $verification = $this->blockchainService
            ->verifyChain();

        if (
            ($verification['valid'] ?? false)
            !== true
        ) {
            throw new LogicException(
                'Blockchain pusat tidak valid.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PREPARE BLOCK PROPOSAL
    |--------------------------------------------------------------------------
    */

    public function prepareProposal(
        int $blockNumber
    ): array {

        $this->assertCoordinator();

        $this->assertCentralChain();

        $block = $this->getCentralBlock(
            $blockNumber
        );

        return $this->consensusService
            ->createProposal($block);
    }

    /*
    |--------------------------------------------------------------------------
    | GET SINGLE NODE STATUS
    |--------------------------------------------------------------------------
    */

    public function getNodeStatus(
        string $nodeId
    ): array {

        $this->assertCoordinator();

        try {

            $response = $this->request()
                ->get(
                    $this->endpoint(
                        $nodeId,
                        'status'
                    )
                );

            $data = $this->validateResponse(
                $response,
                $nodeId
            );

            $expected = $this->consensusService
                ->getStatus();

            if (
                ($data['network_id'] ?? null)
                    !== $expected['network_id']

                || ($data['algorithm'] ?? null)
                    !== $expected['algorithm']

                || ($data['required_votes'] ?? null)
                    !== $expected['required_votes']

                || ($data['total_validators'] ?? null)
                    !== $expected['total_validators']
            ) {
                throw new LogicException(
                    'Konfigurasi konsensus node tidak sesuai.'
                );
            }

            return array_merge($data, [
                'online' => true,
            ]);

        } catch (Throwable $e) {

            return [
                'success' => false,
                'online' => false,
                'node_id' => $nodeId,
                'message' =>
                    'Status konsensus node tidak dapat diverifikasi.',
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | GET NETWORK STATUS
    |--------------------------------------------------------------------------
    */

    public function getNetworkStatus(): array
    {
        $this->assertCoordinator();

        $configuration = $this->consensusService
            ->getStatus();

        $centralVerification =
            $this->blockchainService->verifyChain();

        $centralHead = DB::connection('mysql')
            ->table('blockchain_records')
            ->orderByDesc('block_number')
            ->first([
                'block_number',
                'block_hash',
            ]);

        $results = [];

        foreach (
            array_keys($this->nodeService->getNodes())
            as $nodeId
        ) {
            $results[$nodeId] =
                $this->getNodeStatus($nodeId);
        }

        $onlineNodes = 0;
        $validNodes = 0;
        $readyValidators = 0;
        $synchronizedNodes = 0;

        foreach ($results as $node) {

            if (! ($node['online'] ?? false)) {
                continue;
            }

            $onlineNodes++;

            if ($node['chain_valid'] ?? false) {
                $validNodes++;
            }

            if (
                ($node['chain_valid'] ?? false)
                && ($node['keypair_valid'] ?? false)
            ) {
                $readyValidators++;
            }

            if (
                $centralHead
                && ($centralVerification['valid'] ?? false)
                && ($node['chain_valid'] ?? false)

                && (int) (
                    $node['chain_head']['block_number']
                    ?? 0
                ) === (int) $centralHead->block_number

                && (
                    $node['chain_head']['block_hash']
                    ?? null
                ) === $centralHead->block_hash
            ) {
                $synchronizedNodes++;
            }
        }

        return [
            'success' => true,

            'network_id' =>
                $configuration['network_id'],

            'algorithm' =>
                $configuration['algorithm'],

            'total_validators' =>
                $configuration['total_validators'],

            'required_votes' =>
                $configuration['required_votes'],

            'central_chain_valid' =>
                $centralVerification['valid'] ?? false,

            'central_head' =>
                $centralHead ? [
                    'block_number' =>
                        (int) $centralHead->block_number,

                    'block_hash' =>
                        $centralHead->block_hash,
                ] : null,

            'online_nodes' => $onlineNodes,

            'valid_nodes' => $validNodes,

            'ready_validators' => $readyValidators,

            'synchronized_nodes' =>
                $synchronizedNodes,

            'quorum_available' =>
                ($centralVerification['valid'] ?? false)
                && $readyValidators
                    >= $configuration['required_votes'],

            'all_synchronized' =>
                $synchronizedNodes
                    === $configuration['total_validators'],

            'nodes' => $results,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | REQUEST VALIDATOR VOTE
    |--------------------------------------------------------------------------
    */

    private function requestVote(
        string $nodeId,
        array $proposal
    ): array {

        try {

            $response = $this->request()
                ->post(
                    $this->endpoint(
                        $nodeId,
                        'vote'
                    ),
                    [
                        'proposal' => $proposal,
                    ]
                );

            $data = $this->validateResponse(
                $response,
                $nodeId
            );

            $vote = $data['vote'] ?? null;

            if (! is_array($vote)) {
                throw new LogicException(
                    'Response tidak mengandung vote.'
                );
            }

            if (
                ($vote['voter_node_id'] ?? null)
                !== $nodeId
            ) {
                throw new LogicException(
                    'Identitas pemilik vote tidak sesuai.'
                );
            }

            if (! $this->consensusService
                ->validateVote(
                    $proposal,
                    $vote
                )
            ) {
                throw new LogicException(
                    'Tanda tangan vote tidak valid.'
                );
            }

            return [
                'success' => true,
                'node_id' => $nodeId,
                'status' =>
                    $data['status'] ?? 'voted',
                'vote' => $vote,
            ];

        } catch (Throwable $e) {

            return [
                'success' => false,
                'node_id' => $nodeId,
                'status' => 'vote_unavailable',
                'message' =>
                    'Vote tidak tersedia atau tidak valid.',
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | RECOVER EXISTING CERTIFICATE
    |--------------------------------------------------------------------------
    |
    | Apabila block sebelumnya sudah berhasil
    | disimpan pada salah satu node, certificate
    | dapat digunakan kembali untuk sinkronisasi.
    |
    */

    private function recoverCertificate(
        array $proposal
    ): ?array {

        foreach (
            array_keys($this->nodeService->getNodes())
            as $nodeId
        ) {

            try {

                $response = $this->request()
                    ->get(
                        $this->endpoint(
                            $nodeId,
                            'certificate/'
                            .$proposal['block_number']
                        )
                    );

                if ($response->status() === 404) {
                    continue;
                }

                $data = $this->validateResponse(
                    $response,
                    $nodeId
                );

                $certificate =
                    $data['certificate'] ?? null;

                if (! is_array($certificate)) {
                    continue;
                }

                return $this->consensusService
                    ->verifyCertificate(
                        $proposal,
                        $certificate
                    );

            } catch (Throwable $e) {

                continue;
            }
        }

        return null;
    }

    /*
    |--------------------------------------------------------------------------
    | SEND COMMIT TO NODE
    |--------------------------------------------------------------------------
    */

    private function requestCommit(
        string $nodeId,
        array $proposal,
        array $certificate
    ): array {

        try {

            $response = $this->request()
                ->post(
                    $this->endpoint(
                        $nodeId,
                        'commit'
                    ),
                    [
                        'proposal' => $proposal,
                        'certificate' => $certificate,
                    ]
                );

            $data = $this->validateResponse(
                $response,
                $nodeId
            );

            if (
                ($data['block_number'] ?? null)
                    !== $proposal['block_number']

                || ($data['block_hash'] ?? null)
                    !== $proposal['block']['block_hash']

                || ! in_array(
                    $data['status'] ?? null,
                    [
                        'committed',
                        'already_committed',
                    ],
                    true
                )
            ) {
                throw new LogicException(
                    'Response commit tidak sesuai.'
                );
            }

            return [
                'success' => true,

                'node_id' => $nodeId,

                'status' =>
                    $data['status'],

                'block_number' =>
                    $data['block_number'],

                'block_hash' =>
                    $data['block_hash'],
            ];

        } catch (Throwable $e) {

            return [
                'success' => false,
                'node_id' => $nodeId,
                'status' => 'commit_unconfirmed',
                'message' =>
                    'Commit pada node belum dapat dikonfirmasi.',
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | RUN CONSENSUS
    |--------------------------------------------------------------------------
    */

    public function run(
        int $blockNumber
    ): array {

        $this->assertCoordinator();

        $database = DB::connection('mysql');

        $lock = $database->selectOne(
            'SELECT GET_LOCK(?, 0) AS acquired',
            ['hrd_blockchain_consensus']
        );

        if ((int) ($lock->acquired ?? 0) !== 1) {
            throw new RuntimeException(
                'Consensus Coordinator sedang berjalan.'
            );
        }

        try {

            return $this->processConsensus(
                $blockNumber
            );

        } finally {

            $database->selectOne(
                'SELECT RELEASE_LOCK(?) AS released',
                ['hrd_blockchain_consensus']
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | PROCESS CONSENSUS
    |--------------------------------------------------------------------------
    */

    private function processConsensus(
        int $blockNumber
    ): array {

        $startedAt = microtime(true);

        $proposal = $this->prepareProposal(
            $blockNumber
        );

        $requiredVotes = $this->consensusService
            ->getRequiredVotes();

        $nodes = array_keys(
            $this->nodeService->getNodes()
        );

        $voteResults = [];
        $commitResults = [];
        $validVotes = [];

        /*
        |--------------------------------------------------------------------------
        | STEP 1: RECOVER CERTIFICATE
        |--------------------------------------------------------------------------
        */

        $certificate = $this->recoverCertificate(
            $proposal
        );

        $certificateSource = $certificate
            ? 'existing_certificate'
            : 'new_votes';

        /*
        |--------------------------------------------------------------------------
        | STEP 2: COLLECT VALIDATOR VOTES
        |--------------------------------------------------------------------------
        */

        if ($certificate === null) {

            foreach ($nodes as $nodeId) {

                $result = $this->requestVote(
                    $nodeId,
                    $proposal
                );

                $voteResults[$nodeId] = $result;

                if ($result['success']) {
                    $validVotes[$nodeId] =
                        $result['vote'];
                }
            }

            /*
            |--------------------------------------------------------------------------
            | STEP 3: CHECK QUORUM
            |--------------------------------------------------------------------------
            */

            if (count($validVotes) < $requiredVotes) {

                return [
                    'success' => false,

                    'status' => 'quorum_not_reached',

                    'block_number' => $blockNumber,

                    'proposal_hash' =>
                        $proposal['proposal_hash'],

                    'total_validators' =>
                        count($nodes),

                    'valid_votes' =>
                        count($validVotes),

                    'required_votes' =>
                        $requiredVotes,

                    'quorum_reached' => false,

                    'committed_nodes' => 0,

                    'votes' => $voteResults,

                    'commits' => [],

                    'duration_seconds' => round(
                        microtime(true) - $startedAt,
                        4
                    ),

                    'message' =>
                        'Quorum belum tercapai. Block tidak dikirim untuk commit.',
                ];
            }

            /*
            |--------------------------------------------------------------------------
            | STEP 4: BUILD CERTIFICATE
            |--------------------------------------------------------------------------
            */

            $certificate = $this->consensusService
                ->createCertificate(
                    $proposal,
                    array_values($validVotes)
                );
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 5: VERIFY CERTIFICATE
        |--------------------------------------------------------------------------
        */

        $certificate = $this->consensusService
            ->verifyCertificate(
                $proposal,
                $certificate
            );

        /*
        |--------------------------------------------------------------------------
        | STEP 6: DISTRIBUTE COMMIT
        |--------------------------------------------------------------------------
        */

        foreach ($nodes as $nodeId) {

            $commitResults[$nodeId] =
                $this->requestCommit(
                    $nodeId,
                    $proposal,
                    $certificate
                );
        }

        /*
        |--------------------------------------------------------------------------
        | STEP 7: EVALUATE COMMIT RESULTS
        |--------------------------------------------------------------------------
        */

        $committedNodes = count(
            array_filter(
                $commitResults,
                fn ($result) =>
                    ($result['success'] ?? false)
                    === true
            )
        );

        $allCommitted =
            $committedNodes === count($nodes);

        $quorumCommitted =
            $committedNodes >= $requiredVotes;

        if ($allCommitted) {

            $status = 'committed';

            $message =
                'Block berhasil dikonfirmasi pada seluruh node.';

        } elseif ($quorumCommitted) {

            $status = 'partial_commit';

            $message =
                'Quorum commit tercapai, tetapi beberapa node belum terkonfirmasi.';

        } else {

            $status = 'commit_pending';

            $message =
                'Certificate valid, tetapi quorum commit belum terkonfirmasi.';
        }

        return [
            'success' => $quorumCommitted,

            'status' => $status,

            'network_id' =>
                $proposal['network_id'],

            'block_number' =>
                $blockNumber,

            'block_hash' =>
                $proposal['block']['block_hash'],

            'proposal_hash' =>
                $proposal['proposal_hash'],

            'total_validators' =>
                count($nodes),

            'valid_votes' =>
                $certificate['total_votes'],

            'required_votes' =>
                $requiredVotes,

            'quorum_reached' => true,

            'quorum_committed' =>
                $quorumCommitted,

            'committed_nodes' =>
                $committedNodes,

            'pending_nodes' =>
                count($nodes) - $committedNodes,

            'all_committed' =>
                $allCommitted,

            'certificate_source' =>
                $certificateSource,

            'certificate' =>
                $certificate,

            'votes' =>
                $voteResults,

            'commits' =>
                $commitResults,

            'duration_seconds' => round(
                microtime(true) - $startedAt,
                4
            ),

            'message' => $message,
        ];
    }
}
