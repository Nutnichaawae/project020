<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ ลบข้อมูลเก่าออกก่อน (กันซ้ำ)
        User::truncate();

        // ✅ ผู้ใช้ตัวอย่าง 5 Role
        $users = [
            [
                'name' => 'อสม. ทดสอบ',
                'email' => 'vhv@example.com',
                'password' => Hash::make('password'),
                'role' => 'vhv',
            ],
            [
                'name' => 'เจ้าหน้าที่ รพ.สต.',
                'email' => 'hp@example.com',
                'password' => Hash::make('password'),
                'role' => 'hp',
            ],
            [
                'name' => 'เจ้าหน้าที่ สสอ.',
                'email' => 'dho@example.com',
                'password' => Hash::make('password'),
                'role' => 'dho',
            ],
            [
                'name' => 'เจ้าหน้าที่ สสจ.',
                'email' => 'pho@example.com',
                'password' => Hash::make('password'),
                'role' => 'pho',
            ],
            [
                'name' => 'แอดมิน',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ],
        ];

        foreach ($users as $user) {
            User::create($user);
        }
    }
}
