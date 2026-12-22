<?php

namespace App\Http\Controllers;

use App\Models\ExternalPlatform;
use Illuminate\Http\Request;

class ExternalPlatformController extends Controller
{
    // جلب المنصات الخارجية (أمازون، نون، جرير...) المعروضة في الصفحة الرئيسية
    public function index()
    {
        return response()->json(ExternalPlatform::all());
    }
}