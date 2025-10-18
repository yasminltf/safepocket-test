<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Google2faSetting extends Model
{
    protected $fillable = [
        'user_id',
        'google2fa_secret',
        'is_enabled',
        'activated_at',
    ];

    protected $casts = [
        'is_enabled' => 'boolean',
        'activated_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {

        return $this->belongsTo(User::class);
    }
}
