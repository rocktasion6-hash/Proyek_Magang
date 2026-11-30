<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use InvalidArgumentException;
use LogicException;
use Throwable;

class BlockchainNodeService
{
    /*
    |--------------------------------------------------------------------------
    | KONFIGURASI BLOCKCHAIN NETWORK
    |--------------------------------------------------------------------------
    */

    private const NETWORK_ID = 'hrd-private-blockchain';

    private array $nodes = [
        'node-1' => [
            'name' => 'Blockchain Node 1',
            'connection' => 'blockchain_node_1',
            'url' => 'http://127.0.0.1:8001',
        ],

        'node-2' => [
            'name' => 'Blockchain Node 2',
            'connection' => 'blockchain_node_2',
            'url' => 'http://127.0.0.1:8002',
        ],

        'node-3' => [
            'name' => 'Blockchain Node 3',
            'connection' => 'blockchain_node_3',
            'url' => 'http://127.0.0.1:8003',
        ],
    ];

    /*
    |--------------------------------------------------------------------------
    | DAFTAR NODE
    |--------------------------------------------------------------------------
    */

    public function getNodes(): array
    {
        return $this->nodes;
    }

    public function getNode(string $nodeId): array
    {
        if (! isset($this->nodes[$nodeId])) {
            throw new InvalidArgumentException(
                "Blockchain node {$nodeId} tidak ditemukan."
            );
        }

        return array_merge(
            ['node_id' => $nodeId],
            $this->nodes[$nodeId]
        );
    }

    /*
    |--------------------------------------------------------------------------
    | DATABASE CONNECTION
    |--------------------------------------------------------------------------
    */

    private function connection(string $nodeId)
    {
        $node = $this->getNode($nodeId);

        return DB::connection(
            $node['connection']
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI IDENTITAS NODE
    |--------------------------------------------------------------------------
    */

    public function getIdentity(string $nodeId): array
    {
        $database = $this->connection($nodeId);

        $identity = $database
            ->table('node_identity')
            ->where('id', 1)
            ->first();

        if (! $identity) {
            throw new LogicException(
                "Identitas {$nodeId} tidak ditemukan."
            );
        }

        if (
            $identity->node_id !== $nodeId
            || $identity->network_id !== self::NETWORK_ID
        ) {
            throw new LogicException(
                "Identitas atau network {$nodeId} tidak sesuai."
            );
        }

        return [
            'node_id' => $identity->node_id,
            'node_name' => $identity->node_name,
            'network_id' => $identity->network_id,
            'database' => $database->getDatabaseName(),
            'url' => $this->getNode($nodeId)['url'],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL CHAIN HEAD
    |--------------------------------------------------------------------------
    */

    public function getHead(string $nodeId): array
    {
        $this->getIdentity($nodeId);

        $head = $this->connection($nodeId)
            ->table('blockchain_chain_heads')
            ->where('id', 1)
            ->first();

        if (! $head) {
            throw new LogicException(
                "Chain head {$nodeId} tidak ditemukan."
            );
        }

        return [
            'block_number' => (int) $head->block_number,
            'block_hash' => $head->block_hash,
            'updated_at' => $head->updated_at,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL STATUS NODE
    |--------------------------------------------------------------------------
    */

    public function getNodeStatus(string $nodeId): array
    {
        $node = $this->getNode($nodeId);

        try {
            $database = $this->connection($nodeId);

            $database->getPdo();

            $schema = Schema::connection(
                $node['connection']
            );

            $requiredTables = [
                'node_identity',
                'blockchain_records',
                'blockchain_chain_heads',
            ];

            foreach ($requiredTables as $table) {
                if (! $schema->hasTable($table)) {
                    throw new LogicException(
                        "Tabel {$table} belum tersedia."
                    );
                }
            }

            $identity = $this->getIdentity($nodeId);

            $head = $this->getHead($nodeId);

            $verification = $this->verifyChain($nodeId);

            return [
                'success' => true,
                'node_id' => $nodeId,
                'node_name' => $identity['node_name'],
                'network_id' => $identity['network_id'],
                'database' => $identity['database'],
                'url' => $identity['url'],
                'database_status' => 'connected',
                'total_blocks' => $verification['total_blocks'],
                'chain_head' => $head,
                'chain_valid' => $verification['valid'],
                'verification_message' => $verification['message'],
            ];

        } catch (Throwable $e) {

            return [
                'success' => false,
                'node_id' => $nodeId,
                'node_name' => $node['name'],
                'database_status' => 'unavailable',
                'message' => $e->getMessage(),
            ];
        }
    }

    /*
    |--------------------------------------------------------------------------
    | STATUS SELURUH NODE
    |--------------------------------------------------------------------------
    */

    public function getNetworkStatus(): array
    {
        $results = [];

        foreach (array_keys($this->nodes) as $nodeId) {
            $results[$nodeId] = $this->getNodeStatus(
                $nodeId
            );
        }

        $availableNodes = collect($results)
            ->where('success', true)
            ->count();

        $validNodes = collect($results)
            ->where('success', true)
            ->where('chain_valid', true)
            ->count();

        return [
            'network_id' => self::NETWORK_ID,
            'total_nodes' => count($this->nodes),
            'available_nodes' => $availableNodes,
            'unavailable_nodes' =>
                count($this->nodes) - $availableNodes,
            'valid_nodes' => $validNodes,
            'nodes' => $results,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | BLOCK HASH
    |--------------------------------------------------------------------------
    |
    | Menggunakan algoritma yang sama dengan BlockchainService lama.
    | Hash lama tidak boleh berubah.
    |
    */

    public function calculateBlockHash(
        int $blockNumber,
        string $entityType,
        int $entityId,
        string $dataHash,
        ?string $previousHash
    ): string {

        $payload = implode('|', [
            $blockNumber,
            $entityType,
            $entityId,
            $dataHash,
            $previousHash ?? '0',
        ]);

        return hash('sha256', $payload);
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI FORMAT HASH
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
    | VALIDASI FORMAT BLOCK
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
            ['options' => ['min_range' => 1]]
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
        ) {
            throw new InvalidArgumentException(
                'Entity type tidak valid.'
            );
        }

        if (! $this->isValidHash($block['data_hash'])) {
            throw new InvalidArgumentException(
                'Data hash tidak valid.'
            );
        }

        if (! $this->isValidHash($block['block_hash'])) {
            throw new InvalidArgumentException(
                'Block hash tidak valid.'
            );
        }

        if (
            $block['previous_hash'] !== null
            && ! $this->isValidHash($block['previous_hash'])
        ) {
            throw new InvalidArgumentException(
                'Previous hash tidak valid.'
            );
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
    | VALIDASI BLOCK HASH DAN GENESIS
    |--------------------------------------------------------------------------
    */

    private function assertBlockHash(array $block): void
    {
        $expectedHash = $this->calculateBlockHash(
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

        if ($block['block_number'] === 1) {
            if (
                $block['entity_type'] !== 'genesis'
                || $block['entity_id'] !== 0
                || $block['previous_hash'] !== null
            ) {
                throw new LogicException(
                    'Genesis block tidak valid.'
                );
            }
        } else {
            if ($block['entity_type'] === 'genesis') {
                throw new LogicException(
                    'Genesis hanya boleh berada pada block pertama.'
                );
            }

            if ($block['previous_hash'] === null) {
                throw new LogicException(
                    'Previous hash wajib tersedia.'
                );
            }
        }
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL DAN LOCK CHAIN HEAD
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
    | VALIDASI HEAD TERHADAP BLOCK TERAKHIR
    |--------------------------------------------------------------------------
    */

    private function assertHeadMatchesLedger(
        $database,
        object $head
    ): void {

        $lastBlock = $database
            ->table('blockchain_records')
            ->orderByDesc('block_number')
            ->first();

        $lastNumber = $lastBlock
            ? (int) $lastBlock->block_number
            : 0;

        $lastHash = $lastBlock?->block_hash;

        if (
            (int) $head->block_number !== $lastNumber
            || $head->block_hash !== $lastHash
        ) {
            throw new LogicException(
                'Chain head tidak cocok dengan ledger.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDASI BLOCK BARU
    |--------------------------------------------------------------------------
    */

    private function assertNextBlock(
        array $block,
        object $head
    ): void {

        $expectedNumber =
            (int) $head->block_number + 1;

        if ($block['block_number'] !== $expectedNumber) {
            throw new LogicException(
                "Nomor block tidak sesuai. Block berikutnya harus {$expectedNumber}."
            );
        }

        if (
            $block['previous_hash']
            !== $head->block_hash
        ) {
            throw new LogicException(
                'Previous hash tidak cocok dengan chain head.'
            );
        }

        $this->assertBlockHash($block);
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN BLOCK KE NODE
    |--------------------------------------------------------------------------
    |
    | Menggunakan transaction dan locking.
    | Tidak menyimpan snapshot data pribadi karyawan.
    |
    */

    public function storeBlock(
        string $nodeId,
        array $block
    ): array {

        $this->getIdentity($nodeId);

        $database = $this->connection($nodeId);

        $block = $this->normalizeBlock($block);

        $this->assertBlockHash($block);

        return $database->transaction(
            function () use (
                $database,
                $nodeId,
                $block
            ) {

                $head = $this->lockHead($database);

                $this->assertHeadMatchesLedger(
                    $database,
                    $head
                );

                $existing = $database
                    ->table('blockchain_records')
                    ->where(
                        'block_number',
                        $block['block_number']
                    )
                    ->first();

                /*
                |--------------------------------------------------------------------------
                | PENCEGAHAN DUPLIKASI
                |--------------------------------------------------------------------------
                */

                if ($existing) {

                    $existingBlock = $this->normalizeBlock(
                        (array) $existing
                    );

                    $this->assertBlockHash(
                        $existingBlock
                    );

                    if ($existingBlock === $block) {
                        return [
                            'success' => true,
                            'node_id' => $nodeId,
                            'status' => 'already_exists',
                            'block_number' => $block['block_number'],
                            'block_hash' => $block['block_hash'],
                            'message' => 'Block sudah tersedia.',
                        ];
                    }

                    throw new LogicException(
                        'Konflik block: nomor block sudah digunakan oleh data berbeda.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | VALIDASI BLOCK
                |--------------------------------------------------------------------------
                */

                $this->assertNextBlock(
                    $block,
                    $head
                );

                /*
                |--------------------------------------------------------------------------
                | INSERT BLOCK
                |--------------------------------------------------------------------------
                */

                $database
                    ->table('blockchain_records')
                    ->insert([
                        'block_number' => $block['block_number'],
                        'entity_type' => $block['entity_type'],
                        'entity_id' => $block['entity_id'],
                        'data_hash' => $block['data_hash'],
                        'previous_hash' => $block['previous_hash'],
                        'block_hash' => $block['block_hash'],
                        'received_at' => now('UTC'),
                        'created_at' => now('UTC'),
                        'updated_at' => now('UTC'),
                    ]);

                /*
                |--------------------------------------------------------------------------
                | UPDATE CHAIN HEAD
                |--------------------------------------------------------------------------
                */

                $database
                    ->table('blockchain_chain_heads')
                    ->where('id', 1)
                    ->update([
                        'block_number' => $block['block_number'],
                        'block_hash' => $block['block_hash'],
                        'updated_at' => now('UTC'),
                    ]);

                return [
                    'success' => true,
                    'node_id' => $nodeId,
                    'status' => 'stored',
                    'block_number' => $block['block_number'],
                    'block_hash' => $block['block_hash'],
                    'message' => 'Block berhasil disimpan.',
                ];
            },
            3
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL BLOCK BERDASARKAN NOMOR
    |--------------------------------------------------------------------------
    */

    public function getBlock(
        string $nodeId,
        int $blockNumber
    ): ?array {

        $this->getIdentity($nodeId);

        $block = $this->connection($nodeId)
            ->table('blockchain_records')
            ->where('block_number', $blockNumber)
            ->first();

        if (! $block) {
            return null;
        }

        return $this->normalizeBlock(
            (array) $block
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AMBIL LEDGER
    |--------------------------------------------------------------------------
    */

    public function getLedger(
        string $nodeId,
        int $fromBlock = 1,
        int $limit = 100
    ): array {

        $this->getIdentity($nodeId);

        $fromBlock = max(1, $fromBlock);

        $limit = max(
            1,
            min($limit, 1000)
        );

        return $this->connection($nodeId)
            ->table('blockchain_records')
            ->where(
                'block_number',
                '>=',
                $fromBlock
            )
            ->orderBy('block_number')
            ->limit($limit)
            ->get()
            ->map(
                fn ($block) => $this->normalizeBlock(
                    (array) $block
                )
            )
            ->values()
            ->all();
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFIKASI SELURUH BLOCKCHAIN NODE
    |--------------------------------------------------------------------------
    */

    public function verifyChain(string $nodeId): array
    {
        $this->getIdentity($nodeId);

        $database = $this->connection($nodeId);

        return $database->transaction(
            function () use (
                $database,
                $nodeId
            ) {

                $head = $this->lockHead($database);

                $totalBlocks = $database
                    ->table('blockchain_records')
                    ->count();

                $expectedNumber = 1;

                $previousHash = null;

                foreach (
                    $database
                        ->table('blockchain_records')
                        ->orderBy('block_number')
                        ->cursor()
                    as $record
                ) {

                    try {
                        $block = $this->normalizeBlock(
                            (array) $record
                        );

                        $this->assertBlockHash($block);

                    } catch (Throwable $e) {

                        return $this->chainFailure(
                            $nodeId,
                            $e->getMessage(),
                            (int) $record->block_number,
                            $totalBlocks
                        );
                    }

                    if (
                        $block['block_number']
                        !== $expectedNumber
                    ) {
                        return $this->chainFailure(
                            $nodeId,
                            'Urutan block tidak valid.',
                            $block['block_number'],
                            $totalBlocks
                        );
                    }

                    if (
                        $block['previous_hash']
                        !== $previousHash
                    ) {
                        return $this->chainFailure(
                            $nodeId,
                            'Previous hash tidak cocok.',
                            $block['block_number'],
                            $totalBlocks
                        );
                    }

                    $previousHash =
                        $block['block_hash'];

                    $expectedNumber++;
                }

                $lastNumber = $expectedNumber - 1;

                if (
                    (int) $head->block_number !== $lastNumber
                    || $head->block_hash !== $previousHash
                ) {
                    return $this->chainFailure(
                        $nodeId,
                        'Chain head tidak cocok dengan block terakhir.',
                        $lastNumber,
                        $totalBlocks
                    );
                }

                return [
                    'valid' => true,
                    'node_id' => $nodeId,
                    'total_blocks' => $totalBlocks,
                    'invalid_block' => null,
                    'last_block_number' => $lastNumber,
                    'last_block_hash' => $previousHash,
                    'message' => $totalBlocks === 0
                        ? 'Ledger masih kosong dan head valid.'
                        : 'Seluruh blockchain node valid.',
                ];
            },
            3
        );
    }

    /*
    |--------------------------------------------------------------------------
    | HASIL KEGAGALAN VERIFIKASI
    |--------------------------------------------------------------------------
    */

    private function chainFailure(
        string $nodeId,
        string $message,
        ?int $invalidBlock,
        int $totalBlocks
    ): array {

        return [
            'valid' => false,
            'node_id' => $nodeId,
            'message' => $message,
            'invalid_block' => $invalidBlock,
            'total_blocks' => $totalBlocks,
        ];
    }
}