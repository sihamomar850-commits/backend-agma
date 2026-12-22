<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('external_platforms', function (Blueprint $table) {
            $table->id();
            $table->string('name');                      // اسم المنصة (أمازون، نون، جرير...)
            $table->string('logo')->nullable();          // الشعار
            $table->string('url');                       // رابط التصفية
            $table->string('discount_tag')->nullable();  // وسم الخصم (مثل: حتى 70%)
            $table->text('description')->nullable();     // وصف العرض
            $table->boolean('is_featured')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('external_platforms');
    }
};