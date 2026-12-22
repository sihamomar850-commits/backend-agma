<?php

namespace App\Http\Controllers;

use App\Models\RentalPlan;
use Illuminate\Http\Request;

class RentalPlanController extends Controller
{
    // جلب باقات إيجار المتاجر للتاجر والأدمن
    public function index()
    {
        return response()->json(RentalPlan::where('is_active', true)->get());
    }
}