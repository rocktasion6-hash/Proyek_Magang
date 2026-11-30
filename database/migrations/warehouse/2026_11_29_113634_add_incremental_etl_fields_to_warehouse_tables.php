
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'warehouse';

    public function up(): void
    {
        Schema::connection('warehouse')
            ->table('fact_assessment', function (Blueprint $table) {
                $table->unique('hasil_assessment_asal_id');
            });

        Schema::connection('warehouse')
            ->table('fact_pengembangan', function (Blueprint $table) {
                $table->unique('pengajuan_asal_id');
            });

        Schema::connection('warehouse')
            ->table('fact_riwayat_jabatan', function (Blueprint $table) {
                $table->unsignedBigInteger('riwayat_jabatan_asal_id')
                    ->nullable()
                    ->unique();
            });

        Schema::connection('warehouse')
            ->table('fact_riwayat_skill', function (Blueprint $table) {
                $table->unsignedBigInteger('riwayat_skill_asal_id')
                    ->nullable()
                    ->unique();
            });
    }

    public function down(): void
    {
        Schema::connection('warehouse')
            ->table('fact_assessment', function (Blueprint $table) {
                $table->dropUnique(['hasil_assessment_asal_id']);
            });

        Schema::connection('warehouse')
            ->table('fact_pengembangan', function (Blueprint $table) {
                $table->dropUnique(['pengajuan_asal_id']);
            });

        Schema::connection('warehouse')
            ->table('fact_riwayat_jabatan', function (Blueprint $table) {
                $table->dropUnique(['riwayat_jabatan_asal_id']);
                $table->dropColumn('riwayat_jabatan_asal_id');
            });

        Schema::connection('warehouse')
            ->table('fact_riwayat_skill', function (Blueprint $table) {
                $table->dropUnique(['riwayat_skill_asal_id']);
                $table->dropColumn('riwayat_skill_asal_id');
            });
    }
};
