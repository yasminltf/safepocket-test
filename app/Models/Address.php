<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Country;

class Address extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'recipient',
        'phone',
        'street_line',
        'city',
        'state',
        'zip',
        'country_id',
        'status'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function country()
    {
        return $this->belongsTo(Country::class);
    }
}
