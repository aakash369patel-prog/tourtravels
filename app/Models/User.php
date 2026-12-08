<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'phone',
        'password',
        'is_admin',
        'is_agent',
        'agent_is_active',
        'agency_name',
        'agent_code',
        'commission_percent',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_admin' => 'boolean',
            'is_agent' => 'boolean',
            'agent_is_active' => 'boolean',
            'commission_percent' => 'decimal:2',
        ];
    }

    public function isCustomer(): bool
    {
        return ! $this->is_admin && ! $this->is_agent;
    }

    public function agentPackageRates(): HasMany
    {
        return $this->hasMany(AgentPackageRate::class);
    }

    public function agentInquiries(): HasMany
    {
        return $this->hasMany(BookingInquiry::class, 'agent_id');
    }

    public function bookingInquiries(): HasMany
    {
        return $this->hasMany(BookingInquiry::class);
    }

    public function packagePayments(): HasMany
    {
        return $this->hasMany(PackagePayment::class);
    }

    public function wishlistedPackages(): BelongsToMany
    {
        return $this->belongsToMany(TourPackage::class, 'package_wishlists')->withTimestamps();
    }

    public function hasWishlisted(TourPackage $package): bool
    {
        return $this->wishlistedPackages()->where('tour_package_id', $package->id)->exists();
    }
}
