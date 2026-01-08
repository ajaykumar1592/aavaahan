@props(['disabled' => false, 'label' => '', 'options' => [], 'selected' => '', 'error' => ''])

<div class="{{ $attributes->get('class') ? $attributes->get('class') : 'mb-3' }}">
  @if ($label)
    <label class="form-label" for="{{ $attributes->get('id') }}">{{ $label }}</label>
  @endif

  <select {{ $disabled ? 'disabled' : '' }} {!! $attributes->merge(['class' => 'form-select ' . ($error ? 'is-invalid' : '')]) !!}>
    {{ $slot }}
    @foreach ($options as $value => $text)
      <option value="{{ $value }}" {{ $selected == $value ? 'selected' : '' }}>{{ $text }}</option>
    @endforeach
  </select>

  @if ($error)
    <div class="invalid-feedback">
      {{ $error }}
    </div>
  @endif
</div>
