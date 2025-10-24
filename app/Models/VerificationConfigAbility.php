<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VerificationConfigAbility extends Model
{
    protected $fillable = [
        'verification_config_id',
        'language_id',
        'ability',
        'sort_order'
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Get the verification config that owns this ability
     */
    public function verificationConfig()
    {
        return $this->belongsTo(VerificationConfig::class);
    }

    /**
     * Get the language for this ability
     */
    public function language()
    {
        return $this->belongsTo(Language::class);
    }
}
