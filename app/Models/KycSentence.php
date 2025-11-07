<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class KycSentence extends Model
{
    protected $fillable = [
        'sentence',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope for active sentences
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for ordering by sort_order
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('created_at');
    }

    /**
     * Get the translations for the KYC sentence
     */
    public function translations()
    {
        return $this->hasMany(KycSentenceTranslation::class);
    }

    /**
     * Get the translation for a specific language
     */
    public function translation($languageKey = null)
    {
        if (!$languageKey) {
            $languageKey = app()->getLocale();
        }
        
        return $this->hasOne(KycSentenceTranslation::class)
            ->whereHas('language', function ($query) use ($languageKey) {
                $query->where('key', $languageKey)->where('active', true);
            });
    }

    /**
     * Get the localized sentence
     */
    public function getLocalizedSentence($languageKey = null)
    {
        $translation = $this->translation($languageKey)->first();
        return $translation ? $translation->sentence : $this->sentence;
    }
}

