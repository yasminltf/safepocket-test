<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Page extends Model
{
    protected $fillable = [
        'title',
        'label',
        'subtitle',
        'slug',
        'content',
        'position',
        'show_in_footer',
        'show_in_app'
    ];

    protected function casts(): array
    {
        return [
            'title'             => 'array',
            'label'             => 'array',
            'subtitle'          => 'array',
            'content'           => 'array',
            'show_in_footer'    => 'boolean',
            'show_in_app'       => 'boolean',
        ];
    }
}
