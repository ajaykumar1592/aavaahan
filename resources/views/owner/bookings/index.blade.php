@extends('layouts.owner')

@section('title', 'Manage Bookings')

@section('content')
  <div class="card">
    <h5 class="card-header">Booking Requests</h5>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>Vehicle</th>
            <th>Renter</th>
            <th>Dates</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse($bookings as $booking)
            <tr>
              <td><strong>#{{ $booking->id }}</strong></td>
              <td>{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</td>
              <td>
                <div class="d-flex flex-column">
                  <span class="fw-semibold">{{ $booking->renter->name }}</span>
                  <small class="text-muted">{{ $booking->renter->phone }}</small>
                </div>
              </td>
              <td>
                {{ $booking->start_date->format('M d') }} - {{ $booking->end_date->format('M d') }}
              </td>
              <td>
                @if ($booking->status === 'pending')
                  <span class="badge bg-label-warning">Pending Request</span>
                @elseif($booking->status === 'confirmed')
                  <span class="badge bg-label-success">Confirmed</span>
                @else
                  <span class="badge bg-label-secondary">{{ ucfirst($booking->status) }}</span>
                @endif
              </td>
              <td>
                <div class="dropdown">
                  <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="bx bx-dots-vertical-rounded"></i>
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('owner.bookings.show', $booking->id) }}">View Details</a>
                    @if ($booking->status === 'pending')
                      <div class="dropdown-divider"></div>
                      <a class="dropdown-item text-success" href="{{ route('owner.bookings.accept', $booking->id) }}">
                        <i class="bx bx-check me-1"></i> Accept
                      </a>
                      <form action="{{ route('owner.bookings.reject', $booking->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="dropdown-item text-danger">
                          <i class="bx bx-x me-1"></i> Reject
                        </button>
                      </form>
                    @endif
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-4">No bookings found.</td>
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
