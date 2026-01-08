<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BookingInProgress
{
  /**
   * Handle an incoming request.
   *
   * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
   * @param  string  $step  The step being accessed (e.g., 'driver', 'payment', 'confirm')
   */
  public function handle(Request $request, Closure $next, string $step): Response
  {
    $currentStep = session('booking_step', 'create');

    // Define step order
    $order = [
      'create' => 1,
      'driver' => 2,
      'payment' => 3,
      'confirm' => 4
    ];

    $targetPriority = $order[$step] ?? 0;
    $currentPriority = $order[$currentStep] ?? 0;

    // If target step is ahead of current progress, redirect back
    if ($targetPriority > $currentPriority) {
      return redirect()->route('renter.bookings.create')
        ->with('error', 'Please complete the previous steps first.');
    }

    // Additional check for active booking ID in session
    if ($targetPriority > 1 && !session()->has('active_booking_id')) {
      return redirect()->route('renter.bookings.create')
        ->with('error', 'No active booking session found.');
    }

    return $next($request);
  }
}
