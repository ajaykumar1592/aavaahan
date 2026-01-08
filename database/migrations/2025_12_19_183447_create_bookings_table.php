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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Renter
            $table->foreignId('vehicle_id')->constrained()->onDelete('cascade');

            $table->dateTime('start_date');
            $table->dateTime('end_date');

            $table->decimal('total_amount', 10, 2);
            $table->string('status')->default('pending'); // pending, confirmed, completed, cancelled

            $table->string('pickup_location')->nullable();
            $table->string('dropoff_location')->nullable();

            $table->text('notes')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};
