<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DiscountCodeUsage extends Model
{
    use HasFactory;

    protected $fillable = [
        'discount_code_id',
        'user_id',
        'transaction_id',
        'discount_amount',
        'original_amount',
        'final_amount',
        'used_at',
        'metadata',
    ];

    protected $casts = [
        'discount_amount' => 'decimal:2',
        'original_amount' => 'decimal:2',
        'final_amount' => 'decimal:2',
        'used_at' => 'datetime',
        'metadata' => 'array',
    ];

    protected $dates = [
        'used_at',
    ];

    /**
     * Get the discount code that was used
     */
    public function discountCode(): BelongsTo
    {
        return $this->belongsTo(DiscountCode::class);
    }

    /**
     * Get the user who used the discount code
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the transaction where the discount code was used
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the discount percentage that was applied
     */
    public function getDiscountPercentageAttribute(): float
    {
        if ($this->original_amount > 0) {
            return round(($this->discount_amount / $this->original_amount) * 100, 2);
        }
        return 0;
    }

    /**
     * Scope for usages by a specific user
     */
    public function scopeByUser($query, $userId)
    {
        return $query->where('user_id', $userId);
    }

    /**
     * Scope for usages of a specific discount code
     */
    public function scopeByDiscountCode($query, $discountCodeId)
    {
        return $query->where('discount_code_id', $discountCodeId);
    }

    /**
     * Scope for recent usages
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('used_at', '>=', now()->subDays($days));
    }
}
