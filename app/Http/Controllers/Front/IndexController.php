<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class IndexController extends Controller
{
    public function index(){
        $banners = \App\Models\Banner::where('status', 1)->orderBy('sort')->get();
        $electronicsCategory = \App\Models\Category::where('name', 'Electronics')->first();
        $appliancesCategory = \App\Models\Category::where('name', 'Appliances')->first();
        $electronicsCount = $electronicsCategory ? \App\Models\Product::where('category_id', $electronicsCategory->id)->count() : 0;
        $appliancesCount = $appliancesCategory ? \App\Models\Product::where('category_id', $appliancesCategory->id)->count() : 0;
    $accessoriesCategory = \App\Models\Category::where('name', 'Accessories')->first();
    $accessoriesCount = $accessoriesCategory ? \App\Models\Product::where('category_id', $accessoriesCategory->id)->count() : 0;
    $featuredProducts = \App\Models\Product::where('status', 1)->orderByDesc('id')->take(8)->get();
    $newArrivals = \App\Models\Product::where('status', 1)->orderByDesc('created_at')->take(4)->get();
    return view('front.index', compact('banners', 'electronicsCount', 'appliancesCount', 'accessoriesCount', 'featuredProducts', 'newArrivals'));
    }
}
