<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
  public function up(): void
  {
    Schema::table('bookings', function (Blueprint $table) {
      if (!Schema::hasColumn('bookings', 'with_driver')) {
        $table->boolean('with_driver')->default(false)->after('dropoff_location');
      }
      if (!Schema::hasColumn('bookings', 'delivery_type')) {
        $table->string('delivery_type')->default('pickup')->after('with_driver'); // pickup, airport, doorstep
      }
    });
  }

  public function down(): void
  {
    Schema::table('bookings', function (Blueprint $table) {
      $table->dropColumn(['with_driver', 'delivery_type']);
    });
  }
};
