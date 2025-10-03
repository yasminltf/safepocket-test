<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

class DisputeMessage extends Model
{
    protected $fillable = [
        'transaction_type',
        'user_role',
        'title',
        'content',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope for active messages
     */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for specific transaction type
     */
    public function scopeForTransactionType(Builder $query, string $transactionType): Builder
    {
        return $query->where('transaction_type', $transactionType);
    }

    /**
     * Scope for specific user role
     */
    public function scopeForUserRole(Builder $query, string $userRole): Builder
    {
        return $query->where('user_role', $userRole);
    }

    /**
     * Scope for ordering by sort_order
     */
    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('created_at');
    }

    /**
     * Get messages for a specific transaction type and user role
     */
    public static function getForTransactionAndRole(string $transactionType, string $userRole): Builder
    {
        return static::active()
            ->forTransactionType($transactionType)
            ->forUserRole($userRole)
            ->ordered();
    }

    /**
     * Get the translations for the dispute message
     */
    public function translations()
    {
        return $this->hasMany(DisputeMessageTranslation::class);
    }

    /**
     * Get the translation for a specific language
     */
    public function translation($languageKey = null)
    {
        if (!$languageKey) {
            $languageKey = app()->getLocale();
        }
        
        return $this->hasOne(DisputeMessageTranslation::class)
            ->whereHas('language', function ($query) use ($languageKey) {
                $query->where('key', $languageKey)->where('active', true);
            });
    }

    /**
     * Get the localized title for the dispute message
     */
    public function getLocalizedTitle($languageKey = null)
    {
        $translation = $this->translation($languageKey)->first();
        return $translation ? $translation->title : $this->title;
    }

    /**
     * Get the localized content for the dispute message
     */
    public function getLocalizedContent($languageKey = null)
    {
        $translation = $this->translation($languageKey)->first();
        return $translation ? $translation->content : $this->content;
    }
}
