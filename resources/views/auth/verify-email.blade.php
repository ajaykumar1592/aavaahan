@extends('layouts.auth')

@section('title', 'Verify Email')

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
      <div class="mb-4 text-sm text-gray-600">
        {{ __('Thanks for signing up! Before getting started, could you verify your email address by clicking on the link we just emailed to you? If you didn\'t receive the email, we will gladly send you another.') }}
      </div>

      <div id="verifyStatus" class="alert alert-info d-none mb-3">
        <i class="bx bx-loader-alt bx-spin me-2"></i>
        {{ __('Waiting for verification... You will be redirected after success.') }}
      </div>

      @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
          {{ __('A new verification link has been sent to the email address you provided during registration.') }}
        </div>
      @endif

      <div class="mt-4 d-flex justify-content-between">
        <form method="POST" action="{{ route('verification.send') }}">
          @csrf
          <button type="submit" class="btn btn-primary">Resend Verification Email</button>
        </form>

        <form method="POST" action="{{ route('logout') }}">
          @csrf
          <button type="submit" class="btn btn-outline-secondary">Log Out</button>
        </form>
      </div>
    </div>
  </div>
@endsection
