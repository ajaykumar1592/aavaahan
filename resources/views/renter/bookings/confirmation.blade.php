@extends('layouts.guest')

@section('title', 'Booking Confirmed!')

@section('content')
  <div class="container py-5">
    <div class="text-center mb-5">
      <div class="mb-4">
        <div class="display-1 text-success"><i class="bx bxs-check-circle"></i></div>
      </div>
      <h1 class="fw-bold">Booking Confirmed!</h1>
      <p class="text-muted fs-5">Your ride is ready. Pack your bags and get ready for the adventure!</p>
      <div class="mt-3">
        <span class="badge bg-light text-dark fs-6 p-2 px-3 border">Booking ID:
          #BK-{{ str_pad($booking->id, 5, '0', STR_PAD_LEFT) }}</span>
      </div>
    </div>

    <div class="row g-4 justify-content-center">
      <!-- Main Details -->
      <div class="col-lg-8">
        <div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
          <div class="row g-0">
            <div class="col-md-4">
              <img src="{{ $booking->vehicle->thumbnail_url ?? 'https://placehold.co/600x400' }}" class="h-100 w-100"
                style="object-fit: cover;" alt="Vehicle">
            </div>
            <div class="col-md-8">
              <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                  <div>
                    <h4 class="fw-bold mb-1">{{ $booking->vehicle->title }}</h4>
                    <span class="badge bg-label-primary">{{ $booking->vehicle->type }}</span>
                  </div>
                  <div class="text-end">
                    <div class="fw-bold text-primary fs-5">₹{{ number_format($booking->total_amount) }}</div>
                    <div class="extra-small text-muted">Total Paid</div>
                  </div>
                </div>

                <div class="row g-3">
                  <div class="col-6">
                    <div class="small text-muted mb-1">PICKUP</div>
                    <div class="small fw-bold">{{ $booking->start_date->format('l, M d, Y') }}</div>
                    <div class="extra-small opacity-75">10:00 AM</div>
                  </div>
                  <div class="col-6">
                    <div class="small text-muted mb-1">RETURN</div>
                    <div class="small fw-bold">{{ $booking->end_date->format('l, M d, Y') }}</div>
                    <div class="extra-small opacity-75">06:00 PM</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- Next Steps -->
        <h5 class="fw-bold mb-3 mt-5">Next Steps</h5>
        <div class="row g-4">
          <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
              <div class="d-flex align-items-center mb-3">
                <i class="bx bx-file fs-2 text-primary me-3"></i>
                <h6 class="mb-0 fw-bold">Upload Documents</h6>
              </div>
              <p class="small text-muted">Please upload your ID proof and Driving License in the dashboard for
                verification.</p>
              <a href="{{ route('renter.dashboard') }}" class="btn btn-outline-primary btn-sm rounded-3">Upload Now</a>
            </div>
          </div>
          <div class="col-md-6">
            <div class="card border-0 shadow-sm p-4 rounded-4 h-100">
              <div class="d-flex align-items-center mb-3">
                <i class="bx bx-message-detail fs-2 text-primary me-3"></i>
                <h6 class="mb-0 fw-bold">Contact Owner</h6>
              </div>
              <p class="small text-muted">Need a custom pickup point? Message {{ $booking->vehicle->owner->name }}
                directly.</p>
              <button class="btn btn-outline-primary btn-sm rounded-3">Message Host</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Sidebar Actions -->
      <div class="col-lg-4">
        <div class="card border-0 shadow-sm rounded-4 p-4 text-center mb-4">
          <h6 class="fw-bold mb-3">Pickup QR Code</h6>
          <div class="bg-light p-3 rounded-3 mb-3 d-inline-block">
            <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=AavahanBooking{{ $booking->id }}"
              class="img-fluid" alt="Pickup QR">
          </div>
          <p class="extra-small text-muted">Show this QR code at the time of pickup for identity verification.</p>
          <hr>
          <div class="d-grid gap-2">
            <button class="btn btn-dark rounded-3"><i class="bx bx-download me-2"></i> Download Receipt</button>
            <button class="btn btn-outline-primary rounded-3"><i class="bx bx-calendar-plus me-2"></i> Add to
              Calendar</button>
          </div>
        </div>

        <div class="card border-0 bg-primary text-white p-4 rounded-4 shadow-sm text-center">
          <h6 class="fw-bold mb-2">Invite Friends</h6>
          <p class="small opacity-75 mb-3">Share your travel plans and get ₹500 off on your next trip!</p>
          <button class="btn btn-white btn-sm fw-bold rounded-3 text-primary px-4">Share Booking</button>
        </div>
      </div>
    </div>

    <div class="mt-5 text-center">
      <a href="{{ route('renter.dashboard') }}" class="btn btn-link text-muted"><i class="bx bx-home-alt me-1"></i> Go to
        Dashboard</a>
    </div>
  </div>
@endsection
