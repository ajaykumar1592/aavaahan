@extends('layouts.renter')

@section('title', 'Select Driver')

@section('content')
  <div class="row">
    <div class="col-12 mb-4">
      <h4>Choose your Chauffeur</h4>
      <p class="text-muted">Select a professional driver for your trip.</p>
    </div>

    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="avatar avatar-xl mb-3 mx-auto">
            <img src="https://placehold.co/100" class="rounded-circle" alt="Driver">
          </div>
          <h5 class="mb-1">Ramesh Kumar</h5>
          <div class="mb-3">
            <span class="badge bg-label-warning"><i class="bx bxs-star"></i> 4.8</span>
            <small class="text-muted">(120 Trips)</small>
          </div>
          <p class="text-muted small mb-2">Fluent in: English, Hindi, Kannada</p>
          <p class="text-muted small">5 Years Experience</p>

          <div class="d-grid mt-4">
            <button class="btn btn-primary">Select Driver</button>
          </div>
        </div>
      </div>
    </div>

    <div class="col-md-4 mb-4">
      <div class="card h-100">
        <div class="card-body text-center">
          <div class="avatar avatar-xl mb-3 mx-auto">
            <img src="https://placehold.co/100" class="rounded-circle" alt="Driver">
          </div>
          <h5 class="mb-1">Suresh Babu</h5>
          <div class="mb-3">
            <span class="badge bg-label-warning"><i class="bx bxs-star"></i> 4.5</span>
            <small class="text-muted">(85 Trips)</small>
          </div>
          <p class="text-muted small mb-2">Fluent in: Hindi, Tamil</p>
          <p class="text-muted small">3 Years Experience</p>

          <div class="d-grid mt-4">
            <button class="btn btn-outline-primary">Select Driver</button>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
