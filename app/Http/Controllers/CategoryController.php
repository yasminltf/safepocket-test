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
            ->get();
            
        foreach ($categories as $category) {
            $category->subcategories = Category::where('parent_id', $category->id)
                ->where('is_active', true)
                ->get();
        }
        
        return response()->json($categories);
    }
}