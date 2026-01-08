<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Log;

class NotificationService
{
  public function sendBookingConfirmation(Booking $booking)
  {
    Log::info("Sending booking confirmation to user {$booking->user_id}");
    // Mail::to($booking->renter)->send(new BookingConfirmation($booking));
  }

  public function sendPaymentReceipt(Payment $payment)
  {
    Log::info("Sending payment receipt for payment {$payment->id}");
  }

  public function sendOtp(string $phone, string $otp)
  {
    Log::info("Sending OTP {$otp} to {$phone}");
    // SMS Gateway integration
  }

  public function sendVehicleApproved(Vehicle $vehicle)
  {
    Log::info("Sending vehicle approved notification for {$vehicle->id}");
  }

  public function sendPayoutNotification($payout)
  {
    Log::info("Sending payout notification");
  }

  public function sendReviewReminder(Booking $booking)
  {
    Log::info("Sending review reminder for booking {$booking->id}");
  }
}
