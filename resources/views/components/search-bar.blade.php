<div class="card shadow-lg border-0">
  <div class="card-body p-4">
    <form action="{{ route('vehicles.index') }}" method="GET">
      <div class="row g-3">
        <div class="col-md-4">
          <label class="form-label">Location</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bx bx-map"></i></span>
            <input type="text" name="location" class="form-control" placeholder="City or Airport"
              value="{{ request('location') }}">
          </div>
        </div>
        <div class="col-md-3">
          <label class="form-label">Dates</label>
          <div class="input-group">
            <span class="input-group-text"><i class="bx bx-calendar"></i></span>
            <input type="text" class="form-control flatpickr-range" name="dates" placeholder="Pickup - Dropoff"
              value="{{ request('dates') }}">
          </div>
        </div>
        <div class="col-md-3">
          <label class="form-label">Vehicle Type</label>
          <select class="form-select" name="type">
            <option value="">All Types</option>
            <option value="sedan" {{ request('type') == 'sedan' ? 'selected' : '' }}>Sedan</option>
            <option value="suv" {{ request('type') == 'suv' ? 'selected' : '' }}>SUV</option>
            <option value="luxury" {{ request('type') == 'luxury' ? 'selected' : '' }}>Luxury</option>
            <option value="hatchback" {{ request('type') == 'hatchback' ? 'selected' : '' }}>Hatchback</option>
          </select>
        </div>
        <div class="col-md-2 d-grid">
          <label class="form-label">&nbsp;</label>
          <button type="submit" class="btn btn-primary">Search</button>
        </div>
      </div>
    </form>
  </div>
</div>

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function() {
      flatpickr(".flatpickr-range", {
        mode: "range",
        minDate: "today",
        dateFormat: "Y-m-d",
      });
    });
  </script>
@endpush
