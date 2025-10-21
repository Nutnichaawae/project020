<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Carbon;

/**
 * App\Models\Training
 *
 * ฟิลด์หลัก:
 * - title          string      ชื่อหลักสูตร
 * - description    text|null   รายละเอียด
 * - scheduled_at   datetime    วัน-เวลาอบรม
 * - location       string|null สถานที่
 */
class Training extends Model
{
    use HasFactory;

    /** (ออปชัน) ระบุชื่อ table ชัดเจน หากไม่ได้ใช้ค่า default */
    protected $table = 'trainings';

    /** อนุญาตให้ mass assign */
    protected $fillable = [
        'title',
        'description',
        'scheduled_at',
        'location',
    ];

    /** แปลงชนิดข้อมูลอัตโนมัติ */
    protected $casts = [
        'scheduled_at' => 'datetime',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    /* ==========================================================
     |  Relations
     |==========================================================*/

    /**
     * รายชื่อ อสม. ที่ถูกเชิญ/เข้าร่วมอบรม (many-to-many ผ่าน training_vhv)
     * - pivot: status = invited|accepted|declined
     *          responded_at = datetime
     */
    public function vhvs(): BelongsToMany
    {
        // ถ้าคุณมีโมเดล Vhv แยก ให้เปลี่ยน \App\Models\User เป็น \App\Models\Vhv
        return $this->belongsToMany(\App\Models\User::class, 'training_vhv', 'training_id', 'vhv_id')
            ->withPivot(['status', 'responded_at'])
            ->withTimestamps();
    }

    /* ==========================================================
     |  Scopes ที่ใช้บ่อย
     |==========================================================*/

    /** ค้นหาจากชื่อหลักสูตร */
    public function scopeSearch($q, ?string $keyword)
    {
        $kw = trim((string)$keyword);
        if ($kw === '') return $q;
        return $q->where('title', 'like', "%{$kw}%");
    }

    /** อบรมที่กำลังจะถึง (วันนี้และอนาคต) */
    public function scopeUpcoming($q)
    {
        return $q->whereNotNull('scheduled_at')
                 ->where('scheduled_at', '>=', now())
                 ->orderBy('scheduled_at', 'asc');
    }

    /** อบรมที่ผ่านมาแล้ว */
    public function scopePast($q)
    {
        return $q->whereNotNull('scheduled_at')
                 ->where('scheduled_at', '<', now())
                 ->orderBy('scheduled_at', 'desc');
    }

    /* ==========================================================
     |  Helpers / Accessors
     |==========================================================*/

    /** วันที่/เวลาแบบไทย (อ่านง่ายใน Blade) */
    public function getScheduledAtThAttribute(): ?string
    {
        /** @var Carbon|null $dt */
        $dt = $this->scheduled_at;
        if (!$dt) return null;

        // แปลงเป็นรูปแบบ dd/mm/yyyy HH:MM (พ.ศ.)
        $y = $dt->year + 543;
        return $dt->format('d/m/') . $y . ' ' . $dt->format('H:i');
    }

    /** จำนวนผู้ถูกเชิญทั้งหมด */
    public function getInvitedCountAttribute(): int
    {
        return (int) $this->vhvs()->wherePivot('status', 'invited')->count();
    }

    /** จำนวนที่ตอบรับแล้ว */
    public function getAcceptedCountAttribute(): int
    {
        return (int) $this->vhvs()->wherePivot('status', 'accepted')->count();
    }

    /** จำนวนที่ปฏิเสธ */
    public function getDeclinedCountAttribute(): int
    {
        return (int) $this->vhvs()->wherePivot('status', 'declined')->count();
    }

    /* ==========================================================
     |  Convenience methods (เชิญ / อัปเดตสถานะ)
     |==========================================================*/

    /**
     * เชิญ อสม. หลายคนในครั้งเดียว
     * @param  array<int,int|string>  $vhvIds
     */
    public function inviteMany(array $vhvIds): void
    {
        $payload = [];
        foreach ($vhvIds as $id) {
            $payload[$id] = ['status' => 'invited'];
        }
        $this->vhvs()->syncWithoutDetaching($payload);
    }

    /**
     * อัปเดตสถานะของ อสม. รายคนบน pivot (accepted/declined/invited)
     */
    public function setVhvStatus(int $vhvId, string $status): void
    {
        $status = in_array($status, ['invited', 'accepted', 'declined'], true) ? $status : 'invited';
        $this->vhvs()->updateExistingPivot($vhvId, [
            'status'       => $status,
            'responded_at' => now(),
        ]);
    }
}
