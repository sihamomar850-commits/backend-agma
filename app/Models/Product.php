<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'category_id',
        'name',
        'description',
        'original_price',
        'discount_price',
        'image',
        'stock',
        'is_featured'
    ];

    // علاقة المنتج بالقسم التابع له
    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}