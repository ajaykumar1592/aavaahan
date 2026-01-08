<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\User;
use App\Models\Booking;
use Illuminate\Http\Request;

class HomeController extends Controller
{
  /**
   * Display the landing page.
   */
  public function index()
  {
    $featuredVehicles = Vehicle::where('is_available', true)
      ->where('status', 'active')
      ->orderBy('is_featured', 'desc')
      ->take(6)
      ->get();

    $stats = [
      'total_vehicles' => Vehicle::count(),
      'verified_owners' => User::where('role', 'owner')->whereNotNull('email_verified_at')->count(),
      'completed_trips' => Booking::where('status', 'completed')->count(),
      'happy_renters' => User::where('role', 'renter')->count()
    ];

    return view('home', compact('featuredVehicles', 'stats'));
  }
}
