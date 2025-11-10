<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin123@gmail.com'], // email cố định
            [
                'name' => 'Super Admin',
                'password' => Hash::make('123456'), // mật khẩu
                'role' => 'admin', // giả sử bảng users có cột role
                'email_verified_at' => now(), // bỏ qua verify
            ]
        );
    }
}
