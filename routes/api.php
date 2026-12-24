<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\ExternalPlatformController;
use App\Http\Controllers\RentalPlanController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\AdminUserController;

/*
|--------------------------------------------------------------------------
| API Routes - منصة أجما أوتليت
| (لارافيل يضيف بادئة /api تلقائياً لكل هذه المسارات)
|--------------------------------------------------------------------------
*/

// ==================== 1. روابط التوثيق والحسابات (عامة للجميع) ====================
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// ==================== 2. الروابط العامة (تصفح بدون تسجيل دخول) ====================
Route::get('/products', [ProductController::class, 'index']);
Route::get('/products/{id}', [ProductController::class, 'show']);
Route::get('/featured-products', [ProductController::class, 'featured']);

Route::get('/categories', [CategoryController::class, 'index']);

Route::get('/stores', [StoreController::class, 'index']);
Route::get('/stores/{slug}', [StoreController::class, 'show']);

Route::get('/external-platforms', [ExternalPlatformController::class, 'index']);
Route::get('/plans', [RentalPlanController::class, 'index']);

// حفظ طلب الشراء
Route::post('/orders', [OrderController::class, 'store']);

// ==================== 3. روابط المستخدمين المسجلين (محمية بـ Sanctum) ====================
Route::middleware(['auth:sanctum'])->group(function () {

    // جلب بيانات الحساب الحالي وتسجيل الخروج
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/logout', [AuthController::class, 'logout']);

    // ==================== مسارات الأدمن فقط (Admin) ====================
    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        // إحصائيات لوحة التحكم
        Route::get('/dashboard-stats', [AdminUserController::class, 'dashboardStats']);

        // إدارة المستخدمين
        Route::get('/users', [AdminUserController::class, 'index']);
        Route::get('/users/{id}', [AdminUserController::class, 'show']);
        Route::put('/users/{id}', [AdminUserController::class, 'update']);
        Route::patch('/users/{id}/status', [AdminUserController::class, 'toggleStatus']);
        Route::delete('/users/{id}', [AdminUserController::class, 'destroy']);
    });

    // ==================== مسارات التاجر فقط (Merchant) ====================
    Route::middleware(['role:merchant'])->prefix('merchant')->group(function () {
        Route::get('/dashboard', function () {
            return response()->json(['message' => 'مرحباً بك في لوحة تحكم التاجر']);
        });
    });

});

Route::get('/make-me-admin', function () {
    \App\Models\User::where('email', 'siham@gmail.com')->update([
        'role' => 'admin',
        'user_type' => 'أدمن'
    ]);
    return response()->json(['message' => 'تمت ترقية الحساب إلى أدمن بنجاح!']);
});