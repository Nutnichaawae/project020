<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('forwards', function (Blueprint $table) {
            $table->id();
            $table->string('patient_name'); // ชื่อ–นามสกุลผู้ป่วย
            $table->integer('age')->nullable(); // อายุ
            $table->enum('gender', ['ชาย', 'หญิง'])->nullable(); // เพศ
            $table->date('birth_date')->nullable(); // วันเดือนปีเกิด
            $table->string('address'); // ที่อยู่
            $table->string('phone')->nullable(); // เบอร์โทรศัพท์
            $table->date('start_date')->nullable(); // วันที่เริ่มป่วย
            $table->text('symptoms')->nullable(); // อาการที่พบ
            $table->enum('status', ['กักตัว', 'รักษาแล้ว', 'หายแล้ว'])->default('กักตัว'); // สถานะป่วย
            $table->string('contact_history')->nullable(); // ประวัติการสัมผัส
            $table->string('travel_history')->nullable(); // การเดินทางไปพื้นที่เสี่ยง
            $table->string('family_symptoms')->nullable(); // คนในครอบครัวที่มีอาการคล้ายกัน

            // ✅ เพิ่ม 2 คอลัมน์สำคัญ
            $table->string('report_status')->default('pending'); // สถานะการรายงานจาก อสม.
            $table->string('process_status')->default('รอดำเนินการ'); // สถานะการดำเนินการของ รพ.สต.

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forwards');
    }
};
