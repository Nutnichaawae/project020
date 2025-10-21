<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forwards', function (Blueprint $table) {
            // เพิ่มคอลัมน์วันเกิดและอายุ (ถ้ายังไม่มี)
            if (!Schema::hasColumn('forwards', 'birth_date')) {
                $table->date('birth_date')->nullable()->after('patient_name');
            }
            if (!Schema::hasColumn('forwards', 'age_years')) {
                $table->unsignedSmallInteger('age_years')->nullable()->after('birth_date');
            }

            // (เผื่อไว้) ถ้ายังไม่มีคอลัมน์พวกนี้ ให้เพิ่มด้วย
            if (!Schema::hasColumn('forwards', 'disease')) {
                $table->string('disease', 100)->nullable()->after('age_years');
            }
            if (!Schema::hasColumn('forwards', 'symptoms')) {
                $table->string('symptoms', 1000)->nullable()->after('disease');
            }
            if (!Schema::hasColumn('forwards', 'address')) {
                $table->string('address', 1000)->nullable()->after('symptoms');
            }
            if (!Schema::hasColumn('forwards', 'referral_to')) {
                $table->string('referral_to', 50)->nullable()->after('address');
            }
        });
    }

    public function down(): void
    {
        Schema::table('forwards', function (Blueprint $table) {
            $table->dropColumn(['birth_date', 'age_years', 'disease', 'symptoms', 'address', 'referral_to']);
        });
    }
};
