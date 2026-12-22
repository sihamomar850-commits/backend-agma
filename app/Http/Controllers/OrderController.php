<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // حفظ طلب شراء جديد
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_name'    => 'required|string|max:255',
            'customer_phone'   => 'required|string|max:50',
            'customer_address' => 'required|string',
            'product_id'       => 'required|exists:products,id',
            'quantity'         => 'required|integer|min:1',
            'total_price'      => 'required|numeric',
        ]);

        $order = Order::create($validated);

        return response()->json([
            'message' => 'تم استلام طلب الشراء بنجاح في متجر أجما أوتلت!',
            'order'   => $order
        ], 201);
    }
}