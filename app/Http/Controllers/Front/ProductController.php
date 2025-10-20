<?php
namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;

class ProductController extends Controller
{
    public function search(Request $request)
    {
        $query = $request->input('q');
        $products = Product::where('product_name', 'like', "%{$query}%")
            ->orWhere('description', 'like', "%{$query}%")
            ->get();
        $banners = \App\Models\Banner::where('status', 1)->orderBy('sort')->get();
        return view('front.search', compact('products', 'query', 'banners'));
    }

    public function show($id)
    {
        $product = \App\Models\Product::with(['category'])->findOrFail($id);
        return view('front.product_details', compact('product'));
    }
}
