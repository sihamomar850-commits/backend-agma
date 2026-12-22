<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    // جلب جميع المتاجر (لدليل المتاجر في الفرونت)
    public function index()
    {
        return response()->json(Store::all());
    }

    // جلب تفاصيل متجر معين عبر الـ slug أو الـ id
    public function show($slug)
    {
        $store = Store::where('slug', $slug)->orWhere('id', $slug)->with('products')->first();
        if (!$store) {
            return response()->json(['message' => 'المتجر غير موجود'], 404);
        }
        return response()->json($store);
    }
}