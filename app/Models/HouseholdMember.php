<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Arr;
use Illuminate\Support\Str;
use Carbon\Carbon;

class HouseholdMember extends Model
{
    use HasFactory;

    /** เพศ/ความสัมพันธ์ (ปรับเพิ่มเองได้) */
    public const GENDERS = ['ชาย', 'หญิง'];
    public const RELATION_OPTIONS = ['หัวหน้าครัวเรือน','คู่สมรส','บุตร','บิดา','มารดา','ญาติ','อื่น ๆ'];

    protected $fillable = [
        'household_id',
        'name',               // หรือ full_name
        'relation',           // ความสัมพันธ์กับหัวหน้าครัวเรือน
        'gender',
        'birth_date',         // ✅ เพิ่ม
        'age',                // ถ้ากรอกไว้จะใช้อันนี้ก่อน
        'phone',
        'chronic_diseases',   // เก็บ JSON (หรือ string -> จะ normalize ให้)
    ];

    protected $casts = [
        'birth_date'  => 'date',   // ✅ แปลงเป็น Carbon อัตโนมัติ
        'age'         => 'integer',
        'created_at'  => 'datetime',
        'updated_at'  => 'datetime',
    ];

    /** fields ที่อยากให้ติดมาทุกครั้ง */
    protected $appends = [
        'age_years',       // อายุ (ปี) จาก birth_date (fallback ถ้า age ว่าง)
        'chronic_array',   // array รายการโรคเรื้อรัง
        'chronic_text',    // string แสดงสวย ๆ
    ];

    /* ---------------- Relations ---------------- */

    public function household(): BelongsTo
    {
        return $this->belongsTo(Household::class, 'household_id');
    }

    /* ---------------- Accessors / Mutators ---------------- */

    /**
     * คืนค่าอายุ (ปี) โดยคิดจาก birth_date หากไม่มี age ที่กรอกไว้
     */
    public function getAgeYearsAttribute(): ?int
    {
        // ถ้ากรอก age มา ก็ใช้เลย
        if (!is_null($this->age)) {
            return (int) $this->age;
        }
        // ไม่งั้นคำนวณจาก birth_date
        if ($this->birth_date instanceof Carbon) {
            try {
                return $this->birth_date->age;
            } catch (\Throwable $e) {
                // เงียบไว้
            }
        }
        return null;
    }

    /**
     * คืนค่าโรคประจำตัวเป็นอาร์เรย์ (รองรับทั้ง JSON, array, และ CSV)
     */
    public function getChronicArrayAttribute(): array
    {
        $v = $this->attributes['chronic_diseases'] ?? null;
        if (is_null($v) || $v === '') {
            return [];
        }

        // ถ้า model cast เป็น array อยู่แล้ว
        if (is_array($this->chronic_diseases)) {
            return array_values(array_filter(array_map('trim', $this->chronic_diseases)));
        }

        // ถ้าเป็น JSON string
        if (is_string($v) && Str::of($v)->trim()->startsWith('[')) {
            $decoded = json_decode($v, true);
            if (is_array($decoded)) {
                return array_values(array_filter(array_map('trim', $decoded)));
            }
        }

        // เป็นข้อความคั่นด้วย , ; |
        return array_values(array_filter(preg_split('/[,\|;]+/u', (string)$v)));
    }

    /**
     * ข้อความโรคเรื้อรังแบบอ่านง่าย
     */
    public function getChronicTextAttribute(): string
    {
        $items = $this->chronic_array;
        return count($items) ? implode(', ', $items) : '-';
    }

    /**
     * Mutator: ตั้งค่า chronic_diseases ด้วย array หรือ string -> เก็บเป็น JSON เรียบร้อย
     */
    public function setChronicDiseasesAttribute($value): void
    {
        // null/empty
        if (is_null($value) || $value === '') {
            $this->attributes['chronic_diseases'] = null;
            return;
        }

        // หากเป็น array -> บันทึกเป็น JSON
        if (is_array($value)) {
            $clean = array_values(array_filter(array_map('trim', $value)));
            $this->attributes['chronic_diseases'] = count($clean) ? json_encode($clean, JSON_UNESCAPED_UNICODE) : null;
            return;
        }

        // หากเป็น string -> แปลงเป็น array แล้วเก็บเป็น JSON
        $items = preg_split('/[,\|;]+/u', (string)$value);
        $clean = array_values(array_filter(array_map('trim', $items)));
        $this->attributes['chronic_diseases'] = count($clean) ? json_encode($clean, JSON_UNESCAPED_UNICODE) : null;
    }

    /**
     * จัดรูปเบอร์ให้เก็บคลีน ๆ (เก็บเฉพาะตัวเลขและ +)
     */
    public function setPhoneAttribute($value): void
    {
        if (is_null($value)) {
            $this->attributes['phone'] = null;
            return;
        }
        $digits = preg_replace('/[^0-9\+]/', '', (string)$value);
        $this->attributes['phone'] = $digits ?: null;
    }

    /**
     * Trim ชื่อ/ความสัมพันธ์ ก่อนบันทึก
     */
    protected static function booted(): void
    {
        static::saving(function (self $m) {
            $m->name     = trim((string) $m->name);
            $m->relation = $m->relation ? trim((string) $m->relation) : null;

            // sanitize gender ให้เป็นหนึ่งในชุด GENDERS
            if (!is_null($m->gender) && !in_array($m->gender, self::GENDERS, true)) {
                $m->gender = null;
            }
        });
    }

    /* ---------------- Scopes ---------------- */

    /** ค้นหาโดย ชื่อ/เบอร์/ความสัมพันธ์/โรค */
    public function scopeSearch(Builder $q, ?string $kw): Builder
    {
        $kw = trim((string)$kw);
        if ($kw === '') return $q;

        return $q->where(function (Builder $sub) use ($kw) {
            $sub->where('name', 'like', "%{$kw}%")
                ->orWhere('phone', 'like', "%{$kw}%")
                ->orWhere('relation', 'like', "%{$kw}%")
                ->orWhere('chronic_diseases', 'like', "%{$kw}%");
        });
    }

    /** เลือกเฉพาะสมาชิกของครัวเรือน */
    public function scopeHousehold(Builder $q, int|string|null $householdId): Builder
    {
        return $householdId ? $q->where('household_id', $householdId) : $q;
    }

    /** กรองตามเพศ */
    public function scopeGender(Builder $q, ?string $gender): Builder
    {
        $gender = trim((string)$gender);
        return $gender !== '' ? $q->where('gender', $gender) : $q;
    }

    /** มีโรคใดโรคหนึ่ง (partial match) */
    public function scopeHasDisease(Builder $q, ?string $term): Builder
    {
        $term = trim((string)$term);
        return $term !== '' ? $q->where('chronic_diseases', 'like', "%{$term}%") : $q;
    }

    /** เรียงตามชื่อ */
    public function scopeOrderByName(Builder $q): Builder
    {
        return $q->orderBy('name');
    }
}
