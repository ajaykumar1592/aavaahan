@extends('layouts.owner')

@section('title', 'Driver Schedule')

@section('content')
  <div class="card">
    <div class="card-header">
      <h5 class="mb-0">Driver Schedule</h5>
    </div>
    <div class="card-body">
      <p>Schedule management for this driver is coming soon.</p>
      <a href="{{ route('owner.drivers.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
  </div>
@endsection
