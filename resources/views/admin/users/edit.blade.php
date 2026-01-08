@extends('layouts.admin')

@section('title', 'Edit User - ' . $user->name)

@section('content')
  <div class="row">
    <div class="col-md-8 mx-auto">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Edit User Details</h5>
          <small class="text-muted float-end">Update user profile and account settings</small>
        </div>
        <div class="card-body">
          <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
            @csrf
            @method('PATCH')

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label" for="name">Full Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                  name="name" value="{{ old('name', $user->name) }}" required />
                @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="email">Email address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" id="email"
                  name="email" value="{{ old('email', $user->email) }}" required />
                @error('email')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label" for="role">User Role</label>
                <select class="form-select @error('role') is-invalid @enderror" id="role" name="role" required>
                  <option value="renter" {{ old('role', $user->role) == 'renter' ? 'selected' : '' }}>Renter</option>
                  <option value="owner" {{ old('role', $user->role) == 'owner' ? 'selected' : '' }}>Owner</option>
                  <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Admin</option>
                </select>
                @error('role')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label" for="status">Account Status</label>
                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                  <option value="active" {{ old('status', $user->status) == 'active' ? 'selected' : '' }}>Active</option>
                  <option value="suspended" {{ old('status', $user->status) == 'suspended' ? 'selected' : '' }}>Suspended
                  </option>
                </select>
                @error('status')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="mt-4">
              <button type="submit" class="btn btn-primary me-2">Save Changes</button>
              <a href="{{ route('admin.users.show', $user->id) }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
