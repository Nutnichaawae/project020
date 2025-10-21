<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MembersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 🔹 ล้างข้อมูลเก่ากันซ้ำก่อน
        DB::table('members')->truncate();

        // 🔹 เพิ่มข้อมูลสมาชิก อสม. ตัวอย่าง 5 คน
        DB::table('members')->insert([
            [
                'name' => 'นางสาวสายฝน ใจดี',
                'village' => 'หมู่ที่ 1 บ้านดอน',
                'address' => 'บ้านเลขที่ 12 หมู่ 1 ต.ท่าศาลา',
                'phone' => '0812345678',
                'has_training' => true,  // ผ่านการอบรมแล้ว
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'นายประยุทธ ขยันดี',
                'village' => 'หมู่ที่ 2 บ้านทุ่ง',
                'address' => 'บ้านเลขที่ 45 หมู่ 2 ต.ท่าศาลา',
                'phone' => '0897654321',
                'has_training' => false, // ยังไม่ได้อบรม
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'นางสาวอารี ศรีสมบูรณ์',
                'village' => 'หมู่ที่ 3 บ้านคลอง',
                'address' => 'บ้านเลขที่ 8 หมู่ 3 ต.ท่าศาลา',
                'phone' => '0861234567',
                'has_training' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'นายสุชาติ สุขใจ',
                'village' => 'หมู่ที่ 4 บ้านเหนือ',
                'address' => 'บ้านเลขที่ 22 หมู่ 4 ต.ท่าศาลา',
                'phone' => '0849876543',
                'has_training' => false,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'นางสมศรี ดีมาก',
                'village' => 'หมู่ที่ 5 บ้านใต้',
                'address' => 'บ้านเลขที่ 50 หมู่ 5 ต.ท่าศาลา',
                'phone' => '0882233445',
                'has_training' => true,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
