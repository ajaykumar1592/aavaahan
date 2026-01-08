<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\VehicleController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

Route::prefix('vehicles')->name('vehicles.')->group(function () {
  Route::get('/', [VehicleController::class, 'index'])->name('index');
  Route::get('/search', [VehicleController::class, 'search'])->name('search');
  Route::get('/{vehicle}', [VehicleController::class, 'show'])->name('show');
  Route::get('/{id}/availability', [VehicleController::class, 'checkAvailability'])->name('availability');
});

Route::get('/how-it-works', [PageController::class, 'howItWorks'])->name('how-it-works');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');
Route::get('/faq', [PageController::class, 'faq'])->name('faq');
Route::get('/terms', [PageController::class, 'terms'])->name('terms');

/*
|--------------------------------------------------------------------------
| Protected Routes (Requires Auth)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'verified'])->group(function () {

  // Common Dashboard Redirect
  Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

  // Profile Management
  Route::prefix('profile')->name('profile.')->group(function () {
    Route::get('/', [ProfileController::class, 'edit'])->name('edit');
    Route::patch('/', [ProfileController::class, 'update'])->name('update');
    Route::delete('/', [ProfileController::class, 'destroy'])->name('destroy');
  });

  /**
   * Role-Specific Routes
   * Required from separate files for better maintainability
   */
  require __DIR__ . '/renter.php';
  require __DIR__ . '/owner.php';
  require __DIR__ . '/admin.php';
});

/*
|--------------------------------------------------------------------------
| Authentication Routes (Handled by auth.php)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Fallback Route
|--------------------------------------------------------------------------
*/
Route::fallback(function () {
  return response()->view('errors.404', [], 404);
});
