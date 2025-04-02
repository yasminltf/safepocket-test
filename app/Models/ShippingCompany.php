<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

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
    
}
