<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Household extends Model
{
    use HasFactory;

    // protected $table = 'households'; // แก้ถ้าชื่อตารางต่างไป

    protected $fillable = [
        'member_id',
        'code',
        'head_name',
        'address',
        'village_no',
        'village_name',
        'household_size'
    ];

    protected $casts = [
        'household_size' => 'integer',
        'created_at'     => 'datetime',
        'updated_at'     => 'datetime',
    ];

    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class, 'member_id');
    }

    public function people(): HasMany
    {
        return $this->hasMany(HouseholdMember::class, 'household_id');
    }

    public function visits(): HasMany
    {
        return $this->hasMany(HouseholdVisit::class, 'household_id');
    }
}
