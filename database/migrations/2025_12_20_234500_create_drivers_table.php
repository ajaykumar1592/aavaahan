<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::create('drivers', function (Blueprint $table) {
      $table->id();
      $table->string('name');
      $table->string('photo_url')->nullable();
      $table->decimal('rating', 2, 1)->default(0.0);
      $table->integer('experience_years')->default(0);
      $table->json('languages')->nullable();
      $table->decimal('daily_rate', 10, 2);
      $table->string('status')->default('active');
      $table->text('bio')->nullable();
      $table->timestamps();
    });
  }

  public function down(): void
  {
    Schema::dropIfExists('drivers');
  }
};
