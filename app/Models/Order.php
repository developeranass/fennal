<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'customer_name', 'phone', 'address', 'status',
        'payment_received', 'payment_date',
    ];

    protected $casts = [
        'payment_received' => 'boolean',
        'payment_date' => 'date:Y-m-d',
    ];

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}