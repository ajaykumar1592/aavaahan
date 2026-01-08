@extends('layouts.guest')

@section('title', 'Offline')

@section('content')
  <div class="container-xxl container-p-y">
    <div class="misc-wrapper text-center">
      <h2 class="mb-2 mx-2">You are offline! ⚠️</h2>
      <p class="mb-4 mx-2">
        It seems you don't have an internet connection. <br>
        Please check your network and try again.
      </p>
      <a href="{{ url('/') }}" class="btn btn-primary">Try Again</a>

      <div class="mt-4">
        <img src="{{ asset('assets/img/illustrations/girl-doing-yoga-light.png') }}" alt="offline" width="500"
          class="img-fluid">
      </div>
    </div>
  </div>
@endsection
