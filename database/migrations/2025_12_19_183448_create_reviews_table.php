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
        Schema::create('reviews', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->nullable()->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Reviewer

            // Polymorphic relation to Vehicle or User (Host)
            $table->unsignedBigInteger('reviewable_id');
            $table->string('reviewable_type');

            $table->integer('rating')->default(5); // 1-5
            $table->text('comment')->nullable();

            $table->boolean('is_published')->default(true);

            $table->timestamps();

            $table->index(['reviewable_id', 'reviewable_type']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reviews');
    }
};
