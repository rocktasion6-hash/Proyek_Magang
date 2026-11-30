<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'warehouse';

    private array $tables = [
        'dim_departemen',
        'dim_jabatan',
        'dim_skill',
        'dim_karyawan',
        'bridge_jabatan_skill',
        'fact_assessment',
        'fact_pengembangan',
        'fact_riwayat_jabatan',
        'fact_riwayat_skill',
    ];

    public function up(): void
    {
        foreach ($this->tables as $tableName) {

            Schema::connection('warehouse')
                ->table($tableName, function (Blueprint $table) {

                    $table->boolean('is_deleted')
                        ->default(false)
                        ->index();

                    $table->dateTime('source_deleted_at', 6)
                        ->nullable();
                });
        }
    }

    public function down(): void
    {
        foreach ($this->tables as $tableName) {

            Schema::connection('warehouse')
                ->table($tableName, function (Blueprint $table) {

                    $table->dropIndex(['is_deleted']);

                    $table->dropColumn([
                        'is_deleted',
                        'source_deleted_at',
                    ]);
                });
        }
    }
};