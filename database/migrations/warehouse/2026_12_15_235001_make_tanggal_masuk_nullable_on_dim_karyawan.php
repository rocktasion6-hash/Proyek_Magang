<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('dim_karyawan', function (Blueprint $table) {
            $table->date('tanggal_masuk')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('dim_karyawan')->whereNull('tanggal_masuk')->exists()) {
            throw new \RuntimeException('Rollback ditolak: terdapat data tanpa tanggal masuk.');
        }
        Schema::table('dim_karyawan', function (Blueprint $table) {
            $table->date('tanggal_masuk')->nullable(false)->change();
        });
    }
};
