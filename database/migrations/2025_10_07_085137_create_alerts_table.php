<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('alerts', function (Blueprint $table) {
            $table->id();
            $table->string('title'); // หัวข้อการแจ้งเตือน
            $table->text('detail')->nullable(); // รายละเอียดการแจ้งเตือน
            $table->dateTime('meeting_datetime')->nullable(); // วัน-เวลานัดประชุม
            $table->string('target_role')->default('vhv'); // กลุ่มเป้าหมาย (เช่น vhv, hp)
            $table->timestamps(); // created_at / updated_at
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('alerts');
    }
};
