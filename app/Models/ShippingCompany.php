<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ShippingCompany extends Model
{
    protected $fillable = ['name', 'slug', 'image', 'price', 'phone', 'email', 'website', 'description', 'is_active', 'requires_address', 'shipping_fee_required', 'delivery_time_required', 'sort_order'];

    protected $appends = ['logo_url'];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function packageSizes()
    {
        return $this->hasMany(ShippingPackageSize::class)->active()->ordered();
    }

    public function allPackageSizes()
    {
        return $this->hasMany(ShippingPackageSize::class)->ordered();
    }

    public function countries()
    {
        return $this->belongsToMany(Country::class, 'country_shipping_company');
    }

    public function parcelMachines()
    {
        return $this->hasMany(ParcelMachine::class)->active();
    }

    public function allParcelMachines()
    {
        return $this->hasMany(ParcelMachine::class);
    }

    public function getShippingCostAttribute()
    {
        return $this->price;
    }

    public function getLogoUrlAttribute()
    {
        // If image is a full URL (already processed), return it
        if ($this->image && filter_var($this->image, FILTER_VALIDATE_URL)) {
            return $this->image;
        }
        
        // If image is a storage path (starts with shipping-logos/), return storage URL
        if ($this->image && str_starts_with($this->image, 'shipping-logos/')) {
            return Storage::url($this->image);
        }
        
        // If image is a legacy SVG path (starts with /images/shipping/), return asset URL
        if ($this->image && str_starts_with($this->image, '/images/shipping/')) {
            return asset($this->image);
        }
        
        // If image is just a filename (legacy), return asset URL
        if ($this->image) {
            return asset('images/shipping/' . $this->image);
        }
        
        return null;
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
    
}
