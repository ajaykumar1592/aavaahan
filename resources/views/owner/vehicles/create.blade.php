@extends('layouts.owner')

@section('title', 'Add New Vehicle')

@section('content')
  <div class="row">
    <div class="col-md-12">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">List New Vehicle</h5>
          <small class="text-muted float-end">Step-by-step wizard</small>
        </div>
        <div class="card-body">
          <form action="{{ route('owner.vehicles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="row g-3">
              <!-- Basic Info -->
              <div class="col-md-6">
                <label class="form-label">Vehicle Title</label>
                <input type="text" class="form-control" name="title" placeholder="e.g. Luxury Sedan for Weddings"
                  required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Type</label>
                <select class="form-select" name="type" required>
                  <option value="sedan">Sedan</option>
                  <option value="suv">SUV</option>
                  <option value="luxury">Luxury</option>
                  <option value="bike">Bike</option>
                  <option value="van">Van/Bus</option>
                </select>
              </div>

              <!-- Brand/Model (Simplified for now, ideally dynamic select) -->
              <div class="col-md-6">
                <label class="form-label">Brand ID</label>
                <input type="number" class="form-control" name="brand" placeholder="Brand ID (e.g. 1)" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Model ID</label>
                <input type="number" class="form-control" name="model" placeholder="Model ID (e.g. 1)" required>
              </div>

              <div class="col-md-6">
                <label class="form-label">Daily Rate (₹)</label>
                <input type="number" class="form-control" name="daily_rate" placeholder="2500" required>
              </div>
              <div class="col-md-6">
                <label class="form-label">Plate Number</label>
                <input type="text" class="form-control" name="plate_number" placeholder="KA-05-AB-1234" required>
              </div>

              <div class="col-12">
                <label class="form-label">Description</label>
                <textarea class="form-control" name="description" rows="3" required></textarea>
              </div>

              <div class="col-12">
                <label class="form-label">Primary Image</label>
                <input type="file" class="form-control" name="image" accept="image/*">
              </div>
            </div>

            <div class="mt-4">
              <button type="submit" class="btn btn-primary me-2">Submit Listing</button>
              <button type="reset" class="btn btn-outline-secondary">Reset</button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
