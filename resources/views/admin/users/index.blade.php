@extends('layouts.admin')

@section('title', 'User Management')

@section('content')
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <h5 class="mb-0">Users</h5>
      <div>
        <!-- Search Form -->
        <form action="{{ route('admin.users.index') }}" method="GET" class="d-inline-flex">
          <input type="text" name="search" class="form-control form-control-sm me-2" placeholder="Search users..."
            value="{{ request('search') }}">
          <select name="role" class="form-select form-select-sm me-2" onchange="this.form.submit()">
            <option value="">All Roles</option>
            <option value="owner" {{ request('role') == 'owner' ? 'selected' : '' }}>Owner</option>
            <option value="renter" {{ request('role') == 'renter' ? 'selected' : '' }}>Renter</option>
            <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
          </select>
        </form>
      </div>
    </div>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>User</th>
            <th>Role</th>
            <th>Email</th>
            <th>Status</th>
            <th>Joined</th>
            <th>Actions</th>
          </tr>
        </thead>
        <tbody class="table-border-bottom-0">
          @forelse($users as $user)
            <tr>
              <td>
                <div class="d-flex align-items-center">
                  <div class="avatar avatar-sm me-2">
                    <span class="avatar-initial rounded-circle bg-label-primary">{{ substr($user->name, 0, 1) }}</span>
                  </div>
                  <span class="fw-bold">{{ $user->name }}</span>
                </div>
              </td>
              <td><span class="text-capitalize badge bg-label-secondary">{{ $user->role }}</span></td>
              <td>{{ $user->email }}</td>
              <td>
                @if ($user->status == 'active')
                  <span class="badge bg-label-success">Active</span>
                @elseif($user->status == 'suspended')
                  <span class="badge bg-label-danger">Suspended</span>
                @else
                  <span class="badge bg-label-warning">{{ $user->status ?? 'Pending' }}</span>
                @endif
              </td>
              <td>{{ $user->created_at->format('M d, Y') }}</td>
              <td>
                <div class="dropdown">
                  <button type="button" class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                    <i class="bx bx-dots-vertical-rounded"></i>
                  </button>
                  <div class="dropdown-menu">
                    <a class="dropdown-item" href="{{ route('admin.users.show', $user->id) }}"><i
                        class="bx bx-user me-1"></i> View</a>
                    <a class="dropdown-item" href="{{ route('admin.users.edit', $user->id) }}"><i
                        class="bx bx-edit-alt me-1"></i> Edit</a>
                    <a class="dropdown-item" href="{{ route('admin.users.impersonate', $user->id) }}"><i
                        class="bx bx-log-in-circle me-1"></i> Impersonate</a>
                    <div class="dropdown-divider"></div>
                    <form action="{{ route('admin.users.changeStatus', $user->id) }}" method="POST" class="d-inline">
                      @csrf
                      @if ($user->status === 'suspended')
                        <input type="hidden" name="status" value="active">
                        <button type="submit" class="dropdown-item text-success"><i class="bx bx-check-circle me-1"></i>
                          Activate</button>
                      @else
                        <input type="hidden" name="status" value="suspended">
                        <button type="submit" class="dropdown-item text-warning"><i class="bx bx-block me-1"></i>
                          Suspend</button>
                      @endif
                    </form>
                  </div>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center py-4">No users found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
      <div class="p-3">
        {{ $users->links() }}
      </div>
    </div>
  </div>
@endsection
