<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class TransactionDeadline extends Model
{
    protected $fillable = [
        'transaction_id',
        'type',
        'deadline',
        'time_value',
        'hours',
        'is_expired',
        'expired_at'
    ];

    protected $casts = [
        'deadline' => 'datetime',
        'expired_at' => 'datetime',
        'is_expired' => 'boolean',
    ];

    /**
     * Get the transaction that owns this deadline
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Check if the deadline has expired
     */
    public function isExpired(): bool
    {
        return $this->deadline->isPast();
    }

    /**
     * Mark the deadline as expired
     */
    public function markAsExpired(): void
    {
        if (!$this->is_expired) {
            $this->update([
                'is_expired' => true,
                'expired_at' => now()
            ]);
        }
    }

    /**
     * Get the remaining time as a human-readable string
     */
    public function getRemainingTimeAttribute(): string
    {
        if ($this->isExpired()) {
            return 'Expired';
        }

        $now = Carbon::now();
        $diff = $now->diff($this->deadline);

        if ($diff->d > 0) {
            return $diff->d . 'd ' . $diff->h . 'h';
        } elseif ($diff->h > 0) {
            return $diff->h . 'h ' . $diff->i . 'm';
        } elseif ($diff->i > 0) {
            return $diff->i . 'm';
        } else {
            return 'Less than 1m';
        }
    }

    /**
     * Get the remaining time in hours
     */
    public function getRemainingHoursAttribute(): int
    {
        if ($this->isExpired()) {
            return 0;
        }

        return max(0, $this->deadline->diffInHours(now()));
    }

    /**
     * Scope to get active (non-expired) deadlines
     */
    public function scopeActive($query)
    {
        return $query->where('deadline', '>', now());
    }

    /**
     * Scope to get expired deadlines
     */
    public function scopeExpired($query)
    {
        return $query->where('deadline', '<=', now());
    }

    /**
     * Scope to get deadlines by type
     */
    public function scopeOfType($query, string $type)
    {
        return $query->where('type', $type);
    }
}
