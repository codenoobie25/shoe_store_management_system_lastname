<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ShoeProduct extends Model
{
    protected $fillable = [
        'name',
        'brand',
        'category',
        'size',
        'color',
        'stock_quantity',
        'price',
        'description',
    ];

    protected $casts = [
        'stock_quantity' => 'integer',
        'price' => 'decimal:2',
    ];

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }
}
