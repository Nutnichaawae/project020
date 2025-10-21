<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Forward extends Model
{
    use HasFactory;

    // เลือกใช้ fillable หรือ guarded ตามสบาย
    protected $guarded = []; // หรือใส่เฉพาะคอลัมน์ที่อนุญาตก็ได้

    protected $casts = [
        'birth_date' => 'date',
        'start_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * ผู้รายงาน (อสม.) อ้างอิง users.id
     */
    public function reporter()
    {
        return $this->belongsTo(\App\Models\User::class, 'reporter_vhv_id');
    }
}
