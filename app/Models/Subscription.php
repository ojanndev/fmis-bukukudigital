<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Subscription extends Model
{
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'user_id',
        'type',
        'start_date',
        'end_date',
        'is_active',
        'amount',
        'payment_method',
        'payment_status',
        'payment_reference',
        'features_access',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'is_active' => 'boolean',
        'amount' => 'decimal:2',
        'features_access' => 'array',
    ];

    /**
     * Get the user that owns the subscription.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if the subscription is currently active.
     */
    public function isActive(): bool
    {
        return $this->is_active && 
               $this->start_date && $this->start_date->isPast() && 
               (!$this->end_date || $this->end_date->isFuture());
    }

    /**
     * Check if the subscription has premium access.
     */
    public function hasPremiumAccess(): bool
    {
        return $this->isActive() && $this->type !== 'free';
    }

    /**
     * Check if the subscription has access to a specific feature.
     */
    public function hasFeatureAccess(string $feature): bool
    {
        if (!$this->hasPremiumAccess()) {
            return false;
        }

        if (!$this->features_access) {
            // If no specific features are defined, assume all premium features are available
            return true;
        }

        return in_array($feature, $this->features_access);
    }
}
