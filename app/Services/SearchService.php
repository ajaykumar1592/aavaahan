<?php

namespace App\Services;

use App\Models\Vehicle;
use Illuminate\Database\Eloquent\Builder;

class SearchService
{
  public function searchVehicles(array $filters)
  {
    $query = Vehicle::query();

    if ($filters['active_only'] ?? true) {
      $query->where('status', 'active');
    }

    if (isset($filters['term'])) {
      $term = $filters['term'];
      $query->where(function ($q) use ($term) {
        $q->where('title', 'like', "%{$term}%")
          ->orWhereHas('brand', function ($bq) use ($term) {
            $bq->where('name', 'like', "%{$term}%");
          })
          ->orWhereHas('model', function ($mq) use ($term) {
            $mq->where('name', 'like', "%{$term}%");
          });
      });
    }

    if (isset($filters['type'])) {
      $query->where('type', $filters['type']);
    }

    if (isset($filters['min_price'])) {
      $this->filterByPrice($query, $filters['min_price'], $filters['max_price'] ?? null);
    }

    if (isset($filters['is_featured'])) {
      $query->where('is_featured', true);
    }

    if (isset($filters['sort'])) {
      $this->sortResults($query, $filters['sort']);
    } else {
      $query->orderBy('is_featured', 'desc')->latest();
    }

    return $query->paginate($filters['per_page'] ?? 12);
  }

  public function filterByLocation(Builder $query, $location, $radius)
  {
    // Geospatial query
    return $query;
  }

  public function filterByPrice(Builder $query, $min, $max)
  {
    $query->where('daily_rate', '>=', $min);
    if ($max) {
      $query->where('daily_rate', '<=', $max);
    }
    return $query;
  }

  public function setDates(Builder $query, $start, $end)
  {
    // Exclude booked vehicles
    return $query;
  }

  public function sortResults(Builder $query, $sortBy)
  {
    switch ($sortBy) {
      case 'price_asc':
        $query->orderBy('daily_rate', 'asc');
        break;
      case 'price_desc':
        $query->orderBy('daily_rate', 'desc');
        break;
      default:
        $query->latest();
    }
    return $query;
  }
}
