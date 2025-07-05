<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionShipping extends Model
{
    protected $fillable = [
        'transaction_id',
        'tracking_code',
        'website',
        'description',
        'receipt_path',
        'shipped_at',
    ];

    protected $casts = [
        'shipped_at' => 'datetime',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
