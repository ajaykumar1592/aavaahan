@extends('layouts.guest')

@section('title', $vehicle->title)

@section('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
  <style>
    .vehicle-gallery .main-img {
      height: 500px;
      object-fit: cover;
      width: 100%;
      border-radius: 12px;
      cursor: zoom-in;
    }

    .thumb-strip {
      display: flex;
      gap: 10px;
      margin-top: 15px;
      overflow-x: auto;
      padding-bottom: 5px;
    }

    .thumb-img {
      width: 100px;
      height: 70px;
      object-fit: cover;
      border-radius: 8px;
      cursor: pointer;
      opacity: 0.6;
      transition: 0.3s;
    }

    .thumb-img.active {
      opacity: 1;
      border: 2px solid var(--bs-primary);
    }

    .booking-widget {
      position: sticky;
      top: 100px;
    }

    .spec-badge {
      background: #f8f9fa;
      padding: 15px;
      border-radius: 10px;
      text-align: center;
      flex: 1;
    }

    .review-stars-bar {
      height: 8px;
      background: #eee;
      border-radius: 4px;
      overflow: hidden;
    }

    .review-stars-progress {
      height: 100%;
      background: #ffc107;
    }

    #mini-map {
      height: 200px;
      border-radius: 10px;
    }

    .feature-icon {
      width: 40px;
      height: 40px;
      display: flex;
      align-items: center;
      justify-content: center;
      background: #eef2ff;
      color: var(--bs-primary);
      border-radius: 8px;
      margin-right: 12px;
    }
  </style>
@endsection

@section('content')
  <div class="container py-4">
    <!-- Breadcrumb & Back -->
    <div class="d-flex justify-content-between align-items-center mb-4">
      <nav aria-label="breadcrumb">
        <ol class="breadcrumb mb-0">
          <li class="breadcrumb-item"><a href="{{ route('home') }}">Home</a></li>
          <li class="breadcrumb-item"><a href="{{ route('vehicles.index') }}">Vehicles</a></li>
          <li class="breadcrumb-item active" aria-current="page">{{ $vehicle->title }}</li>
        </ol>
      </nav>
      <a href="javascript:history.back()" class="btn btn-link text-decoration-none text-muted">
        <i class="bx bx-left-arrow-alt me-1"></i> Back to search
      </a>
    </div>

    <div class="row g-4">
      <!-- Left Column: Gallery & Details -->
      <div class="col-lg-8">
        <!-- Image Gallery -->
        <div class="vehicle-gallery mb-5">
          <div class="position-relative">
            <img id="mainImage" src="{{ $vehicle->thumbnail_url ?? 'https://placehold.co/1200x800' }}"
              class="main-img shadow-sm" alt="{{ $vehicle->title }}">
            <div class="position-absolute top-0 end-0 m-3">
              <button class="btn btn-white btn-icon rounded-circle shadow-sm" data-bs-toggle="modal"
                data-bs-target="#shareModal">
                <i class="bx bx-share-alt"></i>
              </button>
              <button class="btn btn-white btn-icon rounded-circle shadow-sm ms-2 favorite-btn"
                data-id="{{ $vehicle->id }}">
                <i class="bx bx-heart"></i>
              </button>
            </div>
          </div>
          <div class="thumb-strip">
            @forelse($vehicle->images as $index => $image)
              <img src="{{ $image->url }}" class="thumb-img {{ $index === 0 ? 'active' : '' }}"
                onclick="changeImage(this, '{{ $image->url }}')" alt="Thumbnail">
            @empty
              <img src="https://placehold.co/600x400" class="thumb-img active" alt="Default">
            @endforelse
          </div>
        </div>

        <!-- Header Info -->
        <div class="d-flex justify-content-between align-items-start mb-4">
          <div>
            <h1 class="fw-bold mb-1">{{ $vehicle->title }} <span
                class="text-muted fw-normal">({{ $vehicle->year }})</span></h1>
            <div class="d-flex align-items-center gap-3">
              <span class="badge bg-label-primary">{{ $vehicle->type }}</span>
              <span class="text-muted small"><i class="bx bx-map-pin me-1"></i>{{ $vehicle->location }}</span>
            </div>
          </div>
          <div class="text-end">
            <div class="fs-3 fw-bold text-primary">₹{{ number_format((float) $vehicle->daily_rate) }}</div>
            <div class="text-muted small">per day</div>
          </div>
        </div>

        <!-- Owner Info -->
        <div class="card border-0 shadow-sm p-3 mb-4 bg-light">
          <div class="d-flex align-items-center">
            <img src="https://ui-avatars.com/api/?name={{ urlencode($vehicle->owner->name) }}&background=random"
              class="rounded-circle me-3" width="50" alt="Owner">
            <div class="flex-grow-1">
              <h6 class="mb-0 fw-bold">{{ $vehicle->owner->name }}
                @if ($vehicle->owner->is_verified)
                  <i class="bx bxs-check-circle text-success small" title="Verified Owner"></i>
                @endif
              </h6>
              <div class="text-muted extra-small">Hosted since {{ $vehicle->owner->created_at->format('M Y') }}</div>
            </div>
            <div class="text-end">
              <div class="small fw-bold"><i class="bx bxs-star text-warning"></i> 4.9</div>
              <div class="text-muted extra-small">24 Hostings</div>
            </div>
          </div>
        </div>

        <!-- Key Specs -->
        <div class="d-flex gap-3 mb-5">
          <div class="spec-badge">
            <i class="bx bx-gas-pump fs-4 text-primary mb-2"></i>
            <div class="extra-small text-muted">Fuel</div>
            <div class="small fw-bold">{{ $vehicle->fuel_type ?? 'Petrol' }}</div>
          </div>
          <div class="spec-badge">
            <i class="bx bx-cog fs-4 text-primary mb-2"></i>
            <div class="extra-small text-muted">Trans.</div>
            <div class="small fw-bold">{{ $vehicle->transmission ?? 'Manual' }}</div>
          </div>
          <div class="spec-badge">
            <i class="bx bx-user fs-4 text-primary mb-2"></i>
            <div class="extra-small text-muted">Seats</div>
            <div class="small fw-bold">{{ $vehicle->seating_capacity ?? 5 }}</div>
          </div>
          <div class="spec-badge">
            <i class="bx bx-tachometer fs-4 text-primary mb-2"></i>
            <div class="extra-small text-muted">Mileage</div>
            <div class="small fw-bold">18 kmpl</div>
          </div>
        </div>

        <!-- Description -->
        <div class="mb-5">
          <h5 class="fw-bold mb-3">Description</h5>
          <p class="text-muted">
            {{ $vehicle->description ?? 'No description available for this vehicle. Contact owner for more details.' }}
          </p>
        </div>

        <!-- Features -->
        <div class="mb-5">
          <h5 class="fw-bold mb-3">Features</h5>
          <div class="row g-3">
            @forelse($vehicle->features as $feature)
              <div class="col-md-4">
                <div class="d-flex align-items-center">
                  <span class="feature-icon"><i class="bx bx-check"></i></span>
                  <span class="small">{{ $feature->name }}</span>
                </div>
              </div>
            @empty
              @foreach (['Air Conditioning', 'Music System', 'Bluetooth', 'Reverse Camera', 'GPS Navigation'] as $f)
                <div class="col-md-4">
                  <div class="d-flex align-items-center">
                    <span class="feature-icon"><i class="bx bx-check"></i></span>
                    <span class="small">{{ $f }}</span>
                  </div>
                </div>
              @endforeach
            @endforelse
          </div>
        </div>

        <!-- Location Map -->
        <div class="mb-5">
          <h5 class="fw-bold mb-3">Location</h5>
          <div id="mini-map" class="mb-2 shadow-sm"></div>
          <p class="extra-small text-muted mb-0"><i class="bx bx-info-circle me-1"></i> Exact location is shown after
            booking confirmation.</p>
        </div>

        <!-- Reviews -->
        <hr class="my-5">
        <div class="mb-5">
          <div class="d-flex justify-content-between align-items-center mb-4">
            <h5 class="fw-bold mb-0">Reviews ({{ $ratingCount }})</h5>
            <button class="btn btn-outline-primary btn-sm" data-bs-toggle="modal" data-bs-target="#reviewModal">Write a
              Review</button>
          </div>

          <div class="row g-4 mb-5">
            <div class="col-md-4">
              <div class="bg-light p-4 rounded-3 text-center">
                <div class="display-4 fw-bold text-primary mb-0">{{ number_format($ratingAvg, 1) }}</div>
                <div class="text-warning mb-2">
                  <i class="bx bxs-star"></i><i class="bx bxs-star"></i><i class="bx bxs-star"></i><i
                    class="bx bxs-star"></i><i class="bx bxs-star-half"></i>
                </div>
                <div class="text-muted small">Based on {{ $ratingCount }} reviews</div>
              </div>
            </div>
            <div class="col-md-8">
              @foreach ([5, 4, 3, 2, 1] as $star)
                <div class="d-flex align-items-center gap-3 mb-2">
                  <span class="small text-muted" style="width: 20px;">{{ $star }}</span>
                  <div class="flex-grow-1 review-stars-bar">
                    <div class="review-stars-progress"
                      style="width: {{ $star === 5 ? '85%' : ($star === 4 ? '10%' : '2%') }}"></div>
                  </div>
                </div>
              @endforeach
            </div>
          </div>

          <div class="review-list">
            @forelse($vehicle->reviews as $review)
              <div class="d-flex mb-4 gap-3 bg-white p-3 rounded-3 shadow-sm">
                <img src="https://ui-avatars.com/api/?name={{ urlencode($review->user->name) }}&background=random"
                  class="rounded-circle" width="40" height="40" alt="User">
                <div class="flex-grow-1">
                  <div class="d-flex justify-content-between mb-1">
                    <h6 class="mb-0 fw-bold">{{ $review->user->name }}</h6>
                    <span class="extra-small text-muted">{{ $review->created_at->diffForHumans() }}</span>
                  </div>
                  <div class="text-warning small mb-2"><i class="bx bxs-star"></i> {{ $review->rating }}</div>
                  <p class="text-muted small mb-0">{{ $review->comment }}</p>
                </div>
              </div>
            @empty
              <p class="text-muted text-center py-4">No reviews yet for this vehicle.</p>
            @endforelse
          </div>
        </div>
      </div>

      <!-- Right Column: Booking Widget -->
      <div class="col-lg-4">
        <div class="card border-0 shadow-lg booking-widget rounded-4 p-4 overflow-hidden">
          <div class="mb-4">
            <span class="fs-4 fw-bold text-primary">₹{{ number_format((float) $vehicle->daily_rate) }}</span>
            <span class="text-muted">/ day</span>
          </div>

          <div class="mb-3">
            <label class="form-label small fw-bold">Pickup & Return Dates</label>
            <div class="input-group">
              <span class="input-group-text bg-white border-end-0"><i class="bx bx-calendar text-primary"></i></span>
              <input type="text" id="bookingDates" class="form-control border-start-0" placeholder="Select dates">
            </div>
            <div id="availabilityStatus" class="extra-small mt-1 px-1"></div>
          </div>

          <div class="mb-4">
            <label class="form-label small fw-bold">Pickup Location</label>
            <select class="form-select" id="pickupLocation">
              <option value="owner">{{ $vehicle->location }} (Owner's Location)</option>
              <option value="airport">Airport Delivery (+₹500)</option>
              <option value="doorstep">Doorstep Delivery (+₹300)</option>
            </select>
          </div>

          <div class="form-check form-switch mb-4">
            <input class="form-check-input" type="checkbox" id="driverToggle">
            <label class="form-check-label small fw-bold" for="driverToggle">Add Professional Driver
              (+₹1000/day)</label>
          </div>

          <div class="p-3 bg-light rounded-3 mb-4 d-none" id="priceCalculator">
            <div class="d-flex justify-content-between mb-2">
              <span class="small text-muted">Daily Rate x <span id="daysCount">0</span> days</span>
              <span class="small fw-bold" id="basePrice">₹0</span>
            </div>
            <div id="driverRow" class="d-flex justify-content-between mb-2 d-none">
              <span class="small text-muted">Driver Fee</span>
              <span class="small fw-bold" id="driverFee">₹0</span>
            </div>
            <div id="deliveryRow" class="d-flex justify-content-between mb-2 d-none">
              <span class="small text-muted">Delivery Fee</span>
              <span class="small fw-bold" id="deliveryFee">₹0</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span class="small text-muted">Service Fee (10%)</span>
              <span class="small fw-bold" id="serviceFee">₹0</span>
            </div>
            <hr>
            <div class="d-flex justify-content-between">
              <span class="fw-bold">Total Amount</span>
              <span class="fw-bold text-primary" id="totalPrice">₹0</span>
            </div>
          </div>

          <div class="d-grid gap-2">
            <button class="btn btn-primary btn-lg rounded-3 fw-bold" id="bookNowBtn" disabled>
              Book Now
            </button>
            <p class="extra-small text-center text-muted mb-0">You won't be charged yet</p>
          </div>

          <hr class="my-4">
          <div class="accordion accordion-flush" id="pricingAccordion">
            <div class="accordion-item">
              <h2 class="accordion-header">
                <button class="accordion-button collapsed px-0 bg-transparent py-2 small fw-bold shadow-none"
                  type="button" data-bs-toggle="collapse" data-bs-target="#collapsePolicies">
                  Cancellation Policy
                </button>
              </h2>
              <div id="collapsePolicies" class="accordion-collapse collapse" data-bs-parent="#pricingAccordion">
                <div class="accordion-body px-0 py-2 extra-small text-muted">
                  Free cancellation up to 24 hours before pickup. 50% charge applies within 24 hours.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Similar Vehicles -->
    <div class="mt-5 pt-5">
      <h4 class="fw-bold mb-4">Similar Vehicles</h4>
      <div class="row g-4">
        @foreach ($similarVehicles as $sim)
          <div class="col-lg-3 col-md-6">
            @include('components.vehicle-card', ['vehicle' => $sim])
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- Share Modal -->
  @include('components.share-modal')
  <!-- Review Modal -->
  @include('components.review-modal')
@endsection

@section('scripts')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    const vehicleId = {{ $vehicle->id }};
    const dailyRate = {{ (float) $vehicle->daily_rate }};
    let startDate, endDate;

    function changeImage(thumb, url) {
      document.getElementById('mainImage').src = url;
      document.querySelectorAll('.thumb-img').forEach(t => t.classList.remove('active'));
      thumb.classList.add('active');
    }

    document.addEventListener('DOMContentLoaded', function() {
      // Init Map
      const map = L.map('mini-map', {
        zoomControl: false
      }).setView([{{ $vehicle->latitude ?? 20.5937 }}, {{ $vehicle->longitude ?? 78.9629 }}], 13);
      L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
      L.circle([{{ $vehicle->latitude ?? 20.5937 }}, {{ $vehicle->longitude ?? 78.9629 }}], {
        radius: 1000,
        fillColor: '#007bff',
        fillOpacity: 0.2,
        stroke: false
      }).addTo(map);

      // Date Picker
      flatpickr("#bookingDates", {
        mode: "range",
        minDate: "today",
        dateFormat: "Y-m-d",
        onClose: function(selectedDates) {
          if (selectedDates.length === 2) {
            startDate = selectedDates[0];
            endDate = selectedDates[1];
            checkAvailability(selectedDates);
            calculatePrice();
          } else {
            document.getElementById('priceCalculator').classList.add('d-none');
            document.getElementById('bookNowBtn').disabled = true;
          }
        }
      });

      // Event Listeners for Pricing
      document.getElementById('driverToggle').addEventListener('change', calculatePrice);
      document.getElementById('pickupLocation').addEventListener('change', calculatePrice);

      // Book Now Action
      document.getElementById('bookNowBtn').addEventListener('click', function() {
        const rangeStr = document.getElementById('bookingDates').value;
        const url =
          `{{ route('bookings.create', $vehicle->id) }}?dates=${rangeStr}&driver=${document.getElementById('driverToggle').checked ? 1 : 0}&pickup=${document.getElementById('pickupLocation').value}`;
        window.location.href = url;
      });
    });

    function checkAvailability(dates) {
      const rangeStr = document.getElementById('bookingDates').value;
      const statusEl = document.getElementById('availabilityStatus');
      const btn = document.getElementById('bookNowBtn');

      statusEl.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i> Checking availability...';
      statusEl.className = 'extra-small mt-1 px-1 text-muted';

      fetch(`{{ route('vehicles.availability', $vehicle->id) }}?dates=${rangeStr}`)
        .then(res => res.json())
        .then(data => {
          if (data.available) {
            statusEl.innerHTML = '<i class="bx bx-check-circle me-1"></i> ' + data.message;
            statusEl.className = 'extra-small mt-1 px-1 text-success fw-bold';
            btn.disabled = false;
          } else {
            statusEl.innerHTML = '<i class="bx bx-x-circle me-1"></i> ' + data.message;
            statusEl.className = 'extra-small mt-1 px-1 text-danger fw-bold';
            btn.disabled = true;
          }
        });
    }

    function calculatePrice() {
      if (!startDate || !endDate) return;

      const timeDiff = Math.abs(endDate.getTime() - startDate.getTime());
      const days = Math.ceil(timeDiff / (1000 * 3600 * 24)) || 1;

      const calcContainer = document.getElementById('priceCalculator');
      calcContainer.classList.remove('d-none');

      const basePrice = dailyRate * days;
      let driverFee = 0;
      let deliveryFee = 0;

      if (document.getElementById('driverToggle').checked) {
        driverFee = 1000 * days;
        document.getElementById('driverRow').classList.remove('d-none');
      } else {
        document.getElementById('driverRow').classList.add('d-none');
      }

      const pickup = document.getElementById('pickupLocation').value;
      if (pickup === 'airport') deliveryFee = 500;
      else if (pickup === 'doorstep') deliveryFee = 300;

      if (deliveryFee > 0) {
        document.getElementById('deliveryRow').classList.remove('d-none');
        document.getElementById('deliveryFee').innerText = '₹' + deliveryFee;
      } else {
        document.getElementById('deliveryRow').classList.add('d-none');
      }

      const serviceFee = (basePrice + driverFee + deliveryFee) * 0.10;
      const total = basePrice + driverFee + deliveryFee + serviceFee;

      document.getElementById('daysCount').innerText = days;
      document.getElementById('basePrice').innerText = '₹' + basePrice.toLocaleString();
      document.getElementById('driverFee').innerText = '₹' + driverFee.toLocaleString();
      document.getElementById('serviceFee').innerText = '₹' + serviceFee.toLocaleString();
      document.getElementById('totalPrice').innerText = '₹' + total.toLocaleString();
    }
  </script>
@endsection
