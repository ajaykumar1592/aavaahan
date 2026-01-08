<?php

namespace App\Http\Controllers\Renter;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\Auth;

class RenterPaymentController extends RenterBaseController
{
  public function index()
  {
    $payments = Payment::where('user_id', Auth::id())->latest()->paginate(10);
    return view('renter.payments.index', compact('payments'));
  }

  public function create($booking_id)
  {
    $booking = Booking::where('user_id', Auth::id())->findOrFail($booking_id);
    return view('renter.payments.create', compact('booking'));
  }

  public function process(Request $request)
  {
    $request->validate([
      'booking_id' => 'required|exists:bookings,id',
      'amount' => 'required|numeric',
      'payment_method' => 'required|string'
    ]);

    $booking = Booking::where('user_id', Auth::id())->findOrFail($request->booking_id);
    $booking->update(['status' => 'confirmed']);

    Payment::create([
      'booking_id' => $request->booking_id,
      'user_id' => Auth::id(),
      'amount' => $request->amount,
      'payment_method' => $request->payment_method,
      'status' => 'successful',
      'transaction_id' => 'TXN-' . uniqid()
    ]);

    // Update flow state
    session(['booking_step' => 'confirm']);

    return redirect()->route('renter.bookings.confirmation', $request->booking_id)->with('success', 'Payment successful.');
  }

  public function wallet()
  {
    return view('renter.payments.wallet');
  }

  public function addMoney(Request $request)
  {
    return back()->with('success', 'Money added to wallet.');
  }

  public function refunds()
  {
    $refunds = Payment::where('user_id', Auth::id())->where('status', 'refunded')->get();
    return view('renter.payments.refunds', compact('refunds'));
  }
}
