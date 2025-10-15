<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = [
        'name',
        'country_code',
        'is_active',
        'flag_path',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function addresses()
    {
        return $this->hasMany(Address::class);
    }

    public function verificationAddresses()
    {
        return $this->hasMany(VerificationAddress::class);
    }

    public function transactionDeliveryDetails()
    {
        return $this->hasMany(TransactionDeliveryDetails::class);
    }

    public function shippingCompanies()
    {
        return $this->belongsToMany(ShippingCompany::class, 'country_shipping_company');
    }

    public function parcelMachines()
    {
        return $this->hasMany(ParcelMachine::class)->active();
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeInactive($query)
    {
        return $query->where('is_active', false);
    }

    // Accessors
    public function getFlagUrlAttribute()
    {
        return $this->flag_path ? asset('storage/' . $this->flag_path) : null;
    }
}