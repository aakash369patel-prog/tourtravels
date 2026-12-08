<?php

namespace App\Models;

use App\Support\TourImageUrls;
use App\Support\TourTrainCombo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourPackage extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'meta_title',
        'meta_description',
        'subtitle',
        'description',
        'itinerary',
        'inclusions',
        'exclusions',
        'hotel_category',
        'best_season',
        'map_query',
        'gallery',
        'itinerary_days',
        'child_price_percent',
        'price_addons',
        'train_combo',
        'duration_nights',
        'duration_days',
        'departure_city',
        'destinations',
        'price_original',
        'price_discounted',
        'discount_percent',
        'b2b_extra_discount_percent',
        'price_unit',
        'book_advance_amount',
        'is_customizable',
        'is_featured',
        'is_active',
        'section_tag',
        'image',
        'valid_till',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'destinations' => 'array',
            'gallery' => 'array',
            'itinerary_days' => 'array',
            'price_addons' => 'array',
            'train_combo' => 'array',
            'child_price_percent' => 'integer',
            'price_original' => 'decimal:2',
            'price_discounted' => 'decimal:2',
            'book_advance_amount' => 'decimal:2',
            'is_customizable' => 'boolean',
            'is_featured' => 'boolean',
            'is_active' => 'boolean',
            'valid_till' => 'date',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function bookingInquiries(): HasMany
    {
        return $this->hasMany(BookingInquiry::class);
    }

    public function agentPackageRates(): HasMany
    {
        return $this->hasMany(AgentPackageRate::class);
    }

    public function wishlistedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'package_wishlists')->withTimestamps();
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function approvedReviews(): HasMany
    {
        return $this->reviews()->where('status', Review::STATUS_APPROVED);
    }

    public function scopeWithPublicReviewStats(Builder $query): Builder
    {
        return $query
            ->withCount(['approvedReviews as approved_reviews_count'])
            ->withAvg(['approvedReviews as average_rating'], 'rating');
    }

    public function averageRating(): ?float
    {
        if (array_key_exists('average_rating', $this->attributes)) {
            return $this->attributes['average_rating'] !== null
                ? round((float) $this->attributes['average_rating'], 1)
                : null;
        }

        $avg = $this->approvedReviews()->avg('rating');

        return $avg !== null ? round((float) $avg, 1) : null;
    }

    public function approvedReviewsCount(): int
    {
        if (array_key_exists('approved_reviews_count', $this->attributes)) {
            return (int) $this->attributes['approved_reviews_count'];
        }

        return (int) $this->approvedReviews()->count();
    }

    public function getSavingsAmountAttribute(): float
    {
        return max(0, (float) $this->price_original - (float) $this->price_discounted);
    }

    public function getDurationLabelAttribute(): string
    {
        if ($this->duration_nights && $this->duration_days) {
            return "{$this->duration_nights} Nights & {$this->duration_days} Days";
        }

        return '';
    }

    /**
     * @return list<string>
     */
    public function galleryUrls(): array
    {
        $fallback = TourImageUrls::package($this->slug);
        $paths = $this->gallery ?? [];
        $urls = [];

        foreach ($paths as $path) {
            if (is_string($path) && $path !== '') {
                $urls[] = TourImageUrls::resolve($path, $fallback);
            }
        }

        if ($urls === [] && $this->image) {
            $urls[] = TourImageUrls::resolve($this->image, $fallback);
        }

        return $urls === [] ? [$fallback] : $urls;
    }

    public function mapEmbedUrl(): ?string
    {
        $query = trim((string) $this->map_query);
        if ($query === '') {
            $first = $this->destinations[0]['name'] ?? null;
            if (is_string($first) && $first !== '') {
                $query = $first.', India';
            }
        }

        if ($query === '') {
            return null;
        }

        return 'https://maps.google.com/maps?q='.rawurlencode($query).'&z=8&output=embed';
    }

    public function usesPerCouplePricing(): bool
    {
        return str_contains(strtolower((string) $this->price_unit), 'couple');
    }

    public function hasTrainCombo(): bool
    {
        return TourTrainCombo::forPackage($this) !== null;
    }

    /**
     * @return array<string, mixed>|null
     */
    public function trainComboDetails(): ?array
    {
        return TourTrainCombo::forPackage($this);
    }
}