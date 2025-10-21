<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (! Schema::hasTable('members')) {
            return; // กันเคสตารางยังไม่ถูกสร้าง
        }

        Schema::table('members', function (Blueprint $table) {
            // รหัสสมาชิกภายใน (เช่น C-250001)
            if (! Schema::hasColumn('members', 'code')) {
                $table->string('code', 32)->nullable()->unique()->after('id');
            }

            // ชื่อ อสม. ผู้รับผิดชอบ
            if (! Schema::hasColumn('members', 'vhv_name')) {
                $table->string('vhv_name', 100)->nullable()->after('phone');
            }

            // ช่วงครัวเรือนที่ดูแล (เช่น บ้านเลขที่ 1-10)
            if (! Schema::hasColumn('members', 'household_range')) {
                $table->string('household_range', 100)->nullable()->after('vhv_name');
            }
        });
    }

    public function down(): void
    {
        if (! Schema::hasTable('members')) {
            return;
        }

        Schema::table('members', function (Blueprint $table) {
            if (Schema::hasColumn('members', 'code')) {
                $table->dropUnique('members_code_unique'); // ดรอป unique index ก่อน
                $table->dropColumn('code');
            }
            if (Schema::hasColumn('members', 'vhv_name')) {
                $table->dropColumn('vhv_name');
            }
            if (Schema::hasColumn('members', 'household_range')) {
                $table->dropColumn('household_range');
            }
        });
    }
};
