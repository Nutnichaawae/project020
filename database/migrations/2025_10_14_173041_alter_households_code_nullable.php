<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // บน SQLite ไม่รองรับ MODIFY/CHANGE → ข้ามไป
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        // บน MySQL ใช้ MODIFY ให้เป็น NULL ได้
        DB::statement('ALTER TABLE households MODIFY code VARCHAR(50) NULL');
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'sqlite') {
            return;
        }

        // กลับเป็น NOT NULL (ใส่ DEFAULT กัน rollback fail ถ้ามีข้อมูลว่าง)
        DB::statement("UPDATE households SET code = '' WHERE code IS NULL");
        DB::statement('ALTER TABLE households MODIFY code VARCHAR(50) NOT NULL');
    }
};
