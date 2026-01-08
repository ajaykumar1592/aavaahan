<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Booking;

class CheckBookingAccess
{
  /**
   * Handle an incoming request.
   *
   * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
   */
  public function handle(Request $request, Closure $next): Response
  {
    $user = $request->user();

    if (!$user) {
      abort(401);
    }

    // Allow admins to bypass
    if ($user->isAdmin()) {
      return $next($request);
    }

    $booking = $request->route('booking');

    if (!$booking instanceof Booking) {
      $bookingId = $booking;
      $booking = Booking::find($bookingId);
      if (!$booking) {
        abort(404, 'Booking not found');
      }
    }

    // Renter access
    if ($booking->user_id === $user->id) {
      return $next($request);
    }

    // Vehicle Owner access
    if ($booking->vehicle && $booking->vehicle->user_id === $user->id) {
      return $next($request);
    }

    if ($request->expectsJson()) {
      return response()->json(['message' => 'Unauthorized access to this booking.'], 403);
    }

    abort(403, 'Unauthorized access to this booking.');
  }
}
