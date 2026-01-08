@extends('layouts.renter')

@section('title', 'My Profile')

@section('content')
  <div class="row">
    <div class="col-12">
      <div class="card">
        <div class="card-header">
          <h5 class="card-title">Profile Settings</h5>
        </div>
        <div class="card-body">
          <p>Welcome to your profile, {{ Auth::user()->name }}. Here you can manage your account and documents.</p>
          <div class="mt-4">
            <a href="{{ route('profile.edit') }}" class="btn btn-primary">Edit Basic Info</a>
            <a href="{{ route('renter.profile.documents') }}" class="btn btn-outline-primary ms-2">Manage Documents</a>
          </div>
        </div>
      </div>
    </div>
  </div>
@endsection
