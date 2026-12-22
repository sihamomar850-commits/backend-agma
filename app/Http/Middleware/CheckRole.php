<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * التحقق من رتبة وصلاحية المستخدم
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // 1. التأكد أن المستخدم مسجل دخوله
        if (!$request->user()) {
            return response()->json([
                'message' => 'غير مصرح لك، يرجى تسجيل الدخول أولاً'
            ], 401);
        }

        // 2. فحص هل رتبة المستخدم مطابقة للصلاحية المطلوبة (admin أو merchant)
        if (!in_array($request->user()->role, $roles)) {
            return response()->json([
                'message' => 'عذراً، ليس لديك الصلاحية للوصول إلى هذه الصفحة أو البيانات'
            ], 403);
        }

        return $next($request);
    }
}