<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParcelMachine extends Model
{
    protected $fillable = [
        'shipping_company_id',
        'country_id',
        'name',
        'address',
        'city',
        'zip',
        'x_coordinate',
        'y_coordinate',
        'is_active',
    ];

    protected $casts = [
        'x_coordinate' => 'decimal:7',
        'y_coordinate' => 'decimal:7',
        'is_active' => 'boolean',
    ];

    public function shippingCompany()
    {
        return $this->belongsTo(ShippingCompany::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeByCountry($query, $countryId)
    {
        return $query->where('country_id', $countryId);
    }

    public function scopeByShippingCompany($query, $shippingCompanyId)
    {
        return $query->where('shipping_company_id', $shippingCompanyId);
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('address', 'like', "%{$search}%")
              ->orWhere('city', 'like', "%{$search}%");
        });
    }

    public function getFullAddressAttribute()
    {
        $parts = array_filter([
            $this->address,
            $this->city,
            $this->zip
        ]);
        
        return implode(', ', $parts);
    }
}