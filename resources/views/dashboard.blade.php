@extends('layouts/contentNavbarLayout')
@section('title', 'Dashboard')
@section('content')
<div class="row g-6">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h5 class="mb-0">{{ __('Dashboard') }}</h5>
      </div>
      <div class="card-body">
        {{ __("You're logged in!") }}
      </div>
    </div>
  </div>
</div>
@endsection
