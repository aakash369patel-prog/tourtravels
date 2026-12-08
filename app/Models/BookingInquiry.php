<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BookingInquiry extends Model
{
    protected $fillable = [
        'user_id',
        'tour_package_id',
        'transfer_route_id',
        'inquiry_type',
        'channel',
        'agent_batch_id',
        'agent_id',
        'name',
        'email',
        'phone',
        'travel_date',
        'from_station',
        'to_station',
        'train_class',
        'vehicle_type',
        'transfer_trip_type',
        'quoted_fare',
        'hotel_star',
        'wizard_itinerary',
        'travelers_count',
        'message',
        'coupon_code',
        'coupon_discount',
        'estimated_retail_total',
        'estimated_net_total',
        'estimated_commission',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'travel_date' => 'date',
            'coupon_discount' => 'decimal:2',
            'estimated_retail_total' => 'decimal:2',
            'estimated_net_total' => 'decimal:2',
            'estimated_commission' => 'decimal:2',
            'quoted_fare' => 'decimal:2',
            'wizard_itinerary' => 'array',
        ];
    }

    public function transferRoute(): BelongsTo
    {
        return $this->belongsTo(TransferRoute::class);
    }

    public function agent(): BelongsTo
    {
        return $this->belongsTo(User::class, 'agent_id');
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