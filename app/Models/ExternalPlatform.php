<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ExternalPlatform extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'logo',
        'url',
        'discount_tag',
        'description',
        'is_featured',
    ];
}