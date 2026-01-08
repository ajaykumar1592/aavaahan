@extends('layouts.owner')

@section('title', 'Driver Management')

@section('content')
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Drivers</h5>
      <a href="{{ route('owner.drivers.create') }}" class="btn btn-primary">
        <i class="bx bx-plus me-1"></i> Add Driver
      </a>
    </div>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Name</th>
            <th>License</th>
            <th>Phone</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse($drivers as $driver)
            <tr>
              <td>
                <div class="d-flex justify-content-start align-items-center">
                  <div class="avatar-wrapper">
                    <div class="avatar me-2">
                      <img src="{{ $driver->photo_url ?? asset('assets/img/avatars/1.png') }}" alt="Avatar"
                        class="rounded-circle">
                    </div>
                  </div>
                  <div class="d-flex flex-column">
                    <span class="text-truncate fw-semibold">{{ $driver->name }}</span>
                    <small class="text-muted">{{ $driver->status }}</small>
                  </div>
                </div>
              </td>
              <td>{{ $driver->license_number }}</td>
              <td>{{ $driver->phone }}</td>
              <td>
                <span class="badge bg-label-{{ $driver->status == 'active' ? 'success' : 'warning' }}">
                  {{ ucfirst($driver->status) }}
                </span>
              </td>
              <td>
                <div class="dropdown">
                  <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="bx bx-dots-vertical-rounded"></i>
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-menu-item dropdown-item" href="{{ route('owner.drivers.edit', $driver->id) }}">
                      <i class="bx bx-edit-alt me-1"></i> Edit
                    </a>
                    <a class="dropdown-item" href="{{ route('owner.drivers.schedule', $driver->id) }}">
                      <i class="bx bx-calendar me-1"></i> Schedule
                    </a>
                    <a class="dropdown-item" href="{{ route('owner.drivers.documents', $driver->id) }}">
                      <i class="bx bx-file me-1"></i> Documents
                    </a>
                    <a class="dropdown-item" href="{{ route('owner.drivers.availability', $driver->id) }}">
                      <i class="bx bx-time me-1"></i> Availability
                    </a>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center py-4">No drivers added yet. <a
                  href="{{ route('owner.drivers.create') }}">Add your first driver</a></td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
    <div class="card-footer">
      {{ $drivers->links() }}
    </div>
  </div>
@endsection
