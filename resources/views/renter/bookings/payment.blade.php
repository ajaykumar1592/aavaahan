@extends('layouts.guest')

@section('title', 'Finalize Payment')

@section('content')
  <div class="container py-5">
    <div class="row g-5">
      <!-- Payment Options -->
      <div class="col-lg-7">
        <h3 class="fw-bold mb-4">How would you like to pay?</h3>

        <!-- Promo Code -->
        <div class="card border-0 shadow-sm rounded-4 p-4 mb-4 bg-light">
          <label class="form-label fw-bold mb-2 small">Have a promo code?</label>
          <div class="input-group">
            <input type="text" id="promoCode" class="form-control" placeholder="Enter code (e.g. WELCOME10)">
            <button class="btn btn-dark px-4" type="button" onclick="applyPromo()">Apply</button>
          </div>
          <div id="promoFeedback" class="extra-small mt-2"></div>
        </div>

        <form action="{{ route('renter.bookings.process-payment', $booking->id) }}" method="POST" id="paymentForm">
          @csrf
          <div class="accordion border-0" id="paymentMethods">
            <!-- Credit/Debit Card -->
            <div class="card border-0 shadow-sm mb-3 overflow-hidden rounded-4">
              <div class="accordion-item border-0">
                <h2 class="accordion-header">
                  <button class="accordion-button bg-white fw-bold shadow-none" type="button" data-bs-toggle="collapse"
                    data-bs-target="#cardPayment">
                    <i class="bx bx-credit-card me-2 fs-4 text-primary"></i> Credit / Debit Card
                  </button>
                </h2>
                <div id="cardPayment" class="accordion-collapse collapse show" data-bs-parent="#paymentMethods">
                  <div class="accordion-body border-top p-4">
                    <div class="mb-3">
                      <label class="form-label extra-small fw-bold">CARD NUMBER</label>
                      <input type="text" class="form-control" placeholder="0000 0000 0000 0000">
                    </div>
                    <div class="row">
                      <div class="col-6">
                        <label class="form-label extra-small fw-bold">EXPIRY DATE</label>
                        <input type="text" class="form-control" placeholder="MM/YY">
                      </div>
                      <div class="col-6">
                        <label class="form-label extra-small fw-bold">CVV</label>
                        <input type="password" class="form-control" placeholder="***">
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- UPI -->
            <div class="card border-0 shadow-sm mb-3 overflow-hidden rounded-4">
              <div class="accordion-item border-0">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed bg-white fw-bold shadow-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#upiPayment">
                    <i class="bx bx-qr-scan me-2 fs-4 text-primary"></i> UPI / QR Code
                  </button>
                </h2>
                <div id="upiPayment" class="accordion-collapse collapse" data-bs-parent="#paymentMethods">
                  <div class="accordion-body border-top p-4 text-center">
                    <p class="small text-muted mb-3">Scan this QR code using any UPI app</p>
                    <img
                      src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data=AavahanPaymentID{{ $booking->id }}"
                      class="mb-3 shadow-sm p-2 bg-white rounded" alt="QR Code">
                    <div>
                      <span class="badge bg-label-primary">OR enter VPA: user@upi</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Net Banking -->
            <div class="card border-0 shadow-sm mb-3 overflow-hidden rounded-4">
              <div class="accordion-item border-0">
                <h2 class="accordion-header">
                  <button class="accordion-button collapsed bg-white fw-bold shadow-none" type="button"
                    data-bs-toggle="collapse" data-bs-target="#netBanking">
                    <i class="bx bx-buildings me-2 fs-4 text-primary"></i> Net Banking
                  </button>
                </h2>
                <div id="netBanking" class="accordion-collapse collapse" data-bs-parent="#paymentMethods">
                  <div class="accordion-body border-top p-4">
                    <select class="form-select">
                      <option selected>Select your bank</option>
                      <option>SBI</option>
                      <option>HDFC Bank</option>
                      <option>ICICI Bank</option>
                      <option>Axis Bank</option>
                    </select>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <div class="mt-5">
            <button type="submit" class="btn btn-primary btn-lg w-100 rounded-3 fw-bold py-3">
              Pay ₹<span id="displayTotal">{{ number_format($booking->total_amount) }}</span> Now
            </button>
            <p class="text-center text-muted extra-small mt-3">
              <i class="bx bx-lock-alt me-1"></i> SSL Secure 256-bit encrypted payment environment.
            </p>
          </div>
        </form>
      </div>

      <!-- Order Summary -->
      <div class="col-lg-5">
        <div class="card border-0 shadow-lg rounded-4 overflow-hidden sticky-top" style="top: 100px;">
          <div class="p-4 bg-primary text-white">
            <h5 class="fw-bold mb-0">Order Summary</h5>
          </div>
          <div class="p-4">
            <div class="d-flex gap-3 mb-4">
              <img src="{{ $booking->vehicle->thumbnail_url ?? 'https://placehold.co/100x70' }}"
                class="rounded-3 shadow-sm" width="100" height="70" style="object-fit: cover;">
              <div>
                <h6 class="fw-bold mb-1">{{ $booking->vehicle->title }}</h6>
                <div class="extra-small text-muted">{{ $booking->vehicle->year }} | {{ $booking->vehicle->type }}</div>
              </div>
            </div>

            <div class="mb-4">
              <div class="d-flex justify-content-between mb-2 small">
                <span class="text-muted">Rental Period</span>
                <span class="fw-bold">{{ $booking->start_date->format('M d') }} -
                  {{ $booking->end_date->format('M d, Y') }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2 small">
                <span class="text-muted">Booking Type</span>
                <span class="fw-bold">{{ $booking->with_driver ? 'With Driver' : 'Self Drive' }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2 small">
                <span class="text-muted">Delivery</span>
                <span class="fw-bold text-capitalize">{{ $booking->delivery_type }}</span>
              </div>
            </div>

            <hr>

            <div class="mb-2">
              <div class="d-flex justify-content-between mb-2 small">
                <span class="text-muted">Subtotal</span>
                <span class="fw-bold">₹{{ number_format($booking->total_amount / 1.1) }}</span>
              </div>
              <div class="d-flex justify-content-between mb-2 small text-success d-none" id="promoRow">
                <span class="">Promo Discount (10%)</span>
                <span class="fw-bold">-₹<span id="promoValue">0</span></span>
              </div>
              <div class="d-flex justify-content-between mb-2 small">
                <span class="text-muted">Service Fee & Taxes</span>
                <span
                  class="fw-bold">₹{{ number_format($booking->total_amount - $booking->total_amount / 1.1) }}</span>
              </div>
            </div>

            <hr>

            <div class="d-flex justify-content-between">
              <h5 class="fw-bold mb-0">Total Amount</h5>
              <h4 class="fw-bold text-primary mb-0">₹<span
                  id="summaryTotal">{{ number_format($booking->total_amount) }}</span></h4>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    function applyPromo() {
      const code = document.getElementById('promoCode').value.toUpperCase();
      const feedback = document.getElementById('promoFeedback');
      const promoRow = document.getElementById('promoRow');
      const promoValueEl = document.getElementById('promoValue');
      const summaryTotalEl = document.getElementById('summaryTotal');
      const displayTotalEl = document.getElementById('displayTotal');

      const originalTotal = {{ (float) $booking->total_amount }};

      if (code === 'WELCOME10') {
        const discount = originalTotal * 0.10;
        const newTotal = originalTotal - discount;

        feedback.innerHTML =
          '<span class="text-success"><i class="bx bx-check-circle me-1"></i> WELCOME10 applied successfully!</span>';
        promoRow.classList.remove('d-none');
        promoValueEl.innerText = discount.toLocaleString();
        summaryTotalEl.innerText = newTotal.toLocaleString();
        displayTotalEl.innerText = newTotal.toLocaleString();
      } else {
        feedback.innerHTML =
          '<span class="text-danger"><i class="bx bx-x-circle me-1"></i> Invalid or expired code.</span>';
        promoRow.classList.add('d-none');
        summaryTotalEl.innerText = originalTotal.toLocaleString();
        displayTotalEl.innerText = originalTotal.toLocaleString();
      }
    }
  </script>
@endsection
