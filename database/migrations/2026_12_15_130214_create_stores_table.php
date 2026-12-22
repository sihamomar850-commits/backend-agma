<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stores', function (Blueprint $table) {
            $table->id();
            $table->string('name');                     // اسم المتجر (مثل: أوتليت النخبة)
            $table->string('slug')->unique();           // الرابط التعريفي للمتجر
            $table->string('logo')->nullable();         // شعار المتجر
            $table->string('cover')->nullable();        // غلاف المتجر
            $table->text('description')->nullable();    // نبذة عن المتجر
            $table->string('city')->default('الرياض');  // المدينة
            $table->string('specialty')->nullable();    // التخصص (ملابس، إلكترونيات...)
            $table->decimal('rating', 3, 2)->default(5.0); // التقييم
            $table->integer('reviews_count')->default(0);  // عدد المراجعات
            $table->integer('offers_count')->default(0);   // عدد عروض التصفية
            $table->boolean('is_verified')->default(true); // متجر موثق
            $table->boolean('is_featured')->default(false);// هل يظهر في الصفحة الرئيسية
            $table->string('status')->default('active');   // حالة المتجر (نشط / موقوف)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};