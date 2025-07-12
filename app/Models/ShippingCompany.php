<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class ShippingCompany extends Model
{
    protected $fillable = ['name', 'slug', 'image', 'price', 'phone', 'email', 'website', 'description', 'is_active'];

    public function transactions()
    {
        return $this->hasMany(Transaction::class);
    }

    public function getShippingCostAttribute()
    {
        return $this->price;
    }

    public function getLogoUrlAttribute()
    {
        if ($this->image && Storage::disk('public')->exists($this->image)) {
            return Storage::url($this->image);
        }
        // fallback for legacy SVGs in public/images/shipping
        if ($this->image) {
            return asset('images/shipping/' . $this->image);
        }
        return null;
    }
    
}
