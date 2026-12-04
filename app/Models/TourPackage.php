<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TourPackage extends Model
{
    protected $fillable = [
        'category_id',
        'title',
        'slug',
        'subtitle',
        'description',
        'itinerary',
        'inclusions',
        'duration_nights',
        'duration_days',
        'departure_city',
        'destinations',
        'price_original',
        'price_discounted',
        'discount_percent',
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
}