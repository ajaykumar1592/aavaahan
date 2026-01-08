@extends('layouts.renter')

@section('title', 'Checkout')

@section('content')
  <div class="row">
    <div class="col-lg-8">
      <div class="card mb-4">
        <div class="card-header">
          <h5>Payment Method</h5>
        </div>
        <div class="card-body">
          <form action="{{ route('renter.payments.process') }}" method="POST">
            @csrf
            <input type="hidden" name="booking_id" value="{{ $booking->id }}">
            <input type="hidden" name="amount" value="{{ $booking->total_amount }}">

            <div class="row g-3">
              <div class="col-12">
                <div class="form-check custom-option custom-option-basic">
                  <label class="form-check-label custom-option-content" for="upi">
                    <input name="payment_method" class="form-check-input" type="radio" value="upi" id="upi"
                      checked>
                    <span class="custom-option-header">
                      <span class="h6 mb-0">UPI / BHIM</span>
                      <small class="text-muted">Google Pay, PhonePe, Paytm</small>
                    </span>
                  </label>
                </div>
              </div>
              <div class="col-12">
                <div class="form-check custom-option custom-option-basic">
                  <label class="form-check-label custom-option-content" for="card">
                    <input name="payment_method" class="form-check-input" type="radio" value="card" id="card">
                    <span class="custom-option-header">
                      <span class="h6 mb-0">Credit / Debit Card</span>
                      <small class="text-muted">Visa, Mastercard, Rupay</small>
                    </span>
                  </label>
                </div>
              </div>
              <div class="col-12">
                <div class="form-check custom-option custom-option-basic">
                  <label class="form-check-label custom-option-content" for="wallet">
                    <input name="payment_method" class="form-check-input" type="radio" value="wallet" id="wallet">
                    <span class="custom-option-header">
                      <span class="h6 mb-0">Wallet Balance</span>
                      <small class="text-muted">Available: ₹1,200</small>
                    </span>
                  </label>
                </div>
              </div>
            </div>

            <div class="mt-4">
              <button type="submit" class="btn btn-success btn-lg w-100">Pay
                ₹{{ number_format($booking->total_amount, 2) }}</button>
              <div class="text-center mt-3">
                <small class="text-muted"><i class="bx bx-lock-alt"></i> Secure Payment Gateway</small>
              </div>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Summary -->
    <div class="col-lg-4">
      <div class="card">
        <div class="card-header">Booking Summary</div>
        <div class="card-body">
          <div class="mb-3">
            <strong>{{ $booking->vehicle->brand }} {{ $booking->vehicle->model }}</strong>
          </div>
          <div class="d-flex justify-content-between mb-2">
            <span>Total Amount</span>
            <h5 class="mb-0">₹{{ number_format($booking->total_amount, 2) }}</h5>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
