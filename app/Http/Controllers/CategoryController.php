<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $transactionType = $request->get('type', 'product');
        
        // Get user's preferred language from their locale
        $user = Auth::user();
        $languageId = null;
        
        if ($user && $user->locale) {
            // Find language ID by locale key
            $language = \App\Models\Language::where('key', $user->locale)->first();
            $languageId = $language ? $language->id : null;
        }
        
        $categories = Category::where('is_active', true)
            ->where('type', $transactionType)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
            
        foreach ($categories as $category) {
            // Get localized name
            $category->name = $category->getLocalizedName($languageId);
            
            // Get subcategories with localized names
            $subcategories = Category::where('parent_id', $category->id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
                
            foreach ($subcategories as $subcategory) {
                $subcategory->name = $subcategory->getLocalizedName($languageId);
            }
            
            $category->subcategories = $subcategories;
        }
        
        return response()->json($categories);
    }

}