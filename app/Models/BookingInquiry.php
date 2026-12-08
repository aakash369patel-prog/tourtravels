<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingInquiry extends Model
{
    protected $fillable = [
        'user_id',
        'tour_package_id',
        'inquiry_type',
        'name',
        'email',
        'phone',
        'travel_date',
        'from_station',
        'to_station',
        'train_class',
        'travelers_count',
        'message',
        'coupon_code',
        'coupon_discount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'coupon_discount' => 'decimal:2',
        ];
    }

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}