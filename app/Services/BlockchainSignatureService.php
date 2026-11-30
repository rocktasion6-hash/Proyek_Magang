<?php

namespace App\Services;

use InvalidArgumentException;
use LogicException;
use RuntimeException;

class BlockchainSignatureService
{
    /*
    |--------------------------------------------------------------------------
    | VALIDASI EKSTENSI SODIUM
    |--------------------------------------------------------------------------
    */

    private function assertSodium(): void
    {
        if (
            ! extension_loaded('sodium')
            || ! function_exists('sodium_crypto_sign_detached')
            || ! function_exists('sodium_crypto_sign_verify_detached')
        ) {
            throw new RuntimeException(
                'Ekstensi Sodium belum aktif.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CURRENT NODE ID
    |--------------------------------------------------------------------------
    */

    public function getCurrentNodeId(): string
    {
        $nodeId = (string) config(
            'blockchain.node_id',
            'main'
        );

        $nodes = config(
            'blockchain.nodes',
            []
        );

        if (! isset($nodes[$nodeId])) {
            throw new LogicException(
                'Server ini bukan validator Blockchain.'
            );
        }

        return $nodeId;
    }

    /*
    |--------------------------------------------------------------------------
    | PUBLIC KEY
    |--------------------------------------------------------------------------
    */

    public function getPublicKey(
        string $nodeId
    ): string {

        $this->assertSodium();

        $nodes = config(
            'blockchain.nodes',
            []
        );

        if (! isset($nodes[$nodeId])) {
            throw new InvalidArgumentException(
                'Node tidak terdaftar.'
            );
        }

        $encodedKey =
            $nodes[$nodeId]['public_key'] ?? null;

        if (
            ! is_string($encodedKey)
            || trim($encodedKey) === ''
        ) {
            throw new LogicException(
                "Public key {$nodeId} belum tersedia."
            );
        }

        $publicKey = base64_decode(
            $encodedKey,
            true
        );

        if (
            $publicKey === false
            || strlen($publicKey)
                !== SODIUM_CRYPTO_SIGN_PUBLICKEYBYTES
        ) {
            throw new LogicException(
                "Public key {$nodeId} tidak valid."
            );
        }

        return $publicKey;
    }

    /*
    |--------------------------------------------------------------------------
    | PRIVATE KEY
    |--------------------------------------------------------------------------
    |
    | Hanya membaca private key milik proses node aktif.
    | Private key tidak pernah dikirim melalui HTTP API.
    |
    */

    private function getPrivateKey(): string
    {
        $this->assertSodium();

        $nodeId = $this->getCurrentNodeId();

        $path = config(
            'blockchain.signature.private_key_path'
        );

        if (
            ! is_string($path)
            || trim($path) === ''
        ) {
            throw new LogicException(
                'Lokasi private key belum dikonfigurasi.'
            );
        }

        if (
            ! is_file($path)
            || ! is_readable($path)
        ) {
            throw new RuntimeException(
                'File private key tidak dapat dibaca.'
            );
        }

        $content = file_get_contents($path);

        if ($content === false) {
            throw new RuntimeException(
                'Gagal membaca private key.'
            );
        }

        $privateKey = base64_decode(
            trim($content),
            true
        );

        sodium_memzero($content);

        if (
            $privateKey === false
            || strlen($privateKey)
                !== SODIUM_CRYPTO_SIGN_SECRETKEYBYTES
        ) {
            throw new LogicException(
                'Format private key tidak valid.'
            );
        }

        /*
        |--------------------------------------------------------------------------
        | VALIDASI KESESUAIAN KEYPAIR
        |--------------------------------------------------------------------------
        */

        $derivedPublicKey =
            sodium_crypto_sign_publickey_from_secretkey(
                $privateKey
            );

        $registeredPublicKey =
            $this->getPublicKey($nodeId);

        if (! hash_equals(
            $registeredPublicKey,
            $derivedPublicKey
        )) {

            sodium_memzero($privateKey);

            throw new LogicException(
                'Private key tidak sesuai dengan identitas node.'
            );
        }

        return $privateKey;
    }

    /*
    |--------------------------------------------------------------------------
    | SIGN MESSAGE
    |--------------------------------------------------------------------------
    */

    public function signMessage(
        string $message
    ): string {

        if ($message === '') {
            throw new InvalidArgumentException(
                'Pesan tidak boleh kosong.'
            );
        }

        $privateKey = $this->getPrivateKey();

        try {

            $signature =
                sodium_crypto_sign_detached(
                    $message,
                    $privateKey
                );

            return base64_encode($signature);

        } finally {

            sodium_memzero($privateKey);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY SIGNATURE
    |--------------------------------------------------------------------------
    */

    public function verifySignature(
        string $nodeId,
        string $message,
        string $signature
    ): bool {

        $this->assertSodium();

        if ($message === '') {
            return false;
        }

        $publicKey = $this->getPublicKey(
            $nodeId
        );

        $decodedSignature = base64_decode(
            $signature,
            true
        );

        if (
            $decodedSignature === false
            || strlen($decodedSignature)
                !== SODIUM_CRYPTO_SIGN_BYTES
        ) {
            return false;
        }

        return sodium_crypto_sign_verify_detached(
            $decodedSignature,
            $message,
            $publicKey
        );
    }

    /*
    |--------------------------------------------------------------------------
    | CREATE CONSENSUS VOTE MESSAGE
    |--------------------------------------------------------------------------
    |
    | Format tetap agar setiap validator menghasilkan
    | pesan voting yang konsisten.
    |
    */

    public function createVoteMessage(
        string $networkId,
        int $blockNumber,
        string $proposalHash,
        string $voterNodeId,
        string $decision
    ): string {

        if (
            $networkId !== config(
                'blockchain.network_id'
            )
        ) {
            throw new InvalidArgumentException(
                'Network ID tidak sesuai.'
            );
        }

        if ($blockNumber < 1) {
            throw new InvalidArgumentException(
                'Nomor block tidak valid.'
            );
        }

        if (
            preg_match(
                '/^[a-f0-9]{64}$/D',
                $proposalHash
            ) !== 1
        ) {
            throw new InvalidArgumentException(
                'Proposal hash tidak valid.'
            );
        }

        if (! in_array(
            $decision,
            ['approve', 'reject'],
            true
        )) {
            throw new InvalidArgumentException(
                'Keputusan voting tidak valid.'
            );
        }

        $this->getPublicKey($voterNodeId);

        return json_encode([

            'protocol' =>
                'hrd-blockchain-consensus-v1',

            'message_type' =>
                'consensus_vote',

            'network_id' =>
                $networkId,

            'block_number' =>
                $blockNumber,

            'proposal_hash' =>
                $proposalHash,

            'voter_node_id' =>
                $voterNodeId,

            'decision' =>
                $decision,

        ], JSON_UNESCAPED_SLASHES
            | JSON_UNESCAPED_UNICODE
            | JSON_THROW_ON_ERROR);
    }

    /*
    |--------------------------------------------------------------------------
    | SIGN CONSENSUS VOTE
    |--------------------------------------------------------------------------
    */

    public function signVote(
        int $blockNumber,
        string $proposalHash,
        string $decision
    ): array {

        $nodeId = $this->getCurrentNodeId();

        $networkId = (string) config(
            'blockchain.network_id'
        );

        $message = $this->createVoteMessage(
            $networkId,
            $blockNumber,
            $proposalHash,
            $nodeId,
            $decision
        );

        $signature = $this->signMessage(
            $message
        );

        return [

            'network_id' =>
                $networkId,

            'block_number' =>
                $blockNumber,

            'proposal_hash' =>
                $proposalHash,

            'voter_node_id' =>
                $nodeId,

            'decision' =>
                $decision,

            'signature' =>
                $signature,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY CONSENSUS VOTE
    |--------------------------------------------------------------------------
    */

    public function verifyVote(
        array $vote
    ): bool {

        $requiredFields = [

            'network_id',

            'block_number',

            'proposal_hash',

            'voter_node_id',

            'decision',

            'signature',
        ];

        foreach ($requiredFields as $field) {

            if (! array_key_exists(
                $field,
                $vote
            )) {
                return false;
            }
        }

        if (
            ! is_int($vote['block_number'])

            || ! is_string(
                $vote['network_id']
            )

            || ! is_string(
                $vote['proposal_hash']
            )

            || ! is_string(
                $vote['voter_node_id']
            )

            || ! is_string(
                $vote['decision']
            )

            || ! is_string(
                $vote['signature']
            )
        ) {
            return false;
        }

        try {

            $message = $this->createVoteMessage(

                $vote['network_id'],

                $vote['block_number'],

                $vote['proposal_hash'],

                $vote['voter_node_id'],

                $vote['decision']
            );

            return $this->verifySignature(

                $vote['voter_node_id'],

                $message,

                $vote['signature']
            );

        } catch (
            InvalidArgumentException
            | LogicException $e
        ) {
            return false;
        }
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY PUBLIC KEY REGISTRY
    |--------------------------------------------------------------------------
    */

    public function verifyRegistry(): array
    {
        $nodes = config(
            'blockchain.nodes',
            []
        );

        $results = [];

        $fingerprints = [];

        foreach ($nodes as $nodeId => $node) {

            $publicKey = $this->getPublicKey(
                $nodeId
            );

            $fingerprint = hash(
                'sha256',
                $publicKey
            );

            $fingerprints[] = $fingerprint;

            $results[$nodeId] = [

                'node_id' =>
                    $nodeId,

                'algorithm' =>
                    'Ed25519',

                'public_key_bytes' =>
                    strlen($publicKey),

                'fingerprint' =>
                    $fingerprint,

                'valid' =>
                    true,
            ];
        }

        $uniqueKeys =
            count(array_unique($fingerprints));

        return [

            'success' =>
                count($nodes) === 3
                && $uniqueKeys === 3,

            'total_nodes' =>
                count($nodes),

            'unique_public_keys' =>
                $uniqueKeys,

            'nodes' =>
                $results,
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | NODE SIGNATURE SELF TEST
    |--------------------------------------------------------------------------
    */

    public function selfTest(): array
    {
        $nodeId = $this->getCurrentNodeId();

        $message =
            'HRD-Blockchain-Self-Test-'
            .$nodeId
            .'-'
            .bin2hex(random_bytes(16));

        $signature = $this->signMessage(
            $message
        );

        $validSignature =
            $this->verifySignature(
                $nodeId,
                $message,
                $signature
            );

        $tamperedSignature =
            $this->verifySignature(
                $nodeId,
                $message.'-modified',
                $signature
            );

        $otherNodeResults = [];

        foreach (
            config('blockchain.nodes', [])
            as $otherNodeId => $node
        ) {

            if ($otherNodeId === $nodeId) {
                continue;
            }

            $otherNodeResults[$otherNodeId] =
                $this->verifySignature(

                    $otherNodeId,

                    $message,

                    $signature
                );
        }

        $wrongKeyRejected =

            count($otherNodeResults) === 2

            && ! in_array(
                true,
                $otherNodeResults,
                true
            );

        return [

            'success' =>
                $validSignature
                && ! $tamperedSignature
                && $wrongKeyRejected,

            'node_id' =>
                $nodeId,

            'algorithm' =>
                'Ed25519',

            'keypair_valid' =>
                true,

            'signature_valid' =>
                $validSignature,

            'tampered_message_valid' =>
                $tamperedSignature,

            'wrong_public_key_rejected' =>
                $wrongKeyRejected,

            'other_node_verification' =>
                $otherNodeResults,
        ];
    }
}