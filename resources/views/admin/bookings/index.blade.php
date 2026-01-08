@extends('layouts.admin')

@section('title', 'Booking Management')

@section('content')
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Bookings</h5>
      <div>
        <!-- Search Form -->
        <form action="{{ route('admin.bookings.index') }}" method="GET" class="d-inline-flex">
          <input type="text" name="booking_id" class="form-control form-control-sm me-2" placeholder="Booking ID..."
            value="{{ request('booking_id') }}">
          <select name="status" class="form-select form-select-sm me-2" onchange="this.form.submit()">
            <option value="">All Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>Confirmed</option>
            <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Completed</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
          </select>
        </form>
      </div>
    </div>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>Renter</th>
            <th>Vehicle</th>
            <th>Dates</th>
            <th>Total Amount</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse($bookings as $booking)
            <tr>
              <td><strong>#{{ $booking->id }}</strong></td>
              <td>{{ $booking->renter->name ?? 'N/A' }}</td>
              <td>{{ $booking->vehicle->make ?? '' }} {{ $booking->vehicle->model ?? '' }}</td>
              <td>
                <span class="text-nowrap">{{ $booking->start_date->format('M d, Y') }}</span>
                <br>
                <small class="text-muted">to {{ $booking->end_date->format('M d, Y') }}</small>
              </td>
              <td>₹{{ number_format($booking->total_amount, 2) }}</td>
              <td>
                <span class="badge bg-label-{{ $booking->getStatusBadge() }} text-capitalize">
                  {{ $booking->status }}
                </span>
              </td>
              <td>
                <div class="dropdown">
                  <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="bx bx-dots-vertical-rounded"></i>
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('admin.bookings.show', $booking->id) }}">
                      <i class="bx bx-show me-1"></i> View Details
                    </a>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="text-center py-4">No bookings found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
      <div class="p-3">
        {{ $bookings->links() }}
      </div>
    </div>
  </div>
@endsection
