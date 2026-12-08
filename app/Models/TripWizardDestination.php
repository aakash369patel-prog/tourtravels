<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TripWizardDestination extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'region',
        'subtitle',
        'price_per_night_3star',
        'price_per_night_4star',
        'price_per_night_5star',
        'default_nights',
        'min_nights',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price_per_night_3star' => 'decimal:2',
            'price_per_night_4star' => 'decimal:2',
            'price_per_night_5star' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }

    public function pricePerNightForStar(int $star): float
    {
        $star = max(3, min(5, $star));

        return (float) match ($star) {
            5 => $this->price_per_night_5star,
            4 => $this->price_per_night_4star,
            default => $this->price_per_night_3star,
        };
    }
}