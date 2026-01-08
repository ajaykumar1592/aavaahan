@extends('layouts.owner')

@section('title', 'My Vehicles')

@section('content')
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">My Vehicles</h5>
      <a href="{{ route('owner.vehicles.create') }}" class="btn btn-primary">
        <i class="bx bx-plus me-1"></i> Add Vehicle
      </a>
    </div>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Vehicle</th>
            <th>Type</th>
            <th>Rate/Day</th>
            <th>Status</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse($vehicles as $vehicle)
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-3">
                    @if ($vehicle->images && count($vehicle->images) > 0)
                      <img src="{{ Storage::url($vehicle->images[0]) }}" alt="Avatar" class="rounded-circle">
                    @else
                      <span
                        class="avatar-initial rounded-circle bg-label-primary">{{ substr($vehicle->brand, 0, 2) }}</span>
                    @endif
                  </div>
                  <div>
                    <strong>{{ $vehicle->brand }} {{ $vehicle->model }}</strong>
                    <div class="small text-muted">{{ $vehicle->plate_number }}</div>
                  </div>
                </div>
              </td>
              <td class="text-capitalize">{{ $vehicle->type }}</td>
              <td>₹{{ number_format($vehicle->daily_rate, 2) }}</td>
              <td>
                @if ($vehicle->status === 'active')
                  <span class="badge bg-label-success">Active</span>
                @elseif($vehicle->status === 'maintenance')
                  <span class="badge bg-label-warning">Maintenance</span>
                @else
                  <span class="badge bg-label-secondary">{{ ucfirst($vehicle->status) }}</span>
                @endif
              </td>
              <td>
                <div class="dropdown">
                  <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="bx bx-dots-vertical-rounded"></i>
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('owner.vehicles.edit', $vehicle->id) }}"><i
                        class="bx bx-edit-alt me-1"></i> Edit</a>
                    <a class="dropdown-item" href="{{ route('owner.vehicles.availability', $vehicle->id) }}"><i
                        class="bx bx-calendar me-1"></i> Availability</a>
                    <a class="dropdown-item" href="{{ route('owner.vehicles.documents', $vehicle->id) }}"><i
                        class="bx bx-file me-1"></i> Documents</a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('owner.vehicles.destroy', $vehicle->id) }}" method="POST"
                      onsubmit="return confirm('Are you sure?');">
                      @csrf
                      @method('DELETE')
                      <button type="submit" class="dropdown-item text-danger"><i class="bx bx-trash me-1"></i>
                        Delete</button>
                    </form>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="text-center py-4">
                <p class="text-muted mb-2">You haven't listed any vehicles yet.</p>
                <a href="{{ route('owner.vehicles.create') }}" class="btn btn-sm btn-outline-primary">Add your first
                  vehicle</a>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
      <div class="p-3">
        {{ $vehicles->links() }}
      </div>
    </div>
  </div>
@endsection
