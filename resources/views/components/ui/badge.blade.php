@props(['color' => 'primary', 'label' => ''])

<span {!! $attributes->merge(['class' => 'badge bg-label-' . $color]) !!}>
  {{ $label ?? $slot }}
</span>
