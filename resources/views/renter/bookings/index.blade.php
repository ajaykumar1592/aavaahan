@extends('layouts.renter')

@section('title', 'My Bookings')

@section('content')
  <div class="card">
    <h5 class="card-header">My Bookings</h5>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>ID</th>
            <th>Vehicle</th>
            <th>Dates</th>
            <th>Total</th>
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
                {{ $booking->start_date->format('d M') }} - {{ $booking->end_date->format('d M Y') }}
              </td>
              <td>₹{{ number_format($booking->total_amount, 2) }}</td>
              <td>
                @if ($booking->status === 'confirmed')
                  <span class="badge bg-label-success">Confirmed</span>
                @elseif($booking->status === 'pending')
                  <span class="badge bg-label-warning">Pending</span>
                @elseif($booking->status === 'cancelled')
                  <span class="badge bg-label-danger">Cancelled</span>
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
                    <a class="dropdown-item" href="{{ route('renter.bookings.show', $booking->id) }}">
                      <i class="bx bx-show-alt me-1"></i> View Details
                    </a>
                    @if ($booking->canCancel())
                      <a class="dropdown-item text-danger" href="javascript:void(0);"
                        onclick="event.preventDefault(); document.getElementById('cancel-form-{{ $booking->id }}').submit();">
                        <i class="bx bx-trash me-1"></i> Cancel
                      </a>
                      <form id="cancel-form-{{ $booking->id }}"
                        action="{{ route('renter.bookings.cancel', $booking->id) }}" method="POST"
                        style="display: none;">
                        @csrf
                      </form>
                    @endif
                    <a class="dropdown-item" href="{{ route('renter.bookings.invoice', $booking->id) }}">
                      <i class="bx bx-file me-1"></i> Invoice
                    </a>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center">No bookings found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
      <div class="px-4 py-3">
        {{ $bookings->links() }}
      </div>
    </div>
  </div>
@endsection
