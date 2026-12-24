<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * زرع بيانات الأدمن الرسمي في قاعدة البيانات
     */
    public function run(): void
    {
        // 1. إنشاء حساب أدمن رسمي دائم
        User::updateOrCreate(
            ['email' => 'admin@agma.com'],
            [
                'name'      => 'مدير النظام (Admin)',
                'password'  => Hash::make('admin123456'),
                'role'      => 'admin',
                'user_type' => 'أدمن',
                'status'    => 'نشط',
                'phone'     => '0500000000',
                'city'      => 'الرياض'
            ]
        );

        // 2. ترقية حسابكِ الشخصي أيضاً لأدمن رسمي
        User::where('email', 'siham@gmail.com')->update([
            'role'      => 'admin',
            'user_type' => 'أدمن'
        ]);
    }
}