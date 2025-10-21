<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 🔹 ผู้ใช้งานระบบทั้งหมด (User ตัวอย่าง)
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'เจ้าหน้าที่ รพ.สต.',
            'email' => 'hp@example.com',
            'password' => Hash::make('123456'),
            'role' => 'hp',
        ]);

        User::create([
            'name' => 'อสม. ตัวอย่าง',
            'email' => 'vhv@example.com',
            'password' => Hash::make('123456'),
            'role' => 'vhv',
        ]);

        User::create([
            'name' => 'เจ้าหน้าที่ สสอ.',
            'email' => 'dho@example.com',
            'password' => Hash::make('123456'),
            'role' => 'dho',
        ]);

        User::create([
            'name' => 'เจ้าหน้าที่ สสจ.',
            'email' => 'pho@example.com',
            'password' => Hash::make('123456'),
            'role' => 'pho',
        ]);

        // 🔹 เรียก Seeder อื่น ๆ (ถ้ามี)
        $this->call([
            MembersTableSeeder::class,
            HouseholdSeeder::class,
            ForwardSeeder::class,
        ]);
    }
}
