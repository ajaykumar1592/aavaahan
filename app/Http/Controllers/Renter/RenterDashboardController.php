<?php

namespace App\Http\Controllers\Renter;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;

class RenterDashboardController extends RenterBaseController
{
  public function index()
  {
    $upcomingTrips = $this->upcomingTrips();
    $recommendedVehicles = $this->recommendedVehicles();

    return view('renter.dashboard.index', compact('upcomingTrips', 'recommendedVehicles'));
  }

  public function upcomingTrips()
  {
    return Booking::where('user_id', Auth::id())
      ->where('start_date', '>=', now())
      ->whereIn('status', ['confirmed', 'pending'])
      ->with(['vehicle', 'vehicle.images'])
      ->orderBy('start_date')
      ->limit(5)
      ->get();
  }

  public function recommendedVehicles()
  {
    // Simple recommendation: show active vehicles that match recent booking types or just latest
    return Vehicle::active()
      ->latest()
      ->limit(4)
      ->get();
  }
}
