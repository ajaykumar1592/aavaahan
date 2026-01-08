@extends('layouts.owner')

@section('title', 'Driver Details')

@section('content')
  <div class="row">
    <div class="col-md-12">
      <div class="card mb-4 text-center p-4">
        <div class="user-avatar-section">
          <div class="d-flex align-items-center flex-column">
            <img class="img-fluid rounded my-4" src="{{ $driver->photo_url ?? asset('assets/img/avatars/1.png') }}"
              height="110" width="110" alt="User avatar">
            <div class="user-info text-center">
              <h4 class="mb-2">{{ $driver->name }}</h4>
              <span class="badge bg-label-secondary">{{ ucfirst($driver->status) }}</span>
            </div>
          </div>
        </div>
        <div class="d-flex justify-content-around flex-wrap my-4 py-3">
          <div class="d-flex align-items-start me-4 mt-3 gap-3">
            <span class="badge bg-label-primary p-2 rounded"><i class="bx bx-check bx-sm"></i></span>
            <div>
              <h5 class="mb-0">{{ $driver->experience_years }} Years</h5>
              <span>Experience</span>
            </div>
          </div>
          <div class="d-flex align-items-start mt-3 gap-3">
            <span class="badge bg-label-primary p-2 rounded"><i class="bx bx-star bx-sm"></i></span>
            <div>
              <h5 class="mb-0">{{ $driver->rating }}</h5>
              <span>Rating</span>
            </div>
          </div>
        </div>
        <h5 class="pb-2 border-bottom mb-4">Details</h5>
        <div class="info-container">
          <ul class="list-unstyled">
            <li class="mb-3">
              <span class="fw-bold me-2">Phone:</span>
              <span>{{ $driver->phone }}</span>
            </li>
            <li class="mb-3">
              <span class="fw-bold me-2">License:</span>
              <span>{{ $driver->license_number }}</span>
            </li>
            <li class="mb-3">
              <span class="fw-bold me-2">Daily Rate:</span>
              <span>₹{{ $driver->daily_rate }}</span>
            </li>
            <li class="mb-3">
              <span class="fw-bold me-2">Bio:</span>
              <span>{{ $driver->bio ?? 'No bio provided.' }}</span>
            </li>
          </ul>
          <div class="d-flex justify-content-center pt-3">
            <a href="{{ route('owner.drivers.edit', $driver->id) }}" class="btn btn-primary me-3">Edit Details</a>
            <form action="{{ route('owner.drivers.destroy', $driver->id) }}" method="POST"
              onsubmit="return confirm('Are you sure you want to delete this driver?')">
              @csrf
              @method('DELETE')
              <button type="submit" class="btn btn-label-danger">Delete Driver</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
