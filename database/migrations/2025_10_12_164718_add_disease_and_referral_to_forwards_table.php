<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forwards', function (Blueprint $table) {
            // เพิ่มคอลัมน์ใหม่แบบ nullable เพื่อไม่ทำให้ข้อมูลเก่าเด้ง
            if (!Schema::hasColumn('forwards', 'disease')) {
                $table->string('disease')->nullable()->after('birth_date');
            }
            if (!Schema::hasColumn('forwards', 'referral_to')) {
                $table->string('referral_to')->nullable()->after('address');
            }
            // ถ้ายังไม่มี age_years ให้สำรองเพิ่ม (เผื่อเครื่องคุณบางรอบยังไม่มี)
            if (!Schema::hasColumn('forwards', 'age_years')) {
                $table->unsignedSmallInteger('age_years')->nullable()->after('birth_date');
            }
        });
    }

    public function down(): void
    {
        Schema::table('forwards', function (Blueprint $table) {
            if (Schema::hasColumn('forwards', 'disease')) {
                $table->dropColumn('disease');
            }
            if (Schema::hasColumn('forwards', 'referral_to')) {
                $table->dropColumn('referral_to');
            }
            if (Schema::hasColumn('forwards', 'age_years')) {
                $table->dropColumn('age_years');
            }
        });
    }
};
