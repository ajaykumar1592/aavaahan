@props(['vehicle'])

<div class="card h-100 border-0 shadow-sm vehicle-card position-relative overflow-hidden">
  <!-- Favorite Icon (only if logged in) -->
  @auth
    <button class="btn btn-icon btn-white rounded-circle position-absolute top-0 end-0 m-3 shadow-sm z-1 favorite-btn"
      data-id="{{ $vehicle->id }}">
      <i class="bx bx-heart text-danger"></i>
    </button>
  @endauth

  <div class="position-relative">
    <a href="{{ route('vehicles.show', $vehicle->id) }}">
      <img class="card-img-top object-fit-cover lazy" style="height: 220px;"
        src="{{ $vehicle->thumbnail_url ?? 'https://placehold.co/600x400?text=No+Image' }}" alt="{{ $vehicle->title }}"
        loading="lazy">
    </a>
    <div class="position-absolute top-0 start-0 m-2">
      <span class="badge bg-primary shadow-sm">{{ $vehicle->type }}</span>
    </div>
  </div>

  <div class="card-body p-3">
    <div class="d-flex justify-content-between align-items-center mb-2">
      <div>
        <h5 class="card-title mb-0">
          <a href="{{ route('vehicles.show', $vehicle->id) }}" class="text-body fw-bold">
            {{ $vehicle->title }} <span class="text-muted small">({{ $vehicle->year }})</span>
          </a>
        </h5>
        <p class="text-muted small mb-0"><i class="bx bx-map-pin me-1"></i>{{ $vehicle->location }}</p>
      </div>
      <div class="text-end">
        <div class="text-warning small">
          <i class="bx bxs-star"></i> {{ $vehicle->rating ?? '4.8' }}
        </div>
        <div class="text-muted extra-small">({{ $vehicle->reviews_count ?? 12 }} reviews)</div>
      </div>
    </div>

    <div class="d-flex flex-wrap gap-3 mb-3 text-muted small border-top pt-2">
      <span><i class="bx bx-cog me-1"></i>{{ $vehicle->transmission ?? 'Manual' }}</span>
      <span><i class="bx bx-user me-1"></i>{{ $vehicle->seating_capacity ?? 4 }} Seats</span>
      <span><i class="bx bx-gas-pump me-1"></i>{{ $vehicle->fuel_type ?? 'Petrol' }}</span>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-auto">
      <div>
        @if ($vehicle->old_price)
          <span
            class="text-muted text-decoration-line-through small me-1">₹{{ number_format($vehicle->old_price) }}</span>
        @endif
        <span class="fs-4 fw-bold text-primary">₹{{ number_format((float) $vehicle->daily_rate) }}</span>
        <span class="text-muted small">/day</span>
      </div>
    </div>
  </div>

  <div class="card-footer bg-white border-0 p-3 pt-0 d-flex gap-2">
    <a href="{{ route('vehicles.show', $vehicle->id) }}" class="btn btn-outline-primary btn-sm flex-grow-1">View
      Details</a>
    @auth
      <a href="{{ route('bookings.create', $vehicle->id) }}" class="btn btn-primary btn-sm flex-grow-1">Book Now</a>
    @else
      <a href="{{ route('login', ['return_url' => route('bookings.create', $vehicle->id)]) }}"
        class="btn btn-primary btn-sm flex-grow-1">Book Now</a>
    @endauth
  </div>
</div>
