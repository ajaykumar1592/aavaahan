<?php

namespace App\Listeners;

use App\Events\UserRegistered;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Support\Facades\Log;

class SendWelcomeEmail implements ShouldQueue
{
  use InteractsWithQueue;

  public function __construct()
  {
    //
  }

  public function handle(UserRegistered $event): void
  {
    Log::info("Sending welcome email to {$event->user->email}");
    // Mail::to($event->user)->send(new WelcomeEmail($event->user));
  }
}
