<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Booking;
use App\Models\Payment;
use Carbon\Carbon;

class AdminDashboardController extends AdminBaseController
{
  public function index()
  {
    $stats = $this->getStatisticsMock();
    $activities = $this->getRecentActivityMock();

    return view('admin.dashboard.index', compact('stats', 'activities'));
  }

  public function getStatistics()
  {
    return response()->json($this->getStatisticsMock());
  }

  public function activity()
  {
    return response()->json($this->getRecentActivityMock());
  }

  private function getStatisticsMock()
  {
    // Real implementation would query DB
    return [
      'total_users' => User::count(),
      'total_vehicles' => Vehicle::count(),
      'total_bookings' => Booking::count(),
      'total_revenue' => Payment::where('status', 'successful')->sum('amount'),
      'active_bookings' => Booking::where('status', 'confirmed')->count(),
    ];
  }

  private function getRecentActivityMock()
  {
    // Placeholder for recent activity logs
    // ideally fetched from ActivityLog model
    return [
      ['action' => 'User Register', 'user' => 'John Doe', 'time' => Carbon::now()->subMinutes(5)->diffForHumans()],
      ['action' => 'Booking Created', 'user' => 'Jane Smith', 'time' => Carbon::now()->subMinutes(15)->diffForHumans()],
      ['action' => 'Vehicle Approved', 'user' => 'Admin', 'time' => Carbon::now()->subHour()->diffForHumans()],
    ];
  }
}
