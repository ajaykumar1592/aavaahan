@extends('layouts.guest')

@section('title', 'Terms & Policies')

@section('content')
  <!-- Hero Section -->
  <section class="py-5 bg-dark text-white text-center">
    <div class="container py-4">
      <h1 class="display-4 fw-bold">Legal & Policies</h1>
      <p class="lead opacity-75">Last Updated: December 21, 2025</p>
    </div>
  </section>

  <div class="container py-5">
    <div class="row">
      <!-- Sidebar Navigation -->
      <div class="col-lg-3 mb-4">
        <div class="nav flex-column nav-pills shadow-sm rounded-4 overflow-hidden border bg-white" id="termsTabs"
          role="tablist" aria-orientation="vertical">
          <button class="nav-link active py-3 text-start border-0 rounded-0" id="tos-tab" data-bs-toggle="tab"
            data-bs-target="#tos" type="button" role="tab">
            <i class="bx bx-file me-2"></i>Terms of Service
          </button>
          <button class="nav-link py-3 text-start border-0 rounded-0" id="privacy-tab" data-bs-toggle="tab"
            data-bs-target="#privacy" type="button" role="tab">
            <i class="bx bx-lock-shield me-2"></i>Privacy Policy
          </button>
          <button class="nav-link py-3 text-start border-0 rounded-0" id="cancellation-tab" data-bs-toggle="tab"
            data-bs-target="#cancellation" type="button" role="tab">
            <i class="bx bx-undo me-2"></i>Cancellation Policy
          </button>
          <button class="nav-link py-3 text-start border-0 rounded-0" id="insurance-tab" data-bs-toggle="tab"
            data-bs-target="#insurance" type="button" role="tab">
            <i class="bx bx-shield-quarter me-2"></i>Insurance Terms
          </button>
        </div>

        <div class="mt-4 d-grid">
          <button onclick="window.print()" class="btn btn-outline-secondary rounded-pill">
            <i class="bx bx-printer me-2"></i>Print Version
          </button>
        </div>
      </div>

      <!-- Content Area -->
      <div class="col-lg-9">
        <div class="card border-0 shadow-sm rounded-4">
          <div class="card-body p-4 p-md-5">
            <div class="tab-content" id="termsTabsContent">
              <!-- Terms of Service -->
              <div class="tab-pane fade show active" id="tos" role="tabpanel">
                <h2 class="fw-bold mb-4">Terms of Service</h2>
                <p class="lead text-muted mb-4">Please read these terms carefully before using the Aavahan platform.</p>

                <h5 class="fw-bold">1. Agreement to Terms</h5>
                <p class="text-muted mb-4">By accessing or using Aavahan, you agree to be bound by these Terms of Service
                  and all applicable laws and regulations. If you do not agree with any of these terms, you are prohibited
                  from using or accessing this site.</p>

                <h5 class="fw-bold">2. Use License</h5>
                <ul class="text-muted mb-4">
                  <li>The vehicles listed on Aavahan are for personal use only unless otherwise specified.</li>
                  <li>Users must be at least 21 years of age and hold a valid permanent driving license.</li>
                  <li>Sub-leasing or sharing the vehicle with unverified users is strictly prohibited.</li>
                </ul>

                <h5 class="fw-bold">3. User Conduct</h5>
                <p class="text-muted mb-4">Users are expected to treat vehicles with respect. Any damage caused during the
                  rental period is the sole responsibility of the renter as per the agreed insurance terms.</p>
              </div>

              <!-- Privacy Policy -->
              <div class="tab-pane fade" id="privacy" role="tabpanel">
                <h2 class="fw-bold mb-4">Privacy Policy</h2>
                <p class="text-muted mb-4">Your privacy is important to us. This policy explains how we collect, use, and
                  protect your personal information.</p>

                <h5 class="fw-bold">Information We Collect</h5>
                <p class="text-muted mb-4">We collect information provided during registration (Name, Email, Phone, ID
                  proofs) and usage data (booking history, location data during active trips).</p>

                <h5 class="fw-bold">How We Use Data</h5>
                <ul class="text-muted mb-4">
                  <li>To facilitate bookings and identity verification.</li>
                  <li>To improve our platform and user experience.</li>
                  <li>To comply with legal requirements and prevent fraud.</li>
                </ul>
              </div>

              <!-- Cancellation -->
              <div class="tab-pane fade" id="cancellation" role="tabpanel">
                <h2 class="fw-bold mb-4">Cancellation Policy</h2>
                <div class="table-responsive">
                  <table class="table table-bordered">
                    <thead class="bg-light">
                      <tr>
                        <th>Time of Cancellation</th>
                        <th>Refund Amount</th>
                      </tr>
                    </thead>
                    <tbody class="text-muted">
                      <tr>
                        <td>More than 24 hours before trip start</td>
                        <td>100% Refund (Excluding processing fees)</td>
                      </tr>
                      <tr>
                        <td>Within 24 hours of trip start</td>
                        <td>50% Refund</td>
                      </tr>
                      <tr>
                        <td>After trip start / No-show</td>
                        <td>No Refund</td>
                      </tr>
                    </tbody>
                  </table>
                </div>
              </div>

              <!-- Insurance -->
              <div class="tab-pane fade" id="insurance" role="tabpanel">
                <h2 class="fw-bold mb-4">Insurance Terms</h2>
                <p class="text-muted mb-4">Aavahan provides curated insurance plans to protect both owners and renters.
                </p>
                <div class="alert alert-info rounded-3">
                  <strong>Note:</strong> Standard insurance coverage is included in your booking fee. Premium protection
                  is available as an add-on during checkout.
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <style>
    .nav-pills .nav-link.active {
      background-color: var(--bs-primary);
      color: white;
    }

    .nav-pills .nav-link {
      color: var(--bs-body-color);
    }

    @media print {

      .nav-pills,
      .bg-dark,
      .btn-outline-secondary,
      hr {
        display: none !important;
      }

      .col-lg-3 {
        display: none !important;
      }

      .col-lg-9 {
        width: 100% !important;
      }

      body {
        background: white !important;
      }

      .card {
        box-shadow: none !important;
        border: 0 !important;
      }
    }
  </style>
@endsection
