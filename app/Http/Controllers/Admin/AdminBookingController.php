<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Booking;

class AdminBookingController extends AdminBaseController
{
  public function index(Request $request)
  {
    $query = Booking::with(['renter', 'vehicle']);

    if ($request->has('status')) {
      $query->where('status', $request->status);
    }

    if ($request->has('booking_id')) {
      $query->where('id', $request->booking_id); // ID is usually int, but if using string ID like 'B-123' adjust accordingly
    }

    $bookings = $query->latest()->paginate(15);

    return view('admin.bookings.index', compact('bookings'));
  }

  public function show($id)
  {
    $booking = Booking::with(['renter', 'vehicle', 'payments', 'review'])->findOrFail($id);
    return view('admin.bookings.show', compact('booking'));
  }

  public function cancel(Request $request, $id)
  {
    $booking = Booking::findOrFail($id);

    if ($booking->canCancel()) {
      $booking->update([
        'status' => 'cancelled',
        'cancellation_reason' => $request->input('reason', 'Cancelled by Admin')
      ]);
      // Logic to refund payment if applicable
      return back()->with('success', 'Booking cancelled.');
    }

    return back()->with('error', 'Booking cannot be cancelled.');
  }

  public function updateStatus(Request $request, $id)
  {
    $validated = $request->validate([
      'status' => 'required|in:pending,confirmed,completed,cancelled',
    ]);

    $booking = Booking::findOrFail($id);
    $booking->update(['status' => $validated['status']]);

    return back()->with('success', 'Booking status updated.');
  }

  public function disputes()
  {
    // Assuming Dispute model
    // $disputes = Dispute::with('booking')->paginate(15);
    $disputes = [];
    return view('admin.bookings.disputes', compact('disputes'));
  }
}
