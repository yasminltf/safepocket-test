<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class TransactionReceipt extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'transaction_id',
        'wallet_transaction_id',
        'amount',
        'receipt_number',
        'payment_method',
        'metadata',
        'generated_at',
        'sent_at',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'metadata' => 'array',
        'generated_at' => 'datetime',
        'sent_at' => 'datetime',
    ];

    /**
     * Get the user that owns the receipt.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the transaction that this receipt is for.
     */
    public function transaction(): BelongsTo
    {
        return $this->belongsTo(Transaction::class);
    }

    /**
     * Get the wallet transaction that this receipt is for.
     */
    public function walletTransaction(): BelongsTo
    {
        return $this->belongsTo(WalletTransaction::class);
    }

    /**
     * Generate a unique receipt number for transaction payments.
     */
    public static function generateReceiptNumber(): string
    {
        $prefix = 'RCPT-';
        $timestamp = now()->format('YmdHis');
        $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        $receiptNumber = $prefix . $timestamp . '-' . $random;
        
        // Ensure uniqueness
        while (self::where('receipt_number', $receiptNumber)->exists()) {
            $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $receiptNumber = $prefix . $timestamp . '-' . $random;
        }
        
        return $receiptNumber;
    }
} 