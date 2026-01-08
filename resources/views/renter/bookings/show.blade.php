@extends('layouts.renter')

@section('title', 'Booking #' . $booking->id)

@section('content')
  <div class="row">
    <!-- Booking Details -->
    <div class="col-xl-8 col-lg-7 col-md-12">
      <!-- Card -->
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Booking Details</h5>
          <span
            class="badge bg-label-{{ $booking->status === 'confirmed' ? 'success' : ($booking->status === 'pending' ? 'warning' : 'secondary') }}">
            {{ ucfirst($booking->status) }}
          </span>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Vehicle</label>
              <p class="mb-0">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</p>
              <small class="text-muted">{{ $booking->vehicle->plate_number }}</small>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Dates</label>
              <p class="mb-0">{{ $booking->start_date->format('M d, Y h:i A') }}</p>
              <p class="mb-0">to {{ $booking->end_date->format('M d, Y h:i A') }}</p>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Pickup Location</label>
              <p class="mb-0">{{ $booking->pickup_location ?? 'Not specified' }}</p>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label fw-bold">Total Amount</label>
              <h5 class="text-primary mb-0">₹{{ number_format($booking->total_amount, 2) }}</h5>
            </div>
          </div>

          <hr class="my-4">

          <h6>Payments</h6>
          <div class="table-responsive">
            <table class="table table-sm table-bordered">
              <thead>
                <tr>
                  <th>Date</th>
                  <th>Method</th>
                  <th>Amount</th>
                  <th>Status</th>
                </tr>
              </thead>
              <tbody>
                @forelse($booking->payments as $payment)
                  <tr>
                    <td>{{ $payment->created_at->format('M d, Y') }}</td>
                    <td>{{ $payment->payment_method }}</td>
                    <td>₹{{ number_format($payment->amount, 2) }}</td>
                    <td>{{ ucfirst($payment->status) }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="text-center">No payments recorded.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      </div>
      @if ($booking->status === 'completed')
        <div class="card">
          <div class="card-body">
            <h5>Rate this Trip</h5>
            <form action="{{ route('renter.bookings.rate', $booking->id) }}" method="POST">
              @csrf
              <div class="mb-3">
                <label class="form-label">Rating</label>
                <select name="rating" class="form-select w-25">
                  <option value="5">5 Stars</option>
                  <option value="4">4 Stars</option>
                  <option value="3">3 Stars</option>
                  <option value="2">2 Stars</option>
                  <option value="1">1 Star</option>
                </select>
              </div>
              <div class="mb-3">
                <label class="form-label">Comment</label>
                <textarea name="comment" class="form-control" rows="3"></textarea>
              </div>
              <button type="submit" class="btn btn-primary">Submit Review</button>
            </form>
          </div>
        </div>
      @endif
    </div>

    <!-- Actions Sidebar -->
    <div class="col-xl-4 col-lg-5 col-md-12">
      <div class="card mb-4">
        <div class="card-body">
          <button class="btn btn-primary d-grid w-100 mb-3" onclick="window.print()">
            <span class="d-flex align-items-center justify-content-center text-nowrap"><i
                class="bx bx-printer me-2"></i>Print Details</span>
          </button>
          @if ($booking->status === 'pending')
            <a href="#" class="btn btn-success d-grid w-100 mb-3">
              <span class="d-flex align-items-center justify-content-center text-nowrap"><i
                  class="bx bx-dollar me-2"></i>Pay Now</span>
            </a>
          @endif

          @if ($booking->canCancel())
            <form action="{{ route('renter.bookings.cancel', $booking->id) }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-label-danger d-grid w-100">Cancel Booking</button>
            </form>
          @endif
        </div>
      </div>
      <div class="card">
        <div class="card-body">
          <h6 class="card-title fw-semibold">Support</h6>
          <p>Need help with this booking?</p>
          <a href="{{ route('contact') }}" class="btn btn-outline-secondary w-100">Contact Support</a>
        </div>
      </div>
    </div>
  </div>
@endsection
