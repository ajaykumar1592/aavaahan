@extends('layouts.app')

{{--
    Renter Layout
    This layout extends the main application layout but is specifically designed for
    renter-related pages. It currently uses the same structure as app.blade.php
    but provides a semantic distinction and allows for future renter-specific customization.
--}}

@section('title', 'Renter Dashboard')

{{--
    If specific renter styling or scripts are needed in the future,
    they can be injected here.
--}}
@section('styles')
  @parent
@endsection

@section('scripts')
  @parent
@endsection
