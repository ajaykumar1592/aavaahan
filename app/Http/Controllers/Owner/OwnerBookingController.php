<?php

namespace App\Http\Controllers\Owner;

use Illuminate\Http\Request;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class OwnerBookingController extends OwnerBaseController
{
  public function requests()
  {
    $bookings = Booking::whereHas('vehicle', function ($q) {
      $q->where('user_id', Auth::id());
    })->where('status', 'pending')->with(['vehicle', 'renter'])->latest()->paginate(10);

    return view('owner.bookings.requests', compact('bookings'));
  }

  public function index()
  {
    // Get bookings for user's vehicles
    $bookings = Booking::whereHas('vehicle', function ($q) {
      $q->where('user_id', Auth::id());
    })->with(['vehicle', 'renter'])->latest()->paginate(10);

    return view('owner.bookings.index', compact('bookings'));
  }

  public function show($id)
  {
    $booking = Booking::whereHas('vehicle', function ($q) {
      $q->where('user_id', Auth::id());
    })->findOrFail($id);

    return view('owner.bookings.show', compact('booking'));
  }

  public function accept($id)
  {
    $booking = Booking::whereHas('vehicle', function ($q) {
      $q->where('user_id', Auth::id());
    })->findOrFail($id);

    if ($booking->status !== 'pending') {
      return back()->with('error', 'Booking cannot be accepted.');
    }

    $booking->update(['status' => 'confirmed']);

    // Send notification to renter
    // Notification::send($booking->renter, new BookingAccepted($booking));

    return back()->with('success', 'Booking accepted.');
  }

  public function reject(Request $request, $id)
  {
    $booking = Booking::whereHas('vehicle', function ($q) {
      $q->where('user_id', Auth::id());
    })->findOrFail($id);

    if ($booking->status !== 'pending') {
      return back()->with('error', 'Booking cannot be rejected.');
    }

    $booking->update([
      'status' => 'cancelled',
      'cancellation_reason' => $request->input('reason', 'Rejected by owner')
    ]);

    return back()->with('success', 'Booking rejected.');
  }

  public function assignDriver(Request $request, $id)
  {
    $booking = Booking::whereHas('vehicle', function ($q) {
      $q->where('user_id', Auth::id());
    })->findOrFail($id);

    $request->validate(['driver_id' => 'required|exists:users,id']); // Assuming drivers are users

    // BookingDriver::create(['booking_id' => $id, 'driver_id' => $request->driver_id]);

    return back()->with('success', 'Driver assigned.');
  }

  public function updateStatus(Request $request, $id)
  {
    $booking = Booking::whereHas('vehicle', function ($q) {
      $q->where('user_id', Auth::id());
    })->findOrFail($id);

    $request->validate(['status' => 'required|in:completed']); // Owners usually can only mark complete

    $booking->update(['status' => $request->status]);

    return back()->with('success', 'Status updated.');
  }

  public function calendar()
  {
    return view('owner.bookings.calendar');
  }
}
