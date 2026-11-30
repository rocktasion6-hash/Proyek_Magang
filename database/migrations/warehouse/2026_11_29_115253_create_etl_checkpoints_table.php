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
            ->create('etl_checkpoints', function (Blueprint $table) {

                $table->id();

                $table->string('process_name')->unique();

                $table->dateTime('last_success_at', 6)->nullable();

                $table->dateTime('last_started_at', 6)->nullable();

                $table->dateTime('last_finished_at', 6)->nullable();

                $table->string('status', 20)
                    ->default('pending');

                $table->unsignedBigInteger('records_inserted')
                    ->default(0);

                $table->unsignedBigInteger('records_updated')
                    ->default(0);

                $table->unsignedBigInteger('records_unchanged')
                    ->default(0);

                $table->decimal('duration_seconds', 12, 4)
                    ->default(0);

                $table->text('error_message')->nullable();

                $table->timestamps();
            });
    }

    public function down(): void
    {
        Schema::connection('warehouse')
            ->dropIfExists('etl_checkpoints');
    }
};