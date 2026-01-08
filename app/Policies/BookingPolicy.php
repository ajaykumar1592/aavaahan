<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;
use Carbon\Carbon;

class BookingPolicy
{
  public function viewAny(User $user): bool
  {
    // Admin, Owner (checked in controller query usually), Renter (checked in controller query)
    return true;
  }

  public function view(User $user, Booking $booking): bool
  {
    return $user->isAdmin() ||
      ($user->isOwner() && $booking->vehicle->user_id === $user->id) ||
      ($user->isRenter() && $booking->user_id === $user->id);
  }

  public function create(User $user): bool
  {
    return $user->isRenter();
  }

  public function update(User $user, Booking $booking): bool
  {
    // Admin or Owner before start
    if ($user->isAdmin()) {
      return true;
    }

    if ($user->isOwner() && $booking->vehicle->user_id === $user->id) {
      return Carbon::parse($booking->start_date)->isFuture();
    }

    return false;
  }

  public function cancel(User $user, Booking $booking): bool
  {
    if ($user->isAdmin())
      return true;

    if ($user->isRenter() && $booking->user_id === $user->id) {
      // Can cancel if status is pending or confirmed (and ideally before start date)
      return in_array($booking->status, ['pending', 'confirmed']) && Carbon::parse($booking->start_date)->isFuture();
    }

    if ($user->isOwner() && $booking->vehicle->user_id === $user->id) {
      return in_array($booking->status, ['pending', 'confirmed']);
    }

    return false;
  }

  public function rate(User $user, Booking $booking): bool
  {
    return $user->isRenter() &&
      $booking->user_id === $user->id &&
      $booking->status === 'completed';
  }

  public function extend(User $user, Booking $booking): bool
  {
    return $user->isRenter() &&
      $booking->user_id === $user->id &&
      in_array($booking->status, ['confirmed', 'active']) &&
      Carbon::parse($booking->end_date)->isFuture();
  }
}
