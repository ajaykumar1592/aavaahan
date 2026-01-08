@extends('layouts.owner')

@section('title', 'Add New Driver')

@section('content')
  <div class="row">
    <div class="col-md-12">
      <div class="card mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
          <h5 class="mb-0">Add New Driver</h5>
          <small class="text-muted float-end">Enter driver details</small>
        </div>
        <div class="card-body">
          <form action="{{ route('owner.drivers.store') }}" method="POST">
            @csrf
            <div class="row g-3">
              <div class="col-md-6">
                <label class="form-label" for="name">Full Name</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" id="name"
                  name="name" placeholder="John Doe" value="{{ old('name') }}" required>
                @error('name')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label" for="phone">Phone Number</label>
                <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone"
                  name="phone" placeholder="+91 98765 43210" value="{{ old('phone') }}" required>
                @error('phone')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label" for="license_number">License Number</label>
                <input type="text" class="form-control @error('license_number') is-invalid @enderror"
                  id="license_number" name="license_number" placeholder="DL-XXXXXXXXXXXXX"
                  value="{{ old('license_number') }}" required>
                @error('license_number')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label" for="experience_years">Experience (Years)</label>
                <input type="number" class="form-control @error('experience_years') is-invalid @enderror"
                  id="experience_years" name="experience_years" placeholder="5" value="{{ old('experience_years') }}">
                @error('experience_years')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-md-6">
                <label class="form-label" for="daily_rate">Daily Rate (₹)</label>
                <input type="number" step="0.01" class="form-control @error('daily_rate') is-invalid @enderror"
                  id="daily_rate" name="daily_rate" placeholder="500" value="{{ old('daily_rate') }}">
                @error('daily_rate')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>

              <div class="col-12">
                <label class="form-label" for="bio">Bio / Description</label>
                <textarea class="form-control @error('bio') is-invalid @enderror" id="bio" name="bio" rows="3"
                  placeholder="Briefly describe the driver's experience...">{{ old('bio') }}</textarea>
                @error('bio')
                  <div class="invalid-feedback">{{ $message }}</div>
                @enderror
              </div>
            </div>

            <div class="mt-4">
              <button type="submit" class="btn btn-primary me-2">Add Driver</button>
              <a href="{{ route('owner.drivers.index') }}" class="btn btn-outline-secondary">Cancel</a>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
