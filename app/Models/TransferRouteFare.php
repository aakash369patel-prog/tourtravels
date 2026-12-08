<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransferRouteFare extends Model
{
    public const VEHICLE_SEDAN = 'sedan';

    public const VEHICLE_INNOVA = 'innova';

    public const VEHICLE_TEMPO = 'tempo';

    protected $fillable = [
        'transfer_route_id',
        'vehicle_type',
        'price_one_way',
        'price_round_trip',
        'max_passengers',
    ];

    protected function casts(): array
    {
        return [
            'price_one_way' => 'decimal:2',
            'price_round_trip' => 'decimal:2',
        ];
    }

    public function route(): BelongsTo
    {
        return $this->belongsTo(TransferRoute::class, 'transfer_route_id');
    }

    public function priceForTrip(string $tripType): ?float
    {
        if ($tripType === 'round_trip' && $this->price_round_trip !== null) {
            return (float) $this->price_round_trip;
        }

        return (float) $this->price_one_way;
    }
}