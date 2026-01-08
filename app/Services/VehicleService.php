<?php

namespace App\Services;

use App\Models\Vehicle;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class VehicleService
{
  public function createVehicleListing(array $data, User $owner): Vehicle
  {
    Log::info("Creating vehicle listing for owner {$owner->id}");

    $data['user_id'] = $owner->id;
    $data['status'] = 'pending';

    return Vehicle::create($data);
  }

  public function updateAvailability(Vehicle $vehicle, array $dates): bool
  {
    // Update availability table/logic
    return true;
  }

  public function calculateEarnings(Vehicle $vehicle, $period): float
  {
    // Sum successful booking payments
    return 0.0;
  }

  public function approveVehicle(Vehicle $vehicle, User $admin): bool
  {
    $vehicle->update(['status' => 'active']);
    Log::info("Vehicle {$vehicle->id} approved by admin {$admin->id}");
    return true;
  }

  public function featuredVehicles(int $limit = 5)
  {
    return Vehicle::where('is_featured', true)->active()->limit($limit)->get();
  }
}
