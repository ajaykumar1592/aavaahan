<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApiAuthController;
use App\Http\Controllers\Api\ApiVehicleController;
use App\Http\Controllers\Api\ApiBookingController;
use App\Http\Controllers\Api\ApiPaymentController;
use App\Http\Controllers\Api\ApiUserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

// Auth
Route::post('/register', [ApiAuthController::class, 'register']);
Route::post('/login', [ApiAuthController::class, 'login']);
Route::post('/forgot-password', [ApiAuthController::class, 'forgotPassword']);
Route::post('/reset-password', [ApiAuthController::class, 'resetPassword']);

// Public
Route::get('/vehicles', [ApiVehicleController::class, 'index']);
Route::get('/vehicles/search', [ApiVehicleController::class, 'search']);
Route::get('/vehicles/{vehicle}', [ApiVehicleController::class, 'show']);
Route::get('/vehicles/{vehicle}/availability', [ApiVehicleController::class, 'checkAvailability']);

Route::middleware('auth:sanctum')->group(function () {
  // Auth User
  Route::post('/logout', [ApiAuthController::class, 'logout']);
  Route::get('/me', [ApiAuthController::class, 'me']);

  // User Profile
  Route::put('/profile', [ApiUserController::class, 'updateProfile']);
  Route::post('/profile/documents', [ApiUserController::class, 'uploadDocuments']);

  // Bookings
  Route::apiResource('bookings', ApiBookingController::class);
  Route::post('bookings/{booking}/cancel', [ApiBookingController::class, 'cancel']);
  Route::get('bookings/{booking}/price', [ApiBookingController::class, 'calculatePrice']);

  // Payments
  Route::post('payments/intent', [ApiPaymentController::class, 'createIntent']);
  Route::post('payments/confirm', [ApiPaymentController::class, 'confirmPayment']);
  Route::get('payments/history', [ApiPaymentController::class, 'history']);

  // Chat
  Route::post('/chat/messages', [\App\Http\Controllers\Api\ApiChatController::class, 'sendMessage']);
  Route::get('/chat/conversations', [\App\Http\Controllers\Api\ApiChatController::class, 'getConversations']);
  Route::get('/chat/messages/{userId}', [\App\Http\Controllers\Api\ApiChatController::class, 'getMessages']);
});
