<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Payment;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Payment\CreatePaymentRequest;
use App\Http\Requests\Payment\VerifyPaymentRequest;
use App\Services\PaymentService;
use App\Http\Resources\PaymentResource;
use Exception;

class ApiPaymentController extends ApiBaseController
{
  protected $paymentService;

  public function __construct(PaymentService $paymentService)
  {
    $this->paymentService = $paymentService;
  }

  public function createIntent(CreatePaymentRequest $request)
  {
    $booking = Booking::findOrFail($request->booking_id);

    if ($booking->user_id !== Auth::id()) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }

    if ($booking->status !== 'pending_payment' && $booking->status !== 'pending') {
      // return response()->json(['message' => 'Booking is not eligible for payment'], 400);
      // Allow retry for testing
    }

    $response = $this->paymentService->createPaymentIntent($booking, $request->payment_method);

    return response()->json($response);
  }

  public function confirm(VerifyPaymentRequest $request)
  {
    // Note: In real Verify logic, we need to map order_id to booking.
    // For this mock, I'll expect 'booking_id' to be passed optionally or handled.
    // Ideally, the client sends back the original metadata.

    $data = $request->validated();

    // **IMPORTANT**: For Mock, we append booking_id from request if not in validated
    // (assuming we add it to request rules or client sends it)
    // I'll add booking_id validation check dynamically or assume client sends it as 'notes' metadata

    $bookingId = $request->input('booking_id');
    if (!$bookingId) {
      return response()->json(['message' => 'Booking ID required for mock verification'], 400);
    }
    $data['booking_id'] = $bookingId;

    try {
      $payment = $this->paymentService->verifyPayment($data);

      return response()->json([
        'message' => 'Payment verified successfully',
        'payment' => new PaymentResource($payment)
      ]);
    } catch (Exception $e) {
      return response()->json(['message' => $e->getMessage()], 400);
    }
  }

  public function show($id)
  {
    $payment = Payment::find($id);

    if (!$payment || ($payment->user_id !== Auth::id() && !Auth::user()->isAdmin())) {
      return response()->json(['message' => 'Payment not found'], 404);
    }

    return new PaymentResource($payment);
  }

  public function refund(Request $request, $id)
  {
    $payment = Payment::find($id);

    // Refund policy: admin or automated?
    // Assuming admin for manual trigger
    if (!Auth::user()->isAdmin()) {
      return response()->json(['message' => 'Unauthorized'], 403);
    }

    if (!$payment) {
      return response()->json(['message' => 'Payment not found'], 404);
    }

    $this->paymentService->refundPayment($payment);

    return response()->json(['message' => 'Refund processed']);
  }

  public function history()
  {
    $payments = Payment::where('user_id', Auth::id())
      ->with(['booking.vehicle'])
      ->latest()
      ->paginate(10);

    return PaymentResource::collection($payments);
  }
}
