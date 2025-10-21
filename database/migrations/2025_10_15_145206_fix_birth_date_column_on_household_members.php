<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('household_members', function (Blueprint $table) {
            // birth_date
            if (Schema::hasColumn('household_members', 'bbirth_date')) {
                $table->dropColumn('bbirth_date');
            }
            if (!Schema::hasColumn('household_members', 'birth_date')) {
                $table->date('birth_date')->nullable()->after('gender');
            }

            // phone (แก้จาก phonne)
            if (Schema::hasColumn('household_members', 'phonne')) {
                $table->dropColumn('phonne');
            }
            if (!Schema::hasColumn('household_members', 'phone')) {
                $table->string('phone', 30)->nullable()->after('age');
            }
        });
    }

    public function down(): void
    {
        Schema::table('household_members', function (Blueprint $table) {
            if (Schema::hasColumn('household_members', 'phone')) {
                $table->dropColumn('phone');
            }
            if (!Schema::hasColumn('household_members', 'phonne')) {
                $table->string('phonne', 30)->nullable()->after('age');
            }

            if (Schema::hasColumn('household_members', 'birth_date')) {
                $table->dropColumn('birth_date');
            }
            if (!Schema::hasColumn('household_members', 'bbirth_date')) {
                $table->date('bbirth_date')->nullable()->after('gender');
            }
        });
    }
};
