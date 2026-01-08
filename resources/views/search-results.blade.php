@extends('layouts.guest')

@section('title', 'Search Results')

@section('content')
  <div class="container py-5">
    <div class="row mb-4">
      <div class="col-md-8">
        <h2 class="fw-bold">Search Results</h2>
        <p class="text-muted">Available vehicles matching your criteria</p>
      </div>
      <div class="col-md-4 text-end">
        <div class="dropdown">
          <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
            Sort by: Recommended
          </button>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="#">Price: Low to High</a></li>
            <li><a class="dropdown-item" href="#">Price: High to Low</a></li>
            <li><a class="dropdown-item" href="#">Top Rated</a></li>
          </ul>
        </div>
      </div>
    </div>

    <div class="row g-4">
      @forelse($vehicles as $vehicle)
        <div class="col-lg-4 col-md-6">
          <!-- Inline version of card for Search Results with "Select" button -->
          <div class="card h-100 border-0 shadow-sm rounded-4 overflow-hidden position-relative">
            <img src="{{ $vehicle->thumbnail_url ?? 'https://placehold.co/600x400' }}" class="card-img-top"
              style="height: 200px; object-fit: cover;">
            <div class="card-body">
              <h5 class="fw-bold mb-1">{{ $vehicle->title }}</h5>
              <div class="small text-muted mb-3"><i class="bx bx-map-pin me-1"></i>{{ $vehicle->location }}</div>

              <div class="d-flex justify-content-between align-items-center">
                <div class="fw-bold text-primary fs-5">₹{{ number_format((float) $vehicle->daily_rate) }}/day</div>
                <a href="{{ route('renter.bookings.select', $vehicle->id) }}"
                  class="btn btn-primary px-4 rounded-3 shadow-sm">Select</a>
              </div>
            </div>
          </div>
        </div>
      @empty
        <div class="col-12 text-center py-5">
          <i class="bx bx-search-alt-2 display-1 text-muted opacity-25 mb-3"></i>
          <h4>No vehicles found for your search.</h4>
          <p class="text-muted">Try adjusting your filters or search area.</p>
          <a href="{{ route('home') }}" class="btn btn-primary rounded-pill px-4 mt-2">Back to Home</a>
        </div>
      @endforelse
    </div>

    <div class="mt-5">
      {{ $vehicles->links() }}
    </div>
  </div>
@endsection
