<?php

namespace App\Http\Controllers\Renter;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Str;

class RenterBookingController extends RenterBaseController
{
  public function index()
  {
    $bookings = Booking::where('user_id', Auth::id())
      ->with(['vehicle'])
      ->latest()
      ->paginate(10);

    return view('renter.bookings.index', compact('bookings'));
  }

  public function create(Request $request, $id = null)
  {
    $vehicleId = $id ?: $request->vehicle_id;
    $vehicle = Vehicle::findOrFail($vehicleId);

    // Initial parameters from details page
    $dates = $request->dates;
    $withDriver = $request->driver == 1;
    $deliveryType = $request->pickup ?: 'pickup';

    return view('renter.bookings.create', compact('vehicle', 'dates', 'withDriver', 'deliveryType'));
  }


  public function store(Request $request)
  {
    $validated = $request->validate([
      'vehicle_id' => 'required|exists:vehicles,id',
      'dates' => 'required|string',
      'delivery_type' => 'required|in:pickup,airport,doorstep',
      'with_driver' => 'required|boolean', // Changed to required
      'notes' => 'nullable|string',
    ]);

    $vehicle = Vehicle::findOrFail($request->vehicle_id);

    $datesArr = explode(' to ', $request->dates);
    if (count($datesArr) !== 2) {
      return back()->with('error', 'Invalid date range.')->withInput();
    }

    $startDate = Carbon::parse($datesArr[0]);
    $endDate = Carbon::parse($datesArr[1]);

    // Availability check
    $exists = Booking::where('vehicle_id', $vehicle->id)
      ->where('status', '!=', 'cancelled')
      ->where(function ($query) use ($startDate, $endDate) {
        $query->whereBetween('start_date', [$startDate, $endDate])
          ->orWhereBetween('end_date', [$startDate, $endDate]);
      })
      ->exists();

    if ($exists) {
      return back()->with('error', 'Vehicle is not available for these dates.')->withInput();
    }

    $days = $startDate->diffInDays($endDate) ?: 1;

    // Calculate total
    $basePrice = $days * $vehicle->daily_rate;
    $driverFee = $request->with_driver ? (1000 * $days) : 0;
    $deliveryFee = 0;
    if ($request->delivery_type === 'airport')
      $deliveryFee = 500;
    elseif ($request->delivery_type === 'doorstep')
      $deliveryFee = 300;

    $serviceFee = ($basePrice + $driverFee + $deliveryFee) * 0.10;
    $total = $basePrice + $driverFee + $deliveryFee + $serviceFee;

    $booking = new Booking();
    $booking->user_id = Auth::id();
    $booking->vehicle_id = $vehicle->id;
    $booking->start_date = $startDate;
    $booking->end_date = $endDate;
    $booking->total_amount = $total;
    $booking->with_driver = (bool) $request->with_driver;
    $booking->delivery_type = $request->delivery_type;
    $booking->status = 'pending';
    $booking->save();

    // Flow Redirect & Session State
    session([
      'booking_step' => $booking->with_driver ? 'driver' : 'payment',
      'active_booking_id' => $booking->id
    ]);

    if ($booking->with_driver) {
      return redirect()->route('renter.bookings.select-driver', $booking->id);
    }

    return redirect()->route('renter.bookings.payment', $booking->id);
  }

  public function selectDriver($id)
  {
    $booking = Booking::where('user_id', Auth::id())->findOrFail($id);
    $drivers = \App\Models\Driver::where('status', 'active')->get();
    return view('renter.bookings.select-driver', compact('booking', 'drivers'));
  }

  public function assignDriver(Request $request, $id)
  {
    $booking = Booking::where('user_id', Auth::id())->findOrFail($id);
    $request->validate(['driver_id' => 'required|exists:drivers,id']);

    $booking->update(['driver_id' => $request->driver_id]);

    session(['booking_step' => 'payment']);

    return redirect()->route('renter.bookings.payment', $booking->id);
  }

  public function payment($id)
  {
    $booking = Booking::where('user_id', Auth::id())->with('vehicle')->findOrFail($id);
    return view('renter.bookings.payment', compact('booking'));
  }

  public function processPayment(Request $request, $id)
  {
    $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

    // Dummy Payment Logic
    // In real app, integrate with Stripe/Razorpay

    $booking->update([
      'status' => 'confirmed'
    ]);

    // Create Payment record
    \App\Models\Payment::create([
      'booking_id' => $booking->id,
      'user_id' => Auth::id(),
      'amount' => (float) $booking->total_amount,
      'payment_method' => $request->payment_method ?? 'card',
      'transaction_id' => 'TXN-' . strtoupper(Str::random(10)),
      'status' => 'completed'
    ]);

    // Confirm and update flow
    session(['booking_step' => 'confirm']);

    return redirect()->route('renter.bookings.confirmation', $booking->id);
  }

  public function confirmation($id)
  {
    $booking = Booking::where('user_id', Auth::id())->with(['vehicle.owner', 'driver'])->findOrFail($id);

    // Finalize flow
    session()->forget(['booking_step', 'active_booking_id']);

    return view('renter.bookings.confirmation', compact('booking'));
  }

  public function cancel(Request $request, $id)
  {
    $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

    if ($booking->canCancel()) {
      $booking->update([
        'status' => 'cancelled',
        'cancellation_reason' => $request->input('reason', 'Cancelled by renter')
      ]);
      return back()->with('success', 'Booking cancelled.');
    }

    return back()->with('error', 'Booking cannot be cancelled.');
  }

  public function extend(Request $request, $id)
  {
    // Extension logic would require checking availability again
    return back()->with('info', 'Feature coming soon.');
  }

  public function rate(Request $request, $id)
  {
    $booking = Booking::where('user_id', Auth::id())->findOrFail($id);

    $validated = $request->validate([
      'rating' => 'required|integer|min:1|max:5',
      'comment' => 'nullable|string'
    ]);

    $booking->review()->create([
      'user_id' => Auth::id(),
      'reviewable_id' => $booking->vehicle_id,
      'reviewable_type' => Vehicle::class,
      'rating' => $validated['rating'],
      'comment' => $validated['comment']
    ]);

    return back()->with('success', 'Rating submitted.');
  }

  public function selectVehicle($id)
  {
    session(['selected_vehicle_id' => $id]);
    return redirect()->route('vehicles.show', $id);
  }

  public function invoice($id)
  {
    $booking = Booking::where('user_id', Auth::id())->findOrFail($id);
    return view('renter.bookings.invoice', compact('booking'));
  }
}
