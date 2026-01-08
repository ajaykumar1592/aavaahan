<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    if (!Schema::hasTable('user_documents')) {
      Schema::create('user_documents', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->string('type'); // ID, License, etc.
        $table->string('number')->nullable();
        $table->string('file_path');
        $table->enum('status', ['pending', 'verified', 'rejected'])->default('pending');
        $table->date('expiry_date')->nullable();
        $table->timestamp('verified_at')->nullable();
        $table->timestamps();
      });
    }
  }

  public function down(): void
  {
    Schema::dropIfExists('user_documents');
  }
};
