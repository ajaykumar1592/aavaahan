@extends('layouts.admin')

@section('title', 'User Details - ' . $user->name)

@section('content')
  <div class="row">
    <!-- User Overview -->
    <div class="col-xl-4 col-lg-5 col-md-5 order-1 order-md-0">
      <!-- User Card -->
      <div class="card mb-4">
        <div class="card-body">
          <div class="user-avatar-section">
            <div class="d-flex align-items-center flex-column">
              <div class="avatar avatar-xl mb-3">
                <span class="avatar-initial rounded-circle bg-label-primary fs-1">{{ substr($user->name, 0, 1) }}</span>
              </div>
              <div class="user-info text-center">
                <h4 class="mb-2">{{ $user->name }}</h4>
                <span class="badge bg-label-secondary text-capitalize">{{ $user->role }}</span>
              </div>
            </div>
          </div>
          <div class="d-flex justify-content-around flex-wrap my-4 py-3 border-top border-bottom">
            <div class="d-flex align-items-start mt-3 gap-3">
              <span class="badge bg-label-primary p-2 rounded"><i class="bx bx-car fs-4"></i></span>
              <div>
                <h5 class="mb-0">{{ $user->vehicles->count() }}</h5>
                <span>Vehicles</span>
              </div>
            </div>
            <div class="d-flex align-items-start mt-3 gap-3">
              <span class="badge bg-label-primary p-2 rounded"><i class="bx bx-check fs-4"></i></span>
              <div>
                <h5 class="mb-0">{{ $user->bookings->count() }}</h5>
                <span>Bookings</span>
              </div>
            </div>
          </div>
          <h5 class="pb-2 border-bottom mb-4">Details</h5>
          <div class="info-container">
            <ul class="list-unstyled">
              <li class="mb-3">
                <span class="fw-bold me-2">Email:</span>
                <span>{{ $user->email }}</span>
              </li>
              <li class="mb-3">
                <span class="fw-bold me-2">Status:</span>
                @if ($user->status == 'active')
                  <span class="badge bg-label-success">Active</span>
                @else
                  <span class="badge bg-label-danger">Suspended</span>
                @endif
              </li>
              <li class="mb-3">
                <span class="fw-bold me-2">Phone:</span>
                <span>{{ $user->phone ?? 'N/A' }}</span>
              </li>
              <li class="mb-3">
                <span class="fw-bold me-2">Joined:</span>
                <span>{{ $user->created_at->format('M d, Y') }}</span>
              </li>
            </ul>
            <div class="d-flex justify-content-center pt-3">
              <a href="{{ route('admin.users.edit', $user->id) }}" class="btn btn-primary me-3">Edit</a>
              @if ($user->status === 'active')
                <form action="{{ route('admin.users.suspend', $user->id) }}" method="POST">
                  @csrf
                  <button type="submit" class="btn btn-label-danger suspend-user">Suspend</button>
                </form>
              @else
                <form action="{{ route('admin.users.changeStatus', $user->id) }}" method="POST">
                  @csrf
                  <input type="hidden" name="status" value="active">
                  <button type="submit" class="btn btn-label-success">Activate</button>
                </form>
              @endif
            </div>
          </div>
        </div>
      </div>
    </div>
    <!--/ User Overview -->

    <!-- User Content -->
    <div class="col-xl-8 col-lg-7 col-md-7 order-0 order-md-1">
      <!-- Profile Info -->
      <div class="card mb-4">
        <h5 class="card-header">Profile Information</h5>
        <div class="card-body">
          <div class="row">
            <div class="col-md-6 mb-3">
              <label class="form-label text-muted">Address</label>
              <p class="fw-semibold">{{ $user->profile?->address ?? 'Not provided' }}</p>
            </div>
            <div class="col-md-6 mb-3">
              <label class="form-label text-muted">City/State</label>
              <p class="fw-semibold">
                @if ($user->profile && ($user->profile->city || $user->profile->state))
                  {{ $user->profile->city ?? '' }}@if ($user->profile->city && $user->profile->state)
                    ,
                  @endif{{ $user->profile->state ?? '' }}
                @else
                  Not provided
                @endif
              </p>
            </div>
            <div class="col-12 mb-3">
              <label class="form-label text-muted">Bio</label>
              <p class="fw-semibold">{{ $user->profile?->bio ?? 'No bio available' }}</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Vehicles List -->
      @if ($user->isOwner() || $user->vehicles->count() > 0)
        <div class="card mb-4">
          <h5 class="card-header">Vehicles</h5>
          <div class="table-responsive">
            <table class="table table-hover">
              <thead>
                <tr>
                  <th>Vehicle</th>
                  <th>Status</th>
                  <th>Registration</th>
                </tr>
              </thead>
              <tbody>
                @forelse($user->vehicles as $vehicle)
                  <tr>
                    <td>{{ $vehicle->make }} {{ $vehicle->model }} ({{ $vehicle->year }})</td>
                    <td><span class="badge bg-label-info">{{ $vehicle->status }}</span></td>
                    <td>{{ $vehicle->registration_number }}</td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="3" class="text-center">No vehicles listed.</td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </div>
      @endif

      <!-- Recent Bookings -->
      <div class="card mb-4">
        <h5 class="card-header">Recent Bookings</h5>
        <div class="table-responsive text-nowrap">
          <table class="table table-hover">
            <thead>
              <tr>
                <th>Booking ID</th>
                <th>Vehicle</th>
                <th>Dates</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($user->bookings as $booking)
                <tr>
                  <td>#{{ $booking->id }}</td>
                  <td>{{ $booking->vehicle->make }} {{ $booking->vehicle->model }}</td>
                  <td>{{ $booking->start_date->format('M d') }} - {{ $booking->end_date->format('M d') }}</td>
                  <td><span class="badge bg-label-primary text-capitalize">{{ $booking->status }}</span></td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center">No bookings found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
        </div>
      </div>
    </div>
    <!--/ User Content -->
  </div>
@endsection
