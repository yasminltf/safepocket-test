<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShippingPackageSize extends Model
{
    protected $fillable = [
        'shipping_company_id',
        'name',
        'dimensions',
        'price',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function shippingCompany()
    {
        return $this->belongsTo(ShippingCompany::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }
}