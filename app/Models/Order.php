<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Order extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_number',
        'customer_name',
        'mobile_number',
        'city',
        'product_name',
        'package_name',
        'quantity',
        'unit_price',
        'total_price',
        'status',
        'admin_notes',
        'event_id',
        'fbp',
        'fbc',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'integer',
            'unit_price' => 'decimal:2',
            'total_price' => 'decimal:2',
        ];
    }
}
