<?php

namespace App\Http\Controllers\Owner;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class OwnerDashboardController extends OwnerBaseController
{
  public function index()
  {
    $stats = $this->statistics();
    $earningsChart = $this->earningsChart();

    return view('owner.dashboard.index', compact('stats', 'earningsChart'));
  }

  public function earningsChart()
  {
    // Mock data for chart
    return [
      'labels' => ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'],
      'data' => [1200, 1900, 3000, 500, 2000, 3000],
    ];
  }

  public function statistics()
  {
    $user = Auth::user();

    return [
      'total_vehicles' => $user->vehicles()->count(),
      'active_bookings' => Booking::whereHas('vehicle', function ($q) use ($user) {
        $q->where('user_id', $user->id);
      })->where('status', 'confirmed')->count(),
      'total_earnings' => Payment::where('user_id', $user->id) // Assuming owner user_id matches
        ->where('status', 'successful')->sum('amount'), // Logic might vary depending on payment flow (platform vs direct)
    ];
  }
}
