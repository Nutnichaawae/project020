<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // สร้างตาราง trainings (ต้องมาก่อน training_vhv เสมอ)
        Schema::create('trainings', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();                             // BIGINT UNSIGNED PK
            $table->string('title', 200);             // ชื่อหัวข้อการอบรม
            $table->text('description')->nullable();  // รายละเอียด
            $table->dateTime('scheduled_at')->nullable(); // วัน/เวลาอบรม
            $table->string('location', 200)->nullable();  // สถานที่

            // ถ้าต้องการรู้ว่าใครสร้าง อาจเพิ่มคอลัมน์นี้ได้ (ไม่บังคับ)
            // $table->foreignId('created_by')->nullable()
            //       ->constrained('users')->nullOnDelete();

            $table->timestamps();                     // created_at, updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('trainings');
    }
};
