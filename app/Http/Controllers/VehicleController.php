<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use App\Models\Booking;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
  /**
   * Display the vehicles listing page with filters.
   */
  public function index(Request $request)
  {
    $query = Vehicle::query()->where('is_available', true)->where('status', 'active');

    // Advanced Filtering
    if ($request->filled('location')) {
      $query->where('location', 'like', '%' . $request->location . '%');
    }

    if ($request->filled('price_min')) {
      $query->where('daily_rate', '>=', $request->price_min);
    }
    if ($request->filled('price_max')) {
      $query->where('daily_rate', '<=', $request->price_max);
    }

    if ($request->filled('types')) {
      $query->whereIn('type', (array) $request->types);
    }

    if ($request->filled('fuels')) {
      $query->whereIn('fuel_type', (array) $request->fuels);
    }

    if ($request->filled('transmissions')) {
      $query->whereIn('transmission', (array) $request->transmissions);
    }

    if ($request->filled('features')) {
      $features = (array) $request->features;
      $query->whereHas('features', function ($q) use ($features) {
        $q->whereIn('name', $features);
      });
    }

    // Sort Logic
    $sort = $request->get('sort', 'newest');
    switch ($sort) {
      case 'price_low':
        $query->orderBy('daily_rate', 'asc');
        break;
      case 'price_high':
        $query->orderBy('daily_rate', 'desc');
        break;
      case 'top_rated':
        $query->orderBy('rating', 'desc');
        break;
      default:
        $query->latest();
        break;
    }

    $vehicles = $query->withCount('reviews')->paginate(9)->withQueryString();

    // Save Search History in Session
    if ($request->filled('location') || $request->filled('types')) {
      $history = session()->get('search_history', []);
      $searchData = $request->only(['location', 'dates', 'types', 'price_min', 'price_max']);

      // Avoid duplicates
      $exists = false;
      foreach ($history as $item) {
        if ($item == $searchData) {
          $exists = true;
          break;
        }
      }

      if (!$exists) {
        array_unshift($history, $searchData);
        $history = array_slice($history, 0, 5); // Keep last 5
        session()->put('search_history', $history);
      }
    }

    // AJAX Response for async filtering
    if ($request->ajax()) {
      return response()->json([
        'html' => view('partials.vehicle-list', compact('vehicles'))->render(),
        'pagination' => (string) $vehicles->links(),
        'total' => $vehicles->total(),
      ]);
    }

    return view('vehicles', compact('vehicles'));
  }

  /**
   * Search vehicles based on location, dates, and type.
   */
  public function search(Request $request)
  {
    $query = Vehicle::query()->where('is_available', true)->where('status', 'active');

    if ($request->filled('location')) {
      $query->where('location', 'like', '%' . $request->location . '%');
    }

    if ($request->filled('types')) {
      $query->whereIn('type', (array) $request->types);
    }

    $vehicles = $query->withCount('reviews')->paginate(9)->withQueryString();

    return view('search-results', compact('vehicles'));
  }

  /**
   * Display vehicle details.
   */
  public function show($id)
  {
    $vehicle = Vehicle::with(['owner', 'reviews.user', 'images', 'features', 'brand', 'model'])
      ->withCount('reviews')
      ->findOrFail($id);

    // Increment view count (simple implementation, ideally throttled per user)
    $vehicle->increment('views');

    $similarVehicles = Vehicle::where('type', $vehicle->type)
      ->where('id', '!=', $vehicle->id)
      ->where('is_available', true)
      ->take(4)
      ->get();

    $ratingAvg = $vehicle->reviews()->avg('rating') ?: 4.8;
    $ratingCount = $vehicle->reviews_count;

    // Get availability for next 30 days
    $start = now();
    $end = now()->addDays(30);
    $bookedDates = Booking::where('vehicle_id', $id)
      ->where('status', '!=', 'cancelled')
      ->where('end_date', '>=', $start)
      ->where('start_date', '<=', $end)
      ->get(['start_date', 'end_date']);

    return view('vehicle-details', compact('vehicle', 'similarVehicles', 'ratingAvg', 'ratingCount', 'bookedDates'));
  }

  /**
   * Check vehicle availability via AJAX.
   */
  public function checkAvailability(Request $request, $id)
  {
    $request->validate(['dates' => 'required|string']);

    $dates = explode(' to ', $request->dates);
    if (count($dates) !== 2) {
      return response()->json(['available' => false, 'message' => 'Invalid date range']);
    }

    $startDate = $dates[0];
    $endDate = $dates[1];

    $isBooked = Booking::where('vehicle_id', $id)
      ->where('status', '!=', 'cancelled')
      ->where(function ($q) use ($startDate, $endDate) {
        $q->whereBetween('start_date', [$startDate, $endDate])
          ->orWhereBetween('end_date', [$startDate, $endDate])
          ->orWhere(function ($q2) use ($startDate, $endDate) {
            $q2->where('start_date', '<=', $startDate)
              ->where('end_date', '>=', $endDate);
          });
      })->exists();

    return response()->json([
      'available' => !$isBooked,
      'message' => $isBooked ? 'Vehicle is already booked for these dates.' : 'Vehicle available!'
    ]);
  }
}
