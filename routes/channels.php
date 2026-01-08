<?php

use Illuminate\Support\Facades\Broadcast;
use App\Models\Booking;

/*
|--------------------------------------------------------------------------
| Broadcast Channels
|--------------------------------------------------------------------------
|
| Here you may register all of the event broadcasting channels that your
| application supports. The given channel authorization callbacks are
| used to check if an authenticated user can listen to the channel.
|
*/

Broadcast::channel('App.Models.User.{id}', function ($user, $id) {
  return (int) $user->id === (int) $id;
});

Broadcast::channel('booking.{bookingId}', function ($user, $bookingId) {
  $booking = Booking::find($bookingId);
  if (!$booking) {
    return false;
  }

  // Allow if user is admin, owner of vehicle, renter, or assigned driver
  return $user->isAdmin() ||
    $user->id === $booking->user_id ||
    $user->id === $booking->vehicle->user_id ||
    $user->id === $booking->driver_id;
});

Broadcast::channel('chat.{userId}', function ($user, $userId) {
  // Only the user themselves can listen to their private chat channel
  return (int) $user->id === (int) $userId;
});

Broadcast::channel('vehicle.{vehicleId}', function ($user, $vehicleId) {
  // Public channel, but presence might restrict
  return true;
});
