<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Owner\OwnerDashboardController;
use App\Http\Controllers\Owner\OwnerVehicleController;
use App\Http\Controllers\Owner\OwnerBookingController;
use App\Http\Controllers\Owner\OwnerFinanceController;
use App\Http\Controllers\Owner\OwnerDriverController;

/**
 * Owner Routes
 * Protected by Auth, Role:Owner, and Phone Verification
 */
Route::middleware(['auth', 'role:owner', 'verified.phone'])->prefix('owner')->name('owner.')->group(function () {

  // Dashboard
  Route::get('/dashboard', [OwnerDashboardController::class, 'index'])->name('dashboard');
  Route::get('/earnings-chart', [OwnerDashboardController::class, 'earningsChart'])->name('earnings.chart');

  // Vehicle Management
  Route::prefix('vehicles')->name('vehicles.')->group(function () {
    Route::get('/', [OwnerVehicleController::class, 'index'])->name('index');
    Route::get('/create', [OwnerVehicleController::class, 'create'])->name('create');
    Route::post('/', [OwnerVehicleController::class, 'store'])->name('store');

    Route::middleware('vehicle.owner')->group(function () {
      Route::get('/{id}/edit', [OwnerVehicleController::class, 'edit'])->name('edit');
      Route::patch('/{id}', [OwnerVehicleController::class, 'update'])->name('update');
      Route::delete('/{id}', [OwnerVehicleController::class, 'destroy'])->name('destroy');
      Route::post('/{vehicle}/availability', [OwnerVehicleController::class, 'updateAvailability'])->name('availability');
      Route::post('/{vehicle}/documents', [OwnerVehicleController::class, 'uploadDocuments'])->name('documents');
    });
  });

  // Booking Management
  Route::prefix('bookings')->name('bookings.')->group(function () {
    Route::get('/', [OwnerBookingController::class, 'index'])->name('index');
    Route::get('/requests', [OwnerBookingController::class, 'requests'])->name('requests');

    Route::middleware('booking.access')->group(function () {
      Route::get('/{id}', [OwnerBookingController::class, 'show'])->name('show');
      Route::post('/{booking}/accept', [OwnerBookingController::class, 'accept'])->name('accept');
      Route::post('/{booking}/reject', [OwnerBookingController::class, 'reject'])->name('reject');
      Route::post('/{booking}/assign-driver', [OwnerBookingController::class, 'assignDriver'])->name('assign-driver');
    });
  });

  // Finance & Earnings
  Route::prefix('finance')->name('finance.')->group(function () {
    Route::get('/', [OwnerFinanceController::class, 'index'])->name('index');
    Route::post('/payout-request', [OwnerFinanceController::class, 'requestPayout'])->name('request-payout');
    Route::post('/bank-details', [OwnerFinanceController::class, 'updateBankDetails'])->name('bank-details');
    Route::get('/tax-documents', [OwnerFinanceController::class, 'taxDocuments'])->name('tax-documents');
  });

  // Driver Management
  Route::prefix('drivers')->name('drivers.')->group(function () {
    Route::get('/{id}/schedule', [OwnerDriverController::class, 'schedule'])->name('schedule');
    Route::get('/{id}/documents', [OwnerDriverController::class, 'documents'])->name('documents');
    Route::get('/{id}/availability', [OwnerDriverController::class, 'availability'])->name('availability');
  });
  Route::resource('drivers', OwnerDriverController::class);
});
