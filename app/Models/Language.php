<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Language extends Model
{
    protected $fillable = [
        'code',
        'name',
        'native_name',
        'flag_emoji',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Get active languages ordered by sort_order
     */
    public static function getActive(): Collection
    {
        return static::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
    }

    /**
     * Get languages as options for form selects
     */
    public static function getAsOptions(): array
    {
        return static::getActive()
            ->pluck('name', 'code')
            ->toArray();
    }

    /**
     * Get language display name with emoji
     */
    public function getDisplayNameAttribute(): string
    {
        return $this->flag_emoji ? "{$this->flag_emoji} {$this->name}" : $this->name;
    }

    /**
     * Scope for active languages
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
