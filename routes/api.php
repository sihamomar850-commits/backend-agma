<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminUserController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| هنا يتم تعريف جميع مسارات الـ API الخاصة بالمشروع
*/

// ==========================================
// مسارات المستخدمين المسجل دخولهم (محمية بـ Sanctum)
// ==========================================
Route::middleware(['auth:sanctum'])->group(function () {

    // 1. جلب بيانات المستخدم المسجل دخوله حالياً
    Route::get('/user', function (Request $request) {
        return $request->user();
    });

    // ==========================================
    // 2. مسارات المدير (Admin فقط)
    // ==========================================
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {

        // شاشة الإحصائيات الرئيسية
        Route::get('/dashboard-stats', [AdminUserController::class, 'dashboardStats']);

        // إدارة المستخدمين والحسابات
        Route::get('/users', [AdminUserController::class, 'index']);                             // عرض كل الحسابات (مع البحث والفلترة)
        Route::get('/users/{id}', [AdminUserController::class, 'show']);                          // عرض تفاصيل مستخدم أو متجر
        Route::put('/users/{id}', [AdminUserController::class, 'update']);                        // تعديل الحساب والترقية (من عميل لتاجر والعكس)
        Route::patch('/users/{id}/toggle-status', [AdminUserController::class, 'toggleStatus']); // تعطيل / تفعيل الحساب بضغطة زر
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy']);                    // حذف الحساب
    });

    // ==========================================
    // 3. مسارات التاجر (Merchant فقط)
    // ==========================================
    Route::middleware(['role:merchant'])->prefix('merchant')->group(function () {

        Route::get('/dashboard', function () {
            return response()->json([
                'message' => 'مرحباً بك في لوحة تحكم التاجر'
            ]);
        });

        // يمكنك مستقبلاً إضافة مسارات إدارة منتجات ومتاجر التاجر هنا
    });

});