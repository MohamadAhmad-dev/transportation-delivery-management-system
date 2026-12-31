<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('vehicles', function (Blueprint $table) {
            $table->id();

            $table->foreignId('driver_id')
                ->nullable()
                ->unique() // prevents the same driver from being assigned to multiple vehicles simultaneously.
                ->constrained()
                ->nullOnDelete();

            $table->string('vehicle_number')->unique();
            $table->string('type');
            $table->string('model')->nullable();
            $table->decimal('capacity', 8, 2)->nullable();

            $table->enum('status', [
                'available',
                'assigned',
                'maintenance',
            ])->default('available');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
