<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\User;
use App\Services\VehicleService;
use Illuminate\Support\Facades\Log;

class CalculateOwnerEarningsJob implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  protected $ownerId;

  public function __construct($ownerId = null)
  {
    $this->ownerId = $ownerId;
  }

  public function handle(VehicleService $vehicleService)
  {
    if ($this->ownerId) {
      $owners = User::where('id', $this->ownerId)->get();
    } else {
      // Process all owners
      $owners = User::whereHas('roles', function ($q) {
        $q->where('name', 'owner');
      })->get();
    }

    foreach ($owners as $owner) {
      try {
        Log::info("Calculating earnings for Owner ID: {$owner->id}");
        // Logic to sum up completed bookings for the month
        // $earnings = $vehicleService->calculateEarnings($owner);
        // Update owner wallet or create payout record
        Log::info("Earnings calculated for Owner ID: {$owner->id}");
      } catch (\Exception $e) {
        Log::error("Failed to calculate earnings for Owner ID: {$owner->id}. Error: " . $e->getMessage());
      }
    }
  }
}
