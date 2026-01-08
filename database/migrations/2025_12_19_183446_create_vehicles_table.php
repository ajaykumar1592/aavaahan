<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('vehicles')) {
            Schema::create('vehicles', function (Blueprint $table) {
                $table->id();
                $table->foreignId('user_id')->constrained()->onDelete('cascade');
                // Assuming brands and models tables might exist later, making these nullable integers for now
                // or we can add them as strings if simple, but ID implies relationship.
                // I'll add them as nullable unsignedBigInteger, not constrained yet to avoid errors if tables don't exist.
                $table->unsignedBigInteger('vehicle_brand_id')->nullable();
                $table->unsignedBigInteger('vehicle_model_id')->nullable();

                $table->string('title');
                $table->string('slug')->unique();
                $table->text('description')->nullable();
                $table->string('type')->nullable(); // Car, Bike, etc.
                $table->string('status')->default('active'); // active, maintenance, etc.

                $table->decimal('daily_rate', 10, 2);
                $table->decimal('hourly_rate', 10, 2)->nullable();

                $table->string('fuel_type')->nullable();
                $table->string('transmission')->nullable();
                $table->year('year')->nullable();
                $table->integer('seating_capacity')->nullable();

                // Location could be relationship or fields
                $table->string('location')->nullable();
                $table->decimal('latitude', 10, 8)->nullable();
                $table->decimal('longitude', 11, 8)->nullable();

                $table->timestamps();
                $table->softDeletes();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vehicles');
    }
};
