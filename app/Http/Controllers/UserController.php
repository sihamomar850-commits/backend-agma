<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    // 1. جلب جميع المستخدمين مع الفلاتر والبحث
    public function index(Request $request)
    {
        $query = User::query();

        // بحث بالاسم أو البريد أو الكود
        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(function($q) use ($s) {
                $q->where('name', 'like', "%$s%")
                  ->orWhere('email', 'like', "%$s%")
                  ->orWhere('code', 'like', "%$s%")
                  ->orWhere('phone', 'like', "%$s%");
            });
        }

        // فلترة بنوع المستخدم (متجر / عميل)
        if ($request->filled('user_type') && $request->user_type !== 'الكل') {
            $query->where('user_type', $request->user_type);
        }

        // فلترة بالحالة (نشط / موقوف)
        if ($request->filled('status') && $request->status !== 'الكل') {
            $query->where('status', $request->status);
        }

        // فلترة بالمدينة
        if ($request->filled('city') && $request->city !== 'الكل') {
            $query->where('city', $request->city);
        }

        return response()->json($query->latest()->get());
    }

    // 2. عرض تفاصيل مستخدم واحد
    public function show($id)
    {
        $user = User::with('store')->find($id);
        if (!$user) {
            return response()->json(['message' => 'المستخدم غير موجود'], 404);
        }
        return response()->json($user);
    }

    // 3. تعديل بيانات المستخدم وتغيير الرتبة (إلى أدمن أو تاجر أو عميل)
    public function update(Request $request, $id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'المستخدم غير موجود'], 404);
        }

        $validated = $request->validate([
            'name'        => 'sometimes|string|max:255',
            'owner_name'  => 'nullable|string|max:255',
            'email'       => 'sometimes|email|unique:users,email,'.$id,
            'phone'       => 'nullable|string',
            'city'        => 'nullable|string',
            'specialty'   => 'nullable|string',
            'address'     => 'nullable|string',
            'role'        => 'sometimes|in:user,merchant,admin', // تغيير الرتبة
            'user_type'   => 'sometimes|in:متجر,عميل,أدمن',
            'status'      => 'sometimes|in:نشط,موقوف',
        ]);

        // مزامنة نوع المستخدم مع الرتبة تلقائياً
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
            'message' => 'تم تحديث بيانات الحساب والصلاحية بنجاح!',
            'user'    => $user
        ]);
    }

    // 4. تعطيل أو تنشيط الحساب فورياً
    public function toggleStatus($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'المستخدم غير موجود'], 404);
        }

        $user->status = ($user->status === 'نشط') ? 'موقوف' : 'نشط';
        $user->save();

        return response()->json([
            'message' => 'تم تغيير حالة الحساب إلى ' . $user->status,
            'status'  => $user->status
        ]);
    }

    // 5. حذف المستخدم
    public function destroy($id)
    {
        $user = User::find($id);
        if (!$user) {
            return response()->json(['message' => 'المستخدم غير موجود'], 404);
        }

        // حماية: منع حذف الأدمن الوحيد
        if ($user->role === 'admin' && User::where('role', 'admin')->count() <= 1) {
            return response()->json(['message' => 'لا يمكن حذف المسؤول الأساسي الوحيد للنظام!'], 403);
        }

        $user->delete();

        return response()->json(['message' => 'تم حذف الحساب بنجاح']);
    }
}