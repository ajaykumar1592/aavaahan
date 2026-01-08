@extends('layouts.auth')

@section('title', 'Confirm Password')

@section('content')
  <div class="card">
    <div class="card-body">
      <!-- Logo -->
      <div class="app-brand justify-content-center">
        <a href="{{ url('/') }}" class="app-brand-link gap-2">
          <span class="app-brand-text demo text-body fw-bolder">Aavahan</span>
        </a>
      </div>
      <!-- /Logo -->
      <h4 class="mb-2">Confirm Password</h4>
      <p class="mb-4">Please confirm your password before continuing.</p>

      <form id="formAuthentication" class="mb-3" action="{{ route('password.confirm') }}" method="POST">
        @csrf
        <div class="mb-3 form-password-toggle">
          <label class="form-label" for="password">Password</label>
          <div class="input-group input-group-merge">
            <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
              name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
            <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
          </div>
          @error('password')
            <span class="text-danger small mt-1"><strong>{{ $message }}</strong></span>
          @enderror
        </div>
        <button class="btn btn-primary d-grid w-100">
          Confirm
        </button>
      </form>
    </div>
  </div>
@endsection
