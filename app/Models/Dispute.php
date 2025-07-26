<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Dispute extends Model
{
    use HasFactory;

    protected $fillable = [
        'transaction_id',
        'initiated_by',
        'reason',
        'resolution',
        'resolved',
        'status',
        'admin_notes',
        'assigned_admin_id',
        'previous_status', // Add this field to store the transaction status before dispute
    ];

    protected $casts = [
        'resolved' => 'boolean',
    ];

    /**
     * Get the transaction that owns the dispute.
     */
    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the user who initiated the dispute.
     */
    public function initiatedBy()
    {
        return $this->belongsTo(User::class, 'initiated_by');
    }

    /**
     * Get the assigned admin for this dispute.
     */
    public function assignedAdmin()
    {
        return $this->belongsTo(User::class, 'assigned_admin_id');
    }

    /**
     * Get dispute messages (using the same messages table with a flag).
     */
    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    /**
     * Scope for open disputes.
     */
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    /**
     * Scope for resolved disputes.
     */
    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    /**
     * Check if the dispute is open.
     */
    public function isOpen()
    {
        return $this->status === 'open';
    }

    /**
     * Check if the dispute is resolved.
     */
    public function isResolved()
    {
        return $this->status === 'resolved';
    }

    /**
     * Mark dispute as resolved.
     */
    public function markAsResolved($resolution = null)
    {
        $this->update([
            'status' => 'resolved',
            'resolved' => true,
            'resolution' => $resolution ?: $this->resolution,
        ]);
    }

    /**
     * Cancel the dispute
     */
    public function cancel()
    {
        $this->update([
            'status' => 'cancelled',
            'resolved' => true,
        ]);
    }
}
