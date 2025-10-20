<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Brand;
use App\Models\Product;

class BrandController extends Controller
{
    public function showProducts($slug)
    {
        $brand = Brand::where('url', $slug)->where('status', 1)->firstOrFail();
        $products = Product::where('brand_id', $brand->id)->where('status', 1)->get();
        return view('front.brand_products', compact('brand', 'products'));
    }
}
