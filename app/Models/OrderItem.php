<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = ['product', 'bag_kg', 'quantity', 'rate_per_kg', 'amount'];
}