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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('customer_name');                         // اسم الزبون
            $table->string('customer_phone');                        // رقم الهاتف
            $table->text('customer_address');                        // عنوان التوصيل
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade'); // المنتج المطلوب
            $table->integer('quantity')->default(1);                 // الكمية
            $table->decimal('total_price', 8, 2);                    // إجمالي المبلغ المطلوب
            $table->string('status')->default('جديد');               // حالة الطلب (جديد / تم الشحن / مكتمل)
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};