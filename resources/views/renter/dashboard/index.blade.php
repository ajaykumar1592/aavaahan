@extends('layouts.renter')

@section('title', 'Renter Dashboard')

@section('content')
  <div class="row">
    <!-- Welcome Banner -- >
      <div class="col-12 mb-4">
          <div class="card bg-label-primary text-white">
              <div class="card-body">
                  <h4 class="card-title text-primary mb-2">Welcome back, {{ Auth::user()->name }}! 🎉</h4>
                  <p class="text-primary mb-4">You have active bookings coming up. Check your schedule.</p>
                  <a href="{{ route('renter.vehicles.index') }}" class="btn btn-sm btn-primary">Book New Vehicle</a>
              </div>
          </div>
      </div>

      <!-- Stats Cards -->
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span>Total Bookings</span>
              <div class="d-flex align-items-end mt-2">
                <h4 class="mb-0 me-2">{{ $upcomingTrips->count() + 5 }}</h4> <!-- Placeholder count -->
                <small class="text-success">(+2)</small>
              </div>
              <small>Lifetime</small>
            </div>
            <span class="badge bg-label-primary rounded p-2">
              <i class="bx bx-calendar-check bx-sm"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span>Upcoming Trips</span>
              <div class="d-flex align-items-end mt-2">
                <h4 class="mb-0 me-2">{{ $upcomingTrips->count() }}</h4>
              </div>
              <small>Scheduled</small>
            </div>
            <span class="badge bg-label-info rounded p-2">
              <i class="bx bx-car bx-sm"></i>
            </span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-start justify-content-between">
            <div class="content-left">
              <span>Wallet Balance</span>
              <div class="d-flex align-items-end mt-2">
                <h4 class="mb-0 me-2">₹1,200</h4>
              </div>
              <small>Available</small>
            </div>
            <span class="badge bg-label-success rounded p-2">
              <i class="bx bx-wallet bx-sm"></i>
            </span>
          </div>
        </div>
      </div>
    </div>

    <!-- Upcoming Trips Table -->
    <div class="col-md-12 col-lg-8 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h5 class="card-title m-0 me-2">Upcoming Trips</h5>
        </div>
        <div class="table-responsive text-nowrap">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Vehicle</th>
                <th>Dates</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody class="table-border-bottom-0">
              @forelse($upcomingTrips as $booking)
                <tr>
                  <td>
                    <div class="d-flex align-items-center">
                      <div class="avatar avatar-sm me-2">
                        @if ($booking->vehicle->images && count($booking->vehicle->images) > 0)
                          <img src="{{ Storage::url($booking->vehicle->images[0]) }}" alt="Avatar"
                            class="rounded-circle">
                        @else
                          <span
                            class="avatar-initial rounded-circle bg-label-secondary">{{ substr($booking->vehicle->brand, 0, 2) }}</span>
                        @endif
                      </div>
                      <div class="d-flex flex-column">
                        <span class="fw-semibold">{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</span>
                        <small class="text-muted">{{ $booking->vehicle->plate_number }}</small>
                      </div>
                    </div>
                  </td>
                  <td>
                    <div class="d-flex flex-column">
                      <span>{{ $booking->start_date->format('M d, Y') }}</span>
                      <small class="text-muted">to {{ $booking->end_date->format('M d') }}</small>
                    </div>
                  </td>
                  <td><span class="badge bg-label-primary me-1">{{ $booking->status }}</span></td>
                  <td>
                    <a href="{{ route('renter.bookings.show', $booking->id) }}" class="btn btn-sm btn-icon item-edit"><i
                        class="bx bx-show"></i></a>
                  </td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center py-4">No upcoming trips.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>

    <!-- Recommended Vehicles -->
    <div class="col-md-12 col-lg-4 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h5 class="card-title m-0 me-2">Recommended</h5>
          <a href="{{ route('renter.vehicles.index') }}" class="small">View All</a>
        </div>
        <div class="card-body">
          <ul class="list-unstyled mb-0">
            @foreach ($recommendedVehicles as $vehicle)
              <li class="d-flex mb-4 pb-1">
                <div class="avatar flex-shrink-0 me-3">
                  @if ($vehicle->images && count($vehicle->images) > 0)
                    <img src="{{ Storage::url($vehicle->images[0]) }}" alt="User" class="rounded">
                  @else
                    <span class="avatar-initial rounded bg-label-secondary"><i class='bx bx-car'></i></span>
                  @endif
                </div>
                <div class="d-flex w-100 flex-wrap align-items-center justify-content-between gap-2">
                  <div class="me-2">
                    <h6 class="mb-0">{{ $vehicle->brand }} {{ $vehicle->model }}</h6>
                    <small class="text-muted">{{ $vehicle->location }}</small>
                  </div>
                  <div class="user-progress text-end">
                    <h6 class="mb-0">₹{{ number_format($vehicle->daily_rate) }}</h6>
                    <a href="{{ route('renter.vehicles.show', $vehicle->id) }}" class="small text-primary">Book</a>
                  </div>
                </div>
              </li>
            @endforeach
          </ul>
        </div>
      </div>
    </div>
  </div>
@endsection
