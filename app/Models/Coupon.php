<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Coupon extends Model
{
    public const TYPE_PERCENT = 'percent';

    public const TYPE_FIXED = 'fixed';

    public const SCOPE_ALL = 'all';

    public const SCOPE_PACKAGE = 'package';

    public const SCOPE_CATEGORY = 'category';

    protected $fillable = [
        'code',
        'title',
        'description',
        'discount_type',
        'discount_value',
        'max_discount_amount',
        'min_order_amount',
        'scope',
        'tour_package_id',
        'category_id',
        'starts_at',
        'ends_at',
        'usage_limit',
        'times_used',
        'is_active',
        'is_flash_sale',
    ];

    protected function casts(): array
    {
        return [
            'discount_value' => 'decimal:2',
            'max_discount_amount' => 'decimal:2',
            'min_order_amount' => 'decimal:2',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
            'is_active' => 'boolean',
            'is_flash_sale' => 'boolean',
        ];
    }

    public function tourPackage(): BelongsTo
    {
        return $this->belongsTo(TourPackage::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function banners(): HasMany
    {
        return $this->hasMany(Banner::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query
            ->where('is_active', true)
            ->where(function (Builder $q) {
                $q->whereNull('starts_at')->orWhere('starts_at', '<=', now());
            })
            ->where(function (Builder $q) {
                $q->whereNull('ends_at')->orWhere('ends_at', '>=', now());
            })
            ->where(function (Builder $q) {
                $q->whereNull('usage_limit')->orWhereColumn('times_used', '<', 'usage_limit');
            });
    }

    public function isCurrentlyValid(): bool
    {
        if (! $this->is_active) {
            return false;
        }

        if ($this->starts_at && $this->starts_at->isFuture()) {
            return false;
        }

        if ($this->ends_at && $this->ends_at->isPast()) {
            return false;
        }

        if ($this->usage_limit !== null && $this->times_used >= $this->usage_limit) {
            return false;
        }

        return true;
    }

    public function appliesToPackage(TourPackage $package): bool
    {
        return match ($this->scope) {
            self::SCOPE_PACKAGE => (int) $this->tour_package_id === (int) $package->id,
            self::SCOPE_CATEGORY => (int) $this->category_id === (int) $package->category_id,
            default => true,
        };
    }

    public function computeDiscount(float $orderTotal): float
    {
        $orderTotal = max(0, round($orderTotal, 2));

        if ($orderTotal < (float) $this->min_order_amount) {
            return 0.0;
        }

        $discount = $this->discount_type === self::TYPE_FIXED
            ? (float) $this->discount_value
            : round($orderTotal * ((float) $this->discount_value / 100), 2);

        if ($this->discount_type === self::TYPE_PERCENT && $this->max_discount_amount !== null) {
            $discount = min($discount, (float) $this->max_discount_amount);
        }

        return min($discount, $orderTotal);
    }

    public function endsAtForCountdown(): ?\Illuminate\Support\Carbon
    {
        if ($this->ends_at) {
            return $this->ends_at;
        }

        return null;
    }

    public static function normalizeCode(string $code): string
    {
        return strtoupper(preg_replace('/\s+/', '', trim($code)) ?? '');
    }
}