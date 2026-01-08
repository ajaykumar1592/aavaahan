@props(['disabled' => false, 'label' => '', 'checked' => false, 'error' => ''])

<div class="form-check {{ $attributes->get('class') ? $attributes->get('class') : 'mb-3' }}">
  <input type="checkbox" {{ $disabled ? 'disabled' : '' }} {{ $checked ? 'checked' : '' }} {!! $attributes->merge(['class' => 'form-check-input ' . ($error ? 'is-invalid' : '')]) !!}>

  @if ($label)
    <label class="form-check-label" for="{{ $attributes->get('id') }}">
      {{ $label }}
    </label>
  @endif

  @if ($error)
    <div class="invalid-feedback">
      {{ $error }}
    </div>
  @endif
</div>
