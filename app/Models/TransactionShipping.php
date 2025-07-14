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
        'delivery_image_path',
        'shipped_at',
        'delivered_at',
    ];

    protected $casts = [
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }
}
