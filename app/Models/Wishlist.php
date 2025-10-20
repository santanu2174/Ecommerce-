<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Wishlist extends Model
{
    use HasFactory;

    protected $table = 'wishlists';

    protected $fillable = [
        'product_id',
        'product_name',
        'product_image',
        'product_details',
        'user_id',
    ];

    // Scope to current user
    public function scopeForUser($query, $userId = null)
    {
        if (!$userId) return $query->whereNull('user_id');
        return $query->where('user_id', $userId);
    }
}
