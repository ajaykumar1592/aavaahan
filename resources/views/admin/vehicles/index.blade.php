@extends('layouts.admin')

@section('title', 'Vehicle Management')

@section('content')
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Vehicles</h5>
      <div class="btn-group">
        <a href="{{ route('admin.vehicles.index', ['status' => 'pending']) }}"
          class="btn btn-outline-warning btn-sm {{ request('status') == 'pending' ? 'active' : '' }}">Pending Approval</a>
        <a href="{{ route('admin.vehicles.index', ['status' => 'active']) }}"
          class="btn btn-outline-success btn-sm {{ request('status') == 'active' ? 'active' : '' }}">Active</a>
        <a href="{{ route('admin.vehicles.index') }}"
          class="btn btn-outline-secondary btn-sm {{ !request('status') ? 'active' : '' }}">All</a>
      </div>
    </div>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Title</th>
            <th>Owner</th>
            <th>Type</th>
            <th>Status</th>
            <th>Created</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse($vehicles as $vehicle)
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  @if ($vehicle->images && count($vehicle->images) > 0)
                    <img src="{{ Storage::url($vehicle->images[0]) }}" alt="" class="rounded me-2" width="40">
                  @endif
                  <div>
                    <strong class="d-block text-truncate" style="max-width: 150px;">{{ $vehicle->title }}</strong>
                    <small class="text-muted">{{ $vehicle->plate_number }}</small>
                  </div>
                </div>
              </td>
              <td>
                @if ($vehicle->owner)
                  {{ $vehicle->owner->name }}
                @else
                  <span class="text-muted">Unknown</span>
                @endif
              </td>
              <td class="text-capitalize">{{ $vehicle->type }}</td>
              <td>
                @if ($vehicle->status === 'active')
                  <span class="badge bg-label-success">Active</span>
                @elseif($vehicle->status === 'pending')
                  <span class="badge bg-label-warning">Pending</span>
                @elseif($vehicle->status === 'rejected')
                  <span class="badge bg-label-danger">Rejected</span>
                @else
                  <span class="badge bg-label-secondary">{{ ucfirst($vehicle->status) }}</span>
                @endif
              </td>
              <td>{{ $vehicle->created_at->format('M d') }}</td>
              <td>
                <div class="d-flex gap-2">
                  <a href="{{ route('admin.vehicles.show', $vehicle->id) }}" class="btn btn-sm btn-icon"><i
                      class="bx bx-show"></i></a>
                  @if ($vehicle->status === 'pending')
                    <a href="{{ route('admin.vehicles.approve', $vehicle->id) }}" class="btn btn-sm btn-success icon-btn"
                      onclick="return confirm('Approve this vehicle?')"><i class="bx bx-check"></i></a>
                    <form action="{{ route('admin.vehicles.reject', $vehicle->id) }}" method="POST" class="d-inline">
                      @csrf
                      <button type="submit" class="btn btn-sm btn-danger icon-btn"
                        onclick="return confirm('Reject this vehicle?')"><i class="bx bx-x"></i></button>
                    </form>
                  @endif
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-4">No vehicles found.</td>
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
