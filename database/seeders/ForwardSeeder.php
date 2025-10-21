<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Forward;

class ForwardSeeder extends Seeder
{
    public function run(): void
    {
        // ล้างข้อมูลเก่าก่อน
        Forward::truncate();

        // เพิ่มข้อมูลตัวอย่าง 5 รายการ
        Forward::insert([
            [
                'patient_name' => 'นายประเสริฐ แก้วดี',
                'age' => 45,
                'gender' => 'ชาย',
                'birth_date' => '1980-06-10',
                'address' => 'บ้านเลขที่ 12 หมู่ 1 ต.ท่าศาลา',
                'phone' => '0812345678',
                'start_date' => '2025-09-30',
                'symptoms' => 'มีไข้ เจ็บคอ อ่อนเพลีย',
                'status' => 'กักตัว',
                'contact_history' => 'ใกล้ชิดผู้ป่วยยืนยัน',
                'travel_history' => 'เดินทางจากพื้นที่เสี่ยง',
                'family_symptoms' => 'ภรรยามีไข้ต่ำ',
                'report_status' => 'sent',
                'process_status' => 'รอดำเนินการ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_name' => 'นางสมจิตร ศรีสุข',
                'age' => 38,
                'gender' => 'หญิง',
                'birth_date' => '1987-02-14',
                'address' => 'บ้านเลขที่ 20 หมู่ 2 ต.ท่าศาลา',
                'phone' => '0897654321',
                'start_date' => '2025-10-02',
                'symptoms' => 'ไอ เจ็บคอ เสียงแหบ',
                'status' => 'กักตัว',
                'contact_history' => 'ไม่มี',
                'travel_history' => 'ไม่มี',
                'family_symptoms' => 'ไม่มี',
                'report_status' => 'pending',
                'process_status' => 'รอดำเนินการ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_name' => 'นายสมชาย ยิ้มแย้ม',
                'age' => 60,
                'gender' => 'ชาย',
                'birth_date' => '1965-03-20',
                'address' => 'บ้านเลขที่ 8 หมู่ 3 ต.ท่าศาลา',
                'phone' => '0861112233',
                'start_date' => '2025-09-28',
                'symptoms' => 'มีไข้สูง ไอหนัก หายใจติดขัด',
                'status' => 'รักษาแล้ว',
                'contact_history' => 'ใกล้ชิดผู้ป่วยในชุมชน',
                'travel_history' => 'ไม่มี',
                'family_symptoms' => 'ไม่มี',
                'report_status' => 'sent',
                'process_status' => 'รับเรื่องแล้ว',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_name' => 'นางพิมพ์ใจ ดวงดี',
                'age' => 50,
                'gender' => 'หญิง',
                'birth_date' => '1975-09-05',
                'address' => 'บ้านเลขที่ 5 หมู่ 4 ต.ท่าศาลา',
                'phone' => '0849988776',
                'start_date' => '2025-10-01',
                'symptoms' => 'มีไข้ต่ำ ปวดหัว',
                'status' => 'หายแล้ว',
                'contact_history' => 'ไม่มี',
                'travel_history' => 'ไม่มี',
                'family_symptoms' => 'ไม่มี',
                'report_status' => 'sent',
                'process_status' => 'ติดตาม',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'patient_name' => 'นายมานพ บุญมี',
                'age' => 29,
                'gender' => 'ชาย',
                'birth_date' => '1996-08-11',
                'address' => 'บ้านเลขที่ 15 หมู่ 5 ต.ท่าศาลา',
                'phone' => '0882233445',
                'start_date' => '2025-10-03',
                'symptoms' => 'มีไข้สูง ไอหนัก เหนื่อยง่าย',
                'status' => 'กักตัว',
                'contact_history' => 'ใกล้ชิดเพื่อนร่วมงานติดเชื้อ',
                'travel_history' => 'ไม่มี',
                'family_symptoms' => 'ไม่มี',
                'report_status' => 'pending',
                'process_status' => 'รอดำเนินการ',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
