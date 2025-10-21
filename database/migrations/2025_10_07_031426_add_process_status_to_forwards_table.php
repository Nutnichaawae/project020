<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('forwards', function (Blueprint $table) {
            if (!Schema::hasColumn('forwards', 'process_status')) {
                $table->string('process_status')->default('รอดำเนินการ')->after('family_symptoms');
            }
        });
    }

    public function down(): void
    {
        Schema::table('forwards', function (Blueprint $table) {
            $table->dropColumn('process_status');
        });
    }
};
