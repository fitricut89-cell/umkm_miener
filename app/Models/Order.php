<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'customer_name',
        'phone',
        'address',
        'note',
        'payment_method',
        'total',
        'payment_status',
        'items',
    ];

    protected $casts = [
        'items' => 'array',
    ];
}