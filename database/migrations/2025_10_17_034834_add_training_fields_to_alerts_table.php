<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('alerts', function (Blueprint $table) {
            // ประเภทการแจ้งเตือน: general | training
            if (!Schema::hasColumn('alerts', 'type')) {
                $table->enum('type', ['general','training'])->default('general');
            }

            // ฟิลด์สำหรับแจ้งเตือน "อบรม"
            if (!Schema::hasColumn('alerts', 'trainee_name')) {
                $table->string('trainee_name')->nullable();
            }
            if (!Schema::hasColumn('alerts', 'location')) {
                $table->string('location')->nullable();
            }
            if (!Schema::hasColumn('alerts', 'scheduled_at')) {
                $table->dateTime('scheduled_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('alerts', function (Blueprint $table) {
            if (Schema::hasColumn('alerts', 'scheduled_at')) $table->dropColumn('scheduled_at');
            if (Schema::hasColumn('alerts', 'location'))     $table->dropColumn('location');
            if (Schema::hasColumn('alerts', 'trainee_name')) $table->dropColumn('trainee_name');
            if (Schema::hasColumn('alerts', 'type'))         $table->dropColumn('type');
        });
    }
};
