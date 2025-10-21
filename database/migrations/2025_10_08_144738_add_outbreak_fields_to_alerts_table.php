<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // เพิ่มแบบเช็คก่อนค่อยเพิ่ม ป้องกันชนกับของเดิม
        if (!Schema::hasColumn('alerts', 'type')) {
            Schema::table('alerts', function (Blueprint $table) {
                $table->string('type')->default('general')->after('id');
            });
        }
        if (!Schema::hasColumn('alerts', 'meeting_datetime')) {
            Schema::table('alerts', function (Blueprint $table) {
                $table->dateTime('meeting_datetime')->nullable()->after('detail');
            });
        }
        if (!Schema::hasColumn('alerts', 'target_role')) {
            Schema::table('alerts', function (Blueprint $table) {
                $table->string('target_role', 50)->nullable()->after('meeting_datetime');
            });
        }

        // ฟิลด์เกี่ยวกับการอบรม
        if (!Schema::hasColumn('alerts', 'trainee_name')) {
            Schema::table('alerts', function (Blueprint $table) {
                $table->string('trainee_name')->nullable()->after('target_role');
            });
        }
        if (!Schema::hasColumn('alerts', 'location')) {
            Schema::table('alerts', function (Blueprint $table) {
                $table->string('location')->nullable()->after('trainee_name');
            });
        }
        if (!Schema::hasColumn('alerts', 'scheduled_at')) {
            Schema::table('alerts', function (Blueprint $table) {
                $table->dateTime('scheduled_at')->nullable()->after('location');
            });
        }

        // ฟิลด์โรคระบาด
        if (!Schema::hasColumn('alerts', 'is_outbreak')) {
            Schema::table('alerts', function (Blueprint $table) {
                $table->boolean('is_outbreak')->default(false)->after('scheduled_at');
            });
        }
        if (!Schema::hasColumn('alerts', 'disease_name')) {
            Schema::table('alerts', function (Blueprint $table) {
                $table->string('disease_name')->nullable()->after('is_outbreak');
            });
        }
        if (!Schema::hasColumn('alerts', 'affected_area')) {
            Schema::table('alerts', function (Blueprint $table) {
                $table->string('affected_area')->nullable()->after('disease_name');
            });
        }
        if (!Schema::hasColumn('alerts', 'approx_cases')) {
            Schema::table('alerts', function (Blueprint $table) {
                $table->unsignedInteger('approx_cases')->nullable()->after('affected_area');
            });
        }
        if (!Schema::hasColumn('alerts', 'patient_names')) {
            Schema::table('alerts', function (Blueprint $table) {
                $table->text('patient_names')->nullable()->after('approx_cases'); // TEXT = ชัวร์
            });
        }
    }

    public function down(): void
    {
        Schema::table('alerts', function (Blueprint $table) {
            foreach ([
                'patient_names','approx_cases','affected_area','disease_name','is_outbreak',
                'scheduled_at','location','trainee_name','target_role','meeting_datetime','type'
            ] as $col) {
                if (Schema::hasColumn('alerts', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
