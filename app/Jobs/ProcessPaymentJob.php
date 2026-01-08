<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Payment;
use App\Services\PaymentService;
use Exception;
use Illuminate\Support\Facades\Log;

class ProcessPaymentJob implements ShouldQueue
{
  use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

  protected $payment;
  public $tries = 3;
  public $timeout = 120;

  public function __construct(Payment $payment)
  {
    $this->payment = $payment;
  }

  public function handle(PaymentService $paymentService)
  {
    try {
      Log::info("Processing payment ID: {$this->payment->id}");

      // Simulation of payment processing
      $paymentService->processPayment($this->payment);

      Log::info("Payment ID: {$this->payment->id} processed successfully.");
    } catch (Exception $e) {
      Log::error("Payment processing failed for ID: {$this->payment->id}. Error: " . $e->getMessage());
      $this->release(10); // Release back to queue after 10 seconds
      throw $e; // Ensure retry mechanism is triggered
    }
  }

  public function failed(Exception $exception)
  {
    // Send notification to user about failure
    Log::error("Job failed permanently for payment ID: {$this->payment->id}");
    // Notification logic here
  }
}
