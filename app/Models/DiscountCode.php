<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Carbon\Carbon;

class DiscountCode extends Model
{
    use HasFactory;

    protected $fillable = [
        'code',
        'name',
        'description',
        'type',
        'discount_percentage',
        'status',
        'valid_from',
        'valid_until',
        'max_usage_count',
        'current_usage_count',
        'claimed_by',
    ];

    protected $casts = [
        'discount_percentage' => 'decimal:2',
        'valid_from' => 'datetime',
        'valid_until' => 'datetime',
        'assigned_user_ids' => 'array',
        'claimed_by' => 'array',
        'max_usage_count' => 'integer',
        'current_usage_count' => 'integer',
    ];

    protected $dates = [
        'valid_from',
        'valid_until',
    ];

    /**
     * Get all usages of this discount code
     */
    public function usages(): HasMany
    {
        return $this->hasMany(DiscountCodeUsage::class);
    }

    /**
     * Check if the discount code is currently valid
     */
    public function isValid(): bool
    {
        if ($this->status !== 'active') {
            return false;
        }

        $now = Carbon::now();

        // Check time-based validity
        if ($this->type === 'time_based') {
            if ($this->valid_from && $now->lt($this->valid_from)) {
                return false;
            }
            if ($this->valid_until && $now->gt($this->valid_until)) {
                return false;
            }
        }

        // Check count-based validity
        if ($this->type === 'count_based') {
            if ($this->max_usage_count !== null && $this->current_usage_count >= $this->max_usage_count) {
                return false;
            }
        }

        return true;
    }



    /**
     * Check if the discount code has expired
     */
    public function isExpired(): bool
    {
        if ($this->type === 'time_based' && $this->valid_until) {
            return Carbon::now()->gt($this->valid_until);
        }

        if ($this->type === 'count_based' && $this->max_usage_count !== null) {
            return $this->current_usage_count >= $this->max_usage_count;
        }

        return false;
    }

    /**
     * Get the remaining usage count
     */
    public function getRemainingUsageCount(): ?int
    {
        if ($this->type === 'count_based' && $this->max_usage_count !== null) {
            return max(0, $this->max_usage_count - $this->current_usage_count);
        }

        return null;
    }

    /**
     * Get the discount amount for a given price
     */
    public function getDiscountAmount(float $price): float
    {
        return round(($price * $this->discount_percentage) / 100, 2);
    }

    /**
     * Get the final price after discount
     */
    public function getFinalPrice(float $price): float
    {
        return round($price - $this->getDiscountAmount($price), 2);
    }

    /**
     * Scope for active discount codes
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope for valid discount codes
     */
    public function scopeValid($query)
    {
        $now = Carbon::now();

        return $query->where('status', 'active')
            ->where(function ($q) use ($now) {
                $q->whereNull('valid_until')
                  ->orWhere('valid_until', '>', $now);
            })
            ->where(function ($q) use ($now) {
                $q->whereNull('valid_from')
                  ->orWhere('valid_from', '<=', $now);
            });
    }

    /**
     * Scope for time-based discount codes
     */
    public function scopeTimeBased($query)
    {
        return $query->where('type', 'time_based');
    }

    /**
     * Scope for count-based discount codes
     */
    public function scopeCountBased($query)
    {
        return $query->where('type', 'count_based');
    }
}
