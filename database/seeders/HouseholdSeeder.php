<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Household;

class HouseholdSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            [
                'code' => 'P-001',
                'name' => 'นาย สมชาย ใจดี',
                'house_number' => '1',
                'address' => 'หมู่ 1 บ้านสวน',
                'disease' => 'ความดันโลหิตสูง',
            ],
            [
                'code' => 'P-002',
                'name' => 'นาง สมหญิง ดีมาก',
                'house_number' => '2',
                'address' => 'หมู่ 1 บ้านสวน',
                'disease' => 'เบาหวาน',
            ],
            [
                'code' => 'P-003',
                'name' => 'นาย สมปอง รักดี',
                'house_number' => '3',
                'address' => 'หมู่ 2 บ้านเหนือ',
                'disease' => 'ไม่มี',
            ],
        ];

        foreach ($data as $item) {
            Household::create($item);
        }
    }
}
