<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'subtitle',
        'slug',
        'content',
        'position'
    ];

    protected function casts(): array
    {
        return [
            'title'     => 'array',
            'subtitle'  => 'array',
            'content'   => 'array'
        ];
    }
}
