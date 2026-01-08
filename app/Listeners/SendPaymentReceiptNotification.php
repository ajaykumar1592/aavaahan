<?php

namespace App\Listeners;

use App\Events\PaymentReceived;
use App\Services\NotificationService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendPaymentReceiptNotification implements ShouldQueue
{
  use InteractsWithQueue;

  protected $notificationService;

  public function __construct(NotificationService $notificationService)
  {
    $this->notificationService = $notificationService;
  }

  public function handle(PaymentReceived $event): void
  {
    Log::info("Handling PaymentReceived for payment {$event->payment->id}");
    $this->notificationService->sendPaymentReceipt($event->payment);
  }
}
