@extends('layouts.owner')

@section('title', 'Owner Dashboard')

@section('content')
  <div class="row">
    <!-- Earnings Overview -->
    <div class="col-md-12 col-lg-8 mb-4">
      <div class="card h-100">
        <div class="card-header d-flex align-items-center justify-content-between">
          <h5 class="card-title m-0 me-2">Earnings Overview</h5>
          <div class="dropdown">
            <button class="btn p-0" type="button" id="earningsReportsId" data-bs-toggle="dropdown" aria-haspopup="true"
              aria-expanded="false">
              <i class="bx bx-dots-vertical-rounded"></i>
            </button>
            <div class="dropdown-menu dropdown-menu-end" aria-labelledby="earningsReportsId">
              <a class="dropdown-item" href="javascript:void(0);">View Report</a>
              <a class="dropdown-item" href="javascript:void(0);">Payouts</a>
            </div>
          </div>
        </div>
        <div class="card-body">
          <!-- Real chart implementation would utilize Chart.js here with $earningsChart data -->
          <canvas id="earningsChart" style="max-height: 300px;"></canvas>
        </div>
      </div>
    </div>

    <!-- Metrics -->
    <div class="col-md-12 col-lg-4 mb-4">
      <div class="row g-4">
        <div class="col-6 col-sm-6 col-md-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex align-items-start justify-content-between">
                <div class="content-left">
                  <span>Total Revenue</span>
                  <div class="d-flex align-items-end mt-2">
                    <h4 class="mb-0 me-2">₹{{ number_format($stats['total_earnings'] ?? 0, 2) }}</h4>
                    <small class="text-success">(+29%)</small>
                  </div>
                  <small>Last month</small>
                </div>
                <span class="badge bg-label-primary rounded p-2">
                  <i class="bx bx-dollar bx-sm"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
        <div class="col-6 col-sm-6 col-md-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex align-items-start justify-content-between">
                <div class="content-left">
                  <span>Active Bookings</span>
                  <div class="d-flex align-items-end mt-2">
                    <h4 class="mb-0 me-2">{{ $stats['active_bookings'] ?? 0 }}</h4>
                  </div>
                  <small>Current</small>
                </div>
                <span class="badge bg-label-info rounded p-2">
                  <i class="bx bx-calendar bx-sm"></i>
                </span>
              </div>
            </div>
          </div>
        </div>
        <div class="col-12">
          <div class="card">
            <div class="card-body">
              <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="fw-semibold">Occupancy Rate</span>
                <span class="badge bg-label-success">Available</span>
              </div>
              <div class="progress mb-3" style="height: 10px;">
                <div class="progress-bar" role="progressbar" style="width: 65%" aria-valuenow="65" aria-valuemin="0"
                  aria-valuemax="100"></div>
              </div>
              <small>65% of your fleet is currently rented.</small>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Recent Requests -->
    <div class="col-md-12 mb-4">
      <div class="card">
        <h5 class="card-header">Booking Requests</h5>
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th>Vehicle</th>
                <th>Renter</th>
                <th>Dates</th>
                <th>Amount</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              <!-- This would ideally loop through pending bookings -->
              <tr>
                <td>
                  <div class="d-flex align-items-center">
                    <img src="https://placehold.co/50" alt="" class="rounded-circle me-3" width="30">
                    <div>
                      <span class="fw-bold">Tata Nexon</span>
                      <div class="small text-muted">KA05MZ1234</div>
                    </div>
                  </div>
                </td>
                <td>John Doe</td>
                <td>Dec 25 - Dec 28</td>
                <td>₹4,500</td>
                <td><span class="badge bg-label-warning">Pending</span></td>
                <td>
                  <button class="btn btn-sm btn-success">Accept</button>
                  <button class="btn btn-sm btn-outline-danger">Reject</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>

  @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
      const ctx = document.getElementById('earningsChart').getContext('2d');
      const earningsChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: @json($earningsChart['labels']),
          datasets: [{
            label: 'Earnings (₹)',
            data: @json($earningsChart['data']),
            borderColor: '#696cff',
            tension: 0.4,
            fill: false
          }]
        },
        options: {
          responsive: true,
          plugins: {
            legend: {
              display: false
            }
          }
        }
      });
    </script>
  @endpush
@endsection
