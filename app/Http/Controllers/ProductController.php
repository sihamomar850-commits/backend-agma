<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // 1. جلب جميع المنتجات مع القسم التابع لها
    public function index()
    {
        return response()->json(Product::with('category')->get());
    }

    // 2. جلب تفاصيل منتج واحد بواسطة الـ ID
    public function show($id)
    {
        $product = Product::with('category')->find($id);
        if (!$product) {
            return response()->json(['message' => 'المنتج غير موجود'], 404);
        }
        return response()->json($product);
    }

    // 3. جلب عروض الأوتلت المميزة فقط
    public function featured()
    {
        return response()->json(Product::with('category')->where('is_featured', 1)->get());
    }
}