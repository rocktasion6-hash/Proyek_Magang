<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rencana_assessments', function (Blueprint $table) {

            $table->id();

            // Karyawan yang akan mengikuti assessment
            $table->foreignId('karyawan_id')
                ->constrained('karyawans')
                ->cascadeOnDelete();

            // Jenis assessment yang dibutuhkan
            $table->enum('jenis_assessment', [
                'pemindahan_jabatan',
                'peningkatan_skill',
            ]);

            // Jabatan asal karyawan
            $table->foreignId('jabatan_asal_id')
                ->constrained('jabatans')
                ->restrictOnDelete();

            // Jabatan tujuan karyawan
            $table->foreignId('jabatan_tujuan_id')
                ->constrained('jabatans')
                ->restrictOnDelete();

            // Peserta assessment setelah mendapatkan ujian
            $table->foreignId('assessment_peserta_id')
                ->nullable()
                ->unique()
                ->constrained('assessment_peserta')
                ->nullOnDelete();

            // Waktu pembatalan rencana, jika dibatalkan
            $table->timestamp('dibatalkan_at')
                ->nullable();

            // Catatan tambahan
            $table->text('catatan')
                ->nullable();

            $table->timestamps();

            // Mempercepat pencarian peserta otomatis
            $table->index([
                'jenis_assessment',
                'jabatan_tujuan_id',
                'assessment_peserta_id',
            ], 'idx_rencana_assessment_tujuan');

            $table->index([
                'karyawan_id',
                'jenis_assessment',
            ], 'idx_rencana_assessment_karyawan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rencana_assessments');
    }
};