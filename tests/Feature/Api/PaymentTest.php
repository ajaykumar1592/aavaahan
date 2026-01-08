<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Booking;
use App\Models\Role;

class PaymentTest extends TestCase
{
  use RefreshDatabase;

  protected function setUp(): void
  {
    parent::setUp();
    Role::create(['id' => 1, 'name' => 'admin', 'slug' => 'admin']);
    Role::create(['id' => 2, 'name' => 'owner', 'slug' => 'owner']);
    Role::create(['id' => 3, 'name' => 'renter', 'slug' => 'renter']);
  }

  public function test_user_can_initiate_payment()
  {
    $renter = User::factory()->create();
    $renter->roles()->attach(3);

    $owner = User::factory()->create();
    $vehicle = Vehicle::factory()->create(['user_id' => $owner->id]);

    $booking = Booking::create([
      'user_id' => $renter->id,
      'vehicle_id' => $vehicle->id,
      'start_date' => now()->addDays(1),
      'end_date' => now()->addDays(3),
      'total_amount' => 5000,
      'status' => 'pending_payment'
    ]);

    $response = $this->actingAs($renter)->postJson('/api/payments/intent', [
      'booking_id' => $booking->id,
      'payment_method' => 'card'
    ]);

    $response->assertStatus(200)
      ->assertJsonStructure(['order_id', 'key', 'amount']);
  }

  public function test_user_can_verify_payment()
  {
    $renter = User::factory()->create();
    $renter->roles()->attach(3);

    $owner = User::factory()->create();
    $vehicle = Vehicle::factory()->create(['user_id' => $owner->id]);

    $booking = Booking::create([
      'user_id' => $renter->id,
      'vehicle_id' => $vehicle->id,
      'start_date' => now()->addDays(1),
      'end_date' => now()->addDays(3),
      'total_amount' => 5000,
      'status' => 'pending_payment'
    ]);

    $response = $this->actingAs($renter)->postJson('/api/payments/confirm', [
      'razorpay_order_id' => 'order_12345',
      'razorpay_payment_id' => 'pay_12345',
      'razorpay_signature' => 'mock_signature',
      'booking_id' => $booking->id // As mock requires it
    ]);

    $response->assertStatus(200)
      ->assertJsonStatus('success');

    $this->assertDatabaseHas('bookings', [
      'id' => $booking->id,
      'status' => 'confirmed'
    ]);

    $this->assertDatabaseHas('payments', [
      'booking_id' => $booking->id,
      'transaction_id' => 'pay_12345',
      'status' => 'successful'
    ]);
  }

  public function test_admin_can_refund_payment()
  {
    $admin = User::factory()->create();
    $admin->roles()->attach(1);

    $booking = Booking::factory()->create();
    $payment = \App\Models\Payment::factory()->create([
      'booking_id' => $booking->id,
      'amount' => 5000,
      'status' => 'successful',
      'transaction_id' => 'pay_to_refund'
    ]);

    $response = $this->actingAs($admin)->postJson("/api/payments/{$payment->id}/refund");

    $response->assertStatus(200);
    $this->assertDatabaseHas('payments', ['id' => $payment->id, 'status' => 'refunded']);
  }

  public function test_wallet_balance_check()
  {
    $user = User::factory()->create();
    $user->roles()->attach(3);

    $response = $this->actingAs($user)->getJson('/api/wallet/balance');

    $response->assertStatus(200)
      ->assertJsonStructure(['balance', 'currency']);
  }
}
