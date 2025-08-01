<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Http\Request;

class TransactionHistory extends Model
{
    protected $fillable = [
        'transaction_id',
        'user_id',
        'action',
        'description',
        'metadata',
        'ip_address',
        'user_agent',
        'previous_status',
        'new_status',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    /**
     * Get the transaction that owns the history record.
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the user who initiated the action.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Create a history record for a transaction action
     */
    public static function record(
        Transaction $transaction,
        string $action,
        string $description = null,
        array $metadata = [],
        ?User $user = null,
        ?Request $request = null
    ): self {
        $data = [
            'transaction_id' => $transaction->id,
            'action' => $action,
            'description' => $description,
            'metadata' => $metadata,
            'previous_status' => $transaction->getOriginal('status'),
            'new_status' => $transaction->status,
        ];

        if ($user) {
            $data['user_id'] = $user->id;
        }

        if ($request) {
            $data['ip_address'] = $request->ip();
            $data['user_agent'] = $request->userAgent();
        }

        return self::create($data);
    }

    /**
     * Get human-readable action name
     */
    public function getActionNameAttribute(): string
    {
        return match($this->action) {
            'created' => 'Transaction Created',
            'buyer_confirmed' => 'Buyer Confirmed',
            'seller_confirmed' => 'Seller Confirmed',
            'payment_completed' => 'Payment Completed',
            'shipping_started' => 'Shipping Started',
            'shipping_completed' => 'Shipping Completed',
            'delivery_confirmed' => 'Delivery Confirmed',
            'dispute_opened' => 'Dispute Opened',
                    'dispute_resolved' => 'Dispute Resolved',
        'cancelled' => 'Transaction Cancelled',
        'expired' => 'Transaction Expired',
        'refunded' => 'Transaction Refunded',
        'status_changed' => 'Status Changed',
        'edited' => 'Transaction Edited',
        'closed' => 'Transaction Closed',
        'reported' => 'Transaction Reported',
        'refused' => 'Transaction Refused',
            default => ucfirst(str_replace('_', ' ', $this->action)),
        };
    }

    /**
     * Get status change description
     */
    public function getStatusChangeDescriptionAttribute(): ?string
    {
        if (!$this->previous_status || !$this->new_status) {
            return null;
        }

        $statusNames = [
            0 => 'Pending',
            1 => 'Waiting Confirmation',
            2 => 'Accepted',
            3 => 'Rejected',
            4 => 'Cancelled',
            5 => 'Completed',
            6 => 'Shipped',
            7 => 'Delivered',
            8 => 'Expired',
            9 => 'Dispute',
            10 => 'Refunded',
            11 => 'Cancelled by Seller',
            12 => 'Cancelled by Buyer',
            13 => 'Cancelled by Admin',
            14 => 'Cancelled by System',
        ];

        $previous = $statusNames[$this->previous_status] ?? 'Unknown';
        $new = $statusNames[$this->new_status] ?? 'Unknown';

        return "Status changed from {$previous} to {$new}";
    }

    /**
     * Get formatted created date for user's timezone
     */
    public function getFormattedCreatedAtAttribute(): string
    {
        return $this->created_at->format('M j, Y g:i A');
    }

    /**
     * Get user name or "System" if no user
     */
    public function getUserNameAttribute(): string
    {
        return $this->user ? $this->user->name : 'System';
    }
}
