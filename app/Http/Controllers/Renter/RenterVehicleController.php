<?php

namespace App\Http\Controllers\Renter;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;

class RenterVehicleController extends RenterBaseController
{
  public function index(Request $request)
  {
    $query = Vehicle::available();

    if ($request->has('term')) {
      $query->where('title', 'like', "%{$request->term}%");
    }

    // Add more filters (brand, type, dates etc)

    $vehicles = $query->paginate(12);

    return view('renter.vehicles.search', compact('vehicles'));
  }

  public function show($id)
  {
    $vehicle = Vehicle::with(['images', 'features', 'owner'])->findOrFail($id);
    return view('renter.vehicles.show', compact('vehicle'));
  }

  public function checkAvailability(Request $request)
  {
    // AJAX availability check logic
    return response()->json(['available' => true]);
  }

  public function compare(Request $request)
  {
    $ids = $request->input('ids', []);
    $vehicles = Vehicle::whereIn('id', $ids)->get();
    return view('renter.vehicles.compare', compact('vehicles'));
  }

  public function favorites()
  {
    // Standard user->favorites() relationship
    // $vehicles = Auth::user()->favorites()->paginate(10);
    $vehicles = [];
    return view('renter.vehicles.favorites', compact('vehicles'));
  }

  public function toggleFavorite($id)
  {
    // Auth::user()->favorites()->toggle($id);
    return back()->with('success', 'Favorites updated.');
  }
}
