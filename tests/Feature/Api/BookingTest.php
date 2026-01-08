<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Role;
use App\Models\Booking;

class BookingTest extends TestCase
{
  use RefreshDatabase;

  protected function setUp(): void
  {
    parent::setUp();
    // Setup Roles
    Role::create(['id' => 1, 'name' => 'admin', 'slug' => 'admin']);
    Role::create(['id' => 2, 'name' => 'owner', 'slug' => 'owner']);
    Role::create(['id' => 3, 'name' => 'renter', 'slug' => 'renter']);
  }

  public function test_user_can_create_booking()
  {
    $renter = User::factory()->create();
    $renter->roles()->attach(3);

    $owner = User::factory()->create();
    $vehicle = Vehicle::factory()->create([
      'user_id' => $owner->id,
      'daily_rate' => 1000,
      'is_available' => true,
    ]);

    $response = $this->actingAs($renter)->postJson('/api/bookings', [
      'vehicle_id' => $vehicle->id,
      'start_date' => now()->addDays(1)->format('Y-m-d'),
      'end_date' => now()->addDays(3)->format('Y-m-d'),
      'booking_type' => 'self_drive',
      'pickup_location' => 'Airport',
    ]);

    $response->assertStatus(201)
      ->assertJsonPath('data.status', 'pending_payment');

    $this->assertDatabaseHas('bookings', [
      'user_id' => $renter->id,
      'vehicle_id' => $vehicle->id
    ]);
  }

  public function test_cannot_book_unavailable_vehicle()
  {
    $renter = User::factory()->create();
    $renter->roles()->attach(3);
    $owner = User::factory()->create();
    $vehicle = Vehicle::factory()->create(['user_id' => $owner->id]);

    // Create existing booking
    Booking::create([
      'user_id' => $renter->id,
      'vehicle_id' => $vehicle->id,
      'start_date' => now()->addDays(1),
      'end_date' => now()->addDays(3),
      'total_amount' => 5000,
      'status' => 'confirmed'
    ]);

    // Try to book overlapping dates
    $response = $this->actingAs($renter)->postJson('/api/bookings', [
      'vehicle_id' => $vehicle->id,
      'start_date' => now()->addDays(2)->format('Y-m-d'),
      'end_date' => now()->addDays(4)->format('Y-m-d'),
      'booking_type' => 'self_drive',
      'pickup_location' => 'HQ',
    ]);

    $response->assertStatus(400);
  }

  public function test_user_can_cancel_booking()
  {
    $renter = User::factory()->create();
    $renter->roles()->attach(3);
    $owner = User::factory()->create();
    $vehicle = Vehicle::factory()->create(['user_id' => $owner->id]);

    $booking = Booking::create([
      'user_id' => $renter->id,
      'vehicle_id' => $vehicle->id,
      'start_date' => now()->addDays(5),
      'end_date' => now()->addDays(7),
      'total_amount' => 5000,
      'status' => 'confirmed'
    ]);

    $response = $this->actingAs($renter)->putJson("/api/bookings/{$booking->id}/cancel");

    $response->assertStatus(200);
    $this->assertDatabaseHas('bookings', ['id' => $booking->id, 'status' => 'cancelled']);
  }

  public function test_user_can_view_own_bookings()
  {
    $renter = User::factory()->create();
    $renter->roles()->attach(3);

    Booking::factory()->create(['user_id' => $renter->id]);
    Booking::factory()->create(['user_id' => $renter->id]);

    $response = $this->actingAs($renter)->getJson("/api/users/{$renter->id}/bookings");

    $response->assertStatus(200)
      ->assertJsonCount(2, 'data');
  }
}
