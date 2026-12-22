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
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('code')->nullable();                         // كود الحساب (مثل AG-1048)
        $table->string('name');                                     // الاسم أو اسم المتجر
        $table->string('owner_name')->nullable();                   // اسم المسؤول
        $table->string('email')->unique();
        $table->string('password');
        $table->string('phone')->nullable();
        $table->string('city')->default('الرياض');
        $table->string('user_type')->default('عميل');               // متجر أو عميل
        $table->string('role')->default('user');                    // user, merchant, admin
        $table->string('specialty')->nullable();                    // تخصص التصفية
        $table->string('address')->nullable();
        $table->string('status')->default('نشط');                   // نشط أو موقوف
        $table->foreignId('store_id')->nullable();
        $table->rememberToken();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};