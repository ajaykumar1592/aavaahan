@extends('layouts.app')

{{--
    Admin Layout
    Currently extends app, but intended for admin specific customization.
--}}

@section('title', 'Admin Dashboard')

@section('styles')
  @parent
  {{-- Add admin specific styles here if needed --}}
@endsection

@section('scripts')
  @parent
  {{-- Add admin specific scripts here if needed --}}
@endsection
