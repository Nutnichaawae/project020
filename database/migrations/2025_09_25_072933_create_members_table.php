<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('members', function (Blueprint $table) {
            $table->id();
            $table->string('name');               // ชื่อ-นามสกุล
            $table->string('village')->nullable(); // หมู่บ้านที่รับผิดชอบ
            $table->string('address')->nullable(); // 🏠 ที่อยู่
            $table->string('phone')->nullable();   // เบอร์โทรศัพท์
            $table->boolean('has_training')->default(false); // ผ่านอบรมหรือไม่
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('members');
    }
};
