<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            
            // ربط المنتج بالقسم التابع له (مثل: أحذية، ملابس)
            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');
            
            $table->string('name');                      // اسم المنتج
            $table->text('description')->nullable();     // وصف وتفاصيل المنتج
            $table->decimal('original_price', 8, 2);    // السعر الأصلي قبل الخصم
            $table->decimal('discount_price', 8, 2);    // سعر الأوتلت بعد الخصم
            $table->string('image')->nullable();         // مسار صورة المنتج
            $table->integer('stock')->default(1);        // الكمية المتوفرة بالمخزن
            $table->boolean('is_featured')->default(0);  // هل يظهر في قسم العروض المميزة؟
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};