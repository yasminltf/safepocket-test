<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Language extends Model
{
    protected $fillable = [
        'name',
        'key',
        'active',
        'order'
    ];

    protected function casts(): array
    {
        return [
            'active' => 'boolean'
        ];
    }

    public function scopeIsActive($query)
    {
        return $query->where('active', true);
    }
}
