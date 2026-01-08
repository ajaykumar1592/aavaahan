@props(['rating' => 0, 'count' => 0])

<div class="d-flex align-items-center">
  <div class="d-flex text-warning me-2">
    @for ($i = 1; $i <= 5; $i++)
      @if ($i <= floor($rating))
        <i class="bx bxs-star"></i>
      @elseif($i == ceil($rating) && $rating - floor($rating) >= 0.5)
        <i class="bx bxs-star-half"></i>
      @else
        <i class="bx bx-star"></i>
      @endif
    @endfor
  </div>
  @if ($count > 0)
    <span class="text-muted small">({{ $count }} reviews)</span>
  @endif
</div>
