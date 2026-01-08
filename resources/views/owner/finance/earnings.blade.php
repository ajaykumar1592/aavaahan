@extends('layouts.owner')

@section('title', 'Finance & Earnings')

@section('content')
  <div class="row">
    <!-- Summary -->
    <div class="col-md-12 mb-4">
      <div class="card bg-primary text-white">
        <div class="card-body">
          <div class="d-flex justify-content-between align-items-center">
            <div>
              <h4 class="text-white mb-0">Total Life-time Earnings</h4>
              <h2 class="text-white fw-bold mb-0">₹{{ number_format($totalEarnings, 2) }}</h2>
            </div>
            <div>
              <a href="{{ route('owner.finance.payout_request') }}"
                class="btn btn-light btn-lg text-primary fw-bold">Request Payout</a>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Quick Links -->
    <div class="col-md-6 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title">Banking Details</h5>
          <p class="text-muted">Manage your bank account for payouts.</p>
          <a href="{{ route('owner.finance.bank_details') }}" class="btn btn-outline-primary">Update Bank Info</a>
        </div>
      </div>
    </div>
    <div class="col-md-6 mb-4">
      <div class="card h-100">
        <div class="card-body">
          <h5 class="card-title">Tax Documents</h5>
          <p class="text-muted">Download GST invoices and annual earnings reports.</p>
          <a href="{{ route('owner.finance.tax_documents') }}" class="btn btn-outline-primary">View Documents</a>
        </div>
      </div>
    </div>
  </div>
@endsection
