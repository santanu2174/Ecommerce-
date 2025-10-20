<?php
namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Str;

class DeliveryService
{
    /**
     * Simulate sending a delivery request to courier and update the order
     * @param Order $order
     * @return Order
     */
    public static function requestDelivery(Order $order)
    {
        // Generate a fake tracking number
        $tracking = 'TRK' . time() . rand(100,999);
        $order->tracking_number = $tracking;
        $order->delivery_status = 'Shipped';
        $order->save();
        return $order;
    }
}
