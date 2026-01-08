<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::table('vehicles', function (Blueprint $table) {
      if (!Schema::hasColumn('vehicles', 'old_price')) {
        $table->decimal('old_price', 10, 2)->nullable()->after('daily_rate');
      }
      if (!Schema::hasColumn('vehicles', 'rating')) {
        $table->decimal('rating', 3, 2)->default(0.00)->after('is_featured');
      }
      if (!Schema::hasColumn('vehicles', 'views')) {
        $table->integer('views')->default(0)->after('rating');
      }
    });
  }

  public function down(): void
  {
    Schema::table('vehicles', function (Blueprint $table) {
      $table->dropColumn(['old_price', 'rating']);
    });
  }
};
