<?php

namespace Tests\Feature\Api;

use Tests\TestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use App\Models\User;
use App\Models\Role;
use App\Models\Vehicle;

class IntegrationTest extends TestCase
{
  use RefreshDatabase;

  protected function setUp(): void
  {
    parent::setUp();
    Role::create(['id' => 1, 'name' => 'admin', 'slug' => 'admin']);
    Role::create(['id' => 2, 'name' => 'owner', 'slug' => 'owner']);
    Role::create(['id' => 3, 'name' => 'renter', 'slug' => 'renter']);
  }

  public function test_full_booking_flow()
  {
    // 1. Owner registers and lists vehicle
    $owner = User::factory()->create();
    $owner->roles()->attach(2);

    $vehicle = Vehicle::factory()->create([
      'user_id' => $owner->id,
      'title' => 'Integration SUV',
      'daily_rate' => 2000,
      'status' => 'active'
    ]);

    // 2. Renter registers
    $renter = User::factory()->create();
    $renter->roles()->attach(3);

    // 3. Renter searches for vehicle
    $response = $this->actingAs($renter)->getJson('/api/vehicles/search?term=Integration');
    $response->assertStatus(200)
      ->assertJsonCount(1, 'data');

    $vehicleId = $response->json('data.0.id');

    // 4. Renter creates booking
    $bookingResponse = $this->actingAs($renter)->postJson('/api/bookings', [
      'vehicle_id' => $vehicleId,
      'start_date' => now()->addDays(2)->format('Y-m-d'),
      'end_date' => now()->addDays(4)->format('Y-m-d'), // 2 days
      'booking_type' => 'self_drive',
      'pickup_location' => 'Test Loc'
    ]);

    $bookingResponse->assertStatus(201);
    $bookingId = $bookingResponse->json('data.id');

    // 5. Renter initiates payment
    $paymentIntentResponse = $this->actingAs($renter)->postJson('/api/payments/intent', [
      'booking_id' => $bookingId,
      'payment_method' => 'upi'
    ]);

    $paymentIntentResponse->assertStatus(200);

    // 6. Renter confirms payment (Mock)
    $confirmResponse = $this->actingAs($renter)->postJson('/api/payments/confirm', [
      'booking_id' => $bookingId,
      'razorpay_payment_id' => 'pay_integration_test',
      'razorpay_order_id' => 'order_integration_test',
      'razorpay_signature' => 'sig'
    ]);

    $confirmResponse->assertStatus(200);

    // 7. Verify Booking is Confirmed
    $this->assertDatabaseHas('bookings', [
      'id' => $bookingId,
      'status' => 'confirmed'
    ]);
  }
}
