<div class="row g-4">
  @forelse($vehicles as $vehicle)
    <div class="col-lg-4 col-md-6 vehicle-item">
      @include('components.vehicle-card', ['vehicle' => $vehicle])
    </div>
  @empty
    <div class="col-12 text-center py-5">
      <h4 class="text-muted">No vehicles found matching your criteria.</h4>
    </div>
  @endforelse
</div>
