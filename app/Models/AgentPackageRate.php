<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AgentPackageRate extends Model
{
    protected $fillable = [
        'user_id',
        'tour_package_id',
        'net_unit_price',
    ];

    protected function casts(): array
    {
        return [
            'net_unit_price' => 'decimal:2',
        ];
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class);
    }
}