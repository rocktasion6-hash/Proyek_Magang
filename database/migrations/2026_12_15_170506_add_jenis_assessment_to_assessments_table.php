<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('assessments', function (Blueprint $table) {

            /*
            |--------------------------------------------------------------------------
            | JENIS ASSESSMENT
            |--------------------------------------------------------------------------
            |
            | pemindahan_jabatan
            | peningkatan_skill
            | kenaikan_jabatan
            |
            */

            $table->string('jenis_assessment', 32)
                ->nullable()
                ->after('jabatan_id');

            /*
            |--------------------------------------------------------------------------
            | INDEX PENCARIAN ASSESSMENT
            |--------------------------------------------------------------------------
            |
            | Mempercepat pencarian assessment berdasarkan:
            |
            | 1. Departemen
            | 2. Jabatan tujuan
            | 3. Jenis assessment
            | 4. Status assessment
            |
            */

            $table->index(
                [
                    'departemen_id',
                    'jabatan_id',
                    'jenis_assessment',
                    'status',
                ],
                'assessments_target_jenis_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::table('assessments', function (Blueprint $table) {

            $table->dropIndex(
                'assessments_target_jenis_idx'
            );

            $table->dropColumn(
                'jenis_assessment'
            );
        });
    }
};