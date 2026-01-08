@extends('layouts.guest')

@section('title', 'Browse Vehicles')

@section('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <style>
    .filter-sidebar {
      height: calc(100vh - 100px);
      overflow-y: auto;
      position: sticky;
      top: 80px;
    }

    .view-toggle .btn.active {
      background-color: var(--bs-primary);
      color: white;
    }

    #map-view {
      height: 600px;
      width: 100%;
      border-radius: 10px;
      display: none;
    }

    .vehicle-list-view .vehicle-item {
      width: 100% !important;
    }

    .vehicle-list-view .vehicle-card {
      flex-direction: row;
      max-height: 250px;
    }

    .vehicle-list-view .vehicle-card img {
      width: 300px;
      height: 100%;
    }

    .price-slider-container {
      padding: 10px 0 30px;
    }
  </style>
@endsection

@section('content')
  <div class="container py-4">
    <!-- Breadcrumb -->
    <nav aria-label="breadcrumb" class="mb-4">
      <ol class="breadcrumb">
        <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
        <li class="breadcrumb-item active" aria-current="page">Vehicles</li>
      </ol>
    </nav>

    <div class="row">
      <!-- Filter Sidebar -->
      <aside class="col-lg-3 col-md-4">
        <div class="card border-0 shadow-sm filter-sidebar p-3 mb-4">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Filters</h5>
            <button type="button" id="reset-filters" class="btn btn-link btn-sm text-decoration-none p-0">Reset
              All</button>
          </div>

          <form id="filter-form">
            <!-- Location -->
            <div class="mb-4">
              <label class="form-label fw-bold small">Location</label>
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0"><i class="bx bx-map text-muted"></i></span>
                <input type="text" name="location" class="form-control border-start-0" placeholder="City or Airport"
                  value="{{ request('location') }}">
              </div>
              <div class="mt-2">
                <label class="form-label extra-small text-muted mb-1">Search Radius (km): <span
                    id="radius-val">20</span></label>
                <input type="range" name="radius" class="form-range" min="5" max="100" value="20"
                  id="radius-slider">
              </div>
            </div>

            <!-- Dates -->
            <div class="mb-4">
              <label class="form-label fw-bold small">Date Range</label>
              <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0"><i class="bx bx-calendar text-muted"></i></span>
                <input type="text" name="dates" id="filter-dates" class="form-control border-start-0"
                  placeholder="Select Dates" value="{{ request('dates') }}">
              </div>
            </div>

            <!-- Price Range -->
            <div class="mb-4">
              <label class="form-label fw-bold small">Daily Price (₹)</label>
              <div class="d-flex align-items-center gap-2 mb-2">
                <input type="number" name="price_min" class="form-control form-control-sm" placeholder="Min"
                  value="500">
                <span class="text-muted">-</span>
                <input type="number" name="price_max" class="form-control form-control-sm" placeholder="Max"
                  value="5000">
              </div>
            </div>

            <!-- Vehicle Type -->
            <div class="mb-4">
              <label class="form-label fw-bold small">Vehicle Type</label>
              @foreach (['Hatchback', 'Sedan', 'SUV', 'Luxury', 'Bike'] as $type)
                <div class="form-check mb-1">
                  <input class="form-check-input" type="checkbox" name="types[]" value="{{ strtolower($type) }}"
                    id="type-{{ $type }}">
                  <label class="form-check-label small" for="type-{{ $type }}">{{ $type }}</label>
                </div>
              @endforeach
            </div>

            <!-- Fuel Type -->
            <div class="mb-4">
              <label class="form-label fw-bold small">Fuel Type</label>
              @foreach (['Petrol', 'Diesel', 'Electric', 'Hybrid'] as $fuel)
                <div class="form-check mb-1">
                  <input class="form-check-input" type="checkbox" name="fuels[]" value="{{ strtolower($fuel) }}"
                    id="fuel-{{ $fuel }}">
                  <label class="form-check-label small" for="fuel-{{ $fuel }}">{{ $fuel }}</label>
                </div>
              @endforeach
            </div>

            <!-- Transmission -->
            <div class="mb-4">
              <label class="form-label fw-bold small">Transmission</label>
              @foreach (['Automatic', 'Manual'] as $trans)
                <div class="form-check mb-1">
                  <input class="form-check-input" type="checkbox" name="transmissions[]" value="{{ strtolower($trans) }}"
                    id="trans-{{ $trans }}">
                  <label class="form-check-label small" for="trans-{{ $trans }}">{{ $trans }}</label>
                </div>
              @endforeach
            </div>

            <!-- Features -->
            <div class="mb-4">
              <label class="form-label fw-bold small">Features</label>
              @foreach (['AC', 'GPS', 'Bluetooth', 'Reverse Cam'] as $feature)
                <div class="form-check mb-1">
                  <input class="form-check-input" type="checkbox" name="features[]" value="{{ strtolower($feature) }}"
                    id="feat-{{ $feature }}">
                  <label class="form-check-label small" for="feat-{{ $feature }}">{{ $feature }}</label>
                </div>
              @endforeach
            </div>

            <!-- Options -->
            <div class="mb-4">
              <div class="form-check form-switch mb-2">
                <input class="form-check-input" type="checkbox" name="with_driver" id="with_driver">
                <label class="form-check-label small fw-bold" for="with_driver">With Driver</label>
              </div>
              <div class="form-check form-switch">
                <input class="form-check-input" type="checkbox" name="instant_booking" id="instant_booking">
                <label class="form-check-label small fw-bold" for="instant_booking">Instant Booking</label>
              </div>
            </div>
          </form>
        </div>
      </aside>

      <!-- Results Section -->
      <main class="col-lg-9 col-md-8">
        <!-- Toolbar -->
        <div class="card border-0 shadow-sm p-3 mb-4">
          <div class="row align-items-center g-3">
            <div class="col-md-4">
              <h5 class="mb-0 fw-bold" id="result-count">{{ $vehicles->total() }} Vehicles Found</h5>
            </div>
            <div class="col-md-8 d-flex justify-content-md-end gap-3">
              <!-- View Toggles -->
              <div class="btn-group view-toggle" role="group">
                <button type="button" class="btn btn-outline-secondary btn-sm active" id="btn-grid-view"><i
                    class="bx bx-grid-alt"></i></button>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-list-view"><i
                    class="bx bx-list-ul"></i></button>
                <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-map-view"><i
                    class="bx bx-map"></i></button>
              </div>

              <!-- Sorting -->
              <select class="form-select form-select-sm" style="width: auto;" id="sort-select" name="sort">
                <option value="newest">Newest First</option>
                <option value="price_low">Price: Low to High</option>
                <option value="price_high">Price: High to Low</option>
                <option value="top_rated">Top Rated</option>
              </select>
            </div>
          </div>
        </div>

        <!-- Vehicles Grid/List -->
        <div id="results-container">
          <div class="row g-4" id="vehicle-grid">
            @foreach ($vehicles as $vehicle)
              <div class="col-lg-4 col-md-6 vehicle-item">
                @include('components.vehicle-card', ['vehicle' => $vehicle])
              </div>
            @endforeach
          </div>

          <!-- Map View (Hidden by default) -->
          <div id="map-view" class="mb-4"></div>

          <!-- Pagination -->
          <div class="d-flex justify-content-center mt-5" id="pagination-container">
            {{ $vehicles->links() }}
          </div>
        </div>

        <!-- Empty State -->
        <div id="empty-state" class="text-center py-5 d-none">
          <img src="https://placehold.co/300x200?text=No+Matches" alt="No Matches" class="mb-4">
          <h4 class="fw-bold">No vehicles match your criteria</h4>
          <p class="text-muted">Try adjusting your filters or resetting them.</p>
          <button class="btn btn-primary" onclick="resetFilters()">Reset Filters</button>
        </div>
      </main>
    </div>
  </div>
@endsection

@section('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    let currentView = 'grid';
    let map = null;
    let markers = [];

    document.addEventListener('DOMContentLoaded', function() {
      const form = document.getElementById('filter-form');
      const inputs = form.querySelectorAll('input, select');
      const sortSelect = document.getElementById('sort-select');
      const radiusSlider = document.getElementById('radius-slider');
      const radiusVal = document.getElementById('radius-val');

      // Initialize Flatpickr for Filter
      flatpickr("#filter-dates", {
        mode: "range",
        minDate: "today",
        dateFormat: "Y-m-d",
        onChange: () => updateResults()
      });

      // Handle Inputs Changes
      inputs.forEach(input => {
        input.addEventListener('change', () => updateResults());
      });

      sortSelect.addEventListener('change', () => updateResults());

      radiusSlider.addEventListener('input', (e) => {
        radiusVal.innerText = e.target.value;
      });

      radiusSlider.addEventListener('change', () => updateResults());

      // View Toggles
      document.getElementById('btn-grid-view').addEventListener('click', () => setView('grid'));
      document.getElementById('btn-list-view').addEventListener('click', () => setView('list'));
      document.getElementById('btn-map-view').addEventListener('click', () => setView('map'));

      document.getElementById('reset-filters').addEventListener('click', () => {
        form.reset();
        updateResults();
      });

      // Handle AJAX Pagination
      document.getElementById('pagination-container').addEventListener('click', (e) => {
        if (e.target.tagName === 'A' || e.target.closest('a')) {
          e.preventDefault();
          const target = e.target.tagName === 'A' ? e.target : e.target.closest('a');
          const url = new URL(target.href);
          updateResults(url.searchParams.get('page'));
        }
      });

      // Initial results load to sync with URL if needed
      // (Simplified for now, assumes initial page load is via standard request)
    });

    function setView(view) {
      currentView = view;
      const container = document.getElementById('vehicle-grid');
      const mapEl = document.getElementById('map-view');
      const items = document.querySelectorAll('.vehicle-item');

      document.querySelectorAll('.view-toggle .btn').forEach(btn => btn.classList.remove('active'));

      if (view === 'grid') {
        document.getElementById('btn-grid-view').classList.add('active');
        container.classList.remove('row-cols-1', 'vehicle-list-view');
        items.forEach(item => item.classList.remove('col-12'));
        container.style.display = 'flex';
        mapEl.style.display = 'none';
      } else if (view === 'list') {
        document.getElementById('btn-list-view').classList.add('active');
        container.classList.add('row-cols-1', 'vehicle-list-view');
        items.forEach(item => item.classList.replace('col-lg-4', 'col-12'));
        container.style.display = 'flex';
        mapEl.style.display = 'none';
      } else if (view === 'map') {
        document.getElementById('btn-map-view').classList.add('active');
        container.style.display = 'none';
        mapEl.style.display = 'block';
        initMap();
      }
    }

    function initMap() {
      if (map) return;
      map = L.map('map-view').setView([20.5937, 78.9629], 5);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '© OpenStreetMap contributors'
      }).addTo(map);

      // Add markers based on current results
      updateMarkers();
    }

    function updateMarkers() {
      if (!map) return;
      markers.forEach(m => map.removeLayer(m));
      markers = [];

      // Simplified: use data from DOM elements for markers
      document.querySelectorAll('.vehicle-card').forEach(card => {
        // Placeholder coords, in real app would come from vehicle object
        const lat = 20 + Math.random() * 10;
        const lng = 75 + Math.random() * 10;
        const marker = L.marker([lat, lng]).addTo(map);
        marker.bindPopup(card.querySelector('.card-title').innerText);
        markers.push(marker);
      });
    }

    function updateResults(page = 1) {
      const form = document.getElementById('filter-form');
      const formData = new FormData(form);
      const params = new URLSearchParams(formData);
      params.set('sort', document.getElementById('sort-select').value);
      params.set('page', page);

      // Update URL for sharing
      window.history.pushState({}, '', `${window.location.pathname}?${params.toString()}`);

      // AJAX Fetch
      fetch(`${window.location.pathname}?${params.toString()}`, {
          headers: {
            'X-Requested-With': 'XMLHttpRequest'
          }
        })
        .then(response => response.json())
        .then(data => {
          document.getElementById('vehicle-grid').innerHTML = data.html;
          document.getElementById('pagination-container').innerHTML = data.pagination;
          document.getElementById('result-count').innerText = `${data.total} Vehicles Found`;

          if (data.total === 0) {
            document.getElementById('vehicle-grid').style.display = 'none';
            document.getElementById('empty-state').classList.remove('d-none');
          } else {
            document.getElementById('vehicle-grid').style.display = (currentView === 'map' ? 'none' : 'flex');
            document.getElementById('empty-state').classList.add('d-none');
          }

          updateMarkers();
          // Re-init lazy loading or other listeners
        });
    }

    function resetFilters() {
      document.getElementById('filter-form').reset();
      updateResults();
    }
  </script>
@endsection
