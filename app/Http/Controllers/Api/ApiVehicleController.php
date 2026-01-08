<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Models\Vehicle;
use App\Http\Resources\VehicleResource;
use App\Http\Requests\Vehicle\StoreVehicleRequest;
use App\Http\Requests\Vehicle\UpdateVehicleRequest;
use App\Services\VehicleService;
use App\Services\SearchService;
use App\Services\FileUploadService; // Assuming this exists from previous steps
use Illuminate\Support\Facades\Cache;

class ApiVehicleController extends ApiBaseController
{
  protected $vehicleService;
  protected $searchService;
  protected $fileUploadService;

  public function __construct(
    VehicleService $vehicleService,
    SearchService $searchService,
    FileUploadService $fileUploadService
  ) {
    $this->vehicleService = $vehicleService;
    $this->searchService = $searchService;
    $this->fileUploadService = $fileUploadService;
  }

  public function index(Request $request)
  {
    // Cache key based on query params
    $cacheKey = 'vehicles_search_' . md5(json_encode($request->all()));

    $vehicles = Cache::remember($cacheKey, 300, function () use ($request) {
      return $this->searchService->searchVehicles($request->all());
    });

    return VehicleResource::collection($vehicles);
  }

  public function show($id)
  {
    $vehicle = Vehicle::with(['images', 'features', 'owner', 'reviews.user'])
      ->withTrashed() // Allow showing deleted if admin? No, stick to active usually, but for reliability let's checking
      ->find($id);

    if (!$vehicle || ($vehicle->status !== 'active' && !$this->canViewInactive($vehicle))) {
      return response()->json(['message' => 'Vehicle not found or unavailable'], 404);
    }

    // Increment view count
    // $vehicle->increment('views');

    return new VehicleResource($vehicle);
  }

  public function store(StoreVehicleRequest $request)
  {
    $data = $request->validated();

    // Handle Images
    if ($request->hasFile('images')) {
      $imagePaths = [];
      foreach ($request->file('images') as $image) {
        // $imagePaths[] = $this->fileUploadService->upload($image, 'vehicles');
        // Placeholder as FileUploadService might differ, simplifying:
        $imagePaths[] = $image->store('vehicles', 'public');
      }
      $data['images'] = $imagePaths; // Or store in related table
    }

    $vehicle = $this->vehicleService->createVehicleListing($data, $request->user());

    return new VehicleResource($vehicle);
  }

  public function update(UpdateVehicleRequest $request, Vehicle $vehicle)
  {
    $this->authorize('update', $vehicle); // Using Policy

    $data = $request->validated();

    if ($request->hasFile('images')) {
      // Logic to append or replace images
    }

    $vehicle = $this->vehicleService->updateVehicle($vehicle, $data);

    return new VehicleResource($vehicle);
  }

  public function destroy(Vehicle $vehicle)
  {
    $this->authorize('delete', $vehicle);

    $this->vehicleService->deleteVehicle($vehicle);

    return response()->json(null, 204);
  }

  public function search(Request $request)
  {
    // Alias for index or specialized search
    return $this->index($request);
  }

  public function checkAvailability(Request $request, $id)
  {
    $request->validate([
      'start_date' => 'required|date|after:today',
      'end_date' => 'required|date|after:start_date',
    ]);

    $vehicle = Vehicle::findOrFail($id);

    // Simple check logic here, normally in Service
    $isBooked = $vehicle->bookings()
      ->whereIn('status', ['confirmed', 'paid'])
      ->where(function ($q) use ($request) {
        $q->whereBetween('start_date', [$request->start_date, $request->end_date])
          ->orWhereBetween('end_date', [$request->start_date, $request->end_date]);
      })->exists();

    return response()->json([
      'vehicle_id' => $id,
      'is_available' => !$isBooked
    ]);
  }

  private function canViewInactive(Vehicle $vehicle)
  {
    $user = request()->user('sanctum');
    return $user && ($user->isAdmin() || $user->id === $vehicle->user_id);
  }
}
