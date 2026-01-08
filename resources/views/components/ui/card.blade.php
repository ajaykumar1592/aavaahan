@props(['header' => null, 'footer' => null, 'noBody' => false])

<div {!! $attributes->merge(['class' => 'card']) !!}>
  @if ($header)
    <div class="card-header">
      {{ $header }}
    </div>
  @endif

  @if ($noBody)
    {{ $slot }}
  @else
    <div class="card-body">
      {{ $slot }}
    </div>
  @endif

  @if ($footer)
    <div class="card-footer">
      {{ $footer }}
    </div>
  @endif
</div>
