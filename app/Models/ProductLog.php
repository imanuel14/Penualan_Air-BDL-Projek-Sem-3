<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProductLog extends Model
{
    public $timestamps = false; // karena kita hanya pakai created_at
    protected $fillable = ['action', 'product_name', 'stock', 'price'];
}
