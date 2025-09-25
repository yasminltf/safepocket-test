<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        $transactionType = $request->get('type', 'product');
        
        $categories = Category::where('is_active', true)
            ->where('type', $transactionType)
            ->whereNull('parent_id')
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();
            
        foreach ($categories as $category) {
            $category->subcategories = Category::where('parent_id', $category->id)
                ->where('is_active', true)
                ->orderBy('sort_order')
                ->orderBy('name')
                ->get();
        }
        
        return response()->json($categories);
    }
}