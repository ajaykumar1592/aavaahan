@extends('layouts.auth')

@section('title', 'Register')

@section('content')
  <div class="card" x-data="registerWizard()">
    <div class="card-body">
      <!-- Logo -->
      <div class="app-brand justify-content-center">
        <a href="{{ url('/') }}" class="app-brand-link gap-2">
          <span class="app-brand-text demo text-body fw-bolder">Aavahan</span>
        </a>
      </div>
      <!-- /Logo -->
      <h4 class="mb-2">Adventure starts here 🚀</h4>
      <p class="mb-4">Make your app management easy and fun!</p>

      <!-- Progress Bar -->
      <div class="progress mb-4" style="height: 5px;">
        <div class="progress-bar" role="progressbar" :style="'width: ' + progress + '%'" aria-valuenow="25"
          aria-valuemin="0" aria-valuemax="100"></div>
      </div>

      <form id="formAuthentication" class="mb-3" action="{{ route('register') }}" method="POST">
        @csrf

        <!-- Step 1: Basic Info -->
        <div x-show="step === 1" x-transition>
          <h5 class="mb-3 text-muted">Basic Information</h5>
          <div class="mb-3">
            <label for="name" class="form-label">Full Name</label>
            <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name"
              placeholder="Enter your username" value="{{ old('name') }}" autofocus />
            @error('name')
              <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
            @enderror
          </div>
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="text" class="form-control @error('email') is-invalid @enderror" id="email" name="email"
              placeholder="Enter your email" value="{{ old('email') }}" />
            @error('email')
              <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
            @enderror
          </div>
          <div class="mb-3">
            <label for="phone" class="form-label">Phone</label>
            <input type="text" class="form-control @error('phone') is-invalid @enderror" id="phone" name="phone"
              placeholder="10 Digit Mobile Number" value="{{ old('phone') }}" />
            @error('phone')
              <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
            @enderror
          </div>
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
          <div class="mb-3 form-password-toggle">
            <label class="form-label" for="password_confirmation">Confirm Password</label>
            <div class="input-group input-group-merge">
              <input type="password" id="password_confirmation" class="form-control" name="password_confirmation"
                placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;" />
              <span class="input-group-text cursor-pointer"><i class="bx bx-hide"></i></span>
            </div>
          </div>

          <div class="mb-3">
            <button type="button" class="btn btn-primary d-grid w-100" @click="nextStep()">Next</button>
          </div>
        </div>

        <!-- Step 2: Role Selection -->
        <div x-show="step === 2" x-transition style="display: none;">
          <h5 class="mb-3 text-muted">Select Account Type</h5>
          <div class="row g-3 mb-4">
            <div class="col-6">
              <div class="form-check custom-option custom-option-icon" :class="role === 'renter' ? 'checked' : ''">
                <label class="form-check-label custom-option-content" for="roleRenter" @click="role = 'renter'">
                  <span class="custom-option-body">
                    <i class="bx bx-user fs-3 mb-2"></i>
                    <span class="custom-option-title">Renter</span>
                    <small>I want to rent vehicles</small>
                  </span>
                  <input name="role" class="form-check-input" type="radio" value="renter" id="roleRenter"
                    :checked="role === 'renter'" />
                </label>
              </div>
            </div>
            <div class="col-6">
              <div class="form-check custom-option custom-option-icon" :class="role === 'admin' ? 'checked' : ''">
                <label class="form-check-label custom-option-content" for="roleAdmin" @click="role = 'admin'">
                  <span class="custom-option-body">
                    <i class="bx bx-shield-quarter fs-3 mb-2"></i>
                    <span class="custom-option-title">Admin</span>
                    <small>I want to manage platform</small>
                  </span>
                  <input name="role" class="form-check-input" type="radio" value="admin" id="roleAdmin"
                    :checked="role === 'admin'" />
                </label>
              </div>
            </div>
          </div>

          <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-outline-secondary" @click="prevStep()">Back</button>
            <button type="button" class="btn btn-primary" @click="nextStep()">Next</button>
          </div>
        </div>

        <!-- Step 3: Profile & Terms -->
        <div x-show="step === 3" x-transition style="display: none;">
          <h5 class="mb-3 text-muted">Complete Your Profile</h5>
          <p class="small text-muted mb-4">By joining Aavahan, you agree to our community guidelines and terms of
            service.</p>

          <div class="mb-3">
            <div class="form-check">
              <input class="form-check-input @error('terms') is-invalid @enderror" type="checkbox"
                id="terms-conditions" name="terms" />
              <label class="form-check-label" for="terms-conditions">
                I agree to the <a href="javascript:void(0);">Privacy Policy</a> & <a href="javascript:void(0);">Terms of
                  Service</a>
              </label>
              @error('terms')
                <span class="invalid-feedback"><strong>{{ $message }}</strong></span>
              @enderror
            </div>
          </div>

          <div class="d-flex justify-content-between">
            <button type="button" class="btn btn-outline-secondary" @click="prevStep()">Back</button>
            <button type="submit" class="btn btn-success px-4">Create Account</button>
          </div>
        </div>

      </form>

      <p class="text-center mt-3">
        <span>Already have an account?</span>
        <a href="{{ route('login') }}">
          <span>Sign in instead</span>
        </a>
      </p>
    </div>
  </div>

  <script>
    function registerWizard() {
      return {
        step: 1,
        role: 'renter',
        get progress() {
          return (this.step / 3) * 100;
        },
        nextStep() {
          if (this.step < 3) this.step++;
        },
        prevStep() {
          if (this.step > 1) this.step--;
        }
      }
    }
  </script>

  <style>
    .custom-option {
      border: 1px solid #d9dee3;
      border-radius: 0.375rem;
      cursor: pointer;
    }

    .custom-option.checked {
      border-color: #696cff;
      background-color: #f7f7ff;
    }

    .custom-option-content {
      display: block;
      padding: 1rem;
      text-align: center;
    }

    .custom-option-title {
      display: block;
      font-weight: 600;
      margin-bottom: 0.25rem;
    }
  </style>
@endsection
