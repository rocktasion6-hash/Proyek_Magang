<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create(
            'distributed_job_logs',
            function (Blueprint $table) {

                $table->id();

                $table->uuid('job_uuid')->unique();

                $table->string('job_name', 150);

                $table->string('queue_name', 100);

                $table->string('worker_id', 150)
                    ->nullable();

                $table->string('hostname', 150)
                    ->nullable();

                $table->unsignedBigInteger('process_id')
                    ->nullable();

                $table->enum('status', [
                    'pending',
                    'processing',
                    'completed',
                    'retrying',
                    'failed',
                ])->default('pending');

                $table->unsignedInteger('attempts')
                    ->default(0);

                $table->json('payload')
                    ->nullable();

                $table->json('result')
                    ->nullable();

                $table->text('error_message')
                    ->nullable();

                $table->timestamp('queued_at')
                    ->nullable();

                $table->timestamp('started_at')
                    ->nullable();

                $table->timestamp('finished_at')
                    ->nullable();

                $table->decimal(
                    'duration_seconds',
                    12,
                    4
                )->nullable();

                $table->timestamps();

                $table->index([
                    'queue_name',
                    'status',
                ]);

                $table->index([
                    'worker_id',
                    'status',
                ]);

                $table->index('created_at');
            }
        );
    }

    public function down(): void
    {
        Schema::dropIfExists(
            'distributed_job_logs'
        );
    }
};