<?php

namespace App\Listeners;

use App\Events\BookingConfirmed;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class CreateBookingInvoice implements ShouldQueue
{
  use InteractsWithQueue;

  public function __construct()
  {
    //
  }

  public function handle(BookingConfirmed $event): void
  {
    Log::info("Generating invoice for booking {$event->booking->id}");
    // Invoice generation logic
  }
}
