<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    protected $connection = 'mysql';

    public function up(): void
    {
        Schema::connection('mysql')->create('distributed_workers', function (Blueprint $table) {

            $table->id();

            $table->string('worker_id', 150)->unique();

            $table->string('hostname', 150);

            $table->unsignedBigInteger('process_id');

            $table->string('queue_connection', 100)->nullable();

            $table->string('queue_name', 100)->nullable();

            $table->enum('status', [
                'idle',
                'processing',
            ])->default('idle');

            $table->string('current_job', 255)->nullable();

            $table->timestamp('started_at')->nullable();

            $table->timestamp('last_heartbeat_at')->nullable();

            $table->timestamps();

            $table->index([
                'status',
                'last_heartbeat_at',
            ]);
        });
    }

    public function down(): void
    {
        Schema::connection('mysql')
            ->dropIfExists('distributed_workers');
    }
};