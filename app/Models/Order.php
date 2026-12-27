<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    // total is left out on purpose: only the server sets it
    protected $fillable = [
    'customer_name', 'phone', 'address', 'product',
    'bag_kg', 'quantity', 'rate_per_kg', 'status', 'payment_received',
    ];

    protected $casts = [
        'payment_received' => 'boolean',
        'payment_date' => 'date:Y-m-d',
    ];

    protected static function booted(): void
    {
        static::saving(function (Order $order) {
            $order->total = $order->bag_kg * $order->quantity * $order->rate_per_kg;
        });
    }
}