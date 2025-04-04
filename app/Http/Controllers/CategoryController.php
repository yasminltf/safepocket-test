<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::where('is_active', true)->whereNull('parent_id')->get();
        foreach ($categories as $category) {
            $category->subcategories = Category::where('parent_id', $category->id)->get();
        }
        return response()->json($categories);
    }
}