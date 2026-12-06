<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\BlockchainConsensusService;
use App\Services\BlockchainSignatureService;
use App\Services\BlockchainNodeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;
use LogicException;
use Throwable;

class BlockchainConsensusController extends Controller
{
    public function __construct(
        private BlockchainConsensusService $consensusService,
        private BlockchainSignatureService $signatureService,
        private BlockchainNodeService $nodeService
    ) {}

    /*
    |--------------------------------------------------------------------------
    | AUTHENTICATION AND NODE VALIDATION
    |--------------------------------------------------------------------------
    */

    private function execute(
        Request $request,
        callable $action
    ): JsonResponse {

        $configuredToken = config('blockchain.token');

        if (
            ! is_string($configuredToken)
            || strlen($configuredToken) < 32
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Konfigurasi keamanan belum tersedia.',
            ], 503);
        }

        $requestToken = $request->bearerToken();

        if (
            ! is_string($requestToken)
            || ! hash_equals(
                $configuredToken,
                $requestToken
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthorized.',
            ], 401);
        }

        $nodeId = (string) config(
            'blockchain.node_id',
            'main'
        );

        if (
            ! array_key_exists(
                $nodeId,
                $this->nodeService->getNodes()
            )
        ) {
            return response()->json([
                'success' => false,
                'message' => 'Server ini bukan validator Blockchain.',
            ], 403);
        }

        try {

            $identity = $this->nodeService
                ->getIdentity($nodeId);

            if (
                $identity['network_id']
                !== $this->consensusService->getNetworkId()
            ) {
                throw new LogicException(
                    'Network ID validator tidak sesuai.'
                );
            }

            return $action($nodeId);

        } catch (InvalidArgumentException $e) {

            return response()->json([
                'success' => false,
                'node_id' => $nodeId,
                'message' => $e->getMessage(),
            ], 422);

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
                'message' => 'Consensus service mengalami gangguan.',
            ], 503);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATE REQUEST PROPOSAL
    |--------------------------------------------------------------------------
    */

    private function getProposal(
        Request $request
    ): array {

        $proposal = $request->input('proposal');

        if (! is_array($proposal)) {
            throw new InvalidArgumentException(
                'Proposal wajib tersedia dalam format object.'
            );
        }

        return $this->consensusService
            ->validateProposal($proposal);
    }

    /*
    |--------------------------------------------------------------------------
    | VERIFY AUTHORITATIVE CENTRAL BLOCK
    |--------------------------------------------------------------------------
    |
    | Ledger pusat masih menjadi sumber utama blok
    | yang akan direplikasi melalui konsensus.
    |
    */

    private function assertCentralBlock(
        array $proposal
    ): void {

        $record = DB::connection('mysql')
            ->table('blockchain_records')
            ->where(
                'block_number',
                $proposal['block_number']
            )
            ->first([
                'block_number',
                'entity_type',
                'entity_id',
                'data_hash',
                'previous_hash',
                'block_hash',
            ]);

        if (! $record) {
            throw new LogicException(
                'Block belum tersedia pada ledger pusat.'
            );
        }

        $centralProposal = $this->consensusService
            ->createProposal((array) $record);

        if ($centralProposal !== $proposal) {
            throw new LogicException(
                'Proposal tidak sesuai dengan ledger pusat.'
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | CONSENSUS STATUS
    |--------------------------------------------------------------------------
    */

    public function status(
        Request $request
    ): JsonResponse {

        return $this->execute(
            $request,
            function (string $nodeId): JsonResponse {

                /*
                |--------------------------------------------------------------------------
                | CONSENSUS CONFIGURATION
                |--------------------------------------------------------------------------
                */

                $status = $this->consensusService
                    ->getStatus();

                /*
                |--------------------------------------------------------------------------
                | NODE CHAIN HEAD
                |--------------------------------------------------------------------------
                */

                $head = $this->nodeService
                    ->getHead($nodeId);

                /*
                |--------------------------------------------------------------------------
                | BLOCKCHAIN VERIFICATION
                |--------------------------------------------------------------------------
                */

                $verification = $this->nodeService
                    ->verifyChain($nodeId);

                /*
                |--------------------------------------------------------------------------
                | NODE DATABASE CONNECTION
                |--------------------------------------------------------------------------
                */

                $node = $this->nodeService
                    ->getNode($nodeId);

                $database = DB::connection(
                    $node['connection']
                );

                /*
                |--------------------------------------------------------------------------
                | DIGITAL SIGNATURE VERIFICATION
                |--------------------------------------------------------------------------
                */

                $keypairValid = $this->signatureService
                    ->selfTest()['success'];

                /*
                |--------------------------------------------------------------------------
                | CONSENSUS RESPONSE
                |--------------------------------------------------------------------------
                */

                return response()->json(
                    array_merge($status, [

                        'node_id' =>
                            $nodeId,

                        'keypair_valid' =>
                            $keypairValid,

                        'chain_valid' =>
                            $verification['valid'],

                        'chain_head' =>
                            $head,

                        'total_blocks' =>
                            $verification['total_blocks'],

                        'total_votes' =>
                            $database
                                ->table('blockchain_votes')
                                ->count(),

                        'total_commits' =>
                            $database
                                ->table('blockchain_commits')
                                ->count(),

                        'checked_at' =>
                            now('UTC')->toIso8601String(),

                    ])
                );
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | VALIDATOR VOTE
    |--------------------------------------------------------------------------
    |
    | Validator menerima proposal, memeriksa block,
    | dan memberikan suara menggunakan Ed25519.
    |
    */

    public function vote(
        Request $request
    ): JsonResponse {

        return $this->execute(
            $request,
            function (string $nodeId) use ($request): JsonResponse {

                /*
                |--------------------------------------------------------------------------
                | GET AND VALIDATE PROPOSAL
                |--------------------------------------------------------------------------
                */

                $proposal = $this->getProposal(
                    $request
                );

                /*
                |--------------------------------------------------------------------------
                | VERIFY CENTRAL BLOCK
                |--------------------------------------------------------------------------
                */

                $this->assertCentralBlock(
                    $proposal
                );

                /*
                |--------------------------------------------------------------------------
                | CREATE VALIDATOR VOTE
                |--------------------------------------------------------------------------
                */

                $result = $this->consensusService
                    ->vote($proposal);

                /*
                |--------------------------------------------------------------------------
                | RETURN VOTE RESPONSE
                |--------------------------------------------------------------------------
                */

                return response()->json($result);
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | COMMIT APPROVED BLOCK
    |--------------------------------------------------------------------------
    |
    | Block hanya dapat disimpan melalui endpoint ini
    | setelah memiliki certificate quorum yang valid.
    |
    */

    public function commit(
        Request $request
    ): JsonResponse {

        return $this->execute(
            $request,
            function (string $nodeId) use ($request): JsonResponse {

                /*
                |--------------------------------------------------------------------------
                | GET AND VALIDATE PROPOSAL
                |--------------------------------------------------------------------------
                */

                $proposal = $this->getProposal(
                    $request
                );

                /*
                |--------------------------------------------------------------------------
                | GET VOTE CERTIFICATE
                |--------------------------------------------------------------------------
                */

                $certificate = $request->input(
                    'certificate'
                );

                if (! is_array($certificate)) {
                    throw new InvalidArgumentException(
                        'Vote certificate wajib tersedia.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | VERIFY CENTRAL BLOCK
                |--------------------------------------------------------------------------
                */

                $this->assertCentralBlock(
                    $proposal
                );

                /*
                |--------------------------------------------------------------------------
                | COMMIT APPROVED BLOCK
                |--------------------------------------------------------------------------
                */

                $result = $this->consensusService
                    ->commit(
                        $proposal,
                        $certificate
                    );

                /*
                |--------------------------------------------------------------------------
                | RETURN COMMIT RESPONSE
                |--------------------------------------------------------------------------
                */

                return response()->json($result);
            }
        );
    }

    /*
    |--------------------------------------------------------------------------
    | GET CONSENSUS CERTIFICATE
    |--------------------------------------------------------------------------
    |
    | Mengambil sertifikat persetujuan sebuah block
    | untuk kebutuhan verifikasi dan sinkronisasi.
    |
    */

    public function certificate(
        Request $request,
        string $blockNumber
    ): JsonResponse {

        return $this->execute(
            $request,
            function (string $nodeId) use (
                $blockNumber
            ): JsonResponse {

                /*
                |--------------------------------------------------------------------------
                | VALIDATE BLOCK NUMBER
                |--------------------------------------------------------------------------
                */

                $number = filter_var(
                    $blockNumber,
                    FILTER_VALIDATE_INT,
                    [
                        'options' => [
                            'min_range' => 2,
                        ],
                    ]
                );

                if ($number === false) {
                    throw new InvalidArgumentException(
                        'Nomor block tidak valid.'
                    );
                }

                /*
                |--------------------------------------------------------------------------
                | GET VERIFIED CERTIFICATE
                |--------------------------------------------------------------------------
                */

                $certificate = $this->consensusService
                    ->getCertificate($number);

                /*
                |--------------------------------------------------------------------------
                | CERTIFICATE NOT FOUND
                |--------------------------------------------------------------------------
                */

                if ($certificate === null) {
                    return response()->json([

                        'success' =>
                            false,

                        'node_id' =>
                            $nodeId,

                        'block_number' =>
                            $number,

                        'message' =>
                            'Certificate belum tersedia.',

                    ], 404);
                }

                /*
                |--------------------------------------------------------------------------
                | RETURN CERTIFICATE
                |--------------------------------------------------------------------------
                */

                return response()->json([

                    'success' =>
                        true,

                    'node_id' =>
                        $nodeId,

                    'block_number' =>
                        $number,

                    'certificate' =>
                        $certificate,

                ]);
            }
        );
    }
}
