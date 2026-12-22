<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rental_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name');                       // اسم الباقة (الانطلاق، التميز...)
            $table->decimal('price', 8, 2);               // سعر الباقة (299، 699...)
            $table->integer('duration_days')->default(30);// مدة الباقة بالأيام
            $table->integer('max_products')->default(20); // حد المنتجات المسموح به
            $table->text('features')->nullable();         // الميزات
            $table->boolean('is_active')->default(true);  // نشطة
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rental_plans');
    }
};