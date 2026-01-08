<?php

namespace App\Http\Controllers\Owner;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Driver;

class OwnerDriverController extends OwnerBaseController
{
  public function index()
  {
    $drivers = Driver::where('owner_id', Auth::id())->paginate(10);
    return view('owner.drivers.index', compact('drivers'));
  }

  public function create()
  {
    return view('owner.drivers.create');
  }

  public function show($id)
  {
    $driver = Driver::where('owner_id', Auth::id())->findOrFail($id);
    return view('owner.drivers.show', compact('driver'));
  }

  public function edit($id)
  {
    $driver = Driver::where('owner_id', Auth::id())->findOrFail($id);
    return view('owner.drivers.edit', compact('driver'));
  }

  public function update(Request $request, $id)
  {
    $driver = Driver::where('owner_id', Auth::id())->findOrFail($id);

    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'license_number' => 'required|string|unique:drivers,license_number,' . $id,
      'phone' => 'required|string',
      'experience_years' => 'nullable|integer',
      'daily_rate' => 'nullable|numeric',
      'status' => 'required|string|in:active,busy,offline',
      'bio' => 'nullable|string',
    ]);

    $driver->update($validated);

    return redirect()->route('owner.drivers.index')->with('success', 'Driver updated successfully.');
  }

  public function destroy($id)
  {
    $driver = Driver::where('owner_id', Auth::id())->findOrFail($id);
    $driver->delete();

    return redirect()->route('owner.drivers.index')->with('success', 'Driver deleted successfully.');
  }

  public function store(Request $request)
  {
    $validated = $request->validate([
      'name' => 'required|string|max:255',
      'license_number' => 'required|string|unique:drivers',
      'phone' => 'required|string',
      'experience_years' => 'nullable|integer',
      'daily_rate' => 'nullable|numeric',
      'bio' => 'nullable|string',
    ]);

    $driver = new Driver($validated);
    $driver->owner_id = Auth::id();
    $driver->save();

    return redirect()->route('owner.drivers.index')->with('success', 'Driver added successfully.');
  }

  public function schedule($id)
  {
    return view('owner.drivers.schedule'); // pass driver
  }

  public function documents($id)
  {
    return view('owner.drivers.documents'); // pass driver
  }

  public function availability($id)
  {
    return view('owner.drivers.availability'); // pass driver
  }
}
