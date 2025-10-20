<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Product;

class CategoryController extends Controller
{
    public function show($slug)
    {
    $category = Category::with('subcategories')->where('url', $slug)->where('status', 1)->firstOrFail();
    $products = Product::where('category_id', $category->id)->where('status', 1)->get();
    return view('front.category', compact('category', 'products'));
    }
}