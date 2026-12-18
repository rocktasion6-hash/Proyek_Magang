<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table(
            'rencana_assessments',
            function (Blueprint $table) {

                $table->string(
                    'jenis_assessment',
                    32
                )->change();
            }
        );
    }

    public function down(): void
    {
        throw new RuntimeException(
            'Rollback tidak otomatis karena enum lama '
            . 'tidak mendukung kenaikan jabatan. '
            . 'Pulihkan backup bila diperlukan.'
        );
    }
};