<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Store;
use App\Models\Product;
use App\Models\Order;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{

// دالة إحصائيات لوحة التحكم الرئيسية للأدمن
    public function dashboardStats()
    {
        return response()->json([
            'total_users'       => User::count(),
            'total_merchants'   => User::where('role', 'merchant')->count(),
            'total_customers'   => User::where('role', 'user')->count(),
            'active_users'      => User::where('status', 'نشط')->count(),
            'suspended_users'   => User::where('status', 'موقوف')->count(),
            'total_stores'      => \App\Models\Store::count(),
            'total_products'    => \App\Models\Product::count(),
            'total_orders'      => \App\Models\Order::count(),
        ]);
    }
    // 1. الأدمن يستعرض قائمة كل الحسابات (مع فلاتر البحث والمدينة والحالة)
    public function index(Request $request)
    {
        $query = User::query();

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%")
                  ->orWhere('code', 'like', "%$s%");
            });
        }

        if ($request->filled('user_type') && $request->user_type !== 'الكل') {
            $query->where('user_type', $request->user_type);
        }

        if ($request->filled('status') && $request->status !== 'الكل') {
            $query->where('status', $request->status);
        }

        return response()->json($query->latest()->get());
    }

    // 2. الأدمن يفتح تفاصيل متجر أو عميل معين
    public function show($id)
    {
        $user = User::with('store')->find($id);
        if (!$user) {
            return response()->json(['message' => 'الحساب غير موجود'], 404);
        }
        return response()->json($user);
    }

    // 3. الأدمن يعدل بيانات الحساب ويرقيه إلى أدمن أو متجر
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'الحساب غير موجود'], 404);
        }

        $validated = $request->validate([
            'name'       => 'sometimes|string|max:255',
            'owner_name' => 'nullable|string|max:255',
            'email'      => 'sometimes|email|unique:users,email,'.$id,
            'phone'      => 'nullable|string',
            'city'       => 'nullable|string',
            'specialty'  => 'nullable|string',
            'address'    => 'nullable|string',
            'role'       => 'sometimes|in:user,merchant,admin', // ترقية الحساب
            'user_type'  => 'sometimes|in:متجر,عميل,أدمن',
            'status'     => 'sometimes|in:نشط,موقوف',
        ]);

        // إذا الأدمن اختار ترقية الحساب لأدمن أو متجر
        if (isset($validated['role'])) {
            if ($validated['role'] === 'admin') {
                $validated['user_type'] = 'أدمن';
            } elseif ($validated['role'] === 'merchant') {
                $validated['user_type'] = 'متجر';
            } else {
                $validated['user_type'] = 'عميل';
            }
        }

        $user->update($validated);

        return response()->json([
            'message' => 'تم تحديث بيانات الحساب وصلاحياته من قبل الإدارة بنجاح',
            'user'    => $user
        ]);
    }

    // 4. الأدمن يضغط على زر "تأكيد التعطيل" لتعطيل أو تنشيط الحساب
    public function toggleStatus($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'الحساب غير موجود'], 404);
        }

        $user->status = ($user->status === 'نشط') ? 'موقوف' : 'نشط';
        $user->save();

        return response()->json([
            'message' => 'تم تغيير حالة الحساب إلى ' . $user->status,
            'status'  => $user->status
        ]);
    }

    // 5. الأدمن يحذف الحساب
    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'الحساب غير موجود'], 404);
        }

        // حماية: منع الأدمن من حذف نفسه إذا كان المسؤول الوحيد
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return response()->json(['message' => 'تحذير أمني: لا يمكن حذف الأدمن الرئيسي الوحيد للنظام!'], 403);
        }

        $user->delete();

        return response()->json(['message' => 'تم حذف الحساب بنجاح']);
    }
}