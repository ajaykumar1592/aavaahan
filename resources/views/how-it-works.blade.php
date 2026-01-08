@extends('layouts.guest')

@section('title', 'How It Works')

@section('content')
  <!-- Hero Section -->
  <section class="py-5 bg-primary text-white text-center">
    <div class="container py-4">
      <h1 class="display-4 fw-bold">How Aavahan Works</h1>
      <p class="lead opacity-75">Your journey to seamless vehicle sharing starts here.</p>
    </div>
  </section>

  <!-- Renter & Owner Tabs -->
  <div class="container py-5">
    <div class="row justify-content-center">
      <div class="col-lg-10">
        <ul class="nav nav-pills nav-justified mb-5 shadow-sm rounded-pill p-1 bg-light" id="howItWorksTabs" role="tablist">
          <li class="nav-item" role="presentation">
            <button class="nav-link active rounded-pill fw-bold py-3" id="renter-tab" data-bs-toggle="tab"
              data-bs-target="#renter-content" type="button" role="tab">
              <i class="bx bx-user me-2"></i>For Renters
            </button>
          </li>
          <li class="nav-item" role="presentation">
            <button class="nav-link rounded-pill fw-bold py-3" id="owner-tab" data-bs-toggle="tab"
              data-bs-target="#owner-content" type="button" role="tab">
              <i class="bx bx-car me-2"></i>For Owners
            </button>
          </li>
        </ul>

        <div class="tab-content" id="howItWorksContent">
          <!-- Renter Content -->
          <div class="tab-pane fade show active" id="renter-content" role="tabpanel">
            <div class="row g-5">
              <div class="col-md-6">
                <div class="d-flex mb-5">
                  <div class="flex-shrink-0 bg-primary-light rounded-circle p-3 text-primary me-4">
                    <span class="h4 mb-0 fw-bold">01</span>
                  </div>
                  <div>
                    <h4 class="fw-bold">Search & Select</h4>
                    <p class="text-muted">Browse our wide range of verified vehicles. Filter by type, fuel, transmission,
                      or even location to find your perfect match.</p>
                  </div>
                </div>
                <div class="d-flex mb-5">
                  <div class="flex-shrink-0 bg-primary-light rounded-circle p-3 text-primary me-4">
                    <span class="h4 mb-0 fw-bold">02</span>
                  </div>
                  <div>
                    <h4 class="fw-bold">Book & Pay</h4>
                    <p class="text-muted">Select your dates, add extras like insurance or delivery, and pay securely via
                      card, UPI, or net banking. Instant confirmation for your peace of mind.</p>
                  </div>
                </div>
                <div class="d-flex mb-5">
                  <div class="flex-shrink-0 bg-primary-light rounded-circle p-3 text-primary me-4">
                    <span class="h4 mb-0 fw-bold">03</span>
                  </div>
                  <div>
                    <h4 class="fw-bold">Pick Up & Drive</h4>
                    <p class="text-muted">Meet the owner at the pickup point or have the vehicle delivered. Use our secure
                      digital verification (QR Code) for a quick hand-off.</p>
                  </div>
                </div>
                <div class="d-flex">
                  <div class="flex-shrink-0 bg-primary-light rounded-circle p-3 text-primary me-4">
                    <span class="h4 mb-0 fw-bold">04</span>
                  </div>
                  <div>
                    <h4 class="fw-bold">Return & Review</h4>
                    <p class="text-muted">Return the vehicle at the agreed time, end your trip in the app, and share your
                      experience to help the community grow.</p>
                  </div>
                </div>
              </div>
              <div class="col-md-6">
                <img src="https://images.unsplash.com/photo-1449965408869-eaa3f722e40d?auto=format&fit=crop&q=80&w=800"
                  class="img-fluid rounded-4 shadow" alt="Renter Guide">
              </div>
            </div>
          </div>

          <!-- Owner Content -->
          <div class="tab-pane fade" id="owner-content" role="tabpanel">
            <div class="row g-5">
              <div class="col-md-6 order-md-2">
                <div class="d-flex mb-5">
                  <div class="flex-shrink-0 bg-success-light rounded-circle p-3 text-success me-4">
                    <span class="h4 mb-0 fw-bold">01</span>
                  </div>
                  <div>
                    <h4 class="fw-bold">List Your Vehicle</h4>
                    <p class="text-muted">Upload high-quality photos, set your price, and list your vehicle's features.
                      We'll handle the verification to get you live quickly.</p>
                  </div>
                </div>
                <div class="d-flex mb-5">
                  <div class="flex-shrink-0 bg-success-light rounded-circle p-3 text-success me-4">
                    <span class="h4 mb-0 fw-bold">02</span>
                  </div>
                  <div>
                    <h4 class="fw-bold">Get Bookings</h4>
                    <p class="text-muted">Receive and manage booking requests directly from your dashboard. Chat with
                      renters to finalize details.</p>
                  </div>
                </div>
                <div class="d-flex mb-5">
                  <div class="flex-shrink-0 bg-success-light rounded-circle p-3 text-success me-4">
                    <span class="h4 mb-0 fw-bold">03</span>
                  </div>
                  <div>
                    <h4 class="fw-bold">Manage Trips</h4>
                    <p class="text-muted">Coordinate pickups and returns seamlessly. Our digital hand-off process ensures
                      security for your asset.</p>
                  </div>
                </div>
                <div class="d-flex">
                  <div class="flex-shrink-0 bg-success-light rounded-circle p-3 text-success me-4">
                    <span class="h4 mb-0 fw-bold">04</span>
                  </div>
                  <div>
                    <h4 class="fw-bold">Earn Money</h4>
                    <p class="text-muted">Receive your earnings directly in your bank account after마다 trip completion.
                      Transparent fee structure with no hidden costs.</p>
                  </div>
                </div>
              </div>
              <div class="col-md-6 order-md-1">
                <img src="https://images.unsplash.com/photo-1549317661-bd32c8ce0db2?auto=format&fit=crop&q=80&w=800"
                  class="img-fluid rounded-4 shadow" alt="Owner Guide">
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Trust & Safety Section -->
  <section class="py-5 bg-light">
    <div class="container py-5 text-center">
      <h2 class="fw-bold mb-5">Your Safety is Our Priority</h2>
      <div class="row g-4">
        <div class="col-md-3">
          <i class="bx bx-check-shield display-4 text-primary mb-3"></i>
          <h5 class="fw-bold">Verified Users</h5>
          <p class="text-muted small">Comprehensive ID and background checks for all members.</p>
        </div>
        <div class="col-md-3">
          <i class="bx bx-lock-alt display-4 text-primary mb-3"></i>
          <h5 class="fw-bold">Secure Payments</h5>
          <p class="text-muted small">Banking-grade encryption for all financial transactions.</p>
        </div>
        <div class="col-md-3">
          <i class="bx bx-support display-4 text-primary mb-3"></i>
          <h5 class="fw-bold">24/7 Support</h5>
          <p class="text-muted small">Dedicated support team available around the clock.</p>
        </div>
        <div class="col-md-3">
          <i class="bx bx-car display-4 text-primary mb-3"></i>
          <h5 class="fw-bold">Comprehensive Insurance</h5>
          <p class="text-muted small">Worry-free trips with our curated insurance plans.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- Final CTA -->
  <section class="py-5 text-center">
    <div class="container py-5">
      <h2 class="fw-bold mb-4">Ready to start your adventure?</h2>
      <div class="d-flex justify-content-center gap-3">
        <a href="{{ route('register', ['role' => 'renter']) }}" class="btn btn-primary btn-lg rounded-pill px-5">Start
          Renting</a>
        <a href="{{ route('register', ['role' => 'owner']) }}"
          class="btn btn-outline-primary btn-lg rounded-pill px-5">Become an Owner</a>
      </div>
    </div>
  </section>

  <style>
    .bg-primary-light {
      background-color: rgba(105, 108, 255, 0.1);
    }

    .bg-success-light {
      background-color: rgba(113, 221, 55, 0.1);
    }

    .nav-pills .nav-link.active {
      background-color: white;
      color: var(--bs-primary);
    }
  </style>
@endsection
