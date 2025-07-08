<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TransactionDeliveryDetails extends Model
{
    protected $fillable = [
        'transaction_id',
        'recipient_name',
        'recipient_phone',
        'address_title',
        'street_line',
        'city',
        'state',
        'zip_code',
        'country',
        'shipping_company_id',
        'shipping_cost_on',
        'shipping_time_hours',
    ];

    public function transaction()
    {
        return $this->belongsTo(Transaction::class);
    }

    public function shippingCompany()
    {
        return $this->belongsTo(ShippingCompany::class);
    }

    /**
     * Get formatted address string
     */
    public function getFormattedAddressAttribute()
    {
        return implode(', ', array_filter([
            $this->street_line,
            $this->city,
            $this->state,
            $this->zip_code,
            $this->country
        ]));
    }

    /**
     * Get full recipient info
     */
    public function getRecipientInfoAttribute()
    {
        return [
            'name' => $this->recipient_name,
            'phone' => $this->recipient_phone,
            'address' => $this->formatted_address,
        ];
    }
}
