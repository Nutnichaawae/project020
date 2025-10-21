<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ⚠️ วิธีแก้ด่วน: ลบทิ้งถ้ามีอยู่ (จะทำให้ข้อมูลเดิมใน training_vhv หาย)
        Schema::dropIfExists('training_vhv');

        Schema::create('training_vhv', function (Blueprint $table) {
            $table->engine = 'InnoDB';

            $table->id();

            // FK ไป trainings.id (ต้องเป็น unsignedBigInteger/foreignId)
            $table->foreignId('training_id')
                  ->constrained('trainings')
                  ->cascadeOnDelete();

            // FK ไป users.id (สมมติใช้ตาราง users แทน “อสม.”)
            // ถ้าคุณมีตาราง vhv แยกเอง เปลี่ยนเป็น ->constrained('vhv')
            $table->foreignId('vhv_id')
                  ->constrained('users')
                  ->cascadeOnDelete();

            $table->enum('status', ['invited','accepted','declined'])
                  ->default('invited');

            $table->timestamp('responded_at')->nullable();
            $table->timestamps();

            // กันซ้ำเชิญซ้ำคนเดิมในงานเดียวกัน
            $table->unique(['training_id', 'vhv_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('training_vhv');
    }
};
