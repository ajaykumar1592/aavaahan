@props(['status'])

@php
  $color = match ($status) {
      'confirmed', 'completed' => 'success',
      'pending' => 'warning',
      'cancelled', 'rejected' => 'danger',
      default => 'secondary',
  };
@endphp

<span class="badge bg-label-{{ $color }}">{{ ucfirst($status) }}</span>
