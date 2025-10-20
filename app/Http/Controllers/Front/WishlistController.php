<?php

namespace App\Http\Controllers\Front;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    public function add(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
            'product_name' => 'required|string',
            'product_image' => 'nullable|string',
            'product_details' => 'nullable|string',
        ]);

    $userId = Auth::id();
    // Prevent duplicates for this user
    $existsQuery = Wishlist::where('product_id', $data['product_id']);
    if ($userId) $existsQuery->where('user_id', $userId);
    else $existsQuery->whereNull('user_id');
    $exists = $existsQuery->first();
        if ($exists) {
            return response()->json(['status' => 'exists']);
        }

        $wishlist = Wishlist::create([
            'product_id' => $data['product_id'],
            'product_name' => $data['product_name'],
            'product_image' => $data['product_image'] ?? null,
            'product_details' => $data['product_details'] ?? null,
            'user_id' => $userId,
        ]);

        $totalQuery = Wishlist::query();
        if ($userId) $totalQuery->where('user_id', $userId); else $totalQuery->whereNull('user_id');
        $total = $totalQuery->count();
        return response()->json(['status' => 'ok', 'item' => $wishlist, 'count' => $total]);
    }

    // Return total wishlist count
    public function count(Request $request)
    {
        $userId = Auth::id();
        $totalQuery = Wishlist::query();
        if ($userId) $totalQuery->where('user_id', $userId); else $totalQuery->whereNull('user_id');
        $total = $totalQuery->count();
        return response()->json(['count' => $total]);
    }

    // Remove wishlist item by product id
    public function remove(Request $request)
    {
        $data = $request->validate([
            'product_id' => 'required|integer',
        ]);
        $userId = Auth::id();
        $delQuery = Wishlist::where('product_id', $data['product_id']);
        if ($userId) $delQuery->where('user_id', $userId); else $delQuery->whereNull('user_id');
        $deleted = $delQuery->delete();
        $totalQuery = Wishlist::query();
        if ($userId) $totalQuery->where('user_id', $userId); else $totalQuery->whereNull('user_id');
        $total = $totalQuery->count();
        return response()->json(['status' => $deleted ? 'ok' : 'missing', 'count' => $total]);
    }
}
