<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Booking\StoreBookingRequest;
use App\Http\Requests\Booking\CancelBookingRequest;
use App\Services\BookingService;
use App\Http\Resources\BookingResource;
use Exception;

class ApiBookingController extends ApiBaseController
{
  protected $bookingService;

  public function __construct(BookingService $bookingService)
  {
    $this->bookingService = $bookingService;
  }

  public function index(Request $request)
  {
    $query = Booking::where('user_id', Auth::id())
      ->with(['vehicle.images', 'vehicle.owner']) // Basic vehicle info
      ->latest();

    if ($request->has('status')) {
      $query->where('status', $request->status);
    }

    $bookings = $query->paginate(10);

    return BookingResource::collection($bookings);
  }

  public function store(StoreBookingRequest $request)
  {
    $data = $request->validated();
    $data['user_id'] = Auth::id();

    try {
      $booking = $this->bookingService->createBooking($data);

      return response()->json([
        'message' => 'Booking created successfully',
        'data' => new BookingResource($booking)
      ], 201);
    } catch (Exception $e) {
      return response()->json(['message' => $e->getMessage()], 400);
    }
  }

  public function show($id)
  {
    $booking = Booking::with(['vehicle', 'vehicle.owner', 'payments'])->find($id);

    if (!$booking) {
      return response()->json(['message' => 'Booking not found'], 404);
    }

    $this->authorize('view', $booking);

    return new BookingResource($booking);
  }

  public function cancel(CancelBookingRequest $request, Booking $booking)
  {
    try {
      $this->bookingService->cancelBooking($booking, $request->reason);
      return response()->json(['message' => 'Booking cancelled successfully']);
    } catch (Exception $e) {
      return response()->json(['message' => $e->getMessage()], 400);
    }
  }

  public function calculatePrice(Request $request)
  {
    $request->validate([
      'vehicle_id' => 'required|exists:vehicles,id',
      'start_date' => 'required|date|after:now',
      'end_date' => 'required|date|after:start_date',
    ]);

    $vehicle = Vehicle::findOrFail($request->vehicle_id);

    $total = $this->bookingService->calculatePrice($vehicle, [
      'start_date' => $request->start_date,
      'end_date' => $request->end_date
    ], ['type' => $request->input('booking_type')]);

    return response()->json([
      'vehicle_id' => $vehicle->id,
      'total_amount' => $total,
      'currency' => 'INR'
    ]);
  }
}
