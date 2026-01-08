@extends('layouts.auth')

@section('title', 'Reset Password')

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
      <h4 class="mb-2">Reset Password 🔒</h4>
      <p class="mb-4">Enter your new password below.</p>

      <form id="formAuthentication" class="mb-3" action="{{ route('password.store') }}" method="POST">
        @csrf

        <!-- Password Reset Token -->
        <input type="hidden" name="token" value="{{ $request->route('token') }}">

        <div class="mb-3">
          <label for="email" class="form-label">Email</label>
          <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
            value="{{ old('email', $request->email) }}" required autofocus />
          @error('email')
            <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
          @enderror
        </div>

        <div class="mb-3 form-password-toggle">
          <label class="form-label" for="password">New Password</label>
          <div class="input-group input-group-merge">
            <input type="password" id="password" class="form-control @error('password') is-invalid @enderror"
              name="password" placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
              onkeyup="checkPasswordStrength(this.value)" />
            <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
          </div>
          <div class="progress mt-2" style="height: 4px;">
            <div id="strengthProgress" class="progress-bar" role="progressbar" style="width: 0%"></div>
          </div>
          <small id="strengthText" class="extra-small text-muted mt-1">Strength: None</small>
          @error('password')
            <span class="text-danger small mt-1"><strong>{{ $message }}</strong></span>
          @enderror
        </div>

        <script>
          function checkPasswordStrength(password) {
            let strength = 0;
            if (password.length >= 8) strength += 25;
            if (password.match(/[A-Z]/)) strength += 25;
            if (password.match(/[0-9]/)) strength += 25;
            if (password.match(/[^a-zA-Z0-9]/)) strength += 25;

            const bar = document.getElementById('strengthProgress');
            const text = document.getElementById('strengthText');
            bar.style.width = strength + '%';

            if (strength <= 25) {
              bar.className = 'progress-bar bg-danger';
              text.innerText = 'Strength: Weak';
            } else if (strength <= 50) {
              bar.className = 'progress-bar bg-warning';
              text.innerText = 'Strength: Moderate';
            } else if (strength <= 75) {
              bar.className = 'progress-bar bg-info';
              text.innerText = 'Strength: Strong';
            } else {
              bar.className = 'progress-bar bg-success';
              text.innerText = 'Strength: Expert';
            }
          }
        </script>
        <div class="mb-3 form-password-toggle">
          <label class="form-label" for="password_confirmation">Confirm Password</label>
          <div class="input-group input-group-merge">
            <input type="password" id="password_confirmation" class="form-control" name="password_confirmation"
              placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
            <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
          </div>
        </div>

        <button class="btn btn-primary d-grid w-100 mb-3">
          Reset Password
        </button>
      </form>
    </div>
  </div>
@endsection
