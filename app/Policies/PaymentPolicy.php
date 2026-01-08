<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
  public function viewAny(User $user): bool
  {
    return $user->isAdmin();
  }

  public function view(User $user, Payment $payment): bool
  {
    return $user->isAdmin() || $payment->user_id === $user->id;
  }

  public function create(User $user): bool
  {
    return $user->isRenter();
  }

  public function refund(User $user, Payment $payment): bool
  {
    if ($user->isAdmin())
      return true;

    if ($user->id === $payment->user_id) {
      // Renter can request refund under specific conditions (e.g., wallet top-up unused or booking cancellation)
      // For now, let's say only if associated booking is cancelled
      if ($payment->booking && $payment->booking->status === 'cancelled') {
        return true;
      }
    }

    return false;
  }

  public function verify(User $user, Payment $payment): bool
  {
    return $user->isAdmin();
  }
}
