<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Vehicle;
use App\Models\Booking;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;

class SyncVehicleAvailabilityJob implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  public function handle()
  {
    Log::info("Starting vehicle availability sync.");

    // Example logic: Mark vehicles as unavailable if they have active bookings today
    $activeBookings = Booking::where('status', 'confirmed')
      ->whereDate('start_date', '<=', Carbon::today())
      ->whereDate('end_date', '>=', Carbon::today())
      ->get();

    foreach ($activeBookings as $booking) {
      // This is just a simulation. In reality, availability might be a separate table or checked dynamically.
      // But if we have an is_available flag on Vehicle:
      $vehicle = $booking->vehicle;
      if ($vehicle && $vehicle->is_available) {
        $vehicle->update(['is_available' => false]);
        Log::info("Marked vehicle ID {$vehicle->id} as unavailable due to booking #{$booking->id}");
      }
    }

    Log::info("Vehicle availability sync completed.");
  }
}
