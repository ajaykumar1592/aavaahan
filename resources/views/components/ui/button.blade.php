@props(['type' => 'button', 'variant' => 'primary', 'size' => '', 'icon' => ''])

<button type="{{ $type }}" {!! $attributes->merge(['class' => 'btn btn-' . $variant . ($size ? ' btn-' . $size : '')]) !!}>
  @if ($icon)
    <i class="{{ $icon }} me-1"></i>
  @endif
  {{ $slot }}
</button>
