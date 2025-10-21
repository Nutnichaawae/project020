<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class HouseholdVisit extends Model
{
    // ถ้ามีตารางชื่อไม่ตรง pluralization ให้ระบุ
    // protected $table = 'household_visits';

    protected $fillable = [
        // ใส่คอลัมน์ที่อนุญาตให้กรอก เช่น:
        // 'household_id','visit_date','notes','status','created_by'
    ];

    // ความสัมพันธ์ตัวอย่าง:
    // public function household() { return $this->belongsTo(Household::class); }
}
