@extends('layouts.guest')

@section('title', 'Book Your Vehicle')

@section('styles')
  <style>
    .wizard-step {
      display: none;
    }

    .wizard-step.active {
      display: block;
    }

    .wizard-progress {
      display: flex;
      justify-content: space-between;
      margin-bottom: 40px;
      position: relative;
    }

    .wizard-progress::before {
      content: '';
      position: absolute;
      top: 20px;
      left: 0;
      width: 100%;
      height: 2px;
      background: #e9ecef;
      z-index: 1;
    }

    .progress-line {
      position: absolute;
      top: 20px;
      left: 0;
      height: 2px;
      background: var(--bs-primary);
      z-index: 2;
      transition: 0.3s;
    }

    .step-item {
      position: relative;
      z-index: 3;
      text-align: center;
      width: 40px;
    }

    .step-number {
      width: 40px;
      height: 40px;
      background: #fff;
      border: 2px solid #e9ecef;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-weight: bold;
      margin-bottom: 8px;
      transition: 0.3s;
    }

    .step-item.active .step-number {
      border-color: var(--bs-primary);
      background: var(--bs-primary);
      color: #fff;
    }

    .step-item.completed .step-number {
      border-color: var(--bs-primary);
      background: var(--bs-primary);
      color: #fff;
    }

    .step-label {
      position: absolute;
      top: 45px;
      left: 50%;
      transform: translateX(-50%);
      white-space: nowrap;
      font-size: 12px;
      font-weight: 500;
      color: #6c757d;
    }

    .step-item.active .step-label {
      color: var(--bs-primary);
    }

    .pricing-card {
      background: #f8f9fa;
      border-radius: 12px;
      padding: 20px;
    }

    .booking-summary-img {
      width: 100%;
      height: 150px;
      object-fit: cover;
      border-radius: 10px;
      margin-bottom: 15px;
    }
  </style>
@endsection

@section('content')
  <div class="container py-5">
    <div class="row">
      <!-- Main Wizard Content -->
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4">
          <!-- Progress Indicator -->
          <div class="wizard-progress">
            <div class="progress-line" id="progressLine" style="width: 0%;"></div>
            @foreach (['Dates', 'Type', 'Location', 'Extras', 'Review'] as $index => $label)
              <div class="step-item {{ $index === 0 ? 'active' : '' }}" id="step-nav-{{ $index + 1 }}">
                <div class="step-number">{{ $index + 1 }}</div>
                <div class="step-label">{{ $label }}</div>
              </div>
            @endforeach
          </div>

          <form id="bookingWizardForm" action="{{ route('renter.bookings.store') }}" method="POST">
            @csrf
            <input type="hidden" name="vehicle_id" value="{{ $vehicle->id }}">

            <!-- Step 1: Dates -->
            <div class="wizard-step active" id="step-1">
              <h4 class="fw-bold mb-4">Step 1: Select Rental Period</h4>
              <div class="mb-4">
                <label class="form-label fw-bold">Pick-up and Drop-off Dates</label>
                <input type="text" name="dates" id="bookingDates" class="form-control form-control-lg"
                  placeholder="Select date range" value="{{ $dates ?? '' }}" required>
                <div id="availabilityNotice" class="mt-2 small"></div>
              </div>
              <div class="alert alert-info border-0 shadow-sm">
                <i class="bx bx-info-circle me-2"></i> Selecting a longer period may unlock special discounts!
              </div>
            </div>

            <!-- Step 2: Booking Type -->
            <div class="wizard-step" id="step-2">
              <h4 class="fw-bold mb-4">Step 2: Choose Rental Type</h4>
              <div class="row g-3">
                <div class="col-md-6">
                  <label class="card-radio-label">
                    <input type="radio" name="with_driver" value="0" {{ !$withDriver ? 'checked' : '' }}
                      class="card-radio-input">
                    <div class="card card-radio p-3 border-2">
                      <div class="d-flex align-items-center mb-2">
                        <i class="bx bx-car fs-2 text-primary me-3"></i>
                        <h6 class="mb-0 fw-bold">Self Drive</h6>
                      </div>
                      <p class="small text-muted mb-0">You drive the vehicle yourself. Requires a valid driving license.
                      </p>
                    </div>
                  </label>
                </div>
                <div class="col-md-6">
                  <label class="card-radio-label">
                    <input type="radio" name="with_driver" value="1" {{ $withDriver ? 'checked' : '' }}
                      class="card-radio-input">
                    <div class="card card-radio p-3 border-2">
                      <div class="d-flex align-items-center mb-2">
                        <i class="bx bx-user-voice fs-2 text-primary me-3"></i>
                        <h6 class="mb-0 fw-bold">With Pro Driver</h6>
                      </div>
                      <p class="small text-muted mb-0">Relax while our professional driver takes you to your destination.
                      </p>
                    </div>
                  </label>
                </div>
              </div>
            </div>

            <!-- Step 3: Locations -->
            <div class="wizard-step" id="step-3">
              <h4 class="fw-bold mb-4">Step 3: Pickup & Drop Locations</h4>
              <div class="mb-4">
                <label class="form-label fw-bold">Pickup Type</label>
                <select name="delivery_type" id="deliveryType" class="form-select form-select-lg">
                  <option value="pickup" {{ $deliveryType === 'pickup' ? 'selected' : '' }}>Owner Location (Free)</option>
                  <option value="airport" {{ $deliveryType === 'airport' ? 'selected' : '' }}>Airport Delivery (+₹500)
                  </option>
                  <option value="doorstep" {{ $deliveryType === 'doorstep' ? 'selected' : '' }}>Doorstep Delivery (+₹300)
                  </option>
                </select>
              </div>
              <div class="mb-4">
                <label class="form-label fw-bold">Specific Drop-off Location (Optional)</label>
                <input type="text" name="dropoff_location" class="form-control"
                  placeholder="Enter address if different from pickup">
              </div>
            </div>

            <!-- Step 4: Extras & Insurance -->
            <div class="wizard-step" id="step-4">
              <h4 class="fw-bold mb-4">Step 4: Enhancements</h4>
              <div class="mb-4">
                <label class="form-label fw-bold">Insurance Coverage</label>
                <div class="list-group">
                  <label class="list-group-item d-flex gap-3">
                    <input class="form-check-input flex-shrink-0" type="radio" name="insurance" value="basic" checked>
                    <span class="pt-1">
                      <strong>Basic Protection</strong>
                      <small class="d-block text-muted">Standard coverage included in the base price.</small>
                    </span>
                  </label>
                  <label class="list-group-item d-flex gap-3">
                    <input class="form-check-input flex-shrink-0" type="radio" name="insurance" value="premium">
                    <span class="pt-1">
                      <strong>Full Damage Protection (+₹500/day)</strong>
                      <small class="d-block text-muted">Zero-deductible coverage for absolute peace of mind.</small>
                    </span>
                  </label>
                </div>
              </div>
              <div class="mb-4">
                <label class="form-label fw-bold">Add-ons</label>
                <div class="row row-cols-2 g-3">
                  <div class="col">
                    <div class="form-check card p-2">
                      <input class="form-check-input ms-0 me-2" type="checkbox" name="extras[]" value="child_seat"
                        id="ext1">
                      <label class="form-check-label small" for="ext1">Child Seat (+₹300)</label>
                    </div>
                  </div>
                  <div class="col">
                    <div class="form-check card p-2">
                      <input class="form-check-input ms-0 me-2" type="checkbox" name="extras[]" value="gps"
                        id="ext2">
                      <label class="form-check-label small" for="ext2">GPS Navigation (+₹200)</label>
                    </div>
                  </div>
                </div>
              </div>
              <div class="form-check">
                <input class="form-check-input" type="checkbox" id="termsCheck" required>
                <label class="form-check-label small" for="termsCheck">
                  I agree to the <a href="#">Terms & Conditions</a> and <a href="#">Cancellation Policy</a>.
                </label>
              </div>
            </div>

            <!-- Step 5: Review -->
            <div class="wizard-step" id="step-5">
              <h4 class="fw-bold mb-4">Step 5: Final Review</h4>
              <div class="bg-light p-4 rounded-3 border mb-4">
                <div class="row mb-3">
                  <div class="col-sm-4 fw-bold">Vehicle:</div>
                  <div class="col-sm-8">{{ $vehicle->brand->name ?? '' }} {{ $vehicle->model->name ?? '' }}
                    ({{ $vehicle->year }})</div>
                </div>
                <div class="row mb-3">
                  <div class="col-sm-4 fw-bold">Period:</div>
                  <div class="col-sm-8" id="reviewDates text-primary">-</div>
                </div>
                <div class="row mb-3">
                  <div class="col-sm-4 fw-bold">Driver:</div>
                  <div class="col-sm-8" id="reviewDriver">-</div>
                </div>
                <div class="row">
                  <div class="col-sm-4 fw-bold">Delivery:</div>
                  <div class="col-sm-8" id="reviewDelivery">-</div>
                </div>
              </div>
              <div class="alert alert-warning small border-0 py-2">
                <i class="bx bx-time-five me-1"></i> Your booking request will be sent to the owner for approval.
              </div>
            </div>

            <!-- Navigation Buttons -->
            <div class="d-flex justify-content-between mt-5">
              <button type="button" class="btn btn-light btn-lg px-4" id="prevBtn" onclick="nextPrev(-1)"
                disabled>Previous</button>
              <button type="button" class="btn btn-primary btn-lg px-5" id="nextBtn"
                onclick="nextPrev(1)">Next</button>
            </div>
          </form>
        </div>
      </div>

      <!-- Right Side: Booking Summary -->
      <div class="col-lg-4">
        <div class="sticky-top" style="top: 100px;">
          <div class="pricing-card shadow-sm">
            <img src="{{ $vehicle->thumbnail_url ?? 'https://placehold.co/600x400' }}" class="booking-summary-img"
              alt="Vehicle">
            <h5 class="fw-bold mb-1">{{ $vehicle->title }}</h5>
            <div class="text-muted small mb-3"><i class="bx bx-map-pin me-1"></i>{{ $vehicle->location }}</div>

            <hr>

            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted small">Daily Rate</span>
              <span class="fw-bold small">₹{{ number_format((float) $vehicle->daily_rate) }}</span>
            </div>
            <div class="d-flex justify-content-between mb-2">
              <span class="text-muted small">Duration</span>
              <span class="fw-bold small" id="summaryDays">0 days</span>
            </div>

            <div id="summaryFeesList">
              <!-- Dynamic Fees -->
            </div>

            <hr>

            <div class="d-flex justify-content-between">
              <span class="fw-bold">Estimated Total</span>
              <span class="fw-bold text-primary fs-5" id="summaryTotal">₹0</span>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection

@section('scripts')
  <script>
    let currentStep = 1;
    const dailyRate = {{ (float) $vehicle->daily_rate }};
    let startDate, endDate, days = 0;

    document.addEventListener('DOMContentLoaded', function() {
      // Init Flatpickr
      flatpickr("#bookingDates", {
        mode: "range",
        minDate: "today",
        dateFormat: "Y-m-d",
        onClose: function(selectedDates) {
          if (selectedDates.length === 2) {
            startDate = selectedDates[0];
            endDate = selectedDates[1];
            days = Math.ceil(Math.abs(endDate - startDate) / (1000 * 60 * 60 * 24)) || 1;
            updatePricing();
            checkAvailability();
          }
        }
      });

      // Event listeners for real-time pricing
      document.querySelectorAll('input[name="with_driver"]').forEach(el => el.addEventListener('change',
        updatePricing));
      document.getElementById('deliveryType').addEventListener('change', updatePricing);
      document.querySelectorAll('input[name="insurance"]').forEach(el => el.addEventListener('change',
      updatePricing));
      document.querySelectorAll('input[name="extras[]"]').forEach(el => el.addEventListener('change', updatePricing));
    });

    function showStep(n) {
      const steps = document.getElementsByClassName("wizard-step");
      steps[n - 1].classList.add("active");

      // Update Nav
      for (let i = 1; i <= 5; i++) {
        const item = document.getElementById(`step-nav-${i}`);
        item.classList.remove('active', 'completed');
        if (i < n) item.classList.add('completed');
        if (i === n) item.classList.add('active');
      }

      // Progress bar
      document.getElementById('progressLine').style.width = ((n - 1) * 25) + "%";

      // Buttons
      document.getElementById("prevBtn").disabled = (n === 1);
      if (n === 5) {
        document.getElementById("nextBtn").innerHTML = "Proceed to Payment";
        fillReview();
      } else {
        document.getElementById("nextBtn").innerHTML = "Next";
      }
    }

    function nextPrev(n) {
      if (n === 1 && !validateForm()) return false;

      const steps = document.getElementsByClassName("wizard-step");
      steps[currentStep - 1].classList.remove("active");
      currentStep = currentStep + n;

      if (currentStep > 5) {
        document.getElementById("bookingWizardForm").submit();
        return false;
      }
      showStep(currentStep);
    }

    function validateForm() {
      if (currentStep === 1 && !days) {
        alert("Please select rental dates");
        return false;
      }
      if (currentStep === 4 && !document.getElementById('termsCheck').checked) {
        alert("Please agree to the terms and conditions");
        return false;
      }
      return true;
    }

    function updatePricing() {
      if (days === 0) return;

      const summaryDays = document.getElementById('summaryDays');
      const summaryFeesList = document.getElementById('summaryFeesList');
      const summaryTotal = document.getElementById('summaryTotal');

      summaryDays.innerText = `${days} days`;

      let feesHtml = '';
      let total = dailyRate * days;

      // Driver Fee
      const withDriver = document.querySelector('input[name="with_driver"]:checked').value === '1';
      if (withDriver) {
        const driverFee = 1000 * days;
        total += driverFee;
        feesHtml +=
          `<div class="d-flex justify-content-between mb-2"><span class="text-muted extra-small">Driver Fee</span><span class="small fw-bold">₹${driverFee.toLocaleString()}</span></div>`;
      }

      // Delivery Fee
      const deliveryType = document.getElementById('deliveryType').value;
      let deliveryFee = 0;
      if (deliveryType === 'airport') deliveryFee = 500;
      else if (deliveryType === 'doorstep') deliveryFee = 300;

      if (deliveryFee > 0) {
        total += deliveryFee;
        feesHtml +=
          `<div class="d-flex justify-content-between mb-2"><span class="text-muted extra-small">Delivery Fee</span><span class="small fw-bold">₹${deliveryFee.toLocaleString()}</span></div>`;
      }

      // Insurance
      const insurance = document.querySelector('input[name="insurance"]:checked').value;
      if (insurance === 'premium') {
        const insFee = 500 * days;
        total += insFee;
        feesHtml +=
          `<div class="d-flex justify-content-between mb-2"><span class="text-muted extra-small">Premium Insurance</span><span class="small fw-bold">₹${insFee.toLocaleString()}</span></div>`;
      }

      // Add-ons
      document.querySelectorAll('input[name="extras[]"]:checked').forEach(cb => {
        let addonFee = 0;
        if (cb.value === 'child_seat') addonFee = 300;
        if (cb.value === 'gps') addonFee = 200;
        total += addonFee;
        feesHtml +=
          `<div class="d-flex justify-content-between mb-2"><span class="text-muted extra-small">${cb.nextElementSibling.innerText}</span><span class="small fw-bold">₹${addonFee.toLocaleString()}</span></div>`;
      });

      // Service Fee (10%)
      const serviceFee = total * 0.10;
      total += serviceFee;
      feesHtml +=
        `<div class="d-flex justify-content-between mb-2"><span class="text-muted extra-small">Service Fee (10%)</span><span class="small fw-bold">₹${serviceFee.toLocaleString()}</span></div>`;

      summaryFeesList.innerHTML = feesHtml;
      summaryTotal.innerText = `₹${total.toLocaleString()}`;
    }

    function checkAvailability() {
      const dateInput = document.getElementById('bookingDates').value;
      const notice = document.getElementById('availabilityNotice');
      notice.innerHTML = '<i class="bx bx-loader-alt bx-spin me-1"></i> Checking...';

      fetch(`/vehicles/${vehicleId}/availability?dates=${dateInput}`)
        .then(res => res.json())
        .then(data => {
          if (data.available) {
            notice.innerHTML = `<span class="text-success"><i class="bx bxs-check-circle me-1"></i> Available!</span>`;
          } else {
            notice.innerHTML = `<span class="text-danger"><i class="bx bxs-x-circle me-1"></i> ${data.message}</span>`;
          }
        });
    }

    function fillReview() {
      document.getElementById('reviewDates').innerText = document.getElementById('bookingDates').value;
      const withDriver = document.querySelector('input[name="with_driver"]:checked').value === '1';
      document.getElementById('reviewDriver').innerText = withDriver ? 'Yes, with professional driver' : 'Self-drive';
      const deliveryText = document.getElementById('deliveryType').options[document.getElementById('deliveryType')
        .selectedIndex].text;
      document.getElementById('reviewDelivery').innerText = deliveryText;
    }
  </script>
@endsection
