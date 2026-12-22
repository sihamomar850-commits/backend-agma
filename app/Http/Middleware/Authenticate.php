<?php

namespace App\Http\Middleware;

use Illuminate\Auth\Middleware\Authenticate as Middleware;
use Illuminate\Http\Request;

class Authenticate extends Middleware
{
    /**
     * Get the path the user should be redirected to when they are not authenticated.
     */
    protected function redirectTo(Request $request): ?string
    {
        // إذا كان الطلب من الفرونت إند (API)، لا تقم بإعادة توجيهه بل دعه يرسل خطأ 401
        return null;
    }
}