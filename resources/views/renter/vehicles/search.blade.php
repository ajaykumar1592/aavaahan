@extends('layouts.renter')

@section('title', 'Search Vehicles')

@section('content')
  <div class="row">
    <!-- Filters Sidebar -->
    <div class="col-lg-3 mb-4">
      <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Filters</h5>
          <a href="{{ route('renter.vehicles.index') }}" class="small">Reset</a>
        </div>
        <div class="card-body">
          <form action="{{ route('renter.vehicles.index') }}" method="GET">
            <div class="mb-3">
              <label class="form-label">Search</label>
              <div class="input-group">
                <span class="input-group-text"><i class="bx bx-search"></i></span>
                <input type="text" class="form-control" name="term" placeholder="Brand, Model..."
                  value="{{ request('term') }}">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Price Range (₹/Day)</label>
              <div class="d-flex align-items-center gap-2">
                <input type="number" class="form-control" name="min_price" placeholder="Min"
                  value="{{ request('min_price') }}">
                <span>-</span>
                <input type="number" class="form-control" name="max_price" placeholder="Max"
                  value="{{ request('max_price') }}">
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label">Vehicle Type</label>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="type[]" value="sedan" id="typeSedan">
                <label class="form-check-label" for="typeSedan">Sedan</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="type[]" value="suv" id="typeSUV">
                <label class="form-check-label" for="typeSUV">SUV</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="type[]" value="luxury" id="typeLuxury">
                <label class="form-check-label" for="typeLuxury">Luxury</label>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" name="type[]" value="bike" id="typeBike">
                <label class="form-check-label" for="typeBike">Bike</label>
              </div>
            </div>

            <button type="submit" class="btn btn-primary w-100">Apply Filters</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Results -->
    <div class="col-lg-9">
      <div class="d-flex justify-content-between align-items-center mb-3">
        <h5 class="mb-0">{{ $vehicles->total() }} Vehicles Found</h5>
        <div class="btn-group">
          <button type="button" class="btn btn-outline-secondary active"><i class="bx bx-list-ul"></i> List</button>
          <button type="button" class="btn btn-outline-secondary"><i class="bx bx-map"></i> Map</button>
        </div>
      </div>

      <div class="row g-3">
        @forelse($vehicles as $vehicle)
          <div class="col-md-6 col-lg-4">
            @include('components.vehicle-card', ['vehicle' => $vehicle])
            <div class="mt-2">
              <div class="d-grid gap-2">
                <a href="{{ route('renter.bookings.create', ['vehicle_id' => $vehicle->id]) }}"
                  class="btn btn-primary">Book Now</a>
                <button class="btn btn-outline-secondary btn-sm">Add to Compare</button>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12 py-5 text-center">
            <img src="{{ asset('assets/img/illustrations/empty.png') }}" alt="No results" width="200" class="mb-3">
            <h4>No vehicles found matching your criteria.</h4>
            <p class="text-muted">Try adjusting your filters or search term.</p>
          </div>
        @endforelse
      </div>

      <div class="mt-4">
        {{ $vehicles->links() }}
      </div>
    </div>
  </div>
@endsection
