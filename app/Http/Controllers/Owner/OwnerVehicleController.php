<?php

namespace App\Http\Controllers\Owner;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class OwnerVehicleController extends OwnerBaseController
{
  public function index()
  {
    $vehicles = Auth::user()->vehicles()->latest()->paginate(10);
    return view('owner.vehicles.index', compact('vehicles'));
  }

  public function create()
  {
    return view('owner.vehicles.create');
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'title' => 'required|string|max:255',
      'type' => 'required|string',
      'brand' => 'required|integer', // assuming ID
      'model' => 'required|integer', // assuming ID
      'daily_rate' => 'required|numeric',
      'description' => 'required|string',
      'image' => 'nullable|image|max:2048',
    ]);

    $vehicle = new Vehicle($validated);
    $vehicle->user_id = Auth::id();
    $vehicle->slug = Str::slug($validated['title']) . '-' . uniqid();
    $vehicle->vehicle_brand_id = $request->brand;
    $vehicle->vehicle_model_id = $request->model;
    $vehicle->status = 'pending'; // Require approval

    $vehicle->save();

    if ($request->hasFile('image')) {
      $path = handle_file_upload($request->file('image'), 'vehicles');
      if ($path) {
        $vehicle->images()->create(['url' => $path, 'is_featured' => true]);
      }
    }

    return redirect()->route('owner.vehicles.index')->with('success', 'Vehicle added successfully!');
  }

  public function edit($id)
  {
    $vehicle = Auth::user()->vehicles()->findOrFail($id);
    return view('owner.vehicles.edit', compact('vehicle'));
  }

  public function update(Request $request, $id)
  {
    $vehicle = Auth::user()->vehicles()->findOrFail($id);

    $validated = $request->validate([
      'title' => 'required|string|max:255',
      'daily_rate' => 'required|numeric',
      'description' => 'required|string',
    ]);

    $vehicle->update($validated);

    return redirect()->route('owner.vehicles.index')->with('success', 'Vehicle updated successfully.');
  }

  public function destroy($id)
  {
    $vehicle = Auth::user()->vehicles()->findOrFail($id);
    $vehicle->delete();

    return redirect()->route('owner.vehicles.index')->with('success', 'Vehicle deleted successfully.');
  }

  public function updateAvailability($id)
  {
    $vehicle = Auth::user()->vehicles()->findOrFail($id);
    return view('owner.vehicles.availability', compact('vehicle'));
  }

  public function updateRates(Request $request, $id)
  {
    $vehicle = Auth::user()->vehicles()->findOrFail($id);

    $validated = $request->validate([
      'daily_rate' => 'required|numeric',
      'hourly_rate' => 'nullable|numeric',
    ]);

    $vehicle->update($validated);

    return back()->with('success', 'Rates updated.');
  }

  public function documents(Request $request, $id)
  {
    $vehicle = Auth::user()->vehicles()->findOrFail($id);

    if ($request->isMethod('post')) {
      $request->validate(['document' => 'required|file|mimes:pdf,jpg,png']);

      // Logic to save vehicle document
      // VehicleDocument::create([...]);

      return back()->with('success', 'Document uploaded.');
    }

    return view('owner.vehicles.documents', compact('vehicle'));
  }
}
