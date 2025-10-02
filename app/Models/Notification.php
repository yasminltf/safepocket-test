<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Notification extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'type',
        'title',
        'message',
        'icon',
        'target_link',
        'action_buttons',
        'metadata',
        'read_at',
        'clicked_at',
    ];

    protected $casts = [
        'action_buttons' => 'array',
        'metadata' => 'array',
        'read_at' => 'datetime',
        'clicked_at' => 'datetime',
    ];

    // Notification types
    const TYPE_WELCOME = 'welcome';
    const TYPE_SUPPORT = 'support';
    const TYPE_TRANSACTION_REQUEST = 'transaction_request';
    const TYPE_BUY_REQUEST = 'buy_request';
    const TYPE_PAYMENT_SUCCESS = 'payment_success';
    const TYPE_TRANSACTION_SUCCESS = 'transaction_success';
    const TYPE_CHAT_MESSAGE = 'chat_message';
    const TYPE_REVIEW_REQUEST = 'review_request';
    const TYPE_WALLET_CREDIT = 'wallet_credit';
    const TYPE_INVOICE_ISSUED = 'invoice_issued';
    const TYPE_PAYMENT_RECEIVED = 'payment_received';
    const TYPE_SHIPPING = 'shipping';
    const TYPE_DELIVERY_CONFIRMATION = 'delivery_confirmation';
    const TYPE_DISPUTE_MESSAGE = 'dispute_message';
    const TYPE_DISPUTE_OPENED = 'dispute_opened';
    const TYPE_DISPUTE_CANCELLED = 'dispute_cancelled';
    const TYPE_WITHDRAWAL_APPROVED = 'withdrawal_approved';
    const TYPE_WITHDRAWAL_REJECTED = 'withdrawal_rejected';
    const TYPE_TRANSACTION_REFUND = 'transaction_refund';
    /**
     * Get the user that owns the notification.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Scope to get unread notifications.
     */
    public function scopeUnread($query)
    {
        return $query->whereNull('read_at');
    }

    /**
     * Scope to get read notifications.
     */
    public function scopeRead($query)
    {
        return $query->whereNotNull('read_at');
    }

    /**
     * Mark notification as read.
     */
    public function markAsRead(): void
    {
        $this->update(['read_at' => now()]);
    }

    /**
     * Mark notification as clicked.
     */
    public function markAsClicked(): void
    {
        $this->update(['clicked_at' => now()]);
    }

    /**
     * Check if notification is read.
     */
    public function isRead(): bool
    {
        return !is_null($this->read_at);
    }

    /**
     * Check if notification is unread.
     */
    public function isUnread(): bool
    {
        return is_null($this->read_at);
    }

    /**
     * Get the icon for the notification.
     */
    public function getIconAttribute($value): string
    {
        if ($value) {
            return $value;
        }

        // Default icons based on type
        return match($this->type) {
            self::TYPE_WELCOME => 'info-circle',
            self::TYPE_SUPPORT => 'info-circle',
            self::TYPE_TRANSACTION_REQUEST => 'swap',
            self::TYPE_BUY_REQUEST => 'handshake',
            self::TYPE_PAYMENT_SUCCESS => 'handshake',
            self::TYPE_TRANSACTION_SUCCESS => 'tick-circle',
            self::TYPE_CHAT_MESSAGE => 'profile',
            self::TYPE_REVIEW_REQUEST => 'star',
            self::TYPE_WALLET_CREDIT => 'wallet',
            self::TYPE_DISPUTE_MESSAGE => 'warning-2',
            self::TYPE_DISPUTE_OPENED => 'warning-2',
            self::TYPE_DISPUTE_CANCELLED => 'warning-2',
            self::TYPE_TRANSACTION_REFUND => 'refresh-ccw',
            default => 'info-circle',
        };
    }

    /**
     * Get formatted time for display.
     */
    public function getFormattedTimeAttribute(): string
    {
        $now = now();
        $diff = $now->diffInMinutes($this->created_at);

        if ($diff < 1) {
            return 'Just now';
        } elseif ($diff < 60) {
            return $diff . 'm ago';
        } elseif ($diff < 1440) {
            $hours = floor($diff / 60);
            return $hours . 'h ago';
        } else {
            $days = floor($diff / 1440);
            return $days . 'd ago';
        }
    }
}
