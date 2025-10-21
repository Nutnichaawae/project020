<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // ===== Guard: ถ้าเป็น SQLite ให้ทำเฉพาะเพิ่มคอลัมน์ แล้วจบ =====
        if (DB::getDriverName() === 'sqlite') {
            if (!Schema::hasColumn('households', 'member_id')) {
                Schema::table('households', function (Blueprint $table) {
                    $table->unsignedBigInteger('member_id')->nullable()->after('id');
                });
            }
            return; // ตัดตอน ไม่ให้โค้ด MySQL ด้านล่างรัน
        }

        // ===== MySQL / อื่น ๆ =====
        if (!Schema::hasColumn('households', 'member_id')) {
            Schema::table('households', function (Blueprint $table) {
                $table->unsignedBigInteger('member_id')->nullable()->after('id');
            });
        }

        Schema::table('households', function (Blueprint $table) {
            // ตั้งชื่อ constraint ชัดเจน เผื่อ drop ตอน down()
            $table->foreign('member_id', 'households_member_id_foreign')
                  ->references('id')->on('members')
                  ->nullOnDelete();
        });
    }

    public function down(): void
    {
        if (DB::getDriverName() !== 'sqlite') {
            try {
                Schema::table('households', function (Blueprint $table) {
                    $table->dropForeign('households_member_id_foreign');
                });
            } catch (\Throwable $e) {
                // ถ้าไม่มี FK ก็ข้าม
            }
        }

        if (Schema::hasColumn('households', 'member_id')) {
            Schema::table('households', function (Blueprint $table) {
                $table->dropColumn('member_id');
            });
        }
    }
};
