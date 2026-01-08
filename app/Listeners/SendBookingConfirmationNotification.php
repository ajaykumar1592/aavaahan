<?php

namespace App\Listeners;

use App\Events\BookingConfirmed;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendBookingConfirmationNotification implements ShouldQueue
{
  use InteractsWithQueue;

  protected $notificationService;

  public function __construct(NotificationService $notificationService)
  {
    $this->notificationService = $notificationService;
  }

  public function handle(BookingConfirmed $event): void
  {
    Log::info("Handling BookingConfirmed for booking {$event->booking->id}");
    $this->notificationService->sendBookingConfirmation($event->booking);
  }
}
