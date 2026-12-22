<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'customer_address',
        'product_id',
        'quantity',
        'total_price',
        'status',
    ];

    // علاقة الطلب بالمنتج
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}