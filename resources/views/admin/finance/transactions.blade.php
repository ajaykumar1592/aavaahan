@extends('layouts.admin')

@section('title', 'Transactions')

@section('content')
  <div class="card">
    <h5 class="card-header">All Transactions</h5>
    <div class="table-responsive text-nowrap">
      <table class="table table-hover">
        <thead>
          <tr>
            <th>Date</th>
            <th>Booking ID</th>
            <th>User</th>
            <th>Amount</th>
            <th>Method</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          @forelse($transactions as $txn)
            <tr>
              <td>{{ $txn->created_at->format('M d, Y H:i') }}</td>
              <td>
                @if ($txn->booking)
                  <a href="{{ route('admin.bookings.show', $txn->booking->id) }}">#{{ $txn->booking->id }}</a>
                @else
                  -
                @endif
              </td>
              <td>{{ $txn->user->name ?? 'N/A' }}</td>
              <td>₹{{ number_format($txn->amount, 2) }}</td>
              <td>{{ $txn->payment_method }}</td>
              <td>
                @if ($txn->status === 'successful')
                  <span class="badge bg-label-success">Success</span>
                @elseif($txn->status === 'failed')
                  <span class="badge bg-label-danger">Failed</span>
                @else
                  <span class="badge bg-label-secondary">{{ ucfirst($txn->status) }}</span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="text-center">No transactions found.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
      <div class="p-3">
        {{ $transactions->links() }}
      </div>
    </div>
  </div>
@endsection
