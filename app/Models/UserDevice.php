<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class UserDevice extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'device_id',
        'session_id',
        'device_name',
        'device_type',
        'operating_system',
        'browser',
        'ip_address',
        'location',
        'user_agent',
        'is_current_device',
        'last_activity',
        'is_active',
    ];

    protected $casts = [
        'last_activity' => 'datetime',
        'is_current_device' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Update the last activity timestamp
     */
    public function updateActivity(): void
    {
        $this->update(['last_activity' => now()]);
    }

    /**
     * Terminate the device session
     */
    public function terminate(): void
    {
        $this->update(['is_active' => false]);
    }

    /**
     * Get formatted last activity time
     */
    public function getFormattedLastActivityAttribute(): string
    {
        if ($this->last_activity->isToday()) {
            return 'Today at ' . $this->last_activity->format('H:i');
        } elseif ($this->last_activity->isYesterday()) {
            return 'Yesterday at ' . $this->last_activity->format('H:i');
        } else {
            return $this->last_activity->format('M d, Y \a\t H:i');
        }
    }

    /**
     * Get formatted creation date
     */
    public function getFormattedDateAttribute(): string
    {
        return $this->created_at->format('d-m-y - H:i');
    }

    /**
     * Scope for active devices
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for inactive devices
     */
    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }
}
