<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Person extends Model
{
    protected $fillable = [
        'household_id','full_name','name','relation','gender','age','phone','chronic_diseases'
    ];

    protected $casts = [
        'chronic_diseases' => 'array', // ถ้า column เป็น JSON
        'age' => 'integer',
    ];

    // เผื่อกรณีเก็บเป็น CSV ไม่ใช่ JSON
    public function getChronicArrayAttribute(): array
    {
        if (is_array($this->chronic_diseases)) {
            return array_filter(array_map('trim', $this->chronic_diseases));
        }
        $v = (string)($this->chronic_diseases ?? '');
        if ($v === '') return [];
        if (str_starts_with(trim($v), '[')) {
            return array_filter(array_map('trim', json_decode($v, true) ?? []));
        }
        return array_filter(preg_split('/[,\|;]+/u', $v));
    }
}
