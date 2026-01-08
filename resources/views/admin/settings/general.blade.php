@extends('layouts.admin')

@section('title', 'General Settings')

@section('content')
  <div class="row">
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-header">General Settings</div>
        <div class="card-body">
          <form action="{{ route('admin.settings.update') }}" method="POST">
            @csrf
            <div class="mb-3">
              <label class="form-label">Site Name</label>
              <input type="text" class="form-control" name="site_name" value="Aavahan" placeholder="Site Name">
            </div>
            <div class="mb-3">
              <label class="form-label">Support Email</label>
              <input type="email" class="form-control" name="support_email" value="support@aavaahan.com">
            </div>
            <div class="mb-3">
              <label class="form-label">Currency Symbol</label>
              <input type="text" class="form-control" name="currency_symbol" value="₹">
            </div>
            <button type="submit" class="btn btn-primary">Save Changes</button>
          </form>
        </div>
      </div>
    </div>
  </div>
@endsection
