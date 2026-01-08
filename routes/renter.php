<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Renter\RenterDashboardController;
use App\Http\Controllers\Renter\RenterBookingController;
use App\Http\Controllers\Renter\RenterVehicleController;
use App\Http\Controllers\Renter\RenterPaymentController;
use App\Http\Controllers\Renter\RenterProfileController;

/**
 * Renter Routes
 * Protected by Auth, Role:Renter, and Phone Verification
 */
Route::middleware(['auth', 'role:renter', 'verified.phone'])->prefix('renter')->name('renter.')->group(function () {

  // Dashboard
  Route::get('/dashboard', [RenterDashboardController::class, 'index'])->name('dashboard');

  // Vehicle Selection & Viewing
  Route::get('/select-vehicle/{id}', [RenterBookingController::class, 'selectVehicle'])->name('bookings.select');
  Route::get('vehicles', [RenterVehicleController::class, 'index'])->name('vehicles.index');
  Route::get('vehicles/{vehicle}', [RenterVehicleController::class, 'show'])->name('vehicles.show');
  Route::post('vehicles/{vehicle}/favorite', [RenterVehicleController::class, 'toggleFavorite'])->name('vehicles.favorite');

  // Booking Flow
  Route::prefix('bookings')->name('bookings.')->group(function () {
    Route::get('/', [RenterBookingController::class, 'index'])->name('index');

    // Step 1: Create
    Route::get('/create/{vehicle_id?}', [RenterBookingController::class, 'create'])->name('create');
    Route::post('/store', [RenterBookingController::class, 'store'])->name('store');

    // Step 2: Driver Selection (Flow Protected)
    Route::middleware('booking.in.progress:driver')->group(function () {
      Route::get('/{id}/select-driver', [RenterBookingController::class, 'selectDriver'])->name('select-driver');
      Route::post('/{id}/assign-driver', [RenterBookingController::class, 'assignDriver'])->name('assign-driver');
    });

    // Step 3: Payment (Flow Protected)
    Route::middleware('booking.in.progress:payment')->group(function () {
      Route::get('/{id}/payment', [RenterBookingController::class, 'payment'])->name('payment');
      Route::get('/{id}/checkout', [RenterPaymentController::class, 'create'])->name('checkout');
      Route::post('/{id}/process', [RenterPaymentController::class, 'process'])->name('process');
    });

    // Step 4: Confirmation (Flow Protected)
    Route::middleware('booking.in.progress:confirm')->group(function () {
      Route::get('/{id}/confirmation', [RenterBookingController::class, 'confirmation'])->name('confirmation');
    });

    // General Resource Management (Access Controlled)
    Route::middleware('booking.access')->group(function () {
      Route::get('/{id}', [RenterBookingController::class, 'show'])->name('show');
      Route::post('/{id}/cancel', [RenterBookingController::class, 'cancel'])->name('cancel');
      Route::get('/{id}/modify', [RenterBookingController::class, 'edit'])->name('edit');
      Route::patch('/{id}/update', [RenterBookingController::class, 'update'])->name('update');
      Route::get('/{id}/review', [RenterBookingController::class, 'review'])->name('review');
      Route::post('/{id}/rate', [RenterBookingController::class, 'rate'])->name('rate');
      Route::get('/{id}/invoice', [RenterBookingController::class, 'invoice'])->name('invoice');
    });
  });

  // Payments & Wallet
  Route::prefix('payments')->name('payments.')->group(function () {
    Route::get('/', [RenterPaymentController::class, 'index'])->name('index');
    Route::post('/wallet/add', [RenterPaymentController::class, 'addToWallet'])->name('wallet.add');
    Route::post('/refund/request', [RenterPaymentController::class, 'requestRefund'])->name('refund.request');
  });

  // Profile Management
  Route::prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [RenterProfileController::class, 'index'])->name('index');
    Route::post('/documents', [RenterProfileController::class, 'uploadDocuments'])->name('documents');
  });
});
