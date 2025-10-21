<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        // ผู้ใช้ระบบ
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('123456'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Village Health Volunteer',
            'email' => 'vhv@example.com',
            'password' => Hash::make('123456'),
            'role' => 'vhv',
        ]);

        // ข้อมูลสมาชิก (members)
        DB::table('members')->insert([
            ['name' => 'สมชาย ใจดี', 'phone' => '0812345678', 'village' => 'หมู่ 4', 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'สมศรี ใจงาม', 'phone' => '0897654321', 'village' => 'หมู่ 2', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
