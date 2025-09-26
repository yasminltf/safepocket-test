<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = ['name', 'slug', 'icon', 'is_active', 'type', 'sort_order'];

    public function parent()
    {
        return $this->belongsTo(Category::class);
    }

    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter categories by type (product or service)
     */
    public function scopeByType($query, $type)
    {
        return $query->where('type', $type);
    }

    /**
     * Scope to get product categories
     */
    public function scopeProducts($query)
    {
        return $query->where('type', 'product');
    }

    /**
     * Scope to get service categories
     */
    public function scopeServices($query)
    {
        return $query->where('type', 'service');
    }

    /**
     * Scope to order by sort_order
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Scope to order by sort_order within type
     */
    public function scopeOrderedByType($query, $type = null)
    {
        $query = $query->orderBy('sort_order')->orderBy('name');
        
        if ($type) {
            $query->where('type', $type);
        }
        
        return $query;
    }

    /**
     * Scope to order subcategories by sort_order
     */
    public function scopeOrderedSubcategories($query, $parentId = null)
    {
        $query = $query->whereNotNull('parent_id');
        
        if ($parentId) {
            $query->where('parent_id', $parentId);
        }
        
        return $query->orderBy('sort_order')->orderBy('name');
    }

    /**
     * Get the translations for the category
     */
    public function translations()
    {
        return $this->hasMany(CategoryTranslation::class);
    }

    /**
     * Get the translation for a specific language
     */
    public function translation($languageId = null)
    {
        if (!$languageId) {
            $languageId = app()->getLocale() === 'en' ? 1 : 2; // Default to English or Spanish
        }
        
        return $this->hasOne(CategoryTranslation::class)->where('language_id', $languageId);
    }

    /**
     * Get the localized name for the category
     */
    public function getLocalizedName($languageId = null)
    {
        $translation = $this->translation($languageId)->first();
        return $translation ? $translation->name : $this->name;
    }

    /**
     * Get the localized description for the category
     */
    public function getLocalizedDescription($languageId = null)
    {
        $translation = $this->translation($languageId)->first();
        return $translation ? $translation->description : null;
    }
}
