<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Vehicle;

class CheckVehicleOwner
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

    $vehicle = $request->route('vehicle');

    // Check if vehicle is ID or Model instance
    if (!$vehicle instanceof Vehicle) {
      $vehicleId = $vehicle;
      $vehicle = Vehicle::find($vehicleId);
      if (!$vehicle) {
        abort(404, 'Vehicle not found');
      }
    }

    if ($vehicle->user_id !== $user->id) {
      if ($request->expectsJson()) {
        return response()->json(['message' => 'You do not own this vehicle.'], 403);
      }
      abort(403, 'You do not own this vehicle.');
    }

    return $next($request);
  }
}
