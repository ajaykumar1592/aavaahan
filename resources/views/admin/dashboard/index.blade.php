@extends('layouts.admin')

@section('title', 'Admin Dashboard')

@section('content')
  <div class="row">
    <!-- Quick Stats -->
    <div class="col-lg-3 col-md-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <h4 class="fw-bold mb-0">{{ $stats['total_users'] }}</h4>
              <small class="text-muted">Total Users</small>
            </div>
            <span class="badge bg-label-primary p-2"><i class="bx bx-user bx-sm"></i></span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <h4 class="fw-bold mb-0">{{ $stats['total_vehicles'] }}</h4>
              <small class="text-muted">Total Vehicles</small>
            </div>
            <span class="badge bg-label-success p-2"><i class="bx bx-car bx-sm"></i></span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <h4 class="fw-bold mb-0">{{ $stats['total_bookings'] }}</h4>
              <small class="text-muted">Bookings</small>
            </div>
            <span class="badge bg-label-info p-2"><i class="bx bx-calendar bx-sm"></i></span>
          </div>
        </div>
      </div>
    </div>
    <div class="col-lg-3 col-md-6 mb-4">
      <div class="card">
        <div class="card-body">
          <div class="d-flex align-items-center justify-content-between">
            <div>
              <h4 class="fw-bold mb-0">₹{{ number_format($stats['total_revenue']) }}</h4>
              <small class="text-muted">Revenue</small>
            </div>
            <span class="badge bg-label-warning p-2"><i class="bx bx-wallet bx-sm"></i></span>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Activity -->
    <div class="col-md-6 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Recent Activity</h5>
          <small class="text-muted">Last 24 Hours</small>
        </div>
        <div class="card-body">
          <ul class="list-group list-group-flush">
            @forelse($activities as $activity)
              <li class="list-group-item d-flex justify-content-between align-items-center ps-0 pe-0">
                <div class="d-flex align-items-center">
                  <div class="badge bg-label-secondary me-3 rounded p-2"><i class="bx bx-bell"></i></div>
                  <div class="d-flex flex-column">
                    <span class="fw-semibold">{{ $activity['action'] }}</span>
                    <small class="text-muted">{{ $activity['user'] }}</small>
                  </div>
                </div>
                <small class="text-muted">{{ $activity['time'] }}</small>
              </li>
            @empty
              <li class="list-group-item">No recent activity.</li>
            @endforelse
          </ul>
        </div>
      </div>
    </div>

    <!-- Analytics Chart Placeholder -->
    <div class="col-md-6 mb-4">
      <div class="card h-100">
        <div class="card-header">
          <h5 class="mb-0">System Health</h5>
        </div>
        <div class="card-body d-flex flex-column justify-content-center text-center">
          <div class="mb-3">
            <span class="badge bg-label-success rounded-pill px-3 py-2 text-uppercase">Operational</span>
          </div>
          <p>Database: <span class="text-success">Connected</span></p>
          <p>Queue Worker: <span class="text-success">Running</span></p>
          <p>Storage: <span class="text-success">Healthy</span></p>
        </div>
      </div>
    </div>
  </div>
@endsection
