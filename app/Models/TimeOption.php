<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TimeOption extends Model
{
    // type: delivery, confirm, payment_deadline
    protected $fillable = ['type', 'value', 'order'];

    public function scopeOfType($query, $type)
    {
        return $query->where('type', $type)->orderBy('order');
    }
}
