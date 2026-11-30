<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'warehouse';

    private array $dimensions = [
        'dim_departemen' => 'departemen_asal_id',
        'dim_jabatan' => 'jabatan_asal_id',
        'dim_skill' => 'skill_asal_id',
        'dim_karyawan' => 'karyawan_asal_id',
    ];

    public function up(): void
    {
        $schema = Schema::connection('warehouse');
        $dw = DB::connection('warehouse');

        foreach ($this->dimensions as $tableName => $sourceKey) {

            /*
            |--------------------------------------------------------------------------
            | Tambahkan kolom SCD Type 2
            |--------------------------------------------------------------------------
            */

            $schema->table(
                $tableName,
                function (Blueprint $table) use ($sourceKey) {

                    $table->dateTime('valid_from', 6)
                        ->nullable();

                    $table->dateTime('valid_to', 6)
                        ->nullable();

                    $table->boolean('is_current')
                        ->default(true)
                        ->index();

                    $table->unsignedInteger('version')
                        ->default(1);

                    /*
                     * NULL untuk versi historis.
                     * ID sumber untuk versi terkini.
                     */

                    $table->unsignedBigInteger('current_source_id')
                        ->nullable()
                        ->storedAs(
                            "CASE WHEN is_current = 1
                            THEN {$sourceKey}
                            ELSE NULL END"
                        );

                    $table->unique(
                        'current_source_id',
                        $table->getTable().'_current_source_unique'
                    );

                    $table->unique(
                        [$sourceKey, 'version'],
                        $table->getTable().'_source_version_unique'
                    );
                }
            );

            /*
            |--------------------------------------------------------------------------
            | Inisialisasi data yang sudah tersedia
            |--------------------------------------------------------------------------
            */

            $dw->table($tableName)->update([
                'valid_from' => now()->format(
                    'Y-m-d H:i:s.u'
                ),
                'valid_to' => null,
                'is_current' => true,
                'version' => 1,
            ]);

            /*
            |--------------------------------------------------------------------------
            | Hapus unique index ID sumber yang lama
            |--------------------------------------------------------------------------
            */

            $schema->table(
                $tableName,
                function (Blueprint $table) use (
                    $tableName,
                    $sourceKey
                ) {

                    $table->dropUnique(
                        $tableName.'_'.$sourceKey.'_unique'
                    );
                }
            );
        }
    }

    public function down(): void
    {
        $schema = Schema::connection('warehouse');
        $dw = DB::connection('warehouse');

        /*
        |--------------------------------------------------------------------------
        | Cegah rollback jika sudah memiliki versi historis
        |--------------------------------------------------------------------------
        */

        foreach ($this->dimensions as $tableName => $sourceKey) {

            $hasHistory = $dw->table($tableName)
                ->select($sourceKey)
                ->groupBy($sourceKey)
                ->havingRaw('COUNT(*) > 1')
                ->exists();

            if ($hasHistory) {
                throw new \RuntimeException(
                    "Rollback dibatalkan. {$tableName} "
                    ."sudah memiliki data historis."
                );
            }
        }

        foreach ($this->dimensions as $tableName => $sourceKey) {

            $schema->table(
                $tableName,
                function (Blueprint $table) use (
                    $tableName,
                    $sourceKey
                ) {

                    $table->unique($sourceKey);

                    $table->dropUnique(
                        $tableName.'_current_source_unique'
                    );

                    $table->dropUnique(
                        $tableName.'_source_version_unique'
                    );

                    $table->dropIndex(['is_current']);

                    $table->dropColumn(
                        'current_source_id'
                    );
                }
            );

            $schema->table(
                $tableName,
                function (Blueprint $table) {

                    $table->dropColumn([
                        'valid_from',
                        'valid_to',
                        'is_current',
                        'version',
                    ]);
                }
            );
        }
    }
};