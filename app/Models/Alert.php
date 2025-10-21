<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alert extends Model
{
    use HasFactory;

    /** ชนิดการแจ้งเตือน */
    public const TYPE_GENERAL  = 'general';
    public const TYPE_TRAINING = 'training';

    /** สถานะ (ถ้าใช้) */
    public const STATUS_DRAFT     = 'draft';
    public const STATUS_PUBLISHED = 'published';
    public const STATUS_ARCHIVED  = 'archived';

    protected $table = 'alerts';

    protected $fillable = [
        // หลัก ๆ เดิม
        'title',
        'detail',
        'meeting_datetime',
        'target_role',

        // ฟิลด์โรคระบาด
        'is_outbreak',
        'disease_name',
        'affected_area',
        'approx_cases',
        'patient_names',

        // ฟิลด์สำหรับ "แจ้งเตือนอบรม"
        'type',           // general | training
        'trainee_name',   // ชื่อคนอบรม
        'location',       // สถานที่อบรม
        'scheduled_at',   // วัน-เวลาอบรม

        // ถ้ามีคอลัมน์สถานะ
        'status',
    ];

    protected $casts = [
        'meeting_datetime' => 'datetime',
        'scheduled_at'     => 'datetime',
        'is_outbreak'      => 'boolean',
        'approx_cases'     => 'integer',
        'patient_names'    => 'array',   // ✅ สำคัญ: ให้ Eloquent จัดการเป็น array
    ];

    // ค่าเริ่มต้น (ออปชัน)
    protected $attributes = [
        'type'        => self::TYPE_GENERAL,
        'is_outbreak' => false,
    ];

    /* ---------------- Scopes ---------------- */

    /** เฉพาะแจ้งเตือนทั่วไป */
    public function scopeGeneral($query)
    {
        return $query->where('type', self::TYPE_GENERAL);
    }

    /** เฉพาะแจ้งเตือนอบรม */
    public function scopeTraining($query)
    {
        return $query->where('type', self::TYPE_TRAINING);
    }

    /** เฉพาะที่เป็นโรคระบาด */
    public function scopeOutbreak($query)
    {
        return $query->where('is_outbreak', true);
    }

    /* ---------------- Helpers ---------------- */

    public function isTraining(): bool
    {
        return $this->type === self::TYPE_TRAINING;
    }

    public function isGeneral(): bool
    {
        return $this->type === self::TYPE_GENERAL;
    }

    /* ---------------- Mutators ---------------- */
    /**
     * รองรับการกำหนดค่า patient_names ได้ทั้ง array และ string(JSON)
     */
    public function setPatientNamesAttribute($value): void
    {
        if (is_string($value)) {
            $decoded = json_decode($value, true);
            if (json_last_error() === JSON_ERROR_NONE) {
                $this->attributes['patient_names'] = json_encode($decoded, JSON_UNESCAPED_UNICODE);
                return;
            }
        }

        if (is_array($value)) {
            $this->attributes['patient_names'] = json_encode($value, JSON_UNESCAPED_UNICODE);
            return;
        }

        // null หรือชนิดอื่น -> เซ็ตเป็น null
        $this->attributes['patient_names'] = null;
    }
}
