<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    protected $fillable = ['brand', 'rice_type', 'packets', 'price_per_packet', 'received_on'];

    protected $casts = ['received_on' => 'date:Y-m-d'];
}