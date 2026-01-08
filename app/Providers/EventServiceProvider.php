<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;
use App\Events\BookingConfirmed;
use App\Listeners\SendBookingConfirmationNotification;
use App\Listeners\CreateBookingInvoice;
use App\Events\PaymentReceived;
use App\Listeners\SendPaymentReceiptNotification;
use App\Events\VehicleApproved;
use App\Listeners\UpdateVehicleStatus;
use App\Events\NewBookingRequest;
use App\Listeners\NotifyOwnerOnBookingRequest;
use App\Events\UserRegistered;
use App\Listeners\SendWelcomeEmail;
use App\Events\PhoneVerificationRequested;
use App\Listeners\SendOtpNotification;

class EventServiceProvider extends ServiceProvider
{
  /**
   * The event to listener mappings for the application.
   *
   * @var array<class-string, array<int, class-string>>
   */
  protected $listen = [
    BookingConfirmed::class => [
      SendBookingConfirmationNotification::class,
      CreateBookingInvoice::class,
    ],
    PaymentReceived::class => [
      SendPaymentReceiptNotification::class,
    ],
    VehicleApproved::class => [
      UpdateVehicleStatus::class,
    ],
    NewBookingRequest::class => [
      NotifyOwnerOnBookingRequest::class,
    ],
    UserRegistered::class => [
      SendWelcomeEmail::class,
    ],
    PhoneVerificationRequested::class => [
      SendOtpNotification::class,
    ],
  ];

  /**
   * Register any events for your application.
   */
  public function boot(): void
  {
    //
  }
}
