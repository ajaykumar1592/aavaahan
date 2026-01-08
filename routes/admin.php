<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminVehicleController;
use App\Http\Controllers\Admin\AdminBookingController;
use App\Http\Controllers\Admin\AdminFinanceController;
use App\Http\Controllers\Admin\AdminSettingsController;

/**
 * Admin Routes
 * Protected by Auth and Role:Admin
 */
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

  // Dashboard & Activity
  Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');
  Route::get('/activity', [AdminDashboardController::class, 'activity'])->name('activity');

  // User Management
  Route::prefix('users')->name('users.')->group(function () {
    Route::get('/', [AdminUserController::class, 'index'])->name('index');
    Route::get('/{id}', [AdminUserController::class, 'show'])->name('show');
    Route::get('/{id}/edit', [AdminUserController::class, 'edit'])->name('edit');
    Route::patch('/{id}', [AdminUserController::class, 'update'])->name('update');
    Route::patch('/{id}/status', [AdminUserController::class, 'updateStatus'])->name('status');
    Route::post('/{id}/change-status', [AdminUserController::class, 'updateStatus'])->name('changeStatus');
    Route::post('/{user}/verify', [AdminUserController::class, 'verifyDocuments'])->name('verify');
    Route::post('/{user}/suspend', [AdminUserController::class, 'suspend'])->name('suspend');
    Route::get('/{id}/impersonate', [AdminUserController::class, 'impersonate'])->name('impersonate');
  });

  // Vehicle Management & Approvals
  Route::prefix('vehicles')->name('vehicles.')->group(function () {
    Route::get('/', [AdminVehicleController::class, 'index'])->name('index');
    Route::get('/approvals', [AdminVehicleController::class, 'approvals'])->name('approvals');
    Route::post('/{vehicle}/approve', [AdminVehicleController::class, 'approve'])->name('approve');
    Route::post('/{vehicle}/reject', [AdminVehicleController::class, 'reject'])->name('reject');
    Route::post('/{vehicle}/feature', [AdminVehicleController::class, 'feature'])->name('feature');
    Route::delete('/{id}', [AdminVehicleController::class, 'destroy'])->name('destroy');
  });

  // Booking Management
  Route::prefix('bookings')->name('bookings.')->group(function () {
    Route::get('/', [AdminBookingController::class, 'index'])->name('index');
    Route::get('/{id}', [AdminBookingController::class, 'show'])->name('show');
    Route::post('/{booking}/cancel', [AdminBookingController::class, 'cancel'])->name('cancel');
  });

  // Finance Management
  Route::prefix('finance')->name('finance.')->group(function () {
    Route::get('/', [AdminFinanceController::class, 'index'])->name('index');
    Route::get('/payouts', [AdminFinanceController::class, 'payouts'])->name('payouts');
    Route::post('/process-payout', [AdminFinanceController::class, 'processPayout'])->name('payout');
    Route::post('/process-refund', [AdminFinanceController::class, 'processRefund'])->name('refund');
  });

  // System Settings
  Route::prefix('settings')->name('settings.')->group(function () {
    Route::get('/', [AdminSettingsController::class, 'index'])->name('index');
    Route::post('/', [AdminSettingsController::class, 'update'])->name('update');
  });
});
