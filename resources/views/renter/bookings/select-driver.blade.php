@extends('layouts.guest')

@section('title', 'Select Your Driver')

@section('content')
  <div class="container py-5">
    <div class="d-flex justify-content-between align-items-center mb-4">
      <div>
        <h2 class="fw-bold mb-1">Choose a Professional Driver</h2>
        <p class="text-muted">Select from our top-rated partners for a comfortable journey.</p>
      </div>
      <div class="text-end">
        <div class="small text-muted">Booking Reference</div>
        <div class="fw-bold text-primary">#BK-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</div>
      </div>
    </div>

    <div class="row g-4">
      @foreach ($drivers as $driver)
        <div class="col-lg-3 col-md-6">
          <div class="card border-0 shadow-sm rounded-4 overflow-hidden h-100">
            <div class="position-relative">
              <img
                src="{{ $driver->photo_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($driver->name) . '&size=300&background=random' }}"
                class="card-img-top" alt="{{ $driver->name }}" style="height: 250px; object-fit: cover;">
              <div class="position-absolute bottom-0 start-0 w-100 p-3 bg-gradient-dark text-white">
                <h6 class="mb-0 fw-bold">{{ $driver->name }}</h6>
                <div class="small opacity-75">{{ $driver->experience_years }} years experience</div>
              </div>
            </div>
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <div class="text-warning fw-bold">
                  <i class="bx bxs-star me-1"></i>{{ number_format($driver->rating, 1) }}
                </div>
                <div class="small fw-bold">₹{{ number_format($driver->daily_rate) }}/day</div>
              </div>

              <p class="extra-small text-muted mb-3 line-clamp-2">{{ $driver->bio }}</p>

              <div class="mb-3">
                @foreach ($driver->languages as $lang)
                  <span class="badge bg-light text-dark extra-small rounded-pill">{{ $lang }}</span>
                @endforeach
              </div>

              <form action="{{ route('renter.bookings.assign-driver', $booking->id) }}" method="POST">
                @csrf
                <input type="hidden" name="driver_id" value="{{ $driver->id }}">
                <button type="submit" class="btn btn-primary w-100 rounded-3 fw-bold">Select This Driver</button>
              </form>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    <div class="mt-5 text-center">
      <a href="{{ route('renter.bookings.payment', $booking->id) }}" class="text-decoration-none text-muted small">
        <i class="bx bx-skip-next me-1"></i> Skip for now, let us assign a top-rated driver
      </a>
    </div>
  </div>

  <style>
    .bg-gradient-dark {
      background: linear-gradient(transparent, rgba(0, 0, 0, 0.8));
    }

    .line-clamp-2 {
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }
  </style>
@endsection
