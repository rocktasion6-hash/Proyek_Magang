<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /*
    |--------------------------------------------------------------------------
    | DAFTAR BLOCKCHAIN NODE
    |--------------------------------------------------------------------------
    */

    private array $nodes = [

        'blockchain_node_1' => [
            'node_id' => 'node-1',
            'node_name' => 'Blockchain Node 1',
        ],

        'blockchain_node_2' => [
            'node_id' => 'node-2',
            'node_name' => 'Blockchain Node 2',
        ],

        'blockchain_node_3' => [
            'node_id' => 'node-3',
            'node_name' => 'Blockchain Node 3',
        ],

    ];

    /*
    |--------------------------------------------------------------------------
    | RUN MIGRATION
    |--------------------------------------------------------------------------
    */

    public function up(): void
    {
        $connection = $this->getConnection()
            ?? DB::getDefaultConnection();

        if (! isset($this->nodes[$connection])) {
            throw new \LogicException(
                'Migration hanya boleh dijalankan pada database Blockchain Node.'
            );
        }

        $schema = Schema::connection($connection);

        $database = DB::connection($connection);

        $identity = $this->nodes[$connection];

        /*
        |--------------------------------------------------------------------------
        | NODE IDENTITY
        |--------------------------------------------------------------------------
        */

        if (! $schema->hasTable('node_identity')) {

            $schema->create(
                'node_identity',
                function (Blueprint $table) {

                    $table->unsignedTinyInteger('id')
                        ->primary();

                    $table->string('node_id', 50)
                        ->unique();

                    $table->string('node_name', 100);

                    $table->string('network_id', 100)
                        ->default('hrd-private-blockchain');

                    $table->timestamps();
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | BLOCKCHAIN RECORDS
        |--------------------------------------------------------------------------
        |
        | Ledger node hanya menyimpan metadata dan hash.
        | Snapshot lengkap tetap berada pada ledger utama.
        |
        */

        if (! $schema->hasTable('blockchain_records')) {

            $schema->create(
                'blockchain_records',
                function (Blueprint $table) {

                    $table->id();

                    $table->unsignedBigInteger('block_number')
                        ->unique();

                    $table->string('entity_type');

                    $table->unsignedBigInteger('entity_id');

                    $table->string('data_hash', 64);

                    $table->string('previous_hash', 64)
                        ->nullable();

                    $table->string('block_hash', 64)
                        ->unique();

                    $table->timestamp('received_at')
                        ->nullable();

                    $table->timestamps();

                    $table->index([
                        'entity_type',
                        'entity_id',
                    ]);
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | BLOCKCHAIN CHAIN HEAD
        |--------------------------------------------------------------------------
        */

        if (! $schema->hasTable('blockchain_chain_heads')) {

            $schema->create(
                'blockchain_chain_heads',
                function (Blueprint $table) {

                    $table->unsignedTinyInteger('id')
                        ->primary();

                    $table->unsignedBigInteger('block_number')
                        ->default(0);

                    $table->string('block_hash', 64)
                        ->nullable();

                    $table->timestamps();
                }
            );
        }

        /*
        |--------------------------------------------------------------------------
        | INITIALIZATION NODE
        |--------------------------------------------------------------------------
        */

        $database->transaction(function () use (
            $database,
            $identity
        ) {

            $existingIdentity = $database
                ->table('node_identity')
                ->where('id', 1)
                ->lockForUpdate()
                ->first();

            if (! $existingIdentity) {

                $database->table('node_identity')->insert([

                    'id' => 1,

                    'node_id' => $identity['node_id'],

                    'node_name' => $identity['node_name'],

                    'network_id' => 'hrd-private-blockchain',

                    'created_at' => now(),

                    'updated_at' => now(),
                ]);

            } elseif (
                $existingIdentity->node_id
                !== $identity['node_id']
                || $existingIdentity->network_id
                !== 'hrd-private-blockchain'
            ) {

                throw new \LogicException(
                    'Identitas database Blockchain Node tidak sesuai.'
                );
            }

            /*
            |--------------------------------------------------------------------------
            | INITIALIZATION CHAIN HEAD
            |--------------------------------------------------------------------------
            */

            $head = $database
                ->table('blockchain_chain_heads')
                ->where('id', 1)
                ->lockForUpdate()
                ->first();

            if (! $head) {

                $hasBlocks = $database
                    ->table('blockchain_records')
                    ->exists();

                if ($hasBlocks) {

                    throw new \LogicException(
                        'Ledger sudah berisi blok tetapi chain head tidak ditemukan.'
                    );
                }

                $database
                    ->table('blockchain_chain_heads')
                    ->insert([

                        'id' => 1,

                        'block_number' => 0,

                        'block_hash' => null,

                        'created_at' => now(),

                        'updated_at' => now(),
                    ]);
            }
        });
    }

    /*
    |--------------------------------------------------------------------------
    | REVERSE MIGRATION
    |--------------------------------------------------------------------------
    */

    public function down(): void
    {
        $connection = $this->getConnection()
            ?? DB::getDefaultConnection();

        if (! isset($this->nodes[$connection])) {

            throw new  (
                'Rollback hanya diizinkan pada database Blockchain Node.'
            );
        }

        $schema = Schema::connection($connection);

        $database = DB::connection($connection);

        if (
            $schema->hasTable('blockchain_records')
            && $database->table('blockchain_records')->exists()
        ) {

            throw new \LogicException(
                'Rollback ditolak karena ledger Blockchain sudah berisi data.'
            );
        }

        $schema->dropIfExists('blockchain_chain_heads');

        $schema->dropIfExists('blockchain_records');

        $schema->dropIfExists('node_identity');
    }
};