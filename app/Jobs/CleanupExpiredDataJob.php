<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CleanupExpiredDataJob implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  public function handle()
  {
    Log::info("Running cleanup job.");

    // Remove expired OTPs (assuming we have a table or model for this, using generic DB query as placeholder)
    // DB::table('password_resets')->where('created_at', '<', Carbon::now()->subMinutes(15))->delete();

    // Archive old cancelled bookings?
    // Booking::where('status', 'cancelled')->where('updated_at', '<', Carbon::now()->subYear())->delete();

    Log::info("Cleanup job completed.");
  }
}
