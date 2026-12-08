<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TransferRoute extends Model
{
    protected $fillable = [
        'from_place',
        'to_place',
        'slug',
        'region',
        'is_airport_route',
        'distance_km',
        'duration_hint',
        'notes',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'is_airport_route' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function fares(): HasMany
    {
        return $this->hasMany(TransferRouteFare::class);
    }

    public function routeLabel(): string
    {
        return $this->from_place.' → '.$this->to_place;
    }

    public function fareFor(string $vehicleType): ?TransferRouteFare
    {
        return $this->fares->firstWhere('vehicle_type', $vehicleType)
            ?? $this->fares()->where('vehicle_type', $vehicleType)->first();
    }
}