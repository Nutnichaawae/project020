<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class Member extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',         // ✅ เจ้าของข้อมูล (บัญชีผู้ใช้ที่เป็น อสม.)
        'name',
        'village',
        'address',
        'phone',
        'has_training',

        // ฟิลด์ฝั่ง HP
        'code',            // เช่น C-250001
        'vhv_name',
        'household_range',
    ];

    protected $casts = [
        'user_id'      => 'integer',
        'has_training' => 'boolean',
        'created_at'   => 'datetime',
        'updated_at'   => 'datetime',
    ];

    protected $appends = ['training_label'];

    /* ---------------- Relations ---------------- */

    /** บัญชีผู้ใช้ (เจ้าของข้อมูลอสม.) */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** อสม. 1 คน ดูแลหลายครัวเรือน */
    public function households(): HasMany
    {
        return $this->hasMany(Household::class, 'member_id');
    }

    /**
     * บันทึกการเยี่ยมบ้านทั้งหมด (ผ่าน households → household_visits)
     */
    public function visits(): HasManyThrough
    {
        return $this->hasManyThrough(
            HouseholdVisit::class, // ปลายทาง
            Household::class,      // กลาง
            'member_id',           // FK ใน households -> members.id
            'household_id',        // FK ใน household_visits -> households.id
            'id',                  // local key ใน members
            'id'                   // local key ใน households
        );
    }

    /**
     * สมาชิกครัวเรือนทั้งหมดภายใต้ อสม. คนนี้ (ผ่าน households → household_members)
     */
    public function householdMembers(): HasManyThrough
    {
        return $this->hasManyThrough(
            HouseholdMember::class,
            Household::class,
            'member_id',     // FK บน households
            'household_id',  // FK บน household_members
            'id',
            'id'
        );
    }

    /* ---------------- Accessors ---------------- */

    public function getTrainingLabelAttribute(): string
    {
        return $this->has_training ? 'ผ่านอบรม' : 'ยังไม่อบรม';
    }

    /* ---------------- Model Events / Mutators ---------------- */

    /**
     * - ใส่ user_id อัตโนมัติเป็นคนที่กำลังล็อกอิน ถ้ายังไม่ได้ระบุ
     * - สร้าง code รันนิ่งรายปีแบบ C-YY00000 ถ้ายังไม่มี
     * - ทำความสะอาดชื่อ/ที่อยู่/เบอร์โทรก่อนบันทึก
     */
    protected static function booted(): void
    {
        static::creating(function (self $member) {
            if (empty($member->user_id) && auth()->check()) {
                $member->user_id = (int) auth()->id();
            }

            if (empty($member->code)) {
                // รูปแบบ: C-<สองหลักปีค.ศ.><running 5 หลัก>
                $yy     = now()->year % 100; // เช่น 2025 => 25
                $prefix = 'C-' . $yy;

                $last = static::where('code', 'like', $prefix.'%')
                    ->orderByDesc('code')
                    ->value('code');

                $next = 1;
                if ($last && preg_match('/^'.preg_quote($prefix, '/').'(\d{5})$/', $last, $m)) {
                    $next = (int) $m[1] + 1;
                }
                $member->code = $prefix . str_pad((string) $next, 5, '0', STR_PAD_LEFT);
            }
        });

        static::saving(function (self $member) {
            $member->name    = trim((string) $member->name);
            $member->address = $member->address ? trim((string) $member->address) : null;

            if (!is_null($member->phone)) {
                $digits = preg_replace('/[^0-9\+]/', '', (string) $member->phone);
                $member->phone = $digits ?: null;
            }
        });
    }

    /* ---------------- Scopes ---------------- */

    /** กรองเฉพาะข้อมูลของผู้ใช้ที่ระบุ (ถ้าไม่ส่ง จะใช้ผู้ใช้ที่ล็อกอินอยู่) */
    public function scopeForUser(Builder $q, $user = null): Builder
    {
        $uid = $user instanceof \App\Models\User ? $user->id : ($user ?: auth()->id());
        return $uid ? $q->where('user_id', (int) $uid) : $q;
    }

    /** ช็อตคัต: ข้อมูลของฉัน (ผู้ใช้ที่ล็อกอิน) */
    public function scopeMine(Builder $q): Builder
    {
        return $this->scopeForUser($q, auth()->id());
    }

    /** โหลดตัวนับพื้นฐาน (บ้านที่ดูแล/ครั้งเยี่ยม) */
    public function scopeWithBasic(Builder $q): Builder
    {
        return $q->withCount(['households', 'visits']);
    }

    /** ค้นหาจาก ชื่อ/เบอร์/ที่อยู่/หมู่บ้าน/รหัส */
    public function scopeSearch(Builder $q, ?string $keyword): Builder
    {
        $keyword = trim((string)$keyword);
        if ($keyword === '') return $q;

        return $q->where(function (Builder $sub) use ($keyword) {
            $sub->where('name', 'like', "%{$keyword}%")
                ->orWhere('phone', 'like', "%{$keyword}%")
                ->orWhere('address', 'like', "%{$keyword}%")
                ->orWhere('village', 'like', "%{$keyword}%")
                ->orWhere('code', 'like', "%{$keyword}%");
        });
    }

    /** กรองตามหมู่บ้าน */
    public function scopeVillage(Builder $q, ?string $village): Builder
    {
        $village = trim((string)$village);
        if ($village === '') return $q;
        return $q->where('village', $village);
    }

    /** กรองตามสถานะการอบรม ('1' ผ่าน, '0' ไม่ผ่าน) */
    public function scopeTraining(Builder $q, ?string $flag): Builder
    {
        if ($flag === '1') return $q->where('has_training', 1);
        if ($flag === '0') return $q->where('has_training', 0);
        return $q;
    }

    /* ---------------- Helpers ---------------- */

    /** รายการหมู่บ้านเรียง A→Z */
    public static function villagesList(): array
    {
        return static::whereNotNull('village')
            ->where('village', '<>', '')
            ->distinct()
            ->orderBy('village')
            ->pluck('village')
            ->all();
    }
}
