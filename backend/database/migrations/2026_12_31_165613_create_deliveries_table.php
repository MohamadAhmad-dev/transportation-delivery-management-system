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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();

            // Customer and driver relationships
            $table->foreignId('customer_id')
                ->constrained('users')
                ->cascadeOnDelete();

            $table->foreignId('driver_id')
                ->nullable()
                ->constrained('drivers')
                ->nullOnDelete();

            // Service information
            $table->enum('service_type', ['passenger', 'object']);

            // Locations
            $table->string('pickup_address');
            $table->foreignId('destination_id')
                ->nullable()
                ->constrained('destinations')
                ->nullOnDelete();

            $table->string('destination_address');

            // Booking schedule
            $table->dateTime('scheduled_at');

            // Passenger transportation information
            $table->unsignedInteger('passenger_count')->nullable();
            $table->decimal('price_per_passenger', 10, 2)->nullable();

            // Object delivery information
            $table->string('sender_name')->nullable();
            $table->string('sender_phone', 20)->nullable();
            $table->string('receiver_name')->nullable();
            $table->string('receiver_phone', 20)->nullable();
            $table->text('object_description')->nullable();

            // Pricing
            $table->decimal('total_price', 10, 2);

            // Booking status
            $table->enum('status', [
                'pending',
                'assigned',
                'picked_up',
                'in_transit',
                'completed',
                'cancelled',
            ])->default('pending');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
