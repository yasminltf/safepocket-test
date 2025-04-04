<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\TransactionStatus;

class Transaction extends Model
{
    protected $fillable = ['buyer_id', 'seller_id', 'product_id', 'type', 'status', 'delivery_address', 'shipping_company_id', 'shipping_cost_on', 'shipping_time', 'offer_deadline', 'tracking_number'];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function shippingCompany()
    {
        return $this->belongsTo(ShippingCompany::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function getStatusAttribute()
    {
        return TransactionStatus::from($this->status)->name;
    }

    public function getShippingCostAttribute()
    {
        return $this->shippingCompany->price;
    }

    public function paymentDetails()
    {
        return $this->hasOne(PaymentDetails::class);
    }
}
