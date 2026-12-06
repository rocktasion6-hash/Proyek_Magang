<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use LogicException;

class BlockchainConsensusService
{
    public function __construct(
        private BlockchainNodeService $nodeService,
        private BlockchainSignatureService $signatureService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | NETWORK CONFIGURATION
    |--------------------------------------------------------------------------
    */

    public function getNetworkId(): string
    {
        $networkId = (string) config('blockchain.network_id');

        if ($networkId !== 'hrd-private-blockchain') {
            throw new LogicException(
                'Blockchain Network ID tidak sesuai.'
            );
        }

        return $networkId;
    }

    public function getRequiredVotes(): int
    {
        $registry = $this->signatureService->verifyRegistry();

        if (! $registry['success']) {
            throw new LogicException(
                'Public key registry tidak valid.'
            );
        }

        $configuredNodes = array_keys(
            config('blockchain.nodes', [])
        );

        $registeredNodes = array_keys(
            $this->nodeService->getNodes()
        );

        sort($configuredNodes);
        sort($registeredNodes);

        if ($configuredNodes !== $registeredNodes) {
            throw new LogicException(
                'Daftar validator tidak sesuai.'
            );
        }

        $required = (int) config(
            'blockchain.consensus.minimum_votes',
            2
        );

        if ($required < 2 || $required > 3) {
            throw new LogicException(
                'Quorum harus antara 2 dan 3 validator.'
            );
        }

        return $required;
    }

    /*
    |--------------------------------------------------------------------------
    | CURRENT VALIDATOR
    |--------------------------------------------------------------------------
    */

    private function currentNodeId(): string
    {
        $nodeId = $this->signatureService
            ->getCurrentNodeId();

        $identity = $this->nodeService
            ->getIdentity($nodeId);

        if (
            $identity['network_id']
            !== $this->getNetworkId()
        ) {
            throw new LogicException(
                'Identitas validator tidak sesuai.'
            );
        }

        return $nodeId;
    }

    private function connection(string $nodeId)
    {
        $node = $this->nodeService->getNode($nodeId);

        return DB::connection($node['connection']);
    }

    /*
    |--------------------------------------------------------------------------
    | HASH VALIDATION
    |--------------------------------------------------------------------------
    */

    private function isValidHash(mixed $hash): bool
    {
        return is_string($hash)
            && preg_match(
                '/^[a-f0-9]{64}$/D',
                $hash
            ) === 1;
    }

    /*
    |--------------------------------------------------------------------------
    | NORMALIZE BLOCK
    |--------------------------------------------------------------------------
    */

    private function normalizeBlock(array $block): array
    {
        $requiredFields = [
            'block_number',
            'entity_type',
            'entity_id',
            'data_hash',
            'previous_hash',
            'block_hash',
        ];

        foreach ($requiredFields as $field) {
            if (! array_key_exists($field, $block)) {
                throw new InvalidArgumentException(
                    "Field {$field} wajib tersedia."
                );
            }
        }

        $blockNumber = filter_var(
            $block['block_number'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 2]]
        );

        $entityId = filter_var(
            $block['entity_id'],
            FILTER_VALIDATE_INT,
            ['options' => ['min_range' => 0]]
        );

        if ($blockNumber === false) {
            throw new InvalidArgumentException(
                'Nomor block tidak valid.'
            );
        }

        if ($entityId === false) {
            throw new InvalidArgumentException(
                'Entity ID tidak valid.'
            );
        }

        if (
            ! is_string($block['entity_type'])
            || trim($block['entity_type']) === ''
            || strlen($block['entity_type']) > 255
            || str_contains($block['entity_type'], '|')
            || $block['entity_type'] === 'genesis'
        ) {
            throw new InvalidArgumentException(
                'Entity type tidak valid.'
            );
        }

        foreach (
            ['data_hash', 'previous_hash', 'block_hash']
            as $field
        ) {
            if (! $this->isValidHash($block[$field])) {
                throw new InvalidArgumentException(
                    "Format {$field} tidak valid."
                );
            }
        }

        return [
            'block_number' => $blockNumber,
            'entity_type' => $block['entity_type'],
            'entity_id' => $entityId,
            'data_hash' => $block['data_hash'],
            'previous_hash' => $block['previous_hash'],
            'block_hash' => $block['block_hash'],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATE BLOCK HASH
    |--------------------------------------------------------------------------
    */

    private function assertBlockHash(array $block): void
    {
        $expectedHash = $this->nodeService
            ->calculateBlockHash(
                $block['block_number'],
                $block['entity_type'],
                $block['entity_id'],
                $block['data_hash'],
                $block['previous_hash']
            );

        if (! hash_equals(
            $expectedHash,
            $block['block_hash']
        )) {
            throw new LogicException(
                'Block hash tidak sesuai.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE PROPOSAL HASH
    |--------------------------------------------------------------------------
    */

    public function calculateProposalHash(
        array $block
    ): string {
        $block = $this->normalizeBlock($block);

        $this->assertBlockHash($block);

        $payload = [
            'protocol' => 'hrd-blockchain-consensus-v1',
            'network_id' => $this->getNetworkId(),
            'block' => $block,
        ];

        return hash(
            'sha256',
            json_encode(
                $payload,
                JSON_UNESCAPED_SLASHES
                | JSON_UNESCAPED_UNICODE
                | JSON_THROW_ON_ERROR
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE PROPOSAL
    |--------------------------------------------------------------------------
    */

    public function createProposal(array $block): array
    {
        $block = $this->normalizeBlock($block);

        $this->assertBlockHash($block);

        return [
            'network_id' => $this->getNetworkId(),
            'block_number' => $block['block_number'],
            'proposal_hash' =>
                $this->calculateProposalHash($block),
            'block' => $block,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATE PROPOSAL
    |--------------------------------------------------------------------------
    */

    public function validateProposal(
        array $proposal
    ): array {
        $requiredFields = [
            'network_id',
            'block_number',
            'proposal_hash',
            'block',
        ];

        foreach ($requiredFields as $field) {
            if (! array_key_exists($field, $proposal)) {
                throw new InvalidArgumentException(
                    "Proposal field {$field} wajib tersedia."
                );
            }
        }

        if (
            $proposal['network_id']
            !== $this->getNetworkId()
        ) {
            throw new LogicException(
                'Proposal berasal dari network berbeda.'
            );
        }

        if (! is_array($proposal['block'])) {
            throw new InvalidArgumentException(
                'Format block proposal tidak valid.'
            );
        }

        $block = $this->normalizeBlock(
            $proposal['block']
        );

        $this->assertBlockHash($block);

        if (
            ! is_int($proposal['block_number'])
            || $proposal['block_number']
                !== $block['block_number']
        ) {
            throw new LogicException(
                'Nomor proposal tidak sesuai.'
            );
        }

        $expectedProposalHash =
            $this->calculateProposalHash($block);

        if (
            ! $this->isValidHash(
                $proposal['proposal_hash']
            )
            || ! hash_equals(
                $expectedProposalHash,
                $proposal['proposal_hash']
            )
        ) {
            throw new LogicException(
                'Proposal hash tidak sesuai.'
            );
        }

        return [
            'network_id' => $this->getNetworkId(),
            'block_number' => $block['block_number'],
            'proposal_hash' => $expectedProposalHash,
            'block' => $block,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | LOCK CHAIN HEAD
    |--------------------------------------------------------------------------
    */

    private function lockHead($database): object
    {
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

        return $head;
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATE LOCAL CHAIN
    |--------------------------------------------------------------------------
    */

    private function assertValidChain(
        string $nodeId
    ): void {
        $verification = $this->nodeService
            ->verifyChain($nodeId);

        if (! $verification['valid']) {
            throw new LogicException(
                'Blockchain lokal tidak valid.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATE NEXT BLOCK
    |--------------------------------------------------------------------------
    */

    private function assertNextBlock(
        array $block,
        object $head
    ): void {
        $expectedNumber =
            (int) $head->block_number + 1;

        if (
            $block['block_number']
            !== $expectedNumber
        ) {
            throw new LogicException(
                "Block berikutnya harus {$expectedNumber}."
            );
        }

        if (
            $block['previous_hash']
            !== $head->block_hash
        ) {
            throw new LogicException(
                'Previous hash tidak sesuai dengan head.'
            );
        }

        $this->assertBlockHash($block);
    }

    /*
    |--------------------------------------------------------------------------
    | CONVERT STORED VOTE
    |--------------------------------------------------------------------------
    */

    private function voteFromRecord(
        object $record
    ): array {
        return [
            'network_id' => $record->network_id,
            'block_number' =>
                (int) $record->block_number,
            'proposal_hash' => $record->proposal_hash,
            'voter_node_id' => $record->voter_node_id,
            'decision' => $record->decision,
            'signature' => $record->signature,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATE SIGNED VOTE
    |--------------------------------------------------------------------------
    */

    public function validateVote(
        array $proposal,
        array $vote
    ): bool {
        $proposal = $this->validateProposal(
            $proposal
        );

        if (
            ($vote['network_id'] ?? null)
                !== $proposal['network_id']

            || ($vote['block_number'] ?? null)
                !== $proposal['block_number']

            || ($vote['proposal_hash'] ?? null)
                !== $proposal['proposal_hash']

            || ($vote['decision'] ?? null)
                !== 'approve'
        ) {
            return false;
        }

        return $this->signatureService
            ->verifyVote($vote);
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE AND STORE VALIDATOR VOTE
    |--------------------------------------------------------------------------
    */

    public function vote(array $proposal): array
    {
        $proposal = $this->validateProposal(
            $proposal
        );

        $this->getRequiredVotes();

        $nodeId = $this->currentNodeId();

        $database = $this->connection($nodeId);

        return $database->transaction(
            function () use (
                $database,
                $nodeId,
                $proposal
            ) {
                $head = $this->lockHead($database);

                $this->assertValidChain($nodeId);

                $existing = $database
                    ->table('blockchain_votes')
                    ->where(
                        'network_id',
                        $proposal['network_id']
                    )
                    ->where(
                        'block_number',
                        $proposal['block_number']
                    )
                    ->where('voter_node_id', $nodeId)
                    ->lockForUpdate()
                    ->first();

                /*
                |--------------------------------------------------------------------------
                | PREVENT DOUBLE VOTING
                |--------------------------------------------------------------------------
                */

                if ($existing) {
                    $storedVote =
                        $this->voteFromRecord($existing);

                    if (! $this->validateVote(
                        $proposal,
                        $storedVote
                    )) {
                        throw new LogicException(
                            'Validator sudah memberikan suara '
                            .'untuk proposal berbeda.'
                        );
                    }

                    return [
                        'success' => true,
                        'status' => 'already_voted',
                        'node_id' => $nodeId,
                        'vote' => $storedVote,
                    ];
                }

                $this->assertNextBlock(
                    $proposal['block'],
                    $head
                );

                $vote = $this->signatureService
                    ->signVote(
                        $proposal['block_number'],
                        $proposal['proposal_hash'],
                        'approve'
                    );

                if (! $this->validateVote(
                    $proposal,
                    $vote
                )) {
                    throw new LogicException(
                        'Tanda tangan vote tidak valid.'
                    );
                }

                $database
                    ->table('blockchain_votes')
                    ->insert(array_merge(
                        $vote,
                        [
                            'voted_at' => now('UTC'),
                            'created_at' => now('UTC'),
                            'updated_at' => now('UTC'),
                        ]
                    ));

                return [
                    'success' => true,
                    'status' => 'voted',
                    'node_id' => $nodeId,
                    'vote' => $vote,
                ];
            },
            3
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE QUORUM CERTIFICATE
    |--------------------------------------------------------------------------
    */

    public function createCertificate(
        array $proposal,
        array $votes
    ): array {
        $proposal = $this->validateProposal(
            $proposal
        );

        $requiredVotes = $this->getRequiredVotes();

        $uniqueVotes = [];

        foreach ($votes as $vote) {
            if (
                ! is_array($vote)
                || ! $this->validateVote(
                    $proposal,
                    $vote
                )
            ) {
                throw new LogicException(
                    'Certificate mengandung vote tidak valid.'
                );
            }

            $nodeId = $vote['voter_node_id'];

            if (isset($uniqueVotes[$nodeId])) {
                throw new LogicException(
                    'Terdapat vote validator yang duplikat.'
                );
            }

            $uniqueVotes[$nodeId] = [
                'network_id' => $vote['network_id'],
                'block_number' => $vote['block_number'],
                'proposal_hash' => $vote['proposal_hash'],
                'voter_node_id' => $nodeId,
                'decision' => $vote['decision'],
                'signature' => $vote['signature'],
            ];
        }

        $totalVotes = count($uniqueVotes);

        if ($totalVotes < $requiredVotes) {
            throw new LogicException(
                "Quorum belum tercapai: "
                ."{$totalVotes}/{$requiredVotes} vote."
            );
        }

        ksort($uniqueVotes);

        return [
            'network_id' => $proposal['network_id'],
            'block_number' => $proposal['block_number'],
            'block_hash' =>
                $proposal['block']['block_hash'],
            'proposal_hash' =>
                $proposal['proposal_hash'],
            'total_votes' => $totalVotes,
            'required_votes' => $requiredVotes,
            'votes' => array_values($uniqueVotes),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY QUORUM CERTIFICATE
    |--------------------------------------------------------------------------
    */

    public function verifyCertificate(
        array $proposal,
        array $certificate
    ): array {
        if (! is_array(
            $certificate['votes'] ?? null
        )) {
            throw new InvalidArgumentException(
                'Certificate tidak memiliki daftar vote.'
            );
        }

        $expected = $this->createCertificate(
            $proposal,
            $certificate['votes']
        );

        foreach ([
            'network_id',
            'block_number',
            'block_hash',
            'proposal_hash',
            'total_votes',
            'required_votes',
        ] as $field) {
            if (
                ! array_key_exists($field, $certificate)
                || $certificate[$field]
                    !== $expected[$field]
            ) {
                throw new LogicException(
                    "Certificate field {$field} tidak sesuai."
                );
            }
        }

        return $expected;
    }

    /*
    |--------------------------------------------------------------------------
    | COMMIT APPROVED BLOCK
    |--------------------------------------------------------------------------
    */

    public function commit(
        array $proposal,
        array $certificate
    ): array {
        $proposal = $this->validateProposal(
            $proposal
        );

        $certificate = $this->verifyCertificate(
            $proposal,
            $certificate
        );

        $nodeId = $this->currentNodeId();

        $database = $this->connection($nodeId);

        return $database->transaction(
            function () use (
                $database,
                $nodeId,
                $proposal,
                $certificate
            ) {
                $head = $this->lockHead($database);

                $this->assertValidChain($nodeId);

                $existingCommit = $database
                    ->table('blockchain_commits')
                    ->where(
                        'network_id',
                        $proposal['network_id']
                    )
                    ->where(
                        'block_number',
                        $proposal['block_number']
                    )
                    ->lockForUpdate()
                    ->first();

                /*
                |--------------------------------------------------------------------------
                | IDEMPOTENT COMMIT
                |--------------------------------------------------------------------------
                */

                if ($existingCommit) {
                    if (
                        $existingCommit->proposal_hash
                            !== $proposal['proposal_hash']

                        || $existingCommit->block_hash
                            !== $proposal['block']['block_hash']
                    ) {
                        throw new LogicException(
                            'Konflik consensus commit.'
                        );
                    }

                    $storedBlock = $this->nodeService
                        ->getBlock(
                            $nodeId,
                            $proposal['block_number']
                        );

                    if (
                        $storedBlock !== $proposal['block']
                    ) {
                        throw new LogicException(
                            'Block commit tidak sesuai ledger.'
                        );
                    }

                    $storedCertificate = json_decode(
                        $existingCommit->vote_certificate,
                        true,
                        512,
                        JSON_THROW_ON_ERROR
                    );

                    $verifiedCertificate =
                        $this->verifyCertificate(
                            $proposal,
                            $storedCertificate
                        );

                    if (
                        (int) $existingCommit->total_votes
                            !== $verifiedCertificate['total_votes']

                        || (int) $existingCommit->required_votes
                            !== $verifiedCertificate['required_votes']
                    ) {
                        throw new LogicException(
                            'Statistik commit tidak sesuai certificate.'
                        );
                    }

                    return [
                        'success' => true,
                        'status' => 'already_committed',
                        'node_id' => $nodeId,
                        'block_number' =>
                            $proposal['block_number'],
                        'block_hash' =>
                            $proposal['block']['block_hash'],
                    ];
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDATE NEXT BLOCK
                |--------------------------------------------------------------------------
                */

                $this->assertNextBlock(
                    $proposal['block'],
                    $head
                );

                /*
                |--------------------------------------------------------------------------
                | STORE BLOCK
                |--------------------------------------------------------------------------
                */

                $stored = $this->nodeService
                    ->storeBlock(
                        $nodeId,
                        $proposal['block']
                    );

                if (
                    ! ($stored['success'] ?? false)
                    || ($stored['status'] ?? null)
                        !== 'stored'
                ) {
                    throw new LogicException(
                        'Block gagal disimpan.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | STORE CONSENSUS CERTIFICATE
                |--------------------------------------------------------------------------
                */

                $database
                    ->table('blockchain_commits')
                    ->insert([
                        'network_id' =>
                            $certificate['network_id'],

                        'block_number' =>
                            $certificate['block_number'],

                        'block_hash' =>
                            $certificate['block_hash'],

                        'proposal_hash' =>
                            $certificate['proposal_hash'],

                        'total_votes' =>
                            $certificate['total_votes'],

                        'required_votes' =>
                            $certificate['required_votes'],

                        'vote_certificate' => json_encode(
                            $certificate,
                            JSON_UNESCAPED_SLASHES
                            | JSON_UNESCAPED_UNICODE
                            | JSON_THROW_ON_ERROR
                        ),

                        'committed_at' => now('UTC'),
                        'created_at' => now('UTC'),
                        'updated_at' => now('UTC'),
                    ]);

                $this->assertValidChain($nodeId);

                return [
                    'success' => true,
                    'status' => 'committed',
                    'node_id' => $nodeId,
                    'block_number' =>
                        $certificate['block_number'],
                    'block_hash' =>
                        $certificate['block_hash'],
                    'total_votes' =>
                        $certificate['total_votes'],
                    'required_votes' =>
                        $certificate['required_votes'],
                    'chain_valid' => true,
                ];
            },
            3
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GET COMMIT CERTIFICATE
    |--------------------------------------------------------------------------
    */

    public function getCertificate(
        int $blockNumber
    ): ?array {
        $nodeId = $this->currentNodeId();

        $record = $this->connection($nodeId)
            ->table('blockchain_commits')
            ->where('network_id', $this->getNetworkId())
            ->where('block_number', $blockNumber)
            ->first();

        if (! $record) {
            return null;
        }

        $block = $this->nodeService
            ->getBlock($nodeId, $blockNumber);

        if (! $block) {
            throw new LogicException(
                'Block untuk certificate tidak ditemukan.'
            );
        }

        $proposal = $this->createProposal($block);

        return $this->verifyCertificate(
            $proposal,
            json_decode(
                $record->vote_certificate,
                true,
                512,
                JSON_THROW_ON_ERROR
            )
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CONSENSUS CONFIGURATION STATUS
    |--------------------------------------------------------------------------
    */

    public function getStatus(): array
    {
        $requiredVotes = $this->getRequiredVotes();

        return [
            'success' => true,
            'network_id' => $this->getNetworkId(),
            'algorithm' => 'signed-quorum',
            'signature_algorithm' => 'Ed25519',
            'total_validators' => count(
                $this->nodeService->getNodes()
            ),
            'required_votes' => $requiredVotes,
            'validators' => array_keys(
                $this->nodeService->getNodes()
            ),
        ];
    }
}
