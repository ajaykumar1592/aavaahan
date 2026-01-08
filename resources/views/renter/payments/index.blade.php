@extends('layouts.renter')

@section('title', 'Payments')

@section('content')
  <div class="row">
    <!-- Wallet -->
    <div class="col-md-4 mb-4">
      <div class="card">
        <div class="card-body text-center">
          <h2>₹1,200</h2>
          <p class="text-muted">Wallet Balance</p>
          <form action="{{ route('renter.payments.wallet.add') }}" method="POST">
            @csrf
            <button class="btn btn-primary">Add Money</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Transactions -->
    <div class="col-md-8">
      <div class="card">
        <h5 class="card-header">Transaction History</h5>
        <div class="table-responsive text-nowrap">
          <table class="table">
            <thead>
              <tr>
                <th>Date</th>
                <th>Description</th>
                <th>Amount</th>
                <th>Status</th>
              </tr>
            </thead>
            <tbody>
              @forelse($payments as $payment)
                <tr>
                  <td>{{ $payment->created_at->format('M d, Y') }}</td>
                  <td>Booking #{{ $payment->booking_id }} Payment</td>
                  <td class="text-success">+ ₹{{ number_format($payment->amount, 2) }}</td>
                  <td><span class="badge bg-label-success">Success</span></td>
                </tr>
              @empty
                <tr>
                  <td colspan="4" class="text-center">No transactions found.</td>
                </tr>
              @endforelse
            </tbody>
          </table>
          <div class="p-3">
            {{ $payments->links() }}
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
