<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Vehicle;

class AdminVehicleController extends AdminBaseController
{
  public function approvals()
  {
    $vehicles = Vehicle::where('status', 'pending')->with('owner')->latest()->paginate(15);
    return view('admin.vehicles.approvals', compact('vehicles'));
  }

  public function index(Request $request)
  {
    $query = Vehicle::with('owner');

    if ($request->has('search')) {
      $query->where('title', 'like', "%{$request->search}%");
    }

    if ($request->has('status')) {
      $query->where('status', $request->status);
    }

    $vehicles = $query->latest()->paginate(15);

    return view('admin.vehicles.index', compact('vehicles'));
  }

  public function show($id)
  {
    $vehicle = Vehicle::with(['owner', 'bookings', 'images'])->findOrFail($id);
    return view('admin.vehicles.show', compact('vehicle'));
  }

  public function approve($id)
  {
    $vehicle = Vehicle::findOrFail($id);
    $vehicle->update(['status' => 'active']); // Assuming 'active' means approved

    return back()->with('success', 'Vehicle approved successfully.');
  }

  public function reject(Request $request, $id)
  {
    $vehicle = Vehicle::findOrFail($id);
    $vehicle->update([
      'status' => 'rejected',
      'rejection_reason' => $request->input('reason', 'Does not meet criteria') // Assuming column exists or use JSON metadata
    ]);

    return back()->with('success', 'Vehicle rejected.');
  }

  public function feature($id)
  {
    $vehicle = Vehicle::findOrFail($id);
    $vehicle->update(['is_featured' => !$vehicle->is_featured]);

    return back()->with('success', $vehicle->is_featured ? 'Vehicle featured.' : 'Vehicle removed from featured.');
  }

  public function destroy($id)
  {
    $vehicle = Vehicle::findOrFail($id);
    $vehicle->delete();

    return redirect()->route('admin.vehicles.index')->with('success', 'Vehicle deleted.');
  }

  public function reports()
  {
    // Assuming a Report model or relationship exists, e.g. VehicleReport
    // $reports = VehicleReport::with('vehicle')->paginate(15);
    $reports = [];

    return view('admin.vehicles.reports', compact('reports'));
  }
}
