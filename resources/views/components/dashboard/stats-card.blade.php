@props(['title', 'value', 'icon' => 'bx-stats', 'color' => 'primary', 'subtitle' => null])

<div class="card">
  <div class="card-body">
    <div class="d-flex align-items-start justify-content-between">
      <div class="content-left">
        <span>{{ $title }}</span>
        <div class="d-flex align-items-end mt-2">
          <h4 class="mb-0 me-2">{{ $value }}</h4>
          @if ($subtitle)
            <small class="text-{{ $color }}">({{ $subtitle }})</small>
          @endif
        </div>
      </div>
      <span class="badge bg-label-{{ $color }} rounded p-2">
        <i class="bx {{ $icon }} bx-sm"></i>
      </span>
    </div>
  </div>
</div>
