<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'logo',
        'cover',
        'description',
        'city',
        'specialty',
        'rating',
        'reviews_count',
        'offers_count',
        'is_verified',
        'is_featured',
        'status',
    ];

    // علاقة المتجر بمنتجاته
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}