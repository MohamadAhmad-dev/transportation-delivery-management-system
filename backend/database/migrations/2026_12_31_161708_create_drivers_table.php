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
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
            ->unique()
            ->constrained() // Create the foreign key
            ->cascadeOnDelete(); // deletes the driver profile if its associated user is deleted.

            $table->string('phone', 20)->nullable();
            $table->string('license_number')->unique();
            $table->date('license_expiry_date')->nullable();
        
            $table->enum('status', ['active', 'inactive'])
            ->default('active'); // fixed, predefined list of allowed values.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
