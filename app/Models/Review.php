<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Review extends Model
{
    protected $fillable = ['seller_name', 'buyer_name', 'rating', 'comment'];
}
