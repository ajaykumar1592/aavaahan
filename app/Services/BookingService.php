<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Vehicle;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use Exception;

class BookingService
{
  public function createBooking(array $data): Booking
  {
    Log::info("Creating booking", $data);

    $vehicle = Vehicle::findOrFail($data['vehicle_id']);

    // Availability Check
    if (!$this->checkAvailability($vehicle, ['start' => $data['start_date'], 'end' => $data['end_date']])) {
      throw new Exception("Vehicle is not available for the selected dates.");
    }

    // Calculate Price
    $total = $this->calculatePrice($vehicle, [
      'start_date' => $data['start_date'],
      'end_date' => $data['end_date']
    ], ['type' => $data['booking_type'] ?? 'self_drive']);

    // Create Booking
    $booking = Booking::create([
      'user_id' => $data['user_id'],
      'vehicle_id' => $data['vehicle_id'],
      'start_date' => $data['start_date'],
      'end_date' => $data['end_date'],
      'total_amount' => $total,
      'status' => 'pending_payment', // Initial status
      'booking_type' => $data['booking_type'] ?? 'self_drive',
      'pickup_location' => $data['pickup_location'] ?? null,
      'dropoff_location' => $data['dropoff_location'] ?? null,
    ]);

    // Send Notification
    // $this->sendBookingNotifications($booking);

    // Broadcast Status Update
    \App\Events\BookingStatusUpdated::dispatch($booking);

    return $booking;
  }

  public function calculatePrice(Vehicle $vehicle, array $dates, array $options = []): float
  {
    $start = Carbon::parse($dates['start_date']);
    $end = Carbon::parse($dates['end_date']);

    $days = $start->diffInDays($end) ?: 1; // Minimum 1 day

    // Add logic for hourly if needed, keeping daily for now
    $basePrice = $days * $vehicle->daily_rate;

    // Driver cost if applicable
    if (isset($options['type']) && $options['type'] === 'with_driver') {
      $basePrice += ($days * 1000); // 1000 per day for driver (example)
    }

    return round($basePrice, 2);
  }

  public function checkAvailability(Vehicle $vehicle, array $dates): bool
  {
    return !Booking::where('vehicle_id', $vehicle->id)
      ->where(function ($query) use ($dates) {
        // Check for overlap
        $query->where(function ($q) use ($dates) {
          $q->whereBetween('start_date', [$dates['start'], $dates['end']])
            ->orWhereBetween('end_date', [$dates['start'], $dates['end']]);
        })
          ->orWhere(function ($q) use ($dates) {
          $q->where('start_date', '<', $dates['start'])
            ->where('end_date', '>', $dates['end']);
        });
      })
      ->whereIn('status', ['confirmed', 'paid', 'active']) // Exclude cancelled/pending_payment if timeout logic exists
      ->exists();
  }

  public function cancelBooking(Booking $booking, string $reason): bool
  {
    if ($booking->status === 'cancelled' || $booking->status === 'completed') {
      throw new Exception("Booking is already " . $booking->status);
    }

    // Logic for refund calculation
    $refundAmount = 0;
    if ($booking->status === 'confirmed' || $booking->status === 'paid') {
      $start = Carbon::parse($booking->start_date);
      if ($start->isFuture()) {
        if ($start->diffInHours(now()) > 24) {
          $refundAmount = $booking->total_amount; // Full refund
        } else {
          $refundAmount = $booking->total_amount * 0.5; // 50% refund
        }

        // Trigger Refund Service here
        // PaymentService::refund($booking->payment, $refundAmount);
      }
    }

    $booking->update([
      'status' => 'cancelled',
      'cancellation_reason' => $reason
    ]);

    // Restore availability if needed (automatic due to status check in availability)

    return true;
  }

  public function extendBooking(Booking $booking, int $extraDays): bool
  {
    // Placeholder
    return false;
  }

  public function assignDriver(Booking $booking, $driverId): bool
  {
    // Placeholder
    return true;
  }

  public function sendBookingNotifications(Booking $booking): void
  {
    // Placeholder
    Log::info("Sending notifications for booking {$booking->id}");
  }
}
