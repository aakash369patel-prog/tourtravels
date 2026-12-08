<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PackagePayment extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_PAID = 'paid';

    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'user_id',
        'tour_package_id',
        'receipt_number',
        'status',
        'estimated_total',
        'advance_amount',
        'balance_due',
        'adults',
        'children',
        'line_items',
        'currency',
        'gateway',
        'gateway_order_id',
        'gateway_payment_id',
        'paid_at',
    ];

    protected function casts(): array
    {
        return [
            'estimated_total' => 'decimal:2',
            'advance_amount' => 'decimal:2',
            'balance_due' => 'decimal:2',
            'line_items' => 'array',
            'paid_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class);
    }
}