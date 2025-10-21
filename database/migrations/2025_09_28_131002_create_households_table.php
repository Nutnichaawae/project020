<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('households', function (Blueprint $table) {
            $table->id();
            $table->foreignId('member_id')->constrained('members')->cascadeOnDelete();

            $table->string('code')->unique()->nullable();
            $table->string('head_name')->nullable();
            $table->string('address')->nullable();

            $table->string('village_no')->nullable();
            $table->string('village_name')->nullable();
            $table->unsignedInteger('household_size')->nullable();

            $table->timestamps();

            $table->index(['member_id']);
            $table->index(['village_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('households');
    }
};
