@extends('layouts.owner')

@section('title', 'Driver Documents')

@section('content')
  <div class="card">
    <div class="card-header">
      <h5 class="mb-0">Driver Documents</h5>
    </div>
    <div class="card-body">
      <p>Document management for this driver is coming soon.</p>
      <a href="{{ route('owner.drivers.index') }}" class="btn btn-secondary">Back to List</a>
    </div>
  </div>
@endsection
