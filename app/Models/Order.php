<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'product_id', 'product_name', 'seller_name', 'buyer_name',
        'quantity', 'unit', 'delivery_address', 'note', 'status'
    ];
}
