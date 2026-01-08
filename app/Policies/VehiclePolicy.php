<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vehicle;

class VehiclePolicy
{
  public function viewAny(?User $user): bool
  {
    return true; // All authenticated (and guests ideally, but method expects User normally, handled by auth middleware if strict)
  }

  public function view(?User $user, Vehicle $vehicle): bool
  {
    return true; // Anyone
  }

  public function create(User $user): bool
  {
    return $user->isOwner() || $user->isAdmin();
  }

  public function update(User $user, Vehicle $vehicle): bool
  {
    return $user->isAdmin() || ($user->isOwner() && $vehicle->user_id === $user->id);
  }

  public function delete(User $user, Vehicle $vehicle): bool
  {
    return $user->isAdmin() || ($user->isOwner() && $vehicle->user_id === $user->id);
  }

  public function approve(User $user, Vehicle $vehicle): bool
  {
    return $user->isAdmin();
  }

  public function manageAvailability(User $user, Vehicle $vehicle): bool
  {
    return $user->isAdmin() || ($user->isOwner() && $vehicle->user_id === $user->id);
  }

  public function updatePricing(User $user, Vehicle $vehicle): bool
  {
    return $user->isAdmin() || ($user->isOwner() && $vehicle->user_id === $user->id);
  }
}
