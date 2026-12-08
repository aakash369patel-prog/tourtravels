<?php

namespace App\Support;

use App\Models\TourPackage;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class TourPackageListingQuery
{
    private const CACHE_KEY_BOUNDS = 'tour_packages_listing_bounds_v1';

    private const CACHE_KEY_CITIES = 'tour_packages_departure_cities_v1';

    public function __construct(
        private readonly Request $request,
    ) {}

    public function baseQuery(): Builder
    {
        return TourPackage::query()
            ->with('category')
            ->withCount('bookingInquiries')
            ->withPublicReviewStats()
            ->where('is_active', true);
    }

    public function apply(Builder $query): Builder
    {
        if ($this->request->filled('category')) {
            $slug = $this->request->string('category')->toString();
            $query->whereHas('category', fn ($q) => $q->where('slug', $slug));
        }

        if ($this->request->filled('section')) {
            $query->where('section_tag', $this->request->string('section')->toString());
        }

        if ($this->request->filled('q')) {
            $search = '%'.$this->request->string('q')->trim()->toString().'%';
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', $search)
                    ->orWhere('subtitle', 'like', $search)
                    ->orWhere('departure_city', 'like', $search)
                    ->orWhere('description', 'like', $search);
            });
        }

        if ($this->request->filled('departure_city')) {
            $query->where('departure_city', $this->request->string('departure_city')->toString());
        }

        [$priceMin, $priceMax] = $this->priceRangeInputs();
        if ($priceMin !== null) {
            $query->where('price_discounted', '>=', $priceMin);
        }
        if ($priceMax !== null) {
            $query->where('price_discounted', '<=', $priceMax);
        }

        [$nightsMin, $nightsMax] = $this->nightsRangeInputs();
        if ($nightsMin !== null) {
            $query->where('duration_nights', '>=', $nightsMin);
        }
        if ($nightsMax !== null) {
            $query->where('duration_nights', '<=', $nightsMax);
        }

        if ($this->request->filled('min_discount')) {
            $discount = min(100, max(0, (int) $this->request->input('min_discount')));
            $query->where('discount_percent', '>=', $discount);
        }

        if ($this->request->boolean('customizable_only')) {
            $query->where('is_customizable', true);
        }

        if ($this->request->boolean('valid_offers_only')) {
            $query->where(function ($q) {
                $q->whereNull('valid_till')
                    ->orWhereDate('valid_till', '>=', now()->toDateString());
            });
        }

        return $query;
    }

    public function applySort(Builder $query): Builder
    {
        $sort = $this->request->string('sort')->toString();
        $allowed = ['default', 'price_asc', 'price_desc', 'newest', 'popular', 'discount'];
        if (! in_array($sort, $allowed, true)) {
            $sort = 'default';
        }

        return match ($sort) {
            'price_asc' => $query->orderBy('price_discounted')->orderBy('sort_order'),
            'price_desc' => $query->orderByDesc('price_discounted')->orderBy('sort_order'),
            'newest' => $query->orderByDesc('created_at')->orderBy('sort_order'),
            'popular' => $query->orderByDesc('booking_inquiries_count')->orderByDesc('is_featured')->orderBy('sort_order'),
            'discount' => $query->orderByDesc('discount_percent')->orderBy('sort_order'),
            default => $query->orderBy('sort_order')->orderBy('title'),
        };
    }

    /**
     * @return array{price_min: float, price_max: float, nights_min: int, nights_max: int}
     */
    public static function bounds(): array
    {
        return Cache::remember(self::CACHE_KEY_BOUNDS, 3600, function () {
            $row = TourPackage::query()
                ->where('is_active', true)
                ->selectRaw('MIN(price_discounted) as price_min, MAX(price_discounted) as price_max, MIN(duration_nights) as nights_min, MAX(duration_nights) as nights_max')
                ->first();

            return [
                'price_min' => (float) ($row->price_min ?? 0),
                'price_max' => (float) ($row->price_max ?? 0),
                'nights_min' => (int) ($row->nights_min ?? 0),
                'nights_max' => (int) ($row->nights_max ?? 0),
            ];
        });
    }

    /**
     * @return list<string>
     */
    public static function departureCities(): array
    {
        return Cache::remember(self::CACHE_KEY_CITIES, 3600, function () {
            return TourPackage::query()
                ->where('is_active', true)
                ->whereNotNull('departure_city')
                ->where('departure_city', '!=', '')
                ->distinct()
                ->orderBy('departure_city')
                ->pluck('departure_city')
                ->all();
        });
    }

    public static function forgetCachedOptions(): void
    {
        Cache::forget(self::CACHE_KEY_BOUNDS);
        Cache::forget(self::CACHE_KEY_CITIES);
    }

    /**
     * @return array{0: ?float, 1: ?float}
     */
    private function priceRangeInputs(): array
    {
        $min = $this->request->filled('price_min') ? max(0, (float) $this->request->input('price_min')) : null;
        $max = $this->request->filled('price_max') ? max(0, (float) $this->request->input('price_max')) : null;
        if ($min !== null && $max !== null && $min > $max) {
            [$min, $max] = [$max, $min];
        }

        return [$min, $max];
    }

    /**
     * @return array{0: ?int, 1: ?int}
     */
    private function nightsRangeInputs(): array
    {
        $min = $this->request->filled('nights_min') ? max(0, min(60, (int) $this->request->input('nights_min'))) : null;
        $max = $this->request->filled('nights_max') ? max(0, min(60, (int) $this->request->input('nights_max'))) : null;
        if ($min !== null && $max !== null && $min > $max) {
            [$min, $max] = [$max, $min];
        }

        return [$min, $max];
    }
}