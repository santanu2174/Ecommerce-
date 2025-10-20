<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'order_id', 'user_id', 'user_name', 'product_name', 'product_details', 'product_image',
        'product_price', 'discount', 'offer_price', 'address', 'payment_amount',
        'payment_status', 'delivery_status', 'quantity'
    ];
}
