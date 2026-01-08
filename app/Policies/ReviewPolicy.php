<?php

namespace App\Policies;

use App\Models\Review;
use App\Models\User;
use App\Models\Booking;

class ReviewPolicy
{
  public function create(User $user, Booking $booking): bool
  {
    return $user->isRenter() &&
      $booking->user_id === $user->id &&
      $booking->status === 'completed' &&
      !$booking->review()->exists(); // Assuming hasOne review relationship
  }

  public function update(User $user, Review $review): bool
  {
    return $user->id === $review->user_id; // Simple ownership check, maybe add time limit later
  }

  public function delete(User $user, Review $review): bool
  {
    return $user->isAdmin() || $user->id === $review->user_id;
  }

  public function reply(User $user, Review $review): bool
  {
    if ($user->isAdmin())
      return true;

    // Owner replying to a review on their vehicle
    if ($review->reviewable_type === 'App\Models\Vehicle') {
      $vehicle = $review->reviewable;
      return $user->isOwner() && $vehicle->user_id === $user->id;
    }

    return false;
  }
}
