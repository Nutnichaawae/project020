<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('forwards', function (Blueprint $table) {
            // สถานที่กักตัว
            if (!Schema::hasColumn('forwards','quarantine_place')) {
                $table->string('quarantine_place')->nullable()->after('status');
            }

            // วันที่เริ่มป่วย (ค.ศ.)
            if (!Schema::hasColumn('forwards','start_date')) {
                $table->date('start_date')->nullable()->after('birth_date');
            }

            // สถานะรายงาน (VHV ส่ง/ยกเลิก)
            if (!Schema::hasColumn('forwards','report_status')) {
                $table->string('report_status', 20)->nullable()->default('pending')->after('referral_to');
                $table->index('report_status');
            }

            // สถานะผู้ป่วย (ถ้ายังไม่มี)
            if (!Schema::hasColumn('forwards','status')) {
                $table->string('status', 50)->nullable()->default('กักตัว')->after('start_date');
            }

            // ผู้รายงาน (อสม.)
            if (!Schema::hasColumn('forwards','reporter_vhv_id')) {
                $table->foreignId('reporter_vhv_id')->nullable()
                      ->constrained('users')->nullOnDelete()->after('quarantine_place');
            }
            if (!Schema::hasColumn('forwards','reporter_vhv_name')) {
                $table->string('reporter_vhv_name',150)->nullable()->after('reporter_vhv_id');
            }
        });
    }

    public function down(): void
    {
        Schema::table('forwards', function (Blueprint $table) {
            // ต้องลบ FK ก่อน
            if (Schema::hasColumn('forwards','reporter_vhv_id')) {
                $table->dropForeign(['reporter_vhv_id']);
                $table->dropColumn('reporter_vhv_id');
            }

            if (Schema::hasColumn('forwards','reporter_vhv_name')) {
                $table->dropColumn('reporter_vhv_name');
            }
            if (Schema::hasColumn('forwards','quarantine_place')) {
                $table->dropColumn('quarantine_place');
            }
            if (Schema::hasColumn('forwards','start_date')) {
                $table->dropColumn('start_date');
            }
            if (Schema::hasColumn('forwards','report_status')) {
                $table->dropIndex(['report_status']);
                $table->dropColumn('report_status');
            }
            // ถ้าคุณมีคอลัมน์ status มาจากไฟล์อื่นแล้ว ไม่ต้องลบ
            // แต่ถ้าไฟล์นี้เป็นคนเพิ่ม ก็ลบออกด้วย
            if (Schema::hasColumn('forwards','status')) {
                $table->dropColumn('status');
            }
        });
    }
};
