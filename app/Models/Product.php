<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $fillable = [
        'name', 'category', 'price', 'stock', 'unit', 'location',
        'description', 'emoji', 'delivery_available', 'seller_name'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'delivery_available' => 'boolean',
    ];

    public function orders() { return $this->hasMany(Order::class); }
}
