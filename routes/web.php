<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\StoreController;
use App\Http\Controllers\ExternalPlatformController;
use App\Http\Controllers\RentalPlanController;
use App\Http\Controllers\UserController;


/*
|--------------------------------------------------------------------------
| Web Routes - منصة أجما أوتليت الشاملة
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome');
});

// 1. روابط المنتجات والتصفيات
Route::get('/api/products', [ProductController::class, 'index']);
Route::get('/api/products/{id}', [ProductController::class, 'show']);
Route::get('/api/featured-products', [ProductController::class, 'featured']);

// 2. روابط الأقسام
Route::get('/api/categories', [CategoryController::class, 'index']);

// 3. روابط المتاجر المستقلة
Route::get('/api/stores', [StoreController::class, 'index']);
Route::get('/api/stores/{slug}', [StoreController::class, 'show']);

// 4. روابط المنصات العالمية (أمازون، نون، إلخ)
Route::get('/api/external-platforms', [ExternalPlatformController::class, 'index']);

// 5. روابط باقات اشتراك المتاجر
Route::get('/api/plans', [RentalPlanController::class, 'index']);

// 6. روابط حفظ طلبات الشراء والضمان المالي
Route::post('/api/orders', [OrderController::class, 'store']);

// ==================== 7. روابط تسجيل الدخول والتوثيق ====================
Route::post('/api/register', [AuthController::class, 'register']);
Route::post('/api/login', [AuthController::class, 'login']);
Route::post('/api/logout', [AuthController::class, 'logout']);
// ==================== حماية مسارات الأدمن فقط ====================
Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    // أي رابط هنا لن يدخله إلا الأدمن الأساسي للمنصة
});

// ==================== حماية مسارات التاجر فقط ====================
Route::middleware(['auth:sanctum', 'role:merchant'])->group(function () {
    // أي رابط هنا خاص بالتاجر فقط (مثل متابعة أرباحه، تأكيد كود الاستلام، إلخ)
});

// ==================== مسارات إدارة المستخدمين (Admin Users API) ====================
Route::prefix('api/admin')->group(function () {
    Route::get('/users', [UserController::class, 'index']);           // جلب القائمة
    Route::get('/users/{id}', [UserController::class, 'show']);       // عرض تفاصيل
    Route::put('/users/{id}', [UserController::class, 'update']);      // تعديل وتغيير الرتبة
    Route::patch('/users/{id}/status', [UserController::class, 'toggleStatus']); // تعطيل / تنشيط
    Route::delete('/users/{id}', [UserController::class, 'destroy']); // حذف الحساب
});

use App\Http\Controllers\AdminUserController;

// ==================== مسارات لوحة تحكم الأدمن المركزية ====================
Route::prefix('api/admin')->group(function () {
    Route::get('/users', [AdminUserController::class, 'index']);           // عرض الحسابات
    Route::get('/users/{id}', [AdminUserController::class, 'show']);       // تفاصيل حساب
    Route::put('/users/{id}', [AdminUserController::class, 'update']);      // تعديل وترقية لأدمن
    Route::patch('/users/{id}/status', [AdminUserController::class, 'toggleStatus']); // تعطيل / تنشيط
    Route::delete('/users/{id}', [AdminUserController::class, 'destroy']); // حذف الحساب
});
