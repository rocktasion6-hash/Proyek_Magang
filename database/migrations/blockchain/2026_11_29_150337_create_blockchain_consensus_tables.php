<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | BLOCKCHAIN NODE CONNECTIONS
    |--------------------------------------------------------------------------
    */

    private array $allowedConnections = [
        'blockchain_node_1',
        'blockchain_node_2',
        'blockchain_node_3',
    ];

    /*
    |--------------------------------------------------------------------------
    | VALIDASI DATABASE CONNECTION
    |--------------------------------------------------------------------------
    */

    private function resolveConnection(): string
    {
        $connection = $this->getConnection()
            ?? DB::getDefaultConnection();

        if (! in_array(
            $connection,
            $this->allowedConnections,
            true
        )) {
            throw new \LogicException(
                'Migration consensus hanya boleh dijalankan pada database Blockchain Node.'
            );
        }

        return $connection;
    }

    /*
    |--------------------------------------------------------------------------
    | RUN MIGRATION
    |--------------------------------------------------------------------------
    */

    public function up(): void
    {
        $connection = $this->resolveConnection();

        $schema = Schema::connection($connection);

        /*
        |--------------------------------------------------------------------------
        | VALIDASI TABEL BLOCKCHAIN
        |--------------------------------------------------------------------------
        */

        $requiredTables = [
            'node_identity',
            'blockchain_records',
            'blockchain_chain_heads',
        ];

        foreach ($requiredTables as $table) {

            if (! $schema->hasTable($table)) {

                throw new \LogicException(
                    "Tabel {$table} belum tersedia pada {$connection}."
                );
            }
        }

        /*
        |--------------------------------------------------------------------------
        | BLOCKCHAIN VOTES
        |--------------------------------------------------------------------------
        |
        | Menyimpan persetujuan proposal dari setiap node.
        | Satu node hanya dapat memilih satu proposal pada
        | nomor block yang sama.
        |
        */

        if (! $schema->hasTable('blockchain_votes')) {

            $schema->create(
                'blockchain_votes',
                function (Blueprint $table) {

                    $table->id();

                    $table->string(
                        'network_id',
                        100
                    );

                    $table->unsignedBigInteger(
                        'block_number'
                    );

                    $table->string(
                        'proposal_hash',
                        64
                    );

                    $table->string(
                        'voter_node_id',
                        50
                    );

                    $table->enum(
                        'decision',
                        ['approve', 'reject']
                    );

                    $table->text(
                        'signature'
                    );

                    $table->timestamp(
                        'voted_at'
                    );

                    $table->timestamps();

                    /*
                    |--------------------------------------------------------------------------
                    | PENCEGAHAN DOUBLE VOTING
                    |--------------------------------------------------------------------------
                    */

                    $table->unique(
                        [
                            'network_id',
                            'block_number',
                            'voter_node_id',
                        ],
                        'unique_node_vote_per_block'
                    );

                    $table->index(
                        'proposal_hash',
                        'idx_votes_proposal_hash'
                    );

                    $table->index(
                        'decision',
                        'idx_votes_decision'
                    );

                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | BLOCKCHAIN COMMITS
        |--------------------------------------------------------------------------
        |
        | Menyimpan bukti bahwa block telah memperoleh
        | persetujuan mayoritas dari node validator.
        |
        */

        if (! $schema->hasTable('blockchain_commits')) {

            $schema->create(
                'blockchain_commits',
                function (Blueprint $table) {

                    $table->id();

                    $table->string(
                        'network_id',
                        100
                    );

                    $table->unsignedBigInteger(
                        'block_number'
                    );

                    $table->string(
                        'block_hash',
                        64
                    );

                    $table->string(
                        'proposal_hash',
                        64
                    );

                    $table->unsignedTinyInteger(
                        'total_votes'
                    );

                    $table->unsignedTinyInteger(
                        'required_votes'
                    );

                    $table->json(
                        'vote_certificate'
                    );

                    $table->timestamp(
                        'committed_at'
                    );

                    $table->timestamps();

                    /*
                    |--------------------------------------------------------------------------
                    | UNIQUE COMMIT
                    |--------------------------------------------------------------------------
                    */

                    $table->unique(
                        [
                            'network_id',
                            'block_number',
                        ],
                        'unique_commit_per_block'
                    );

                    $table->unique(
                        [
                            'network_id',
                            'block_hash',
                        ],
                        'unique_commit_hash'
                    );

                    $table->index(
                        'proposal_hash',
                        'idx_commits_proposal_hash'
                    );

                    /*
                    |--------------------------------------------------------------------------
                    | RELASI DENGAN LEDGER
                    |--------------------------------------------------------------------------
                    */

                    $table->foreign(
                        'block_number',
                        'fk_commit_block_number'
                    )
                        ->references('block_number')
                        ->on('blockchain_records')
                        ->restrictOnDelete()
                        ->restrictOnUpdate();

                }
            );
        }
    }

    /*
    |--------------------------------------------------------------------------
    | ROLLBACK MIGRATION
    |--------------------------------------------------------------------------
    */

    public function down(): void
    {
        $connection = $this->resolveConnection();

        $schema = Schema::connection($connection);

        $database = DB::connection($connection);

        /*
        |--------------------------------------------------------------------------
        | PROTEKSI DATA CONSENSUS
        |--------------------------------------------------------------------------
        */

        foreach ([
            'blockchain_votes',
            'blockchain_commits',
        ] as $table) {

            if (
                $schema->hasTable($table)
                && $database->table($table)->exists()
            ) {

                throw new \LogicException(
                    "Rollback ditolak karena tabel {$table} sudah memiliki riwayat consensus."
                );
            }
        }

        $schema->dropIfExists(
            'blockchain_commits'
        );

        $schema->dropIfExists(
            'blockchain_votes'
        );
    }
};