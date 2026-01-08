<?php

namespace App\Listeners;

use App\Events\PhoneVerificationRequested;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendOtpNotification implements ShouldQueue
{
  use InteractsWithQueue;

  protected $notificationService;

  public function __construct(NotificationService $notificationService)
  {
    $this->notificationService = $notificationService;
  }

  public function handle(PhoneVerificationRequested $event): void
  {
    Log::info("Sending OTP to user {$event->user->id}");
    if ($event->user->phone) {
      $this->notificationService->sendOtp($event->user->phone, $event->otp);
    }
  }
}
