<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'dispute_id',
        'sender_id',
        'content',
        'type',
        'is_read',
        'is_admin_message',
        'metadata'
    ];

    protected $casts = [
        'is_read' => 'boolean',
        'is_admin_message' => 'boolean',
        'metadata' => 'json',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function dispute()
    {
        return $this->belongsTo(Dispute::class);
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Scope for unread messages
     */
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }

    /**
     * Scope for messages in a specific transaction
     */
    public function scopeForTransaction($query, $transactionId)
    {
        return $query->where('transaction_id', $transactionId);
    }

    /**
     * Scope for dispute messages
     */
    public function scopeForDispute($query, $disputeId)
    {
        return $query->where('dispute_id', $disputeId);
    }

    /**
     * Scope for admin messages
     */
    public function scopeAdminMessages($query)
    {
        return $query->where('is_admin_message', true);
    }

    /**
     * Mark message as read
     */
    public function markAsRead()
    {
        $this->update(['is_read' => true]);
    }
} 