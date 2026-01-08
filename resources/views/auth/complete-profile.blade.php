@extends('layouts.auth')

@section('title', 'Complete Profile')

@section('content')
  <div class="card">
    <div class="card-body">
      <h4 class="mb-2">Complete Profile 👤</h4>
      <p class="mb-4">We need a few more details to set up your account.</p>

      <form action="#" method="POST">
        @csrf
        <div class="mb-3">
          <label class="form-label">Phone Number</label>
          <input type="text" class="form-control" name="phone" placeholder="Enter your phone" />
        </div>
        <!-- Additional fields -->
        <button class="btn btn-primary d-grid w-100">Save & Continue</button>
      </form>
    </div>
  </div>
@endsection
