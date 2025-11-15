<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\TransactionStatus;

class Transaction extends Model
{
    protected $fillable = ['buyer_id', 'seller_id', 'created_by_user_id', 'product_id', 'type', 'transaction_type', 'status', 'delivery_address', 'shipping_company_id', 'shipping_package_size_id', 'shipping_cost_on', 'shipping_time', 'offer_deadline', 'tracking_number', 'buyer_confirmed_at', 'seller_confirmed_at', 'confirmation_deadline', 'payment_deadline', 'payment_completed_at', 'service_executed_at', 'service_confirmed_at', 'reference_code', 'short_code', 'buyer_discount_percent', 'seller_discount_percent', 'service_start_date', 'service_deadline', 'service_details', 'parcel_machine_id', 'manual_shipping_cost', 'buyer_country_id'];

    protected $casts = [
        'buyer_confirmed_at' => 'datetime',
        'seller_confirmed_at' => 'datetime',
        'confirmation_deadline' => 'datetime',
        'payment_deadline' => 'datetime',
        'payment_completed_at' => 'datetime',
        'service_executed_at' => 'datetime',
        'service_confirmed_at' => 'datetime',
        'buyer_discount_percent' => 'decimal:2',
        'seller_discount_percent' => 'decimal:2',
        'service_start_date' => 'date',
        'service_deadline' => 'date',
        'manual_shipping_cost' => 'decimal:2',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function shippingCompany()
    {
        return $this->belongsTo(ShippingCompany::class);
    }

    public function shippingPackageSize()
    {
        return $this->belongsTo(ShippingPackageSize::class);
    }

    public function buyer()
    {
        return $this->belongsTo(User::class, 'buyer_id');
    }

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by_user_id');
    }

    public function parcelMachine()
    {
        return $this->belongsTo(ParcelMachine::class);
    }

    public function buyerCountry()
    {
        return $this->belongsTo(Country::class, 'buyer_country_id');
    }



    public function getShippingCostAttribute()
    {
        // If package size is selected, use its price, otherwise fall back to company's base price
        if ($this->shippingPackageSize) {
            return $this->shippingPackageSize->price;
        }
        
        return $this->shippingCompany->price ?? 0;
    }

    public function paymentDetails()
    {
        return $this->hasOne(PaymentDetails::class);
    }

    public function shipping()
    {
        return $this->hasOne(TransactionShipping::class);
    }

    public function deliveryDetails()
    {
        return $this->hasOne(TransactionDeliveryDetails::class);
    }

    /**
     * Get all deadlines for this transaction
     */
    public function deadlines()
    {
        return $this->hasMany(TransactionDeadline::class);
    }

    /**
     * Get a specific type of deadline
     */
    public function deadline($type)
    {
        return $this->deadlines()->ofType($type)->first();
    }

    /**
     * Get confirmation deadline
     */
    public function confirmationDeadline()
    {
        return $this->deadline('confirmation');
    }

    /**
     * Get payment deadline
     */
    public function paymentDeadline()
    {
        return $this->deadline('payment');
    }

    /**
     * Get delivery deadline
     */
    public function deliveryDeadline()
    {
        return $this->deadline('delivery');
    }

    /**
     * Get shipping deadline
     */
    public function shippingDeadline()
    {
        return $this->deadline('shipping');
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function feedbacks()
    {
        return $this->hasMany(UserFeedback::class);
    }

    public function dispute()
    {
        return $this->hasOne(Dispute::class);
    }

    /**
     * Get the transaction history records
     */
    public function history()
    {
        return $this->hasMany(TransactionHistory::class)->orderBy('created_at', 'desc');
    }

    /**
     * Get discount code usages for this transaction
     */
    public function discountCodeUsages()
    {
        return $this->hasMany(\App\Models\DiscountCodeUsage::class);
    }

    /**
     * Get the total discount amount for this transaction
     */
    public function getTotalDiscountAmount(): float
    {
        return $this->discountCodeUsages()->sum('discount_amount');
    }

    /**
     * Get the other party in the transaction for a given user
     */
    public function getOtherParty($userId)
    {
        if ($this->buyer_id == $userId) {
            return $this->seller;
        } elseif ($this->seller_id == $userId) {
            return $this->buyer;
        }
        return null;
    }

    /**
     * Check if this is a service transaction
     */
    public function isServiceTransaction(): bool
    {
        return $this->transaction_type === 'service';
    }

    /**
     * Check if this is a product transaction
     */
    public function isProductTransaction(): bool
    {
        return $this->transaction_type === 'product';
    }

    /**
     * Get the client (buyer in service transactions)
     */
    public function client()
    {
        return $this->buyer();
    }

    /**
     * Get the service provider (seller in service transactions)
     */
    public function serviceProvider()
    {
        return $this->seller();
    }

    /**
     * Get service deadline for this transaction
     */
    public function serviceDeadline()
    {
        return $this->deadline('service');
    }

    /**
     * Check if transaction is active (not completed, cancelled, or expired)
     */
    public function isActive()
    {
        return !in_array($this->status, ['successful', 'canceled', 'expired', 'refunded']);
    }

    /**
     * Generate a unique transaction reference code
     */
    public static function generateReferenceCode(): string
    {
        $prefix = 'TXN';
        $timestamp = now()->format('YmdHis');
        $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        $referenceCode = $prefix . $timestamp . $random;
        
        // Ensure uniqueness
        while (self::where('reference_code', $referenceCode)->exists()) {
            $random = str_pad(mt_rand(1, 9999), 4, '0', STR_PAD_LEFT);
            $referenceCode = $prefix . $timestamp . $random;
        }
        
        return $referenceCode;
    }

    /**
     * Generate a unique short code for transaction sharing
     * Uses base62 encoding (0-9, a-z, A-Z) to create 6-8 character codes
     */
    public static function generateShortCode(): string
    {
        $base62 = '0123456789abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $length = 7; // 7 characters provides good balance between uniqueness and brevity
        
        do {
            $shortCode = '';
            for ($i = 0; $i < $length; $i++) {
                $shortCode .= $base62[random_int(0, 61)];
            }
        } while (self::where('short_code', $shortCode)->exists());
        
        return $shortCode;
    }

    public function isOpen() {
        $productOpenStatuses = [
            \App\TransactionStatus::PENDING->value,
            \App\TransactionStatus::WAITING_CONFIRMATION->value,
            \App\TransactionStatus::ACCEPTED->value,
            \App\TransactionStatus::COMPLETED->value,
            \App\TransactionStatus::SHIPPED->value,
            \App\TransactionStatus::DISPUTE->value,
        ];
        $serviceOpenStatuses = [
            \App\ServiceTransactionStatus::PENDING->value,
            \App\ServiceTransactionStatus::WAITING_CONFIRMATION->value,
            \App\ServiceTransactionStatus::ACCEPTED->value,
            \App\ServiceTransactionStatus::IN_PROGRESS->value,
            \App\ServiceTransactionStatus::COMPLETED->value,
            \App\ServiceTransactionStatus::DISPUTE->value,
        ];
        if ($this->isServiceTransaction()) {
            return in_array($this->status, $serviceOpenStatuses);
        } else {
            return in_array($this->status, $productOpenStatuses);
        }
    }

    public function isCancelled() {
        $productCancelledStatuses = [
            \App\TransactionStatus::CANCELLED->value,
            \App\TransactionStatus::CANCELLED_BY_BUYER->value,
            \App\TransactionStatus::CANCELLED_BY_SELLER->value,
            \App\TransactionStatus::CANCELLED_BY_ADMIN->value,
            \App\TransactionStatus::CANCELLED_BY_SYSTEM->value,
        ];
        $serviceCancelledStatuses = [
            \App\ServiceTransactionStatus::CANCELLED->value,
            \App\ServiceTransactionStatus::CANCELLED_BY_CLIENT->value,
            \App\ServiceTransactionStatus::CANCELLED_BY_PROVIDER->value,
            \App\ServiceTransactionStatus::CANCELLED_BY_ADMIN->value,
            \App\ServiceTransactionStatus::CANCELLED_BY_SYSTEM->value,
        ];
        if ($this->isServiceTransaction()) {
            return in_array($this->status, $serviceCancelledStatuses);
        } else {
            return in_array($this->status, $productCancelledStatuses);
        }
    }

    /**
     * Boot method to automatically generate reference code and short code
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($transaction) {
            if (empty($transaction->reference_code)) {
                $transaction->reference_code = self::generateReferenceCode();
            }
            if (empty($transaction->short_code)) {
                $transaction->short_code = self::generateShortCode();
            }
        });
    }
}
