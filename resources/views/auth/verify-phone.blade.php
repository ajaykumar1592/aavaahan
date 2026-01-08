@extends('layouts.auth')

@section('title', 'Verify Phone')

@section('content')
  <div class="card" x-data="otpCountdown(60)">
    <div class="card-body">
      <div class="app-brand justify-content-center">
        <a href="{{ url('/') }}" class="app-brand-link gap-2">
          <span class="app-brand-text demo text-body fw-bolder">Aavahan</span>
        </a>
      </div>
      <h4 class="mb-2">Verify Your Phone 📱</h4>
      <p class="mb-4">We've sent a 6-digit OTP to your registered mobile number. Please enter it below to continue.</p>

      @if (session('status'))
        <div class="alert alert-success small mb-3">
          {{ session('status') }}
        </div>
      @endif

      <form method="POST" action="{{ route('verification.phone.verify') }}">
        @csrf
        <div class="mb-3">
          <div class="d-flex gap-2 mb-3">
            <input type="text" name="otp"
              class="form-control text-center fs-4 fw-bold @error('otp') is-invalid @enderror" maxlength="6"
              placeholder="000000" autofocus>
          </div>
          @error('otp')
            <span class="text-danger small"><strong>{{ $message }}</strong></span>
          @enderror
        </div>

        <button type="submit" class="btn btn-primary d-grid w-100 mb-3">Verify OTP</button>
      </form>

      <form method="POST" action="{{ route('verification.phone.send') }}">
        @csrf
        <p class="text-center mb-0">
          <span>Didn't get the code?</span>
          <button type="submit" class="btn btn-link p-0" :disabled="timer > 0"
            x-text="timer > 0 ? 'Resend in ' + timer + 's' : 'Resend Code'"></button>
        </p>
      </form>

      <div class="text-center mt-4">
        <a href="{{ route('logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();"
          class="text-muted small">
          Log Out
        </a>
        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
      </div>
    </div>
  </div>

  <script>
    function otpCountdown(seconds) {
      return {
        timer: seconds,
        init() {
          let interval = setInterval(() => {
            if (this.timer > 0) this.timer--;
            else clearInterval(interval);
          }, 1000);
        }
      }
    }
  </script>
@endsection
