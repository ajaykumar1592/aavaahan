@extends('layouts.admin')

@section('title', 'Booking Details #' . $booking->id)

@section('content')
  <div class="row">
    <div class="col-md-8">
      <div class="card mb-4">
        <h5 class="card-header">Booking Information</h5>
        <div class="card-body">
          <div class="row mb-3">
            <div class="col-sm-3 fw-bold">Status:</div>
            <div class="col-sm-9">
              <span class="badge bg-label-{{ $booking->getStatusBadge() }} text-capitalize">
                {{ $booking->status }}
              </span>
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-3 fw-bold">Dates:</div>
            <div class="col-sm-9">
              {{ $booking->start_date->format('F d, Y') }} - {{ $booking->end_date->format('F d, Y') }}
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-3 fw-bold">Total Amount:</div>
            <div class="col-sm-9 text-primary fw-bold">
              ₹{{ number_format($booking->total_amount, 2) }}
            </div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-3 fw-bold">Pickup Location:</div>
            <div class="col-sm-9">{{ $booking->pickup_location }}</div>
          </div>
          <div class="row mb-3">
            <div class="col-sm-3 fw-bold">Dropoff Location:</div>
            <div class="col-sm-9">{{ $booking->dropoff_location }}</div>
          </div>
          @if ($booking->notes)
            <div class="row mb-3">
              <div class="col-sm-3 fw-bold">Notes:</div>
              <div class="col-sm-9">{{ $booking->notes }}</div>
            </div>
          @endif
        </div>
      </div>

      <div class="card mb-4">
        <h5 class="card-header">Payments</h5>
        <div class="table-responsive">
          <table class="table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Amount</th>
                <th>Method</th>
                <th>Status</th>
                <th>Date</th>
              </tr>
            </thead>
            <tbody>
              @forelse($booking->payments as $payment)
                <tr>
                  <td>#{{ $payment->id }}</td>
                  <td>₹{{ number_format($payment->amount, 2) }}</td>
                  <td class="text-capitalize">{{ $payment->payment_method }}</td>
                  <td><span class="badge bg-label-success">{{ $payment->status }}</span></td>
                  <td>{{ $payment->created_at->format('M d, Y') }}</td>
                </tr>
              @empty
                <tr>
                  <td colspan="5" class="text-center">No matching records found</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <div class="col-md-4">
      <div class="card mb-4">
        <h5 class="card-header">Renter Details</h5>
        <div class="card-body">
          <div class="d-flex align-items-center mb-3">
            <div class="avatar avatar-md me-3">
              <span
                class="avatar-initial rounded-circle bg-label-primary">{{ substr($booking->renter->name ?? '?', 0, 1) }}</span>
            </div>
            <div>
              <h6 class="mb-0">{{ $booking->renter->name ?? 'N/A' }}</h6>
              <small class="text-muted">{{ $booking->renter->email ?? '' }}</small>
            </div>
          </div>
          <a href="{{ route('admin.users.show', $booking->user_id) }}" class="btn btn-sm btn-outline-primary w-100">View
            Profile</a>
        </div>
      </div>

      <div class="card mb-4">
        <h5 class="card-header">Vehicle Details</h5>
        <div class="card-body">
          <h6>{{ $booking->vehicle->make ?? '' }} {{ $booking->vehicle->model ?? '' }}</h6>
          <p class="mb-2">Registration: {{ $booking->vehicle->registration_number ?? 'N/A' }}</p>
          <a href="#" class="btn btn-sm btn-outline-primary w-100">View Vehicle</a>
        </div>
      </div>

      <div class="card">
        <div class="card-body text-center">
          <h5 class="mb-3">Actions</h5>
          <form action="{{ route('admin.bookings.updateStatus', $booking->id) }}" method="POST" class="mb-3">
            @csrf
            @method('PATCH')
            <div class="mb-3">
              <select name="status" class="form-select form-select-sm">
                <option value="pending" {{ $booking->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="confirmed" {{ $booking->status == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
                <option value="completed" {{ $booking->status == 'completed' ? 'selected' : '' }}>Completed</option>
                <option value="cancelled" {{ $booking->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
              </select>
            </div>
            <button type="submit" class="btn btn-primary btn-sm w-100">Update Status</button>
          </form>

          @if ($booking->canCancel())
            <form action="{{ route('admin.bookings.cancel', $booking->id) }}" method="POST">
              @csrf
              <button type="submit" class="btn btn-label-danger btn-sm w-100"
                onclick="return confirm('Are you sure you want to cancel this booking?')">Cancel Booking</button>
            </form>
          @endif
        </div>
      </div>
    </div>
  </div>
@endsection
