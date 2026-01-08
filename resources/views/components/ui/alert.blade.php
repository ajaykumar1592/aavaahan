@props(['type' => 'primary', 'dismissible' => false])

<div {!! $attributes->merge(['class' => 'alert alert-' . $type . ($dismissible ? ' alert-dismissible' : '')]) !!} role="alert">
  {{ $slot }}
  @if ($dismissible)
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
  @endif
</div>
