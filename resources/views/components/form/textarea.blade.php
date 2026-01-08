@props(['disabled' => false, 'label' => '', 'error' => ''])

<div class="{{ $attributes->get('class') ? $attributes->get('class') : 'mb-3' }}">
  @if ($label)
    <label class="form-label" for="{{ $attributes->get('id') }}">{{ $label }}</label>
  @endif

  <textarea {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'form-control ' . ($error ? 'is-invalid' : '')]) !!}>{{ $slot }}</textarea>

  @if ($error)
    <div class="invalid-feedback">
      {{ $error }}
    </div>
  @endif
</div>
